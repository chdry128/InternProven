<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Http\Controllers\Student\TaskWorkspaceController;
use App\Http\Controllers\Admin\SubmissionReviewController;
use App\Http\Controllers\Student\InternshipController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

echo "===============================================================\n";
echo "   PHASE 14 STUDENT & ADMIN END-TO-END REGRESSION SUITE        \n";
echo "===============================================================\n\n";

$passCount = 0;
$failCount = 0;

function check(string $name, bool $condition, string $details = '') {
    global $passCount, $failCount;
    if ($condition) {
        echo " [PASS] {$name}\n";
        $passCount++;
    } else {
        echo " [FAIL] {$name} -> {$details}\n";
        $failCount++;
    }
}

// Setup isolated test users and enrollment in a transaction with rollback
DB::beginTransaction();
try {
    $testStudent = User::where('role', 'student')->where('email', 'abhay@example.com')->first() ?? User::create([
        'name' => 'Abhay Sharma',
        'email' => 'abhay@example.com',
        'password' => bcrypt('password'),
        'role' => 'student',
    ]);
    $testAdmin = User::where('role', 'admin')->first();

    check("Test student account exists (abhay@example.com)", $testStudent !== null);
    check("Test admin account exists ({$testAdmin?->email})", $testAdmin !== null);

// 1. Catalog Exploration & Tier Filtering
$catalogController = $app->make(InternshipController::class);

$reqJunior = Request::create('/explore', 'GET', ['tier' => 'junior']);
$reqJunior->setUserResolver(fn() => $testStudent);
$resJunior = $catalogController->explore($reqJunior);
$juniorPrograms = $resJunior->toResponse($reqJunior)->original->getData()['page']['props']['programs'];
check("Catalog filter '?tier=junior' returns exactly 3 programs", count($juniorPrograms) === 3, "Count: " . count($juniorPrograms));

$reqBachelor = Request::create('/explore', 'GET', ['tier' => 'bachelor']);
$reqBachelor->setUserResolver(fn() => $testStudent);
$resBachelor = $catalogController->explore($reqBachelor);
$bachelorPrograms = $resBachelor->toResponse($reqBachelor)->original->getData()['page']['props']['programs'];
check("Catalog filter '?tier=bachelor' returns exactly 9 programs", count($bachelorPrograms) === 9, "Count: " . count($bachelorPrograms));

// 2. Sequential Gating & Task Workspace Integrity
$targetInternship = Internship::where('slug', 'mathematics-data-analytics')->first();
$tasks = Task::where('internship_id', $targetInternship->id)->orderBy('task_number')->get();
$task1 = $tasks[0];
$task2 = $tasks[1];

// Task 1 is always unlocked
$task1Unlocked = TaskWorkspaceController::checkTaskUnlocked($testStudent->id, $task1);
check("Milestone 1 is unlocked for enrolled student", $task1Unlocked);

// Ensure temporary isolated enrollment & test submission flow
    $enrollment = Enrollment::firstOrCreate(
        ['user_id' => $testStudent->id, 'internship_id' => $targetInternship->id],
        ['status' => 'in_progress', 'progress_percent' => 0, 'completed_tasks' => 0, 'enrolled_at' => now()]
    );
    check("Enrollment record active for Mathematics track", $enrollment !== null);

    // Delete any pre-existing submissions for this test pair to ensure clean state
    Submission::where('user_id', $testStudent->id)->where('internship_id', $targetInternship->id)->delete();

    // Verify Task 2 is LOCKED before Task 1 is approved
    $task2UnlockedInitial = TaskWorkspaceController::checkTaskUnlocked($testStudent->id, $task2);
    check("Milestone 2 is LOCKED when Milestone 1 is not yet approved", !$task2UnlockedInitial);

    // 3. Student Submits Milestone 1
    $workspaceController = $app->make(TaskWorkspaceController::class);
    $submitReq = Request::create("/tasks/{$task1->id}/submit", 'POST', [
        'payload' => [
            'fileName' => 'HIA_Analytical_Problem_Worksheet.docx',
            'filePath' => 'deliverables/test_math.docx',
            'studentNotes' => 'Completed problem formulation and hypothesis worksheet.',
            'originalityDeclared' => true,
        ],
        'notes' => 'Completed problem formulation and hypothesis worksheet.',
        'originality_declared' => true,
    ]);
    $submitReq->setUserResolver(fn() => $testStudent);
    $submitRes = $workspaceController->submit($submitReq, $task1->id);

    $sub = Submission::where('user_id', $testStudent->id)->where('task_id', $task1->id)->first();
    check("Submission successfully recorded in database with status 'submitted'", $sub !== null && $sub->status === 'submitted');
    check("Task 2 remains LOCKED while Task 1 is 'submitted'", !TaskWorkspaceController::checkTaskUnlocked($testStudent->id, $task2));

    // 4. Admin Reviews & Requests Revision with Rubric Scores
    $reviewController = $app->make(SubmissionReviewController::class);
    $evalReqRev = Request::create("/admin/submissions/{$sub->id}/evaluate", 'POST', [
        'decision' => 'revision_requested',
        'reviewer_name' => 'Er. Ritesh Sharma',
        'reviewer_role' => 'Lead Educational Data Scientist',
        'general_notes' => 'Hypothesis 2 needs operational variable specification. Please refine.',
        'revision_instructions' => 'Include discrete vs continuous classification table in section 3.',
        'rubric_scores' => [
            ['criterion' => 'Problem Definition & Contextual Rigor', 'score' => 20, 'max_points' => 25],
            ['criterion' => 'Measurable Analytical Questions Formulation', 'score' => 15, 'max_points' => 30],
            ['criterion' => 'Variable Classification & Schema Accuracy', 'score' => 10, 'max_points' => 25],
            ['criterion' => 'Analysis Plan & Document Structure', 'score' => 10, 'max_points' => 20],
        ],
    ]);
    $evalReqRev->setUserResolver(fn() => $testAdmin);
    $reviewController->evaluate($evalReqRev, $sub->id);

    $sub->refresh();
    check("Submission transitioned to 'revision_requested'", $sub->status === 'revision_requested');
    check("Revision required flag is true", (bool)$sub->revision_required);
    check("Student received 'revision_requested' notification", Notification::where('user_id', $testStudent->id)->where('type', 'revision_requested')->exists());

    // 5. Student Resubmits (Preserves Version History)
    $resubmitReq = Request::create("/tasks/{$task1->id}/submit", 'POST', [
        'payload' => [
            'fileName' => 'HIA_Analytical_Problem_Worksheet_v2.docx',
            'filePath' => 'deliverables/test_math_v2.docx',
            'studentNotes' => 'Revised section 3 with detailed variable scale table per mentor instructions.',
            'originalityDeclared' => true,
        ],
        'notes' => 'Revised section 3 with detailed variable scale table per mentor instructions.',
        'originality_declared' => true,
    ]);
    $resubmitReq->setUserResolver(fn() => $testStudent);
    $workspaceController->submit($resubmitReq, $task1->id);

    $sub->refresh();
    check("Resubmission reset status to 'submitted'", $sub->status === 'submitted');
    $payload = $sub->submission_payload ?? [];
    $versionHistory = $payload['version_history'] ?? [];
    check("Previous version archived in version_history array", count($versionHistory) >= 1);
    check("Archived version contains previous mentor notes", str_contains($versionHistory[0]['reviewer_notes'] ?? '', 'Hypothesis 2 needs'));

    // 6. Admin Approves the Resubmission (100-mark rubric evaluation)
    $evalReqApprove = Request::create("/admin/submissions/{$sub->id}/evaluate", 'POST', [
        'decision' => 'approved',
        'reviewer_name' => 'Er. Ritesh Sharma',
        'reviewer_role' => 'Lead Educational Data Scientist',
        'general_notes' => 'Outstanding revision! Fully meets institutional research standards.',
        'rubric_scores' => [
            ['criterion' => 'Problem Definition & Contextual Rigor', 'score' => 25, 'max_points' => 25],
            ['criterion' => 'Measurable Analytical Questions Formulation', 'score' => 28, 'max_points' => 30],
            ['criterion' => 'Variable Classification & Schema Accuracy', 'score' => 25, 'max_points' => 25],
            ['criterion' => 'Analysis Plan & Document Structure', 'score' => 18, 'max_points' => 20],
        ],
    ]);
    $evalReqApprove->setUserResolver(fn() => $testAdmin);
    $reviewController->evaluate($evalReqApprove, $sub->id);

    $sub->refresh();
    check("Submission status is now 'approved'", $sub->status === 'approved');
    check("Audit log recorded 'submission.evaluated'", AuditLog::where('action', 'submission.evaluated')->where('resource_id', $sub->id)->exists());

    // 7. Milestone 2 is now UNLOCKED!
    $task2UnlockedAfter = TaskWorkspaceController::checkTaskUnlocked($testStudent->id, $task2);
    check("Milestone 2 UNLOCKED automatically upon Milestone 1 approval", $task2UnlockedAfter);

    // 8. Progress Recalculation
    $enrollment->refresh();
    check("Enrollment progress recalculated accurately (1/8 = 12.5%)", (float)$enrollment->progress_percent === 12.5, "Progress: {$enrollment->progress_percent}%");
    check("Completed tasks count incremented to 1", $enrollment->completed_tasks === 1);

    // 9. Skill Passport Integration Check
    $passportService = $app->make(\App\Services\SkillPassportService::class);
    $projects = $passportService->getProjects($testStudent);
    $foundApprovedProject = collect($projects)->firstWhere('title', $task1->title);
    check("Approved milestone is reflected in student portfolio projects", $foundApprovedProject !== null);

} finally {
    // Rollback test data changes to keep environment pristine
    DB::rollBack();
}

echo "\n===============================================================\n";
echo "SUMMARY: {$passCount} PASSED, {$failCount} FAILED\n";
echo "===============================================================\n";

exit($failCount > 0 ? 1 : 0);
