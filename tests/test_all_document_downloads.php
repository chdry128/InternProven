<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Certificate;
use App\Models\Internship;
use App\Models\OfferLetter;
use App\Models\Resume;
use App\Services\CertificatePdfService;
use App\Services\OfferLetterService;
use App\Services\ResumePdfService;
use App\Services\SyllabusPdfService;

echo "=== INTERNPROVEN DOCUMENT PIPELINE AUDIT ===\n\n";

// 1. Resume PDFs: Modern, Classic, Minimal
echo "1. Testing Resume PDF Templates...\n";
$resumeService = new ResumePdfService();
$mockResume = new Resume([
    'id' => 'res_audit_test',
    'user_id' => 1,
    'template' => 'modern',
    'summary' => 'Ambitious computer science researcher with practical experience in full-stack cloud systems, distributed data processing, and microservice architecture.',
    'personal_info' => [
        'full_name' => 'Bikash Adhikari',
        'summary_headline' => 'Junior Full-Stack Engineer & Research Fellow',
        'email' => 'bikash@example.com',
        'phone' => '+977 9801234567',
        'location' => 'Kathmandu, Nepal',
        'linkedin' => 'https://linkedin.com/in/bikash-adhikari',
        'github' => 'https://github.com/bikash-dev',
    ],
    'education' => [
        [
            'institution' => 'Tribhuvan University - Institute of Engineering',
            'degree' => 'Bachelor of Engineering',
            'field' => 'Computer Engineering',
            'start_date' => 'Nov 2022',
            'end_date' => 'Present',
            'description' => 'Coursework in Data Structures, Algorithms, Distributed Computing.',
        ],
    ],
    'experience' => [
        [
            'company' => 'InternProven Fellowship',
            'position' => 'Practical Trainee',
            'start_date' => 'Sep 2026',
            'end_date' => 'Oct 2026',
            'current' => false,
            'description' => 'Architected scalable RESTful APIs in Laravel 12 and built responsive frontend dashboards in React 19.',
        ],
    ],
    'skills' => [
        ['category' => 'Languages', 'name' => 'PHP, TypeScript, Python, SQL'],
        ['category' => 'Frameworks', 'name' => 'Laravel, React, Tailwind CSS, Inertia.js'],
        ['category' => 'Tools & Cloud', 'name' => 'Git, Docker, MySQL, Linux'],
    ],
    'projects' => [
        [
            'title' => 'Decentralized Credential Verification System',
            'date' => 'Oct 2026',
            'technologies' => ['PHP', 'React', 'SVG QR', 'Dompdf'],
            'description' => 'Constructed high-speed credential validation with instant QR code scanning.',
            'url' => 'https://github.com/bikash-dev/credential-verifier',
        ],
    ],
    'certifications' => [
        [
            'name' => 'Full-Stack Software Development Specialist',
            'issuer' => 'InternProven',
            'credential_id' => 'IP-2026-FSD-98214',
            'date' => 'Nov 2026',
        ],
    ],
]);

foreach (['modern', 'classic', 'minimal'] as $tpl) {
    $pdf = $resumeService->generatePdfContent($mockResume, $tpl);
    assert(strlen($pdf) > 1000, "Resume template '{$tpl}' failed generation");
    assert(str_starts_with($pdf, '%PDF'), "Resume template '{$tpl}' did not output valid PDF");
    echo "  - Template '{$tpl}': OK (size: " . strlen($pdf) . " bytes)\n";
}

// 2. Certificate PDF with Vector QR Code
echo "\n2. Testing Premium Certificate PDF with Embedded QR Code...\n";
$mockCert = new Certificate([
    'id' => 'cert_test_aud',
    'credential_id' => 'IP-2026-B8F2A1C9',
    'student_name' => 'Bikash Adhikari',
    'program_title' => 'Full-Stack Software Development Internship',
    'discipline' => 'Computer Science & Engineering',
    'total_hours_completed' => 60,
    'issued_date' => now(),
    'instructor_name' => 'Prof. S. R. Adhikari',
    'instructor_title' => 'Chief Academic Evaluator & Board Lead',
    'verification_url' => 'https://interproven.in/verify/IP-2026-B8F2A1C9',
]);

$certPdf = CertificatePdfService::generate($mockCert);
assert(strlen($certPdf) > 3000, 'Certificate PDF size must exceed 3KB');
assert(str_starts_with($certPdf, '%PDF'), 'Certificate must be valid PDF');
echo "  - Certificate PDF: OK (size: " . strlen($certPdf) . " bytes)\n";

// 3. Syllabus PDF
echo "\n3. Testing Syllabus PDF Pipeline...\n";
$internship = Internship::with('tasks')->first();
$syllabusPdf = SyllabusPdfService::generate($internship);
assert(strlen($syllabusPdf) > 2000, 'Syllabus PDF size must exceed 2KB');
assert(str_starts_with($syllabusPdf, '%PDF'), 'Syllabus must be valid PDF');
echo "  - Syllabus PDF: OK (size: " . strlen($syllabusPdf) . " bytes)\n";

// 4. Offer Letter PDF
echo "\n4. Testing Offer Letter PDF Pipeline...\n";
$mockOffer = new OfferLetter([
    'id' => 'ol_test_aud',
    'letter_number' => 'IP-OL-202611-9988',
    'verification_token' => hash('sha256', 'mock_token_secret_123'),
    'student_name' => 'Bikash Adhikari',
    'student_email' => 'bikash@example.com',
    'internship_title' => 'Full-Stack Software Development Internship',
    'discipline' => 'Computer Science & Engineering',
    'academic_category' => 'Bachelor Program',
    'position_title' => 'Practical Intern & Research Trainee',
    'estimated_duration' => '4 Weeks',
    'weekly_effort' => '5-8 Hours/Week',
    'issue_date' => now(),
    'start_date' => now(),
    'expected_completion_date' => now()->addWeeks(4),
    'issuer_name' => 'InternProven',
    'signatory_name' => 'Admissions & Academic Board',
    'signatory_designation' => 'Program Coordinator',
    'status' => 'active',
]);

$offerService = new OfferLetterService();
$offerPdf = $offerService->generatePdfContent($mockOffer);
assert(strlen($offerPdf) > 2000, 'Offer Letter PDF size must exceed 2KB');
assert(str_starts_with($offerPdf, '%PDF'), 'Offer Letter must be valid PDF');
echo "  - Offer Letter PDF: OK (size: " . strlen($offerPdf) . " bytes)\n";

echo "\n>>> ALL 4 DOCUMENT PIPELINES FULLY OPERATIONAL AND VERIFIED! <<<\n";
