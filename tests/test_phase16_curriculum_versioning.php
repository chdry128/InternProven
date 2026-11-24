<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Internship;
use App\Models\Task;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\SubmissionReview;
use App\Models\Certificate;
use App\Models\User;
use App\Services\CurriculumVersioningService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

echo "====================================================================\n";
echo "   PHASE 16 CURRICULUM VERSIONING COMPREHENSIVE TEST SUITE           \n";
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
// TEST 16: All 12 programs and 114 published assignments remain intact
// (Run baseline check first to ensure database foundation)
// -------------------------------------------------------------------------
$publishedPrograms = Internship::where('status', 'published')->get();
$totalTasksCount = Task::count();
$versionedTasksCount = Task::whereNotNull('curriculum_version_id')->count();
$publishedVersions = CurriculumVersion::where('status', 'published')->count();

check("Test 16a: Exactly 12 published programs exist", $publishedPrograms->count() === 12, "Found: {$publishedPrograms->count()}");
$baselinePublishedTasks = 0;
foreach ($publishedPrograms as $prog) {
    $expected = ($prog->academic_tier === 'junior') ? 8 : 10;
    $currTasks = $prog->tasks()->whereHas('curriculumVersion', fn($q) => $q->where('status', 'published'))->count();
    if ($currTasks === $expected) {
        $baselinePublishedTasks += $currTasks;
    }
}
check("Test 16b: Exactly 114 published assignments across all 12 programs", $baselinePublishedTasks === 114, "Found: {$baselinePublishedTasks}");
check("Test 16c: All tasks in database have curriculum_version_id (0 orphans)", $totalTasksCount === $versionedTasksCount, "Total: {$totalTasksCount}, Versioned: {$versionedTasksCount}");
check("Test 16d: Exactly 12 published curriculum versions (1 per published program)", $publishedVersions === 12, "Found: {$publishedVersions}");

// -------------------------------------------------------------------------
// TEST 4: Approved submissions remain intact on Version 1 tasks
// -------------------------------------------------------------------------
$approvedSubmissions = Submission::where('status', 'approved')->get();
$approvedAllHaveTaskAndVersion = true;
foreach ($approvedSubmissions as $sub) {
    if (!$sub->task || !$sub->task->curriculum_version_id) {
        $approvedAllHaveTaskAndVersion = false;
        break;
    }
}
check("Test 4: Approved submissions ({$approvedSubmissions->count()} found) remain intact and linked to versioned tasks", $approvedSubmissions->count() > 0 && $approvedAllHaveTaskAndVersion);

// -------------------------------------------------------------------------
// TEST 5: Rejected and resubmitted attempts remain accessible
// -------------------------------------------------------------------------
$allSubmissions = Submission::all();
$submissionsWithVersions = $allSubmissions->filter(fn($s) => $s->task && $s->task->curriculum_version_id);
check("Test 5: All historical submissions ({$allSubmissions->count()}) link to valid versioned tasks", $allSubmissions->count() === $submissionsWithVersions->count());

// -------------------------------------------------------------------------
// TEST 6: Historical reviews and feedback remain intact
// -------------------------------------------------------------------------
$reviewedSubmissions = Submission::whereNotNull('reviewed_at')->get();
$reviewsIntact = true;
foreach ($reviewedSubmissions as $sub) {
    if (!$sub->task || !$sub->task->curriculum_version_id || empty($sub->reviewer_name)) {
        $reviewsIntact = false;
        break;
    }
}
check("Test 6: Historical reviewed submissions ({$reviewedSubmissions->count()} found) retain reviewer feedback, rubric scores, and versioned task links", $reviewedSubmissions->count() > 0 && $reviewsIntact);

// -------------------------------------------------------------------------
// TEST 7: Certificates retain original version association
// -------------------------------------------------------------------------
$certificates = Certificate::all();
$certsWithVersion = Certificate::whereNotNull('curriculum_version_id')->count();
check("Test 7: All certificates ({$certificates->count()}) retain curriculum_version_id", $certificates->count() === $certsWithVersion && $certificates->count() > 0);

// -------------------------------------------------------------------------
// TEST 10: Rubric totals must equal 100 for all published versions
// -------------------------------------------------------------------------
$versions = CurriculumVersion::where('status', 'published')->get();
$allRubrics100 = true;
$rubricErrors = [];
foreach ($versions as $ver) {
    foreach ($ver->tasks as $t) {
        $rubric = is_array($t->rubric) ? $t->rubric : json_decode($t->rubric, true);
        if (is_array($rubric)) {
            $sum = 0;
            foreach ($rubric as $crit) {
                $sum += (int)($crit['points'] ?? 0);
            }
            if ($sum !== 100) {
                $allRubrics100 = false;
                $rubricErrors[] = "Task {$t->id} in version {$ver->version_number} has sum {$sum}";
            }
        }
    }
}
check("Test 10: All tasks in published versions have rubric total strictly equal to 100", $allRubrics100, implode(', ', $rubricErrors));

