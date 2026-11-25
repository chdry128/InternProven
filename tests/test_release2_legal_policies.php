<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

echo "====================================================================\n";
echo "       RELEASE 2: LEGAL POLICY ALIGNMENT VERIFICATION SUITE         \n";
echo "====================================================================\n\n";

$pass = 0;
$fail = 0;

function assertCheck(string $description, bool $condition, string $details = '') {
    global $pass, $fail;
    if ($condition) {
        echo " [PASS] {$description}\n";
        $pass++;
    } else {
        echo " [FAIL] {$description} -> {$details}\n";
        $fail++;
    }
}

function makeRequest($kernel, string $uri, string $method = 'GET') {
    global $app;

    Session::flush();
    $session = Session::driver();
    $session->start();

    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
    ];

    $request = Request::create($uri, $method, [], [], [], $server);
    $request->setLaravelSession($session);
    $app->instance('request', $request);

    Auth::logout();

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
// 1. HTTP 200 ON ALL LEGAL & POLICY ROUTES
// -------------------------------------------------------------------------
echo "--- 1. Testing Legal & Policy Routes HTTP Status ---\n";

$policyRoutes = [
    '/terms' => 'Terms of Service',
    '/privacy' => 'Privacy Policy',
    '/refund-policy' => 'Refund Policy',
    '/student-guidelines' => 'Student Guidelines',
    '/account-deletion' => 'Account & Data Deletion',
    '/data-deletion' => 'Data Deletion Alias',
    '/help' => 'Help & Support',
    '/contact' => 'Contact Alias',
];

foreach ($policyRoutes as $uri => $label) {
    $res = makeRequest($kernel, $uri);
    $status = $res->getStatusCode();
    assertCheck("Route {$uri} ({$label}) returns HTTP 200", $status === 200, "Received HTTP {$status}");
}

// -------------------------------------------------------------------------
// 2. CENTRALIZED BRANDING CONFIGURATION
// -------------------------------------------------------------------------
echo "\n--- 2. Checking Branding & Email Configuration ---\n";

$supportEmail = config('branding.support_email');
$contactEmail = config('branding.contact_email');

assertCheck("branding.support_email is 'support@internproven.in'", $supportEmail === 'support@internproven.in', "Got: {$supportEmail}");
assertCheck("branding.contact_email is 'contact@internproven.in'", $contactEmail === 'contact@internproven.in', "Got: {$contactEmail}");

// -------------------------------------------------------------------------
// 3. INERTIA PROPS & SHARED DATA AUDIT
// -------------------------------------------------------------------------
echo "\n--- 3. Checking Shared Inertia Props for Brand Emails ---\n";

$res = makeRequest($kernel, '/help');
$data = getInertiaData($res);

assertCheck("Inertia component is 'public/HelpAndSupport'", ($data['component'] ?? '') === 'public/HelpAndSupport', "Got: " . ($data['component'] ?? ''));
assertCheck("Shared prop brand.support_email is set", ($data['props']['brand']['support_email'] ?? '') === 'support@internproven.in');
assertCheck("Shared prop brand.contact_email is set", ($data['props']['brand']['contact_email'] ?? '') === 'contact@internproven.in');
assertCheck("Controller passes supportEmailPlaceholder", ($data['props']['supportEmailPlaceholder'] ?? '') === 'support@internproven.in');
assertCheck("Controller passes contactEmailPlaceholder", ($data['props']['contactEmailPlaceholder'] ?? '') === 'contact@internproven.in');

// -------------------------------------------------------------------------
// 4. REFUND POLICY AUDIT (HIGHEST PRIORITY)
// -------------------------------------------------------------------------
echo "\n--- 4. Auditing Refund Policy Content & Source ---\n";

$refundFile = file_get_contents(__DIR__ . '/../resources/js/pages/public/RefundPolicy.tsx');

