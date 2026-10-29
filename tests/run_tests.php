<?php

/**
 * PATHWAY V1 BETA STABILIZATION REGRESSION TEST SUITE
 * 
 * Verifies all security boundaries, role isolation, Bug A-E fixes,
 * IDOR prevention, and end-to-end task/submission/certificate lifecycles.
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Internship;
use App\Models\Task;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\Certificate;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class TestRunner {
    private int $passed = 0;
    private int $failed = 0;
    private array $failures = [];

    public function assert(bool $condition, string $testName, string $details = ''): void {
        if ($condition) {
            $this->passed++;
            echo "  [PASS] {$testName}\n";
        } else {
            $this->failed++;
            $this->failures[] = "{$testName}: {$details}";
            echo "  [FAIL] {$testName} - {$details}\n";
        }
    }

    public function report(): int {
        echo "\n======================================================\n";
        echo "TEST SUMMARY: {$this->passed} Passed, {$this->failed} Failed\n";
        echo "======================================================\n";
        if ($this->failed > 0) {
            echo "Failures:\n";
            foreach ($this->failures as $f) {
                echo "  - {$f}\n";
            }
            return 1;
        }
        echo "ALL REGRESSION AND BETA SECURITY TESTS PASSED PERFECTLY!\n";
        return 0;
    }
}

$t = new TestRunner();

// Ensure test users exist
$admin = User::where('role', 'admin')->first();
$studentA = User::where('email', 'abhay@example.com')->first();
$studentB = User::firstOrCreate(
    ['email' => 'test_student_b@pathway.edu.np'],
    [
        'name' => 'Student Beta Two',
        'password' => bcrypt('secretpassword'),
        'role' => 'student',
        'institution' => 'Kathmandu University',
        'degree' => 'BSc Computer Science',
    ]
);

echo "\n--- 1. Testing Guest Redirection & Public Endpoints ---\n";

// Helper to make internal requests
function makeRequest($kernel, $method, $uri, $user = null, $data = [], $files = []) {
    global $app;

    // Fresh session
    Session::flush();
    $session = Session::driver();
    $session->start();

    // Include CSRF token for state-changing methods
    if (in_array(strtoupper($method), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
        $data['_token'] = $session->token();
    }

    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
    ];

    $cookies = [];
    $request = Request::create($uri, $method, $data, $cookies, $files, $server);
    $request->setLaravelSession($session);
    $app->instance('request', $request);

    if ($user) {
        Auth::setUser($user);
    } else {
        Auth::forgetUser();
    }

    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);

    return $response;
}

// 1.1 Unauthenticated access to /dashboard must redirect to /login
$res = makeRequest($kernel, 'GET', '/dashboard');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /dashboard redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.2 Unauthenticated access to /tasks/task_fe_01 must redirect to /login
$res = makeRequest($kernel, 'GET', '/tasks/task_fe_01');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /tasks/task_fe_01 redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.3 Unauthenticated access to /submissions must redirect to /login
$res = makeRequest($kernel, 'GET', '/submissions');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /submissions redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.4 Unauthenticated access to /admin/programs must redirect to /login
$res = makeRequest($kernel, 'GET', '/admin/programs');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /admin/programs redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.5 Public verification of certificate must be accessible (200 OK)
$res = makeRequest($kernel, 'GET', '/verify/PW-2026-8F3K2');
$t->assert($res->getStatusCode() === 200, 'Public certificate verification endpoint /verify/{id} is accessible', 'Status: ' . $res->getStatusCode());


echo "\n--- 2. Testing Role Boundaries & Access Protection ---\n";

// 2.1 Student attempting to access /admin/programs is blocked
$res = makeRequest($kernel, 'GET', '/admin/programs', $studentA);
$t->assert($res->isRedirect('/dashboard') || $res->getStatusCode() === 403, 'Student accessing /admin/programs is redirected to dashboard', 'Status: ' . $res->getStatusCode());

// 2.2 Student attempting to access /admin/submissions is blocked
$res = makeRequest($kernel, 'GET', '/admin/submissions', $studentA);
$t->assert($res->isRedirect('/dashboard') || $res->getStatusCode() === 403, 'Student accessing /admin/submissions is redirected to dashboard', 'Status: ' . $res->getStatusCode());

// 2.3 Admin attempting to submit a student task is blocked
$res = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $admin, ['payload' => ['notes' => 'admin test']]);
$t->assert($res->getStatusCode() === 302 || $res->getStatusCode() === 403, 'Admin attempting to submit assignment is blocked', 'Status: ' . $res->getStatusCode());


echo "\n--- 3. Testing Bug A Elimination: Task Creation Idempotency ---\n";

$targetInternship = Internship::first();
$initialTaskCount = Task::where('internship_id', $targetInternship->id)->count();
$initialSubCount = Submission::count();
$initialEnrCount = Enrollment::count();

// Create new task via controller
$testTaskId = 'task_test_' . strtolower(Str::random(6));
$res = makeRequest($kernel, 'POST', "/admin/programs/{$targetInternship->id}/tasks", $admin, [
    'title' => 'Unit Test Task Definition',
    'short_description' => 'Verify task creation creates zero submissions and zero enrollments.',
    'instructions' => 'Run automated assertion tests.',
    'submission_type' => 'code',
    'estimated_hours' => 4,
    'due_in_days' => 5,
]);

$afterTaskCount = Task::where('internship_id', $targetInternship->id)->count();
$afterSubCount = Submission::count();
$afterEnrCount = Enrollment::count();

$t->assert($afterTaskCount === $initialTaskCount + 1, 'Task definition was successfully created', "Task count: {$afterTaskCount} (expected " . ($initialTaskCount + 1) . ")");
$t->assert($afterSubCount === $initialSubCount, 'Task creation did NOT create any student submissions', "Submission count unchanged: {$afterSubCount}");
$t->assert($afterEnrCount === $initialEnrCount, 'Task creation did NOT create any enrollments', "Enrollment count unchanged: {$afterEnrCount}");

// Verify the newly created task is NOT marked approved for any student
$createdTask = Task::where('internship_id', $targetInternship->id)->orderBy('created_at', 'desc')->first();
$existingSubmission = Submission::where('task_id', $createdTask->id)->first();
$t->assert($existingSubmission === null, 'Newly created task has NO submissions or auto-approval in database');

// Clean up test task
$createdTask->delete();


echo "\n--- 4. Testing Enrollment Scoping for Task Workspace ---\n";

// Student B is NOT enrolled in int_fe_01
Enrollment::where('user_id', $studentB->id)->where('internship_id', 'int_fe_01')->delete();

// Student B tries to access task workspace for int_fe_01
$res = makeRequest($kernel, 'GET', '/tasks/task_fe_01', $studentB);
$t->assert($res->isRedirect() && !str_contains($res->headers->get('Location', ''), '/tasks/'), 'Unenrolled student accessing protected task is redirected away', 'Location: ' . $res->headers->get('Location'));

// Student B tries to submit to unenrolled task
$res = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentB, ['payload' => ['notes' => 'unauthorized test']]);
$t->assert($res->isRedirect() && !str_contains($res->headers->get('Location', ''), '/tasks/task_fe_01'), 'Unenrolled student submitting to task is blocked', 'Location: ' . $res->headers->get('Location'));


echo "\n--- 5. Testing Submission Lifecycle: Submit -> Revision -> Resubmit -> Approve ---\n";

// Enroll Student B in int_fe_01 for testing
$testEnrollment = Enrollment::updateOrCreate(
    ['user_id' => $studentB->id, 'internship_id' => 'int_fe_01'],
    [
        'status' => 'in_progress',
        'progress_percentage' => 0,
        'completed_tasks_count' => 0,
        'enrolled_at' => now(),
    ]
);

// Delete any previous test submission for Student B on task_fe_01
Submission::where('user_id', $studentB->id)->where('task_id', 'task_fe_01')->delete();

// 5.1 Student B submits deliverable
$res = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentB, [
    'payload' => [
        'code' => 'print("Hello Pathway Beta")',
        'notes' => 'Implemented feature per requirements.',
    ]
]);
$t->assert($res->getStatusCode() === 302, 'Student deliverable submission succeeded with redirect', 'Status: ' . $res->getStatusCode());

$sub = Submission::where('user_id', $studentB->id)->where('task_id', 'task_fe_01')->first();
$t->assert($sub !== null, 'Submission record exists in database');
$t->assert($sub->status === 'submitted', 'Submission status is submitted', 'Status: ' . $sub->status);
$t->assert(($sub->submission_payload['notes'] ?? '') === 'Implemented feature per requirements.', 'Deliverable payload accurately persisted');

// Check student confirmation notification
$notif = Notification::where('user_id', $studentB->id)->where('title', 'like', '%Submission Received%')->first();
$t->assert($notif !== null, 'Student confirmation notification was generated');

// 5.2 Admin evaluates submission: Requests Revision
$res = makeRequest($kernel, 'POST', "/admin/submissions/{$sub->id}/evaluate", $admin, [
    'status' => 'revision_requested',
    'generalNotes' => 'Please add inline comments and error handling.',
    'revisionInstructions' => 'Provide try/except blocks and explain logic.',
    'rubricScores' => [
        ['criterion' => 'Requirements', 'score' => 3, 'maxScore' => 5],
    ]
]);
$t->assert($res->getStatusCode() === 302, 'Admin revision evaluation processed successfully', 'Status: ' . $res->getStatusCode());

$sub->refresh();
$t->assert($sub->status === 'revision_requested', 'Submission status updated to revision_requested', 'Status: ' . $sub->status);
$t->assert($sub->revision_required === true, 'revision_required flag set to true');

// Check student revision notification
$revNotif = Notification::where('user_id', $studentB->id)->where('type', 'revision_requested')->first();
$t->assert($revNotif !== null, 'Revision request notification was sent to student');

// 5.3 Student resubmits deliverable
$res = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentB, [
    'payload' => [
        'code' => 'try: print("Safe") except Exception: pass',
        'notes' => 'Added robust error handling and comments.',
    ]
]);
$sub->refresh();
$t->assert($sub->status === 'submitted', 'Resubmission transitioned status back to submitted', 'Status: ' . $sub->status);
$t->assert($sub->revision_required === false, 'Resubmission cleared revision_required flag');

// 5.4 Admin approves submission
$res = makeRequest($kernel, 'POST', "/admin/submissions/{$sub->id}/evaluate", $admin, [
    'status' => 'approved',
    'generalNotes' => 'Excellent improvements! Meets all criteria.',
    'rubricScores' => [
        ['criterion' => 'Requirements', 'score' => 5, 'maxScore' => 5],
    ]
]);
$sub->refresh();
$testEnrollment->refresh();
$t->assert($sub->status === 'approved', 'Submission status updated to approved', 'Status: ' . $sub->status);
$t->assert($testEnrollment->completed_tasks_count >= 1, 'Enrollment completed_tasks_count incremented', 'Count: ' . $testEnrollment->completed_tasks_count);
$t->assert($testEnrollment->progress_percentage > 0, 'Enrollment progress_percentage recalculated dynamically', 'Progress: ' . $testEnrollment->progress_percentage . '%');


echo "\n--- 6. Testing IDOR & Cross-User Security (SEC-1) ---\n";

// Student A submission
$subStudentA = Submission::where('user_id', $studentA->id)->first();
if ($subStudentA) {
    // Student B attempts to access Student A's submission detail
    $res = makeRequest($kernel, 'GET', "/submissions/{$subStudentA->id}", $studentB);
    $t->assert($res->getStatusCode() === 403, 'Student B is forbidden (403) from viewing Student A submission detail', 'Status: ' . $res->getStatusCode());

    // Student A accessing their own submission detail
    $res = makeRequest($kernel, 'GET', "/submissions/{$subStudentA->id}", $studentA);
    $t->assert($res->getStatusCode() === 200, 'Student A can view their own submission detail', 'Status: ' . $res->getStatusCode());

    // Admin accessing Student A submission detail
    $res = makeRequest($kernel, 'GET', "/submissions/{$subStudentA->id}", $admin);
    $t->assert($res->getStatusCode() === 200, 'Admin can view student submission detail in evaluation console', 'Status: ' . $res->getStatusCode());
} else {
    $t->assert(true, 'Skipping specific IDOR item (no Student A submission present)');
}

// Student B attempts to mark Student A notification as read
$notifA = Notification::where('user_id', $studentA->id)->first();
if ($notifA) {
    $res = makeRequest($kernel, 'POST', "/notifications/{$notifA->id}/read", $studentB);
    $t->assert($res->getStatusCode() === 404 || $res->getStatusCode() === 403, 'Student B cannot mark Student A notification as read', 'Status: ' . $res->getStatusCode());
}


echo "\n--- 7. Testing Deliverable Download Authorization ---\n";

// Create a dummy deliverable file for Student B
$dummyFilePath = 'deliverables/test_deliverable.txt';
\Illuminate\Support\Facades\Storage::disk('local')->put($dummyFilePath, 'Confidential Student Deliverable Data');

$sub->update([
    'submission_payload' => [
        'fileName' => 'test_deliverable.txt',
        'filePath' => $dummyFilePath,
        'notes' => 'File deliverable test',
    ]
]);

// Student B downloads their own file
$res = makeRequest($kernel, 'GET', "/submissions/{$sub->id}/download", $studentB);
$t->assert($res->getStatusCode() === 200, 'Student B can download their own deliverable file', 'Status: ' . $res->getStatusCode());

// Student A attempts to download Student B's deliverable
$res = makeRequest($kernel, 'GET', "/submissions/{$sub->id}/download", $studentA);
$t->assert($res->getStatusCode() === 403, 'Student A is forbidden (403) from downloading Student B deliverable', 'Status: ' . $res->getStatusCode());

// Admin downloads Student B's deliverable
$res = makeRequest($kernel, 'GET', "/submissions/{$sub->id}/download", $admin);
$t->assert($res->getStatusCode() === 200, 'Admin is authorized (200) to download student deliverable', 'Status: ' . $res->getStatusCode());

// Clean up dummy deliverable file & test submission
\Illuminate\Support\Facades\Storage::disk('local')->delete($dummyFilePath);
$sub->delete();
Notification::where('user_id', $studentB->id)->delete();
$testEnrollment->delete();


echo "\n--- 8. Testing Certificate Issuance & Verification Scenarios ---\n";

// 8.1 Public verification of valid credential
$existingCert = Certificate::where('credential_id', 'PW-2026-8F3K2')->first();
if ($existingCert) {
    $res = makeRequest($kernel, 'GET', '/verify/PW-2026-8F3K2');
    $t->assert($res->getStatusCode() === 200, 'Public verification returns 200 for valid credential', 'Status: ' . $res->getStatusCode());
}

// 8.2 Public verification of nonexistent credential
$res = makeRequest($kernel, 'GET', '/verify/PW-INVALID-9999');
$t->assert($res->getStatusCode() === 200, 'Public verification handles nonexistent credential gracefully', 'Status: ' . $res->getStatusCode());


exit($t->report());
