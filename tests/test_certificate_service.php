<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Certificate;
use App\Services\CertificatePdfService;

$cert = new Certificate([
    'id' => 'cert_test123',
    'credential_id' => 'IP-2026-B8F2A1C9',
    'student_name' => 'Aayush Sharma',
    'program_title' => 'Full-Stack Software Development Internship',
    'discipline' => 'Computer Science & Engineering',
    'total_hours_completed' => 60,
    'issued_date' => now(),
    'instructor_name' => 'Prof. S. R. Adhikari',
    'instructor_title' => 'Chief Academic Evaluator',
    'verification_url' => 'https://interproven.in/verify/IP-2026-B8F2A1C9',
]);

$pdfContent = CertificatePdfService::generate($cert);

assert(strlen($pdfContent) > 3000, 'Certificate PDF must be generated with size > 3KB');
assert(str_starts_with($pdfContent, '%PDF'), 'Output must start with PDF header');
echo "Certificate PDF generation: SUCCESS (size: " . strlen($pdfContent) . " bytes)\n";
