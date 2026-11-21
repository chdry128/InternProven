<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Internship;
use App\Services\SyllabusPdfService;

$internship = Internship::with('tasks')->first();
if (!$internship) {
    echo "No internship found in local DB. Creating test instance...\n";
    $internship = new Internship([
        'title' => 'Executive Digital Marketing Internship',
        'discipline' => 'Marketing & Growth',
        'level' => 'intermediate',
        'academic_tier' => 'junior',
        'target_audience' => '+2 Management and Commerce Students',
        'estimated_duration' => '4 Weeks',
        'weekly_effort' => '5-7 Hours/Week',
        'description' => 'Hands-on experiential training in SEO, paid campaigns, analytics, and content strategy.',
        'final_project_title' => 'Comprehensive Omnichannel Launch Strategy',
    ]);
}

$pdf = SyllabusPdfService::generate($internship);
assert(strlen($pdf) > 2000, 'Syllabus PDF length must be > 2000 bytes');
assert(str_starts_with($pdf, '%PDF'), 'Syllabus must be valid PDF');

echo "Syllabus PDF generation test: SUCCESS (length: " . strlen($pdf) . " bytes)\n";

// Test HTTP request through Laravel router
$request = Illuminate\Http\Request::create('/internships/' . ($internship->slug ?: $internship->id) . '/syllabus', 'GET');
$response = $app->handle($request);

if ($response->getStatusCode() !== 200) {
    echo "ERROR " . $response->getStatusCode() . ":\n";
    if (isset($response->exception)) {
        echo $response->exception->getMessage() . "\n" . $response->exception->getTraceAsString() . "\n";
    } else {
        echo substr($response->getContent(), 0, 1000) . "\n";
    }
}

assert($response->getStatusCode() === 200, "Route must return HTTP 200, got: " . $response->getStatusCode());
assert(str_contains($response->headers->get('Content-Type'), 'application/pdf'), "Content-Type must be application/pdf");
assert(str_contains($response->headers->get('Content-Disposition'), 'attachment'), "Content-Disposition must be attachment");

echo "Syllabus Route HTTP test: SUCCESS (HTTP 200, Content-Type: application/pdf)\n";
echo "ALL SYLLABUS TESTS PASSED!\n";