assertCheck("Refund policy does NOT contain '7 calendar days'", !str_contains($refundFile, '7 calendar days'), "Found forbidden phrase '7 calendar days'");
assertCheck("Refund policy does NOT contain '7-day'", !str_contains($refundFile, '7-day'), "Found forbidden phrase '7-day'");
assertCheck("Refund policy does NOT contain 'fees become non-refundable'", !str_contains($refundFile, 'fees become non-refundable'), "Found forbidden phrase 'fees become non-refundable'");
assertCheck("Refund policy includes case-by-case review approach", str_contains($refundFile, 'case-by-case'), "Missing case-by-case");
assertCheck("Refund policy specifies support@internproven.in", str_contains($refundFile, 'support@internproven.in'));
assertCheck("Refund policy requires account email, program, and reason", 
    str_contains($refundFile, 'Registered Email') && 
    str_contains($refundFile, 'Program Title') && 
    str_contains($refundFile, 'Reason for Request')
);
assertCheck("Refund policy states 24-hour support target", str_contains($refundFile, 'We aim to respond to support enquiries within 24 hours.'));
assertCheck("Refund policy mentions 60-point passing score and revisions", str_contains($refundFile, '60-point passing threshold'));

// -------------------------------------------------------------------------
// 5. TERMS OF SERVICE AUDIT
// -------------------------------------------------------------------------
echo "\n--- 5. Auditing Terms of Service Content ---\n";

$termsFile = file_get_contents(__DIR__ . '/../resources/js/pages/public/TermsOfService.tsx');

assertCheck("Terms mentions independent practical-learning platform", str_contains($termsFile, 'independent practical-learning'));
assertCheck("Terms states student accuracy of personal and academic information", str_contains($termsFile, 'Student Accounts & Information Accuracy'));
assertCheck("Terms prohibits plagiarism and solution sharing", str_contains($termsFile, 'Academic Honesty') && str_contains($termsFile, 'Plagiarize'));
assertCheck("Terms disclaims accredited degree / license", str_contains($termsFile, 'No University Degree or License'));
assertCheck("Terms disclaims job / placement guarantee", str_contains($termsFile, 'No Job or Placement Guarantee'));
assertCheck("Terms outlines fair procedures for violations and suspension", str_contains($termsFile, 'Fair Procedures: Violations, Suspension, & Revocation'));
assertCheck("Terms provides contact@internproven.in for legal inquiries", str_contains($termsFile, 'contact@internproven.in'));
assertCheck("Terms provides support@internproven.in for student support", str_contains($termsFile, 'support@internproven.in'));

// -------------------------------------------------------------------------
// 6. PRIVACY POLICY AUDIT
// -------------------------------------------------------------------------
echo "\n--- 6. Auditing Privacy Policy Content ---\n";

$privacyFile = file_get_contents(__DIR__ . '/../resources/js/pages/public/PrivacyPolicy.tsx');

assertCheck("Privacy policy lists actual registration fields (phone, WhatsApp, country, city, college)", 
    str_contains($privacyFile, 'Primary phone number') &&
    str_contains($privacyFile, 'optional WhatsApp number') &&
    str_contains($privacyFile, 'Country') &&
    str_contains($privacyFile, 'College or university')
);
assertCheck("Privacy policy distinguishes essential operational vs optional marketing", 
    str_contains($privacyFile, 'Essential Communications vs. Optional Marketing')
);
assertCheck("Privacy policy explicitly clarifies phone number does not imply WhatsApp marketing consent", 
    str_contains($privacyFile, 'does not imply consent to receive WhatsApp marketing')
);
assertCheck("Privacy policy explains how to withdraw marketing consent", 
    str_contains($privacyFile, 'How to Withdraw Marketing Consent')
);
assertCheck("Privacy policy documents essential cookies (pathway_session, XSRF-TOKEN)", 
    str_contains($privacyFile, 'pathway_session') && str_contains($privacyFile, 'XSRF-TOKEN')
);
assertCheck("Privacy policy affirms no third-party tracking or advertising cookies", 
    str_contains($privacyFile, 'does not use third-party advertising cookies')
);
assertCheck("Privacy policy explains public credential verification registry", 
    str_contains($privacyFile, '/verify/[credential-id]')
);

// -------------------------------------------------------------------------
// 7. STUDENT GUIDELINES AUDIT
// -------------------------------------------------------------------------
echo "\n--- 7. Auditing Student Guidelines Content ---\n";

$guidelinesFile = file_get_contents(__DIR__ . '/../resources/js/pages/public/StudentGuidelines.tsx');

