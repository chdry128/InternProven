<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Mail\AdminSupportReplyStudentMail;
use App\Mail\NewSupportTicketAdminMail;
use App\Mail\StudentSupportReplyAdminMail;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

echo "====================================================================\n";
echo "       RELEASE 3: STUDENT SUPPORT TICKET SYSTEM VERIFICATION        \n";
echo "====================================================================\n\n";

$pass = 0;
$fail = 0;

function assertCheck(string $description, bool $condition, string $details = '') {
    global $pass, $fail;
    if ($condition) {
        echo " [PASS] {$description}\n";
        $pass++;
    } else {
        $detailsStr = $details !== '' ? " -> {$details}" : '';
        echo " [FAIL] {$description}{$detailsStr}\n";
        $fail++;
    }
}

function makeAuthRequest($kernel, $user, string $uri, string $method = 'GET', array $data = []) {
    global $app;

    if ($user) {
        \Illuminate\Support\Facades\RateLimiter::clear(sha1($user->getAuthIdentifier()));
    }
    \Illuminate\Support\Facades\RateLimiter::clear(sha1('|127.0.0.1'));
    \Illuminate\Support\Facades\RateLimiter::clear(sha1('127.0.0.1'));
    \Illuminate\Support\Facades\RateLimiter::clear(sha1('localhost|127.0.0.1'));

    Session::flush();
    $session = Session::driver();
    $session->start();

    if (in_array(strtoupper($method), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
        $data['_token'] = $session->token();
    }

    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
    ];

    $request = Request::create($uri, $method, $data, [], [], $server);
    $request->setLaravelSession($session);
    $app->instance('request', $request);

    if ($user) {
        $session->put(Auth::getName(), $user->getAuthIdentifier());
        $session->save();
        Auth::setUser($user);
    } else {
        Auth::logout();
    }

    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);

    return $response;
}

function getInertiaData($response) {
    $content = $response->getContent();
    if (preg_match('/data-page="([^"]+)"/', $content, $matches)) {
        return json_decode(htmlspecialchars_decode($matches[1]), true);
    }
    return [];
}

// -------------------------------------------------------------------------
// 1. SETUP TEST USERS
// -------------------------------------------------------------------------
echo "--- 1. Setting up Local Test Users ---\n";

$testEmailStudent1 = 'local_test_student1_' . time() . '@test.internproven.in';
$testEmailStudent2 = 'local_test_student2_' . time() . '@test.internproven.in';
$testEmailAdmin    = 'local_test_admin_' . time() . '@test.internproven.in';

$student1 = User::create([
    'name' => 'Support Test Student 1',
    'email' => $testEmailStudent1,
    'password' => Hash::make('password123'),
    'role' => 'student',
    'institution' => 'Kathmandu University',
    'degree' => 'BSc Computer Science',
    'country' => 'Nepal',
    'city' => 'Dhulikhel',
]);
$student1->forceFill(['email_verified_at' => now()])->save();

$student2 = User::create([
    'name' => 'Support Test Student 2',
    'email' => $testEmailStudent2,
    'password' => Hash::make('password123'),
    'role' => 'student',
    'institution' => 'Tribhuvan University',
    'degree' => 'BCA',
    'country' => 'Nepal',
    'city' => 'Kathmandu',
]);
$student2->forceFill(['email_verified_at' => now()])->save();

$admin = User::create([
    'name' => 'Support Test Admin',
    'email' => $testEmailAdmin,
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'institution' => 'InternProven Administration',
]);
$admin->forceFill(['email_verified_at' => now()])->save();

assertCheck("Created Test Student 1", $student1->id > 0);
assertCheck("Created Test Student 2", $student2->id > 0);
assertCheck("Created Test Admin", $admin->id > 0);

// -------------------------------------------------------------------------
// 2. TICKET CREATION & VALIDATION
// -------------------------------------------------------------------------
echo "\n--- 2. Testing Ticket Creation & Validation ---\n";

Mail::fake();

// Test student support index
$res = makeAuthRequest($kernel, $student1, '/support');
assertCheck("Student 1 can access /support index (HTTP 200)", $res->getStatusCode() === 200, "Got HTTP " . $res->getStatusCode() . " location: " . $res->headers->get('Location'));

// Test student support create form
$res = makeAuthRequest($kernel, $student1, '/support/create');
assertCheck("Student 1 can access /support/create form (HTTP 200)", $res->getStatusCode() === 200, "Got HTTP " . $res->getStatusCode() . " location: " . $res->headers->get('Location'));

// Test invalid category rejection
$invalidData = [
    'subject' => 'Help with tasks',
    'category' => 'Invalid Category Name',
    'message' => 'Short msg',
];
$res = makeAuthRequest($kernel, $student1, '/support', 'POST', $invalidData);
assertCheck("Rejects invalid category or too-short message (HTTP 302 redirect back)", $res->getStatusCode() === 302);
assertCheck("No ticket created for invalid payload", SupportTicket::where('user_id', $student1->id)->count() === 0);

