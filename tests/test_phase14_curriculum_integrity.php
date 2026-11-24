<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Internship;
use App\Models\Task;

echo "===============================================================\n";
echo "   PHASE 14 CURRICULUM INTEGRITY VERIFICATION SUITE           \n";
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

// 1. Program Count Checks
$totalPrograms = Internship::count();
$published = Internship::where('status', 'published')->orderBy('id')->get();
$draft = Internship::where('status', '!=', 'published')->get();

check("Total programs in DB is 13 (12 published + 1 draft)", $totalPrograms === 13, "Found: {$totalPrograms}");
check("Published programs count is exactly 12", $published->count() === 12, "Found: " . $published->count());
check("Draft programs count is exactly 1", $draft->count() === 1, "Found: " . $draft->count());
check("Draft program slug is 'testing'", $draft->first()?->slug === 'testing');

// 2. Academic Tier Distribution
$juniorCount = $published->where('academic_tier', 'junior')->count();
$bachelorCount = $published->where('academic_tier', 'bachelor')->count();
check("Exactly 3 Junior (+2 Science) programs exist", $juniorCount === 3, "Found: {$juniorCount}");
check("Exactly 9 Bachelor (Undergraduate) programs exist", $bachelorCount === 9, "Found: {$bachelorCount}");

$juniorSlugs = $published->where('academic_tier', 'junior')->pluck('slug')->sort()->values()->toArray();
$expectedJuniorSlugs = ['biology-life-science-research', 'environmental-science-sustainability-research', 'mathematics-data-analytics'];
check("Junior programs match approved list", $juniorSlugs === $expectedJuniorSlugs, json_encode($juniorSlugs));

// 3. Task Counts & Task Number Ordering
$totalPublishedTasks = 0;
$taskOrderingErrors = [];
$duplicateTasks = [];
$seenTaskIds = [];

foreach ($published as $p) {
    $tasks = $p->tasks()->orderBy('task_number')->get();
    $expectedTasks = ($p->academic_tier === 'junior') ? 8 : 10;
    check("Program {$p->slug} has exactly {$expectedTasks} tasks", $tasks->count() === $expectedTasks, "Found: {$tasks->count()}");
    $totalPublishedTasks += $tasks->count();

    $expectedNum = 1;
    foreach ($tasks as $t) {
        if (in_array($t->id, $seenTaskIds)) {
            $duplicateTasks[] = $t->id;
        }
        $seenTaskIds[] = $t->id;

        if ($t->task_number !== $expectedNum) {
            $taskOrderingErrors[] = "Task {$t->id} in {$p->slug} has number {$t->task_number}, expected {$expectedNum}";
        }
        $expectedNum++;
    }
}

check("Total published tasks is exactly 114 (9x10 + 3x8)", $totalPublishedTasks === 114, "Found: {$totalPublishedTasks}");
check("Zero duplicate task IDs across platform", count($duplicateTasks) === 0, implode(', ', $duplicateTasks));
check("Task numbers are sequential 1..N with zero gaps", count($taskOrderingErrors) === 0, implode(', ', $taskOrderingErrors));

// 4. Rubric and Passing Score Integrity
$non60Passing = [];
$non100Rubrics = [];
foreach ($published as $p) {
    foreach ($p->tasks as $t) {
        $cfg = $t->submission_config ?? [];
        $score = $cfg['passing_score'] ?? null;
        if ($score !== 60) {
            $non60Passing[] = "Task {$t->id} in {$p->slug} has score {$score}";
        }

        $rubric = $t->rubric ?? [];
        $pts = 0;
        foreach ($rubric as $r) {
            $pts += ($r['points'] ?? 0);
        }
        if ($pts !== 100) {
            $non100Rubrics[] = "Task {$t->id} in {$p->slug} has rubric {$pts}";
        }
    }
}

check("Every published task (114/114) has passing_score = 60", count($non60Passing) === 0, implode(', ', $non60Passing));
check("Every published task (114/114) has rubric points = 100", count($non100Rubrics) === 0, implode(', ', $non100Rubrics));

// 5. Template References & Disk Existence
$storageDir = storage_path('app/templates');
$missingTemplates = [];
$referencedTemplates = 0;

foreach ($published as $p) {
    foreach ($p->tasks as $t) {
        $cfg = $t->submission_config ?? [];
        $templates = $cfg['downloadable_templates'] ?? [];
        foreach ($templates as $tmpl) {
            $referencedTemplates++;
            $fn = $tmpl['filename'] ?? ($tmpl['name'] ?? '');
            if (!$fn || !file_exists($storageDir . '/' . $fn)) {
                $missingTemplates[] = "{$fn} (Task: {$t->id}, Program: {$p->slug})";
            }
        }
    }
}

check("Total template references across tasks is >= 240", $referencedTemplates >= 240, "Found: {$referencedTemplates}");
check("Zero missing referenced template files on disk", count($missingTemplates) === 0, implode(', ', $missingTemplates));

// 6. Upgraded Web Dev Starter Templates Check
$upgradedFiles = [
    'Himalayan_Organic_Teas_Client_Brief.pdf' => 1000,
    'Website_Sitemap_Reference_Example.pdf' => 1000,
    'Homepage_Wireframe_Grid_Template.pdf' => 1000,
    'Website_QA_Checklist_and_Bug_Report_Template.pdf' => 1000,
    'Project_Requirements_Specification_Template.docx' => 1000,
    'Final_Project_Report_Template.docx' => 1000,
    'Website_QA_Checklist_and_Bug_Report_Template.xlsx' => 1000,
    'Technical_README_and_Fix_Summary_Template.md' => 1000,
];

foreach ($upgradedFiles as $fn => $minSize) {
    $path = $storageDir . '/' . $fn;
    $size = file_exists($path) ? filesize($path) : 0;
    check("Template {$fn} exists and exceeds {$minSize} bytes", $size >= $minSize, "Actual size: {$size} bytes");
}

// 7. Capstone final_project_title check
$nullCapstones = [];
foreach ($published as $p) {
    if (empty($p->final_project_title)) {
        $nullCapstones[] = $p->slug;
    }
}
check("Every published program (12/12) has a final_project_title", count($nullCapstones) === 0, implode(', ', $nullCapstones));

echo "\n===============================================================\n";
echo "SUMMARY: {$passCount} PASSED, {$failCount} FAILED\n";
echo "===============================================================\n";

exit($failCount > 0 ? 1 : 0);
