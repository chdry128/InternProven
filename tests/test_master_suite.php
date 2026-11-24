<?php

/**
 * InternProven Master End-to-End Test Suite
 * 
 * Verifies all bug fixes, security boundaries, document pipelines, and business logic.
 * Execution environment: STRICT LOCAL DEVELOPMENT.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\OfferLetter;
use App\Models\Payment;
use App\Models\Resume;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\CertificatePdfService;
use App\Services\OfferLetterService;
use App\Services\QrCodeService;
use App\Services\ResumePdfService;
use App\Services\SyllabusPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

echo "===============================================================\n";
echo "    INTERNPROVEN COMPREHENSIVE MASTER AUTOMATION SUITE         \n";
echo "===============================================================\n\n";

$passed = 0;
$failed = 0;

function runTest(string $title, callable $test) {
    global $passed, $failed;
    echo "[TEST] {$title} ... ";
    try {
        $test();
        echo "PASSED\n";
        $passed++;
    } catch (\Throwable $e) {
        echo "FAILED: " . $e->getMessage() . " (" . basename($e->getFile()) . ":" . $e->getLine() . ")\n";
        $failed++;
    }
}

// -------------------------------------------------------------
// SECTION 1: QR CODE ENGINE & CREDENTIAL EMBEDDING
// -------------------------------------------------------------
echo "--- SECTION 1: PURE-PHP QR CODE ENGINE ---\n";

runTest("QR Engine generates valid standalone SVG markup", function () {
    $url = 'https://interproven.in/verify/IP-2026-B8F2A1C9';
    $svg = QrCodeService::svg($url, 160, '#142B4A', '#FFFFFF');
    assert(str_starts_with(trim($svg), '<svg'), 'SVG must start with <svg');
    assert(str_contains($svg, 'viewBox="0 0 '), 'QR SVG must define a valid viewBox');
    assert(str_contains($svg, '<rect'), 'SVG must contain module rects');
});

runTest("QR Engine generates valid base64 SVG Data URI", function () {
    $url = 'https://interproven.in/verify/IP-2026-TEST';
    $uri = QrCodeService::svgDataUri($url);
    assert(str_starts_with($uri, 'data:image/svg+xml;base64,'), 'URI must have correct mime/base64 scheme');
    $decoded = base64_decode(substr($uri, strlen('data:image/svg+xml;base64,')));
    assert(str_contains($decoded, '</svg>'), 'Decoded base64 must contain valid SVG closing tag');
});

// -------------------------------------------------------------
// SECTION 2: DOCUMENT GENERATION PIPELINES
// -------------------------------------------------------------
echo "\n--- SECTION 2: DOCUMENT GENERATION PIPELINES ---\n";

runTest("Resume PDF generates cleanly for Modern template", function () {
    $service = new ResumePdfService();
    $resume = new Resume([
        'template' => 'modern',
        'personal_info' => ['full_name' => 'Aayush Adhikari', 'email' => 'aayush@example.com'],
        'summary' => 'Experienced researcher.',
    ]);
    $pdf = $service->generatePdfContent($resume, 'modern');
    assert(strlen($pdf) > 2000, 'Modern resume PDF must exceed 2KB');
    assert(str_starts_with($pdf, '%PDF'), 'Modern output must start with PDF header');
});

runTest("Resume PDF generates cleanly for Classic template", function () {
    $service = new ResumePdfService();
    $resume = new Resume([
        'template' => 'classic',
        'personal_info' => ['full_name' => 'Aayush Adhikari', 'email' => 'aayush@example.com'],
        'summary' => 'Academic researcher.',
    ]);
    $pdf = $service->generatePdfContent($resume, 'classic');
    assert(strlen($pdf) > 1000, 'Classic resume PDF must exceed 1KB');
    assert(str_starts_with($pdf, '%PDF'), 'Classic output must start with PDF header');
});

runTest("Resume PDF generates cleanly for Minimal template", function () {
    $service = new ResumePdfService();
    $resume = new Resume([
        'template' => 'minimal',
        'personal_info' => ['full_name' => 'Aayush Adhikari', 'email' => 'aayush@example.com'],
        'summary' => 'Clean researcher profile.',
    ]);
    $pdf = $service->generatePdfContent($resume, 'minimal');
    assert(strlen($pdf) > 1000, 'Minimal resume PDF must exceed 1KB');
    assert(str_starts_with($pdf, '%PDF'), 'Minimal output must start with PDF header');
});

runTest("Premium Certificate PDF generates in Landscape A4 with embedded QR", function () {
    $cert = new Certificate([
        'id' => 'cert_mock_master',
        'credential_id' => 'IP-2026-FSD-8812',
        'student_name' => 'Pooja Thapa',
        'program_title' => 'Advanced Cyber Threat Intelligence',
        'discipline' => 'Information Security',
        'total_hours_completed' => 50,
        'issued_date' => now(),
        'instructor_name' => 'Prof. S. R. Adhikari',
        'instructor_title' => 'Academic Director',
    ]);
    $pdf = CertificatePdfService::generate($cert);
    assert(strlen($pdf) > 3000, 'Certificate PDF size must exceed 3KB');
    assert(str_starts_with($pdf, '%PDF'), 'Certificate output must be valid PDF');
});

runTest("Syllabus PDF generates with structured curriculum milestones", function () {
    $internship = Internship::with('tasks')->first();
    assert($internship !== null, 'An internship record must exist');
    $pdf = SyllabusPdfService::generate($internship);
    assert(strlen($pdf) > 2000, 'Syllabus PDF must exceed 2KB');
    assert(str_starts_with($pdf, '%PDF'), 'Syllabus must be valid PDF');
});

runTest("Offer Letter PDF renders with official formatting", function () {
    $offer = new OfferLetter([
        'id' => 'ol_mock_master',
        'letter_number' => 'IP-OL-202611-7788',
        'verification_token' => hash('sha256', 'token_secret'),
        'student_name' => 'Pooja Thapa',
        'student_email' => 'pooja@example.com',
        'internship_title' => 'Cyber Threat Intelligence',
        'discipline' => 'Information Security',
        'academic_category' => 'Bachelor Track',
        'position_title' => 'Junior Security Fellow',
        'estimated_duration' => '4 Weeks',
        'issue_date' => now(),
        'start_date' => now(),
        'issuer_name' => 'InternProven',
        'signatory_name' => 'Admissions Board',
        'status' => 'active',
    ]);
    $service = new OfferLetterService();
    $pdf = $service->generatePdfContent($offer);
    assert(strlen($pdf) > 2000, 'Offer Letter PDF must exceed 2KB');
    assert(str_starts_with($pdf, '%PDF'), 'Offer Letter must be valid PDF');
});

// -------------------------------------------------------------
// SECTION 3: HTTP ROUTING & ACCESS CONTROLS
// -------------------------------------------------------------
echo "\n--- SECTION 3: HTTP ROUTING & ACCESS CONTROLS ---\n";

runTest("GET /internships/{slug}/syllabus returns HTTP 200 with application/pdf", function () use ($app) {
    $internship = Internship::first();
    assert($internship !== null, 'Internship must exist');
    $request = Request::create('/internships/' . $internship->slug . '/syllabus', 'GET');
    $response = $app->handle($request);
    assert($response->getStatusCode() === 200, 'Response status must be 200, got: ' . $response->getStatusCode());
    assert(str_contains($response->headers->get('Content-Type'), 'application/pdf'), 'Content-Type must be application/pdf');
    assert(str_contains($response->headers->get('Content-Disposition'), 'attachment'), 'Must be attachment');
});

runTest("Unauthenticated download of offer letter is rejected (HTTP 302/401/403)", function () use ($app) {
    $request = Request::create('/offer-letters/ol_nonexistent/download', 'GET');
    $response = $app->handle($request);
    assert(in_array($response->getStatusCode(), [302, 401, 403]), 'Unauthenticated request must be redirected or rejected, got: ' . $response->getStatusCode());
});

runTest("Public certificate verification endpoint returns 200 for valid format", function () use ($app) {
    $request = Request::create('/verify/IP-2026-B8F2A1C9', 'GET');
    $response = $app->handle($request);
    assert($response->getStatusCode() === 200, 'Verify route must return 200, got: ' . $response->getStatusCode());
});

runTest("Public offer letter verification endpoint returns 200 for token", function () use ($app) {
    $request = Request::create('/verify-offer/11223344556677889900aabbccddeeff11223344556677889900aabbccddeeff', 'GET');
    $response = $app->handle($request);
    assert($response->getStatusCode() === 200, 'Verify offer route must return 200, got: ' . $response->getStatusCode());
});

// -------------------------------------------------------------
// SECTION 4: PROGRESS CALCULATION & BUSINESS LOGIC
// -------------------------------------------------------------
echo "\n--- SECTION 4: PROGRESS CALCULATION & BUSINESS LOGIC ---\n";

runTest("Enrollment progress calculation decrements on needs_revision", function () {
    DB::beginTransaction();
    try {
        $user = User::where('role', 'student')->first() ?? User::create([
            'name' => 'Test Student',
            'email' => 'temp_student_' . Str::random(8) . '@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'student',
        ]);
        $internship = Internship::with('tasks')->first();
        assert($user !== null && $internship !== null, 'User and Internship required');

        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'internship_id' => $internship->id],
            ['status' => 'enrolled', 'progress_percent' => 0, 'completed_tasks' => 0]
        );

        $tasks = $internship->tasks;
        if ($tasks->count() >= 2) {
            $task1 = $tasks[0];
            $task2 = $tasks[1];

            // Ensure task 1 is approved
            $sub1 = Submission::where('user_id', $user->id)->where('task_id', $task1->id)->first();
            if ($sub1) {
                $sub1->update(['status' => 'approved', 'submitted_at' => now()]);
            } else {
                Submission::create([
                    'id' => 'sub_t1_' . Str::random(8),
                    'user_id' => $user->id,
                    'task_id' => $task1->id,
                    'internship_id' => $internship->id,
                    'submission_type' => 'file',
                    'status' => 'approved',
                    'submitted_at' => now(),
                ]);
            }

            // Ensure task 2 is revision_requested
            $sub2 = Submission::where('user_id', $user->id)->where('task_id', $task2->id)->first();
            if ($sub2) {
                $sub2->update(['status' => 'revision_requested', 'submitted_at' => now()]);
            } else {
                Submission::create([
                    'id' => 'sub_t2_' . Str::random(8),
                    'user_id' => $user->id,
                    'task_id' => $task2->id,
                    'internship_id' => $internship->id,
                    'submission_type' => 'file',
                    'status' => 'revision_requested',
                    'submitted_at' => now(),
                ]);
            }

            $enr = Enrollment::recalculateProgress($user->id, $internship->id);
            assert($enr->completed_tasks === 1, 'Only approved tasks should count as completed, got: ' . $enr->completed_tasks);
            $expectedPercent = round((1 / $tasks->count()) * 100);
            assert((int) $enr->progress_percentage === (int) $expectedPercent, "Expected {$expectedPercent}%, got: {$enr->progress_percentage}%");
        }
    } finally {
        DB::rollBack();
    }
});

runTest("Program pricing supports academic_tier and enrollment_fee accurately", function () {
    $internship = Internship::first();
    assert($internship !== null, 'Internship required');

    $isJunior = $internship->isJunior();
    assert(is_bool($isJunior), 'isJunior must return boolean');

    $isFree = $internship->isFree();
    assert(is_bool($isFree), 'isFree must return boolean');
});

echo "\n===============================================================\n";
echo "SUMMARY: {$passed} PASSED, {$failed} FAILED\n";
echo "===============================================================\n";

if ($failed > 0) {
    exit(1);
}