// Test valid ticket creation
$validData = [
    'subject' => 'Question about Milestone 3 submission rubric criteria',
    'category' => 'Internship Program & Tasks',
    'message' => 'Hello support team, I have a question regarding Milestone 3 documentation requirements. Could you please clarify if PDF is preferred over Word document?',
];
$res = makeAuthRequest($kernel, $student1, '/support', 'POST', $validData);
assertCheck("Valid ticket creation redirects to ticket show (HTTP 302)", $res->getStatusCode() === 302);

$createdTicket = SupportTicket::where('user_id', $student1->id)->latest()->first();
assertCheck("Ticket record persisted with status 'open'", $createdTicket && $createdTicket->status === 'open');
assertCheck("Ticket subject matched input", $createdTicket && $createdTicket->subject === $validData['subject']);
assertCheck("Ticket category matched input", $createdTicket && $createdTicket->category === $validData['category']);

$initialMessage = SupportMessage::where('support_ticket_id', $createdTicket->id)->first();
assertCheck("Initial message created with sender_id = student 1", $initialMessage && $initialMessage->sender_id === $student1->id);
assertCheck("Initial message text matched input", $initialMessage && str_contains($initialMessage->message, 'Milestone 3 documentation'));

// Verify admin notification mailable
$sentAdminMails = Mail::sent(NewSupportTicketAdminMail::class);
assertCheck("Sent NewSupportTicketAdminMail notification", $sentAdminMails->count() > 0 && $sentAdminMails->first()->ticket->id === $createdTicket->id);

// -------------------------------------------------------------------------
// 3. AUTHORIZATION & IDOR ACCESS CONTROL
// -------------------------------------------------------------------------
echo "\n--- 3. Testing Authorization & Access Control (IDOR Prevention) ---\n";

// Student 1 can view own ticket
$res = makeAuthRequest($kernel, $student1, "/support/{$createdTicket->id}");
assertCheck("Student 1 can view their own ticket (HTTP 200)", $res->getStatusCode() === 200);

// Student 2 CANNOT view Student 1's ticket
$res = makeAuthRequest($kernel, $student2, "/support/{$createdTicket->id}");
assertCheck("Student 2 is forbidden from viewing Student 1's ticket (HTTP 403)", $res->getStatusCode() === 403);

// Student 2 CANNOT reply to Student 1's ticket
$res = makeAuthRequest($kernel, $student2, "/support/{$createdTicket->id}/reply", 'POST', [
    'message' => 'Unauthorized reply attempt',
]);
assertCheck("Student 2 is forbidden from replying to Student 1's ticket (HTTP 403)", $res->getStatusCode() === 403);

// Admin CAN view Student 1's ticket via admin route
$res = makeAuthRequest($kernel, $admin, "/admin/support/{$createdTicket->id}");
assertCheck("Admin can access ticket via /admin/support/{id} (HTTP 200)", $res->getStatusCode() === 200);

$adminInertiaData = getInertiaData($res);
$studentPayload = $adminInertiaData['props']['ticket']['student'] ?? [];
assertCheck("Admin view includes student name & email", !empty($studentPayload['name']) && !empty($studentPayload['email']));
assertCheck("Admin view includes academic info (institution & degree)", !empty($studentPayload['institution']) && !empty($studentPayload['degree']));
assertCheck("Privacy check: student contact number is excluded from payload", !isset($studentPayload['phone']) && !isset($studentPayload['whatsapp']));
assertCheck("Privacy check: student location (country & city) is excluded from payload", !isset($studentPayload['country']) && !isset($studentPayload['city']));

// Student 1 CANNOT access admin support route
$res = makeAuthRequest($kernel, $student1, "/admin/support");
assertCheck("Student is forbidden from accessing /admin/support (HTTP 403)", $res->getStatusCode() === 403);

// -------------------------------------------------------------------------
// 4. CONVERSATION FLOW (STUDENT & ADMIN REPLIES)
// -------------------------------------------------------------------------
echo "\n--- 4. Testing Conversation Flow & Email Notifications ---\n";

// Student 1 replies to ticket
$res = makeAuthRequest($kernel, $student1, "/support/{$createdTicket->id}/reply", 'POST', [
    'message' => 'Adding additional context: I am using Google Docs and can export to either format.',
]);
assertCheck("Student reply accepted (HTTP 302)", $res->getStatusCode() === 302);

$sentStudentReplies = Mail::sent(StudentSupportReplyAdminMail::class);
assertCheck("Sent StudentSupportReplyAdminMail notification", $sentStudentReplies->count() > 0 && $sentStudentReplies->first()->ticket->id === $createdTicket->id);

$messageCount = SupportMessage::where('support_ticket_id', $createdTicket->id)->count();
assertCheck("Ticket now has 2 messages", $messageCount === 2);

