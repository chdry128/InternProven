<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Internship;
use App\Models\Task;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\Certificate;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== INTERNPROVEN ARCHITECTURE & SYSTEM AUDIT ===\n\n";

// 1. Internships in DB
echo "--- 1. Existing Internships in DB ---\n";
$internships = Internship::all();
echo "Total Internships in DB: " . $internships->count() . "\n";
foreach ($internships as $i) {
    echo "  - [{$i->id}] ({$i->slug}) '{$i->title}' | Category: {$i->discipline} | Level: {$i->level} | Tasks: {$i->total_tasks} | Fee: {$i->currency} {$i->enrollment_fee}\n";
}

// 2. Existing Tasks in DB
echo "\n--- 2. Tasks Summary in DB ---\n";
$taskCount = Task::count();
echo "Total Tasks in DB: {$taskCount}\n";
$tasksByInternship = Task::select('internship_id', DB::raw('count(*) as count'))
    ->groupBy('internship_id')
    ->get();
foreach ($tasksByInternship as $t) {
    echo "  - Internship '{$t->internship_id}': {$t->count} tasks\n";
}

// 3. Disciplines / Categories currently in use
echo "\n--- 3. Disciplines currently in DB ---\n";
$disciplines = Internship::distinct()->pluck('discipline');
foreach ($disciplines as $d) {
    echo "  - {$d}\n";
}

// 4. Enrollments & Submissions in DB
echo "\n--- 4. Student Records in DB ---\n";
echo "Total Users: " . User::count() . " (Students: " . User::where('role', 'student')->count() . ", Admins: " . User::where('role', 'admin')->count() . ")\n";
echo "Total Enrollments: " . Enrollment::count() . "\n";
echo "Total Submissions: " . Submission::count() . "\n";
echo "Total Certificates: " . Certificate::count() . "\n";
echo "Total Payments: " . Payment::count() . "\n";

// 5. Submission Types Supported
echo "\n--- 5. Submission Types used in Tasks ---\n";
$subTypes = Task::distinct()->pluck('submission_type');
foreach ($subTypes as $st) {
    echo "  - {$st}\n";
}

// 6. Check columns of internships table
echo "\n--- 6. Internship Schema Columns ---\n";
$cols = Schema::getColumnListing('internships');
echo "Columns: " . implode(', ', $cols) . "\n";

// 7. Check columns of tasks table
echo "\n--- 7. Task Schema Columns ---\n";
$tcols = Schema::getColumnListing('tasks');
echo "Columns: " . implode(', ', $tcols) . "\n";

echo "\n=== AUDIT COMPLETE ===\n";
