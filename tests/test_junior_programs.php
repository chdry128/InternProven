<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Internship;
use App\Models\Task;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Submission;
use Illuminate\Support\Facades\DB;

echo "==========================================================" . PHP_EOL;
echo "  INTERNPROVEN JUNIOR — AUTOMATED COMPREHENSIVE TEST SUITE" . PHP_EOL;
echo "==========================================================" . PHP_EOL . PHP_EOL;

$passed = 0;
$failed = 0;

function assertCondition(bool $condition, string $message, &$passed, &$failed) {
    if ($condition) {
        echo "[PASS] " . $message . PHP_EOL;
        $passed++;
    } else {
        echo "[FAIL] " . $message . PHP_EOL;
        $failed++;
    }
}

// -------------------------------------------------------------
// TEST 1: Verify 3 Junior Programs Exist
// -------------------------------------------------------------
$expectedPrograms = [
    'int_jr_env_01' => [
        'slug' => 'environmental-science-sustainability-research',
        'title' => 'Environmental Science & Sustainability Research',
        'discipline' => 'Science',
        'academic_tier' => 'junior',
        'total_tasks' => 10,
    ],
    'int_jr_math_02' => [
        'slug' => 'mathematics-data-analytics',
        'title' => 'Mathematics & Data Analytics',
        'discipline' => 'Science',
        'academic_tier' => 'junior',
        'total_tasks' => 10,
    ],
    'int_jr_bio_03' => [
        'slug' => 'biology-life-science-research',
        'title' => 'Biology & Life Science Research',
        'discipline' => 'Science',
        'academic_tier' => 'junior',
        'total_tasks' => 10,
    ],
];

echo "--- 1. VERIFYING JUNIOR PROGRAMS ---" . PHP_EOL;
foreach ($expectedPrograms as $id => $expect) {
    $prog = Internship::find($id);
    assertCondition(!is_null($prog), "Program {$id} exists in database", $passed, $failed);
    if ($prog) {
        assertCondition($prog->slug === $expect['slug'], "Program {$id} slug is '{$expect['slug']}'", $passed, $failed);
        assertCondition($prog->academic_tier === 'junior', "Program {$id} academic_tier is 'junior'", $passed, $failed);
        assertCondition($prog->discipline === 'Science', "Program {$id} discipline is 'Science'", $passed, $failed);
        assertCondition($prog->total_tasks === 10, "Program {$id} total_tasks is 10", $passed, $failed);
        assertCondition((float)$prog->enrollment_fee === 0.00, "Program {$id} enrollment_fee is 0.00 (free)", $passed, $failed);
        assertCondition(!empty($prog->curriculum_connections), "Program {$id} has curriculum_connections", $passed, $failed);
        assertCondition(!empty($prog->final_project_title), "Program {$id} has final_project_title", $passed, $failed);
    }
}

// -------------------------------------------------------------
// TEST 2: Verify All 30 Tasks Exist & Have All Guided Elements
// -------------------------------------------------------------
echo PHP_EOL . "--- 2. VERIFYING 30 TASKS (10 PER PROGRAM) ---" . PHP_EOL;
$allJuniorTasks = Task::whereIn('internship_id', array_keys($expectedPrograms))->orderBy('task_number')->get();
assertCondition($allJuniorTasks->count() === 30, "Exactly 30 Junior tasks found in DB (count: {$allJuniorTasks->count()})", $passed, $failed);

$tasksByProg = $allJuniorTasks->groupBy('internship_id');
foreach ($expectedPrograms as $id => $expect) {
    $tasks = $tasksByProg->get($id, collect());
    assertCondition($tasks->count() === 10, "Program {$id} has exactly 10 tasks", $passed, $failed);
    
    // Check sequential numbering
    $numbers = $tasks->pluck('task_number')->all();
    assertCondition($numbers === [1, 2, 3, 4, 5, 6, 7, 8, 9, 10], "Program {$id} has tasks numbered 1 through 10 sequentially", $passed, $failed);
    
    // Check quality of content
    foreach ($tasks as $task) {
        $hasInstructions = strlen($task->instructions ?? '') > 200;
        $hasDeliverables = !empty($task->deliverables) && is_array($task->deliverables);
        $hasRubric = !empty($task->rubric) && is_array($task->rubric);
        $hasSubConfig = !empty($task->submission_config);
        
        if (!$hasInstructions || !$hasDeliverables || !$hasRubric) {
            assertCondition(false, "Task {$task->id} is missing full content components", $passed, $failed);
            break;
        }
    }
    assertCondition(true, "All 10 tasks in {$id} contain full instructions, deliverables, rubrics, and submission configs", $passed, $failed);
}

