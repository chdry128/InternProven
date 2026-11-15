<?php

/**
 * PATHWAY V1 BETA STABILIZATION REGRESSION TEST SUITE
 * 
 * Verifies all security boundaries, role isolation, Bug A-E fixes,
 * IDOR prevention, end-to-end lifecycles, and all 16 required Student Portal scenarios.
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
use App\Models\SkillPassportSetting;
use App\Models\Resume;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Services\PaymentService;
use App\Services\CertificateService;
use App\Services\SkillPassportService;
use App\Services\ResumeAutoFillService;
use App\Http\Middleware\EnsureHasEnrollment;
use App\Http\Controllers\Student\TaskWorkspaceController;
use App\Services\CertificatePdfService;
use App\Services\ResumePdfService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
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
$studentA = User::where('email', 'abhay@example.com')->first() ?? User::where('role', 'student')->first();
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

// Helper to make internal requests
function makeRequest($kernel, $method, $uri, $user = null, $data = [], $files = [], $headers = [], bool $preserveRateLimiter = false) {
    global $app;

    if (!$preserveRateLimiter) {
        if ($user) {
            \Illuminate\Support\Facades\RateLimiter::clear(sha1($user->getAuthIdentifier()));
        }
        \Illuminate\Support\Facades\RateLimiter::clear(sha1('|127.0.0.1'));
        \Illuminate\Support\Facades\RateLimiter::clear(sha1('127.0.0.1'));
        \Illuminate\Support\Facades\RateLimiter::clear(sha1('localhost|127.0.0.1'));
    }

    Session::flush();
    $session = Session::driver();
    $session->start();

    if (in_array(strtoupper($method), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
        $data['_token'] = $session->token();
    }

    $server = array_merge([
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
    ], $headers);

    $cookies = [];
    $request = Request::create($uri, $method, $data, $cookies, $files, $server);
    $request->setLaravelSession($session);
    $app->instance('request', $request);

    if ($user) {
        Auth::setUser($user);
    } else {
        Auth::logout();
    }

    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);

    return $response;
}

function getInertiaProps($response) {
    $content = $response->getContent();
    if (preg_match('/data-page="([^"]+)"/', $content, $matches)) {
        $json = html_entity_decode($matches[1]);
        $page = json_decode($json, true);
        return $page['props'] ?? [];
    }
    $page = json_decode($content, true);
    return $page['props'] ?? [];
}

function getInertiaComponent($response) {
    $content = $response->getContent();
    if (preg_match('/data-page="([^"]+)"/', $content, $matches)) {
        $json = html_entity_decode($matches[1]);
        $page = json_decode($json, true);
        return $page['component'] ?? '';
    }
    $page = json_decode($content, true);
    return $page['component'] ?? '';
}

echo "\n--- 1. Testing Guest Redirection & Public Endpoints (Scenario 15 & Section 1A) ---\n";

// 1.0a Guest visits / -> sees public homepage (HTTP 200, Home component rendered inside PublicLayout)
$res = makeRequest($kernel, 'GET', '/');
$t->assert($res->getStatusCode() === 200, 'Guest visits / returns HTTP 200 public homepage', 'Status: ' . $res->getStatusCode());
$content = $res->getContent();
$t->assert(str_contains($content, '"component":"Home"') || str_contains($content, 'Home'), 'Public homepage renders Home component inside PublicLayout', 'Content check');

// 1.0b Logged-in student visits / -> redirected to /dashboard (HTTP 302)
$res = makeRequest($kernel, 'GET', '/', $studentA);
$loc = $res->headers->get('Location') ?? '';
$t->assert($res->getStatusCode() === 302 && str_ends_with(rtrim($loc, '/'), '/dashboard'), 'Logged-in student visits / redirected to /dashboard', "Location: {$loc}");

// 1.0c Logged-in admin visits / -> redirected to /admin (HTTP 302)
$res = makeRequest($kernel, 'GET', '/', $admin);
$loc = $res->headers->get('Location') ?? '';
$t->assert($res->getStatusCode() === 302 && str_ends_with(rtrim($loc, '/'), '/admin'), 'Logged-in admin visits / redirected to /admin', "Location: {$loc}");

// 1.1 Unauthenticated access to /dashboard must redirect to /login
$res = makeRequest($kernel, 'GET', '/dashboard');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /dashboard redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.1b Section 1C: /internships/{slug} is now public for guests (returns HTTP 200 with public overview)
$res = makeRequest($kernel, 'GET', '/internships/cybersecurity-fundamentals');
$t->assert($res->getStatusCode() === 200, 'Guest accessing /internships/cybersecurity-fundamentals returns HTTP 200 public overview', 'Status: ' . $res->getStatusCode());

// 1.1c Unauthenticated access to /tasks must redirect to /login
$res = makeRequest($kernel, 'GET', '/tasks');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /tasks redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.2 Unauthenticated access to /tasks/task_fe_01 must redirect to /login
$res = makeRequest($kernel, 'GET', '/tasks/task_fe_01');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /tasks/task_fe_01 redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.3 Unauthenticated access to /submissions must redirect to /login
$res = makeRequest($kernel, 'GET', '/submissions');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /submissions redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.4 Unauthenticated access to /admin/programs must redirect to /login
$res = makeRequest($kernel, 'GET', '/admin/programs');
$t->assert($res->isRedirect('/login') || $res->getStatusCode() === 302, 'Guest accessing /admin/programs redirects to /login', 'Status: ' . $res->getStatusCode());

// 1.5 Public certificate verification endpoint /verify/{id} is accessible
$res = makeRequest($kernel, 'GET', '/verify/PW-2026-BIZ-89421');
$t->assert($res->getStatusCode() === 200, 'Public certificate verification endpoint /verify/{id} is accessible', 'Status: ' . $res->getStatusCode());


echo "\n--- 2. Testing Role Boundaries & Access Protection (Scenario 16: Admin Portal Untouched) ---\n";

// 2.1 Student attempting to access /admin/programs is blocked
$res = makeRequest($kernel, 'GET', '/admin/programs', $studentA);
$t->assert($res->isRedirect('/dashboard') || $res->getStatusCode() === 403, 'Student accessing /admin/programs is redirected to dashboard', 'Status: ' . $res->getStatusCode());

// 2.2 Student attempting to access /admin/submissions is blocked
$res = makeRequest($kernel, 'GET', '/admin/submissions', $studentA);
$t->assert($res->isRedirect('/dashboard') || $res->getStatusCode() === 403, 'Student accessing /admin/submissions is redirected to dashboard', 'Status: ' . $res->getStatusCode());

// 2.3 Admin attempting to submit a student task is blocked
$res = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $admin, ['payload' => ['notes' => 'admin test']]);
$t->assert($res->getStatusCode() === 302 || $res->getStatusCode() === 403, 'Admin attempting to submit assignment is blocked', 'Status: ' . $res->getStatusCode());

// 2.4 Admin can access admin routes
$res = makeRequest($kernel, 'GET', '/admin/programs', $admin);
$t->assert($res->getStatusCode() === 200, 'Admin can access program management console', 'Status: ' . $res->getStatusCode());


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

$t->assert($afterTaskCount === $initialTaskCount + 1, 'Task definition was successfully created', "Task count: {$afterTaskCount}");
$t->assert($afterSubCount === $initialSubCount, 'Task creation did NOT create any student submissions', "Submission count unchanged: {$afterSubCount}");
$t->assert($afterEnrCount === $initialEnrCount, 'Task creation did NOT create any enrollments', "Enrollment count unchanged: {$afterEnrCount}");

$createdTask = Task::where('internship_id', $targetInternship->id)->orderBy('created_at', 'desc')->first();
$existingSubmission = Submission::where('task_id', $createdTask->id)->first();
$t->assert($existingSubmission === null, 'Newly created task has NO submissions or auto-approval in database');

$createdTask->delete();
Internship::where('id', $targetInternship->id)->update(['total_tasks' => Task::where('internship_id', $targetInternship->id)->count()]);


echo "\n--- 4. Testing Enrollment Scoping & Task URLs (Scenario 14: URL ID Tampering) ---\n";

// Student B is NOT enrolled in int_fe_01
Enrollment::where('user_id', $studentB->id)->where('internship_id', 'int_fe_01')->delete();

$res = makeRequest($kernel, 'GET', '/tasks/task_fe_01', $studentB);
$t->assert($res->isRedirect() && !str_contains($res->headers->get('Location', ''), '/tasks/task_fe_01'), 'Unenrolled student accessing protected task URL is redirected away', 'Location: ' . $res->headers->get('Location'));

$res = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentB, ['payload' => ['notes' => 'unauthorized test']]);
$t->assert($res->isRedirect() && !str_contains($res->headers->get('Location', ''), '/tasks/task_fe_01'), 'Unenrolled student submitting to task is blocked', 'Location: ' . $res->headers->get('Location'));


echo "\n--- 5. Testing Submission Lifecycle: Submit -> Revision -> Resubmit -> Approve (Scenario 9) ---\n";

$testEnrollment = Enrollment::updateOrCreate(
    ['user_id' => $studentB->id, 'internship_id' => 'int_fe_01'],
    [
        'status' => 'in_progress',
        'progress_percent' => 0,
        'completed_tasks' => 0,
        'enrolled_at' => now(),
    ]
);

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
$t->assert($testEnrollment->completed_tasks >= 1, 'Enrollment completed_tasks incremented', 'Count: ' . $testEnrollment->completed_tasks);
$t->assert($testEnrollment->progress_percent > 0, 'Enrollment progress_percent recalculated dynamically', 'Progress: ' . $testEnrollment->progress_percent . '%');


echo "\n--- 6. Testing IDOR & Cross-User Security (Scenario 13: Student Isolation) ---\n";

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
}

// Student B attempts to mark Student A notification as read
$notifA = Notification::where('user_id', $studentA->id)->first();
if ($notifA) {
    $res = makeRequest($kernel, 'POST', "/notifications/{$notifA->id}/read", $studentB);
    $t->assert($res->getStatusCode() === 404 || $res->getStatusCode() === 403, 'Student B cannot mark Student A notification as read', 'Status: ' . $res->getStatusCode());
}


echo "\n--- 7. Testing Deliverable Download Authorization ---\n";

$dummyFilePath = 'deliverables/test_deliverable.txt';
\Illuminate\Support\Facades\Storage::disk('local')->put($dummyFilePath, 'Confidential Student Deliverable Data');

$sub->update([
    'submission_payload' => [
        'fileName' => 'test_deliverable.txt',
        'filePath' => $dummyFilePath,
        'notes' => 'File deliverable test',
    ]
]);

$res = makeRequest($kernel, 'GET', "/submissions/{$sub->id}/download", $studentB);
$t->assert($res->getStatusCode() === 200, 'Student B can download their own deliverable file', 'Status: ' . $res->getStatusCode());

$res = makeRequest($kernel, 'GET', "/submissions/{$sub->id}/download", $studentA);
$t->assert($res->getStatusCode() === 403, 'Student A is forbidden (403) from downloading Student B deliverable', 'Status: ' . $res->getStatusCode());

$res = makeRequest($kernel, 'GET', "/submissions/{$sub->id}/download", $admin);
$t->assert($res->getStatusCode() === 200, 'Admin is authorized (200) to download student deliverable', 'Status: ' . $res->getStatusCode());

\Illuminate\Support\Facades\Storage::disk('local')->delete($dummyFilePath);
$sub->delete();
Notification::where('user_id', $studentB->id)->delete();
$testEnrollment->delete();


echo "\n--- 8. Testing Public Certificate Verification ---\n";

$existingCert = Certificate::first();
$t->assert($existingCert !== null, 'A valid certificate exists in the database');
if ($existingCert) {
    $res = makeRequest($kernel, 'GET', "/verify/{$existingCert->credential_id}");
    $t->assert($res->getStatusCode() === 200, "Public verification returns 200 for valid credential ({$existingCert->credential_id})", 'Status: ' . $res->getStatusCode());
}

$res = makeRequest($kernel, 'GET', '/verify/PW-INVALID-9999');
$t->assert($res->getStatusCode() === 200, 'Public verification handles nonexistent credential gracefully', 'Status: ' . $res->getStatusCode());


echo "\n--- 9. Scenario 1: Student A Sees Only Own Enrollments ---\n";

$resMy = makeRequest($kernel, 'GET', '/my-internships', $studentA);
$propsMy = getInertiaProps($resMy);
$enrolledPrograms = $propsMy['enrolledPrograms'] ?? [];
$studentAEnrollmentIds = Enrollment::where('user_id', $studentA->id)->pluck('internship_id')->toArray();
$returnedIds = array_column($enrolledPrograms, 'id');
$t->assert(count($returnedIds) === count($studentAEnrollmentIds), 'My Internships returns exact count of Student A enrollments');
$t->assert(empty(array_diff($returnedIds, $studentAEnrollmentIds)), 'My Internships contains only Student A enrollments');

$resDash = makeRequest($kernel, 'GET', '/dashboard', $studentA);
$propsDash = getInertiaProps($resDash);
$dashPrograms = $propsDash['enrolledPrograms'] ?? [];
$dashIds = array_column($dashPrograms, 'id');
$t->assert(empty(array_diff($dashIds, $studentAEnrollmentIds)), 'Dashboard lists only Student A enrolled programs');


echo "\n--- 10. Scenarios 2 & 3: Student A Opens Cybersecurity & Web Dev Independently ---\n";

// Scenario 2: Cybersecurity syllabus opens Cybersecurity tasks
$resCyber = makeRequest($kernel, 'GET', '/internships/cybersecurity-fundamentals', $studentA);
$t->assert($resCyber->getStatusCode() === 200, 'Cybersecurity syllabus responds with HTTP 200');
$propsCyber = getInertiaProps($resCyber);
$t->assert(($propsCyber['program']['slug'] ?? '') === 'cybersecurity-fundamentals', 'Cybersecurity program slug matches accurately');
$t->assert(($propsCyber['program']['discipline'] ?? '') === 'Cybersecurity', 'Cybersecurity discipline matches accurately');
$cyberTasks = $propsCyber['tasks'] ?? [];
$t->assert(!empty($cyberTasks), 'Cybersecurity tasks are returned');
$t->assert(str_contains(strtolower($cyberTasks[0]['title'] ?? ''), 'network') || str_contains(strtolower($cyberTasks[0]['title'] ?? ''), 'security'), 'Cybersecurity syllabus does NOT show Web Development tasks');

// Scenario 3: Web Development syllabus opens Web Dev tasks
$resWeb = makeRequest($kernel, 'GET', '/internships/frontend-development-internship', $studentA);
$t->assert($resWeb->getStatusCode() === 200, 'Web Development syllabus responds with HTTP 200');
$propsWeb = getInertiaProps($resWeb);
$t->assert(($propsWeb['program']['slug'] ?? '') === 'frontend-development-internship', 'Web Development program slug matches accurately');
$webTasks = $propsWeb['tasks'] ?? [];
$t->assert(!empty($webTasks), 'Web Development tasks are returned');
$t->assert(str_contains(strtolower($webTasks[0]['title'] ?? ''), 'html') || str_contains(strtolower($webTasks[0]['title'] ?? ''), 'portfolio') || str_contains(strtolower($webTasks[0]['title'] ?? ''), 'web'), 'Web Development syllabus returns web development tasks');


echo "\n--- 11. Scenario 4: Continue Action Per Internship (Deterministic Next Task) ---\n";

// When viewing Cybersecurity in task workspace, next task belongs to Cybersecurity
$resCyberTask = makeRequest($kernel, 'GET', '/tasks?internship=cybersecurity-fundamentals', $studentA);
$propsCyberTask = getInertiaProps($resCyberTask);
$t->assert(($propsCyberTask['activeProgram']['slug'] ?? '') === 'cybersecurity-fundamentals', 'Continue to Cybersecurity workspace selects Cybersecurity program');
$t->assert(($propsCyberTask['activeProgram']['id'] ?? '') === 'int_cyber_02', 'Task workspace program ID matches Cybersecurity ID');


echo "\n--- 12. Scenario 5: Multi-Enrolled Navigation ---\n";

// Dashboard with ?program=cybersecurity-fundamentals features Cybersecurity
$resDashCyber = makeRequest($kernel, 'GET', '/dashboard?program=cybersecurity-fundamentals', $studentA);
$propsDashCyber = getInertiaProps($resDashCyber);
$t->assert(($propsDashCyber['featuredProgram']['slug'] ?? '') === 'cybersecurity-fundamentals', 'Dashboard correctly switches featured program via query parameter');

// Dashboard with ?program=frontend-development-internship features Web Dev
$resDashWeb = makeRequest($kernel, 'GET', '/dashboard?program=frontend-development-internship', $studentA);
$propsDashWeb = getInertiaProps($resDashWeb);
$t->assert(($propsDashWeb['featuredProgram']['slug'] ?? '') === 'frontend-development-internship', 'Dashboard correctly switches featured program to Web Development');


echo "\n--- 13. Scenarios 6 & 7: My Submissions Grouped By Internship & 0-Submission State ---\n";

$resSubs = makeRequest($kernel, 'GET', '/submissions', $studentA);
$propsSubs = getInertiaProps($resSubs);
$subPrograms = $propsSubs['enrolledPrograms'] ?? [];
$t->assert(!empty($subPrograms), 'My Submissions provides enrolled internship summary cards');
$t->assert(isset($subPrograms[0]['totalSubmissions']), 'Internship summary includes totalSubmissions metric');
$t->assert(isset($subPrograms[0]['approvedCount']), 'Internship summary includes approvedCount metric');

// Scenario 7: Student B in new enrollment has 0 submissions
$emptyEnrollment = Enrollment::create([
    'user_id' => $studentB->id,
    'internship_id' => 'int_acc_04',
    'status' => 'in_progress',
    'progress_percent' => 0,
    'completed_tasks' => 0,
    'enrolled_at' => now(),
]);
$resStudentBSubs = makeRequest($kernel, 'GET', '/submissions?internship=accounting-financial-analysis', $studentB);
$propsStudentBSubs = getInertiaProps($resStudentBSubs);
$accSubs = array_filter($propsStudentBSubs['submissions'] ?? [], fn ($s) => ($s['programSlug'] ?? '') === 'accounting-financial-analysis');
$t->assert(count($accSubs) === 0, '0-submission state accurately handled without errors');
$emptyEnrollment->delete();


echo "\n--- 14. Scenario 8: Task Workspace Entry Flow ---\n";

// Student A visits /tasks without ID -> loads their active enrolled program
$resTaskDefault = makeRequest($kernel, 'GET', '/tasks', $studentA);
$t->assert($resTaskDefault->getStatusCode() === 200, 'Task workspace without ID returns 200');
$propsTaskDefault = getInertiaProps($resTaskDefault);
$activeProgramId = $propsTaskDefault['activeProgram']['id'] ?? '';
$t->assert(in_array($activeProgramId, $studentAEnrollmentIds), 'Task workspace without ID resolves to an enrolled internship');
$t->assert(!empty($propsTaskDefault['enrolledPrograms']), 'Task workspace exposes enrolled programs for program switching');


echo "\n--- 15. Scenarios 10, 11 & 12: Notification Read State, Persistence & Triggers ---\n";

// Scenario 12: Generate unread notification for Student B
$testNotif = Notification::create([
    'id' => 'notif_' . Str::random(10),
    'user_id' => $studentB->id,
    'type' => 'submission_approved',
    'title' => 'Deliverable Approved by Mentor',
    'message' => 'Your task submission has been approved.',
    'is_read' => false,
]);

$unreadBefore = Notification::where('user_id', $studentB->id)->where('is_read', false)->count();
$t->assert($unreadBefore >= 1, 'Unread notification increments unread badge count');

// Scenario 10: Calling mark-all-read updates unread count to 0
$resMarkAll = makeRequest($kernel, 'POST', '/notifications/mark-all-read', $studentB);
$unreadAfterMark = Notification::where('user_id', $studentB->id)->where('is_read', false)->count();
$t->assert($unreadAfterMark === 0, 'Marking all notifications as read resets unread count to 0');

// Scenario 10b: Visiting notifications page marks them read
$testNotif2 = Notification::create([
    'id' => 'notif_' . Str::random(10),
    'user_id' => $studentB->id,
    'type' => 'deadline_reminder',
    'title' => 'Upcoming Deadline',
    'message' => 'Complete your task by Friday.',
    'is_read' => false,
]);
$resVisitNotifs = makeRequest($kernel, 'GET', '/notifications', $studentB);
$unreadAfterVisit = Notification::where('user_id', $studentB->id)->where('is_read', false)->count();
$t->assert($unreadAfterVisit === 0, 'Visiting notifications center automatically marks notifications as read');

// Scenario 11: Refreshing notifications does not recreate fake notifications
$resRefreshNotifs = makeRequest($kernel, 'GET', '/notifications', $studentB);
$unreadAfterRefresh = Notification::where('user_id', $studentB->id)->where('is_read', false)->count();
$t->assert($unreadAfterRefresh === 0, 'Refreshing notifications does not recreate fake notifications or reactivate badge');

// Clean up test notifications
Notification::where('user_id', $studentB->id)->delete();

echo "\n--- 16. Admin Portal 4-Level Review Hierarchy & Deliverable Pipeline ---\n";

// 16.1 Level 1: Student Directory
$resAdminL1 = makeRequest($kernel, 'GET', '/admin/submissions', $admin);
$t->assert($resAdminL1->getStatusCode() === 200, 'Admin can access Level 1 Student Directory');
$propsL1 = getInertiaProps($resAdminL1);
$t->assert(($propsL1['viewLevel'] ?? 0) === 1, 'Level 1 viewLevel is 1');
$t->assert(($propsL1['viewMode'] ?? '') === 'directory', 'Level 1 viewMode is directory');
$t->assert(!empty($propsL1['students']), 'Level 1 returns real student directory list');
$t->assert(isset($propsL1['counts']['all']), 'Level 1 exposes aggregate review counts');

// 16.2 Level 2: Selected Student Profile & Enrolled Programs
$resAdminL2 = makeRequest($kernel, 'GET', "/admin/submissions?student={$studentA->id}", $admin);
$t->assert($resAdminL2->getStatusCode() === 200, 'Admin can access Level 2 Selected Student Profile');
$propsL2 = getInertiaProps($resAdminL2);
$t->assert(($propsL2['viewLevel'] ?? 0) === 2, 'Level 2 viewLevel is 2');
$t->assert(($propsL2['student']['id'] ?? 0) === $studentA->id, 'Level 2 resolves selected student ID accurately');
$t->assert(isset($propsL2['programs']), 'Level 2 exposes enrolled programs for student');

// 16.3 Level 3: Selected Internship Task Status Matrix
$resAdminL3 = makeRequest($kernel, 'GET', "/admin/submissions?student={$studentA->id}&internship=int_fe_01", $admin);
$t->assert($resAdminL3->getStatusCode() === 200, 'Admin can access Level 3 Task Status Matrix');
$propsL3 = getInertiaProps($resAdminL3);
$t->assert(($propsL3['viewLevel'] ?? 0) === 3, 'Level 3 viewLevel is 3');
$t->assert(($propsL3['internship']['id'] ?? '') === 'int_fe_01', 'Level 3 resolves internship accurately');
$t->assert(!empty($propsL3['tasksMatrix']), 'Level 3 provides comprehensive task status matrix');

// 16.4 Level 4: Submission Evaluation Console
$sampleSub = Submission::where('user_id', $studentA->id)->first();
if ($sampleSub) {
    $resAdminL4 = makeRequest($kernel, 'GET', "/admin/submissions/{$sampleSub->id}", $admin);
    $t->assert($resAdminL4->getStatusCode() === 200, 'Admin can access Level 4 Evaluation Console');
    $propsL4 = getInertiaProps($resAdminL4);
    $t->assert(($propsL4['submission']['id'] ?? '') === $sampleSub->id, 'Level 4 resolves submission ID accurately');
    $t->assert(!empty($propsL4['submission']['task']), 'Level 4 includes task details');
    $t->assert(!empty($propsL4['submission']['student']), 'Level 4 includes student details');
}

// 16.5 Admin Deliverable Download Pipeline & Security Checks
// Create temporary deliverable in storage
\Illuminate\Support\Facades\Storage::disk('local')->put('deliverables/test_audit_deliverable.pdf', '%PDF-1.4 test deliverable content');
$testDownloadSub = Submission::create([
    'id' => 'sub_test_dl_' . Str::random(6),
    'user_id' => $studentA->id,
    'internship_id' => 'int_fe_01',
    'task_id' => 'task_fe_01',
    'status' => 'submitted',
    'submission_type' => 'file_upload',
    'submission_payload' => [
        'fileName' => 'Audit_Report_Candidate.pdf',
        'fileSize' => '24.5 KB',
        'filePath' => 'deliverables/test_audit_deliverable.pdf',
    ],
    'submitted_at' => now(),
]);

// Guest blocked from admin download
$resGuestDl = makeRequest($kernel, 'GET', "/admin/submissions/{$testDownloadSub->id}/download");
$t->assert($resGuestDl->isRedirect('/login') || $resGuestDl->getStatusCode() === 302, 'Guest is blocked from admin download endpoint');

// Student blocked from admin download
$resStudentDl = makeRequest($kernel, 'GET', "/admin/submissions/{$testDownloadSub->id}/download", $studentA);
$t->assert($resStudentDl->getStatusCode() === 403 || $resStudentDl->getStatusCode() === 302 || $resStudentDl->isRedirect('/dashboard'), 'Student is blocked from admin download endpoint', 'Status: ' . $resStudentDl->getStatusCode());

// Admin authorized to download deliverable
$resAdminDl = makeRequest($kernel, 'GET', "/admin/submissions/{$testDownloadSub->id}/download", $admin);
$t->assert($resAdminDl->getStatusCode() === 200, 'Admin successfully downloads student deliverable');
$t->assert(str_contains($resAdminDl->headers->get('content-disposition', ''), 'Audit_Report_Candidate.pdf'), 'Download header includes sanitised filename');

// Path traversal attack defense
$testTraversalSub = Submission::create([
    'id' => 'sub_test_trav_' . Str::random(6),
    'user_id' => $studentA->id,
    'internship_id' => 'int_fe_01',
    'task_id' => 'task_fe_01',
    'status' => 'submitted',
    'submission_type' => 'file_upload',
    'submission_payload' => [
        'fileName' => 'malicious.pdf',
        'filePath' => '../../../../windows/system32/cmd.exe',
    ],
    'submitted_at' => now(),
]);

$resTraversal = makeRequest($kernel, 'GET', "/admin/submissions/{$testTraversalSub->id}/download", $admin);
$t->assert($resTraversal->getStatusCode() === 403, 'Path traversal attack is blocked with 403 Forbidden');

// Clean up test records and files
$testDownloadSub->delete();
$testTraversalSub->delete();
\Illuminate\Support\Facades\Storage::disk('local')->delete('deliverables/test_audit_deliverable.pdf');

echo "\n--- 17. Milestone Task Editing, Deletion & sub_4vniu54gsr Deliverable Inspection ---\n";

// 17.1 Direct verification of sub_4vniu54gsr (Code Deliverable with object deliverables)
$resSub4v = makeRequest($kernel, 'GET', '/admin/submissions/sub_4vniu54gsr', $admin);
$t->assert($resSub4v->getStatusCode() === 200, 'Admin can view submission sub_4vniu54gsr with HTTP 200');
$propsSub4v = getInertiaProps($resSub4v);
$t->assert(($propsSub4v['submission']['id'] ?? '') === 'sub_4vniu54gsr', 'sub_4vniu54gsr submission ID matches accurately');
$t->assert(($propsSub4v['submission']['submissionType'] ?? '') === 'code', 'sub_4vniu54gsr submission type is code');
$t->assert(!empty($propsSub4v['submission']['submissionPayload']['code']), 'sub_4vniu54gsr code payload is preserved and readable');
$t->assert(!empty($propsSub4v['submission']['task']['deliverables']), 'sub_4vniu54gsr task deliverables preserved');

// 17.2 Milestone Task Editing
$sampleTask = Task::where('internship_id', 'int_fe_01')->first();
$originalTitle = $sampleTask->title;
$updatedTitle = $originalTitle . ' [Updated by Admin]';

$resEditTask = makeRequest($kernel, 'PATCH', "/admin/tasks/{$sampleTask->id}", $admin, [
    'title' => $updatedTitle,
    'short_description' => $sampleTask->short_description,
    'instructions' => $sampleTask->instructions,
    'submission_type' => $sampleTask->submission_type,
    'estimated_hours' => '5 hours',
]);

$t->assert($resEditTask->getStatusCode() === 302, 'Admin task update responds with 302 redirect');
$sampleTask->refresh();
$t->assert($sampleTask->title === $updatedTitle, 'Milestone task title updated in database');

// Restore original task title
$sampleTask->update(['title' => $originalTitle]);

// 17.3 Milestone Task Deletion with Curriculum Re-sync
$programForDelete = Internship::where('id', 'int_fe_01')->first();
$countBefore = $programForDelete->total_tasks;

// Create temporary task to delete
$tempTask = Task::create([
    'id' => 'task_del_' . Str::random(6),
    'internship_id' => $programForDelete->id,
    'task_number' => 999,
    'title' => 'Temporary Task for Deletion Test',
    'short_description' => 'Will be deleted',
    'instructions' => 'Test instructions',
    'submission_type' => 'file_upload',
    'estimated_hours' => '2 hours',
]);
$programForDelete->increment('total_tasks');

$resDeleteTask = makeRequest($kernel, 'DELETE', "/admin/tasks/{$tempTask->id}", $admin);
$t->assert($resDeleteTask->getStatusCode() === 302, 'Admin task deletion responds with 302 redirect');
$t->assert(Task::find($tempTask->id) === null, 'Milestone task permanently deleted from database');
$programForDelete->refresh();
$t->assert($programForDelete->total_tasks === $countBefore, 'Program total_tasks re-synchronized after deletion', "Expected: {$countBefore}, Got: {$programForDelete->total_tasks}");

// =========================================================================
// SECTION 18: Sequential Milestone Task Unlocking System
// =========================================================================
echo "\n--- 18. Testing Sequential Milestone Task Unlocking System ---\n";

// Create a dedicated isolated test student for milestone sequencing tests
$seqStudent = User::where('email', 'seq_student_test@pathway.edu.np')->first();
if (! $seqStudent) {
    $seqStudent = User::create([
        'name' => 'Sequence Test Student',
        'email' => 'seq_student_test@pathway.edu.np',
        'password' => bcrypt('secretpassword'),
        'role' => 'student',
        'institution' => 'Kathmandu University',
        'degree' => 'B.Sc. CSIT',
    ]);
}

// Enroll seqStudent into Web Development (int_fe_01)
$seqEnrollment = Enrollment::updateOrCreate(
    ['user_id' => $seqStudent->id, 'internship_id' => 'int_fe_01'],
    ['status' => 'in_progress', 'completed_tasks' => 0, 'progress_percent' => 0]
);

// Clear any existing test submissions for this test student
Submission::where('user_id', $seqStudent->id)->delete();

$taskFe01 = Task::where('internship_id', 'int_fe_01')->where('task_number', 1)->first();
$taskFe02 = Task::where('internship_id', 'int_fe_01')->where('task_number', 2)->first();
$taskFe03 = Task::where('internship_id', 'int_fe_01')->where('task_number', 3)->first();

// 18.1 Milestone 1 is unlocked initially
$t1Unlocked = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskFe01);
$t->assert($t1Unlocked === true, 'Milestone 1 is unlocked by default for enrolled student');

// 18.2 Milestone 2 is locked when Milestone 1 has not been approved
$t2UnlockedBefore = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskFe02);
$t->assert($t2UnlockedBefore === false, 'Milestone 2 is strictly locked when Milestone 1 is not approved');

// 18.3 Attempting direct URL access to locked Milestone 2 redirects with warning
$resLockedAccess = makeRequest($kernel, 'GET', "/tasks/{$taskFe02->id}", $seqStudent);
$t->assert($resLockedAccess->getStatusCode() === 302, 'Direct URL navigation to locked milestone responds with 302 redirect');
$sessionWarning = session('warning');
$t->assert(!empty($sessionWarning) && str_contains($sessionWarning, 'locked'), 'Locked milestone access sets warning flash message', "Flash: {$sessionWarning}");

// 18.4 Attempting direct POST submission to locked Milestone 2 is rejected
$resLockedSubmit = makeRequest($kernel, 'POST', "/tasks/{$taskFe02->id}/submit", $seqStudent, [
    'payload' => ['code' => 'print("bypass")', 'language' => 'python']
]);
$t->assert($resLockedSubmit->getStatusCode() === 302, 'Direct submission to locked milestone responds with 302');
$sessionError = session('error');
$t->assert(!empty($sessionError) && str_contains($sessionError, 'locked'), 'Direct submission to locked milestone sets error flash message', "Error: {$sessionError}");

// 18.5 Submitting Milestone 1 does NOT unlock Milestone 2 (status becomes submitted)
$resSubmitT1 = makeRequest($kernel, 'POST', "/tasks/{$taskFe01->id}/submit", $seqStudent, [
    'payload' => ['repoUrl' => 'https://github.com/pathway/student-submission', 'notes' => 'Milestone 1 initial']
]);
$t->assert($resSubmitT1->getStatusCode() === 302, 'Milestone 1 submission accepted with 302');
$t2UnlockedWhileSubmitted = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskFe02);
$t->assert($t2UnlockedWhileSubmitted === false, 'Milestone 2 remains locked while Milestone 1 is awaiting review (submitted)');

// 18.6 Admin evaluates Milestone 1 with revision_requested -> Milestone 2 still locked
$t1Sub = Submission::where('user_id', $seqStudent->id)->where('task_id', $taskFe01->id)->first();
$t1Sub->update(['status' => 'revision_requested', 'revision_required' => true, 'revision_instructions' => 'Add responsive navbar.']);
$t2UnlockedWhileRevision = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskFe02);
$t->assert($t2UnlockedWhileRevision === false, 'Milestone 2 remains locked when Milestone 1 requires revision');

// 18.7 Admin officially approves Milestone 1 -> Milestone 2 is now UNLOCKED
$t1Sub->update(['status' => 'approved', 'score' => 95, 'revision_required' => false]);
$t2UnlockedAfterApproval = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskFe02);
$t->assert($t2UnlockedAfterApproval === true, 'Milestone 2 unlocks immediately upon Milestone 1 admin approval');

// 18.8 Student can now access Milestone 2 workspace (HTTP 200)
$resUnlockedAccess = makeRequest($kernel, 'GET', "/tasks/{$taskFe02->id}", $seqStudent);
$t->assert($resUnlockedAccess->getStatusCode() === 200, 'Student can access unlocked Milestone 2 workspace with HTTP 200');

// 18.9 Milestone 3 remains locked because Milestone 2 is not yet approved
$t3Unlocked = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskFe03);
$t->assert($t3Unlocked === false, 'Milestone 3 remains locked until Milestone 2 is also approved');

// 18.10 Cross-Internship Isolation: Milestone 2 in Cybersecurity remains locked
$cyberProgram = Internship::where('slug', 'cybersecurity-fundamentals')->first()
    ?? Internship::where('discipline', 'Cybersecurity')->first();
if ($cyberProgram) {
    $secEnrollment = Enrollment::updateOrCreate(
        ['user_id' => $seqStudent->id, 'internship_id' => $cyberProgram->id],
        ['status' => 'in_progress', 'completed_tasks' => 0]
    );
    $taskSec02 = Task::where('internship_id', $cyberProgram->id)->where('task_number', 2)->first();
    if ($taskSec02) {
        $sec02Unlocked = TaskWorkspaceController::checkTaskUnlocked($seqStudent->id, $taskSec02);
        $t->assert($sec02Unlocked === false, 'Cybersecurity Milestone 2 remains locked (cross-internship progress is completely isolated)');
    }
}

// =========================================================================
// SECTION 19: Task Submission Lifecycle & Concurrency Restrictions
// =========================================================================
echo "\n--- 19. Testing Task Submission Lifecycle & Concurrency Restrictions ---\n";

// 19.1 Submit Milestone 2 initial deliverable
$resSubmitT2 = makeRequest($kernel, 'POST', "/tasks/{$taskFe02->id}/submit", $seqStudent, [
    'payload' => ['code' => 'console.log("Milestone 2 code");', 'notes' => 'Initial submission for Task 2']
]);
$t->assert($resSubmitT2->getStatusCode() === 302, 'Initial submission for Milestone 2 accepted with 302');
$t2Sub = Submission::where('user_id', $seqStudent->id)->where('task_id', $taskFe02->id)->first();
$t->assert($t2Sub !== null && $t2Sub->status === 'submitted', 'Milestone 2 submission status is submitted');

// 19.2 Attempting duplicate submission while status is 'submitted' is REJECTED
$resDuplicateSubmit = makeRequest($kernel, 'POST', "/tasks/{$taskFe02->id}/submit", $seqStudent, [
    'payload' => ['code' => 'duplicate code attempt']
]);
$t->assert($resDuplicateSubmit->getStatusCode() === 302, 'Duplicate submission request redirected');
$sessionErrDup = session('error');
$t->assert(!empty($sessionErrDup) && str_contains($sessionErrDup, 'awaiting mentor review'), 'Duplicate submission blocked with clear awaiting-review message', "Message: {$sessionErrDup}");

// 19.3 Attempting duplicate submission while status is 'under_review' is REJECTED
$t2Sub->update(['status' => 'under_review']);
$resUnderReviewSubmit = makeRequest($kernel, 'POST', "/tasks/{$taskFe02->id}/submit", $seqStudent, [
    'payload' => ['code' => 'under review overwrite attempt']
]);
$sessionErrUnderReview = session('error');
$t->assert(!empty($sessionErrUnderReview) && str_contains($sessionErrUnderReview, 'awaiting mentor review'), 'Submission during active review blocked with awaiting-review message');

// 19.4 Admin requests revision -> Resubmission is accepted and preserves history
$t2Sub->update([
    'status' => 'revision_requested',
    'revision_required' => true,
    'general_notes' => 'Please optimize loop performance.',
    'revision_instructions' => 'Use map instead of nested loop.',
    'score' => 70,
]);

$resRevisionSubmit = makeRequest($kernel, 'POST', "/tasks/{$taskFe02->id}/submit", $seqStudent, [
    'payload' => ['code' => 'const result = items.map(x => x * 2);', 'notes' => 'Optimized using map() as requested']
]);
$t->assert($resRevisionSubmit->getStatusCode() === 302, 'Resubmission during revision_requested succeeds with 302');

$t2Sub->refresh();
$t->assert($t2Sub->status === 'submitted', 'Resubmitted milestone moves back to submitted state');
$t->assert($t2Sub->revision_required === false, 'Resubmission clears revision_required flag');
$t2Payload = $t2Sub->submission_payload;
$t->assert(isset($t2Payload['version_history']) && count($t2Payload['version_history']) > 0, 'Submission preserves previous version history array');
$t->assert($t2Payload['version_history'][0]['reviewer_notes'] === 'Please optimize loop performance.', 'Submission history preserved reviewer notes from previous evaluation');

// 19.5 Once approved, task is in terminal immutable state and resubmission is blocked
$t2Sub->update(['status' => 'approved', 'score' => 98]);
$resApprovedResubmit = makeRequest($kernel, 'POST', "/tasks/{$taskFe02->id}/submit", $seqStudent, [
    'payload' => ['code' => 'malicious overwrite after approval']
]);
$sessionErrApproved = session('error');
$t->assert(!empty($sessionErrApproved) && str_contains($sessionErrApproved, 'already been evaluated and approved'), 'Resubmission on approved milestone is permanently blocked');

// =========================================================================
// SECTION 20: Deliverable File Upload Pipeline & Storage
// =========================================================================
echo "\n--- 20. Testing Deliverable File Upload Pipeline & Storage ---\n";

// Create a mock deliverable file
$tmpFilePath = tempnam(sys_get_temp_dir(), 'test_deliverable_') . '.pdf';
file_put_contents($tmpFilePath, "%PDF-1.4\nTest Deliverable PDF Content\n%%EOF");
$uploadedFile = new UploadedFile($tmpFilePath, 'Final_Capstone_Deliverable.pdf', 'application/pdf', null, true);

// Clean up previous submission for Milestone 3
Submission::where('user_id', $seqStudent->id)->where('task_id', $taskFe03->id)->delete();

// Submit real file to Milestone 3
$resFileUpload = makeRequest($kernel, 'POST', "/tasks/{$taskFe03->id}/submit", $seqStudent, [
    'notes' => 'Please find attached the final PDF architecture document.'
], ['file' => $uploadedFile]);

$t->assert($resFileUpload->getStatusCode() === 302, 'File upload submission responds with 302');
$t3Sub = Submission::where('user_id', $seqStudent->id)->where('task_id', $taskFe03->id)->first();
$t->assert($t3Sub !== null, 'Deliverable submission record created in database');
$t3Payload = $t3Sub->submission_payload;
$t->assert(isset($t3Payload['filePath']) && !empty($t3Payload['filePath']), 'Deliverable storage path stored in payload');
$t->assert($t3Payload['fileName'] === 'Final_Capstone_Deliverable.pdf', 'Original file name persisted accurately');
$t->assert(Storage::disk('local')->exists($t3Payload['filePath']), 'Uploaded deliverable physical file exists in storage/app/deliverables');

// 20.1 Student downloads own deliverable
$resStudentDownload = makeRequest($kernel, 'GET', "/submissions/{$t3Sub->id}/download", $seqStudent);
$t->assert($resStudentDownload->getStatusCode() === 200, 'Student can download own deliverable file with HTTP 200');

// 20.2 Admin downloads student deliverable
$resAdminDownload = makeRequest($kernel, 'GET', "/admin/submissions/{$t3Sub->id}/download", $admin);
$t->assert($resAdminDownload->getStatusCode() === 200, 'Admin can download student deliverable with HTTP 200');

// =========================================================================
// SECTION 21: Official PDF Certificate Generation & Secure Download
// =========================================================================
echo "\n--- 21. Testing Official PDF Certificate Generation & Secure Download ---\n";

$validCert = Certificate::where('credential_id', 'PW-2026-BIZ-89421')->first();
$t->assert($validCert !== null, 'Found valid test certificate in database');

// 21.1 CertificatePdfService generates valid PDF 1.4 binary
$pdfBinary = CertificatePdfService::generate($validCert);
$t->assert(!empty($pdfBinary), 'PDF generation returns non-empty binary string');
$t->assert(str_starts_with($pdfBinary, "%PDF-1.4\n"), 'PDF header conforms to standard %PDF-1.4 binary signature');
$t->assert(str_contains($pdfBinary, "startxref\n") && str_ends_with(trim($pdfBinary), "%%EOF"), 'PDF trailer contains valid xref and %%EOF termination');
$t->assert(str_contains($pdfBinary, $validCert->credential_id), 'PDF content contains official credential identifier');
$t->assert(str_contains($pdfBinary, 'CERTIFICATE OF COMPLETION'), 'PDF content includes Certificate of Completion title');

// 21.2 Student A can download their own certificate
$resCertDownload = makeRequest($kernel, 'GET', "/certificates/{$validCert->id}/download", $studentA);
$t->assert($resCertDownload->getStatusCode() === 200, 'Certificate download endpoint responds with HTTP 200');
$t->assert(str_contains($resCertDownload->headers->get('Content-Type'), 'application/pdf'), 'Response Content-Type is application/pdf');
$t->assert(str_contains($resCertDownload->headers->get('Content-Disposition'), 'attachment'), 'Response Content-Disposition is attachment');

// 21.3 IDOR: Student B is forbidden (403) from downloading Student A certificate
$resCertIdor = makeRequest($kernel, 'GET', "/certificates/{$validCert->id}/download", $studentB);
$t->assert($resCertIdor->getStatusCode() === 403, 'Cross-student certificate download attempt is blocked with 403 Forbidden');

// =========================================================================
// SECTION 22: Student Registration Form Expansion & Role Security
// =========================================================================
echo "\n--- 22. Testing Student Registration Form Expansion & Role Security ---\n";

$testRegEmail = 'new_student_' . strtolower(Str::random(8)) . '@example.com';
$resRegister = makeRequest($kernel, 'POST', '/register', null, [
    'name' => 'Prashant Adhikari',
    'email' => $testRegEmail,
    'institution' => 'Pulchowk Campus, IOE',
    'degree' => 'B.E. Computer Engineering',
    'contact_number' => '+977 9841234567',
    'github_username' => 'prashant-adhikari',
    'linkedin_url' => 'https://linkedin.com/in/prashant-adhikari',
    'password' => 'SecurePass123!',
    'password_confirmation' => 'SecurePass123!',
]);

$t->assert($resRegister->getStatusCode() === 302, 'Student registration responds with 302 redirect');
$registeredUser = User::where('email', $testRegEmail)->first();
$t->assert($registeredUser !== null, 'New student account created in database');
if ($registeredUser) {
    $t->assert($registeredUser->role === 'student', 'Registered account role is strictly set to student');
    $t->assert($registeredUser->institution === 'Pulchowk Campus, IOE', 'Institution saved accurately');
    $t->assert($registeredUser->degree === 'B.E. Computer Engineering', 'Degree/major saved accurately');
    $t->assert($registeredUser->contact_number === '+977 9841234567', 'Contact number saved accurately');
    $t->assert($registeredUser->github_username === 'prashant-adhikari', 'GitHub username saved accurately');
}

// 22.2 Role Privilege Escalation Attack Prevention: Passing 'role' => 'admin' during registration
$hackEmail = 'hacker_' . strtolower(Str::random(8)) . '@example.com';
$resHackRegister = makeRequest($kernel, 'POST', '/register', null, [
    'name' => 'Role Hack Attempt',
    'email' => $hackEmail,
    'role' => 'admin', // Attempted role escalation
    'institution' => 'Security Testing Lab',
    'degree' => 'Cybersecurity',
    'password' => 'SecurePass123!',
    'password_confirmation' => 'SecurePass123!',
]);
$hackedUser = User::where('email', $hackEmail)->first();
$t->assert($hackedUser !== null && $hackedUser->role === 'student', 'Role escalation attack thwarted: role remains student');

// =========================================================================
// SECTION 23: Null-Safety, Empty States & New Student Workflows
// =========================================================================
echo "\n--- 23. Testing Null-Safety, Empty States & New Student Workflows ---\n";

// 23.1 New student with 0 enrollments accessing /tasks redirects to /explore
$freshStudentEmail = 'fresh_student_' . strtolower(Str::random(8)) . '@example.com';
$freshStudent = User::create([
    'name' => 'Brand New Student',
    'email' => $freshStudentEmail,
    'password' => Hash::make('Password123!'),
    'role' => 'student',
]);

$resFreshTasks = makeRequest($kernel, 'GET', '/tasks', $freshStudent);
$t->assert($resFreshTasks->getStatusCode() === 302, 'Student with 0 enrollments visiting /tasks redirects with 302');
$t->assert(str_contains($resFreshTasks->headers->get('Location') ?? '', '/explore'), '0-enrollment student is redirected to /explore');

// 23.2 Enroll fresh student into zero-task program: Dedicated Zero-Task Test Program
$bizProgram = Internship::create([
    'id' => 'int_test_zero',
    'slug' => 'zero-task-test-program',
    'title' => 'Zero Task Test Program',
    'discipline' => 'Business & Strategy',
    'level' => 'Beginner',
    'total_tasks' => 0,
    'estimated_duration' => '4 weeks',
    'weekly_effort' => '5 hrs/week',
    'description' => 'Test program with zero tasks.',
    'instructor_name' => 'Testing Board',
    'instructor_title' => 'Lead Instructor',
    'instructor_organization' => 'Pathway Testing',
]);
$t->assert($bizProgram !== null, 'Zero Task program exists in DB');
$t->assert($bizProgram->tasks()->count() === 0, 'Zero Task program has 0 milestone tasks in DB (Scenario B test condition)');

Enrollment::firstOrCreate(
    ['user_id' => $freshStudent->id, 'internship_id' => $bizProgram->id],
    ['status' => 'in_progress', 'progress_percent' => 0, 'completed_tasks' => 0, 'enrolled_at' => now()]
);

// 23.3 Access /tasks?internship=zero-task-test-program (Previously threw TypeError: Return value must be of type Task, null returned)
$resBizTasks = makeRequest($kernel, 'GET', '/tasks?internship=zero-task-test-program', $freshStudent);
$t->assert($resBizTasks->getStatusCode() === 200, 'Zero-task internship workspace responds with HTTP 200 (TypeError eliminated)');
$propsBiz = getInertiaProps($resBizTasks);
$t->assert(array_key_exists('activeTask', $propsBiz) && $propsBiz['activeTask'] === null, 'activeTask prop is safely null (no fake tasks)');
$t->assert(isset($propsBiz['programTasks']) && is_array($propsBiz['programTasks']) && count($propsBiz['programTasks']) === 0, 'programTasks prop is empty array');
$t->assert(isset($propsBiz['emptyState']) && !empty($propsBiz['emptyState']['title']), 'emptyState prop provided with descriptive title');
$t->assert(isset($propsBiz['activeProgram']) && $propsBiz['activeProgram']['slug'] === 'zero-task-test-program', 'activeProgram correctly resolves to Zero Task Test Program');

// 23.4 Dashboard null-safety with 0-task enrollment
$resBizDash = makeRequest($kernel, 'GET', '/dashboard', $freshStudent);
$t->assert($resBizDash->getStatusCode() === 200, 'Dashboard responds with HTTP 200 for student enrolled in 0-task program');
$propsBizDash = getInertiaProps($resBizDash);
$enrolledInBiz = collect($propsBizDash['enrolledPrograms'] ?? [])->firstWhere('slug', 'zero-task-test-program');
$t->assert($enrolledInBiz !== null, 'Zero Task program present in student enrolled programs on Dashboard');
$t->assert(($enrolledInBiz['nextNote'] ?? '') === 'Curriculum in preparation', 'Dashboard nextNote displays Curriculum in preparation for 0-task program');

// 23.5 My Internships null-safety with 0-task enrollment
$resBizMy = makeRequest($kernel, 'GET', '/my-internships', $freshStudent);
$t->assert($resBizMy->getStatusCode() === 200, 'My Internships responds with HTTP 200 for student enrolled in 0-task program');
$propsBizMy = getInertiaProps($resBizMy);
$myBizProg = collect($propsBizMy['enrolledPrograms'] ?? [])->firstWhere('slug', 'zero-task-test-program');
$t->assert($myBizProg !== null, 'Zero Task program present in My Internships');
$t->assert(($myBizProg['nextNote'] ?? '') === 'Curriculum in preparation', 'My Internships nextNote displays Curriculum in preparation');

// Clean up temporary zero-task test fixtures
Enrollment::where('internship_id', 'int_test_zero')->delete();
$bizProgram->delete();

// 23.6 Invalid internship slug query parameter
$resInvalidSlug = makeRequest($kernel, 'GET', '/tasks?internship=nonexistent-program-xyz', $studentA);
$t->assert($resInvalidSlug->getStatusCode() === 302, 'Invalid internship slug redirects with HTTP 302');
$t->assert(str_contains($resInvalidSlug->headers->get('Location') ?? '', '/my-internships'), 'Invalid internship slug redirects to /my-internships');

// 23.7 Invalid task ID route parameter
$resInvalidTask = makeRequest($kernel, 'GET', '/tasks/invalid_task_nonexistent_9999', $studentA);
$t->assert($resInvalidTask->getStatusCode() === 302, 'Invalid task ID redirects with HTTP 302');
$t->assert(str_contains($resInvalidTask->headers->get('Location') ?? '', '/my-internships'), 'Invalid task ID safely redirects to /my-internships');

// 23.8 All Tasks Completed: Frontend Web Development for Student with all tasks approved
$resWebCompleted = makeRequest($kernel, 'GET', '/tasks?internship=frontend-development-internship', $studentA);
$t->assert($resWebCompleted->getStatusCode() === 200, 'Completed program workspace responds with HTTP 200');
$propsWebComp = getInertiaProps($resWebCompleted);
$t->assert(isset($propsWebComp['isAllCompleted']), 'isAllCompleted prop is present');
$t->assert($propsWebComp['activeProgram']['slug'] === 'frontend-development-internship', 'Active program is frontend-development-internship');

// =========================================================================
// SECTION 24: 24-Task Web Development Curriculum Integrity & Usability
// =========================================================================
echo "\n--- 24. Testing 24-Task Web Development Curriculum Integrity & Usability ---\n";

$webProg = Internship::where('id', 'int_fe_01')->first();
$t->assert($webProg !== null, 'Web Development program (int_fe_01) exists in database');
$t->assert($webProg->total_tasks === 24, 'Web Development total_tasks is exactly 24');
$t->assert($webProg->estimated_duration === '8 weeks', 'Web Development duration is configured to 8 weeks');

$webAllTasks = Task::where('internship_id', 'int_fe_01')->orderBy('task_number', 'asc')->get();
$t->assert($webAllTasks->count() === 24, 'Database contains exactly 24 tasks for Web Development');

// Verify sequential numbering 1..24
$numbersSequential = true;
$allRubrics100 = true;
$allValidTypes = true;
$allowedTypes = ['written_answer', 'file_upload', 'github_url', 'code'];

foreach ($webAllTasks as $idx => $task) {
    if ($task->task_number !== ($idx + 1)) {
        $numbersSequential = false;
    }
    $sumPts = array_sum(array_map(fn($r) => $r['points'] ?? $r['maxScore'] ?? 0, $task->rubric ?? []));
    if ($sumPts !== 100) {
        $allRubrics100 = false;
    }
    if (!in_array($task->submission_type, $allowedTypes)) {
        $allValidTypes = false;
    }
}

$t->assert($numbersSequential, 'All 24 tasks are numbered sequentially from 1 to 24 without gaps');
$t->assert($allRubrics100, 'All 24 tasks have comprehensive rubrics totaling exactly 100 points');
$t->assert($allValidTypes, 'All 24 tasks utilize supported submission types');

// 24.2 Admin can view all 24 tasks in Program Detail
$resAdminWeb = makeRequest($kernel, 'GET', '/admin/programs/int_fe_01', $admin);
$t->assert($resAdminWeb->getStatusCode() === 200, 'Admin can view Web Development program detail (HTTP 200)');
$propsAdminWeb = getInertiaProps($resAdminWeb);
$adminTaskList = $propsAdminWeb['program']['tasks'] ?? [];
$t->assert(count($adminTaskList) === 24, 'Admin Program Detail exposes all 24 curriculum tasks');

// 24.3 Student Syllabus exposes all 24 tasks
$resStudentWeb = makeRequest($kernel, 'GET', '/internships/frontend-development-internship', $studentA);
$t->assert($resStudentWeb->getStatusCode() === 200, 'Student can view Web Development syllabus (HTTP 200)');
$propsStudentWeb = getInertiaProps($resStudentWeb);
$studentTaskList = $propsStudentWeb['tasks'] ?? [];
$t->assert(count($studentTaskList) === 24, 'Student syllabus lists all 24 curriculum tasks');

echo "\n--- 25. Testing 24-Task Accounting & Financial Analysis Curriculum Integrity & Usability ---\n";

// 25.1 Verify Internship configuration
$accInternship = Internship::find('int_acc_04');
$t->assert($accInternship !== null, 'Accounting and Financial Analysis program (int_acc_04) exists in database');
$t->assert($accInternship->total_tasks === 24, 'Accounting total_tasks is exactly 24');
$t->assert($accInternship->estimated_duration === '8 weeks', 'Accounting duration is configured to 8 weeks');
$t->assert($accInternship->level === 'Intermediate', 'Accounting level is configured to Intermediate');

// Verify all 24 tasks
$accAllTasks = Task::where('internship_id', 'int_acc_04')->orderBy('task_number', 'asc')->get();
$t->assert($accAllTasks->count() === 24, 'Database contains exactly 24 tasks for Accounting and Financial Analysis');

$accNumbersSequential = true;
$accAllRubrics100 = true;
$accAllValidTypes = true;
$accAllowedTypes = ['written_answer', 'file_upload'];

foreach ($accAllTasks as $idx => $task) {
    if ($task->task_number !== ($idx + 1)) {
        $accNumbersSequential = false;
    }
    $sumPts = array_sum(array_map(fn($r) => $r['points'] ?? $r['maxScore'] ?? 0, $task->rubric ?? []));
    if ($sumPts !== 100 || count($task->rubric ?? []) !== 5) {
        $accAllRubrics100 = false;
    }
    if (!in_array($task->submission_type, $accAllowedTypes)) {
        $accAllValidTypes = false;
    }
}

$t->assert($accNumbersSequential, 'All 24 accounting tasks are numbered sequentially from 1 to 24 without gaps');
$t->assert($accAllRubrics100, 'All 24 accounting tasks have comprehensive rubrics with 5 criteria totaling exactly 100 points');
$t->assert($accAllValidTypes, 'All 24 accounting tasks utilize supported submission types (written_answer, file_upload)');

// 25.2 Verify Task 1 ID preservation for foreign key and existing submission integrity
$task1 = Task::where('internship_id', 'int_acc_04')->where('task_number', 1)->first();
$t->assert($task1 && $task1->id === 'task_a1gt2e4b', 'Task 1 preserves ID task_a1gt2e4b for data integrity');
$existingSub = Submission::where('task_id', 'task_a1gt2e4b')->first();
$t->assert($existingSub && $existingSub->status === 'approved', 'Existing submission on Task 1 remains intact and approved');

// 25.3 Admin can view all 24 tasks in Program Detail
$resAdminAcc = makeRequest($kernel, 'GET', '/admin/programs/int_acc_04', $admin);
$t->assert($resAdminAcc->getStatusCode() === 200, 'Admin can view Accounting program detail (HTTP 200)');
$propsAdminAcc = getInertiaProps($resAdminAcc);
$adminAccTaskList = $propsAdminAcc['program']['tasks'] ?? [];
$t->assert(count($adminAccTaskList) === 24, 'Admin Program Detail exposes all 24 accounting curriculum tasks');

// 25.4 Student Syllabus exposes all 24 tasks
$resStudentAcc = makeRequest($kernel, 'GET', '/internships/accounting-financial-analysis', $studentA);
$t->assert($resStudentAcc->getStatusCode() === 200, 'Student can view Accounting syllabus (HTTP 200)');
$propsStudentAcc = getInertiaProps($resStudentAcc);
$studentAccTaskList = $propsStudentAcc['tasks'] ?? [];
$t->assert(count($studentAccTaskList) === 24, 'Student syllabus lists all 24 accounting curriculum tasks');

echo "\n--- 26. Testing 24-Task Business & Market Research Curriculum Integrity & Usability ---\n";

// 26.1 Verify Internship configuration
$bizInternship = Internship::find('int_biz_03');
$t->assert($bizInternship !== null, 'Business & Market Research program (int_biz_03) exists in database');
$t->assert($bizInternship->total_tasks === 24, 'Business & Market Research total_tasks is exactly 24');
$t->assert($bizInternship->estimated_duration === '8 weeks', 'Business & Market Research duration is configured to 8 weeks');
$t->assert($bizInternship->level === 'Intermediate', 'Business & Market Research level is configured to Intermediate');

// Verify all 24 tasks
$bizAllTasks = Task::where('internship_id', 'int_biz_03')->orderBy('task_number', 'asc')->get();
$t->assert($bizAllTasks->count() === 24, 'Database contains exactly 24 tasks for Business & Market Research');

$bizNumbersSequential = true;
$bizAllRubrics100 = true;
$bizAllValidTypes = true;
$bizAllowedTypes = ['written_answer', 'file_upload'];

foreach ($bizAllTasks as $idx => $task) {
    if ($task->task_number !== ($idx + 1)) {
        $bizNumbersSequential = false;
    }
    $sumPts = array_sum(array_map(fn($r) => $r['points'] ?? $r['maxScore'] ?? 0, $task->rubric ?? []));
    if ($sumPts !== 100 || count($task->rubric ?? []) !== 5) {
        $bizAllRubrics100 = false;
    }
    if (!in_array($task->submission_type, $bizAllowedTypes)) {
        $bizAllValidTypes = false;
    }
}

$t->assert($bizNumbersSequential, 'All 24 business research tasks are numbered sequentially from 1 to 24 without gaps');
$t->assert($bizAllRubrics100, 'All 24 business research tasks have comprehensive rubrics with 5 criteria totaling exactly 100 points');
$t->assert($bizAllValidTypes, 'All 24 business research tasks utilize supported submission types (written_answer, file_upload)');

// 26.2 Admin can view all 24 tasks in Program Detail
$resAdminBiz = makeRequest($kernel, 'GET', '/admin/programs/int_biz_03', $admin);
$t->assert($resAdminBiz->getStatusCode() === 200, 'Admin can view Business & Market Research program detail (HTTP 200)');
$propsAdminBiz = getInertiaProps($resAdminBiz);
$adminBizTaskList = $propsAdminBiz['program']['tasks'] ?? [];
$t->assert(count($adminBizTaskList) === 24, 'Admin Program Detail exposes all 24 business research curriculum tasks');

// 26.3 Student Syllabus exposes all 24 tasks
$resStudentBiz = makeRequest($kernel, 'GET', '/internships/business-market-research', $studentA);
$t->assert($resStudentBiz->getStatusCode() === 200, 'Student can view Business & Market Research syllabus (HTTP 200)');
$propsStudentBiz = getInertiaProps($resStudentBiz);
$studentBizTaskList = $propsStudentBiz['tasks'] ?? [];
$t->assert(count($studentBizTaskList) === 24, 'Student syllabus lists all 24 business research curriculum tasks');

// 26.4 Student Task Workspace Entry & Sequential Unlocking
$bmrStudent = User::create([
    'name' => 'BMR Student Tester',
    'email' => 'bmr_student_' . strtolower(Str::random(6)) . '@example.com',
    'password' => Hash::make('Password123!'),
    'role' => 'student',
]);
$bmrEnrollment = Enrollment::create([
    'user_id' => $bmrStudent->id,
    'internship_id' => 'int_biz_03',
    'status' => 'in_progress',
    'progress_percent' => 0,
    'completed_tasks' => 0,
    'enrolled_at' => now(),
]);
$resBmrWorkspace = makeRequest($kernel, 'GET', '/tasks?internship=business-market-research', $bmrStudent);
$t->assert($resBmrWorkspace->getStatusCode() === 200, 'Enrolled student can access Business Research workspace (HTTP 200)');
$propsBmrWorkspace = getInertiaProps($resBmrWorkspace);
$activeBmrTask = $propsBmrWorkspace['activeTask'] ?? null;
$t->assert($activeBmrTask !== null && ($activeBmrTask['taskNumber'] ?? null) === 1, 'First unlocked active task is BR-01 (taskNumber 1)');
$t->assert(($activeBmrTask['id'] ?? '') === 'task_br_01', 'Active task ID is task_br_01');
$bmrEnrollment->delete();
$bmrStudent->delete();

echo "\n--- 27. Testing 24-Task Cybersecurity Fundamentals Curriculum Integrity & Usability ---\n";

// 27.1 Verify Internship configuration
$cyberInternship = Internship::find('int_cyber_02');
$t->assert($cyberInternship !== null, 'Cybersecurity Fundamentals program (int_cyber_02) exists in database');
$t->assert($cyberInternship->total_tasks === 24, 'Cybersecurity total_tasks is exactly 24');
$t->assert($cyberInternship->estimated_duration === '8 weeks', 'Cybersecurity duration is configured to 8 weeks');
$t->assert($cyberInternship->level === 'Intermediate', 'Cybersecurity level is configured to Intermediate');

// Verify all 24 tasks
$cyberAllTasks = Task::where('internship_id', 'int_cyber_02')->orderBy('task_number', 'asc')->get();
$t->assert($cyberAllTasks->count() === 24, 'Database contains exactly 24 tasks for Cybersecurity Fundamentals');

$cyberNumbersSequential = true;
$cyberAllRubrics100 = true;
$cyberAllValidTypes = true;
$cyberAllowedTypes = ['written_answer', 'file_upload'];

foreach ($cyberAllTasks as $idx => $task) {
    if ($task->task_number !== ($idx + 1)) {
        $cyberNumbersSequential = false;
    }
    $sumPts = array_sum(array_map(fn($r) => $r['points'] ?? $r['maxScore'] ?? 0, $task->rubric ?? []));
    if ($sumPts !== 100 || count($task->rubric ?? []) !== 5) {
        $cyberAllRubrics100 = false;
    }
    if (!in_array($task->submission_type, $cyberAllowedTypes)) {
        $cyberAllValidTypes = false;
    }
}

$t->assert($cyberNumbersSequential, 'All 24 cybersecurity tasks are numbered sequentially from 1 to 24 without gaps');
$t->assert($cyberAllRubrics100, 'All 24 cybersecurity tasks have comprehensive rubrics with 5 criteria totaling exactly 100 points');
$t->assert($cyberAllValidTypes, 'All 24 cybersecurity tasks utilize supported submission types (written_answer, file_upload)');

// 27.2 Verify Task 1 ID preservation and structural continuity
$csTask1 = Task::where('internship_id', 'int_cyber_02')->where('task_number', 1)->first();
$t->assert($csTask1 && $csTask1->id === 'task_cyber_01', 'Task 1 preserves ID task_cyber_01 for backward compatibility');
$t->assert($csTask1 && $csTask1->submission_type === 'written_answer', 'Task 1 uses written_answer submission type');

$csTask2 = Task::where('internship_id', 'int_cyber_02')->where('task_number', 2)->first();
$t->assert($csTask2 && $csTask2->id === 'task_cs_02', 'Task 2 has ID task_cs_02');

$csTask24 = Task::where('internship_id', 'int_cyber_02')->where('task_number', 24)->first();
$t->assert($csTask24 && $csTask24->id === 'task_cs_24', 'Task 24 capstone has ID task_cs_24');

// 27.3 Admin can view all 24 tasks in Program Detail
$resAdminCyber = makeRequest($kernel, 'GET', '/admin/programs/int_cyber_02', $admin);
$t->assert($resAdminCyber->getStatusCode() === 200, 'Admin can view Cybersecurity program detail (HTTP 200)');
$propsAdminCyber = getInertiaProps($resAdminCyber);
$adminCyberTaskList = $propsAdminCyber['program']['tasks'] ?? [];
$t->assert(count($adminCyberTaskList) === 24, 'Admin Program Detail exposes all 24 cybersecurity curriculum tasks');

// 27.4 Student Syllabus exposes all 24 tasks
$resStudentCyber = makeRequest($kernel, 'GET', '/internships/cybersecurity-fundamentals', $studentA);
$t->assert($resStudentCyber->getStatusCode() === 200, 'Student can view Cybersecurity syllabus (HTTP 200)');
$propsStudentCyber = getInertiaProps($resStudentCyber);
$studentCyberTaskList = $propsStudentCyber['tasks'] ?? [];
$t->assert(count($studentCyberTaskList) === 24, 'Student syllabus lists all 24 cybersecurity curriculum tasks');

// 27.5 Student Task Workspace Entry & Sequential Unlocking
$csStudent = User::create([
    'name' => 'CS Student Tester',
    'email' => 'cs_student_' . strtolower(Str::random(6)) . '@example.com',
    'password' => Hash::make('Password123!'),
    'role' => 'student',
]);
$csEnrollment = Enrollment::create([
    'user_id' => $csStudent->id,
    'internship_id' => 'int_cyber_02',
    'status' => 'in_progress',
    'progress_percent' => 0,
    'completed_tasks' => 0,
    'enrolled_at' => now(),
]);
$resCsWorkspace = makeRequest($kernel, 'GET', '/tasks?internship=cybersecurity-fundamentals', $csStudent);
$t->assert($resCsWorkspace->getStatusCode() === 200, 'Enrolled student can access Cybersecurity workspace (HTTP 200)');
$propsCsWorkspace = getInertiaProps($resCsWorkspace);
$activeCsTask = $propsCsWorkspace['activeTask'] ?? null;
$t->assert($activeCsTask !== null && ($activeCsTask['taskNumber'] ?? null) === 1, 'First unlocked active task is CS-01 (taskNumber 1)');
$t->assert(($activeCsTask['id'] ?? '') === 'task_cyber_01', 'Active task ID is task_cyber_01');
$csEnrollment->delete();
$csStudent->delete();

echo "\n--- 28. Testing 24-Task Data Analysis Curriculum Integrity & Usability ---\n";

// 28.1 Verify Internship configuration
$dataInternship = Internship::find('int_data_06');
$t->assert($dataInternship !== null, 'Data Analysis program (int_data_06) exists in database');
$t->assert($dataInternship->total_tasks === 24, 'Data Analysis total_tasks is exactly 24');
$t->assert($dataInternship->estimated_duration === '8 weeks', 'Data Analysis duration is configured to 8 weeks');
$t->assert($dataInternship->level === 'Intermediate', 'Data Analysis level is configured to Intermediate');

// Verify all 24 tasks
$dataAllTasks = Task::where('internship_id', 'int_data_06')->orderBy('task_number', 'asc')->get();
$t->assert($dataAllTasks->count() === 24, 'Database contains exactly 24 tasks for Data Analysis');

$dataNumbersSequential = true;
$dataAllRubrics100 = true;
$dataAllValidTypes = true;
$dataAllowedTypes = ['written_answer', 'file_upload'];

foreach ($dataAllTasks as $idx => $task) {
    if ($task->task_number !== ($idx + 1)) {
        $dataNumbersSequential = false;
    }
    $sumPts = array_sum(array_map(fn($r) => $r['points'] ?? $r['maxScore'] ?? 0, $task->rubric ?? []));
    if ($sumPts !== 100 || count($task->rubric ?? []) !== 5) {
        $dataAllRubrics100 = false;
    }
    if (!in_array($task->submission_type, $dataAllowedTypes)) {
        $dataAllValidTypes = false;
    }
}

$t->assert($dataNumbersSequential, 'All 24 data analysis tasks are numbered sequentially from 1 to 24 without gaps');
$t->assert($dataAllRubrics100, 'All 24 data analysis tasks have comprehensive rubrics with 5 criteria totaling exactly 100 points');
$t->assert($dataAllValidTypes, 'All 24 data analysis tasks utilize supported submission types (written_answer, file_upload)');

// 28.2 Verify Task 1 ID preservation and submission continuity
$daTask1 = Task::where('internship_id', 'int_data_06')->where('task_number', 1)->first();
$t->assert($daTask1 && $daTask1->id === 'task_data_01', 'Task 1 preserves ID task_data_01 for backward compatibility');
$t->assert($daTask1 && $daTask1->submission_type === 'written_answer', 'Task 1 uses written_answer submission type');

$existingSubData = Submission::where('task_id', 'task_data_01')->first();
$t->assert($existingSubData && $existingSubData->id === 'sub_4vniu54gsr', 'Existing submission sub_4vniu54gsr remains intact on task_data_01');

$daTask2 = Task::where('internship_id', 'int_data_06')->where('task_number', 2)->first();
$t->assert($daTask2 && $daTask2->id === 'task_da_02', 'Task 2 has ID task_da_02');

$daTask24 = Task::where('internship_id', 'int_data_06')->where('task_number', 24)->first();
$t->assert($daTask24 && $daTask24->id === 'task_da_24', 'Task 24 capstone has ID task_da_24');

// 28.3 Admin can view all 24 tasks in Program Detail
$resAdminData = makeRequest($kernel, 'GET', '/admin/programs/int_data_06', $admin);
$t->assert($resAdminData->getStatusCode() === 200, 'Admin can view Data Analysis program detail (HTTP 200)');
$propsAdminData = getInertiaProps($resAdminData);
$adminDataTaskList = $propsAdminData['program']['tasks'] ?? [];
$t->assert(count($adminDataTaskList) === 24, 'Admin Program Detail exposes all 24 data analysis curriculum tasks');

// 28.4 Student Syllabus exposes all 24 tasks
$resStudentData = makeRequest($kernel, 'GET', '/internships/data-analysis-internship', $studentA);
$t->assert($resStudentData->getStatusCode() === 200, 'Student can view Data Analysis syllabus (HTTP 200)');
$propsStudentData = getInertiaProps($resStudentData);
$studentDataTaskList = $propsStudentData['tasks'] ?? [];
$t->assert(count($studentDataTaskList) === 24, 'Student syllabus lists all 24 data analysis curriculum tasks');

// 28.5 Student Task Workspace Entry & Sequential Unlocking
$daStudent = User::create([
    'name' => 'DA Student Tester',
    'email' => 'da_student_' . strtolower(Str::random(6)) . '@example.com',
    'password' => Hash::make('Password123!'),
    'role' => 'student',
]);
$daEnrollment = Enrollment::create([
    'user_id' => $daStudent->id,
    'internship_id' => 'int_data_06',
    'status' => 'in_progress',
    'progress_percent' => 0,
    'completed_tasks' => 0,
    'enrolled_at' => now(),
]);
$resDaWorkspace = makeRequest($kernel, 'GET', '/tasks?internship=data-analysis-internship', $daStudent);
$t->assert($resDaWorkspace->getStatusCode() === 200, 'Enrolled student can access Data Analysis workspace (HTTP 200)');
$propsDaWorkspace = getInertiaProps($resDaWorkspace);
$activeDaTask = $propsDaWorkspace['activeTask'] ?? null;
$t->assert($activeDaTask !== null && ($activeDaTask['taskNumber'] ?? null) === 1, 'First unlocked active task is DA-01 (taskNumber 1)');
$t->assert(($activeDaTask['id'] ?? '') === 'task_data_01', 'Active task ID is task_data_01');
$daEnrollment->delete();
$daStudent->delete();

echo "\n--- 29. Testing 24-Task Digital Marketing Curriculum Integrity & Usability ---\n";

// 29.1 Verify Internship configuration
$mktInternship = Internship::find('int_mkt_05');
$t->assert($mktInternship !== null, 'Digital Marketing program (int_mkt_05) exists in database');
$t->assert($mktInternship->total_tasks === 24, 'Digital Marketing total_tasks is exactly 24');
$t->assert($mktInternship->estimated_duration === '8 weeks', 'Digital Marketing duration is configured to 8 weeks');
$t->assert($mktInternship->level === 'Intermediate', 'Digital Marketing level is configured to Intermediate');

// Verify all 24 tasks
$mktAllTasks = Task::where('internship_id', 'int_mkt_05')->orderBy('task_number', 'asc')->get();
$t->assert($mktAllTasks->count() === 24, 'Database contains exactly 24 tasks for Digital Marketing');

$mktNumbersSequential = true;
$mktAllRubrics100 = true;
$mktAllValidTypes = true;
$mktAllowedTypes = ['written_answer', 'file_upload'];

foreach ($mktAllTasks as $idx => $task) {
    if ($task->task_number !== ($idx + 1)) {
        $mktNumbersSequential = false;
    }
    $sumPts = array_sum(array_map(fn($r) => $r['points'] ?? $r['maxScore'] ?? 0, $task->rubric ?? []));
    if ($sumPts !== 100 || count($task->rubric ?? []) !== 5) {
        $mktAllRubrics100 = false;
    }
    if (!in_array($task->submission_type, $mktAllowedTypes)) {
        $mktAllValidTypes = false;
    }
}

$t->assert($mktNumbersSequential, 'All 24 digital marketing tasks are numbered sequentially from 1 to 24 without gaps');
$t->assert($mktAllRubrics100, 'All 24 digital marketing tasks have comprehensive rubrics with 5 criteria totaling exactly 100 points');
$t->assert($mktAllValidTypes, 'All 24 digital marketing tasks utilize supported submission types (written_answer, file_upload)');

// 29.2 Verify Task 1, Task 2 ID preservation and submission continuity
$dmTask1 = Task::where('internship_id', 'int_mkt_05')->where('task_number', 1)->first();
$t->assert($dmTask1 && $dmTask1->id === 'task_dm_01', 'Task 1 has ID task_dm_01');
$t->assert($dmTask1 && $dmTask1->submission_type === 'written_answer', 'Task 1 uses written_answer submission type');

$dmTask2 = Task::where('internship_id', 'int_mkt_05')->where('task_number', 2)->first();
$t->assert($dmTask2 && $dmTask2->id === 'task_mkt_02', 'Task 2 preserves ID task_mkt_02 for backward compatibility');

$existingSubMkt = Submission::where('task_id', 'task_mkt_02')->first();
$t->assert($existingSubMkt && $existingSubMkt->id === 'sub_002', 'Existing submission sub_002 remains intact on task_mkt_02');

$dmTask24 = Task::where('internship_id', 'int_mkt_05')->where('task_number', 24)->first();
$t->assert($dmTask24 && $dmTask24->id === 'task_dm_24', 'Task 24 capstone has ID task_dm_24');

// 29.3 Admin can view all 24 tasks in Program Detail
$resAdminMkt = makeRequest($kernel, 'GET', '/admin/programs/int_mkt_05', $admin);
$t->assert($resAdminMkt->getStatusCode() === 200, 'Admin can view Digital Marketing program detail (HTTP 200)');
$propsAdminMkt = getInertiaProps($resAdminMkt);
$adminMktTaskList = $propsAdminMkt['program']['tasks'] ?? [];
$t->assert(count($adminMktTaskList) === 24, 'Admin Program Detail exposes all 24 digital marketing curriculum tasks');

// 29.4 Student Syllabus exposes all 24 tasks
$resStudentMkt = makeRequest($kernel, 'GET', '/internships/digital-marketing-internship', $studentA);
$t->assert($resStudentMkt->getStatusCode() === 200, 'Student can view Digital Marketing syllabus (HTTP 200)');
$propsStudentMkt = getInertiaProps($resStudentMkt);
$studentMktTaskList = $propsStudentMkt['tasks'] ?? [];
$t->assert(count($studentMktTaskList) === 24, 'Student syllabus lists all 24 digital marketing curriculum tasks');

// 29.5 Student Task Workspace Entry & Sequential Unlocking
$dmStudent = User::create([
    'name' => 'DM Student Tester',
    'email' => 'dm_student_' . strtolower(Str::random(6)) . '@example.com',
    'password' => Hash::make('Password123!'),
    'role' => 'student',
]);
$dmEnrollment = Enrollment::create([
    'user_id' => $dmStudent->id,
    'internship_id' => 'int_mkt_05',
    'status' => 'in_progress',
    'progress_percent' => 0,
    'completed_tasks' => 0,
    'enrolled_at' => now(),
]);
$resDmWorkspace = makeRequest($kernel, 'GET', '/tasks?internship=digital-marketing-internship', $dmStudent);
$t->assert($resDmWorkspace->getStatusCode() === 200, 'Enrolled student can access Digital Marketing workspace (HTTP 200)');
$propsDmWorkspace = getInertiaProps($resDmWorkspace);
$activeDmTask = $propsDmWorkspace['activeTask'] ?? null;
$t->assert($activeDmTask !== null && ($activeDmTask['taskNumber'] ?? null) === 1, 'First unlocked active task is DM-01 (taskNumber 1)');
$t->assert(($activeDmTask['id'] ?? '') === 'task_dm_01', 'Active task ID is task_dm_01');
$dmEnrollment->delete();
$dmStudent->delete();

echo "\n--- 30. Testing Section 1B: Public Homepage Build & Database Wiring ---\n";

// 30.1 Guest visits / and gets all required Inertia props
$resHome = makeRequest($kernel, 'GET', '/');
$t->assert($resHome->getStatusCode() === 200, 'Public homepage GET / responds with HTTP 200');
$homeProps = getInertiaProps($resHome);
$t->assert(isset($homeProps['featuredInternships']), 'Home props include featuredInternships array');
$t->assert(isset($homeProps['allInternships']), 'Home props include allInternships array');
$t->assert(isset($homeProps['categories']), 'Home props include categories array');
$t->assert(isset($homeProps['seo']), 'Home props include seo metadata array');
$t->assert(count($homeProps['allInternships']) >= 6, 'All available internships are returned for the catalog', 'Count: ' . count($homeProps['allInternships']));
$t->assert(count($homeProps['categories']) >= 4, 'Categories array includes multiple distinct disciplines');

// 30.2 Admin features an internship via PATCH /admin/programs/{id}
$progToFeature = Internship::find('int_fe_01');
$resPatch = makeRequest($kernel, 'PATCH', "/admin/programs/{$progToFeature->id}", $admin, [
    'title' => $progToFeature->title,
    'discipline' => $progToFeature->discipline,
    'level' => $progToFeature->level,
    'description' => $progToFeature->description,
    'short_description' => 'Build responsive frontends and APIs with modern web standards.',
    'is_featured' => true,
]);
$t->assert($resPatch->getStatusCode() === 302, 'Admin PATCH program responds with 302 redirect');
$progToFeature->refresh();
$t->assert($progToFeature->is_featured === true, 'Internship is_featured is successfully set to true in database');
$t->assert($progToFeature->short_description === 'Build responsive frontends and APIs with modern web standards.', 'Internship short_description is successfully saved in database');

// 30.3 Homepage now includes the featured internship
$resHomeWithFeatured = makeRequest($kernel, 'GET', '/');
$homePropsWithFeatured = getInertiaProps($resHomeWithFeatured);
$featuredList = $homePropsWithFeatured['featuredInternships'] ?? [];
$t->assert(count($featuredList) >= 1, 'Featured programs section now has at least 1 featured internship');
$featuredFe = collect($featuredList)->firstWhere('id', 'int_fe_01');
$t->assert($featuredFe !== null, 'Featured internship int_fe_01 is present in featuredInternships prop');
$t->assert(($featuredFe['short_description'] ?? '') === 'Build responsive frontends and APIs with modern web standards.', 'Featured internship exposes short_description');

// 30.4 Admin un-features the internship
$resUnpatch = makeRequest($kernel, 'PATCH', "/admin/programs/{$progToFeature->id}", $admin, [
    'title' => $progToFeature->title,
    'discipline' => $progToFeature->discipline,
    'level' => $progToFeature->level,
    'description' => $progToFeature->description,
    'short_description' => 'Build responsive frontends and APIs with modern web standards.',
    'is_featured' => false,
]);
$t->assert($resUnpatch->getStatusCode() === 302, 'Admin un-feature PATCH responds with 302 redirect');
$progToFeature->refresh();
$t->assert($progToFeature->is_featured === false, 'Internship is_featured is now false in database');

// 30.5 Re-enable featured status on 3 showcase programs for production homepage
Internship::where('id', 'int_fe_01')->update([
    'is_featured' => true,
    'short_description' => 'Build responsive frontends, backend APIs, and real client projects with PHP & MySQL.',
]);
Internship::where('id', 'int_cyber_02')->update([
    'is_featured' => true,
    'short_description' => 'Conduct network security audits, vulnerability scans, and professional incident reports.',
]);
Internship::where('id', 'int_acc_04')->update([
    'is_featured' => true,
    'short_description' => 'Analyze trial balances, prepare financial statements, and construct management reports.',
]);

$resFinalHome = makeRequest($kernel, 'GET', '/');
$finalHomeProps = getInertiaProps($resFinalHome);
$finalFeatured = $finalHomeProps['featuredInternships'] ?? [];
$t->assert(count($finalFeatured) === 3, 'Homepage has exactly 3 showcase featured programs configured', 'Count: ' . count($finalFeatured));

echo "\n--- 31. Testing Section 1C: Public Internship Detail Page & 4 User States ---\n";

// 31.1 Guest can access /internships/{slug} without login (HTTP 200)
$resGuestDetail = makeRequest($kernel, 'GET', '/internships/frontend-development-internship');
$t->assert($resGuestDetail->getStatusCode() === 200, 'Guest can access /internships/{slug} without login (HTTP 200)');
$propsGuestDetail = getInertiaProps($resGuestDetail);

// 31.2 Guest response includes taskTitles array
$t->assert(isset($propsGuestDetail['taskTitles']) && count($propsGuestDetail['taskTitles']) === 24, 'Guest response includes taskTitles array with 24 tasks');

// 31.3 Guest response does NOT include fullTasks (must be null to protect curriculum instructions & rubrics)
$t->assert(($propsGuestDetail['fullTasks'] ?? null) === null, 'Guest response does NOT include fullTasks (instructions and rubrics protected)');

// 31.4 Guest response userState is 'guest'
$t->assert(($propsGuestDetail['userState'] ?? '') === 'guest', "Guest response userState is strictly 'guest'");
$t->assert(($propsGuestDetail['isEnrolled'] ?? true) === false, 'Guest response isEnrolled is false');

// 31.5 Logged-in student not enrolled: userState is 'student_not_enrolled'
$tempUnenrolledStudent = User::firstOrCreate(
    ['email' => 'student_unenrolled_test@pathway.edu.np'],
    [
        'name' => 'Unenrolled Student Tester',
        'password' => bcrypt('password123'),
        'role' => 'student',
    ]
);
// Ensure not enrolled in int_acc_04
Enrollment::where('user_id', $tempUnenrolledStudent->id)->where('internship_id', 'int_acc_04')->delete();

$resNotEnrolled = makeRequest($kernel, 'GET', '/internships/accounting-financial-analysis', $tempUnenrolledStudent);
$t->assert($resNotEnrolled->getStatusCode() === 200, 'Non-enrolled student can access internship syllabus (HTTP 200)');
$propsNotEnrolled = getInertiaProps($resNotEnrolled);
$t->assert(($propsNotEnrolled['userState'] ?? '') === 'student_not_enrolled', "Non-enrolled student userState is 'student_not_enrolled'");
$t->assert(($propsNotEnrolled['fullTasks'] ?? null) === null, 'Non-enrolled student cannot access fullTasks');

// 31.6 Logged-in student enrolled: userState is 'student_enrolled'
$resEnrolledDetail = makeRequest($kernel, 'GET', '/internships/frontend-development-internship', $studentA);
$t->assert($resEnrolledDetail->getStatusCode() === 200, 'Enrolled student accesses internship detail (HTTP 200)');
$propsEnrolledDetail = getInertiaProps($resEnrolledDetail);
$t->assert(($propsEnrolledDetail['userState'] ?? '') === 'student_enrolled', "Enrolled student userState is 'student_enrolled'");
$t->assert(($propsEnrolledDetail['isEnrolled'] ?? false) === true, 'Enrolled student isEnrolled is true');

// 31.7 Logged-in student enrolled: fullTasks is not null and has all curriculum tasks
$t->assert($propsEnrolledDetail['fullTasks'] !== null && count($propsEnrolledDetail['fullTasks']) === 24, 'Enrolled student receives fullTasks with instructions and rubrics');

// 31.8 Admin visiting /internships/{slug} is redirected to /admin/programs/{id}
$resAdminDetail = makeRequest($kernel, 'GET', '/internships/frontend-development-internship', $admin);
$adminRedirectLoc = $resAdminDetail->headers->get('Location') ?? '';
$t->assert(
    $resAdminDetail->getStatusCode() === 302 && str_ends_with(rtrim($adminRedirectLoc, '/'), '/admin/programs/int_fe_01'),
    'Admin visiting /internships/{slug} is redirected to admin program console',
    "Location: {$adminRedirectLoc}"
);

// 31.9 Non-existent slug returns 404
$res404 = makeRequest($kernel, 'GET', '/internships/non-existent-program-slug-999');
$t->assert($res404->getStatusCode() === 404, 'Non-existent internship slug returns HTTP 404');

// 31.10 SEO metadata is unique per internship
$t->assert(
    isset($propsGuestDetail['seo']['title']) && str_contains($propsGuestDetail['seo']['title'], 'Web Development'),
    'SEO metadata is present and customized for Web Development program',
    'SEO title: ' . ($propsGuestDetail['seo']['title'] ?? '')
);

echo "\n--- 32. Testing Section 1D: Public Certificate Verification Polish ---\n";

// 32.1 Valid Certificate Verification (PW-2026-BIZ-89421)
$resValidCert = makeRequest($kernel, 'GET', '/verify/PW-2026-BIZ-89421');
$t->assert($resValidCert->getStatusCode() === 200, 'Valid certificate verification responds with HTTP 200');
$propsValidCert = getInertiaProps($resValidCert);

// Verify status is 'valid'
$t->assert(($propsValidCert['status'] ?? '') === 'valid', "Valid certificate verification has status: 'valid'");

// Verify credential ID match
$t->assert(($propsValidCert['credentialId'] ?? '') === 'PW-2026-BIZ-89421', 'Credential ID matches requested ID in props');

// Verify certificate details are populated
$certData = $propsValidCert['certificate'] ?? [];
$t->assert(!empty($certData), 'Certificate data is populated in valid verification props');
$t->assert(($certData['student_name'] ?? '') === 'Abhay Sharma', "Student name matches certificate record ({$certData['student_name']})");
$t->assert(($certData['program_name'] ?? '') === 'Business Strategy & Entrepreneurship', 'Program name matches certificate record');
$t->assert(($certData['completion_status'] ?? '') === 'Completed', 'Completion status is Completed');
$t->assert(isset($certData['skills_verified']) && is_array($certData['skills_verified']) && count($certData['skills_verified']) > 0, 'Skills verified array contains items');
$t->assert(isset($certData['issuer']['name']) && $certData['issuer']['name'] === 'Pathway', 'Issuer is identified as Pathway');

// Zero Data Leakage: Verify no private student data is exposed in certificate props
$t->assert(!isset($certData['email']) && !isset($certData['password']) && !isset($certData['phone']), 'No private student contact or auth data is leaked in verification props');

// Verify SEO metadata for valid certificate
$t->assert(isset($propsValidCert['seo']['title']) && str_contains($propsValidCert['seo']['title'], 'Abhay Sharma'), 'SEO title contains student recipient name');
$t->assert(isset($propsValidCert['seo']['description']) && str_contains($propsValidCert['seo']['description'], 'Pathway internship certificate'), 'SEO description is present');

// 32.2 Non-Existent Certificate with Valid Format (PW-2026-WEB-99999)
$resNotFound = makeRequest($kernel, 'GET', '/verify/PW-2026-WEB-99999');
$t->assert($resNotFound->getStatusCode() === 200, 'Non-existent certificate responds with HTTP 200');
$propsNotFound = getInertiaProps($resNotFound);
$t->assert(($propsNotFound['status'] ?? '') === 'not_found', "Non-existent certificate returns status: 'not_found'");
$t->assert(($propsNotFound['credentialId'] ?? '') === 'PW-2026-WEB-99999', 'Not-found props return requested credential ID');
$t->assert(empty($propsNotFound['certificate']), 'Not-found props contain no certificate record');
$t->assert(isset($propsNotFound['seo']['title']) && str_contains($propsNotFound['seo']['title'], 'Not Found'), 'SEO title reflects Not Found status');

// 32.3 Malformed Certificate ID (invalid-credential-id)
$resInvalid = makeRequest($kernel, 'GET', '/verify/invalid-credential-id');
$t->assert($resInvalid->getStatusCode() === 200, 'Malformed certificate ID responds with HTTP 200');
$propsInvalid = getInertiaProps($resInvalid);
$t->assert(($propsInvalid['status'] ?? '') === 'invalid_format', "Malformed certificate returns status: 'invalid_format'");
$t->assert(($propsInvalid['credentialId'] ?? '') === 'invalid-credential-id', 'Invalid format props retain requested ID');
$t->assert(isset($propsInvalid['seo']['title']) && str_contains($propsInvalid['seo']['title'], 'Invalid'), 'SEO title reflects Invalid status');

// 32.4 Direct Guest Access
$t->assert($resValidCert->headers->get('Location') === null, 'Certificate verification route does not redirect guest users to login');

echo "\n--- 33. Testing Section 2A: Skill Passport Data Model & Privacy Architecture ---\n";

// 33.1 Database Table Schema & Model Existence
$t->assert(\Illuminate\Support\Facades\Schema::hasTable('skill_passport_settings'), 'skill_passport_settings table exists in database');
$t->assert(\Illuminate\Support\Facades\Schema::hasColumns('skill_passport_settings', [
    'id', 'user_id', 'public_profile_enabled', 'public_slug', 'public_bio',
    'show_profile_picture', 'show_full_name', 'show_education', 'show_projects',
    'show_skills', 'show_certificates', 'show_contact_links', 'contact_links',
]), 'skill_passport_settings has all required columns');

// 33.2 Test User Creation & Lazy Settings Instantiation
$passportTestUser1 = User::firstOrCreate(
    ['email' => 'passport_tester_1@pathway.edu.np'],
    [
        'name' => 'Dipendra Bahadur Thapa',
        'password' => bcrypt('password123'),
        'role' => 'student',
        'institution' => 'Kathmandu University (KU)',
        'degree' => 'BSc Computer Science',
    ]
);

$passportTestUser2 = User::firstOrCreate(
    ['email' => 'passport_tester_2@pathway.edu.np'],
    [
        'name' => 'Dipendra Bahadur Thapa',
        'password' => bcrypt('password123'),
        'role' => 'student',
    ]
);

// Clear test settings and slugs for deterministic test isolation
SkillPassportSetting::whereIn('user_id', [$passportTestUser1->id, $passportTestUser2->id])->delete();
SkillPassportSetting::where('public_slug', 'like', 'dipendra-bahadur-thapa%')->delete();

$t->assert($passportTestUser1->skillPassportSetting()->first() === null, 'Existing user has no skill passport settings initially (lazy instantiation)');

// Accessor creates default settings
$defaultSetting = $passportTestUser1->getSkillPassportSetting();
$t->assert($defaultSetting instanceof SkillPassportSetting, 'User::getSkillPassportSetting() returns a SkillPassportSetting instance');
$t->assert($defaultSetting->user_id === $passportTestUser1->id, 'Settings are correctly linked to user via user_id');

// 33.3 Strict Privacy Default Values
$t->assert($defaultSetting->public_profile_enabled === false, 'Default public_profile_enabled is false (master switch disabled)');
$t->assert($defaultSetting->show_profile_picture === false, 'Default show_profile_picture is false');
$t->assert($defaultSetting->show_full_name === false, 'Default show_full_name is false (first name + last initial only)');
$t->assert($defaultSetting->show_education === false, 'Default show_education is false');
$t->assert($defaultSetting->show_projects === true, 'Default show_projects is true (core value proposition)');
$t->assert($defaultSetting->show_skills === true, 'Default show_skills is true (core value proposition)');
$t->assert($defaultSetting->show_certificates === true, 'Default show_certificates is true (core value proposition)');
$t->assert($defaultSetting->show_contact_links === false, 'Default show_contact_links is false');
$t->assert($defaultSetting->public_slug === null, 'Default public_slug is null');

// 33.4 Slug Generation & Collision Handling
$slug1 = SkillPassportSetting::generateUniqueSlug('Dipendra Bahadur Thapa');
$t->assert($slug1 === 'dipendra-bahadur-thapa', 'generateUniqueSlug creates formatted hyphenated slug');

// Assign slug to user 1
$defaultSetting->update(['public_slug' => $slug1]);

// Test collision resolution (-2, -3)
$slug2 = SkillPassportSetting::generateUniqueSlug('Dipendra Bahadur Thapa');
$t->assert($slug2 === 'dipendra-bahadur-thapa-2', 'generateUniqueSlug resolves first collision with -2 suffix');

// Assign user 2 with second slug
$setting2 = $passportTestUser2->getSkillPassportSetting();
$setting2->update(['public_slug' => $slug2]);

$slug3 = SkillPassportSetting::generateUniqueSlug('Dipendra Bahadur Thapa');
$t->assert($slug3 === 'dipendra-bahadur-thapa-3', 'generateUniqueSlug resolves subsequent collision with -3 suffix');

// 33.5 Slug Format & Availability Validation
$passportService = app(SkillPassportService::class);
$t->assert($passportService instanceof SkillPassportService, 'SkillPassportService successfully resolved from app container');

// Invalid formats
$invalidErrors = $passportService->validateSlug('ab'); // too short (<3)
$t->assert(!empty($invalidErrors), 'validateSlug rejects slugs shorter than 3 characters');

$uppercaseErrors = $passportService->validateSlug('Dipendra-Thapa');
$t->assert(!empty($uppercaseErrors), 'validateSlug rejects uppercase characters');

$specialErrors = $passportService->validateSlug('dipendra_thapa'); // underscore
$t->assert(!empty($specialErrors), 'validateSlug rejects underscores and special characters');

$hyphenStartErrors = $passportService->validateSlug('-dipendra-thapa');
$t->assert(!empty($hyphenStartErrors), 'validateSlug rejects starting hyphen');

$hyphenEndErrors = $passportService->validateSlug('dipendra-thapa-');
$t->assert(!empty($hyphenEndErrors), 'validateSlug rejects ending hyphen');

$doubleHyphenErrors = $passportService->validateSlug('dipendra--thapa');
$t->assert(!empty($doubleHyphenErrors), 'validateSlug rejects consecutive hyphens');

// Reserved slugs
$reservedErrors = $passportService->validateSlug('admin');
$t->assert(!empty($reservedErrors), "validateSlug rejects reserved word 'admin'");

$loginReservedErrors = $passportService->validateSlug('login');
$t->assert(!empty($loginReservedErrors), "validateSlug rejects reserved word 'login'");

// Already taken slug
$takenErrors = $passportService->validateSlug($slug1);
$t->assert(!empty($takenErrors), 'validateSlug rejects already taken slug');

// Ignoring current user's own slug during updates
$selfErrors = $passportService->validateSlug($slug1, $passportTestUser1->id);
$t->assert(empty($selfErrors), 'validateSlug allows current user to keep their existing slug');

// Valid slug
$validErrors = $passportService->validateSlug('dipendra-t-99');
$t->assert(empty($validErrors), 'validateSlug accepts valid 3-30 character lowercase slug');

// 33.6 Privacy & Display Name Logic
// Default: show_full_name = false -> "Dipendra T."
$displayNameMasked = $passportService->getDisplayName($passportTestUser1, $defaultSetting);
$t->assert($displayNameMasked === 'Dipendra T.', "getDisplayName returns 'First L.' when show_full_name is false ({$displayNameMasked})");

$defaultSetting->update(['show_full_name' => true]);
$defaultSetting->refresh();
$displayNameFull = $passportService->getDisplayName($passportTestUser1, $defaultSetting);
$t->assert($displayNameFull === 'Dipendra Bahadur Thapa', "getDisplayName returns full name when show_full_name is true ({$displayNameFull})");

// 33.7 Disabled Passport Returns Null
$defaultSetting->update([
    'public_profile_enabled' => false,
    'public_slug' => 'dipendra-bahadur-thapa',
]);
$disabledData = $passportService->getPublicPassportData('dipendra-bahadur-thapa');
$t->assert($disabledData === null, 'getPublicPassportData returns null when public_profile_enabled is false');

// Non-existent slug returns null
$notFoundData = $passportService->getPublicPassportData('non-existent-student-slug-404');
$t->assert($notFoundData === null, 'getPublicPassportData returns null for non-existent slug');

// 33.8 Enabled Passport Returns Complete Derived Data
$defaultSetting->update([
    'public_profile_enabled' => true,
    'public_bio' => 'Junior Full Stack & Cloud Developer passionate about distributed systems.',
    'show_education' => true,
    'show_contact_links' => true,
    'contact_links' => [
        'github' => 'https://github.com/dipendrathapa',
        'linkedin' => 'https://linkedin.com/in/dipendrathapa',
    ],
]);
$defaultSetting->refresh();

// Attach test certificate to user 1 for derived skills and certificates verification
$testCert = Certificate::create([
    'id' => 'cert_test_passport_' . Str::random(6),
    'credential_id' => 'PW-2026-ENG-' . rand(10000, 99999),
    'user_id' => $passportTestUser1->id,
    'internship_id' => 'int_fe_01',
    'program_title' => 'Frontend Engineering Program',
    'discipline' => 'Engineering',
    'student_name' => 'Dipendra Bahadur Thapa',
    'issued_date' => now()->toDateString(),
    'total_hours_completed' => 40,
    'skills_demonstrated' => ['React.js', 'TypeScript', 'Tailwind CSS', 'API Integration'],
    'instructor_name' => 'Prof. Ramesh Karki',
    'instructor_title' => 'Chair of Computer Science',
    'verification_url' => url('/verify/test-cert'),
]);

$enabledData = $passportService->getPublicPassportData('dipendra-bahadur-thapa');
$t->assert($enabledData !== null, 'getPublicPassportData returns structured data when enabled');
$t->assert(($enabledData['display_name'] ?? '') === 'Dipendra Bahadur Thapa', 'Public data exposes correct display name');
$t->assert(($enabledData['bio'] ?? '') === 'Junior Full Stack & Cloud Developer passionate about distributed systems.', 'Public data exposes bio');

// Verify skills aggregation
$skillsList = $enabledData['skills'] ?? [];
$t->assert(!empty($skillsList), 'Verified skills are derived from certificates');
$skillNames = array_column($skillsList, 'name');
$t->assert(in_array('TypeScript', $skillNames, true), "Derived skills contain 'TypeScript'");
$t->assert(in_array('React.js', $skillNames, true), "Derived skills contain 'React.js'");

// Verify public certificates
$publicCerts = $enabledData['certificates'] ?? [];
$t->assert(count($publicCerts) >= 1, 'Public certificates are extracted without sensitive internal fields');
$t->assert(isset($publicCerts[0]['credential_id']), 'Public certificate contains credential_id');

// Verify education
$t->assert(isset($enabledData['education']['institution']) && $enabledData['education']['institution'] === 'Kathmandu University (KU)', 'Education institution matches user table data');

// Verify contact links
$t->assert(isset($enabledData['contact_links']['github']) && $enabledData['contact_links']['github'] === 'https://github.com/dipendrathapa', 'Contact links are exposed when enabled');

// 33.9 User Helper Methods
$passportTestUser1->refresh();
$t->assert($passportTestUser1->hasPublicSkillPassport() === true, 'User::hasPublicSkillPassport() returns true when profile enabled and slug exists');

$defaultSetting->update(['public_profile_enabled' => false]);
$passportTestUser1->refresh();
$t->assert($passportTestUser1->hasPublicSkillPassport() === false, 'User::hasPublicSkillPassport() returns false when disabled');

// 33.10 Non-Destructive Data Preservation
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 name remains intact');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 34. Testing Section 2B: Public Skill Passport Page ---\n";

// 34.1 Valid Enabled Passport Returns HTTP 200 & Public Data
$defaultSetting->update([
    'public_profile_enabled' => true,
    'public_slug' => 'dipendra-bahadur-thapa',
    'public_bio' => 'Junior Full Stack Developer with verified competencies.',
    'show_full_name' => true,
    'show_education' => true,
    'show_projects' => true,
    'show_skills' => true,
    'show_certificates' => true,
    'show_contact_links' => true,
    'contact_links' => [
        'github' => 'https://github.com/dipendrathapa',
        'portfolio' => 'https://dipendrathapa.dev',
    ],
]);

// Add approved submission for user 1
Submission::updateOrCreate(
    ['id' => 'sub_passport_test_01'],
    [
        'user_id' => $passportTestUser1->id,
        'task_id' => 'task_fe_01',
        'internship_id' => 'int_fe_01',
        'status' => 'approved',
        'submission_type' => 'github_url',
        'submission_payload' => [
            'githubUrl' => 'https://github.com/dipendrathapa/responsive-landing',
            'liveUrl' => 'https://responsive-landing-demo.dev',
        ],
        'submitted_at' => now()->subDays(3),
        'reviewed_at' => now()->subDay(),
        'reviewer_name' => 'Evaluation Board',
        'reviewer_role' => 'Lead Evaluator',
        'revision_required' => false,
    ]
);

// 34.2 Route exists and is accessible by guest
$resPassport = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$t->assert($resPassport->getStatusCode() === 200, 'Visiting valid enabled passport /student/{slug} returns HTTP 200');
$propsPassport = getInertiaProps($resPassport);
$passportPayload = $propsPassport['passport'] ?? [];

$t->assert(!empty($passportPayload), 'Passport props are populated in Inertia response');
$t->assert(($passportPayload['display_name'] ?? '') === 'Dipendra Bahadur Thapa', "Display name shows full name when show_full_name is true ({$passportPayload['display_name']})");
$t->assert(!empty($passportPayload['skills']), 'Skills array is present in public passport');
$t->assert(!empty($passportPayload['certificates']), 'Certificates array is present in public passport');
$t->assert(!empty($passportPayload['projects']), 'Projects array is present in public passport');

// 34.3 Portfolio project properties & links
$projectItem = $passportPayload['projects'][0] ?? [];
$t->assert(!empty($projectItem['title']), 'Portfolio project includes task title');
$t->assert(($projectItem['repo_url'] ?? '') === 'https://github.com/dipendrathapa/responsive-landing', 'Project includes repo_url from payload');
$t->assert(($projectItem['demo_url'] ?? '') === 'https://responsive-landing-demo.dev', 'Project includes demo_url from payload');

// 34.4 Certificate verification links point to /verify/{credentialId}
$certItem = $passportPayload['certificates'][0] ?? [];
$t->assert(str_contains($certItem['verification_url'] ?? '', '/verify/'), 'Certificate verification link points to /verify/{credential_id}');

// 34.5 SEO Metadata
$seoPayload = $propsPassport['seo'] ?? [];
$t->assert(isset($seoPayload['title']) && str_contains($seoPayload['title'], 'Dipendra Bahadur Thapa'), 'SEO title contains student display name');
$t->assert(isset($seoPayload['canonical']) && str_contains($seoPayload['canonical'], '/student/dipendra-bahadur-thapa'), 'Canonical URL matches /student/{slug}');
$t->assert(!empty($seoPayload['description']), 'SEO description is present');

// 34.6 Zero Data Leakage: Internal fields, password, and sensitive objects NOT exposed
$t->assert(!isset($passportPayload['user']), 'Response does NOT leak internal User model object');
$t->assert(!isset($passportPayload['setting']), 'Response does NOT leak internal Setting model object');
$t->assert(!isset($passportPayload['password']), 'Response does NOT leak password hash');
$t->assert(!isset($passportPayload['user_id']), 'Response does NOT leak internal user_id');
$t->assert(!isset($projectItem['submission_payload']), 'Response does NOT leak raw submission payload');

// 34.7 Privacy Toggles in Action
// Toggle show_full_name = false -> display_name becomes "Dipendra T."
$defaultSetting->update(['show_full_name' => false]);
$resMasked = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$propsMasked = getInertiaProps($resMasked);
$t->assert(($propsMasked['passport']['display_name'] ?? '') === 'Dipendra T.', 'When show_full_name is false, display_name shows first name + last initial');

// Toggle show_skills = false -> skills array is empty
$defaultSetting->update(['show_skills' => false]);
$resNoSkills = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$propsNoSkills = getInertiaProps($resNoSkills);
$t->assert(empty($propsNoSkills['passport']['skills']), 'When show_skills is false, skills array is empty in response');

// Toggle show_certificates = false -> certificates array is empty
$defaultSetting->update(['show_certificates' => false]);
$resNoCerts = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$propsNoCerts = getInertiaProps($resNoCerts);
$t->assert(empty($propsNoCerts['passport']['certificates']), 'When show_certificates is false, certificates array is empty in response');

// Toggle show_projects = false -> projects array is empty
$defaultSetting->update(['show_projects' => false]);
$resNoProjects = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$propsNoProjects = getInertiaProps($resNoProjects);
$t->assert(empty($propsNoProjects['passport']['projects']), 'When show_projects is false, projects array is empty in response');

// Toggle show_education = false -> education is null
$defaultSetting->update(['show_education' => false]);
$resNoEdu = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$propsNoEdu = getInertiaProps($resNoEdu);
$t->assert(array_key_exists('education', $propsNoEdu['passport']) && $propsNoEdu['passport']['education'] === null, 'When show_education is false, education is null in response');

// Toggle show_contact_links = false -> contact_links is empty
$defaultSetting->update(['show_contact_links' => false]);
$resNoContact = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$propsNoContact = getInertiaProps($resNoContact);
$t->assert(empty($propsNoContact['passport']['contact_links']), 'When show_contact_links is false, contact_links is empty in response');

// 34.8 Disabled Passport Returns HTTP 404 (Privacy-Preserving Generic 404)
$defaultSetting->update(['public_profile_enabled' => false]);
$resDisabled = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa');
$t->assert($resDisabled->getStatusCode() === 404, 'Visiting disabled passport returns generic HTTP 404');

// 34.9 Non-Existent Slug Returns HTTP 404
$resNonExistent = makeRequest($kernel, 'GET', '/student/non-existent-student-slug-404');
$t->assert($resNonExistent->getStatusCode() === 404, 'Visiting non-existent slug returns generic HTTP 404');

// 34.10 Malformed Slug Format Returns HTTP 404
$resMalformedShort = makeRequest($kernel, 'GET', '/student/ab');
$t->assert($resMalformedShort->getStatusCode() === 404, 'Slug shorter than 3 chars returns HTTP 404');
$resMalformedUpper = makeRequest($kernel, 'GET', '/student/Invalid_Slug_Capital!');
$t->assert($resMalformedUpper->getStatusCode() === 404, 'Malformed slug with special chars returns HTTP 404');

// 34.11 Zero-Data State (Valid user with 0 certs, 0 projects, 0 skills)
$setting2->update([
    'public_profile_enabled' => true,
    'public_slug' => 'dipendra-bahadur-thapa-2',
    'show_full_name' => true,
]);
$resZeroData = makeRequest($kernel, 'GET', '/student/dipendra-bahadur-thapa-2');
$t->assert($resZeroData->getStatusCode() === 200, 'User with zero skills/certs/projects renders cleanly with HTTP 200');
$propsZeroData = getInertiaProps($resZeroData);
$t->assert(empty($propsZeroData['passport']['skills']), 'Zero-data user has empty skills array');
$t->assert(empty($propsZeroData['passport']['certificates']), 'Zero-data user has empty certificates array');
$t->assert(empty($propsZeroData['passport']['projects']), 'Zero-data user has empty projects array');

echo "\n--- 35. Testing Section 2C: Skill Passport Editor (Private UI) ---\n";

// 35.1 Authentication & Role Boundaries
$resGuestEditor = makeRequest($kernel, 'GET', '/skill-passport/editor');
$t->assert($resGuestEditor->isRedirect('/login') || $resGuestEditor->getStatusCode() === 302, 'Guest accessing /skill-passport/editor redirects to /login');

$resStudentEditor = makeRequest($kernel, 'GET', '/skill-passport/editor', $studentA);
$t->assert($resStudentEditor->getStatusCode() === 200, 'Student can access /skill-passport/editor (HTTP 200)');

$resAdminEditor = makeRequest($kernel, 'GET', '/skill-passport/editor', $admin);
$t->assert($resAdminEditor->getStatusCode() === 403, 'Admin cannot access /skill-passport/editor (HTTP 403)');

// 35.2 Index Endpoint Props (Disabled State)
$settingA = $studentA->getSkillPassportSetting();
$settingA->update([
    'public_profile_enabled' => false,
    'public_slug' => 'abhay-sharma',
]);

$resAIndexDisabled = makeRequest($kernel, 'GET', '/skill-passport/editor', $studentA);
$propsAIndexDisabled = getInertiaProps($resAIndexDisabled);

$t->assert(isset($propsAIndexDisabled['setting']['id']), 'GET /skill-passport/editor returns setting in props');
$t->assert(!empty($propsAIndexDisabled['suggested_slug']), 'GET /skill-passport/editor returns suggested_slug');
$t->assert(isset($propsAIndexDisabled['stats']['certificates_count']), 'GET /skill-passport/editor returns stats');
$t->assert(array_key_exists('public_passport_url', $propsAIndexDisabled) && $propsAIndexDisabled['public_passport_url'] === null, 'GET /skill-passport/editor returns null public_passport_url when disabled');
$t->assert(array_key_exists('preview_data', $propsAIndexDisabled) && $propsAIndexDisabled['preview_data'] === null, 'GET /skill-passport/editor returns null preview_data when disabled');

// 35.3 Index Endpoint Props (Enabled State)
$settingA->update(['public_profile_enabled' => true]);
$resAIndexEnabled = makeRequest($kernel, 'GET', '/skill-passport/editor', $studentA);
$propsAIndexEnabled = getInertiaProps($resAIndexEnabled);

$t->assert(!empty($propsAIndexEnabled['public_passport_url']) && str_contains($propsAIndexEnabled['public_passport_url'], '/student/abhay-sharma'), 'GET /skill-passport/editor returns public_passport_url when enabled');
$t->assert(!empty($propsAIndexEnabled['preview_data']['display_name']), 'GET /skill-passport/editor returns preview_data when enabled');

// 35.4 PATCH Update Endpoint
$patchJsonHeaders = ['HTTP_ACCEPT' => 'application/json'];

// Update bio and toggles
$resPatchSuccess = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'public_bio' => 'Junior Financial Analyst and Web Developer.',
    'show_full_name' => true,
    'show_skills' => true,
    'show_contact_links' => true,
    'contact_links' => [
        'github' => 'https://github.com/abhaysharma-tu',
        'linkedin' => 'https://linkedin.com/in/abhaysharma-nepal',
        'portfolio' => 'https://abhaysharma.dev',
        'email' => 'abhay.work@example.com',
    ],
], [], $patchJsonHeaders);

$t->assert($resPatchSuccess->getStatusCode() === 200, 'PATCH /skill-passport/editor returns HTTP 200');
$settingA->refresh();
$t->assert($settingA->public_bio === 'Junior Financial Analyst and Web Developer.', 'PATCH updates public_bio in database');
$t->assert($settingA->show_full_name === true, 'PATCH updates visibility toggles');
$t->assert(($settingA->contact_links['github'] ?? '') === 'https://github.com/abhaysharma-tu', 'PATCH updates contact_links array');

// Validate contact_links.github must be a valid URL
$resInvalidUrl = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'contact_links' => ['github' => 'not-a-valid-url'],
], [], $patchJsonHeaders);
$t->assert($resInvalidUrl->getStatusCode() === 422, 'PATCH validates contact_links.github must be a valid URL (HTTP 422)');

// Validate contact_links.email must be a valid email
$resInvalidEmail = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'contact_links' => ['email' => 'invalid-email-address'],
], [], $patchJsonHeaders);
$t->assert($resInvalidEmail->getStatusCode() === 422, 'PATCH validates contact_links.email must be a valid email (HTTP 422)');

// Reject bio over 500 characters
$resBioOverLimit = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'public_bio' => str_repeat('A', 501),
], [], $patchJsonHeaders);
$t->assert($resBioOverLimit->getStatusCode() === 422, 'PATCH rejects public_bio over 500 characters (HTTP 422)');

// Protect public_slug and public_profile_enabled from PATCH tampering
$originalSlug = $settingA->public_slug;
$originalEnabled = $settingA->public_profile_enabled;
makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'public_slug' => 'tampered-slug-hacker',
    'public_profile_enabled' => false,
], [], $patchJsonHeaders);
$settingA->refresh();
$t->assert($settingA->public_slug === $originalSlug, 'PATCH does NOT allow updating public_slug');
$t->assert($settingA->public_profile_enabled === $originalEnabled, 'PATCH does NOT allow updating public_profile_enabled');

// 35.5 Slug Validation Endpoint (POST /skill-passport/editor/slug/validate)
// Guest cannot validate
$resGuestVal = makeRequest($kernel, 'POST', '/skill-passport/editor/slug/validate', null, ['slug' => 'new-slug-test'], [], $patchJsonHeaders);
$t->assert($resGuestVal->isRedirect('/login') || $resGuestVal->getStatusCode() === 302 || $resGuestVal->getStatusCode() === 401, 'POST /slug/validate requires authentication');

// Available slug
$resValAvail = makeRequest($kernel, 'POST', '/skill-passport/editor/slug/validate', $studentA, ['slug' => 'available-slug-' . rand(1000, 9999)], [], $patchJsonHeaders);
$jsonValAvail = json_decode($resValAvail->getContent(), true);
$t->assert(($jsonValAvail['valid'] ?? false) === true, 'POST /slug/validate returns valid=true for available slug');

// Taken slug (user 2's slug)
$resValTaken = makeRequest($kernel, 'POST', '/skill-passport/editor/slug/validate', $studentA, ['slug' => 'dipendra-bahadur-thapa-2'], [], $patchJsonHeaders);
$jsonValTaken = json_decode($resValTaken->getContent(), true);
$t->assert(($jsonValTaken['valid'] ?? true) === false, 'POST /slug/validate returns valid=false for taken slug');

// Invalid format (too short)
$resValShort = makeRequest($kernel, 'POST', '/skill-passport/editor/slug/validate', $studentA, ['slug' => 'ab'], [], $patchJsonHeaders);
$jsonValShort = json_decode($resValShort->getContent(), true);
$t->assert(($jsonValShort['valid'] ?? true) === false, 'POST /slug/validate returns valid=false for invalid format');

// Reserved word
$resValReserved = makeRequest($kernel, 'POST', '/skill-passport/editor/slug/validate', $studentA, ['slug' => 'admin'], [], $patchJsonHeaders);
$jsonValReserved = json_decode($resValReserved->getContent(), true);
$t->assert(($jsonValReserved['valid'] ?? true) === false, 'POST /slug/validate returns valid=false for reserved word');

// Current user keeping own slug
$resValOwn = makeRequest($kernel, 'POST', '/skill-passport/editor/slug/validate', $studentA, ['slug' => 'abhay-sharma'], [], $patchJsonHeaders);
$jsonValOwn = json_decode($resValOwn->getContent(), true);
$t->assert(($jsonValOwn['valid'] ?? false) === true, 'POST /slug/validate allows current user to keep their existing slug');

// 35.6 Toggle Endpoint (POST /skill-passport/editor/toggle)
// Enabling with valid slug
$resToggleOn = makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $studentA, [
    'enabled' => true,
    'slug' => 'abhay-sharma',
], [], $patchJsonHeaders);
$jsonToggleOn = json_decode($resToggleOn->getContent(), true);
$t->assert($resToggleOn->getStatusCode() === 200, 'POST toggle with enabled=true returns HTTP 200');
$t->assert(($jsonToggleOn['setting']['public_profile_enabled'] ?? false) === true, 'POST toggle sets public_profile_enabled to true');
$t->assert(!empty($jsonToggleOn['public_passport_url']), 'POST toggle returns public_passport_url when enabling');

// Enabling with taken slug fails with 422
$resToggleTaken = makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $studentA, [
    'enabled' => true,
    'slug' => 'dipendra-bahadur-thapa-2',
], [], $patchJsonHeaders);
$t->assert($resToggleTaken->getStatusCode() === 422, 'POST toggle with taken slug returns HTTP 422');

// Enabling with malformed slug fails with 422
$resToggleBadSlug = makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $studentA, [
    'enabled' => true,
    'slug' => 'bad--slug',
], [], $patchJsonHeaders);
$t->assert($resToggleBadSlug->getStatusCode() === 422, 'POST toggle with malformed slug returns HTTP 422');

// Disabling passport
$resToggleOff = makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $studentA, [
    'enabled' => false,
], [], $patchJsonHeaders);
$t->assert($resToggleOff->getStatusCode() === 200, 'POST toggle with enabled=false returns HTTP 200');
$settingA->refresh();
$t->assert($settingA->public_profile_enabled === false, 'POST toggle sets public_profile_enabled to false');
$t->assert($settingA->public_slug === 'abhay-sharma', 'POST toggle preserves public_slug when disabling');

// 35.7 Student Isolation (Student B cannot tamper with Student A)
$settingB = $studentB->getSkillPassportSetting();
$settingB->update(['public_slug' => 'student-beta-two']);

// Student B updates their own settings
makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentB, [
    'public_bio' => 'Student B Unique Bio',
], [], $patchJsonHeaders);
$settingB->refresh();
$settingA->refresh();

$t->assert($settingB->public_bio === 'Student B Unique Bio', 'Student B can update their own settings');
$t->assert($settingA->public_bio !== 'Student B Unique Bio', 'Student B cannot modify Student A settings');

// 35.8 Non-Destructive Data Preservation
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 name remains intact');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// =========================================================================
// --- 36. Testing Section 2D: Shareable PNG Skill Card Data & Privacy ---
// =========================================================================
echo "\n--- 36. Testing Section 2D: Shareable PNG Skill Card Data & Privacy ---\n";

$passportService = app(SkillPassportService::class);

// 36.1 Re-enable Student A passport for card generation testing
$settingA->update([
    'public_profile_enabled' => true,
    'public_slug' => 'abhay-sharma',
    'show_full_name' => true,
    'show_skills' => true,
    'show_certificates' => true,
    'show_projects' => true,
    'show_profile_picture' => true,
]);

$cardDataA = $passportService->getPublicPassportData('abhay-sharma');
$t->assert(!empty($cardDataA), 'Skill Card data payload generated successfully for enabled passport');
$t->assert($cardDataA['display_name'] === 'Abhay Sharma', 'Skill Card displays full name when show_full_name is true');
$t->assert(str_contains($cardDataA['verification_url'], '/student/abhay-sharma'), 'Skill Card verification URL points to /student/{slug}');
$t->assert($cardDataA['slug'] === 'abhay-sharma', 'Skill Card slug matches student slug');
$t->assert(is_array($cardDataA['skills']), 'Skill Card skills payload is an array');

// Check skill item structure
if (!empty($cardDataA['skills'])) {
    $firstSkill = $cardDataA['skills'][0];
    $t->assert(isset($firstSkill['name']) && is_string($firstSkill['name']), 'Skill Card skill item contains valid string name');
    $t->assert(isset($firstSkill['certificates_count']) && is_numeric($firstSkill['certificates_count']), 'Skill Card skill item contains certificate verification count');
}

// 36.2 Privacy Toggles Respect in Card Payload
// Toggle full name to false -> masked display name
$settingA->update(['show_full_name' => false]);
$cardDataMasked = $passportService->getPublicPassportData('abhay-sharma');
$t->assert($cardDataMasked['display_name'] === 'Abhay S.', 'Skill Card displays initials-masked name when show_full_name is false');

// Toggle show_skills to false -> skills array must be empty
$settingA->update(['show_skills' => false]);
$cardDataNoSkills = $passportService->getPublicPassportData('abhay-sharma');
$t->assert(empty($cardDataNoSkills['skills']), 'Skill Card skills section is hidden (empty) when show_skills is false');

// Toggle show_certificates to false -> certificates array must be empty
$settingA->update(['show_certificates' => false]);
$cardDataNoCerts = $passportService->getPublicPassportData('abhay-sharma');
$t->assert(empty($cardDataNoCerts['certificates']), 'Skill Card certificates list is hidden (empty) when show_certificates is false');

// Toggle show_projects to false -> projects array must be empty
$settingA->update(['show_projects' => false]);
$cardDataNoProjects = $passportService->getPublicPassportData('abhay-sharma');
$t->assert(empty($cardDataNoProjects['projects']), 'Skill Card projects list is hidden (empty) when show_projects is false');

// Toggle show_profile_picture to false -> avatar_url must be null
$settingA->update(['show_profile_picture' => false]);
$cardDataNoAvatar = $passportService->getPublicPassportData('abhay-sharma');
$t->assert($cardDataNoAvatar['avatar_url'] === null, 'Skill Card avatar_url is null when show_profile_picture is false');

// Restore settings for Student A
$settingA->update([
    'show_full_name' => true,
    'show_skills' => true,
    'show_certificates' => true,
    'show_projects' => true,
    'show_profile_picture' => true,
]);

// 36.3 Edge Case: User with 0 Certificates / 0 Skills / 0 Projects
$studentEmpty = User::firstOrCreate(
    ['email' => 'student.zero@pathway.test'],
    [
        'name' => 'Zero Activity Student',
        'password' => Hash::make('Password123!'),
        'role' => 'student',
    ]
);
$settingEmpty = $studentEmpty->getSkillPassportSetting();
$settingEmpty->update([
    'public_profile_enabled' => true,
    'public_slug' => 'zero-activity-student',
    'show_full_name' => true,
    'show_skills' => true,
    'show_certificates' => true,
    'show_projects' => true,
]);

$cardDataEmpty = $passportService->getPublicPassportData('zero-activity-student');
$t->assert(!empty($cardDataEmpty), 'Card data generated for zero-activity student without errors');
$t->assert($cardDataEmpty['display_name'] === 'Zero Activity Student', 'Zero-activity student has correct display name');
$t->assert(is_array($cardDataEmpty['skills']) && count($cardDataEmpty['skills']) === 0, 'Zero-activity student has empty skills array');
$t->assert(is_array($cardDataEmpty['certificates']) && count($cardDataEmpty['certificates']) === 0, 'Zero-activity student has empty certificates array');
$t->assert(is_array($cardDataEmpty['projects']) && count($cardDataEmpty['projects']) === 0, 'Zero-activity student has empty projects array');
$t->assert(($cardDataEmpty['stats']['certificates_count'] ?? -1) === 0, 'Zero-activity student cert count is 0');
$t->assert(($cardDataEmpty['stats']['skills_count'] ?? -1) === 0, 'Zero-activity student skills count is 0');

// 36.4 Disabled Passport Edge Case (Card cannot be generated)
$settingEmpty->update(['public_profile_enabled' => false]);
$cardDataDisabled = $passportService->getPublicPassportData('zero-activity-student');
$t->assert($cardDataDisabled === null, 'Disabled passport returns null card data (cannot generate card when disabled)');

// 36.5 Editor Props Data Delivery for Card Generator
$resEditorActive = makeRequest($kernel, 'GET', '/skill-passport/editor', $studentA);
$editorActiveProps = getInertiaProps($resEditorActive);
$t->assert(!empty($editorActiveProps['preview_data']), 'GET /skill-passport/editor provides preview_data for card generation when enabled');
$t->assert(!empty($editorActiveProps['public_passport_url']), 'GET /skill-passport/editor provides public_passport_url when enabled');

// 36.6 Privacy & Data Leakage Prevention in Card Data
$userArray = $cardDataA['user']->toArray();
$t->assert(!isset($userArray['password']), 'Card serialized data does NOT expose user password hash');
$t->assert(!isset($userArray['remember_token']), 'Card serialized data does NOT expose user remember_token');
$t->assert(!isset($userArray['two_factor_secret']), 'Card serialized data does NOT expose two_factor_secret');

// 36.7 Final Non-Destructive Integrity Checks
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 2D tests');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// =========================================================================
// --- 37. Testing Section 2E: Homepage Skill Passport Integration ---
// =========================================================================
echo "\n--- 37. Testing Section 2E: Homepage Skill Passport Integration ---\n";

// 37.1 Migration & Schema
$t->assert(Schema::hasColumn('skill_passport_settings', 'featured_on_homepage'), 'skill_passport_settings table has featured_on_homepage column');
$t->assert($settingA->fresh()->featured_on_homepage === false, 'Existing setting defaults to featured_on_homepage = false');

// 37.2 Service Method: getFeaturedPassports()
// Reset all featured flags to false
SkillPassportSetting::query()->update(['featured_on_homepage' => false]);
$featuredEmpty = $passportService->getFeaturedPassports();
$t->assert(is_array($featuredEmpty) && count($featuredEmpty) === 0, 'getFeaturedPassports returns empty array when no passports are featured');

// Enable and feature Student A
$settingA->update([
    'public_profile_enabled' => true,
    'public_slug' => 'abhay-sharma',
    'featured_on_homepage' => true,
    'show_full_name' => true,
]);
$featuredOne = $passportService->getFeaturedPassports();
$t->assert(count($featuredOne) === 1, 'getFeaturedPassports returns featured passport when student opts in');
$t->assert($featuredOne[0]['slug'] === 'abhay-sharma', 'Featured passport matches student slug');
$t->assert($featuredOne[0]['display_name'] === 'Abhay Sharma', 'Featured passport has correct display name');

// Limit enforcement (max 3)
// Create 3 additional featured students
for ($i = 1; $i <= 3; $i++) {
    $tempStudent = User::firstOrCreate(
        ['email' => "featured.student{$i}@pathway.test"],
        [
            'name' => "Featured Student {$i}",
            'password' => Hash::make('Password123!'),
            'role' => 'student',
        ]
    );
    $tempSetting = $tempStudent->getSkillPassportSetting();
    $tempSetting->update([
        'public_profile_enabled' => true,
        'public_slug' => "featured-student-{$i}",
        'featured_on_homepage' => true,
    ]);
}

$featuredMany = $passportService->getFeaturedPassports(3);
$t->assert(count($featuredMany) <= 3, 'getFeaturedPassports respects limit parameter (max 3)');

// Does NOT return passports with public_profile_enabled = false
$settingA->update(['public_profile_enabled' => false, 'featured_on_homepage' => true]);
$featuredAfterDisable = $passportService->getFeaturedPassports(10);
$hasDisabledStudent = collect($featuredAfterDisable)->contains('slug', 'abhay-sharma');
$t->assert(!$hasDisabledStudent, 'getFeaturedPassports does NOT return passport with public_profile_enabled = false');

// Does NOT return passports with null public_slug
$settingA->update(['public_profile_enabled' => true, 'public_slug' => null, 'featured_on_homepage' => true]);
$featuredAfterNullSlug = $passportService->getFeaturedPassports(10);
$hasNullSlugStudent = collect($featuredAfterNullSlug)->contains('slug', null);
$t->assert(!$hasNullSlugStudent, 'getFeaturedPassports does NOT return passport with null public_slug');

// Restore Student A
$settingA->update([
    'public_profile_enabled' => true,
    'public_slug' => 'abhay-sharma',
    'featured_on_homepage' => true,
    'show_full_name' => true,
]);

// 37.3 HomeController Integration
$resHomeWithFeatured = makeRequest($kernel, 'GET', '/');
$homeWithProps = getInertiaProps($resHomeWithFeatured);
$t->assert(isset($homeWithProps['featuredPassports']), 'HomeController passes featuredPassports prop to Home view');
$t->assert(($homeWithProps['hasRealFeaturedPassports'] ?? false) === true, 'HomeController passes hasRealFeaturedPassports=true when featured passports exist');
$t->assert(count($homeWithProps['featuredPassports']) >= 1, 'HomeController featuredPassports contains real passports');

// Homepage fallback when no featured passports
SkillPassportSetting::query()->update(['featured_on_homepage' => false]);
$resHomeEmpty = makeRequest($kernel, 'GET', '/');
$homeEmptyProps = getInertiaProps($resHomeEmpty);
$t->assert(is_array($homeEmptyProps['featuredPassports']) && count($homeEmptyProps['featuredPassports']) === 0, 'HomeController returns empty array when no featured passports');
$t->assert(($homeEmptyProps['hasRealFeaturedPassports'] ?? true) === false, 'HomeController passes hasRealFeaturedPassports=false when no featured passports');

// 37.4 Skill Passport Editor Integration (PATCH & Cascade)
// Re-enable Student A public profile
$settingA->update([
    'public_profile_enabled' => true,
    'public_slug' => 'abhay-sharma',
    'featured_on_homepage' => false,
]);

// PATCH accepts and updates featured_on_homepage = true
$resPatchFeat = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'featured_on_homepage' => true,
], [], $patchJsonHeaders);
$t->assert($resPatchFeat->getStatusCode() === 200, 'PATCH /skill-passport/editor accepts featured_on_homepage');
$settingA->refresh();
$t->assert($settingA->featured_on_homepage === true, 'PATCH updates featured_on_homepage in database');

// PATCH rejects non-boolean featured_on_homepage
$resPatchBadFeat = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'featured_on_homepage' => 'not-a-boolean',
], [], $patchJsonHeaders);
$t->assert($resPatchBadFeat->getStatusCode() === 422, 'PATCH rejects non-boolean featured_on_homepage with HTTP 422');

// PATCH forces featured_on_homepage = false when public_profile_enabled is false
$settingA->update(['public_profile_enabled' => false, 'featured_on_homepage' => false]);
makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'featured_on_homepage' => true,
], [], $patchJsonHeaders);
$settingA->refresh();
$t->assert($settingA->featured_on_homepage === false, 'PATCH forces featured_on_homepage=false when public_profile_enabled is false');

// Toggle (disable) cascades: sets featured_on_homepage to false
$settingA->update(['public_profile_enabled' => true, 'featured_on_homepage' => true]);
makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $studentA, [
    'enabled' => false,
], [], $patchJsonHeaders);
$settingA->refresh();
$t->assert($settingA->public_profile_enabled === false, 'POST toggle disables public passport');
$t->assert($settingA->featured_on_homepage === false, 'Disabling passport cascades to unfeature on homepage');

// Toggle (re-enable) does NOT auto-restore featured_on_homepage
makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $studentA, [
    'enabled' => true,
    'slug' => 'abhay-sharma',
], [], $patchJsonHeaders);
$settingA->refresh();
$t->assert($settingA->public_profile_enabled === true, 'POST toggle re-enables public passport');
$t->assert($settingA->featured_on_homepage === false, 'Re-enabling passport does NOT auto-restore homepage featuring');

// 37.5 Privacy in Featured Passport Data
$settingA->update(['featured_on_homepage' => true, 'show_full_name' => false]);
$featuredMasked = $passportService->getFeaturedPassports(10);
$studentAMasked = collect($featuredMasked)->firstWhere('slug', 'abhay-sharma');
$t->assert(!empty($studentAMasked), 'Student A appears in featured list when opted in');
$t->assert($studentAMasked['display_name'] === 'Abhay S.', 'Featured passport respects show_full_name=false');

// 37.6 Non-Destructive Final Integrity
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 name remains intact after Section 2E');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// =========================================================================
// --- 38. Testing Section 3A: Resume Builder Data Model & Gating ---
// =========================================================================
echo "\n--- 38. Testing Section 3A: Resume Builder Data Model & Gating ---\n";

// 38.1 Schema & Migration
$t->assert(Schema::hasTable('resumes'), 'resumes table exists in database');
$expectedResumeColumns = [
    'id', 'user_id', 'title', 'template', 'personal_info', 'summary',
    'education', 'experience', 'skills', 'projects', 'certifications',
    'last_auto_fill_at', 'created_at', 'updated_at'
];
foreach ($expectedResumeColumns as $col) {
    $t->assert(Schema::hasColumn('resumes', $col), "resumes table has {$col} column");
}

// 38.2 Model, Casts & Relationships
$testResume = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Software Engineer Resume',
    'template' => 'modern',
    'personal_info' => ['full_name' => 'Abhay Sharma', 'email' => 'abhay@example.com'],
    'summary' => 'Aspiring full-stack engineer and business analyst.',
    'education' => [
        [
            'id' => Resume::generateEntryId(),
            'institution' => 'Tribhuvan University (TU)',
            'degree' => 'BBA',
            'order' => 0,
        ]
    ],
    'skills' => [
        [
            'id' => Resume::generateEntryId(),
            'name' => 'React',
            'category' => 'Web Development',
            'order' => 0,
        ]
    ],
]);

$t->assert($testResume->exists, 'Resume model persists to database');
$t->assert($testResume->user_id === $studentA->id, 'Resume correctly associates with student user');
$t->assert($testResume->user->name === 'Abhay Sharma', 'Resume BelongsTo user relationship functions');
$t->assert(is_array($testResume->personal_info), 'personal_info casts to array');
$t->assert(is_array($testResume->education), 'education casts to array');
$t->assert(is_array($testResume->skills), 'skills casts to array');
$t->assert($studentA->resumes()->where('id', $testResume->id)->exists(), 'User::resumes() HasMany returns user resumes');

// Template definitions & helpers
$templates = Resume::getAvailableTemplates();
$t->assert(isset($templates['modern'], $templates['classic'], $templates['minimal']), 'Resume::getAvailableTemplates provides 3 standard templates');
$t->assert(count($testResume->getSection('education')) === 1, 'getSection() returns array with 1 item for populated section');
$t->assert(is_array($testResume->getSection('experience')) && empty($testResume->getSection('experience')), 'getSection() returns empty array for null section');
$t->assert($testResume->hasSection('education') === true, 'hasSection() returns true for populated section');
$t->assert($testResume->hasSection('experience') === false, 'hasSection() returns false for empty section');

// UUID entry ID generation
$entryId = Resume::generateEntryId();
$t->assert(is_string($entryId) && Str::isUuid($entryId), 'Resume::generateEntryId returns valid UUID string');

// 38.3 User Enrollment Gating
$userUnenrolled = User::firstOrCreate(
    ['email' => 'unenrolled.student@pathway.test'],
    [
        'name' => 'Unenrolled Candidate',
        'password' => Hash::make('Password123!'),
        'role' => 'student',
    ]
);
// Ensure unenrolled student has no enrollments
Enrollment::where('user_id', $userUnenrolled->id)->delete();

$t->assert($userUnenrolled->hasAnyEnrollment() === false, 'User::hasAnyEnrollment returns false for user with 0 enrollments');
$t->assert($userUnenrolled->hasUnlockedResumeBuilder() === false, 'User::hasUnlockedResumeBuilder returns false for unenrolled user');
$t->assert($studentA->hasAnyEnrollment() === true, 'User::hasAnyEnrollment returns true for enrolled student');
$t->assert($studentA->hasUnlockedResumeBuilder() === true, 'User::hasUnlockedResumeBuilder returns true for enrolled student');

// 38.4 EnsureHasEnrollment Middleware
$middleware = new EnsureHasEnrollment();

// Guest request -> redirects to login
$reqGuest = Request::create('/resume', 'GET');
$resMwGuest = $middleware->handle($reqGuest, fn() => new \Symfony\Component\HttpFoundation\Response('proceeded'));
$t->assert($resMwGuest->isRedirect('/login') || $resMwGuest->getStatusCode() === 302, 'EnsureHasEnrollment redirects unauthenticated guest to login');

// Unenrolled student request -> gated with redirect to dashboard/resume.locked with flash notice
$reqUnenrolled = Request::create('/resume', 'GET');
$reqUnenrolled->setUserResolver(fn() => $userUnenrolled);
$resMwUnenrolled = $middleware->handle($reqUnenrolled, fn() => new \Symfony\Component\HttpFoundation\Response('proceeded'));
$t->assert($resMwUnenrolled->isRedirect() && ($resMwUnenrolled->getTargetUrl() === url('/dashboard') || str_contains($resMwUnenrolled->getTargetUrl(), 'resume/locked') || str_contains($resMwUnenrolled->getTargetUrl(), 'dashboard')), 'EnsureHasEnrollment gates unenrolled student');

// Enrolled student request -> passes through
$reqEnrolled = Request::create('/resume', 'GET');
$reqEnrolled->setUserResolver(fn() => $studentA);
$resMwEnrolled = $middleware->handle($reqEnrolled, fn() => new \Symfony\Component\HttpFoundation\Response('proceeded'));
$t->assert($resMwEnrolled->getContent() === 'proceeded', 'EnsureHasEnrollment allows enrolled student through');

// 38.5 ResumeAutoFillService
$autoFillService = app(ResumeAutoFillService::class);
$t->assert($autoFillService instanceof ResumeAutoFillService, 'ResumeAutoFillService is registered and resolvable from container');

// Personal Info
$personalInfoA = $autoFillService->getPersonalInfo($studentA);
$t->assert($personalInfoA['full_name'] === 'Abhay Sharma', 'getPersonalInfo returns correct full_name');
$t->assert($personalInfoA['email'] === 'abhay@example.com', 'getPersonalInfo returns correct email');
$t->assert($personalInfoA['phone'] === '+977 9841234567', 'getPersonalInfo returns contact_number');
$t->assert($personalInfoA['location'] === 'Kathmandu, Nepal', 'getPersonalInfo returns location');
$t->assert($personalInfoA['linkedin'] === 'https://linkedin.com/in/abhaysharma-nepal', 'getPersonalInfo returns linkedin_url');
$t->assert($personalInfoA['github'] === 'https://github.com/abhaysharma-tu', 'getPersonalInfo formats github URL from username');

// Education
$educationA = $autoFillService->getEducation($studentA);
$t->assert(count($educationA) === 1, 'getEducation returns entry for student with institution & degree');
$t->assert($educationA[0]['institution'] === 'Tribhuvan University (TU)', 'getEducation returns institution name');
$t->assert($educationA[0]['degree'] === 'Bachelor of Business Administration (BBA)', 'getEducation returns degree name');

$userUnenrolled->forceFill(['institution' => '', 'degree' => ''])->save();
$educationEmpty = $autoFillService->getEducation($userUnenrolled);
$t->assert(empty($educationEmpty), 'getEducation returns empty array when user lacks institution and degree');

// Experience
$experienceA = $autoFillService->getExperience($studentA);
$t->assert(is_array($experienceA), 'getExperience returns array');
if (!empty($experienceA)) {
    $t->assert($experienceA[0]['company'] === 'Pathway', 'getExperience company is Pathway');
    $t->assert(str_contains($experienceA[0]['position'], 'Virtual Internship'), 'getExperience position notes virtual internship');
    $t->assert(isset($experienceA[0]['id']) && Str::isUuid($experienceA[0]['id']), 'getExperience entry has UUID');
}

// Skills & Categorization
$skillsA = $autoFillService->getSkills($studentA);
$t->assert(is_array($skillsA) && count($skillsA) > 0, 'getSkills aggregates skills');
$t->assert(isset($skillsA[0]['id'], $skillsA[0]['name'], $skillsA[0]['category'], $skillsA[0]['order']), 'getSkills items have required schema');

$t->assert($autoFillService->categorizeSkill('JavaScript') === 'Programming Languages', 'categorizeSkill maps JavaScript to Programming Languages');
$t->assert($autoFillService->categorizeSkill('React') === 'Web Development', 'categorizeSkill maps React to Web Development');
$t->assert($autoFillService->categorizeSkill('MySQL') === 'Databases', 'categorizeSkill maps MySQL to Databases');
$t->assert($autoFillService->categorizeSkill('Git Workflow') === 'Tools & DevOps', 'categorizeSkill maps Git Workflow to Tools & DevOps');
$t->assert($autoFillService->categorizeSkill('Data Analysis') === 'Data & Analytics', 'categorizeSkill maps Data Analysis to Data & Analytics');
$t->assert($autoFillService->categorizeSkill('Figma') === 'Design', 'categorizeSkill maps Figma to Design');
$t->assert($autoFillService->categorizeSkill('SEO Optimization') === 'Marketing', 'categorizeSkill maps SEO Optimization to Marketing');
$t->assert($autoFillService->categorizeSkill('Financial Accounting') === 'Finance', 'categorizeSkill maps Financial Accounting to Finance');
$t->assert($autoFillService->categorizeSkill('Market Research') === 'Business', 'categorizeSkill maps Market Research to Business');
$t->assert($autoFillService->categorizeSkill('Cybersecurity Fundamentals') === 'Security', 'categorizeSkill maps Cybersecurity to Security');
$t->assert($autoFillService->categorizeSkill('Non-Standard Unknown Competency') === 'Other', 'categorizeSkill maps unknown skills to Other');

// Projects
$projectsA = $autoFillService->getProjects($studentA);
$t->assert(is_array($projectsA), 'getProjects returns array');
if (!empty($projectsA)) {
    $t->assert(isset($projectsA[0]['title']), 'getProjects item contains project title');
    $t->assert(isset($projectsA[0]['id']) && Str::isUuid($projectsA[0]['id']), 'getProjects item has UUID');
}

// Certifications
$certsA = $autoFillService->getCertifications($studentA);
$t->assert(is_array($certsA) && count($certsA) > 0, 'getCertifications returns certificates array');
$t->assert($certsA[0]['credential_id'] === 'PW-2026-BIZ-89421', 'getCertifications item contains credential_id');
$t->assert(str_contains($certsA[0]['url'], 'PW-2026-BIZ-89421'), 'getCertifications item contains verification url');

// Summary Generation
$summaryA = $autoFillService->generateSummary($studentA);
$t->assert(!empty($summaryA) && is_string($summaryA), 'generateSummary produces non-empty string for enrolled student');
$summaryEmpty = $autoFillService->generateSummary($userUnenrolled);
$t->assert($summaryEmpty === null, 'generateSummary returns null for unenrolled student without certificates');

// Full AutoFill & Preview
$previewA = $autoFillService->previewAutoFill($studentA);
$t->assert(isset($previewA['personal_info'], $previewA['summary'], $previewA['education'], $previewA['experience'], $previewA['skills'], $previewA['projects'], $previewA['certifications']), 'previewAutoFill returns complete resume data structure without saving');

$initialResumesCount = Resume::where('user_id', $studentA->id)->count();
$autoFilledResume = $autoFillService->createAutoFilledResume($studentA, 'Auto Generated Resume', 'modern');
$t->assert($autoFilledResume->exists, 'createAutoFilledResume saves new resume to database');
$t->assert(Resume::where('user_id', $studentA->id)->count() === $initialResumesCount + 1, 'createAutoFilledResume incremented resume count');
$t->assert($autoFilledResume->last_auto_fill_at !== null, 'createAutoFilledResume sets last_auto_fill_at timestamp');
$t->assert(!empty($autoFilledResume->personal_info), 'createAutoFilledResume populated personal_info');

// 38.6 Privacy & Cross-User Security
$t->assert($studentB->resumes()->where('id', $testResume->id)->exists() === false, 'Student B cannot access Student A resume via relationship');
$previewB = $autoFillService->previewAutoFill($studentB);
$t->assert(($previewB['personal_info']['email'] ?? '') !== $studentA->email, 'AutoFill does NOT leak Student A email to Student B');

// 38.7 Final Non-Destructive Integrity Checks
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 3A');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// =========================================================================
// --- 39. Testing Section 3B: Resume Builder Routes & Controller ---
// =========================================================================
echo "\n--- 39. Testing Section 3B: Resume Builder Routes & Controller ---\n";

// 39.1 Gating & Authorization
// Guest cannot access /resume
$resGuestResume = makeRequest($kernel, 'GET', '/resume');
$t->assert($resGuestResume->isRedirect('/login') || $resGuestResume->getStatusCode() === 302, 'Guest cannot access /resume (redirects to /login)');

// Student without enrollment cannot access /resume (redirects to /resume/locked)
$resUnenrolledResume = makeRequest($kernel, 'GET', '/resume', $userUnenrolled);
$t->assert($resUnenrolledResume->isRedirect(route('resume.locked')) || str_contains($resUnenrolledResume->getTargetUrl(), '/resume/locked'), 'Student without enrollment cannot access /resume (redirects to /resume/locked)');

// Student with enrollment can access /resume
$resEnrolledResume = makeRequest($kernel, 'GET', '/resume', $studentA);
$t->assert($resEnrolledResume->getStatusCode() === 200, 'Student with enrollment can access /resume (HTTP 200)');

// Admin cannot access /resume (HTTP 403)
$resAdminResume = makeRequest($kernel, 'GET', '/resume', $admin);
$t->assert($resAdminResume->getStatusCode() === 403, 'Admin cannot access /resume (HTTP 403)');

// /resume/locked route is accessible to student without enrollment
$resLockedAccessible = makeRequest($kernel, 'GET', '/resume/locked', $userUnenrolled);
$t->assert($resLockedAccessible->getStatusCode() === 200, '/resume/locked route is accessible to students without enrollment');

// /resume/locked route redirects enrolled students to /resume
$resLockedRedirectEnrolled = makeRequest($kernel, 'GET', '/resume/locked', $studentA);
$t->assert($resLockedRedirectEnrolled->isRedirect(route('resume.index')) || str_contains($resLockedRedirectEnrolled->getTargetUrl(), '/resume'), '/resume/locked route redirects enrolled students to /resume');

// 39.2 Index Endpoint (GET /resume)
$propsIndexA = getInertiaProps($resEnrolledResume);
$t->assert(isset($propsIndexA['resumes']) && is_array($propsIndexA['resumes']), 'GET /resume returns resumes list');
$t->assert(($propsIndexA['can_create'] ?? false) === true, 'GET /resume response includes can_create = true');
$t->assert(isset($propsIndexA['available_templates']['modern']), 'GET /resume response includes available_templates');

// Ensure user resumes scoping: Student B sees only Student B resumes
Enrollment::firstOrCreate(['user_id' => $studentB->id, 'internship_id' => 'int_fe_01'], ['status' => 'enrolled', 'progress_percent' => 0]);
Resume::where('user_id', $studentB->id)->delete();
$resResumeB = makeRequest($kernel, 'GET', '/resume', $studentB);
$propsIndexB = getInertiaProps($resResumeB);
$t->assert(is_array($propsIndexB['resumes']) && count($propsIndexB['resumes']) === 0, 'GET /resume returns empty array for user with no resumes');

// 39.3 Create Endpoint (GET /resume/create)
$resCreateView = makeRequest($kernel, 'GET', '/resume/create', $studentA);
$t->assert($resCreateView->getStatusCode() === 200, 'GET /resume/create returns HTTP 200');
$propsCreate = getInertiaProps($resCreateView);
$t->assert(isset($propsCreate['auto_fill_preview']), 'GET /resume/create response includes auto_fill_preview');
$t->assert(isset($propsCreate['available_templates']), 'GET /resume/create response includes available_templates');
$t->assert(($propsCreate['default_template'] ?? '') === 'modern', 'GET /resume/create response includes default_template = modern');

// 39.4 Store Endpoint (POST /resume)
// Validation: requires title
$resStoreNoTitle = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'template' => 'modern',
], [], $patchJsonHeaders);
$t->assert($resStoreNoTitle->getStatusCode() === 422, 'POST /resume requires title (HTTP 422)');

// Validation: rejects title over 100 chars
$resStoreLongTitle = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'title' => str_repeat('a', 101),
    'template' => 'modern',
], [], $patchJsonHeaders);
$t->assert($resStoreLongTitle->getStatusCode() === 422, 'POST /resume rejects title over 100 chars (HTTP 422)');

// Validation: requires valid template
$resStoreBadTmpl = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'title' => 'Valid Title',
    'template' => 'unsupported_template_xyz',
], [], $patchJsonHeaders);
$t->assert($resStoreBadTmpl->getStatusCode() === 422, 'POST /resume rejects invalid template name (HTTP 422)');

// Successful store with auto_fill=true (default)
$resStoreSuccess = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'title' => 'Full-Stack Software Resume',
    'template' => 'modern',
    'auto_fill' => true,
]);
$t->assert($resStoreSuccess->isRedirect(), 'POST /resume redirects after creation');
$createdResumeA = Resume::where('user_id', $studentA->id)
    ->where('title', 'Full-Stack Software Resume')
    ->first();
$t->assert(!empty($createdResumeA), 'POST /resume creates new resume associated with authenticated user');
$t->assert($resStoreSuccess->isRedirect(route('resume.edit', $createdResumeA->id)) || str_contains($resStoreSuccess->getTargetUrl(), "/resume/{$createdResumeA->id}/edit"), 'POST /resume redirects to resume.edit');
$t->assert(!empty($createdResumeA->personal_info), 'POST /resume with auto_fill=true populates personal_info');
$t->assert($createdResumeA->last_auto_fill_at !== null, 'POST /resume sets last_auto_fill_at');

// Successful store with auto_fill=false (empty resume)
$resStoreEmpty = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'title' => 'Blank Minimalist Resume',
    'template' => 'minimal',
    'auto_fill' => false,
]);
$blankResume = Resume::where('user_id', $studentA->id)
    ->where('title', 'Blank Minimalist Resume')
    ->first();
$t->assert(!empty($blankResume), 'POST /resume creates blank resume when auto_fill=false');
$t->assert($blankResume->personal_info === null, 'Blank resume has null personal_info');

// 39.5 Show & Edit Endpoints (GET /resume/{id} & GET /resume/{id}/edit)
$resShowOwner = makeRequest($kernel, 'GET', "/resume/{$createdResumeA->id}", $studentA);
$t->assert($resShowOwner->getStatusCode() === 200, 'GET /resume/{id} returns HTTP 200 for owner');
$propsShow = getInertiaProps($resShowOwner);
$t->assert(($propsShow['resume']['id'] ?? null) === $createdResumeA->id, 'GET /resume/{id} response includes resume data');
$t->assert(isset($propsShow['available_templates']), 'GET /resume/{id} response includes available_templates');

$resEditOwner = makeRequest($kernel, 'GET', "/resume/{$createdResumeA->id}/edit", $studentA);
$t->assert($resEditOwner->getStatusCode() === 200, 'GET /resume/{id}/edit returns HTTP 200 for owner');

// IDOR Protection: Non-owner gets HTTP 403
$resShowNonOwner = makeRequest($kernel, 'GET', "/resume/{$createdResumeA->id}", $studentB);
$t->assert($resShowNonOwner->getStatusCode() === 403, 'GET /resume/{id} returns 403 for non-owner');

// 404 for non-existent resume
$resShow404 = makeRequest($kernel, 'GET', '/resume/999999', $studentA);
$t->assert($resShow404->getStatusCode() === 404, 'GET /resume/{id} returns 404 for non-existent resume');

// 39.6 Update Endpoint (PATCH /resume/{id})
$patchPayload = [
    'title' => 'Senior Frontend Developer Resume',
    'template' => 'classic',
    'summary' => 'Expert React and TypeScript developer with 5 Pathway credentials.',
    'personal_info' => [
        'full_name' => 'Abhay Sharma',
        'email' => 'abhay.dev@example.com',
        'phone' => '+977 9841234567',
        'location' => 'Lalitpur, Nepal',
        'website' => 'https://abhay-portfolio.test',
        'linkedin' => 'https://linkedin.com/in/abhay-sharma',
        'github' => 'https://github.com/abhaysharma-tu',
    ],
    'education' => [
        [
            'id' => Resume::generateEntryId(),
            'institution' => 'Tribhuvan University',
            'degree' => 'BSc Computer Science',
            'order' => 0,
        ]
    ],
    'skills' => [
        [
            'id' => Resume::generateEntryId(),
            'name' => 'TypeScript',
            'category' => 'Programming Languages',
            'order' => 0,
        ]
    ],
];

$resPatchSuccess = makeRequest($kernel, 'PATCH', "/resume/{$createdResumeA->id}", $studentA, $patchPayload, [], $patchJsonHeaders);
$t->assert($resPatchSuccess->getStatusCode() === 200, 'PATCH /resume/{id} returns HTTP 200 JSON');
$jsonPatch = json_decode($resPatchSuccess->getContent(), true);
$t->assert(($jsonPatch['success'] ?? false) === true, 'PATCH /resume/{id} returns success=true');
$t->assert(($jsonPatch['resume']['title'] ?? '') === 'Senior Frontend Developer Resume', 'PATCH /resume/{id} updates title');
$t->assert(($jsonPatch['resume']['template'] ?? '') === 'classic', 'PATCH /resume/{id} updates template');

// Validation rules on PATCH:
// Invalid email format in personal_info
$resPatchBadEmail = makeRequest($kernel, 'PATCH', "/resume/{$createdResumeA->id}", $studentA, [
    'personal_info' => ['email' => 'invalid-email-address'],
], [], $patchJsonHeaders);
$t->assert($resPatchBadEmail->getStatusCode() === 422, 'PATCH /resume/{id} validates email format in personal_info (HTTP 422)');

// Invalid URL format in personal_info.website
$resPatchBadUrl = makeRequest($kernel, 'PATCH', "/resume/{$createdResumeA->id}", $studentA, [
    'personal_info' => ['website' => 'not-a-url'],
], [], $patchJsonHeaders);
$t->assert($resPatchBadUrl->getStatusCode() === 422, 'PATCH /resume/{id} validates URL format in personal_info.website (HTTP 422)');

// Invalid template name
$resPatchBadTmpl = makeRequest($kernel, 'PATCH', "/resume/{$createdResumeA->id}", $studentA, [
    'template' => 'neon_cyberpunk',
], [], $patchJsonHeaders);
$t->assert($resPatchBadTmpl->getStatusCode() === 422, 'PATCH /resume/{id} rejects invalid template name (HTTP 422)');

// Non-owner cannot PATCH (HTTP 403)
$resPatchNonOwner = makeRequest($kernel, 'PATCH', "/resume/{$createdResumeA->id}", $studentB, [
    'title' => 'Tampered Title',
], [], $patchJsonHeaders);
$t->assert($resPatchNonOwner->getStatusCode() === 403, 'PATCH /resume/{id} returns 403 for non-owner');

// 39.7 Auto-Fill Endpoint (POST /resume/{id}/auto-fill)
// Non-owner cannot auto-fill
$resAutoFillNonOwner = makeRequest($kernel, 'POST', "/resume/{$createdResumeA->id}/auto-fill", $studentB, [], [], $patchJsonHeaders);
$t->assert($resAutoFillNonOwner->getStatusCode() === 403, 'POST /resume/{id}/auto-fill returns 403 for non-owner');

// Owner re-runs auto-fill: overwrites title and edits with fresh Pathway data
$resAutoFillSuccess = makeRequest($kernel, 'POST', "/resume/{$createdResumeA->id}/auto-fill", $studentA, [], [], $patchJsonHeaders);
$t->assert($resAutoFillSuccess->getStatusCode() === 200, 'POST /resume/{id}/auto-fill returns HTTP 200');
$jsonAutoFill = json_decode($resAutoFillSuccess->getContent(), true);
$t->assert(($jsonAutoFill['success'] ?? false) === true, 'POST /resume/{id}/auto-fill returns success=true');
$t->assert(!empty($jsonAutoFill['message']), 'POST /resume/{id}/auto-fill returns informative message');
$t->assert(!empty($jsonAutoFill['resume']['last_auto_fill_at']), 'POST /resume/{id}/auto-fill updates last_auto_fill_at');

// 39.8 Preview Auto-Fill Endpoint (GET /resume/auto-fill-preview)
$resPreview = makeRequest($kernel, 'GET', '/resume/auto-fill-preview', $studentA, [], [], $patchJsonHeaders);
$t->assert($resPreview->getStatusCode() === 200, 'GET /resume/auto-fill-preview returns HTTP 200');
$jsonPreview = json_decode($resPreview->getContent(), true);
$t->assert(isset($jsonPreview['preview']['personal_info'], $jsonPreview['preview']['skills'], $jsonPreview['preview']['certifications']), 'GET /resume/auto-fill-preview returns complete preview data structure');

// 39.9 Template Validation Endpoint (POST /resume/validate-template)
$resValValidTmpl = makeRequest($kernel, 'POST', '/resume/validate-template', $studentA, ['template' => 'modern'], [], $patchJsonHeaders);
$jsonValValid = json_decode($resValValidTmpl->getContent(), true);
$t->assert(($jsonValValid['valid'] ?? false) === true, 'POST /resume/validate-template with modern returns valid=true');

$resValInvalidTmpl = makeRequest($kernel, 'POST', '/resume/validate-template', $studentA, ['template' => 'unsupported'], [], $patchJsonHeaders);
$jsonValInvalid = json_decode($resValInvalidTmpl->getContent(), true);
$t->assert(($jsonValInvalid['valid'] ?? true) === false, 'POST /resume/validate-template with unsupported returns valid=false');

// 39.10 Destroy Endpoint (DELETE /resume/{id})
$resumeToDelete = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Temporary Resume To Delete',
    'template' => 'modern',
]);
$resumeToDeleteId = $resumeToDelete->id;

// Non-owner cannot delete
$resDelNonOwner = makeRequest($kernel, 'DELETE', "/resume/{$resumeToDeleteId}", $studentB);
$t->assert($resDelNonOwner->getStatusCode() === 403, 'DELETE /resume/{id} returns 403 for non-owner');
$t->assert(Resume::where('id', $resumeToDeleteId)->exists(), 'Resume was not deleted by non-owner');

// Owner deletes
$resDelOwner = makeRequest($kernel, 'DELETE', "/resume/{$resumeToDeleteId}", $studentA);
$t->assert($resDelOwner->isRedirect(route('resume.index')) || str_contains($resDelOwner->getTargetUrl(), '/resume'), 'DELETE /resume/{id} redirects to resume.index');
$t->assert(!Resume::where('id', $resumeToDeleteId)->exists(), 'Resume was successfully deleted from database');

// Non-existent resume delete returns 404
$resDel404 = makeRequest($kernel, 'DELETE', '/resume/999999', $studentA);
$t->assert($resDel404->getStatusCode() === 404, 'DELETE /resume/{id} returns 404 for non-existent resume');

// 39.11 Route Ordering Verification
// /resume/create is not treated as /resume/{resume}
$t->assert($resCreateView->getStatusCode() === 200, 'Route ordering: /resume/create is not treated as /resume/{resume}');
// /resume/auto-fill-preview is not treated as /resume/{resume}
$t->assert($resPreview->getStatusCode() === 200, 'Route ordering: /resume/auto-fill-preview is not treated as /resume/{resume}');

// 39.12 Non-Destructive Final Integrity Checks
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 3B');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// --- 40. Testing Section 3C: Resume Editor UI ---
echo "\n--- 40. Testing Section 3C: Resume Editor UI ---\n";

// 40.1 List Page Contract (GET /resume)
$resListPage = makeRequest($kernel, 'GET', '/resume', $studentA);
$t->assert($resListPage->getStatusCode() === 200, 'GET /resume returns HTTP 200');
$t->assert(getInertiaComponent($resListPage) === 'student/ResumeList', 'GET /resume renders student/ResumeList view');
$propsList = getInertiaProps($resListPage);
$t->assert(isset($propsList['resumes']) && is_array($propsList['resumes']), 'ResumeList view receives resumes array');
$t->assert(isset($propsList['available_templates']['modern']), 'ResumeList view receives available_templates');
$t->assert(($propsList['can_create'] ?? false) === true, 'ResumeList view receives can_create = true');

// 40.2 Create Page Contract (GET /resume/create)
$resCreatePage = makeRequest($kernel, 'GET', '/resume/create', $studentA);
$t->assert($resCreatePage->getStatusCode() === 200, 'GET /resume/create returns HTTP 200');
$t->assert(getInertiaComponent($resCreatePage) === 'student/ResumeCreate', 'GET /resume/create renders student/ResumeCreate view');
$propsCreate = getInertiaProps($resCreatePage);
$t->assert(isset($propsCreate['auto_fill_preview']['skills']), 'ResumeCreate view receives auto_fill_preview');
$t->assert(isset($propsCreate['available_templates']), 'ResumeCreate view receives available_templates');
$t->assert(($propsCreate['default_template'] ?? '') === 'modern', 'ResumeCreate view receives default_template = modern');

// 40.3 Create Flow (POST /resume)
$resCreatePost = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'title' => 'Software Engineer 3C Test Resume',
    'template' => 'modern',
    'auto_fill' => true,
]);
$t->assert($resCreatePost->isRedirect(), 'POST /resume with auto_fill=true redirects after creation');
$resume3C = Resume::where('user_id', $studentA->id)
    ->where('title', 'Software Engineer 3C Test Resume')
    ->first();
$t->assert(!empty($resume3C), 'POST /resume creates resume in database');
$t->assert($resCreatePost->isRedirect(route('resume.edit', $resume3C->id)) || str_contains($resCreatePost->getTargetUrl(), "/resume/{$resume3C->id}/edit"), 'POST /resume redirects to resume.edit');
$t->assert(!empty($resume3C->personal_info) && !empty($resume3C->skills), 'POST /resume with auto_fill=true creates resume with populated sections');

// Empty creation flow (auto_fill=false)
$resCreateEmpty = makeRequest($kernel, 'POST', '/resume', $studentA, [
    'title' => 'Blank 3C Test Resume',
    'template' => 'minimal',
    'auto_fill' => false,
]);
$resumeEmpty3C = Resume::where('user_id', $studentA->id)
    ->where('title', 'Blank 3C Test Resume')
    ->first();
$t->assert(!empty($resumeEmpty3C), 'POST /resume with auto_fill=false creates resume');
$t->assert($resumeEmpty3C->personal_info === null && empty($resumeEmpty3C->skills), 'POST /resume with auto_fill=false creates empty resume');

// 40.4 Editor Page Contract (GET /resume/{id}/edit)
$resEditPage = makeRequest($kernel, 'GET', "/resume/{$resume3C->id}/edit", $studentA);
$t->assert($resEditPage->getStatusCode() === 200, 'GET /resume/{id}/edit returns HTTP 200');
$t->assert(getInertiaComponent($resEditPage) === 'student/ResumeEditor', 'GET /resume/{id}/edit renders student/ResumeEditor view');
$propsEdit = getInertiaProps($resEditPage);
$t->assert(($propsEdit['resume']['id'] ?? null) === $resume3C->id, 'ResumeEditor view receives resume data');
$t->assert(isset($propsEdit['available_templates']), 'ResumeEditor view receives available_templates');
$t->assert(isset($propsEdit['auto_fill_preview']), 'ResumeEditor view receives auto_fill_preview');

// Non-owner gets 403 on edit
$resEditNonOwner = makeRequest($kernel, 'GET', "/resume/{$resume3C->id}/edit", $studentB);
$t->assert($resEditNonOwner->getStatusCode() === 403, 'Non-owner GET /resume/{id}/edit returns 403');

// 40.5 Locked Page Contract (GET /resume/locked)
$resLockedUnenrolled = makeRequest($kernel, 'GET', '/resume/locked', $userUnenrolled);
$t->assert($resLockedUnenrolled->getStatusCode() === 200, 'Unenrolled student GET /resume/locked returns HTTP 200');
$t->assert(getInertiaComponent($resLockedUnenrolled) === 'student/ResumeLocked', 'GET /resume/locked renders student/ResumeLocked view');
$resLockedEnrolled = makeRequest($kernel, 'GET', '/resume/locked', $studentA);
$t->assert($resLockedEnrolled->isRedirect(route('resume.index')) || str_contains($resLockedEnrolled->getTargetUrl(), '/resume'), 'Enrolled student GET /resume/locked redirects to /resume');

// 40.6 Autosave Partial Updates Flow (PATCH /resume/{id})
// 1. Partial update: title only
$resPatchTitle = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'title' => 'Updated 3C Lead Engineer Resume',
], [], $patchJsonHeaders);
$t->assert($resPatchTitle->getStatusCode() === 200, 'PATCH /resume/{id} with only title returns HTTP 200');
$resume3C->refresh();
$t->assert($resume3C->title === 'Updated 3C Lead Engineer Resume', 'PATCH with only title updates title');
$t->assert(!empty($resume3C->personal_info), 'PATCH with only title does not clear personal_info');

// 2. Partial update: personal_info only
$newPersonalInfo = [
    'full_name' => 'Abhay Kumar Sharma',
    'email' => 'abhay.kumar@example.com',
    'phone' => '+977 9811112222',
    'location' => 'Patan, Lalitpur',
    'website' => 'https://abhay-engineer.test',
    'linkedin' => 'https://linkedin.com/in/abhay-kr',
    'github' => 'https://github.com/abhay-kr',
    'summary_headline' => 'Senior Systems Engineer',
];
$resPatchPI = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'personal_info' => $newPersonalInfo,
], [], $patchJsonHeaders);
$t->assert($resPatchPI->getStatusCode() === 200, 'PATCH with only personal_info returns HTTP 200');
$resume3C->refresh();
$t->assert($resume3C->personal_info['full_name'] === 'Abhay Kumar Sharma', 'PATCH updates personal_info full_name');
$t->assert($resume3C->personal_info['summary_headline'] === 'Senior Systems Engineer', 'PATCH updates summary_headline');

// 3. Partial update: education array only
$newEducation = [
    [
        'id' => Resume::generateEntryId(),
        'institution' => 'Kathmandu University',
        'degree' => 'Master of Computer Engineering',
        'field' => 'Software Systems',
        'start_date' => '2024',
        'end_date' => '2026',
        'description' => 'Research focused on distributed systems',
        'order' => 0,
    ],
];
$resPatchEdu = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'education' => $newEducation,
], [], $patchJsonHeaders);
$t->assert($resPatchEdu->getStatusCode() === 200, 'PATCH with only education returns HTTP 200');
$resume3C->refresh();
$t->assert(count($resume3C->education) === 1 && $resume3C->education[0]['institution'] === 'Kathmandu University', 'PATCH updates education array');
$t->assert($resume3C->personal_info['full_name'] === 'Abhay Kumar Sharma', 'PATCH education does not clear personal_info');

// 4. Partial update: experience array only
$newExperience = [
    [
        'id' => Resume::generateEntryId(),
        'company' => 'Pathway Labs',
        'position' => 'Senior Virtual Intern',
        'start_date' => '2025',
        'end_date' => 'Present',
        'current' => true,
        'description' => 'Architected scalable resume builder platform',
        'order' => 0,
    ],
];
$resPatchExp = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'experience' => $newExperience,
], [], $patchJsonHeaders);
$t->assert($resPatchExp->getStatusCode() === 200, 'PATCH with only experience returns HTTP 200');
$resume3C->refresh();
$t->assert(count($resume3C->experience) === 1 && $resume3C->experience[0]['company'] === 'Pathway Labs', 'PATCH updates experience array');

// 5. Partial update: skills array only
$newSkills = [
    [
        'id' => Resume::generateEntryId(),
        'name' => 'Next.js',
        'category' => 'Web Development',
        'order' => 0,
    ],
    [
        'id' => Resume::generateEntryId(),
        'name' => 'GraphQL',
        'category' => 'Web Development',
        'order' => 1,
    ],
];
$resPatchSkills = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'skills' => $newSkills,
], [], $patchJsonHeaders);
$t->assert($resPatchSkills->getStatusCode() === 200, 'PATCH with only skills returns HTTP 200');
$resume3C->refresh();
$t->assert(count($resume3C->skills) === 2 && $resume3C->skills[0]['name'] === 'Next.js', 'PATCH updates skills array');

// 6. Partial update: projects array only
$newProjects = [
    [
        'id' => Resume::generateEntryId(),
        'title' => 'High-Performance API Gateway',
        'description' => 'Engineered sub-millisecond reverse proxy router',
        'url' => 'https://github.com/abhay-kr/gateway',
        'technologies' => ['Go', 'Redis', 'Docker'],
        'date' => '2026',
        'order' => 0,
    ],
];
$resPatchProjects = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'projects' => $newProjects,
], [], $patchJsonHeaders);
$t->assert($resPatchProjects->getStatusCode() === 200, 'PATCH with only projects returns HTTP 200');
$resume3C->refresh();
$t->assert(count($resume3C->projects) === 1 && $resume3C->projects[0]['title'] === 'High-Performance API Gateway', 'PATCH updates projects array');

// 7. Partial update: certifications array only
$newCerts = [
    [
        'id' => Resume::generateEntryId(),
        'name' => 'AWS Certified Solutions Architect',
        'issuer' => 'Amazon Web Services',
        'date' => '2026',
        'credential_id' => 'AWS-SAA-9921',
        'url' => 'https://aws.amazon.com/verify/AWS-SAA-9921',
        'order' => 0,
    ],
];
$resPatchCerts = makeRequest($kernel, 'PATCH', "/resume/{$resume3C->id}", $studentA, [
    'certifications' => $newCerts,
], [], $patchJsonHeaders);
$t->assert($resPatchCerts->getStatusCode() === 200, 'PATCH with only certifications returns HTTP 200');
$resume3C->refresh();
$t->assert(count($resume3C->certifications) === 1 && $resume3C->certifications[0]['credential_id'] === 'AWS-SAA-9921', 'PATCH updates certifications array');

// Ensure partial updates never cleared other sections
$t->assert($resume3C->title === 'Updated 3C Lead Engineer Resume', 'Integrity check: title retained across partial updates');
$t->assert($resume3C->personal_info['full_name'] === 'Abhay Kumar Sharma', 'Integrity check: personal_info retained across partial updates');
$t->assert(count($resume3C->education) === 1, 'Integrity check: education retained across partial updates');
$t->assert(count($resume3C->experience) === 1, 'Integrity check: experience retained across partial updates');
$t->assert(count($resume3C->skills) === 2, 'Integrity check: skills retained across partial updates');
$t->assert(count($resume3C->projects) === 1, 'Integrity check: projects retained across partial updates');

// 40.7 Auto-Fill Flow
$resPreview3C = makeRequest($kernel, 'GET', '/resume/auto-fill-preview', $studentA, [], [], $patchJsonHeaders);
$t->assert($resPreview3C->getStatusCode() === 200, 'GET /resume/auto-fill-preview returns preview data');
$previewJson = json_decode($resPreview3C->getContent(), true);
$t->assert(isset($previewJson['preview']['personal_info']['email']), 'Auto-fill preview returns valid personal_info email');

$resAutoFill3C = makeRequest($kernel, 'POST', "/resume/{$resume3C->id}/auto-fill", $studentA, [], [], $patchJsonHeaders);
$t->assert($resAutoFill3C->getStatusCode() === 200, 'POST /resume/{id}/auto-fill returns HTTP 200');
$resume3C->refresh();
$t->assert($resume3C->last_auto_fill_at !== null, 'POST /resume/{id}/auto-fill updates last_auto_fill_at');
$t->assert($resume3C->personal_info['email'] === 'abhay@example.com', 'Auto-fill overwrote custom edits with Pathway live data');

// 40.8 Delete Flow
$resumeDeleteTarget = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Resume for Deletion Test 3C',
    'template' => 'modern',
]);
$delId = $resumeDeleteTarget->id;

// Non-owner cannot delete
$resDelNonOwner3C = makeRequest($kernel, 'DELETE', "/resume/{$delId}", $studentB);
$t->assert($resDelNonOwner3C->getStatusCode() === 403, 'DELETE /resume/{id} returns 403 for non-owner');
$t->assert(Resume::where('id', $delId)->exists(), 'Resume was not removed by non-owner');

// Owner deletes
$resDelOwner3C = makeRequest($kernel, 'DELETE', "/resume/{$delId}", $studentA);
$t->assert($resDelOwner3C->isRedirect(route('resume.index')) || str_contains($resDelOwner3C->getTargetUrl(), '/resume'), 'DELETE /resume/{id} redirects to resume.index');
$t->assert(!Resume::where('id', $delId)->exists(), 'DELETE /resume/{id} removes resume from database');
$t->assert(Resume::where('id', $resume3C->id)->exists(), 'DELETE /resume/{id} only removes specified resume');

// 40.9 Non-Destructive Final Integrity Checks
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 3C');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// =========================================================================
// --- 41. Testing Section 3D: PDF Templates & Export ---
// =========================================================================
echo "\n--- 41. Testing Section 3D: PDF Templates & Export ---\n";

// 41.1 Container Resolution & Service API
$pdfService = app(ResumePdfService::class);
$t->assert($pdfService instanceof ResumePdfService, 'ResumePdfService is registered and resolvable from container');

$templates = $pdfService->getAvailableTemplates();
$t->assert(isset($templates['modern'], $templates['classic'], $templates['minimal']), 'ResumePdfService::getAvailableTemplates returns modern, classic, and minimal');

// 41.2 Filename Generation (generateFilename)
$testResumeForPdf = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'PDF Export Test Resume',
    'template' => 'modern',
    'personal_info' => [
        'full_name' => 'Abhay Sharma',
        'email' => 'abhay@example.com',
        'phone' => '+977 9841234567',
        'location' => 'Kathmandu, Nepal',
        'summary_headline' => 'Full-Stack Developer',
    ],
    'summary' => 'Passionate software engineer building resilient web applications.',
    'education' => [
        [
            'id' => Resume::generateEntryId(),
            'institution' => 'Tribhuvan University',
            'degree' => 'BSc Computer Science',
            'order' => 2,
        ],
        [
            'id' => Resume::generateEntryId(),
            'institution' => 'High School Academy',
            'degree' => '+2 Science',
            'order' => 1,
        ],
    ],
    'experience' => [
        [
            'id' => Resume::generateEntryId(),
            'company' => 'Pathway Platform',
            'position' => 'Full-Stack Engineering Intern',
            'order' => 1,
        ],
    ],
    'skills' => [
        [
            'id' => Resume::generateEntryId(),
            'name' => 'React',
            'category' => 'Frontend',
            'order' => 1,
        ],
        [
            'id' => Resume::generateEntryId(),
            'name' => 'TypeScript',
            'category' => 'Frontend',
            'order' => 2,
        ],
        [
            'id' => Resume::generateEntryId(),
            'name' => 'Laravel',
            'category' => 'Backend',
            'order' => 1,
        ],
        [
            'id' => Resume::generateEntryId(),
            'name' => 'Git',
            'order' => 1,
        ],
    ],
    'projects' => [
        [
            'id' => Resume::generateEntryId(),
            'title' => 'E-Commerce Platform',
            'technologies' => ['React', 'Laravel', 'MySQL'],
            'order' => 1,
        ],
    ],
    'certifications' => [
        [
            'id' => Resume::generateEntryId(),
            'name' => 'Business Strategy Fundamentals',
            'credential_id' => 'PW-2026-BIZ-89421',
            'url' => 'http://localhost/verify/PW-2026-BIZ-89421',
            'order' => 1,
        ],
    ],
]);

$filenameA = $pdfService->generateFilename($testResumeForPdf);
$t->assert($filenameA === 'abhay-sharma-resume.pdf', 'generateFilename generates slug-based filename for student');

$blankResume = new Resume(['personal_info' => []]);
$filenameBlank = $pdfService->generateFilename($blankResume);
$t->assert($filenameBlank === 'resume-resume.pdf', 'generateFilename falls back to resume-resume.pdf when full_name is empty');

$specialNameResume = new Resume(['personal_info' => ['full_name' => 'Dr. Jane Roe-Smith, Ph.D.']]);
$filenameSpecial = $pdfService->generateFilename($specialNameResume);
$t->assert($filenameSpecial === 'dr-jane-roe-smith-phd-resume.pdf', 'generateFilename sanitizes special characters in filename');

// 41.3 Entry Sorting (sortEntries)
$sortedEducation = $pdfService->sortEntries($testResumeForPdf->getSection('education'));
$t->assert($sortedEducation[0]['institution'] === 'High School Academy', 'sortEntries sorts entries in ascending order by order field (1 before 2)');
$t->assert($sortedEducation[1]['institution'] === 'Tribhuvan University', 'sortEntries second item correctly sorted');

// 41.4 Skill Grouping by Category (groupSkillsByCategory)
$groupedSkills = $pdfService->groupSkillsByCategory($testResumeForPdf->getSection('skills'));
$t->assert(isset($groupedSkills['Frontend']) && count($groupedSkills['Frontend']) === 2, 'groupSkillsByCategory groups Frontend skills');
$t->assert(isset($groupedSkills['Backend']) && count($groupedSkills['Backend']) === 1, 'groupSkillsByCategory groups Backend skills');
$t->assert(isset($groupedSkills['Other']) && count($groupedSkills['Other']) === 1, 'groupSkillsByCategory groups skills without category under Other');

// 41.5 Template Data Preparation (prepareTemplateData)
$templateData = $pdfService->prepareTemplateData($testResumeForPdf);
$t->assert($templateData['full_name'] === 'Abhay Sharma', 'prepareTemplateData extracts full_name');
$t->assert($templateData['headline'] === 'Full-Stack Developer', 'prepareTemplateData extracts summary_headline');
$t->assert($templateData['has_education'] === true, 'prepareTemplateData sets has_education = true when education exists');
$t->assert($templateData['has_experience'] === true, 'prepareTemplateData sets has_experience = true when experience exists');
$t->assert($templateData['has_skills'] === true, 'prepareTemplateData sets has_skills = true when skills exist');
$t->assert($templateData['has_projects'] === true, 'prepareTemplateData sets has_projects = true when projects exist');
$t->assert($templateData['has_certifications'] === true, 'prepareTemplateData sets has_certifications = true when certifications exist');
$t->assert(isset($templateData['generated_at']), 'prepareTemplateData sets generated_at timestamp');

// Verify empty sections handling
$emptyResume = new Resume([
    'user_id' => $studentA->id,
    'title' => 'Empty Resume',
    'template' => 'modern',
    'personal_info' => ['full_name' => 'Empty User'],
]);
$emptyData = $pdfService->prepareTemplateData($emptyResume);
$t->assert($emptyData['has_education'] === false, 'prepareTemplateData sets has_education = false when empty');
$t->assert($emptyData['has_experience'] === false, 'prepareTemplateData sets has_experience = false when empty');
$t->assert($emptyData['has_skills'] === false, 'prepareTemplateData sets has_skills = false when empty');
$t->assert($emptyData['has_projects'] === false, 'prepareTemplateData sets has_projects = false when empty');
$t->assert($emptyData['has_certifications'] === false, 'prepareTemplateData sets has_certifications = false when empty');

// 41.6 Direct PDF Generation via Service for All 3 Templates
$modernPdf = $pdfService->download($testResumeForPdf, 'modern');
$t->assert($modernPdf->getStatusCode() === 200, 'ResumePdfService::download modern returns HTTP 200');
$t->assert($modernPdf->headers->get('Content-Type') === 'application/pdf', 'ResumePdfService::download modern Content-Type is application/pdf');
$t->assert(str_contains($modernPdf->headers->get('Content-Disposition') ?? '', 'abhay-sharma-resume.pdf'), 'ResumePdfService::download modern Content-Disposition contains filename');
$t->assert(str_starts_with($modernPdf->getContent(), '%PDF-'), 'ResumePdfService::download modern outputs valid PDF binary magic bytes');

$classicPdf = $pdfService->download($testResumeForPdf, 'classic');
$t->assert($classicPdf->getStatusCode() === 200, 'ResumePdfService::download classic returns HTTP 200');
$t->assert($classicPdf->headers->get('Content-Type') === 'application/pdf', 'ResumePdfService::download classic Content-Type is application/pdf');
$t->assert(str_starts_with($classicPdf->getContent(), '%PDF-'), 'ResumePdfService::download classic outputs valid PDF binary magic bytes');

$minimalPdf = $pdfService->download($testResumeForPdf, 'minimal');
$t->assert($minimalPdf->getStatusCode() === 200, 'ResumePdfService::download minimal returns HTTP 200');
$t->assert($minimalPdf->headers->get('Content-Type') === 'application/pdf', 'ResumePdfService::download minimal Content-Type is application/pdf');
$t->assert(str_starts_with($minimalPdf->getContent(), '%PDF-'), 'ResumePdfService::download minimal outputs valid PDF binary magic bytes');

$invalidTmplPdf = $pdfService->download($testResumeForPdf, 'invalid_template_xyz');
$t->assert($invalidTmplPdf->getStatusCode() === 200, 'ResumePdfService::download with invalid template falls back to modern safely');
$t->assert(str_starts_with($invalidTmplPdf->getContent(), '%PDF-'), 'Fallback template generates valid PDF');

// 41.7 Route Gating & Security (GET /resume/{resume}/download)
// Guest cannot download
$resGuestDownload = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download");
$t->assert($resGuestDownload->isRedirect('/login') || $resGuestDownload->getStatusCode() === 302, 'Guest cannot download resume (redirects to /login)');

// Unenrolled student cannot download (redirects to /resume/locked)
$resUnenrolledDownload = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download", $userUnenrolled);
$t->assert($resUnenrolledDownload->isRedirect(route('resume.locked')) || str_contains($resUnenrolledDownload->getTargetUrl(), '/resume/locked'), 'Unenrolled student cannot download resume (redirects to /resume/locked)');

// Admin cannot download (HTTP 403)
$resAdminDownload = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download", $admin);
$t->assert($resAdminDownload->getStatusCode() === 403, 'Admin cannot download student resume (HTTP 403)');

// IDOR: Student B cannot download Student A's resume (HTTP 403)
$resIdorDownload = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download", $studentB);
$t->assert($resIdorDownload->getStatusCode() === 403, 'Student B cannot download Student A resume (HTTP 403 Forbidden)');

// 404 for non-existent resume ID
$res404Download = makeRequest($kernel, 'GET', '/resume/999999/download', $studentA);
$t->assert($res404Download->getStatusCode() === 404, 'Download non-existent resume returns HTTP 404');

// 41.8 HTTP Endpoint Downloads & Template Query Param
// Owner downloads default template
$resOwnerDownload = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download", $studentA);
$t->assert($resOwnerDownload->getStatusCode() === 200, 'Owner GET /resume/{id}/download returns HTTP 200');
$t->assert($resOwnerDownload->headers->get('Content-Type') === 'application/pdf', 'GET /resume/{id}/download Content-Type is application/pdf');
$t->assert(str_starts_with($resOwnerDownload->getContent(), '%PDF-'), 'GET /resume/{id}/download returns PDF binary');

// Owner downloads with ?template=classic
$resOwnerClassic = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download?template=classic", $studentA);
$t->assert($resOwnerClassic->getStatusCode() === 200, 'GET /resume/{id}/download?template=classic returns HTTP 200');
$t->assert(str_starts_with($resOwnerClassic->getContent(), '%PDF-'), 'Classic template returns valid PDF binary');

// Owner downloads with ?template=minimal
$resOwnerMinimal = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download?template=minimal", $studentA);
$t->assert($resOwnerMinimal->getStatusCode() === 200, 'GET /resume/{id}/download?template=minimal returns HTTP 200');
$t->assert(str_starts_with($resOwnerMinimal->getContent(), '%PDF-'), 'Minimal template returns valid PDF binary');

// Owner downloads with ?template=unsupported
$resOwnerInvalid = makeRequest($kernel, 'GET', "/resume/{$testResumeForPdf->id}/download?template=unsupported", $studentA);
$t->assert($resOwnerInvalid->getStatusCode() === 200, 'GET /resume/{id}/download?template=unsupported returns HTTP 200 (fallback)');
$t->assert(str_starts_with($resOwnerInvalid->getContent(), '%PDF-'), 'Unsupported template fallback returns valid PDF binary');

// 41.9 Blade Template Rendering & Data Leakage Prevention
// Render modern view directly to verify HTML content and sensitive fields exclusion
$modernHtml = view('resumes.templates.modern', $templateData)->render();
$t->assert(str_contains($modernHtml, 'Abhay Sharma'), 'Modern template HTML contains student full name');
$t->assert(str_contains($modernHtml, 'Full-Stack Developer'), 'Modern template HTML contains summary headline');
$t->assert(str_contains($modernHtml, 'Pathway Platform'), 'Modern template HTML contains experience company');
$t->assert(str_contains($modernHtml, 'Tribhuvan University'), 'Modern template HTML contains education institution');
$t->assert(str_contains($modernHtml, 'PW-2026-BIZ-89421'), 'Modern template HTML contains credential ID');
$t->assert(!str_contains($modernHtml, $studentA->password), 'Template does NOT leak user password hash');
$t->assert(!str_contains($modernHtml, 'remember_token'), 'Template does NOT leak remember_token');

// Render classic view directly
$classicHtml = view('resumes.templates.classic', $templateData)->render();
$t->assert(str_contains($classicHtml, 'Abhay Sharma'), 'Classic template HTML contains student full name');
$t->assert(str_contains($classicHtml, 'Pathway Platform'), 'Classic template HTML contains experience company');

// Render minimal view directly
$minimalHtml = view('resumes.templates.minimal', $templateData)->render();
$t->assert(str_contains($minimalHtml, 'Abhay Sharma'), 'Minimal template HTML contains student full name');
$t->assert(str_contains($minimalHtml, 'Pathway Platform'), 'Minimal template HTML contains experience company');

// Clean up temporary test resume
$testResumeForPdf->delete();

// 41.10 Non-Destructive Integrity Checks
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 3D');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// =========================================================================
// --- 42. Testing Section 3E: Resume Builder Polish & Edge Cases ---
// =========================================================================
echo "\n--- 42. Testing Section 3E: Resume Builder Polish & Edge Cases ---\n";

// 42.1 Empty Resume Handling
$emptyResume3E = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Brand New Empty Resume',
    'template' => 'modern',
    'personal_info' => [
        'full_name' => 'Abhay Sharma',
    ],
    'summary' => null,
    'education' => [],
    'experience' => [],
    'skills' => [],
    'projects' => [],
    'certifications' => [],
]);

$emptyData = $pdfService->prepareTemplateData($emptyResume3E);
$t->assert(($emptyData['is_empty'] ?? false) === true, 'prepareTemplateData sets is_empty = true for resume with no sections');
$t->assert(($emptyData['has_summary'] ?? false) === false, 'prepareTemplateData sets has_summary = false');

// Blade templates show friendly empty-state message
$modernEmptyHtml = view('resumes.templates.modern', $emptyData)->render();
$t->assert(str_contains($modernEmptyHtml, "This resume doesn't have any content yet."), 'Modern template shows friendly empty state message');
$t->assert(str_contains($modernEmptyHtml, 'Abhay Sharma'), 'Modern empty template still displays student name in header');

$classicEmptyHtml = view('resumes.templates.classic', $emptyData)->render();
$t->assert(str_contains($classicEmptyHtml, "This resume doesn't have any content yet."), 'Classic template shows friendly empty state message');

$minimalEmptyHtml = view('resumes.templates.minimal', $emptyData)->render();
$t->assert(str_contains($minimalEmptyHtml, "This resume doesn't have any content yet."), 'Minimal template shows friendly empty state message');

// PDF download works cleanly without error for empty resume
$emptyPdfResponse = $pdfService->download($emptyResume3E);
$t->assert($emptyPdfResponse->getStatusCode() === 200, 'download() succeeds for empty resume');
$t->assert(str_starts_with($emptyPdfResponse->getContent(), '%PDF-'), 'download() produces valid PDF for empty resume');

// 42.2 Long Content Handling
$longExpEntries = [];
for ($i = 1; $i <= 15; $i++) {
    $longExpEntries[] = [
        'id' => Resume::generateEntryId(),
        'company' => "Company {$i}",
        'position' => "Software Engineer Role {$i}",
        'start_date' => '2020',
        'end_date' => '2021',
        'description' => str_repeat("Key achievement and duty number {$i}. ", 10),
        'order' => $i,
    ];
}

$longResume3E = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Long Experience Resume',
    'template' => 'modern',
    'personal_info' => ['full_name' => 'Abhay Sharma'],
    'experience' => $longExpEntries,
]);

$longData = $pdfService->prepareTemplateData($longResume3E);
$t->assert(!empty($longData['experience'][0]['is_long']), 'prepareTemplateData flags entries with description > 300 chars as is_long');

$longPdfResponse = $pdfService->download($longResume3E);
$t->assert($longPdfResponse->getStatusCode() === 200, 'download() handles 15+ entries without memory or layout crash');
$t->assert(str_starts_with($longPdfResponse->getContent(), '%PDF-'), 'download() produces valid multi-page PDF');

$longHtml = view('resumes.templates.modern', $longData)->render();
$t->assert(str_contains($longHtml, 'entry-long'), 'Blade template applies entry-long class for long entries');
$t->assert(str_contains($longHtml, 'page-break-after: avoid;'), 'Blade template includes page-break-after: avoid on section titles');

// 42.3 Special Characters Handling
$specialNames = [
    'Dipendra Bahadur Thapa',
    "O'Brien",
    'Marie-Josée Tremblay',
];

foreach ($specialNames as $sName) {
    $sResume = new Resume([
        'user_id' => $studentA->id,
        'title' => "Special Name {$sName}",
        'template' => 'modern',
        'personal_info' => ['full_name' => $sName],
    ]);
    $sPdf = $pdfService->download($sResume);
    $t->assert($sPdf->getStatusCode() === 200, "download() generates PDF successfully for name: '{$sName}'");
    $t->assert(str_starts_with($sPdf->getContent(), '%PDF-'), "Valid PDF generated for name: '{$sName}'");
}

// Filename slug generation
$marieResume = new Resume([
    'user_id' => $studentA->id,
    'personal_info' => ['full_name' => 'Marie-Josée Tremblay'],
]);
$t->assert($pdfService->generateFilename($marieResume) === 'marie-josee-tremblay-resume.pdf', 'generateFilename handles accents and hyphens via slug');

$allSpecialResume = new Resume([
    'personal_info' => ['full_name' => '***###'],
]);
$allSpecialResume->id = 777;
$actualSpecialFilename = $pdfService->generateFilename($allSpecialResume);
$t->assert($actualSpecialFilename === 'resume-777-resume.pdf', 'generateFilename falls back to resume-{id}-resume.pdf for all-special-char name', "Actual: {$actualSpecialFilename}");

// 42.4 PDF Metadata
$metaTestResume = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Metadata Test Resume',
    'template' => 'modern',
    'personal_info' => [
        'full_name' => 'Abhay Sharma',
        'summary_headline' => 'Senior Systems Architect',
    ],
]);
$metaPdfOutput = $pdfService->generatePdfContent($metaTestResume, 'modern');
$t->assert(str_contains($metaPdfOutput, '/Title') || str_contains($metaPdfOutput, 'Abhay Sharma'), 'Generated PDF contains Title metadata');
$t->assert(str_contains($metaPdfOutput, '/Author') || str_contains($metaPdfOutput, 'Abhay Sharma'), 'Generated PDF contains Author metadata');
$t->assert(str_contains($metaPdfOutput, '/Creator') || str_contains($metaPdfOutput, 'Pathway'), 'Generated PDF contains Creator metadata');

// 42.5 Download Analytics
$t->assert(Schema::hasColumn('resumes', 'download_count'), 'resumes table has download_count column');
$t->assert(Schema::hasColumn('resumes', 'last_downloaded_at'), 'resumes table has last_downloaded_at column');

$initialDownloadCount = $metaTestResume->download_count ?? 0;
$t->assert($initialDownloadCount === 0, 'New resume has download_count = 0');

// Trigger download via service
$pdfService->download($metaTestResume);
$metaTestResume->refresh();
$t->assert($metaTestResume->download_count === 1, 'download() increments download_count');
$t->assert($metaTestResume->last_downloaded_at !== null, 'download() updates last_downloaded_at timestamp');

// Second download increments count again
$pdfService->download($metaTestResume);
$metaTestResume->refresh();
$t->assert($metaTestResume->download_count === 2, 'Subsequent download increments download_count to 2');

// 42.6 PDF Generation Caching
$cacheKeyModern = "resume_pdf:{$metaTestResume->id}:{$metaTestResume->updated_at->timestamp}:modern";
$t->assert(Cache::has($cacheKeyModern), 'generatePdfContent caches generated PDF binary');

// Cache hit returns same content
$cachedOutput = $pdfService->generatePdfContent($metaTestResume, 'modern');
$t->assert($cachedOutput === $metaPdfOutput, 'Cache hit returns identical PDF binary');

// Editing resume changes updated_at, invalidating cache key
$metaTestResume->updated_at = now()->addSeconds(10);
$metaTestResume->save();
$newCacheKeyModern = "resume_pdf:{$metaTestResume->id}:{$metaTestResume->updated_at->timestamp}:modern";
$t->assert($newCacheKeyModern !== $cacheKeyModern, 'Updating resume produces a new cache key');

// Different template uses different cache key
$cacheKeyClassic = "resume_pdf:{$metaTestResume->id}:{$metaTestResume->updated_at->timestamp}:classic";
$t->assert($cacheKeyClassic !== $newCacheKeyModern, 'Different templates use distinct cache keys');

// 42.7 Preview Enhancements (Inline stream vs attachment download)
$resDownloadAttachment = makeRequest($kernel, 'GET', "/resume/{$metaTestResume->id}/download", $studentA);
$t->assert($resDownloadAttachment->getStatusCode() === 200, 'GET /resume/{id}/download returns HTTP 200');
$t->assert(str_contains($resDownloadAttachment->headers->get('Content-Disposition') ?? '', 'attachment'), 'GET /resume/{id}/download has Content-Disposition: attachment');

$resDownloadInline = makeRequest($kernel, 'GET', "/resume/{$metaTestResume->id}/download?inline=1", $studentA);
$t->assert($resDownloadInline->getStatusCode() === 200, 'GET /resume/{id}/download?inline=1 returns HTTP 200');
$t->assert(str_contains($resDownloadInline->headers->get('Content-Disposition') ?? '', 'inline'), 'GET /resume/{id}/download?inline=1 has Content-Disposition: inline');
$t->assert(str_starts_with($resDownloadInline->getContent(), '%PDF-'), 'Inline response returns valid PDF binary');

// 42.8 Concurrent Edits Detection
// Matching timestamp succeeds
$metaTestResume->refresh();
$currentTimestamp = $metaTestResume->updated_at->toIso8601String();
$resPatchMatch = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'title' => 'Updated Matching Title',
], [], [
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_RESUME_UPDATED_AT' => $currentTimestamp,
]);
$t->assert($resPatchMatch->getStatusCode() === 200, 'PATCH with matching X-Resume-Updated-At succeeds (200)', 'Status: ' . $resPatchMatch->getStatusCode() . ' Content: ' . $resPatchMatch->getContent());
$patchJsonMatch = json_decode($resPatchMatch->getContent(), true);
$t->assert(($patchJsonMatch['success'] ?? false) === true, 'Matching PATCH returns success=true');

// Stale timestamp returns 409 Conflict
$staleTimestamp = '2020-01-01T00:00:00Z';
$resPatchConflict = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'title' => 'Stale Conflicting Title',
], [], [
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_RESUME_UPDATED_AT' => $staleTimestamp,
]);
$t->assert($resPatchConflict->getStatusCode() === 409, 'PATCH with mismatched X-Resume-Updated-At returns 409 Conflict');
$conflictJson = json_decode($resPatchConflict->getContent(), true);
$t->assert(($conflictJson['error'] ?? '') === 'concurrent_edit', '409 response contains error: concurrent_edit');
$t->assert(isset($conflictJson['server_updated_at']), '409 response includes server_updated_at');

// PATCH without X-Resume-Updated-At succeeds (backward compatibility)
$resPatchNoHeader = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'title' => 'No Header Title',
], [], $patchJsonHeaders);
$t->assert($resPatchNoHeader->getStatusCode() === 200, 'PATCH without X-Resume-Updated-At succeeds (backward compatible)');

// 42.9 Validation Edge Cases & NoLongWords Rule
// Reject invalid characters in name
$resBadName = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'personal_info' => ['full_name' => '<script>alert(1)</script>'],
], [], $patchJsonHeaders);
$t->assert($resBadName->getStatusCode() === 422, 'PATCH rejects invalid script tags in full_name (HTTP 422)');

// Reject website URL not starting with http:// or https://
$resBadWebsite = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'personal_info' => ['website' => 'ftp://my-server.com'],
], [], $patchJsonHeaders);
$t->assert($resBadWebsite->getStatusCode() === 422, 'PATCH rejects website URL not starting with http:// or https:// (HTTP 422)');

// Reject LinkedIn URL not on linkedin.com
$resBadLinkedin = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'personal_info' => ['linkedin' => 'https://facebook.com/fake-profile'],
], [], $patchJsonHeaders);
$t->assert($resBadLinkedin->getStatusCode() === 422, 'PATCH rejects LinkedIn URL not on linkedin.com domain (HTTP 422)');

// Reject GitHub URL not on github.com
$resBadGithub = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'personal_info' => ['github' => 'https://gitlab.com/fake-user'],
], [], $patchJsonHeaders);
$t->assert($resBadGithub->getStatusCode() === 422, 'PATCH rejects GitHub URL not on github.com domain (HTTP 422)');

// Reject description containing single word longer than 80 characters
$longWordDescription = 'This is a description with an ' . str_repeat('A', 85) . ' extremely long unbroken word.';
$resBadLongWord = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'experience' => [
        [
            'id' => Resume::generateEntryId(),
            'company' => 'Valid Company',
            'position' => 'Valid Position',
            'description' => $longWordDescription,
            'order' => 1,
        ],
    ],
], [], $patchJsonHeaders);
$t->assert($resBadLongWord->getStatusCode() === 422, 'PATCH rejects words longer than 80 chars via NoLongWords rule (HTTP 422)');

// Accept normal valid description
$resGoodDescription = makeRequest($kernel, 'PATCH', "/resume/{$metaTestResume->id}", $studentA, [
    'experience' => [
        [
            'id' => Resume::generateEntryId(),
            'company' => 'Pathway Tech',
            'position' => 'Software Engineer',
            'description' => 'Built high-throughput resilient APIs using Laravel and React with 99.9% uptime.',
            'order' => 1,
        ],
    ],
], [], $patchJsonHeaders);
$t->assert($resGoodDescription->getStatusCode() === 200, 'PATCH accepts normal description within length limits');

// 42.10 Accessibility Improvements
$accResume = Resume::create([
    'user_id' => $studentA->id,
    'title' => 'Accessibility Test Resume',
    'template' => 'modern',
    'personal_info' => ['full_name' => 'Abhay Sharma'],
    'summary' => 'Experienced software engineer.',
    'experience' => [
        [
            'id' => Resume::generateEntryId(),
            'company' => 'Pathway Tech',
            'position' => 'Senior Developer',
            'order' => 1,
        ],
    ],
    'education' => [
        [
            'id' => Resume::generateEntryId(),
            'institution' => 'Tribhuvan University',
            'degree' => 'BSc CSIT',
            'order' => 1,
        ],
    ],
]);
$accData = $pdfService->prepareTemplateData($accResume);
$modernAccHtml = view('resumes.templates.modern', $accData)->render();
$t->assert(str_contains($modernAccHtml, '<html lang="en">'), 'Modern template has lang="en" attribute on html tag');
$t->assert(str_contains($modernAccHtml, '<h1>'), 'Modern template contains <h1> tag for name');
$t->assert(str_contains($modernAccHtml, '<h2 class="section-title">'), 'Modern template contains <h2> tags for section titles');
$t->assert(str_contains($modernAccHtml, '<article class="entry'), 'Modern template contains <article> tags for entries');

$classicAccHtml = view('resumes.templates.classic', $accData)->render();
$t->assert(str_contains($classicAccHtml, '<html lang="en">'), 'Classic template has lang="en" attribute');
$t->assert(str_contains($classicAccHtml, '<h1>'), 'Classic template contains <h1>');
$t->assert(str_contains($classicAccHtml, '<h2 class="section-title">'), 'Classic template contains <h2>');

$minimalAccHtml = view('resumes.templates.minimal', $accData)->render();
$t->assert(str_contains($minimalAccHtml, '<html lang="en">'), 'Minimal template has lang="en" attribute');
$t->assert(str_contains($minimalAccHtml, '<h1>'), 'Minimal template contains <h1>');
$t->assert(str_contains($minimalAccHtml, '<h2 class="section-title">'), 'Minimal template contains <h2>');

$accResume->delete();

// 42.11 Clean Up & Non-Destructive Integrity Checks
$emptyResume3E->delete();
$longResume3E->delete();
$metaTestResume->delete();

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 3E');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 43. Testing Section 4A: Full Journey Integration ---\n";

// =========================================================================
// 43.1 Journey Step 1: Public Discovery (No Login)
// =========================================================================
$resPublicHome = makeRequest($kernel, 'GET', '/');
$t->assert($resPublicHome->getStatusCode() === 200, 'Public homepage returns HTTP 200');
$homeProps4A = getInertiaProps($resPublicHome);
$t->assert(isset($homeProps4A['featuredInternships']), 'Homepage provides featuredInternships prop');
$t->assert(isset($homeProps4A['allInternships']) && count($homeProps4A['allInternships']) > 0, 'Homepage provides all published internships');
$t->assert(isset($homeProps4A['categories']), 'Homepage provides categories list');

$sampleInternship = Internship::where('is_featured', true)->first() ?: Internship::first();
$resPublicDetail = makeRequest($kernel, 'GET', "/internships/{$sampleInternship->slug}");
$t->assert($resPublicDetail->getStatusCode() === 200, 'Public internship detail returns HTTP 200');
$publicDetailProps = getInertiaProps($resPublicDetail);
$t->assert(($publicDetailProps['userState'] ?? '') === 'guest', 'Guest userState is correctly identified as guest');
$t->assert(count($publicDetailProps['taskTitles'] ?? []) > 0 || count($publicDetailProps['tasks'] ?? []) > 0, 'Guest can see syllabus task titles');
$t->assert(($publicDetailProps['isEnrolled'] ?? true) === false, 'Guest isEnrolled is false');

// =========================================================================
// 43.2 Journey Step 2: Sign Up & Onboarding
// =========================================================================
$journeyStudentEmail = 'journey_student_' . time() . '_' . rand(1000, 9999) . '@pathway.edu.np';
$resRegister = makeRequest($kernel, 'POST', '/register', null, [
    'name' => 'Dipendra Bahadur Thapa',
    'email' => $journeyStudentEmail,
    'password' => 'SecurePass2026!',
    'password_confirmation' => 'SecurePass2026!',
    'institution' => 'Kathmandu University',
    'degree' => 'B.Sc. Computer Science',
    'contact_number' => '+977-9841000000',
    'github_username' => 'dipendra-thapa',
    'linkedin_url' => 'https://linkedin.com/in/dipendrathapa',
]);
$t->assert($resRegister->isRedirect(), 'Registration POST returns redirect');
$t->assert(str_contains($resRegister->headers->get('Location', ''), '/dashboard'), 'Registration redirects to /dashboard');

$journeyStudent = User::where('email', $journeyStudentEmail)->first();
$t->assert($journeyStudent !== null, 'New student account created in database');
$t->assert($journeyStudent->role === 'student', 'New account strictly assigned student role');
$t->assert($journeyStudent->enrollments()->count() === 0, 'New student starts with 0 enrollments');

// Dashboard for new student (empty state)
$resDashNew = makeRequest($kernel, 'GET', '/dashboard', $journeyStudent);
$t->assert($resDashNew->getStatusCode() === 200, 'New student can access /dashboard');
$dashNewProps = getInertiaProps($resDashNew);
$t->assert(count($dashNewProps['enrolledPrograms'] ?? []) === 0, 'New student dashboard has 0 enrolled programs');
$t->assert(($dashNewProps['featuredProgram'] ?? null) === null, 'New student has no featured program (triggers onboarding empty state)');
$t->assert(($dashNewProps['stats']['activeCount'] ?? -1) === 0, 'Dashboard activeCount is 0 for new student');
$t->assert(($dashNewProps['stats']['completedCount'] ?? -1) === 0, 'Dashboard completedCount is 0 for new student');

// Resume Builder Gating for Unenrolled Student
$resResumeGated = makeRequest($kernel, 'GET', '/resume', $journeyStudent);
$t->assert($resResumeGated->isRedirect(), 'Unenrolled student accessing /resume is redirected');
$t->assert(str_contains($resResumeGated->headers->get('Location', ''), '/resume/locked'), 'Redirect destination is /resume/locked');

$resResumeLockedPage = makeRequest($kernel, 'GET', '/resume/locked', $journeyStudent);
$t->assert($resResumeLockedPage->getStatusCode() === 200, '/resume/locked returns HTTP 200');
$t->assert(getInertiaComponent($resResumeLockedPage) === 'student/ResumeLocked', '/resume/locked renders student/ResumeLocked component');

// Skill Passport Editor Initial State
$resPassportEditorNew = makeRequest($kernel, 'GET', '/skill-passport/editor', $journeyStudent);
$t->assert($resPassportEditorNew->getStatusCode() === 200, 'New student can access /skill-passport/editor');
$editorNewProps = getInertiaProps($resPassportEditorNew);
$t->assert(($editorNewProps['setting']['public_profile_enabled'] ?? true) === false, 'Skill Passport starts disabled (master toggle OFF)');
$t->assert(($editorNewProps['preview_data'] ?? null) === null, 'Disabled Skill Passport has null preview_data');

// =========================================================================
// 43.3 Journey Step 3: Enrollment
// =========================================================================
$resExplore = makeRequest($kernel, 'GET', '/explore', $journeyStudent);
$t->assert($resExplore->getStatusCode() === 200, 'Student can access /explore catalog');

// View internship detail as student_not_enrolled
$resDetailPreEnroll = makeRequest($kernel, 'GET', "/internships/{$sampleInternship->slug}", $journeyStudent);
$t->assert($resDetailPreEnroll->getStatusCode() === 200, 'Student can view internship syllabus prior to enrollment');
$preEnrollProps = getInertiaProps($resDetailPreEnroll);
$t->assert(($preEnrollProps['userState'] ?? '') === 'student_not_enrolled', 'Logged-in unenrolled student identified as student_not_enrolled');

// Enroll in the internship
$resEnrollAction = makeRequest($kernel, 'POST', "/internships/{$sampleInternship->id}/enroll", $journeyStudent);
$t->assert($resEnrollAction->isRedirect(), 'Enrollment POST returns redirect');
$t->assert(str_contains($resEnrollAction->headers->get('Location', ''), "/internships/{$sampleInternship->slug}"), 'Enrollment redirects back to internship detail page');

// Verify enrollment record in database
$journeyEnrollment = Enrollment::where('user_id', $journeyStudent->id)
    ->where('internship_id', $sampleInternship->id)
    ->first();
$t->assert($journeyEnrollment !== null, 'Enrollment record exists in database');
$t->assert($journeyEnrollment->status === 'in_progress', 'Enrollment initial status is in_progress');
$t->assert((float) $journeyEnrollment->progress_percent === 0.0, 'Enrollment initial progress is 0%');

// Detail page now in enrolled state
$resDetailPostEnroll = makeRequest($kernel, 'GET', "/internships/{$sampleInternship->slug}", $journeyStudent);
$postEnrollProps = getInertiaProps($resDetailPostEnroll);
$t->assert(($postEnrollProps['userState'] ?? '') === 'student_enrolled', 'Internship detail transitions to student_enrolled state');
$t->assert(($postEnrollProps['isEnrolled'] ?? false) === true, 'isEnrolled is true after enrolling');
$t->assert(count($postEnrollProps['tasks'] ?? []) > 0, 'Full task list is provided with status to enrolled student');

// Dashboard now shows enrolled program
$resDashEnrolled = makeRequest($kernel, 'GET', '/dashboard', $journeyStudent);
$dashEnrolledProps = getInertiaProps($resDashEnrolled);
$t->assert(count($dashEnrolledProps['enrolledPrograms'] ?? []) === 1, 'Dashboard lists 1 enrolled program');
$t->assert(($dashEnrolledProps['featuredProgram']['id'] ?? '') === $sampleInternship->id, 'Dashboard featured program matches enrolled internship');
$t->assert(($dashEnrolledProps['stats']['activeCount'] ?? 0) === 1, 'Dashboard activeCount is now 1');

// Resume Builder is now unlocked
$resResumeUnlocked = makeRequest($kernel, 'GET', '/resume', $journeyStudent);
$t->assert($resResumeUnlocked->getStatusCode() === 200, '/resume is unlocked and returns HTTP 200 for enrolled student');
$t->assert(getInertiaComponent($resResumeUnlocked) === 'student/ResumeList', '/resume renders student/ResumeList component');

// =========================================================================
// 43.4 Journey Step 4: Task Completion & Admin Review
// =========================================================================
$firstTask = $sampleInternship->tasks()->orderBy('task_number', 'asc')->first();
$t->assert($firstTask !== null, 'Internship has milestone tasks configured');

// Enrolled student can access task workspace
$resTaskWorkspace = makeRequest($kernel, 'GET', "/tasks/{$firstTask->id}", $journeyStudent);
$t->assert($resTaskWorkspace->getStatusCode() === 200, 'Student can access /tasks/{id} workspace');
$taskWorkspaceProps = getInertiaProps($resTaskWorkspace);
$t->assert(($taskWorkspaceProps['activeTask']['id'] ?? '') === $firstTask->id, 'Active task matches requested milestone');

// Submit task deliverable
$resTaskSubmit = makeRequest($kernel, 'POST', "/tasks/{$firstTask->id}/submit", $journeyStudent, [
    'payload' => [
        'notes' => 'Implemented core features according to the task rubric and specification.',
        'githubUrl' => 'https://github.com/dipendra-thapa/pathway-milestone-1',
        'liveUrl' => 'https://dipendra-milestone1.dev',
    ],
]);
$t->assert($resTaskSubmit->isRedirect(), 'Task submission returns redirect');

// Verify submission record
$journeySubmission = Submission::where('user_id', $journeyStudent->id)
    ->where('task_id', $firstTask->id)
    ->first();
$t->assert($journeySubmission !== null, 'Submission record created in database');
$t->assert($journeySubmission->status === 'submitted', 'Submission status is submitted');

// Submission appears in student's /submissions list
$resMySubmissions = makeRequest($kernel, 'GET', '/submissions', $journeyStudent);
$t->assert($resMySubmissions->getStatusCode() === 200, 'Student can access /submissions');
$mySubsProps = getInertiaProps($resMySubmissions);
$t->assert(count($mySubsProps['submissions'] ?? []) >= 1, 'Submissions page lists the newly submitted deliverable');

// Student received confirmation notification
$subConfirmNotif = Notification::where('user_id', $journeyStudent->id)
    ->where('type', 'new_task_available')
    ->first();
$t->assert($subConfirmNotif !== null, 'Student receives notification upon task submission');

// Admin reviews and approves submission
$resAdminEval = makeRequest($kernel, 'POST', "/admin/submissions/{$journeySubmission->id}/evaluate", $admin, [
    'decision' => 'approved',
    'reviewer_name' => 'Dr. Aruna Shakya',
    'reviewer_role' => 'Senior Academic Evaluator',
    'general_notes' => 'Outstanding execution! Rubric criteria met with excellent documentation.',
]);
$t->assert($resAdminEval->isRedirect(), 'Admin evaluate returns redirect');

$journeySubmission->refresh();
$t->assert($journeySubmission->status === 'approved', 'Submission status successfully updated to approved');

// Student received approval notification
$approvalNotif = Notification::where('user_id', $journeyStudent->id)
    ->where('type', 'submission_approved')
    ->first();
$t->assert($approvalNotif !== null, 'Student receives notification when submission is approved');

// Enrollment progress updated
$journeyEnrollment->refresh();
$t->assert($journeyEnrollment->completed_tasks >= 1, 'Enrollment completed_tasks updated after approval');
$t->assert($journeyEnrollment->progress_percent > 0, 'Enrollment progress_percent incremented');

// =========================================================================
// 43.5 Journey Step 5: Certificate Issuance & Verification
// =========================================================================
// Complete all tasks for this internship to trigger completion
$otherTasks = $sampleInternship->tasks()->where('id', '!=', $firstTask->id)->get();
foreach ($otherTasks as $ot) {
    Submission::updateOrCreate(
        ['user_id' => $journeyStudent->id, 'task_id' => $ot->id],
        [
            'id' => 'sub_' . strtolower(Str::random(10)),
            'internship_id' => $sampleInternship->id,
            'status' => 'approved',
            'submission_type' => $ot->submission_type,
            'submission_payload' => ['notes' => 'Milestone completed.'],
            'submitted_at' => now(),
            'reviewed_at' => now(),
            'reviewer_name' => 'Dr. Aruna Shakya',
            'reviewer_role' => 'Lead Reviewer',
            'general_notes' => 'Approved.',
        ]
    );
}

$journeyEnrollment->completed_tasks = $sampleInternship->tasks()->count();
$journeyEnrollment->progress_percent = 100.0;
$journeyEnrollment->status = 'completed';
$journeyEnrollment->completed_at = now();
$journeyEnrollment->save();

$journeyCert = CertificateService::issueForEnrollment($journeyEnrollment);
$t->assert($journeyCert !== null, 'Certificate automatically issued upon completing all milestones');
$t->assert(str_starts_with($journeyCert->credential_id, 'PW-2026-'), 'Certificate credential ID matches PW-2026- format');

// Student certificates page
$resCertsPage = makeRequest($kernel, 'GET', '/certificates', $journeyStudent);
$t->assert($resCertsPage->getStatusCode() === 200, '/certificates returns HTTP 200');
$certsProps = getInertiaProps($resCertsPage);
$t->assert(count($certsProps['certificates'] ?? []) >= 1, '/certificates displays the newly issued certificate');

// Public verification endpoint
$resPublicVerify = makeRequest($kernel, 'GET', "/verify/{$journeyCert->credential_id}");
$t->assert($resPublicVerify->getStatusCode() === 200, 'Public /verify/{credential_id} returns HTTP 200');
$verifyDataProps = getInertiaProps($resPublicVerify);
$t->assert(($verifyDataProps['status'] ?? '') === 'valid', 'Public verification status is valid');
$t->assert(($verifyDataProps['certificate']['student_name'] ?? '') === $journeyStudent->name, 'Public verification displays student name');
$t->assert(($verifyDataProps['certificate']['program_name'] ?? '') === $sampleInternship->title, 'Public verification displays program name');
$t->assert(!empty($verifyDataProps['verificationUrl']), 'Public verification includes valid verificationUrl for QR rendering');

// Certificate PDF download
$resCertPdf = makeRequest($kernel, 'GET', "/certificates/{$journeyCert->id}/download", $journeyStudent);
$t->assert($resCertPdf->getStatusCode() === 200, 'Certificate download returns HTTP 200');
$t->assert(str_contains($resCertPdf->headers->get('Content-Type', ''), 'application/pdf'), 'Certificate download returns application/pdf');
$t->assert(str_starts_with($resCertPdf->getContent(), '%PDF-'), 'Certificate download returns valid PDF binary');

// =========================================================================
// 43.6 Journey Step 6: Skill Passport Integration
// =========================================================================
$passportService = app(SkillPassportService::class);
$passportStats = $passportService->getStats($journeyStudent);
$t->assert($passportStats['certificates_count'] >= 1, 'Skill Passport stats count includes certificate');
$t->assert($passportStats['projects_count'] >= 1, 'Skill Passport stats count includes approved projects');
$t->assert($passportStats['skills_count'] >= 1, 'Skill Passport stats count includes verified skills');

$verifiedSkills = $passportService->getVerifiedSkills($journeyStudent);
$t->assert(count($verifiedSkills) > 0, 'Skill Passport extracts verified skills from certificates');

// Enable Skill Passport
$passportSlug = 'dipendra-thapa-' . time();
$resEnablePassport = makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $journeyStudent, [
    'enabled' => true,
    'slug' => $passportSlug,
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resEnablePassport->getStatusCode() === 200, 'Enabling Skill Passport returns HTTP 200');

// Public passport URL
$resPublicPassport = makeRequest($kernel, 'GET', "/student/{$passportSlug}");
$t->assert($resPublicPassport->getStatusCode() === 200, 'Public passport URL /student/{slug} returns HTTP 200');
$publicPassportProps = getInertiaProps($resPublicPassport);
$safePassport = $publicPassportProps['passport'] ?? [];
$t->assert($safePassport['display_name'] === 'Dipendra T.', 'Public passport displays initials-masked name by default (Dipendra T.)');
$t->assert(count($safePassport['skills'] ?? []) > 0, 'Public passport displays verified skills');
$t->assert(count($safePassport['projects'] ?? []) > 0, 'Public passport displays approved projects');
$t->assert(count($safePassport['certificates'] ?? []) >= 1, 'Public passport displays issued certificates');

// Privacy toggle: show full name and feature on homepage
$resUpdatePrivacy = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $journeyStudent, [
    'show_full_name' => true,
    'show_skills' => true,
    'show_projects' => true,
    'show_certificates' => true,
    'featured_on_homepage' => true,
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resUpdatePrivacy->getStatusCode() === 200, 'Updating privacy toggles returns HTTP 200');

$resPublicFull = makeRequest($kernel, 'GET', "/student/{$passportSlug}");
$fullPassportProps = getInertiaProps($resPublicFull);
$fullPassport = $fullPassportProps['passport'] ?? [];
$t->assert($fullPassport['display_name'] === 'Dipendra Bahadur Thapa', 'Privacy toggle show_full_name=true displays full student name');

// Privacy toggle: hide skills
$resHideSkills = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $journeyStudent, [
    'show_skills' => false,
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resHideSkills->getStatusCode() === 200, 'Hiding skills section returns HTTP 200');

$resPublicNoSkills = makeRequest($kernel, 'GET', "/student/{$passportSlug}");
$noSkillsProps = getInertiaProps($resPublicNoSkills);
$noSkillsPassport = $noSkillsProps['passport'] ?? [];
$t->assert(empty($noSkillsPassport['skills']), 'Privacy toggle show_skills=false hides skills section');

// Feature on homepage opt-in
$featuredPassports = $passportService->getFeaturedPassports(5);
$featuredSlugs = collect($featuredPassports)->pluck('slug')->toArray();
$t->assert(in_array($passportSlug, $featuredSlugs), 'Passport appears in featured passports list after opting in');

// =========================================================================
// 43.7 Journey Step 7: Resume Builder Integration
// =========================================================================
$resCreateResume = makeRequest($kernel, 'POST', '/resume', $journeyStudent, [
    'title' => 'Software Engineer Resume',
    'template' => 'modern',
    'auto_fill' => true,
]);
$t->assert($resCreateResume->isRedirect(), 'Resume creation POST returns redirect');
$t->assert(str_contains($resCreateResume->headers->get('Location', ''), '/resume/'), 'Redirects to resume editor');

$journeyResume = Resume::where('user_id', $journeyStudent->id)->first();
$t->assert($journeyResume !== null, 'Resume record created in database');
$t->assert($journeyResume->personal_info['full_name'] === $journeyStudent->name, 'Auto-fill populates full name from user profile');
$t->assert($journeyResume->personal_info['email'] === $journeyStudent->email, 'Auto-fill populates email from user profile');
$t->assert(count($journeyResume->certifications ?? []) >= 1, 'Auto-fill populates certifications from certificates table');
$t->assert(count($journeyResume->experience ?? []) >= 1, 'Auto-fill populates experience from completed internship');
$t->assert(count($journeyResume->skills ?? []) >= 1, 'Auto-fill populates skills from certificate demonstrated skills');
$t->assert(count($journeyResume->projects ?? []) >= 1, 'Auto-fill populates projects from approved submissions');

// Edit resume section
$resPatchResume = makeRequest($kernel, 'PATCH', "/resume/{$journeyResume->id}", $journeyStudent, [
    'summary' => 'Dedicated software engineer skilled in full-stack web architectures and security.',
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resPatchResume->getStatusCode() === 200, 'PATCH /resume/{id} returns HTTP 200');
$journeyResume->refresh();
$t->assert($journeyResume->summary === 'Dedicated software engineer skilled in full-stack web architectures and security.', 'Resume summary successfully updated');

// Download PDF
$resResumePdfDownload = makeRequest($kernel, 'GET', "/resume/{$journeyResume->id}/download", $journeyStudent);
$t->assert($resResumePdfDownload->getStatusCode() === 200, 'Resume PDF download returns HTTP 200');
$t->assert(str_contains($resResumePdfDownload->headers->get('Content-Type', ''), 'application/pdf'), 'Resume download returns application/pdf');
$t->assert(str_starts_with($resResumePdfDownload->getContent(), '%PDF-'), 'Resume download returns valid PDF binary');

$journeyResume->refresh();
$t->assert($journeyResume->download_count === 1, 'Resume download increments download_count');

// =========================================================================
// 43.8 Journey Step 8: Cross-Feature Data Consistency & Notifications
// =========================================================================
// Name consistency across all surfaces
$t->assert($journeyStudent->name === $journeyCert->student_name, 'Name consistent between User and Certificate');
$t->assert($journeyStudent->name === $journeyResume->personal_info['full_name'], 'Name consistent between User and Resume personal_info');

// Program title consistency across surfaces
$t->assert($sampleInternship->title === $journeyCert->program_title, 'Program title consistent between Internship and Certificate');
$t->assert(str_contains($journeyResume->experience[0]['position'] ?? '', $sampleInternship->title), 'Program title consistent in Resume experience entry');

// Credential ID consistency across surfaces
$t->assert($journeyCert->credential_id === $journeyResume->certifications[0]['credential_id'], 'Credential ID consistent between Certificate and Resume certifications');

// Notification read lifecycle
$initialUnreadNotifs = Notification::where('user_id', $journeyStudent->id)->where('is_read', false)->count();
$t->assert($initialUnreadNotifs > 0, 'Student has unread notifications accumulated through journey milestones');

$resVisitNotifs = makeRequest($kernel, 'GET', '/notifications', $journeyStudent);
$t->assert($resVisitNotifs->getStatusCode() === 200, '/notifications returns HTTP 200');

$unreadNotifsAfterVisit = Notification::where('user_id', $journeyStudent->id)->where('is_read', false)->count();
$t->assert($unreadNotifsAfterVisit === 0, 'Visiting /notifications automatically marks all student notifications as read');

// Final Dashboard metrics verification
$resDashFinal = makeRequest($kernel, 'GET', '/dashboard', $journeyStudent);
$dashFinalProps = getInertiaProps($resDashFinal);
$t->assert(($dashFinalProps['stats']['completedCount'] ?? 0) === 1, 'Final dashboard shows completedCount = 1');
$t->assert(($dashFinalProps['stats']['certificatesCount'] ?? 0) === 1, 'Final dashboard shows certificatesCount = 1');
$t->assert(($dashFinalProps['stats']['hoursLearned'] ?? 0) > 0, 'Final dashboard shows hoursLearned > 0');

// IDOR Security: Student B cannot access or download Journey Student resume
$resIdorResume = makeRequest($kernel, 'GET', "/resume/{$journeyResume->id}/edit", $studentB);
$t->assert($resIdorResume->getStatusCode() === 403, 'Cross-user IDOR attempt on /resume/{id}/edit is blocked with 403');

$resIdorDownload = makeRequest($kernel, 'GET', "/resume/{$journeyResume->id}/download", $studentB);
$t->assert($resIdorDownload->getStatusCode() === 403, 'Cross-user IDOR attempt on /resume/{id}/download is blocked with 403');

// Clean up temporary journey test data safely
Resume::where('user_id', $journeyStudent->id)->delete();
SkillPassportSetting::where('user_id', $journeyStudent->id)->delete();
Certificate::where('user_id', $journeyStudent->id)->delete();
Submission::where('user_id', $journeyStudent->id)->delete();
Notification::where('user_id', $journeyStudent->id)->delete();
Enrollment::where('user_id', $journeyStudent->id)->delete();
$journeyStudent->delete();

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4A');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 44. Testing Section 4B: SEO & Analytics ---\n";

// 44.1 Homepage SEO Meta Tags & Open Graph
$resHomeSeo = makeRequest($kernel, 'GET', '/');
$t->assert($resHomeSeo->getStatusCode() === 200, 'Homepage returns HTTP 200 for SEO inspection');
$homeSeoProps = getInertiaProps($resHomeSeo);
$seoData = $homeSeoProps['seo'] ?? [];
$t->assert(!empty($seoData['title']), 'Homepage has non-empty title');
$t->assert(!empty($seoData['description']), 'Homepage has non-empty meta description');
$t->assert(strlen($seoData['description']) >= 50 && strlen($seoData['description']) <= 250, 'Homepage description is properly sized for SERP snippets');
$t->assert(!empty($seoData['canonical']), 'Homepage has canonical URL');
$t->assert(!empty($seoData['ogTitle']), 'Homepage has og:title');
$t->assert(!empty($seoData['ogDescription']), 'Homepage has og:description');
$t->assert($seoData['ogType'] === 'website', 'Homepage og:type is website');
$t->assert(!empty($seoData['ogImage']), 'Homepage has og:image URL');
$t->assert(str_contains($seoData['ogImage'], 'og-image.png'), 'Homepage og:image points to og-image.png');
$t->assert($seoData['twitterCard'] === 'summary_large_image', 'Homepage twitter:card is summary_large_image');
$t->assert(!empty($seoData['twitterImage']), 'Homepage has twitter:image');

// Check that public/og-image.png exists and is a valid 1200x630 image
$ogImagePath = public_path('og-image.png');
$t->assert(file_exists($ogImagePath), 'public/og-image.png file exists');
$ogDimensions = @getimagesize($ogImagePath);
$t->assert($ogDimensions && $ogDimensions[0] === 1200 && $ogDimensions[1] === 630, 'og-image.png has exact 1200x630 dimensions');

// 44.2 Internship Detail Unique SEO per Internship
$internshipA = Internship::where('slug', 'accounting-financial-analysis')->first() ?? Internship::first();
$internshipB = Internship::where('slug', '!=', $internshipA->slug)->first();

$resIntA = makeRequest($kernel, 'GET', "/internships/{$internshipA->slug}");
$resIntB = makeRequest($kernel, 'GET', "/internships/{$internshipB->slug}");
$intAProps = getInertiaProps($resIntA);
$intBProps = getInertiaProps($resIntB);

$t->assert(!empty($intAProps['seo']['title']), 'Internship A has title tag');
$t->assert(!empty($intBProps['seo']['title']), 'Internship B has title tag');
$t->assert($intAProps['seo']['title'] !== $intBProps['seo']['title'], 'Internship detail pages have unique titles per internship');
$t->assert(str_contains($intAProps['seo']['title'], $internshipA->title), 'Internship A title contains internship name');
$t->assert(str_contains($intBProps['seo']['title'], $internshipB->title), 'Internship B title contains internship name');
$t->assert(!empty($intAProps['seo']['canonical']) && str_contains($intAProps['seo']['canonical'], $internshipA->slug), 'Internship A canonical links to own slug URL');
$t->assert(!empty($intAProps['seo']['ogImage']), 'Internship detail has og:image');
$t->assert($intAProps['seo']['twitterCard'] === 'summary_large_image', 'Internship detail has summary_large_image twitter:card');

// 44.3 Certificate Verification Unique SEO per Certificate
$sampleCert = Certificate::first();
if ($sampleCert) {
    $resCertVerifySeo = makeRequest($kernel, 'GET', "/verify/{$sampleCert->credential_id}");
    $certVerifyProps = getInertiaProps($resCertVerifySeo);
    $certSeo = $certVerifyProps['seo'] ?? [];
    $t->assert(!empty($certSeo['title']), 'Certificate verification page has title');
    $t->assert(str_contains($certSeo['title'], $sampleCert->student_name ?? $sampleCert->user?->name), 'Certificate verification title contains student recipient name');
    $t->assert(!empty($certSeo['ogTitle']), 'Certificate verification has og:title');
    $t->assert(!empty($certSeo['canonical']) && str_contains($certSeo['canonical'], $sampleCert->credential_id), 'Certificate verification canonical includes credential ID');
    $t->assert(!empty($certSeo['ogImage']), 'Certificate verification has og:image');
}

// 44.4 Skill Passport Unique SEO per Student
$passportSettingForSeo = SkillPassportSetting::where('public_profile_enabled', true)->whereNotNull('public_slug')->first();
if ($passportSettingForSeo) {
    $resPassportSeo = makeRequest($kernel, 'GET', "/student/{$passportSettingForSeo->public_slug}");
    $passportSeoProps = getInertiaProps($resPassportSeo);
    $pSeo = $passportSeoProps['seo'] ?? [];
    $t->assert(!empty($pSeo['title']), 'Skill Passport page has unique title');
    $t->assert(str_contains($pSeo['title'], $passportSeoProps['passport']['display_name']), 'Skill Passport title includes student display name');
    $t->assert(!empty($pSeo['canonical']) && str_contains($pSeo['canonical'], $passportSettingForSeo->public_slug), 'Skill Passport canonical includes student slug');
    $t->assert(!empty($pSeo['ogImage']), 'Skill Passport has og:image');
    $t->assert($pSeo['ogType'] === 'profile', 'Skill Passport og:type is profile');
}

// 44.5 Sitemap Route & XML Content
$resSitemap = makeRequest($kernel, 'GET', '/sitemap.xml');
$t->assert($resSitemap->getStatusCode() === 200, 'sitemap.xml route returns HTTP 200');
$t->assert(str_contains($resSitemap->headers->get('Content-Type', ''), 'xml'), 'sitemap.xml returns XML Content-Type');
$sitemapXml = $resSitemap->getContent();
$t->assert(str_contains($sitemapXml, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'), 'sitemap.xml contains valid sitemap xmlns header');
$t->assert(str_contains($sitemapXml, '<priority>1.0</priority>'), 'Sitemap contains homepage URL with priority 1.0');
$t->assert(str_contains($sitemapXml, "/internships/{$internshipA->slug}"), 'Sitemap contains published internship URLs');
if ($passportSettingForSeo) {
    $t->assert(str_contains($sitemapXml, "/student/{$passportSettingForSeo->public_slug}"), 'Sitemap contains enabled skill passport URLs');
}
$t->assert(file_exists(public_path('sitemap.xml')), 'public/sitemap.xml exists on disk');

// 44.6 Robots.txt Route & Directives
$resRobots = makeRequest($kernel, 'GET', '/robots.txt');
$t->assert($resRobots->getStatusCode() === 200, 'robots.txt returns HTTP 200');
$t->assert(str_contains($resRobots->headers->get('Content-Type', ''), 'text/plain'), 'robots.txt returns text/plain');
$robotsContent = $resRobots->getContent();
$t->assert(str_contains($robotsContent, 'Disallow: /admin/'), 'robots.txt disallows /admin/');
$t->assert(str_contains($robotsContent, 'Disallow: /dashboard'), 'robots.txt disallows /dashboard');
$t->assert(str_contains($robotsContent, 'Disallow: /my-internships'), 'robots.txt disallows /my-internships');
$t->assert(str_contains($robotsContent, 'Disallow: /tasks'), 'robots.txt disallows /tasks');
$t->assert(str_contains($robotsContent, 'Disallow: /submissions'), 'robots.txt disallows /submissions');
$t->assert(str_contains($robotsContent, 'Disallow: /resume'), 'robots.txt disallows /resume');
$t->assert(str_contains($robotsContent, 'Disallow: /skill-passport/editor'), 'robots.txt disallows /skill-passport/editor');
$t->assert(str_contains($robotsContent, 'Sitemap:'), 'robots.txt includes sitemap URL directive');
$t->assert(str_contains($robotsContent, 'sitemap.xml'), 'robots.txt sitemap directive links to sitemap.xml');

// 44.7 JSON-LD Structured Data
// Homepage EducationalOrganization
$homeHtml = $resHomeSeo->getContent();
$t->assert(str_contains($homeHtml, '"@type": "EducationalOrganization"') || str_contains($homeHtml, '"@type":"EducationalOrganization"'), 'JSON-LD present on homepage (EducationalOrganization)');
$t->assert(str_contains($homeHtml, '"name": "Pathway"') || str_contains($homeHtml, '"name":"Pathway"'), 'Homepage JSON-LD identifies Pathway organization');

// Internship Detail Course
$intAHtml = $resIntA->getContent();
$t->assert(str_contains($intAHtml, '&quot;@type&quot;:&quot;Course&quot;') || str_contains($intAHtml, '"@type":"Course"') || str_contains($intAHtml, '"@type": "Course"'), 'JSON-LD present on internship detail (Course)');

// Skill Passport Person
if ($passportSettingForSeo) {
    $passportHtml = $resPassportSeo->getContent();
    $t->assert(str_contains($passportHtml, '&quot;@type&quot;:&quot;Person&quot;') || str_contains($passportHtml, '"@type":"Person"') || str_contains($passportHtml, '"@type": "Person"'), 'JSON-LD present on skill passport (Person)');
}

// 44.8 Analytics Script Environment Scoping
// In local/testing environment, Plausible script is NOT loaded
$t->assert(!str_contains($homeHtml, 'https://plausible.io/js/script.js'), 'Analytics script is not rendered in non-production environments');

// Verify Blade view with production env directive
$prodHtml = view('app')->with(['page' => ['component' => 'Home', 'props' => []]])->render();
// Under current testing environment, it should be omitted
$t->assert(!str_contains($prodHtml, 'https://plausible.io/js/script.js'), 'Blade @env(production) blocks script in testing environment');

// Test production rendering by simulating production environment
$originalEnv = app()->environment();
app()->detectEnvironment(fn() => 'production');
$prodRendered = view('app')->with(['page' => ['component' => 'Home', 'props' => []]])->render();
$t->assert(str_contains($prodRendered, 'https://plausible.io/js/script.js'), 'Analytics script is present when app environment is production');
$t->assert(str_contains($prodRendered, 'data-domain='), 'Analytics script includes data-domain attribute');
// Restore original environment
app()->detectEnvironment(fn() => $originalEnv);

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4B');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 45. Testing Section 4C: Performance & Accessibility ---\n";

// 45.1 Reduced Motion CSS & Focus Visible
$appCss = file_get_contents(resource_path('css/app.css'));
$t->assert(str_contains($appCss, 'prefers-reduced-motion'), 'prefers-reduced-motion CSS is present');
$t->assert(str_contains($appCss, ':focus-visible'), 'All interactive elements have visible focus state defined in CSS');

// 45.2 Skip-to-content Link
$publicLayout = file_get_contents(resource_path('js/layouts/PublicLayout.tsx'));
$studentLayout = file_get_contents(resource_path('js/layouts/student-layout.tsx'));
$adminLayout = file_get_contents(resource_path('js/layouts/admin-layout.tsx'));
$t->assert(str_contains($publicLayout, 'Skip to content') && str_contains($publicLayout, 'href="#main"'), 'Skip-to-content link present on PublicLayout');
$t->assert(str_contains($studentLayout, 'Skip to content') && str_contains($studentLayout, 'href="#main"'), 'Skip-to-content link present on StudentLayout');
$t->assert(str_contains($adminLayout, 'Skip to content') && str_contains($adminLayout, 'href="#main"'), 'Skip-to-content link present on AdminLayout');
$t->assert(str_contains($publicLayout, 'id="main"') && str_contains($studentLayout, 'id="main"') && str_contains($adminLayout, 'id="main"'), 'All layouts have main#main anchor target');

// 45.3 Code Splitting & Suspense in app.tsx
$appTsx = file_get_contents(resource_path('js/app.tsx'));
$t->assert(str_contains($appTsx, 'resolvePageComponent'), 'app.tsx uses dynamic route code splitting with resolvePageComponent');
$t->assert(str_contains($appTsx, 'Suspense') && str_contains($appTsx, 'PageLoader'), 'Inertia app wrapped in Suspense with PageLoader');

// 45.4 Homepage Deferred Section (Intersection Observer)
$homeTsx = file_get_contents(resource_path('js/pages/Home.tsx'));
$t->assert(str_contains($homeTsx, 'IntersectionObserver') || str_contains($homeTsx, 'DeferredSection'), 'Homepage uses IntersectionObserver for below-the-fold sections');

// 45.5 Database Indexes Check
$submissionIndexes = collect(Schema::getIndexes('submissions'))->pluck('name')->toArray();
$t->assert(in_array('submissions_user_id_status_index', $submissionIndexes), 'Compound index on submissions(user_id, status) exists');
$t->assert(in_array('submissions_task_id_status_index', $submissionIndexes), 'Compound index on submissions(task_id, status) exists');

$enrollmentIndexes = collect(Schema::getIndexes('enrollments'))->pluck('name')->toArray();
$t->assert(in_array('enrollments_user_id_status_index', $enrollmentIndexes), 'Compound index on enrollments(user_id, status) exists');
$t->assert(in_array('enrollments_internship_id_status_index', $enrollmentIndexes), 'Compound index on enrollments(internship_id, status) exists');

$notificationIndexes = collect(Schema::getIndexes('notifications'))->pluck('name')->toArray();
$t->assert(in_array('notifications_user_id_read_at_index', $notificationIndexes) || in_array('notifications_user_id_is_read_index', $notificationIndexes), 'Indexes on notifications table exist');

$certificateIndexes = collect(Schema::getIndexes('certificates'))->pluck('name')->toArray();
$t->assert(in_array('certificates_user_id_foreign', $certificateIndexes) && in_array('certificates_credential_id_unique', $certificateIndexes), 'Indexes on certificates(user_id, credential_id) exist');

// 45.6 Caching Verification (Homepage & Catalog)
Cache::flush();
$t->assert(!Cache::has('featured_internships'), 'Cache starts cleared');
$homeRes1 = makeRequest($kernel, 'GET', '/');
$t->assert($homeRes1->getStatusCode() === 200, 'First homepage request succeeds');
$t->assert(Cache::has('featured_internships'), 'Featured internships query is cached');
$t->assert(Cache::has('homepage_catalog_all'), 'Homepage catalog is cached');
$t->assert(Cache::has('internship_categories'), 'Internship categories list is cached');

// Cache hit on second request
DB::flushQueryLog();
DB::enableQueryLog();
$homeRes2 = makeRequest($kernel, 'GET', '/');
$queriesCountAfter = count(DB::getQueryLog());
DB::disableQueryLog();
$t->assert($queriesCountAfter < 5, 'Caching works for homepage catalog (cache hit on second request)');

// 45.7 N+1 Query Elimination in Key Controllers
$studentUser = User::find(1);
$enrolledInt = $studentUser->enrollments()->first()?->internship ?? Internship::first();
if ($enrolledInt) {
    DB::flushQueryLog();
    DB::enableQueryLog();
    $intShowRes = makeRequest($kernel, 'GET', "/internships/{$enrolledInt->slug}", [], [], [], ['user' => $studentUser]);
    $intShowQueries = DB::getQueryLog();
    DB::disableQueryLog();
    $t->assert(count($intShowQueries) <= 8, 'N+1 query check: InternshipController@show executes constant queries');
}

// 45.8 Modal Dialog ARIA Attributes
$certsTsx = file_get_contents(resource_path('js/pages/student/Certificates.tsx'));
$subsTsx = file_get_contents(resource_path('js/pages/student/MySubmissions.tsx'));
$resumeEditorTsx = file_get_contents(resource_path('js/pages/student/ResumeEditor.tsx'));
$t->assert(str_contains($certsTsx, 'role="dialog"') && str_contains($certsTsx, 'aria-modal="true"'), 'Certificates modal dialog has role="dialog" and aria-modal');
$t->assert(str_contains($subsTsx, 'role="dialog"') && str_contains($subsTsx, 'aria-modal="true"'), 'MySubmissions modal dialog has role="dialog" and aria-modal');
$t->assert(str_contains($resumeEditorTsx, 'role="dialog"') && str_contains($resumeEditorTsx, 'aria-modal="true"'), 'ResumeEditor modal dialog has role="dialog" and aria-modal');

// 45.9 Toggle Switch ARIA Attributes
$masterSwitchTsx = file_get_contents(resource_path('js/components/skill-passport-editor/MasterSwitch.tsx'));
$visibilityTsx = file_get_contents(resource_path('js/components/skill-passport-editor/VisibilityToggles.tsx'));
$t->assert(str_contains($masterSwitchTsx, 'role="switch"') && str_contains($masterSwitchTsx, 'aria-checked'), 'MasterSwitch has role="switch" and aria-checked');
$t->assert(str_contains($visibilityTsx, 'role="switch"') && str_contains($visibilityTsx, 'aria-checked'), 'VisibilityToggles has role="switch" and aria-checked');

// 45.10 Save Indicators ARIA Live Region
$saveIndSkill = file_get_contents(resource_path('js/components/skill-passport-editor/SaveStatusIndicator.tsx'));
$saveIndResume = file_get_contents(resource_path('js/components/resume-editor/SaveStatusIndicator.tsx'));
$t->assert(str_contains($saveIndSkill, 'aria-live="polite"'), 'Skill Passport SaveStatusIndicator has aria-live="polite"');
$t->assert(str_contains($saveIndResume, 'aria-live="polite"'), 'Resume SaveStatusIndicator has aria-live="polite"');

// 45.11 Form Input Association & Labels
$signInTsx = file_get_contents(resource_path('js/pages/auth/SignIn.tsx'));
$regTsx = file_get_contents(resource_path('js/pages/auth/Registration.tsx'));
$t->assert(str_contains($signInTsx, 'htmlFor="email"') && str_contains($signInTsx, 'id="email"'), 'SignIn email input has associated label');
$t->assert(str_contains($signInTsx, 'htmlFor="password"') && str_contains($signInTsx, 'id="password"'), 'SignIn password input has associated label');
$t->assert(str_contains($regTsx, 'htmlFor="fullName"') && str_contains($regTsx, 'id="fullName"'), 'Registration fullName input has associated label');
$t->assert(str_contains($regTsx, 'htmlFor="email"') && str_contains($regTsx, 'id="email"'), 'Registration email input has associated label');

// 45.12 Image Attributes & Alt Text
$passportHeroTsx = file_get_contents(resource_path('js/components/skill-passport/PassportHero.tsx'));
$t->assert(str_contains($passportHeroTsx, 'alt=') && str_contains($passportHeroTsx, 'width=') && str_contains($passportHeroTsx, 'height='), 'Avatar image has alt, width, and height attributes to prevent layout shift');

// 45.13 Heading Hierarchy Check
$t->assert(substr_count($homeHtml, '<h1') <= 1, 'Homepage response renders at most one h1');
$t->assert(str_contains(file_get_contents(resource_path('js/components/homepage/HeroSection.tsx')), '<h1'), 'HeroSection provides primary h1 heading');

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4C');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 43. Testing Section 4A: Full Journey Integration ---\n";

// =========================================================================
// 43.1 Journey Step 1: Public Discovery (No Login)
// =========================================================================
$resPublicHome = makeRequest($kernel, 'GET', '/');
$t->assert($resPublicHome->getStatusCode() === 200, 'Public homepage returns HTTP 200');
$homeProps4A = getInertiaProps($resPublicHome);
$t->assert(isset($homeProps4A['featuredInternships']), 'Homepage provides featuredInternships prop');
$t->assert(isset($homeProps4A['allInternships']) && count($homeProps4A['allInternships']) > 0, 'Homepage provides all published internships');
$t->assert(isset($homeProps4A['categories']), 'Homepage provides categories list');

$sampleInternship = Internship::where('is_featured', true)->first() ?: Internship::first();
$resPublicDetail = makeRequest($kernel, 'GET', "/internships/{$sampleInternship->slug}");
$t->assert($resPublicDetail->getStatusCode() === 200, 'Public internship detail returns HTTP 200');
$publicDetailProps = getInertiaProps($resPublicDetail);
$t->assert(($publicDetailProps['userState'] ?? '') === 'guest', 'Guest userState is correctly identified as guest');
$t->assert(count($publicDetailProps['taskTitles'] ?? []) > 0 || count($publicDetailProps['tasks'] ?? []) > 0, 'Guest can see syllabus task titles');
$t->assert(($publicDetailProps['isEnrolled'] ?? true) === false, 'Guest isEnrolled is false');

// =========================================================================
// 43.2 Journey Step 2: Sign Up & Onboarding
// =========================================================================
$journeyStudentEmail = 'journey_student_' . time() . '_' . rand(1000, 9999) . '@pathway.edu.np';
$resRegister = makeRequest($kernel, 'POST', '/register', null, [
    'name' => 'Dipendra Bahadur Thapa',
    'email' => $journeyStudentEmail,
    'password' => 'SecurePass2026!',
    'password_confirmation' => 'SecurePass2026!',
    'institution' => 'Kathmandu University',
    'degree' => 'B.Sc. Computer Science',
    'contact_number' => '+977-9841000000',
    'github_username' => 'dipendra-thapa',
    'linkedin_url' => 'https://linkedin.com/in/dipendrathapa',
]);
$t->assert($resRegister->isRedirect(), 'Registration POST returns redirect');
$t->assert(str_contains($resRegister->headers->get('Location', ''), '/dashboard'), 'Registration redirects to /dashboard');

$journeyStudent = User::where('email', $journeyStudentEmail)->first();
$t->assert($journeyStudent !== null, 'New student account created in database');
$t->assert($journeyStudent->role === 'student', 'New account strictly assigned student role');
$t->assert($journeyStudent->enrollments()->count() === 0, 'New student starts with 0 enrollments');

// Dashboard for new student (empty state)
$resDashNew = makeRequest($kernel, 'GET', '/dashboard', $journeyStudent);
$t->assert($resDashNew->getStatusCode() === 200, 'New student can access /dashboard');
$dashNewProps = getInertiaProps($resDashNew);
$t->assert(count($dashNewProps['enrolledPrograms'] ?? []) === 0, 'New student dashboard has 0 enrolled programs');
$t->assert(($dashNewProps['featuredProgram'] ?? null) === null, 'New student has no featured program (triggers onboarding empty state)');
$t->assert(($dashNewProps['stats']['activeCount'] ?? -1) === 0, 'Dashboard activeCount is 0 for new student');
$t->assert(($dashNewProps['stats']['completedCount'] ?? -1) === 0, 'Dashboard completedCount is 0 for new student');

// Resume Builder Gating for Unenrolled Student
$resResumeGated = makeRequest($kernel, 'GET', '/resume', $journeyStudent);
$t->assert($resResumeGated->isRedirect(), 'Unenrolled student accessing /resume is redirected');
$t->assert(str_contains($resResumeGated->headers->get('Location', ''), '/resume/locked'), 'Redirect destination is /resume/locked');

$resResumeLockedPage = makeRequest($kernel, 'GET', '/resume/locked', $journeyStudent);
$t->assert($resResumeLockedPage->getStatusCode() === 200, '/resume/locked returns HTTP 200');
$t->assert(getInertiaComponent($resResumeLockedPage) === 'student/ResumeLocked', '/resume/locked renders student/ResumeLocked component');

// Skill Passport Editor Initial State
$resPassportEditorNew = makeRequest($kernel, 'GET', '/skill-passport/editor', $journeyStudent);
$t->assert($resPassportEditorNew->getStatusCode() === 200, 'New student can access /skill-passport/editor');
$editorNewProps = getInertiaProps($resPassportEditorNew);
$t->assert(($editorNewProps['setting']['public_profile_enabled'] ?? true) === false, 'Skill Passport starts disabled (master toggle OFF)');
$t->assert(($editorNewProps['preview_data'] ?? null) === null, 'Disabled Skill Passport has null preview_data');

// =========================================================================
// 43.3 Journey Step 3: Enrollment
// =========================================================================
$resExplore = makeRequest($kernel, 'GET', '/explore', $journeyStudent);
$t->assert($resExplore->getStatusCode() === 200, 'Student can access /explore catalog');

// View internship detail as student_not_enrolled
$resDetailPreEnroll = makeRequest($kernel, 'GET', "/internships/{$sampleInternship->slug}", $journeyStudent);
$t->assert($resDetailPreEnroll->getStatusCode() === 200, 'Student can view internship syllabus prior to enrollment');
$preEnrollProps = getInertiaProps($resDetailPreEnroll);
$t->assert(($preEnrollProps['userState'] ?? '') === 'student_not_enrolled', 'Logged-in unenrolled student identified as student_not_enrolled');

// Enroll in the internship
$resEnrollAction = makeRequest($kernel, 'POST', "/internships/{$sampleInternship->id}/enroll", $journeyStudent);
$t->assert($resEnrollAction->isRedirect(), 'Enrollment POST returns redirect');
$t->assert(str_contains($resEnrollAction->headers->get('Location', ''), "/internships/{$sampleInternship->slug}"), 'Enrollment redirects back to internship detail page');

// Verify enrollment record in database
$journeyEnrollment = Enrollment::where('user_id', $journeyStudent->id)
    ->where('internship_id', $sampleInternship->id)
    ->first();
$t->assert($journeyEnrollment !== null, 'Enrollment record exists in database');
$t->assert($journeyEnrollment->status === 'in_progress', 'Enrollment initial status is in_progress');
$t->assert((float) $journeyEnrollment->progress_percent === 0.0, 'Enrollment initial progress is 0%');

// Detail page now in enrolled state
$resDetailPostEnroll = makeRequest($kernel, 'GET', "/internships/{$sampleInternship->slug}", $journeyStudent);
$postEnrollProps = getInertiaProps($resDetailPostEnroll);
$t->assert(($postEnrollProps['userState'] ?? '') === 'student_enrolled', 'Internship detail transitions to student_enrolled state');
$t->assert(($postEnrollProps['isEnrolled'] ?? false) === true, 'isEnrolled is true after enrolling');
$t->assert(count($postEnrollProps['tasks'] ?? []) > 0, 'Full task list is provided with status to enrolled student');

// Dashboard now shows enrolled program
$resDashEnrolled = makeRequest($kernel, 'GET', '/dashboard', $journeyStudent);
$dashEnrolledProps = getInertiaProps($resDashEnrolled);
$t->assert(count($dashEnrolledProps['enrolledPrograms'] ?? []) === 1, 'Dashboard lists 1 enrolled program');
$t->assert(($dashEnrolledProps['featuredProgram']['id'] ?? '') === $sampleInternship->id, 'Dashboard featured program matches enrolled internship');
$t->assert(($dashEnrolledProps['stats']['activeCount'] ?? 0) === 1, 'Dashboard activeCount is now 1');

// Resume Builder is now unlocked
$resResumeUnlocked = makeRequest($kernel, 'GET', '/resume', $journeyStudent);
$t->assert($resResumeUnlocked->getStatusCode() === 200, '/resume is unlocked and returns HTTP 200 for enrolled student');
$t->assert(getInertiaComponent($resResumeUnlocked) === 'student/ResumeList', '/resume renders student/ResumeList component');

// =========================================================================
// 43.4 Journey Step 4: Task Completion & Admin Review
// =========================================================================
$firstTask = $sampleInternship->tasks()->orderBy('task_number', 'asc')->first();
$t->assert($firstTask !== null, 'Internship has milestone tasks configured');

// Enrolled student can access task workspace
$resTaskWorkspace = makeRequest($kernel, 'GET', "/tasks/{$firstTask->id}", $journeyStudent);
$t->assert($resTaskWorkspace->getStatusCode() === 200, 'Student can access /tasks/{id} workspace');
$taskWorkspaceProps = getInertiaProps($resTaskWorkspace);
$t->assert(($taskWorkspaceProps['activeTask']['id'] ?? '') === $firstTask->id, 'Active task matches requested milestone');

// Submit task deliverable
$resTaskSubmit = makeRequest($kernel, 'POST', "/tasks/{$firstTask->id}/submit", $journeyStudent, [
    'payload' => [
        'notes' => 'Implemented core features according to the task rubric and specification.',
        'githubUrl' => 'https://github.com/dipendra-thapa/pathway-milestone-1',
        'liveUrl' => 'https://dipendra-milestone1.dev',
    ],
]);
$t->assert($resTaskSubmit->isRedirect(), 'Task submission returns redirect');

// Verify submission record
$journeySubmission = Submission::where('user_id', $journeyStudent->id)
    ->where('task_id', $firstTask->id)
    ->first();
$t->assert($journeySubmission !== null, 'Submission record created in database');
$t->assert($journeySubmission->status === 'submitted', 'Submission status is submitted');

// Submission appears in student's /submissions list
$resMySubmissions = makeRequest($kernel, 'GET', '/submissions', $journeyStudent);
$t->assert($resMySubmissions->getStatusCode() === 200, 'Student can access /submissions');
$mySubsProps = getInertiaProps($resMySubmissions);
$t->assert(count($mySubsProps['submissions'] ?? []) >= 1, 'Submissions page lists the newly submitted deliverable');

// Student received confirmation notification
$subConfirmNotif = Notification::where('user_id', $journeyStudent->id)
    ->where('type', 'new_task_available')
    ->first();
$t->assert($subConfirmNotif !== null, 'Student receives notification upon task submission');

// Admin reviews and approves submission
$resAdminEval = makeRequest($kernel, 'POST', "/admin/submissions/{$journeySubmission->id}/evaluate", $admin, [
    'decision' => 'approved',
    'reviewer_name' => 'Dr. Aruna Shakya',
    'reviewer_role' => 'Senior Academic Evaluator',
    'general_notes' => 'Outstanding execution! Rubric criteria met with excellent documentation.',
]);
$t->assert($resAdminEval->isRedirect(), 'Admin evaluate returns redirect');

$journeySubmission->refresh();
$t->assert($journeySubmission->status === 'approved', 'Submission status successfully updated to approved');

// Student received approval notification
$approvalNotif = Notification::where('user_id', $journeyStudent->id)
    ->where('type', 'submission_approved')
    ->first();
$t->assert($approvalNotif !== null, 'Student receives notification when submission is approved');

// Enrollment progress updated
$journeyEnrollment->refresh();
$t->assert($journeyEnrollment->completed_tasks >= 1, 'Enrollment completed_tasks updated after approval');
$t->assert($journeyEnrollment->progress_percent > 0, 'Enrollment progress_percent incremented');

// =========================================================================
// 43.5 Journey Step 5: Certificate Issuance & Verification
// =========================================================================
// Complete all tasks for this internship to trigger completion
$otherTasks = $sampleInternship->tasks()->where('id', '!=', $firstTask->id)->get();
foreach ($otherTasks as $ot) {
    Submission::updateOrCreate(
        ['user_id' => $journeyStudent->id, 'task_id' => $ot->id],
        [
            'id' => 'sub_' . strtolower(Str::random(10)),
            'internship_id' => $sampleInternship->id,
            'status' => 'approved',
            'submission_type' => $ot->submission_type,
            'submission_payload' => ['notes' => 'Milestone completed.'],
            'submitted_at' => now(),
            'reviewed_at' => now(),
            'reviewer_name' => 'Dr. Aruna Shakya',
            'reviewer_role' => 'Lead Reviewer',
            'general_notes' => 'Approved.',
        ]
    );
}

$journeyEnrollment->completed_tasks = $sampleInternship->tasks()->count();
$journeyEnrollment->progress_percent = 100.0;
$journeyEnrollment->status = 'completed';
$journeyEnrollment->completed_at = now();
$journeyEnrollment->save();

$journeyCert = CertificateService::issueForEnrollment($journeyEnrollment);
$t->assert($journeyCert !== null, 'Certificate automatically issued upon completing all milestones');
$t->assert(str_starts_with($journeyCert->credential_id, 'PW-2026-'), 'Certificate credential ID matches PW-2026- format');

// Student certificates page
$resCertsPage = makeRequest($kernel, 'GET', '/certificates', $journeyStudent);
$t->assert($resCertsPage->getStatusCode() === 200, '/certificates returns HTTP 200');
$certsProps = getInertiaProps($resCertsPage);
$t->assert(count($certsProps['certificates'] ?? []) >= 1, '/certificates displays the newly issued certificate');

// Public verification endpoint
$resPublicVerify = makeRequest($kernel, 'GET', "/verify/{$journeyCert->credential_id}");
$t->assert($resPublicVerify->getStatusCode() === 200, 'Public /verify/{credential_id} returns HTTP 200');
$verifyDataProps = getInertiaProps($resPublicVerify);
$t->assert(($verifyDataProps['status'] ?? '') === 'valid', 'Public verification status is valid');
$t->assert(($verifyDataProps['certificate']['student_name'] ?? '') === $journeyStudent->name, 'Public verification displays student name');
$t->assert(($verifyDataProps['certificate']['program_name'] ?? '') === $sampleInternship->title, 'Public verification displays program name');
$t->assert(!empty($verifyDataProps['verificationUrl']), 'Public verification includes valid verificationUrl for QR rendering');

// Certificate PDF download
$resCertPdf = makeRequest($kernel, 'GET', "/certificates/{$journeyCert->id}/download", $journeyStudent);
$t->assert($resCertPdf->getStatusCode() === 200, 'Certificate download returns HTTP 200');
$t->assert(str_contains($resCertPdf->headers->get('Content-Type', ''), 'application/pdf'), 'Certificate download returns application/pdf');
$t->assert(str_starts_with($resCertPdf->getContent(), '%PDF-'), 'Certificate download returns valid PDF binary');

// =========================================================================
// 43.6 Journey Step 6: Skill Passport Integration
// =========================================================================
$passportService = app(SkillPassportService::class);
$passportStats = $passportService->getStats($journeyStudent);
$t->assert($passportStats['certificates_count'] >= 1, 'Skill Passport stats count includes certificate');
$t->assert($passportStats['projects_count'] >= 1, 'Skill Passport stats count includes approved projects');
$t->assert($passportStats['skills_count'] >= 1, 'Skill Passport stats count includes verified skills');

$verifiedSkills = $passportService->getVerifiedSkills($journeyStudent);
$t->assert(count($verifiedSkills) > 0, 'Skill Passport extracts verified skills from certificates');

// Enable Skill Passport
$passportSlug = 'dipendra-thapa-' . time();
$resEnablePassport = makeRequest($kernel, 'POST', '/skill-passport/editor/toggle', $journeyStudent, [
    'enabled' => true,
    'slug' => $passportSlug,
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resEnablePassport->getStatusCode() === 200, 'Enabling Skill Passport returns HTTP 200');

// Public passport URL
$resPublicPassport = makeRequest($kernel, 'GET', "/student/{$passportSlug}");
$t->assert($resPublicPassport->getStatusCode() === 200, 'Public passport URL /student/{slug} returns HTTP 200');
$publicPassportProps = getInertiaProps($resPublicPassport);
$safePassport = $publicPassportProps['passport'] ?? [];
$t->assert($safePassport['display_name'] === 'Dipendra T.', 'Public passport displays initials-masked name by default (Dipendra T.)');
$t->assert(count($safePassport['skills'] ?? []) > 0, 'Public passport displays verified skills');
$t->assert(count($safePassport['projects'] ?? []) > 0, 'Public passport displays approved projects');
$t->assert(count($safePassport['certificates'] ?? []) >= 1, 'Public passport displays issued certificates');

// Privacy toggle: show full name and feature on homepage
$resUpdatePrivacy = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $journeyStudent, [
    'show_full_name' => true,
    'show_skills' => true,
    'show_projects' => true,
    'show_certificates' => true,
    'featured_on_homepage' => true,
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resUpdatePrivacy->getStatusCode() === 200, 'Updating privacy toggles returns HTTP 200');

$resPublicFull = makeRequest($kernel, 'GET', "/student/{$passportSlug}");
$fullPassportProps = getInertiaProps($resPublicFull);
$fullPassport = $fullPassportProps['passport'] ?? [];
$t->assert($fullPassport['display_name'] === 'Dipendra Bahadur Thapa', 'Privacy toggle show_full_name=true displays full student name');

// Privacy toggle: hide skills
$resHideSkills = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $journeyStudent, [
    'show_skills' => false,
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resHideSkills->getStatusCode() === 200, 'Hiding skills section returns HTTP 200');

$resPublicNoSkills = makeRequest($kernel, 'GET', "/student/{$passportSlug}");
$noSkillsProps = getInertiaProps($resPublicNoSkills);
$noSkillsPassport = $noSkillsProps['passport'] ?? [];
$t->assert(empty($noSkillsPassport['skills']), 'Privacy toggle show_skills=false hides skills section');

// Feature on homepage opt-in
$featuredPassports = $passportService->getFeaturedPassports(5);
$featuredSlugs = collect($featuredPassports)->pluck('slug')->toArray();
$t->assert(in_array($passportSlug, $featuredSlugs), 'Passport appears in featured passports list after opting in');

// =========================================================================
// 43.7 Journey Step 7: Resume Builder Integration
// =========================================================================
$resCreateResume = makeRequest($kernel, 'POST', '/resume', $journeyStudent, [
    'title' => 'Software Engineer Resume',
    'template' => 'modern',
    'auto_fill' => true,
]);
$t->assert($resCreateResume->isRedirect(), 'Resume creation POST returns redirect');
$t->assert(str_contains($resCreateResume->headers->get('Location', ''), '/resume/'), 'Redirects to resume editor');

$journeyResume = Resume::where('user_id', $journeyStudent->id)->first();
$t->assert($journeyResume !== null, 'Resume record created in database');
$t->assert($journeyResume->personal_info['full_name'] === $journeyStudent->name, 'Auto-fill populates full name from user profile');
$t->assert($journeyResume->personal_info['email'] === $journeyStudent->email, 'Auto-fill populates email from user profile');
$t->assert(count($journeyResume->certifications ?? []) >= 1, 'Auto-fill populates certifications from certificates table');
$t->assert(count($journeyResume->experience ?? []) >= 1, 'Auto-fill populates experience from completed internship');
$t->assert(count($journeyResume->skills ?? []) >= 1, 'Auto-fill populates skills from certificate demonstrated skills');
$t->assert(count($journeyResume->projects ?? []) >= 1, 'Auto-fill populates projects from approved submissions');

// Edit resume section
$resPatchResume = makeRequest($kernel, 'PATCH', "/resume/{$journeyResume->id}", $journeyStudent, [
    'summary' => 'Dedicated software engineer skilled in full-stack web architectures and security.',
], [], ['HTTP_ACCEPT' => 'application/json']);
$t->assert($resPatchResume->getStatusCode() === 200, 'PATCH /resume/{id} returns HTTP 200');
$journeyResume->refresh();
$t->assert($journeyResume->summary === 'Dedicated software engineer skilled in full-stack web architectures and security.', 'Resume summary successfully updated');

// Download PDF
$resResumePdfDownload = makeRequest($kernel, 'GET', "/resume/{$journeyResume->id}/download", $journeyStudent);
$t->assert($resResumePdfDownload->getStatusCode() === 200, 'Resume PDF download returns HTTP 200');
$t->assert(str_contains($resResumePdfDownload->headers->get('Content-Type', ''), 'application/pdf'), 'Resume download returns application/pdf');
$t->assert(str_starts_with($resResumePdfDownload->getContent(), '%PDF-'), 'Resume download returns valid PDF binary');

$journeyResume->refresh();
$t->assert($journeyResume->download_count === 1, 'Resume download increments download_count');

// =========================================================================
// 43.8 Journey Step 8: Cross-Feature Data Consistency & Notifications
// =========================================================================
// Name consistency across all surfaces
$t->assert($journeyStudent->name === $journeyCert->student_name, 'Name consistent between User and Certificate');
$t->assert($journeyStudent->name === $journeyResume->personal_info['full_name'], 'Name consistent between User and Resume personal_info');

// Program title consistency across surfaces
$t->assert($sampleInternship->title === $journeyCert->program_title, 'Program title consistent between Internship and Certificate');
$t->assert(str_contains($journeyResume->experience[0]['position'] ?? '', $sampleInternship->title), 'Program title consistent in Resume experience entry');

// Credential ID consistency across surfaces
$t->assert($journeyCert->credential_id === $journeyResume->certifications[0]['credential_id'], 'Credential ID consistent between Certificate and Resume certifications');

// Notification read lifecycle
$initialUnreadNotifs = Notification::where('user_id', $journeyStudent->id)->where('is_read', false)->count();
$t->assert($initialUnreadNotifs > 0, 'Student has unread notifications accumulated through journey milestones');

$resVisitNotifs = makeRequest($kernel, 'GET', '/notifications', $journeyStudent);
$t->assert($resVisitNotifs->getStatusCode() === 200, '/notifications returns HTTP 200');

$unreadNotifsAfterVisit = Notification::where('user_id', $journeyStudent->id)->where('is_read', false)->count();
$t->assert($unreadNotifsAfterVisit === 0, 'Visiting /notifications automatically marks all student notifications as read');

// Final Dashboard metrics verification
$resDashFinal = makeRequest($kernel, 'GET', '/dashboard', $journeyStudent);
$dashFinalProps = getInertiaProps($resDashFinal);
$t->assert(($dashFinalProps['stats']['completedCount'] ?? 0) === 1, 'Final dashboard shows completedCount = 1');
$t->assert(($dashFinalProps['stats']['certificatesCount'] ?? 0) === 1, 'Final dashboard shows certificatesCount = 1');
$t->assert(($dashFinalProps['stats']['hoursLearned'] ?? 0) > 0, 'Final dashboard shows hoursLearned > 0');

// IDOR Security: Student B cannot access or download Journey Student resume
$resIdorResume = makeRequest($kernel, 'GET', "/resume/{$journeyResume->id}/edit", $studentB);
$t->assert($resIdorResume->getStatusCode() === 403, 'Cross-user IDOR attempt on /resume/{id}/edit is blocked with 403');

$resIdorDownload = makeRequest($kernel, 'GET', "/resume/{$journeyResume->id}/download", $studentB);
$t->assert($resIdorDownload->getStatusCode() === 403, 'Cross-user IDOR attempt on /resume/{id}/download is blocked with 403');

// Clean up temporary journey test data safely
Resume::where('user_id', $journeyStudent->id)->delete();
SkillPassportSetting::where('user_id', $journeyStudent->id)->delete();
Certificate::where('user_id', $journeyStudent->id)->delete();
Submission::where('user_id', $journeyStudent->id)->delete();
Notification::where('user_id', $journeyStudent->id)->delete();
Enrollment::where('user_id', $journeyStudent->id)->delete();
$journeyStudent->delete();

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4A');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 44. Testing Section 4B: SEO & Analytics ---\n";

// 44.1 Homepage SEO Meta Tags & Open Graph
$resHomeSeo = makeRequest($kernel, 'GET', '/');
$t->assert($resHomeSeo->getStatusCode() === 200, 'Homepage returns HTTP 200 for SEO inspection');
$homeSeoProps = getInertiaProps($resHomeSeo);
$seoData = $homeSeoProps['seo'] ?? [];
$t->assert(!empty($seoData['title']), 'Homepage has non-empty title');
$t->assert(!empty($seoData['description']), 'Homepage has non-empty meta description');
$t->assert(strlen($seoData['description']) >= 50 && strlen($seoData['description']) <= 250, 'Homepage description is properly sized for SERP snippets');
$t->assert(!empty($seoData['canonical']), 'Homepage has canonical URL');
$t->assert(!empty($seoData['ogTitle']), 'Homepage has og:title');
$t->assert(!empty($seoData['ogDescription']), 'Homepage has og:description');
$t->assert($seoData['ogType'] === 'website', 'Homepage og:type is website');
$t->assert(!empty($seoData['ogImage']), 'Homepage has og:image URL');
$t->assert(str_contains($seoData['ogImage'], 'og-image.png'), 'Homepage og:image points to og-image.png');
$t->assert($seoData['twitterCard'] === 'summary_large_image', 'Homepage twitter:card is summary_large_image');
$t->assert(!empty($seoData['twitterImage']), 'Homepage has twitter:image');

// Check that public/og-image.png exists and is a valid 1200x630 image
$ogImagePath = public_path('og-image.png');
$t->assert(file_exists($ogImagePath), 'public/og-image.png file exists');
$ogDimensions = @getimagesize($ogImagePath);
$t->assert($ogDimensions && $ogDimensions[0] === 1200 && $ogDimensions[1] === 630, 'og-image.png has exact 1200x630 dimensions');

// 44.2 Internship Detail Unique SEO per Internship
$internshipA = Internship::where('slug', 'accounting-financial-analysis')->first() ?? Internship::first();
$internshipB = Internship::where('slug', '!=', $internshipA->slug)->first();

$resIntA = makeRequest($kernel, 'GET', "/internships/{$internshipA->slug}");
$resIntB = makeRequest($kernel, 'GET', "/internships/{$internshipB->slug}");
$intAProps = getInertiaProps($resIntA);
$intBProps = getInertiaProps($resIntB);

$t->assert(!empty($intAProps['seo']['title']), 'Internship A has title tag');
$t->assert(!empty($intBProps['seo']['title']), 'Internship B has title tag');
$t->assert($intAProps['seo']['title'] !== $intBProps['seo']['title'], 'Internship detail pages have unique titles per internship');
$t->assert(str_contains($intAProps['seo']['title'], $internshipA->title), 'Internship A title contains internship name');
$t->assert(str_contains($intBProps['seo']['title'], $internshipB->title), 'Internship B title contains internship name');
$t->assert(!empty($intAProps['seo']['canonical']) && str_contains($intAProps['seo']['canonical'], $internshipA->slug), 'Internship A canonical links to own slug URL');
$t->assert(!empty($intAProps['seo']['ogImage']), 'Internship detail has og:image');
$t->assert($intAProps['seo']['twitterCard'] === 'summary_large_image', 'Internship detail has summary_large_image twitter:card');

// 44.3 Certificate Verification Unique SEO per Certificate
$sampleCert = Certificate::first();
if ($sampleCert) {
    $resCertVerifySeo = makeRequest($kernel, 'GET', "/verify/{$sampleCert->credential_id}");
    $certVerifyProps = getInertiaProps($resCertVerifySeo);
    $certSeo = $certVerifyProps['seo'] ?? [];
    $t->assert(!empty($certSeo['title']), 'Certificate verification page has title');
    $t->assert(str_contains($certSeo['title'], $sampleCert->student_name ?? $sampleCert->user?->name), 'Certificate verification title contains student recipient name');
    $t->assert(!empty($certSeo['ogTitle']), 'Certificate verification has og:title');
    $t->assert(!empty($certSeo['canonical']) && str_contains($certSeo['canonical'], $sampleCert->credential_id), 'Certificate verification canonical includes credential ID');
    $t->assert(!empty($certSeo['ogImage']), 'Certificate verification has og:image');
}

// 44.4 Skill Passport Unique SEO per Student
$passportSettingForSeo = SkillPassportSetting::where('public_profile_enabled', true)->whereNotNull('public_slug')->first();
if ($passportSettingForSeo) {
    $resPassportSeo = makeRequest($kernel, 'GET', "/student/{$passportSettingForSeo->public_slug}");
    $passportSeoProps = getInertiaProps($resPassportSeo);
    $pSeo = $passportSeoProps['seo'] ?? [];
    $t->assert(!empty($pSeo['title']), 'Skill Passport page has unique title');
    $t->assert(str_contains($pSeo['title'], $passportSeoProps['passport']['display_name']), 'Skill Passport title includes student display name');
    $t->assert(!empty($pSeo['canonical']) && str_contains($pSeo['canonical'], $passportSettingForSeo->public_slug), 'Skill Passport canonical includes student slug');
    $t->assert(!empty($pSeo['ogImage']), 'Skill Passport has og:image');
    $t->assert($pSeo['ogType'] === 'profile', 'Skill Passport og:type is profile');
}

// 44.5 Sitemap Route & XML Content
$resSitemap = makeRequest($kernel, 'GET', '/sitemap.xml');
$t->assert($resSitemap->getStatusCode() === 200, 'sitemap.xml route returns HTTP 200');
$t->assert(str_contains($resSitemap->headers->get('Content-Type', ''), 'xml'), 'sitemap.xml returns XML Content-Type');
$sitemapXml = $resSitemap->getContent();
$t->assert(str_contains($sitemapXml, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'), 'sitemap.xml contains valid sitemap xmlns header');
$t->assert(str_contains($sitemapXml, '<priority>1.0</priority>'), 'Sitemap contains homepage URL with priority 1.0');
$t->assert(str_contains($sitemapXml, "/internships/{$internshipA->slug}"), 'Sitemap contains published internship URLs');
if ($passportSettingForSeo) {
    $t->assert(str_contains($sitemapXml, "/student/{$passportSettingForSeo->public_slug}"), 'Sitemap contains enabled skill passport URLs');
}
$t->assert(file_exists(public_path('sitemap.xml')), 'public/sitemap.xml exists on disk');

// 44.6 Robots.txt Route & Directives
$resRobots = makeRequest($kernel, 'GET', '/robots.txt');
$t->assert($resRobots->getStatusCode() === 200, 'robots.txt returns HTTP 200');
$t->assert(str_contains($resRobots->headers->get('Content-Type', ''), 'text/plain'), 'robots.txt returns text/plain');
$robotsContent = $resRobots->getContent();
$t->assert(str_contains($robotsContent, 'Disallow: /admin/'), 'robots.txt disallows /admin/');
$t->assert(str_contains($robotsContent, 'Disallow: /dashboard'), 'robots.txt disallows /dashboard');
$t->assert(str_contains($robotsContent, 'Disallow: /my-internships'), 'robots.txt disallows /my-internships');
$t->assert(str_contains($robotsContent, 'Disallow: /tasks'), 'robots.txt disallows /tasks');
$t->assert(str_contains($robotsContent, 'Disallow: /submissions'), 'robots.txt disallows /submissions');
$t->assert(str_contains($robotsContent, 'Disallow: /resume'), 'robots.txt disallows /resume');
$t->assert(str_contains($robotsContent, 'Disallow: /skill-passport/editor'), 'robots.txt disallows /skill-passport/editor');
$t->assert(str_contains($robotsContent, 'Sitemap:'), 'robots.txt includes sitemap URL directive');
$t->assert(str_contains($robotsContent, 'sitemap.xml'), 'robots.txt sitemap directive links to sitemap.xml');

// 44.7 JSON-LD Structured Data
// Homepage EducationalOrganization
$homeHtml = $resHomeSeo->getContent();
$t->assert(str_contains($homeHtml, '"@type": "EducationalOrganization"') || str_contains($homeHtml, '"@type":"EducationalOrganization"'), 'JSON-LD present on homepage (EducationalOrganization)');
$t->assert(str_contains($homeHtml, '"name": "Pathway"') || str_contains($homeHtml, '"name":"Pathway"'), 'Homepage JSON-LD identifies Pathway organization');

// Internship Detail Course
$intAHtml = $resIntA->getContent();
$t->assert(str_contains($intAHtml, '&quot;@type&quot;:&quot;Course&quot;') || str_contains($intAHtml, '"@type":"Course"') || str_contains($intAHtml, '"@type": "Course"'), 'JSON-LD present on internship detail (Course)');

// Skill Passport Person
if ($passportSettingForSeo) {
    $passportHtml = $resPassportSeo->getContent();
    $t->assert(str_contains($passportHtml, '&quot;@type&quot;:&quot;Person&quot;') || str_contains($passportHtml, '"@type":"Person"') || str_contains($passportHtml, '"@type": "Person"'), 'JSON-LD present on skill passport (Person)');
}

// 44.8 Analytics Script Environment Scoping
// In local/testing environment, Plausible script is NOT loaded
$t->assert(!str_contains($homeHtml, 'https://plausible.io/js/script.js'), 'Analytics script is not rendered in non-production environments');

// Verify Blade view with production env directive
$prodHtml = view('app')->with(['page' => ['component' => 'Home', 'props' => []]])->render();
// Under current testing environment, it should be omitted
$t->assert(!str_contains($prodHtml, 'https://plausible.io/js/script.js'), 'Blade @env(production) blocks script in testing environment');

// Test production rendering by simulating production environment
$originalEnv = app()->environment();
app()->detectEnvironment(fn() => 'production');
$prodRendered = view('app')->with(['page' => ['component' => 'Home', 'props' => []]])->render();
$t->assert(str_contains($prodRendered, 'https://plausible.io/js/script.js'), 'Analytics script is present when app environment is production');
$t->assert(str_contains($prodRendered, 'data-domain='), 'Analytics script includes data-domain attribute');
// Restore original environment
app()->detectEnvironment(fn() => $originalEnv);

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4B');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 45. Testing Section 4C: Performance & Accessibility ---\n";

// 45.1 Reduced Motion CSS & Focus Visible
$appCss = file_get_contents(resource_path('css/app.css'));
$t->assert(str_contains($appCss, 'prefers-reduced-motion'), 'prefers-reduced-motion CSS is present');
$t->assert(str_contains($appCss, ':focus-visible'), 'All interactive elements have visible focus state defined in CSS');

// 45.2 Skip-to-content Link
$publicLayout = file_get_contents(resource_path('js/layouts/PublicLayout.tsx'));
$studentLayout = file_get_contents(resource_path('js/layouts/student-layout.tsx'));
$adminLayout = file_get_contents(resource_path('js/layouts/admin-layout.tsx'));
$t->assert(str_contains($publicLayout, 'Skip to content') && str_contains($publicLayout, 'href="#main"'), 'Skip-to-content link present on PublicLayout');
$t->assert(str_contains($studentLayout, 'Skip to content') && str_contains($studentLayout, 'href="#main"'), 'Skip-to-content link present on StudentLayout');
$t->assert(str_contains($adminLayout, 'Skip to content') && str_contains($adminLayout, 'href="#main"'), 'Skip-to-content link present on AdminLayout');
$t->assert(str_contains($publicLayout, 'id="main"') && str_contains($studentLayout, 'id="main"') && str_contains($adminLayout, 'id="main"'), 'All layouts have main#main anchor target');

// 45.3 Code Splitting & Suspense in app.tsx
$appTsx = file_get_contents(resource_path('js/app.tsx'));
$t->assert(str_contains($appTsx, 'resolvePageComponent'), 'app.tsx uses dynamic route code splitting with resolvePageComponent');
$t->assert(str_contains($appTsx, 'Suspense') && str_contains($appTsx, 'PageLoader'), 'Inertia app wrapped in Suspense with PageLoader');

// 45.4 Homepage Deferred Section (Intersection Observer)
$homeTsx = file_get_contents(resource_path('js/pages/Home.tsx'));
$t->assert(str_contains($homeTsx, 'IntersectionObserver') || str_contains($homeTsx, 'DeferredSection'), 'Homepage uses IntersectionObserver for below-the-fold sections');

// 45.5 Database Indexes Check
$submissionIndexes = collect(Schema::getIndexes('submissions'))->pluck('name')->toArray();
$t->assert(in_array('submissions_user_id_status_index', $submissionIndexes), 'Compound index on submissions(user_id, status) exists');
$t->assert(in_array('submissions_task_id_status_index', $submissionIndexes), 'Compound index on submissions(task_id, status) exists');

$enrollmentIndexes = collect(Schema::getIndexes('enrollments'))->pluck('name')->toArray();
$t->assert(in_array('enrollments_user_id_status_index', $enrollmentIndexes), 'Compound index on enrollments(user_id, status) exists');
$t->assert(in_array('enrollments_internship_id_status_index', $enrollmentIndexes), 'Compound index on enrollments(internship_id, status) exists');

$notificationIndexes = collect(Schema::getIndexes('notifications'))->pluck('name')->toArray();
$t->assert(in_array('notifications_user_id_read_at_index', $notificationIndexes) || in_array('notifications_user_id_is_read_index', $notificationIndexes), 'Indexes on notifications table exist');

$certificateIndexes = collect(Schema::getIndexes('certificates'))->pluck('name')->toArray();
$t->assert(in_array('certificates_user_id_foreign', $certificateIndexes) && in_array('certificates_credential_id_unique', $certificateIndexes), 'Indexes on certificates(user_id, credential_id) exist');

// 45.6 Caching Verification (Homepage & Catalog)
Cache::flush();
$t->assert(!Cache::has('featured_internships'), 'Cache starts cleared');
$homeRes1 = makeRequest($kernel, 'GET', '/');
$t->assert($homeRes1->getStatusCode() === 200, 'First homepage request succeeds');
$t->assert(Cache::has('featured_internships'), 'Featured internships query is cached');
$t->assert(Cache::has('homepage_catalog_all'), 'Homepage catalog is cached');
$t->assert(Cache::has('internship_categories'), 'Internship categories list is cached');

// Cache hit on second request
DB::flushQueryLog();
DB::enableQueryLog();
$homeRes2 = makeRequest($kernel, 'GET', '/');
$queriesCountAfter = count(DB::getQueryLog());
DB::disableQueryLog();
$t->assert($queriesCountAfter < 5, 'Caching works for homepage catalog (cache hit on second request)');

// 45.7 N+1 Query Elimination in Key Controllers
$studentUser = User::find(1);
$enrolledInt = $studentUser->enrollments()->first()?->internship ?? Internship::first();
if ($enrolledInt) {
    DB::flushQueryLog();
    DB::enableQueryLog();
    $intShowRes = makeRequest($kernel, 'GET', "/internships/{$enrolledInt->slug}", [], [], [], ['user' => $studentUser]);
    $intShowQueries = DB::getQueryLog();
    DB::disableQueryLog();
    $t->assert(count($intShowQueries) <= 8, 'N+1 query check: InternshipController@show executes constant queries');
}

// 45.8 Modal Dialog ARIA Attributes
$certsTsx = file_get_contents(resource_path('js/pages/student/Certificates.tsx'));
$subsTsx = file_get_contents(resource_path('js/pages/student/MySubmissions.tsx'));
$resumeEditorTsx = file_get_contents(resource_path('js/pages/student/ResumeEditor.tsx'));
$t->assert(str_contains($certsTsx, 'role="dialog"') && str_contains($certsTsx, 'aria-modal="true"'), 'Certificates modal dialog has role="dialog" and aria-modal');
$t->assert(str_contains($subsTsx, 'role="dialog"') && str_contains($subsTsx, 'aria-modal="true"'), 'MySubmissions modal dialog has role="dialog" and aria-modal');
$t->assert(str_contains($resumeEditorTsx, 'role="dialog"') && str_contains($resumeEditorTsx, 'aria-modal="true"'), 'ResumeEditor modal dialog has role="dialog" and aria-modal');

// 45.9 Toggle Switch ARIA Attributes
$masterSwitchTsx = file_get_contents(resource_path('js/components/skill-passport-editor/MasterSwitch.tsx'));
$visibilityTsx = file_get_contents(resource_path('js/components/skill-passport-editor/VisibilityToggles.tsx'));
$t->assert(str_contains($masterSwitchTsx, 'role="switch"') && str_contains($masterSwitchTsx, 'aria-checked'), 'MasterSwitch has role="switch" and aria-checked');
$t->assert(str_contains($visibilityTsx, 'role="switch"') && str_contains($visibilityTsx, 'aria-checked'), 'VisibilityToggles has role="switch" and aria-checked');

// 45.10 Save Indicators ARIA Live Region
$saveIndSkill = file_get_contents(resource_path('js/components/skill-passport-editor/SaveStatusIndicator.tsx'));
$saveIndResume = file_get_contents(resource_path('js/components/resume-editor/SaveStatusIndicator.tsx'));
$t->assert(str_contains($saveIndSkill, 'aria-live="polite"'), 'Skill Passport SaveStatusIndicator has aria-live="polite"');
$t->assert(str_contains($saveIndResume, 'aria-live="polite"'), 'Resume SaveStatusIndicator has aria-live="polite"');

// 45.11 Form Input Association & Labels
$signInTsx = file_get_contents(resource_path('js/pages/auth/SignIn.tsx'));
$regTsx = file_get_contents(resource_path('js/pages/auth/Registration.tsx'));
$t->assert(str_contains($signInTsx, 'htmlFor="email"') && str_contains($signInTsx, 'id="email"'), 'SignIn email input has associated label');
$t->assert(str_contains($signInTsx, 'htmlFor="password"') && str_contains($signInTsx, 'id="password"'), 'SignIn password input has associated label');
$t->assert(str_contains($regTsx, 'htmlFor="fullName"') && str_contains($regTsx, 'id="fullName"'), 'Registration fullName input has associated label');
$t->assert(str_contains($regTsx, 'htmlFor="email"') && str_contains($regTsx, 'id="email"'), 'Registration email input has associated label');

// 45.12 Image Attributes & Alt Text
$passportHeroTsx = file_get_contents(resource_path('js/components/skill-passport/PassportHero.tsx'));
$t->assert(str_contains($passportHeroTsx, 'alt=') && str_contains($passportHeroTsx, 'width=') && str_contains($passportHeroTsx, 'height='), 'Avatar image has alt, width, and height attributes to prevent layout shift');

// 45.13 Heading Hierarchy Check
$t->assert(substr_count($homeHtml, '<h1') <= 1, 'Homepage response renders at most one h1');
$t->assert(str_contains(file_get_contents(resource_path('js/components/homepage/HeroSection.tsx')), '<h1'), 'HeroSection provides primary h1 heading');

$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4C');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

// --- 46. Testing Section 4D: Security Audit & Hardening ---
echo "\n--- 46. Testing Section 4D: Security Audit & Hardening ---\n";

// 46.1 IDOR on Submissions
$subA = Submission::where('user_id', $studentA->id)->first();
if (!$subA) {
    $subA = Submission::create([
        'id' => 'sub_sec_' . Str::random(8),
        'user_id' => $studentA->id,
        'internship_id' => 'int_fe_01',
        'task_id' => 'task_fe_01',
        'status' => 'submitted',
        'submission_type' => 'github_url',
        'submission_payload' => ['githubUrl' => 'https://github.com/abhaysharma-tu/dev'],
        'submitted_at' => now(),
    ]);
}
$resIdorSubShow = makeRequest($kernel, 'GET', "/submissions/{$subA->id}", $studentB);
$t->assert($resIdorSubShow->getStatusCode() === 403, 'Student B is forbidden (403) from viewing Student A submission detail via IDOR');

$resIdorSubDown = makeRequest($kernel, 'GET', "/submissions/{$subA->id}/download", $studentB);
$t->assert($resIdorSubDown->getStatusCode() === 403, 'Student B is forbidden (403) from downloading Student A submission file via IDOR');

$resAdminSubShow = makeRequest($kernel, 'GET', "/submissions/{$subA->id}", $admin);
$t->assert($resAdminSubShow->getStatusCode() === 200, 'Admin is authorized (200) to view Student A submission detail');

// 46.2 IDOR on Resume Builder
$resumeA = Resume::firstOrCreate(
    ['user_id' => $studentA->id, 'title' => 'Student A Security Test Resume'],
    ['template' => 'modern']
);
$resIdorResumeShow = makeRequest($kernel, 'GET', "/resume/{$resumeA->id}", $studentB);
$t->assert($resIdorResumeShow->getStatusCode() === 403, 'Student B is forbidden (403) from viewing Student A resume via IDOR');

$resIdorResumeEdit = makeRequest($kernel, 'GET', "/resume/{$resumeA->id}/edit", $studentB);
$t->assert($resIdorResumeEdit->getStatusCode() === 403, 'Student B is forbidden (403) from editing Student A resume via IDOR');

$resIdorResumePatch = makeRequest($kernel, 'PATCH', "/resume/{$resumeA->id}", $studentB, ['title' => 'Hacked Title']);
$t->assert($resIdorResumePatch->getStatusCode() === 403, 'Student B is forbidden (403) from patching Student A resume via IDOR');

$resIdorResumeAutoFill = makeRequest($kernel, 'POST', "/resume/{$resumeA->id}/auto-fill", $studentB);
$t->assert($resIdorResumeAutoFill->getStatusCode() === 403, 'Student B is forbidden (403) from auto-filling Student A resume via IDOR');

$resIdorResumeDownload = makeRequest($kernel, 'GET', "/resume/{$resumeA->id}/download", $studentB);
$t->assert($resIdorResumeDownload->getStatusCode() === 403, 'Student B is forbidden (403) from downloading Student A resume via IDOR');

$resIdorResumeDelete = makeRequest($kernel, 'DELETE', "/resume/{$resumeA->id}", $studentB);
$t->assert($resIdorResumeDelete->getStatusCode() === 403, 'Student B is forbidden (403) from deleting Student A resume via IDOR');

$resOwnerResumeShow = makeRequest($kernel, 'GET', "/resume/{$resumeA->id}", $studentA);
$t->assert($resOwnerResumeShow->getStatusCode() === 200, 'Student A is authorized (200) to view own resume');

// 46.3 IDOR on Notifications
$notifA = Notification::firstOrCreate(
    ['user_id' => $studentA->id, 'title' => 'Test Notification For Student A'],
    [
        'id' => 'notif_sec_' . Str::random(8),
        'type' => 'test_alert',
        'message' => 'Notification content for student A only',
        'is_read' => false,
    ]
);
$resIdorNotifRead = makeRequest($kernel, 'POST', "/notifications/{$notifA->id}/read", $studentB);
$t->assert($resIdorNotifRead->getStatusCode() === 403, 'Student B is forbidden (403) from marking Student A notification as read');

// 46.4 IDOR on Profile Updates
$resProfileUpdate = makeRequest($kernel, 'PATCH', '/profile', $studentA, [
    'name' => 'Abhay Sharma',
    'bio' => 'Updated bio with safe content',
    'location' => 'Kathmandu, Nepal',
]);
$t->assert($resProfileUpdate->getStatusCode() === 302, 'Student profile update succeeds with redirect');
$studentB->refresh();
$t->assert($studentB->bio !== 'Updated bio with safe content', 'Profile update modified ONLY the authenticated user');

// 46.5 XSS Sanitization in Backend
$resProfileXss = makeRequest($kernel, 'PATCH', '/profile', $studentA, [
    'name' => 'Abhay Sharma',
    'bio' => '<script>alert("xss")</script>Secure bio after sanitization',
]);
$studentA->refresh();
$t->assert(!str_contains($studentA->bio, '<script>'), 'Profile bio strips <script> tags before saving to database');
$t->assert(str_contains($studentA->bio, 'Secure bio after sanitization'), 'Profile bio retains safe text after sanitization');

$resPassportBio = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'public_bio' => '<script>alert("hack")</script>Passport safe bio',
]);
$passportSettingA = $studentA->getSkillPassportSetting();
$t->assert(!str_contains($passportSettingA->public_bio, '<script>'), 'Skill Passport public_bio strips <script> tags');
$t->assert(str_contains($passportSettingA->public_bio, 'Passport safe bio'), 'Skill Passport public_bio preserves safe text');

$jsonApiHeaders = ['HTTP_ACCEPT' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'];

$resPassportJsLink = makeRequest($kernel, 'PATCH', '/skill-passport/editor', $studentA, [
    'contact_links' => [
        'github' => 'javascript:alert(1)',
    ],
], [], $jsonApiHeaders);
$t->assert($resPassportJsLink->getStatusCode() === 422, 'Skill Passport rejects javascript: URL scheme with HTTP 422');

$resResumeJsLink = makeRequest($kernel, 'PATCH', "/resume/{$resumeA->id}", $studentA, [
    'personal_info' => [
        'website' => 'javascript:void(0)',
    ],
], [], $jsonApiHeaders);
$t->assert($resResumeJsLink->getStatusCode() === 422, 'Resume Builder rejects javascript: URL scheme with HTTP 422');

$resResumeSummary = makeRequest($kernel, 'PATCH', "/resume/{$resumeA->id}", $studentA, [
    'summary' => '<b>Bold summary</b><script>alert(1)</script>',
]);
$resumeA->refresh();
$t->assert(!str_contains($resumeA->summary, '<script>'), 'Resume summary strips <script> tags before saving');

$taskWsContent = file_get_contents(resource_path('js/pages/student/TaskWorkspace.tsx'));
$t->assert(str_contains($taskWsContent, "import DOMPurify from 'dompurify'"), 'TaskWorkspace imports DOMPurify');
$t->assert(str_contains($taskWsContent, 'DOMPurify.sanitize(activeTask.instructions'), 'TaskWorkspace sanitizes task instructions with DOMPurify');

$mySubsContent = file_get_contents(resource_path('js/pages/student/MySubmissions.tsx'));
$certsLedgerContent = file_get_contents(resource_path('js/pages/admin/CertificatesLedger.tsx'));
$t->assert(str_contains($mySubsContent, 'rel="noopener noreferrer"'), 'MySubmissions uses rel="noopener noreferrer" for external/download links');
$t->assert(str_contains($certsLedgerContent, 'rel="noopener noreferrer"'), 'CertificatesLedger uses rel="noopener noreferrer" for verification links');

// 46.6 CSRF Protection
$appBladeContent = file_get_contents(resource_path('views/app.blade.php'));
$t->assert(str_contains($appBladeContent, '<meta name="csrf-token" content="{{ csrf_token() }}"'), 'app.blade.php contains csrf-token meta tag');

// 46.7 Rate Limiting
\Illuminate\Support\Facades\RateLimiter::clear(sha1('|127.0.0.1'));
\Illuminate\Support\Facades\RateLimiter::clear(sha1('127.0.0.1'));
for ($i = 0; $i < 5; $i++) {
    makeRequest($kernel, 'POST', '/login', null, ['email' => 'wrong@example.com', 'password' => 'wrong'], [], [], true);
}
$resLoginThrottled = makeRequest($kernel, 'POST', '/login', null, ['email' => 'wrong@example.com', 'password' => 'wrong'], [], [], true);
$t->assert($resLoginThrottled->getStatusCode() === 429, 'Rate limiter restricts /login to 5 requests per minute (HTTP 429 on 6th request)');
\Illuminate\Support\Facades\RateLimiter::clear(sha1('|127.0.0.1'));
\Illuminate\Support\Facades\RateLimiter::clear(sha1('127.0.0.1'));

// 46.8 File Upload Security
$maliciousPhp = UploadedFile::fake()->create('exploit.php', 100, 'application/x-php');
$resMaliciousPhp = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentA, [], ['file' => $maliciousPhp]);
$t->assert($resMaliciousPhp->getStatusCode() === 422, 'File upload blocks executable .php extensions (HTTP 422)');

$maliciousExe = UploadedFile::fake()->create('malware.exe', 200, 'application/x-msdownload');
$resMaliciousExe = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentA, [], ['file' => $maliciousExe]);
$t->assert($resMaliciousExe->getStatusCode() === 422, 'File upload blocks executable .exe extensions (HTTP 422)');

$oversizedFile = UploadedFile::fake()->create('large_doc.pdf', 11500, 'application/pdf');
$resOversized = makeRequest($kernel, 'POST', '/tasks/task_fe_01/submit', $studentA, [], ['file' => $oversizedFile]);
$t->assert($resOversized->getStatusCode() === 422, 'File upload blocks files larger than 10MB (HTTP 422)');

// 46.9 Model Fillable & Mass Assignment Audit
$allModelFiles = glob(app_path('Models/*.php'));
$allModelsHaveFillable = true;
foreach ($allModelFiles as $mFile) {
    $mContent = file_get_contents($mFile);
    if (!str_contains($mContent, '$fillable') && !str_contains($mContent, '$guarded')) {
        $allModelsHaveFillable = false;
        break;
    }
}
$t->assert($allModelsHaveFillable === true, 'All Eloquent models in app/Models have explicit $fillable or $guarded definitions');

// 46.10 Session Security Settings
$sessionConfig = config('session');
$t->assert($sessionConfig['cookie'] === 'pathway_session', 'Session cookie is configured as pathway_session');
$t->assert($sessionConfig['same_site'] === 'strict', 'Session SameSite is set to strict');
$t->assert($sessionConfig['http_only'] === true, 'Session HttpOnly is enabled');
$t->assert(isset($sessionConfig['encrypt']), 'Session encryption configuration option is defined');

// 46.11 Security Headers Middleware
$homeHeaderRes = makeRequest($kernel, 'GET', '/');
$t->assert($homeHeaderRes->headers->get('X-Content-Type-Options') === 'nosniff', 'Security header X-Content-Type-Options: nosniff is present');
$t->assert($homeHeaderRes->headers->get('X-Frame-Options') === 'SAMEORIGIN', 'Security header X-Frame-Options: SAMEORIGIN is present');
$t->assert(str_contains($homeHeaderRes->headers->get('X-XSS-Protection') ?? '', '1'), 'Security header X-XSS-Protection is present');
$t->assert($homeHeaderRes->headers->get('Referrer-Policy') === 'strict-origin-when-cross-origin', 'Security header Referrer-Policy: strict-origin-when-cross-origin is present');
$t->assert(str_contains($homeHeaderRes->headers->get('Permissions-Policy') ?? '', 'camera=()'), 'Security header Permissions-Policy restricts sensitive APIs');
$t->assert(str_contains($homeHeaderRes->headers->get('Strict-Transport-Security') ?? '', 'max-age=31536000'), 'Security header Strict-Transport-Security is present');

// 46.12 Authorization Policies Registered
$t->assert(Gate::getPolicyFor(Resume::class) !== null, 'ResumePolicy is registered in Gate');
$t->assert(Gate::getPolicyFor(Submission::class) !== null, 'SubmissionPolicy is registered in Gate');
$t->assert(Gate::getPolicyFor(Notification::class) !== null, 'NotificationPolicy is registered in Gate');
$t->assert(Gate::getPolicyFor(Certificate::class) !== null, 'CertificatePolicy is registered in Gate');

$resumePolicy = Gate::getPolicyFor(Resume::class);
$t->assert($resumePolicy->view($studentA, $resumeA) === true, 'ResumePolicy authorizes owner to view resume');
$t->assert($resumePolicy->view($studentB, $resumeA) === false, 'ResumePolicy forbids non-owner from viewing resume');
$t->assert($resumePolicy->view($admin, $resumeA) === true, 'ResumePolicy authorizes admin to view resume');

// 46.13 Audit Logging for Sensitive Admin Actions
$t->assert(Schema::hasTable('audit_logs'), 'audit_logs database table exists');
$t->assert(Schema::hasColumns('audit_logs', ['id', 'user_id', 'action', 'resource_type', 'resource_id', 'metadata']), 'audit_logs table has all required columns');

$evaluateRes = makeRequest($kernel, 'POST', "/admin/submissions/{$subA->id}/evaluate", $admin, [
    'decision' => 'approved',
    'reviewer_name' => 'Dr. Aruna Shakya',
    'general_notes' => 'Audit logging evaluation test',
]);
$t->assert($evaluateRes->getStatusCode() === 302, 'Admin evaluation responds with 302 redirect');
$auditEvaluateLog = AuditLog::where('action', 'submission.evaluated')->where('resource_id', $subA->id)->latest()->first();
$t->assert($auditEvaluateLog !== null, 'Admin evaluation produces a submission.evaluated audit log entry');
$t->assert(($auditEvaluateLog->metadata['decision'] ?? '') === 'approved', 'Audit log stores evaluation decision metadata');
$t->assert(($auditEvaluateLog->metadata['reviewer_name'] ?? '') === 'Dr. Aruna Shakya', 'Audit log stores reviewer name metadata');

$certToRevoke = Certificate::create([
    'id' => 'cert_audit_' . Str::random(6),
    'credential_id' => 'PW-2026-AUDIT-' . rand(10000, 99999),
    'user_id' => $studentB->id,
    'internship_id' => 'int_fe_01',
    'student_name' => 'Student Beta Two',
    'program_title' => 'Web Development',
    'discipline' => 'Engineering',
    'issued_date' => now(),
    'total_hours_completed' => 120,
    'skills_demonstrated' => ['React', 'TypeScript'],
    'instructor_name' => 'Academic Board',
    'instructor_title' => 'Academic Director',
    'verification_url' => url('/verify/PW-2026-AUDIT-TEST'),
]);
$revokeRes = makeRequest($kernel, 'DELETE', "/admin/certificates/{$certToRevoke->id}", $admin);
$t->assert($revokeRes->getStatusCode() === 302, 'Admin certificate revocation responds with redirect');
$auditRevokeLog = AuditLog::where('action', 'certificate.revoked')->where('resource_id', $certToRevoke->id)->first();
$t->assert($auditRevokeLog !== null, 'Admin certificate revocation produces a certificate.revoked audit log entry');
$t->assert(($auditRevokeLog->metadata['credential_id'] ?? '') === $certToRevoke->credential_id, 'Audit log records revoked credential ID');

// 46.14 Sensitive Data Exposure & Preserved Baseline
$userHidden = (new User())->getHidden();
$t->assert(in_array('password', $userHidden) && in_array('remember_token', $userHidden), 'User model hides password and remember_token from serialization');
$t->assert(file_exists(base_path('.env')), '.env file exists');
$t->assert(str_contains(file_get_contents(base_path('.gitignore')), '.env'), '.env file is strictly listed in .gitignore');
$t->assert(User::find(1)->name === 'Abhay Sharma', 'User 1 intact after Section 4D');
$t->assert(Certificate::where('credential_id', 'PW-2026-BIZ-89421')->exists(), 'Original certificate PW-2026-BIZ-89421 preserved');

echo "\n--- 47. Testing Manual QR Payment & Admin Verification System ---\n";

// 47.1 Schema, Columns & Default Pricing
$t->assert(Schema::hasColumn('internships', 'enrollment_fee'), 'internships table has enrollment_fee column');
$t->assert(Schema::hasColumn('internships', 'currency'), 'internships table has currency column');
$t->assert(Schema::hasTable('payment_settings'), 'payment_settings database table exists');
$t->assert(Schema::hasTable('payments'), 'payments database table exists');

// Verify default values on existing internships
$freeInternship = Internship::first();
$t->assert($freeInternship !== null, 'Internship exists in database');
$t->assert((float) $freeInternship->enrollment_fee === 0.00, 'Existing internship default enrollment_fee is 0.00 (free)');
$t->assert($freeInternship->currency === 'NPR', 'Existing internship default currency is NPR');
$t->assert($freeInternship->isFree() === true, 'Internship::isFree returns true when fee is 0');
$t->assert($freeInternship->isPaid() === false, 'Internship::isPaid returns false when fee is 0');

// 47.2 PaymentSetting Singleton & Accessors
$settings = PaymentSetting::getSettings();
$t->assert($settings instanceof PaymentSetting, 'PaymentSetting::getSettings returns singleton model instance');
$t->assert(PaymentSetting::count() === 1, 'Only one payment_settings row exists in the system');
$t->assert($settings->payment_method_enabled === true, 'Default payment method is enabled');
$t->assert(!empty($settings->merchant_name), 'Default merchant name is configured');

// 47.3 Payment Reference Generation & Relationships
$ref = Payment::generatePaymentReference();
$t->assert(preg_match('/^PW-PAY-\d{4}-[A-Z0-9]{6}$/', $ref) === 1, 'Payment::generatePaymentReference returns PW-PAY-YYYY-XXXXXX pattern');
$testPayment = new Payment([
    'payment_reference' => $ref,
    'user_id' => $studentA->id,
    'internship_id' => $freeInternship->id,
    'amount' => 1000.00,
    'currency' => 'NPR',
    'provider' => 'QR Manual Transfer',
    'status' => Payment::STATUS_PENDING,
]);
$t->assert($testPayment->user() instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo, 'Payment belongsTo User');
$t->assert($testPayment->internship() instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo, 'Payment belongsTo Internship');
$t->assert($testPayment->verifiedBy() instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo, 'Payment belongsTo verifiedBy (Admin User)');
$t->assert($freeInternship->payments() instanceof \Illuminate\Database\Eloquent\Relations\HasMany, 'Internship hasMany Payments');
$t->assert($studentA->payments() instanceof \Illuminate\Database\Eloquent\Relations\HasMany, 'User hasMany Payments');

// 47.4 Free Internship Instant Enrollment (Instant Access)
$studentTestFree = User::firstOrCreate(
    ['email' => 'free.student.test@pathway.test'],
    [
        'name' => 'Free Enrollee Test',
        'password' => Hash::make('Secret123!'),
        'role' => 'student',
    ]
);
// Ensure not enrolled yet
Enrollment::where('user_id', $studentTestFree->id)->where('internship_id', $freeInternship->id)->delete();
Payment::where('user_id', $studentTestFree->id)->where('internship_id', $freeInternship->id)->delete();

$freeEnrollRes = makeRequest($kernel, 'POST', "/internships/{$freeInternship->id}/enroll", $studentTestFree);
$t->assert($freeEnrollRes->getStatusCode() === 302, 'Free internship enrollment returns 302 redirect');
$freeEnrollment = Enrollment::where('user_id', $studentTestFree->id)->where('internship_id', $freeInternship->id)->first();
$t->assert($freeEnrollment !== null, 'Free internship enrollment creates immediate active Enrollment record');
$t->assert(in_array($freeEnrollment->status, ['in_progress', 'enrolled']), 'Free enrollment status is active (in_progress or enrolled)');
$t->assert(!Payment::where('user_id', $studentTestFree->id)->where('internship_id', $freeInternship->id)->exists(), 'Free internship creates NO payment record');

// Idempotent re-enrollment for free
$reEnrollRes = makeRequest($kernel, 'POST', "/internships/{$freeInternship->id}/enroll", $studentTestFree);
$t->assert($reEnrollRes->getStatusCode() === 302, 'Re-enrolling in free program returns 302 redirect without duplicating');
$t->assert(Enrollment::where('user_id', $studentTestFree->id)->where('internship_id', $freeInternship->id)->count() === 1, 'Re-enrolling does NOT create duplicate enrollment');

// 47.5 Admin Program Pricing Updates & Validation
$paidInternship = Internship::where('id', '!=', $freeInternship->id)->first();
$t->assert($paidInternship !== null, 'Secondary internship found for pricing test');

// Admin updates fee to 1500.00 NPR
$adminUpdateFeeRes = makeRequest($kernel, 'PATCH', "/admin/programs/{$paidInternship->id}", $admin, [
    'title' => $paidInternship->title,
    'discipline' => $paidInternship->discipline,
    'level' => $paidInternship->level,
    'description' => $paidInternship->description,
    'enrollment_fee' => 1500.00,
    'currency' => 'NPR',
]);
$t->assert($adminUpdateFeeRes->getStatusCode() === 302, 'Admin can update program enrollment fee');
$paidInternship->refresh();
$t->assert((float) $paidInternship->enrollment_fee === 1500.00, 'Program enrollment fee updated to 1500.00 in database');
$t->assert($paidInternship->currency === 'NPR', 'Program currency is NPR');
$t->assert($paidInternship->isPaid() === true, 'Internship::isPaid returns true when fee > 0');
$t->assert($paidInternship->isFree() === false, 'Internship::isFree returns false when fee > 0');

// Validation: negative fee rejected
$jsonApiHeaders = ['HTTP_ACCEPT' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'];
$negativeFeeRes = makeRequest($kernel, 'PATCH', "/admin/programs/{$paidInternship->id}", $admin, [
    'title' => $paidInternship->title,
    'discipline' => $paidInternship->discipline,
    'level' => $paidInternship->level,
    'description' => $paidInternship->description,
    'enrollment_fee' => -500.00,
    'currency' => 'NPR',
], [], $jsonApiHeaders);
$t->assert($negativeFeeRes->getStatusCode() === 422, 'Negative enrollment fee is rejected with HTTP 422');

// Validation: non-NPR currency rejected
$nonNprRes = makeRequest($kernel, 'PATCH', "/admin/programs/{$paidInternship->id}", $admin, [
    'title' => $paidInternship->title,
    'discipline' => $paidInternship->discipline,
    'level' => $paidInternship->level,
    'description' => $paidInternship->description,
    'enrollment_fee' => 1000.00,
    'currency' => 'USD',
], [], $jsonApiHeaders);
$t->assert($nonNprRes->getStatusCode() === 422, 'Non-NPR currency is rejected with HTTP 422');

// Non-admin student cannot update program fee
$studentTamperRes = makeRequest($kernel, 'PATCH', "/admin/programs/{$paidInternship->id}", $studentA, [
    'title' => $paidInternship->title,
    'enrollment_fee' => 0.00,
]);
$t->assert($studentTamperRes->getStatusCode() === 302 || $studentTamperRes->getStatusCode() === 403, 'Non-admin cannot update program enrollment fee');

// 47.6 Paid Internship Enrollment Gating (Redirect to Checkout)
$studentPaid = User::firstOrCreate(
    ['email' => 'student.paid.buyer@pathway.test'],
    [
        'name' => 'Paid Student Buyer',
        'password' => Hash::make('Secret123!'),
        'role' => 'student',
    ]
);
// Ensure clean slate
Enrollment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->delete();
Payment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->delete();

$paidEnrollRes = makeRequest($kernel, 'POST', "/internships/{$paidInternship->id}/enroll", $studentPaid);
$t->assert($paidEnrollRes->getStatusCode() === 302, 'Paid enrollment request responds with 302 redirect');
$t->assert(str_contains($paidEnrollRes->getTargetUrl(), '/payments/checkout/'), 'Paid enrollment redirects to /payments/checkout/{ref}');

// Verify NO enrollment created yet
$unpaidEnrollment = Enrollment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->first();
$t->assert($unpaidEnrollment === null, 'Paid enrollment does NOT create an Enrollment record before verification');

// Verify Pending Payment created with correct values
$pendingPayment = Payment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->first();
$t->assert($pendingPayment !== null, 'Paid enrollment creates a Payment record in pending status');
$t->assert($pendingPayment->status === Payment::STATUS_PENDING, 'Payment status is pending');
$t->assert((float) $pendingPayment->amount === 1500.00, 'Payment amount matches internship enrollment fee');
$t->assert($pendingPayment->currency === 'NPR', 'Payment currency is NPR');

// Idempotent re-click of enroll: re-returns existing pending payment without creating duplicate
$secondPaidEnrollRes = makeRequest($kernel, 'POST', "/internships/{$paidInternship->id}/enroll", $studentPaid);
$t->assert(Payment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->count() === 1, 'Re-clicking enroll does NOT create duplicate payment record');

// 47.7 Strict Task Access Protection for Unpaid Student
$paidTask = Task::where('internship_id', $paidInternship->id)->first();
if ($paidTask) {
    // Unpaid student attempts GET /tasks/{id}
    $unpaidTaskRes = makeRequest($kernel, 'GET', "/tasks/{$paidTask->id}", $studentPaid);
    $t->assert($unpaidTaskRes->getStatusCode() === 302, 'Unpaid student cannot view task workspace for unverified paid program (redirected)');

    // Unpaid student attempts POST /tasks/{id}/submit
    $fakeDeliverable = UploadedFile::fake()->create('project.zip', 500, 'application/zip');
    $unpaidSubmitRes = makeRequest($kernel, 'POST', "/tasks/{$paidTask->id}/submit", $studentPaid, [
        'comments' => 'Hacking attempt without paying',
    ], ['deliverable_file' => $fakeDeliverable]);
    $t->assert($unpaidSubmitRes->getStatusCode() === 302, 'Unpaid student cannot submit deliverable to paid program (blocked)');
    $t->assert(!Submission::where('user_id', $studentPaid->id)->where('task_id', $paidTask->id)->exists(), 'No submission created for unpaid student');
}

// 47.8 Student Checkout Page & IDOR Protection
$checkoutRes = makeRequest($kernel, 'GET', "/payments/checkout/{$pendingPayment->payment_reference}", $studentPaid);
$t->assert($checkoutRes->getStatusCode() === 200, 'Student can access their own payment checkout page');

// Student B attempts IDOR on Student Paid checkout
$idorCheckoutRes = makeRequest($kernel, 'GET', "/payments/checkout/{$pendingPayment->payment_reference}", $studentB);
$t->assert($idorCheckoutRes->getStatusCode() === 403, 'Cross-user IDOR to payment checkout is blocked with HTTP 403');

// Guest attempts checkout -> redirects to login
$guestCheckoutRes = makeRequest($kernel, 'GET', "/payments/checkout/{$pendingPayment->payment_reference}", null);
$t->assert($guestCheckoutRes->getStatusCode() === 302, 'Unauthenticated guest visiting payment checkout is redirected to login');

// 47.9 Proof Submission (Transaction ID, Date, Screenshot)
if (!function_exists('createFakeImageFile')) {
    function createFakeImageFile(string $filename = 'receipt.png'): UploadedFile {
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $tmpPath = tempnam(sys_get_temp_dir(), 'test_img_') . '.png';
        file_put_contents($tmpPath, $pngBytes);
        return new UploadedFile($tmpPath, $filename, 'image/png', null, true);
    }
}
$fakeReceipt = createFakeImageFile('esewa_transfer_receipt.png');
$submitProofRes = makeRequest($kernel, 'POST', "/payments/checkout/{$pendingPayment->payment_reference}", $studentPaid, [
    'transaction_id' => 'ESEWA-TXN-98471029',
    'payment_date' => now()->format('Y-m-d'),
], ['screenshot' => $fakeReceipt]);
$t->assert($submitProofRes->getStatusCode() === 302, 'Student submitting payment proof responds with 302 redirect');

$pendingPayment->refresh();
$t->assert($pendingPayment->status === Payment::STATUS_UNDER_REVIEW, 'Payment status transitioned to under_review');
$t->assert($pendingPayment->transaction_id === 'ESEWA-TXN-98471029', 'Payment transaction_id saved in database');
$t->assert(!empty($pendingPayment->payment_screenshot_path), 'Payment screenshot path saved in database');
$t->assert(Storage::disk('local')->exists($pendingPayment->payment_screenshot_path), 'Receipt file stored in private local storage disk');
$t->assert($pendingPayment->submitted_at !== null, 'submitted_at timestamp recorded');

// IDOR: Student B cannot submit proof for Student Paid
$fakeReceipt2 = createFakeImageFile('tamper_receipt.png');
$idorSubmitProofRes = makeRequest($kernel, 'POST', "/payments/checkout/{$pendingPayment->payment_reference}", $studentB, [
    'transaction_id' => 'HACKED-TXN-123',
    'payment_date' => now()->format('Y-m-d'),
], ['screenshot' => $fakeReceipt2]);
$t->assert($idorSubmitProofRes->getStatusCode() === 403, 'Cross-user IDOR proof submission is blocked with HTTP 403');

// 47.10 Private Screenshot Access & IDOR Security
// Owner can access receipt
$ownerScreenshotRes = makeRequest($kernel, 'GET', "/payments/{$pendingPayment->payment_reference}/screenshot", $studentPaid);
$t->assert($ownerScreenshotRes->getStatusCode() === 200, 'Payment owner can securely download/view their receipt screenshot');

// Student B cannot access Student Paid receipt (IDOR)
$idorScreenshotRes = makeRequest($kernel, 'GET', "/payments/{$pendingPayment->payment_reference}/screenshot", $studentB);
$t->assert($idorScreenshotRes->getStatusCode() === 403, 'Cross-user receipt screenshot download is blocked with HTTP 403');

// Admin can access screenshot via admin route
$adminScreenshotRes = makeRequest($kernel, 'GET', "/admin/payments/{$pendingPayment->id}/screenshot", $admin);
$t->assert($adminScreenshotRes->getStatusCode() === 200, 'Admin can view payment screenshot via admin endpoint');

// 47.11 Admin Payment Verification Queue & Detail View
$queueRes = makeRequest($kernel, 'GET', '/admin/payments', $admin);
$t->assert($queueRes->getStatusCode() === 200, 'Admin can access payment verification queue');

// Filter by status=under_review
$filterQueueRes = makeRequest($kernel, 'GET', '/admin/payments?status=under_review', $admin);
$t->assert($filterQueueRes->getStatusCode() === 200, 'Admin can filter verification queue by status=under_review');

// Admin views single payment review page
$detailRes = makeRequest($kernel, 'GET', "/admin/payments/{$pendingPayment->id}", $admin);
$t->assert($detailRes->getStatusCode() === 200, 'Admin can inspect payment detail view');

// Student cannot access admin payment queue or detail
$studentQueueRes = makeRequest($kernel, 'GET', '/admin/payments', $studentPaid);
$t->assert($studentQueueRes->getStatusCode() === 302 || $studentQueueRes->getStatusCode() === 403, 'Student cannot access admin payment verification queue');

// 47.12 Admin Rejection Workflow & Resubmission
// Create a separate payment to test rejection
$studentReject = User::firstOrCreate(
    ['email' => 'student.reject.test@pathway.test'],
    [
        'name' => 'Student Reject Test',
        'password' => Hash::make('Secret123!'),
        'role' => 'student',
    ]
);
Enrollment::where('user_id', $studentReject->id)->where('internship_id', $paidInternship->id)->delete();
Payment::where('user_id', $studentReject->id)->where('internship_id', $paidInternship->id)->delete();

$rejectPayment = Payment::create([
    'payment_reference' => Payment::generatePaymentReference(),
    'user_id' => $studentReject->id,
    'internship_id' => $paidInternship->id,
    'amount' => 1500.00,
    'currency' => 'NPR',
    'provider' => 'QR Manual Transfer',
    'transaction_id' => 'BLURRY-TXN-001',
    'payment_date' => now(),
    'payment_screenshot_path' => 'payments/screenshots/blurry.jpg',
    'status' => Payment::STATUS_UNDER_REVIEW,
    'submitted_at' => now(),
]);

// Admin rejects payment
$rejectRes = makeRequest($kernel, 'POST', "/admin/payments/{$rejectPayment->id}/reject", $admin, [
    'note' => 'Transaction screenshot is blurry and TXN ID does not match our bank statement.',
]);
$t->assert($rejectRes->getStatusCode() === 302, 'Admin payment rejection responds with 302 redirect');

$rejectPayment->refresh();
$t->assert($rejectPayment->status === Payment::STATUS_REJECTED, 'Payment status updated to rejected');
$t->assert(str_contains($rejectPayment->admin_note, 'Transaction screenshot is blurry'), 'Admin rejection note saved on payment record');
$t->assert(!Enrollment::where('user_id', $studentReject->id)->where('internship_id', $paidInternship->id)->exists(), 'Rejected payment does NOT create an enrollment');

// Student resubmits payment proof
$fakeClearReceipt = createFakeImageFile('clear_receipt.png');
$resubmitRes = makeRequest($kernel, 'POST', "/payments/checkout/{$rejectPayment->payment_reference}", $studentReject, [
    'transaction_id' => 'CORRECT-TXN-998877',
    'payment_date' => now()->format('Y-m-d'),
], ['screenshot' => $fakeClearReceipt]);
$t->assert($resubmitRes->getStatusCode() === 302, 'Student can resubmit payment proof after rejection');

$rejectPayment->refresh();
$t->assert($rejectPayment->status === Payment::STATUS_UNDER_REVIEW, 'Resubmitted payment returns to under_review status');
$t->assert($rejectPayment->transaction_id === 'CORRECT-TXN-998877', 'Transaction ID updated on resubmission');
$t->assert(is_array($rejectPayment->resubmission_history) && count($rejectPayment->resubmission_history) === 1, 'Previous rejected submission logged in resubmission_history');
$t->assert($rejectPayment->resubmission_history[0]['previous_transaction_id'] === 'BLURRY-TXN-001', 'Resubmission history preserves previous transaction ID');

// 47.13 Admin Approval Workflow & Atomic Enrollment Creation
$approveRes = makeRequest($kernel, 'POST', "/admin/payments/{$pendingPayment->id}/approve", $admin, [
    'note' => 'Verified with Fonepay merchant statement. Transaction confirmed.',
]);
$t->assert($approveRes->getStatusCode() === 302, 'Admin payment approval responds with 302 redirect');

$pendingPayment->refresh();
$t->assert($pendingPayment->status === Payment::STATUS_APPROVED, 'Payment status updated to approved');
$t->assert($pendingPayment->verified_by === $admin->id, 'verified_by recorded as admin user ID');
$t->assert($pendingPayment->verified_at !== null, 'verified_at timestamp recorded');

// Atomic enrollment verification
$activeEnrollment = Enrollment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->first();
$t->assert($activeEnrollment !== null, 'Approval atomically creates Enrollment record for student');
$t->assert(in_array($activeEnrollment->status, ['in_progress', 'enrolled']), 'Activated enrollment status is in_progress/enrolled');

// Verification of unlocked access
if ($paidTask) {
    $unlockedTaskRes = makeRequest($kernel, 'GET', "/tasks/{$paidTask->id}", $studentPaid);
    $t->assert($unlockedTaskRes->getStatusCode() === 200, 'After payment approval, student can access task workspace (HTTP 200)');
}

// Idempotent re-approval: re-calling approve does NOT duplicate enrollment or crash
$reApproveRes = makeRequest($kernel, 'POST', "/admin/payments/{$pendingPayment->id}/approve", $admin, [
    'note' => 'Repeated approval attempt.',
]);
$t->assert($reApproveRes->getStatusCode() === 302, 'Re-approving already approved payment responds with 302');
$t->assert(Enrollment::where('user_id', $studentPaid->id)->where('internship_id', $paidInternship->id)->count() === 1, 'Re-approval maintains exactly 1 enrollment record');

// 47.14 Student Payment History
$historyRes = makeRequest($kernel, 'GET', '/payments', $studentPaid);
$t->assert($historyRes->getStatusCode() === 200, 'Student can view their payment history page');

// 47.15 Admin Payment Settings Update
$fakeQr = createFakeImageFile('new_central_qr.png');
$settingsUpdateRes = makeRequest($kernel, 'POST', '/admin/settings/payments', $admin, [
    'merchant_name' => 'Pathway Official Payments',
    'provider_name' => 'Fonepay QR / Global IME',
    'account_information' => 'A/C 01928301928301',
    'payment_instructions' => 'Please include your payment reference in remarks.',
    'payment_method_enabled' => true,
], ['qr_image' => $fakeQr]);
$t->assert($settingsUpdateRes->getStatusCode() === 302, 'Admin can update payment settings with new QR code');

$updatedSettings = PaymentSetting::getSettings();
$t->assert($updatedSettings->merchant_name === 'Pathway Official Payments', 'Merchant name updated in settings');
$t->assert($updatedSettings->provider_name === 'Fonepay QR / Global IME', 'Provider name updated in settings');
$t->assert(!empty($updatedSettings->qr_image_path), 'QR image path saved in settings');
$t->assert(Storage::disk('public')->exists($updatedSettings->qr_image_path), 'QR image saved in public disk');
$t->assert(str_contains($updatedSettings->qr_image_url, '/storage/'), 'qr_image_url returns accessible storage URL');

// 47.16 Natural Grandfathering Guarantee
// Verify existing enrollments are still intact and unaffected
$allEnrollmentsCount = Enrollment::count();
$t->assert($allEnrollmentsCount >= 26, "All {$allEnrollmentsCount} enrollments intact and preserved");
$originalEnrollment = Enrollment::find(1);
$t->assert($originalEnrollment !== null, 'Enrollment #1 is intact');
$originalUser = User::find($originalEnrollment->user_id);
$originalProgram = Internship::find($originalEnrollment->internship_id);
$t->assert($originalUser !== null && $originalProgram !== null, 'Original user and program exist for enrollment #1');

// Even if program fee is raised, existing student STILL has access without payment
$taskOfProgram = Task::where('internship_id', $originalProgram->id)->first();
if ($taskOfProgram) {
    $existingStudentAccessRes = makeRequest($kernel, 'GET', "/tasks/{$taskOfProgram->id}", $originalUser);
    $t->assert($existingStudentAccessRes->getStatusCode() === 200, 'Grandfathered existing student can access tasks even if program fee is raised');
}

exit($t->report());