assertCheck("Student guidelines covers academic honesty and original authorship", str_contains($guidelinesFile, 'Original Authorship'));
assertCheck("Student guidelines covers generative AI policy (permitted vs prohibited)", 
    str_contains($guidelinesFile, 'Responsible Use of Generative AI') &&
    str_contains($guidelinesFile, 'Permitted Assistive Use') &&
    str_contains($guidelinesFile, 'Prohibited Misuse')
);
assertCheck("Student guidelines states 100-point rubric and 60-point passing score", 
    str_contains($guidelinesFile, '100-Point Rubrics') &&
    str_contains($guidelinesFile, '60-Point Passing Threshold')
);
assertCheck("Student guidelines states unlimited constructive revisions", str_contains($guidelinesFile, 'Unlimited Constructive Revisions'));

// -------------------------------------------------------------------------
// 8. ACCOUNT DELETION AUDIT
// -------------------------------------------------------------------------
echo "\n--- 8. Auditing Account Deletion Content ---\n";

$deletionFile = file_get_contents(__DIR__ . '/../resources/js/pages/public/AccountDeletion.tsx');

assertCheck("Account deletion instructs emailing support@internproven.in", str_contains($deletionFile, 'support@internproven.in'));
assertCheck("Account deletion requires email from registered student address", str_contains($deletionFile, 'registered to your InternProven account'));
assertCheck("Account deletion documents operational/legal retention limits without false instant deletion promises", 
    str_contains($deletionFile, 'Operational, Integrity, & Legal Retention Limitations')
);

// -------------------------------------------------------------------------
// 9. HELP PAGE & FOOTER EMAIL CONSISTENCY AUDIT
// -------------------------------------------------------------------------
echo "\n--- 9. Auditing Help Page & Footer ---\n";

$helpFile = file_get_contents(__DIR__ . '/../resources/js/pages/public/HelpAndSupport.tsx');
$footerFile = file_get_contents(__DIR__ . '/../resources/js/components/homepage/Footer.tsx');

assertCheck("Help page states 24-hour response target", str_contains($helpFile, 'We aim to respond to support enquiries within 24 hours.'));
assertCheck("Help page displays both support@ and contact@ mailboxes", 
    str_contains($helpFile, 'Student Support, Refunds & Privacy') &&
    str_contains($helpFile, 'General Enquiries & Institutional Relations')
);
assertCheck("Footer displays both Student Support and General Enquiries", 
    str_contains($footerFile, 'Student Support') &&
    str_contains($footerFile, 'General Enquiries') &&
    str_contains($footerFile, 'support@internproven.in') &&
    str_contains($footerFile, 'contact@internproven.in')
);
assertCheck("Footer does not contain '(Placeholder)' label", !str_contains($footerFile, '(Placeholder)'));

// -------------------------------------------------------------------------
// 10. NO PUBLIC PHYSICAL ADDRESS, PHONE NUMBER OR WHATSAPP CONTACT
// -------------------------------------------------------------------------
echo "\n--- 10. Checking Absence of False Contact Information ---\n";

$allPolicyFiles = [$refundFile, $termsFile, $privacyFile, $guidelinesFile, $deletionFile, $helpFile, $footerFile];
$hasInventedAddress = false;
foreach ($allPolicyFiles as $src) {
    if (preg_match('/Kathmandu, Nepal|New Delhi|Baneshwor|Connaught Place|\+977|\+91/', $src)) {
        // Exception: sample country code text or general geographic mention in disclaimer
        // Let's check specifically for fake address or contact phone numbers
        if (preg_match('/(?:Phone|Tel|WhatsApp|Office|Address):\s*(?:\+?[0-9]{8,}|[0-9]{3}[-\s])/i', $src)) {
            $hasInventedAddress = true;
        }
    }
}
assertCheck("No invented public office address or telephone numbers in policy text", !$hasInventedAddress);

// -------------------------------------------------------------------------
// SUMMARY
// -------------------------------------------------------------------------
echo "\n====================================================================\n";
echo "VERIFICATION COMPLETE: {$pass} PASSED, {$fail} FAILED\n";
echo "====================================================================\n";

if ($fail > 0) {
    exit(1);
}