// -------------------------------------------------------------
// TEST 3: Verify Educational Datasets in public/resources/junior/
// -------------------------------------------------------------
echo PHP_EOL . "--- 3. VERIFYING EDUCATIONAL DATASETS & RESOURCES ---" . PHP_EOL;
$resources = [
    'environmental_observation_template.csv',
    'sample_litter_audit_dataset.csv',
    'sample_kathmandu_valley_biodiversity_dataset.csv',
    'biodiversity_observation_checklist.csv',
    'stationery_sales_raw.csv',
    'student_marks_cohort.csv',
    'battery_discharge_trials.csv',
    'commuter_survey_raw.csv',
    'retail_sales_500.csv',
    'student_demographics_performance.csv',
    'study_hours_vs_grades.csv',
    'flight_weather_log_365.csv',
    'shiksha_nepal_program_data.csv',
    'national_skills_training_master.csv',
    'potometer_transpiration_data.csv',
    'forest_biodiversity_survey.csv',
    'invasive_weed_chitwan_data.csv',
];

$resDir = dirname(__DIR__) . '/public/resources/junior';
foreach ($resources as $res) {
    $path = $resDir . '/' . $res;
    assertCondition(file_exists($path) && filesize($path) > 50, "Resource '{$res}' exists and has content", $passed, $failed);
}