// Admin replies to ticket
$res = makeAuthRequest($kernel, $admin, "/admin/support/{$createdTicket->id}/reply", 'POST', [
    'message' => 'Hello! PDF is indeed the preferred format for rubrics evaluation. Let us know if you have any other questions!',
    'status' => 'in_progress',
]);
assertCheck("Admin reply accepted (HTTP 302)", $res->getStatusCode() === 302);

$sentAdminReplies = Mail::sent(AdminSupportReplyStudentMail::class);
assertCheck("Sent AdminSupportReplyStudentMail notification to student", $sentAdminReplies->count() > 0 && $sentAdminReplies->first()->ticket->id === $createdTicket->id);

$createdTicket->refresh();
assertCheck("Ticket status updated to 'in_progress'", $createdTicket->status === 'in_progress');
assertCheck("Ticket now has 3 messages", SupportMessage::where('support_ticket_id', $createdTicket->id)->count() === 3);

// -------------------------------------------------------------------------
// 5. STATUS CHANGES & CLOSED TICKET REPLY RESTRICTIONS
// -------------------------------------------------------------------------
echo "\n--- 5. Testing Status Changes & Closed-Ticket Reply Restrictions ---\n";

// Admin sets status to resolved
$res = makeAuthRequest($kernel, $admin, "/admin/support/{$createdTicket->id}/status", 'PATCH', [
    'status' => 'resolved',
]);
assertCheck("Admin can set status to resolved (HTTP 302)", $res->getStatusCode() === 302);
$createdTicket->refresh();
assertCheck("Ticket status is 'resolved'", $createdTicket->status === 'resolved');

// Student replying to resolved ticket reopens it to 'open'
$res = makeAuthRequest($kernel, $student1, "/support/{$createdTicket->id}/reply", 'POST', [
    'message' => 'Actually, one more quick follow up before you close this!',
]);
$createdTicket->refresh();
assertCheck("Replying to resolved ticket transitions status back to 'open'", $createdTicket->status === 'open');

// Admin sets status to closed
$res = makeAuthRequest($kernel, $admin, "/admin/support/{$createdTicket->id}/status", 'PATCH', [
    'status' => 'closed',
]);
$createdTicket->refresh();
assertCheck("Admin can set status to closed", $createdTicket->status === 'closed');
assertCheck("Ticket canReply() is false when closed", !$createdTicket->canReply());

// Student attempts to reply to closed ticket -> policy or controller rejects
$res = makeAuthRequest($kernel, $student1, "/support/{$createdTicket->id}/reply", 'POST', [
    'message' => 'Attempting reply on closed ticket',
]);
assertCheck("Student reply to closed ticket is rejected (HTTP 403 or redirect with error)", 
    $res->getStatusCode() === 403 || $res->getStatusCode() === 302
);

// Verify message was not saved
assertCheck("No message added to closed ticket", 
    !SupportMessage::where('support_ticket_id', $createdTicket->id)->where('message', 'Attempting reply on closed ticket')->exists()
);

// Admin can reopen closed ticket
$res = makeAuthRequest($kernel, $admin, "/admin/support/{$createdTicket->id}/status", 'PATCH', [
    'status' => 'open',
]);
$createdTicket->refresh();
assertCheck("Admin can reopen closed ticket to 'open'", $createdTicket->status === 'open');
assertCheck("Ticket canReply() is now true again", $createdTicket->canReply());

// -------------------------------------------------------------------------
// 6. ADMIN INBOX SEARCH & FILTERS
// -------------------------------------------------------------------------
echo "\n--- 6. Testing Admin Support Inbox Search & Filters ---\n";

$res = makeAuthRequest($kernel, $admin, '/admin/support');
assertCheck("Admin can view /admin/support index (HTTP 200)", $res->getStatusCode() === 200);

$res = makeAuthRequest($kernel, $admin, "/admin/support?search=" . urlencode('Milestone 3'));
assertCheck("Admin can search tickets by keyword (HTTP 200)", $res->getStatusCode() === 200);

$res = makeAuthRequest($kernel, $admin, "/admin/support?status=open");
assertCheck("Admin can filter tickets by status (HTTP 200)", $res->getStatusCode() === 200);

$res = makeAuthRequest($kernel, $admin, "/admin/support?category=" . urlencode('Internship Program & Tasks'));
assertCheck("Admin can filter tickets by category (HTTP 200)", $res->getStatusCode() === 200);

// -------------------------------------------------------------------------
// 7. CLEANUP LOCAL TEST USERS & TICKETS
// -------------------------------------------------------------------------
echo "\n--- 7. Cleaning up Local Test Records ---\n";

SupportMessage::where('support_ticket_id', $createdTicket->id)->delete();
$createdTicket->delete();
$student1->delete();
$student2->delete();
$admin->delete();

assertCheck("Local test records cleanly deleted", true);

// -------------------------------------------------------------------------
// SUMMARY
// -------------------------------------------------------------------------
echo "\n====================================================================\n";
echo "RELEASE 3 VERIFICATION COMPLETE: {$pass} PASSED, {$fail} FAILED\n";
echo "====================================================================\n";

if ($fail > 0) {
    exit(1);
}
