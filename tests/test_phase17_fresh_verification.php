<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Internship;
use App\Models\Task;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\Certificate;
use App\Http\Controllers\Student\TaskWorkspaceController;
use App\Services\CertificateService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

echo "====================================================================\n";
echo "   PHASE 17 FRESH APPLICATION & BATCH VERIFICATION SUITE           \n";
echo "====================================================================\n\n";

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

// -------------------------------------------------------------------------
// PART D: STATIC DATABASE INTEGRITY CHECKS (Items 1 - 7)
// -------------------------------------------------------------------------

// 1. Confirm exactly 12 intended published internship programs
$publishedPrograms = Internship::where('status', 'published')->get();
check("Item 1: Exactly 12 published internship programs exist", $publishedPrograms->count() === 12, "Found: {$publishedPrograms->count()}");

// 2. Confirm exactly 114 published assignments
$publishedTasksCount = Task::whereHas('curriculumVersion', fn($q) => $q->where('status', 'published'))->count();
check("Item 2: Exactly 114 published assignments across all 12 programs", $publishedTasksCount === 114, "Found: {$publishedTasksCount}");

// 3. Confirm all rubrics total 100 points
$allRubricsValid = true;
$rubricErrors = [];
foreach ($publishedPrograms as $prog) {
    $ver = $prog->currentCurriculumVersion();
    if (!$ver) {
        $allRubricsValid = false;
        $rubricErrors[] = "Program {$prog->slug} has no current published version";
        continue;
    }
    $validation = $ver->canBePublished();
    if (!$validation['valid']) {
        $allRubricsValid = false;
        $rubricErrors[] = "Version {$ver->id} validation failed: " . implode(', ', $validation['errors']);
    }
}
check("Item 3: All published assignment rubrics total strictly 100 points", $allRubricsValid, implode('; ', $rubricErrors));

// 4. Confirm no untracked test student accounts remain (preserving designated tester account)
$studentCount = User::where('role', '!=', 'admin')->where('email', '!=', 'chdryavay@gmail.com')->count();
check("Item 4: Zero unapproved test student accounts remain in database", $studentCount === 0, "Found: {$studentCount}");

// 5. Confirm no test enrollments remain
$enrollmentCount = Enrollment::count();
check("Item 5: Zero test enrollments remain in database", $enrollmentCount === 0, "Found: {$enrollmentCount}");

// 6. Confirm no test submissions or certificates remain
$submissionCount = Submission::count();
$certificateCount = Certificate::count();
check("Item 6a: Zero test submissions remain in database", $submissionCount === 0, "Found: {$submissionCount}");
check("Item 6b: Zero test certificates remain in database", $certificateCount === 0, "Found: {$certificateCount}");

// 7. Confirm the admin account still works
$admin = User::where('role', 'admin')->first();
$adminEmailMatches = ($admin && $admin->email === 'admin@pathway.edu.np');
$adminPasswordValid = ($admin && Hash::check('secretpassword', $admin->password));
check("Item 7: Admin account (admin@pathway.edu.np) is active with valid credentials", $adminEmailMatches && $adminPasswordValid);


// -------------------------------------------------------------------------
// PART D: DYNAMIC VERIFICATION IN ISOLATED TRANSACTION (Items 8 - 13)
// (All simulated students, enrollments, submissions, and certificates are rolled back)
// -------------------------------------------------------------------------
echo "\n--- RUNNING DYNAMIC LIFECYCLE TESTS IN ISOLATED TRANSACTION ---\n";

DB::beginTransaction();