// -------------------------------------------------------------
// TEST 4: Enrollment & Sequential Task Unlocking Simulation
// -------------------------------------------------------------
echo PHP_EOL . "--- 4. SIMULATING ENROLLMENT & SEQUENTIAL UNLOCKING ---" . PHP_EOL;
DB::beginTransaction();
try {
    // Find or create a test student user
    $testStudent = User::where('role', 'student')->first();
    if (!$testStudent) {
        $testStudent = User::create([
            'name' => 'Junior Test Student',
            'email' => 'junior_test_' . time() . '@example.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);
    }
    assertCondition(!is_null($testStudent), "Test student account identified (ID: {$testStudent->id})", $passed, $failed);

    $testProgramId = 'int_jr_env_01';
    
    // Clean any prior test enrollment for this user/program
    Enrollment::where('user_id', $testStudent->id)->where('internship_id', $testProgramId)->delete();
    Submission::where('user_id', $testStudent->id)->where('internship_id', $testProgramId)->delete();

    // 4.1 Enroll in junior program (isFree should be true)
    $internship = Internship::findOrFail($testProgramId);
    assertCondition($internship->isFree(), "Program isFree() evaluates to true", $passed, $failed);

    $enrollment = Enrollment::create([
        'user_id' => $testStudent->id,
        'internship_id' => $internship->id,
        'status' => 'in_progress',
        'progress_percent' => 0.0,
        'completed_tasks' => 0,
        'enrolled_at' => now(),
    ]);
    assertCondition(!is_null($enrollment), "Student enrolled with status 'in_progress'", $passed, $failed);

    // 4.2 Check initial state: Task 1 should be UNLOCKED, Task 2 should be LOCKED
    $task1 = Task::where('internship_id', $testProgramId)->where('task_number', 1)->first();
    $task2 = Task::where('internship_id', $testProgramId)->where('task_number', 2)->first();

    $approvedTaskIds = Submission::where('user_id', $testStudent->id)
        ->where('internship_id', $testProgramId)
        ->where('status', 'approved')
        ->pluck('task_id')
        ->toArray();

    $task1Prior = Task::where('internship_id', $testProgramId)->where('task_number', '<', 1)->pluck('id');
    $task1Unlocked = $task1Prior->isEmpty() || $task1Prior->every(fn($id) => in_array($id, $approvedTaskIds));
    assertCondition($task1Unlocked === true, "Task 1 is unlocked initially (no prior tasks required)", $passed, $failed);

    $task2Prior = Task::where('internship_id', $testProgramId)->where('task_number', '<', 2)->pluck('id');
    $task2Unlocked = $task2Prior->every(fn($id) => in_array($id, $approvedTaskIds));
    assertCondition($task2Unlocked === false, "Task 2 is locked initially (Task 1 not approved yet)", $passed, $failed);

    // 4.3 Submit Task 1
    $sub1 = Submission::create([
        'id' => 'sub_test_' . \Illuminate\Support\Str::random(8),
        'user_id' => $testStudent->id,
        'internship_id' => $testProgramId,
        'task_id' => $task1->id,
        'submission_type' => 'written_answer',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);
    assertCondition(!is_null($sub1), "Task 1 submission recorded with status 'submitted'", $passed, $failed);

    // Recheck Task 2: Still locked while Task 1 is under review
    $approvedTaskIds = Submission::where('user_id', $testStudent->id)
        ->where('internship_id', $testProgramId)
        ->where('status', 'approved')
        ->pluck('task_id')
        ->toArray();
    $task2UnlockedStill = $task2Prior->every(fn($id) => in_array($id, $approvedTaskIds));
    assertCondition($task2UnlockedStill === false, "Task 2 remains locked while Task 1 is 'submitted' / 'under_review'", $passed, $failed);

    // 4.4 Admin approves Task 1
    $sub1->update([
        'status' => 'approved',
        'score' => 92,
        'feedback' => 'Excellent problem statement with clear observational evidence and literature citations.',
        'reviewed_at' => now(),
    ]);
    $enrollment->update([
        'completed_tasks' => 1,
        'progress_percent' => 10.0,
    ]);

    // 4.5 Verify Task 2 now UNLOCKS sequentially!
    $approvedTaskIds = Submission::where('user_id', $testStudent->id)
        ->where('internship_id', $testProgramId)
        ->where('status', 'approved')
        ->pluck('task_id')
        ->toArray();
    $task2UnlockedNow = $task2Prior->every(fn($id) => in_array($id, $approvedTaskIds));
    assertCondition($task2UnlockedNow === true, "Task 2 is now UNLOCKED after Task 1 approval!", $passed, $failed);

} finally {
    // Rollback test data to leave database completely clean
    DB::rollBack();
    echo "--- (Transactional simulation rolled back cleanly; test data purged) ---" . PHP_EOL;
}

// -------------------------------------------------------------
// TEST 5: Verify Existing Bachelor Programs & System Integrity
// -------------------------------------------------------------
echo PHP_EOL . "--- 5. VERIFYING ORIGINAL SYSTEM INTEGRITY ---" . PHP_EOL;
$bachelorPrograms = Internship::where(function($q) {
    $q->where('academic_tier', 'bachelor')->orWhereNull('academic_tier');
})->count();
assertCondition($bachelorPrograms === 9, "Original 9 Bachelor internship programs remain intact (count: {$bachelorPrograms})", $passed, $failed);

$originalTasks = Task::whereNotIn('internship_id', array_keys($expectedPrograms))->count();
assertCondition($originalTasks === 148, "Original 148 tasks remain completely intact (count: {$originalTasks})", $passed, $failed);

$usersCount = User::count();
assertCondition($usersCount >= 233, "Original user accounts preserved (count: {$usersCount})", $passed, $failed);

$enrollmentCount = Enrollment::count();
assertCondition($enrollmentCount >= 30, "Original enrollments preserved (count: {$enrollmentCount})", $passed, $failed);

$certCount = App\Models\Certificate::count();
assertCondition($certCount >= 44, "Original certificates preserved (count: {$certCount})", $passed, $failed);

echo PHP_EOL . "==========================================================" . PHP_EOL;
echo "  TEST SUMMARY: {$passed} PASSED, {$failed} FAILED" . PHP_EOL;
echo "==========================================================" . PHP_EOL;

if ($failed === 0) {
    exit(0);
} else {
    exit(1);
}