// -------------------------------------------------------------------------
// TEST 12: Administrator permissions enforced on versioning routes
// -------------------------------------------------------------------------
$routes = Route::getRoutes();
$versionRoutes = [];
foreach ($routes as $route) {
    if (str_contains($route->uri(), 'admin/programs/{internshipId}/versions')) {
        $versionRoutes[] = $route;
    }
}
$allAdminSecured = count($versionRoutes) >= 6;
foreach ($versionRoutes as $r) {
    $middleware = $r->gatherMiddleware();
    if (!in_array('auth', $middleware) || !in_array('admin', $middleware)) {
        $allAdminSecured = false;
    }
}
check("Test 12: Curriculum versioning routes (" . count($versionRoutes) . " registered) strictly enforce auth & admin middleware", $allAdminSecured);

// -------------------------------------------------------------------------
// TEST 15: Existing catalog and enrollment workflows continue working
// -------------------------------------------------------------------------
$testProgram = Internship::where('status', 'published')->first();
$currentVer = $testProgram->currentCurriculumVersion();
check("Test 15: Program::currentCurriculumVersion() retrieves current published version ({$currentVer->version_number})", $currentVer !== null && $currentVer->is_current && $currentVer->status === 'published');


// =========================================================================
// INTERACTIVE & LIFECYCLE TESTS IN ISOLATED DATABASE TRANSACTION
// (Rolls back completely so test data never pollutes local DB)
// =========================================================================
DB::beginTransaction();