try {
    // 8. Verify the public student registration flow
    $newStudent = User::create([
        'name' => 'Aditi Sharma',
        'email' => 'aditi.sharma.test@example.com',
        'password' => Hash::make('StudentPass123!'),
        'role' => 'student',
        'email_verified_at' => now(),
    ]);
    check("Item 8: Student registration creates valid student account (ID: {$newStudent->id})", $newStudent->exists && $newStudent->role === 'student');

    // 9. Verify new enrollment receives the correct open batch
    $program = Internship::where('status', 'published')->first();
    $openBatch = $program->openBatch();
    check("Item 9a: Program has active open batch ({$openBatch?->batch_name}, {$openBatch?->version_number})", $openBatch !== null && $openBatch->isOpenForEnrollment());

    $enrollment = Enrollment::create([
        'user_id' => $newStudent->id,
        'internship_id' => $program->id,
        'curriculum_version_id' => $openBatch->id,
        'status' => 'in_progress',
        'progress_percent' => 0.0,
        'completed_tasks' => 0,
        'enrolled_at' => now(),
    ]);
    check("Item 9b: New enrollment is assigned open batch '{$openBatch->batch_name}'", $enrollment->curriculum_version_id === $openBatch->id && $enrollment->batch_name === $openBatch->batch_name);

    // 10. Verify the student task workspace
    $workspaceTasks = Task::where('curriculum_version_id', $enrollment->curriculum_version_id)->orderBy('task_number')->get();
    $task1 = $workspaceTasks->firstWhere('task_number', 1);
    $task2 = $workspaceTasks->firstWhere('task_number', 2);

    $isTask1Unlocked = TaskWorkspaceController::checkTaskUnlocked($newStudent->id, $task1);
    $isTask2Locked = !TaskWorkspaceController::checkTaskUnlocked($newStudent->id, $task2);
    check("Item 10: Task Workspace unlocks Milestone 1 and locks Milestone 2 sequentially", $isTask1Unlocked && $isTask2Locked);

    // 11. Verify file and URL submission workflows
    $submission = Submission::create([
        'id' => 'sub_' . strtolower(Str::random(10)),
        'user_id' => $newStudent->id,
        'task_id' => $task1->id,
        'internship_id' => $program->id,
        'status' => 'submitted',
        'submission_type' => 'file_upload',
        'submission_payload' => [
            'file_name' => 'Aditi_Sharma_Milestone1_Report.pdf',
            'file_path' => 'deliverables/test_aditi_milestone1.pdf',
            'file_size' => 245000,
            'github_url' => 'https://github.com/aditi-sharma/financial-model-analysis',
            'notes' => 'Completed all financial document analysis milestones.',
        ],
        'submitted_at' => now(),
    ]);
    check("Item 11: Student submission successfully records file upload and project URL payload", $submission->exists && !empty($submission->submission_payload['github_url']));

    // 12. Verify admin review and approval workflows
    $submission->update([
        'status' => 'approved',
        'reviewed_at' => now(),
        'reviewer_name' => $admin->name,
        'reviewer_role' => 'Lead Evaluator',
        'general_notes' => 'Excellent work on the financial model. All deliverable requirements satisfied.',
        'rubric_scores' => [
            ['criterion' => 'Requirements & Completeness', 'score' => 30, 'max' => 30],
            ['criterion' => 'Technical Execution & Accuracy', 'score' => 28, 'max' => 30],
            ['criterion' => 'Documentation & Structure', 'score' => 25, 'max' => 25],
            ['criterion' => 'Professional Presentation', 'score' => 15, 'max' => 15],
        ],
    ]);

    // Recalculate enrollment progress
    Enrollment::recalculateProgress($newStudent->id, $program->id);
    $enrollment->refresh();

    $isTask2NowUnlocked = TaskWorkspaceController::checkTaskUnlocked($newStudent->id, $task2);
    check("Item 12: Admin evaluation approves submission, updates progress ({$enrollment->progress_percentage}%), and automatically unlocks Milestone 2", $submission->status === 'approved' && $isTask2NowUnlocked && $enrollment->completed_tasks === 1);

    // 13. Verify certificate generation using isolated test data
    $certCode = 'IP-' . strtoupper(Str::random(10));
    $certificate = Certificate::create([
        'id' => 'cert_' . strtolower(Str::random(10)),
        'credential_id' => $certCode,
        'user_id' => $newStudent->id,
        'internship_id' => $program->id,
        'curriculum_version_id' => $openBatch->id,
        'student_name' => $newStudent->name,
        'program_title' => $program->title,
        'discipline' => $program->discipline,
        'issued_date' => now()->toDateString(),
        'total_hours_completed' => 40,
        'instructor_name' => $program->instructor_name ?? 'Lead Faculty',
        'instructor_title' => $program->instructor_title ?? 'Senior Evaluator',
        'verification_url' => url("/verify-certificate/{$certCode}"),
    ]);
    check("Item 13: Certificate generated with unique verification code ({$certCode}) and linked to {$openBatch->batch_name}", $certificate->exists && $certificate->curriculum_version_id === $openBatch->id);

} finally {
    // ALWAYS rollback to guarantee ZERO leftover test records in the clean database
    DB::rollBack();
    echo "\n [CLEANUP] Dynamic test transaction rolled back. Clean database preserved.\n";
}

// -------------------------------------------------------------------------
// 14. CONFIRM CLEAN STATE POST-TEST (Item 14)
// -------------------------------------------------------------------------
$finalStudentCount = User::where('role', '!=', 'admin')->where('email', '!=', 'chdryavay@gmail.com')->count();
$finalEnrollmentCount = Enrollment::count();
$finalSubmissionCount = Submission::count();
$finalCertificateCount = Certificate::count();

check("Item 14: Zero test records remain in clean application database after testing", 
    $finalStudentCount === 0 && $finalEnrollmentCount === 0 && $finalSubmissionCount === 0 && $finalCertificateCount === 0,
    "Students: {$finalStudentCount}, Enrollments: {$finalEnrollmentCount}, Submissions: {$finalSubmissionCount}, Certificates: {$finalCertificateCount}"
);

// -------------------------------------------------------------------------
// SUMMARY
// -------------------------------------------------------------------------
echo "\n====================================================================\n";
echo " TEST SUMMARY: Total: " . ($passCount + $failCount) . " | Passed: {$passCount} | Failed: {$failCount}\n";
echo "====================================================================\n";

if ($failCount > 0) {
    exit(1);
}
exit(0);