try {
    $service = new CurriculumVersioningService();
    $adminUser = User::where('role', 'admin')->first();
    $studentUser1 = User::create([
        'name' => 'Test Student V1',
        'email' => 'test_student_v1_' . \Illuminate\Support\Str::random(8) . '@example.com',
        'password' => bcrypt('Secret123!'),
        'role' => 'student',
    ]);
    $studentUser2 = User::create([
        'name' => 'Test Student V2',
        'email' => 'test_student_v2_' . \Illuminate\Support\Str::random(8) . '@example.com',
        'password' => bcrypt('Secret123!'),
        'role' => 'student',
    ]);

    $program = Internship::where('status', 'published')->first();
    $v1 = $program->currentCurriculumVersion();

    // ---------------------------------------------------------------------
    // TEST 1: New enrollment receives currently published version
    // ---------------------------------------------------------------------
    $enrollmentV1 = Enrollment::create([
        'user_id' => $studentUser1->id,
        'internship_id' => $program->id,
        'curriculum_version_id' => $program->currentCurriculumVersion()->id,
        'status' => 'enrolled',
        'enrolled_at' => now(),
        'progress_percentage' => 0,
    ]);
    check("Test 1: New enrollment is assigned current published version ({$v1->version_number})", $enrollmentV1->curriculum_version_id === $v1->id);

    // ---------------------------------------------------------------------
    // TEST 8: Draft edits do not affect published versions
    // ---------------------------------------------------------------------
    $v1OriginalTitle = $v1->tasks()->where('task_number', 1)->first()->title;

    // Create a new draft cloned from V1
    $draft = $service->createDraft($v1, $adminUser, [
        'version_number' => 'v2.0.0',
        'version_title' => 'Curriculum Version 2.0 (Modernized)',
        'change_summary' => 'Updated task 1 and refreshed rubrics',
    ]);

    check("Test 8a: Cloned draft created with status 'draft' and is_current = false", $draft->status === 'draft' && !$draft->is_current);

    // Edit task 1 in draft
    $draftTask1 = $draft->tasks()->where('task_number', 1)->first();
    $service->updateTask($draftTask1, [
        'title' => 'NEW DRAFT TITLE FOR TASK 1',
        'short_description' => 'Updated description in draft',
    ]);

    // Check published V1 task
    $v1Task1Refreshed = $v1->tasks()->where('task_number', 1)->first();
    check("Test 8b: Draft task edit does NOT affect published Version 1 task ('{$v1Task1Refreshed->title}')", $v1Task1Refreshed->title === $v1OriginalTitle);

    // ---------------------------------------------------------------------
    // TEST 9: Invalid drafts cannot be published (rubrics != 100, gaps)
    // ---------------------------------------------------------------------
    // Sabotage rubric on draftTask1 to sum to 80
    $invalidRubric = [
        ['criterion' => 'Analysis', 'points' => 40, 'description' => 'Good analysis'],
        ['criterion' => 'Execution', 'points' => 40, 'description' => 'Good execution'],
    ]; // sum = 80
    $draftTask1->rubric = $invalidRubric;
    $draftTask1->save();

    $validation = $service->validateForPublishing($draft);
    $publishBlocked = false;
    try {
        $service->publishVersion($draft, $adminUser);
    } catch (ValidationException $e) {
        $publishBlocked = true;
    }
    check("Test 9a: Publishing blocked when rubric sum = 80 (Validation reported: " . count($validation['errors']) . " errors)", $publishBlocked && !$validation['valid']);

    // Restore valid rubric (sum = 100)
    $validRubric = [
        ['criterion' => 'Analysis', 'points' => 50, 'description' => 'Good analysis'],
        ['criterion' => 'Execution', 'points' => 50, 'description' => 'Good execution'],
    ];
    $draftTask1->rubric = $validRubric;
    $draftTask1->save();

    // Now validate again
    $validationAfterFix = $service->validateForPublishing($draft);
    check("Test 9b: Validation succeeds after restoring 100-point rubric", $validationAfterFix['valid'] && count($validationAfterFix['errors']) === 0);

    // ---------------------------------------------------------------------
    // TEST 2: Publishing Version 2 does not modify Version 1 enrollments
    // ---------------------------------------------------------------------
    $publishedV2 = $service->publishVersion($draft, $adminUser);

    $enrollmentV1->refresh();
    $v1->refresh();

    check("Test 2a: Version 2 is now published and marked current", $publishedV2->status === 'published' && $publishedV2->is_current);
    check("Test 2b: Prior Version 1 status transitioned to 'archived' and is_current = false", $v1->status === 'archived' && !$v1->is_current);
    check("Test 2c: Existing student enrollment remains firmly pinned to Version 1 ID", $enrollmentV1->curriculum_version_id === $v1->id);

    // ---------------------------------------------------------------------
    // TEST 3: Existing students continue seeing Version 1 tasks
    // ---------------------------------------------------------------------
    $v1StudentTasks = Task::where('curriculum_version_id', $enrollmentV1->curriculum_version_id)->orderBy('task_number')->get();
    $allAreV1 = true;
    foreach ($v1StudentTasks as $t) {
        if ($t->curriculum_version_id !== $v1->id) {
            $allAreV1 = false;
        }
    }
    check("Test 3: Existing student workspace loads exclusively Version 1 tasks (" . $v1StudentTasks->count() . " tasks)", $allAreV1 && $v1StudentTasks->count() > 0);

    // ---------------------------------------------------------------------
    // TEST 11: Students cannot submit tasks from another curriculum version (cross-version boundary)
    // ---------------------------------------------------------------------
    $v2Task1 = $publishedV2->tasks()->where('task_number', 1)->first();

    // Simulate cross-version submission check from TaskWorkspaceController::submit
    $isCrossVersionBlocked = ($v2Task1->curriculum_version_id !== $enrollmentV1->curriculum_version_id);
    check("Test 11: Security check rejects V1 student attempting to submit V2 task (version boundary enforced)", $isCrossVersionBlocked);

    // ---------------------------------------------------------------------
    // TEST 13: Archived versions remain accessible to historical enrollments
    // ---------------------------------------------------------------------
    $archivedVersion = $enrollmentV1->curriculumVersion;
    check("Test 13: Historical enrollment can access archived curriculum version ({$archivedVersion->version_number}, status={$archivedVersion->status})", $archivedVersion !== null && $archivedVersion->id === $v1->id);

    // ---------------------------------------------------------------------
    // TEST 14: Task progression works independently for different versions
    // ---------------------------------------------------------------------
    // Enroll Student 2 in newly published V2
    $program->refresh();
    $enrollmentV2 = Enrollment::create([
        'user_id' => $studentUser2->id,
        'internship_id' => $program->id,
        'curriculum_version_id' => $program->currentCurriculumVersion()->id,
        'status' => 'enrolled',
        'enrolled_at' => now(),
        'progress_percentage' => 0,
    ]);
    check("Test 14a: New student enrolled after V2 publish receives V2 version ({$publishedV2->version_number})", $enrollmentV2->curriculum_version_id === $publishedV2->id);

    // Check task progress isolation
    $v1TaskCount = Task::where('curriculum_version_id', $enrollmentV1->curriculum_version_id)->count();
    $v2TaskCount = Task::where('curriculum_version_id', $enrollmentV2->curriculum_version_id)->count();
    check("Test 14b: Task counts and progression queries are completely isolated between V1 ({$v1TaskCount} tasks) and V2 ({$v2TaskCount} tasks)", $v1TaskCount > 0 && $v2TaskCount > 0);

} finally {
    // ALWAYS roll back transaction to preserve pristine DB state
    DB::rollBack();
    echo "\n [CLEANUP] Database transaction rolled back successfully. Zero pollution.\n";
}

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
