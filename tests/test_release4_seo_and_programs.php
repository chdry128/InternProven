<?php

namespace Tests;

require __DIR__ . '/../vendor/autoload.php';

use App\Models\Internship;
use App\Models\User;
use App\Services\ProgramContentService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Cache;

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$passed = 0;
$failed = 0;

function assertCondition(bool $cond, string $message) {
    global $passed, $failed;
    if ($cond) {
        echo "  [PASS] {$message}\n";
        $passed++;
    } else {
        echo "  [FAIL] {$message}\n";
        $failed++;
    }
}

echo "====================================================================\n";
echo "InternProven — Release 4: SEO & Program Content Verification Suite\n";
echo "====================================================================\n\n";

// -----------------------------------------------------------------
// 1. Program Content Service & Descriptions for all 12 Programs
// -----------------------------------------------------------------
echo "1. Checking ProgramContentService for all 12 programs...\n";
$publishedPrograms = Internship::where('status', 'published')->orderBy('id')->get();
assertCondition($publishedPrograms->count() === 12, "Found exactly 12 published programs in database (got {$publishedPrograms->count()})");

$seenDescriptions = [];
$seenTitles = [];

foreach ($publishedPrograms as $p) {
    $enriched = ProgramContentService::enrich($p);
    $courseSchema = ProgramContentService::generateCourseSchema($p);

    assertCondition(!empty($enriched['tagline']), "Program '{$p->slug}' has a distinct tagline");
    assertCondition(!empty($enriched['overview']) && strlen($enriched['overview']) > 100, "Program '{$p->slug}' has an authentic overview (>100 chars)");
    assertCondition(!empty($enriched['practicalSkills']) && count($enriched['practicalSkills']) >= 5, "Program '{$p->slug}' has practical competencies (count: " . count($enriched['practicalSkills']) . ")");
    assertCondition(!empty($enriched['simulatedScenario']), "Program '{$p->slug}' specifies a simulated business scenario");
    assertCondition($enriched['passingScore'] === 60, "Program '{$p->slug}' specifies 60-point passing score");
    assertCondition(!empty($enriched['academicTierLabel']), "Program '{$p->slug}' specifies academic tier label");

    // Check schema
    assertCondition($courseSchema['@type'] === 'Course', "Program '{$p->slug}' course schema @type is 'Course'");
    assertCondition(!empty($courseSchema['name']), "Program '{$p->slug}' schema has valid name");
    assertCondition(!empty($courseSchema['description']), "Program '{$p->slug}' schema has valid description");
    assertCondition($courseSchema['provider']['name'] === 'InternProven', "Program '{$p->slug}' schema provider is InternProven");

    // Uniqueness
    assertCondition(!in_array($enriched['tagline'], $seenDescriptions), "Program '{$p->slug}' has unique tagline");
    $seenDescriptions[] = $enriched['tagline'];
    $seenTitles[] = $p->title;
}

// -----------------------------------------------------------------
// 2. Public Catalog Route & Response (/programs)
// -----------------------------------------------------------------
echo "\n2. Testing Public Catalog (/programs)...\n";
$request = \Illuminate\Http\Request::create('/programs', 'GET');
$controller = new \App\Http\Controllers\Public\PublicPageController();
$inertiaResponse = $controller->programs($request);
$httpResponse = $inertiaResponse->toResponse($request);
assertCondition($httpResponse->getStatusCode() === 200, "GET /programs returns HTTP 200");

$pageData = $httpResponse->original->getData()['page']['props'] ?? [];
assertCondition(!empty($pageData['programs']), "GET /programs passes programs prop to Inertia view");
assertCondition(count($pageData['programs']) === 12, "GET /programs contains all 12 programs (got " . count($pageData['programs'] ?? []) . ")");
assertCondition(!empty($pageData['seo']), "GET /programs contains SEO metadata");
assertCondition($pageData['seo']['canonical'] === 'https://internproven.in/programs', "GET /programs canonical URL is correct");
assertCondition(str_contains($pageData['seo']['title'], 'InternProven'), "GET /programs title contains brand name");

// -----------------------------------------------------------------
// 3. Public Program Detail Routes (/internships/{slug})
// -----------------------------------------------------------------
echo "\n3. Testing all 12 Public Program Detail Pages (/internships/{slug})...\n";
$internshipCtrl = new \App\Http\Controllers\Student\InternshipController();

foreach ($publishedPrograms as $p) {
    $req = \Illuminate\Http\Request::create("/internships/{$p->slug}", 'GET');
    $res = $internshipCtrl->show($req, $p->slug);
    $httpRes = $res->toResponse($req);
    assertCondition($httpRes->getStatusCode() === 200, "GET /internships/{$p->slug} returns HTTP 200");

    $data = $httpRes->original->getData()['page']['props'] ?? [];
    assertCondition($data['userState'] === 'guest', "GET /internships/{$p->slug} defaults to guest userState for unauthenticated visitors");
    assertCondition(!empty($data['seo']), "GET /internships/{$p->slug} contains SEO metadata");
    assertCondition($data['seo']['canonical'] === "https://internproven.in/internships/{$p->slug}", "GET /internships/{$p->slug} has accurate canonical URL");
    assertCondition(!empty($data['schemaJson']), "GET /internships/{$p->slug} has Schema.org Course JSON-LD");
    assertCondition($data['schemaJson']['@type'] === 'Course', "GET /internships/{$p->slug} JSON-LD has @type Course");
    assertCondition(!empty($data['tasks']) || !empty($data['taskTitles']), "GET /internships/{$p->slug} provides task outlines");
}

// -----------------------------------------------------------------
// 4. Robots.txt Compliance & Static Sync
// -----------------------------------------------------------------
echo "\n4. Testing Robots.txt...\n";
$seoCtrl = new \App\Http\Controllers\Public\SeoController();
$robotsRes = $seoCtrl->robots();
$robotsContent = $robotsRes->getContent();

assertCondition($robotsRes->getStatusCode() === 200, "GET /robots.txt returns HTTP 200");
assertCondition(str_contains($robotsContent, 'Allow: /programs'), "robots.txt includes 'Allow: /programs'");
assertCondition(str_contains($robotsContent, 'Allow: /internships/'), "robots.txt includes 'Allow: /internships/'");
assertCondition(str_contains($robotsContent, 'Disallow: /admin/'), "robots.txt disallows /admin/");
assertCondition(str_contains($robotsContent, 'Disallow: /dashboard'), "robots.txt disallows /dashboard");
assertCondition(str_contains($robotsContent, 'Disallow: /support'), "robots.txt disallows /support");
assertCondition(str_contains($robotsContent, 'Sitemap: https://internproven.in/sitemap.xml'), "robots.txt contains valid Sitemap directive");

$staticRobots = public_path('robots.txt');
assertCondition(file_exists($staticRobots), "public/robots.txt file exists");
assertCondition(str_contains(file_get_contents($staticRobots), 'Allow: /programs'), "public/robots.txt static file contains 'Allow: /programs'");

// -----------------------------------------------------------------
// 5. Sitemap.xml Compliance & Static Sync
// -----------------------------------------------------------------
echo "\n5. Testing Sitemap.xml...\n";
Cache::forget('seo.sitemap.xml');
$sitemapRes = $seoCtrl->sitemap();
$sitemapContent = $sitemapRes->getContent();

assertCondition($sitemapRes->getStatusCode() === 200, "GET /sitemap.xml returns HTTP 200");
assertCondition(str_contains($sitemapContent, '<loc>https://internproven.in/programs</loc>'), "sitemap.xml includes /programs");
assertCondition(str_contains($sitemapContent, '<loc>https://internproven.in/about</loc>'), "sitemap.xml includes /about");
assertCondition(str_contains($sitemapContent, '<loc>https://internproven.in/how-it-works</loc>'), "sitemap.xml includes /how-it-works");
assertCondition(str_contains($sitemapContent, '<loc>https://internproven.in/learning-approach</loc>'), "sitemap.xml includes /learning-approach");
assertCondition(str_contains($sitemapContent, '<loc>https://internproven.in/refund-policy</loc>'), "sitemap.xml includes /refund-policy");

// Check each of the 12 programs is in the sitemap
foreach ($publishedPrograms as $p) {
    assertCondition(str_contains($sitemapContent, "<loc>https://internproven.in/internships/{$p->slug}</loc>"), "sitemap.xml includes program '{$p->slug}'");
}

// Ensure no private routes in sitemap
assertCondition(!str_contains($sitemapContent, '/admin'), "sitemap.xml does NOT contain /admin");
assertCondition(!str_contains($sitemapContent, '/dashboard'), "sitemap.xml does NOT contain /dashboard");
assertCondition(!str_contains($sitemapContent, '/support'), "sitemap.xml does NOT contain /support");
assertCondition(!str_contains($sitemapContent, '/login'), "sitemap.xml does NOT contain /login");
assertCondition(!str_contains($sitemapContent, '/register'), "sitemap.xml does NOT contain /register");

// Verify valid XML structure
$xmlDoc = simplexml_load_string($sitemapContent);
assertCondition($xmlDoc !== false, "sitemap.xml is valid, parseable XML");
assertCondition(count($xmlDoc->url) >= 25, "sitemap.xml contains at least 25 indexed URLs (got " . count($xmlDoc->url) . ")");

$staticSitemap = public_path('sitemap.xml');
assertCondition(file_exists($staticSitemap), "public/sitemap.xml file exists");
assertCondition(str_contains(file_get_contents($staticSitemap), 'https://internproven.in/programs'), "public/sitemap.xml static file contains /programs");

// -----------------------------------------------------------------
// 6. Security & Protection of Private Routes
// -----------------------------------------------------------------
echo "\n6. Checking that student and admin routes remain protected...\n";
// /explore requires student + verified middleware
$exploreReq = \Illuminate\Http\Request::create('/explore', 'GET');
// Verify route definition exists and has middleware
$route = \Illuminate\Support\Facades\Route::getRoutes()->match($exploreReq);
$middleware = $route->gatherMiddleware();
assertCondition(in_array('student', $middleware), "/explore route is protected with 'student' middleware");
assertCondition(in_array('verified', $middleware), "/explore route is protected with 'verified' middleware");

// Admin routes
$adminReq = \Illuminate\Http\Request::create('/admin/support', 'GET');
$adminRoute = \Illuminate\Support\Facades\Route::getRoutes()->match($adminReq);
$adminMiddleware = $adminRoute->gatherMiddleware();
assertCondition(in_array('admin', $adminMiddleware), "/admin/support route is protected with 'admin' middleware");

// -----------------------------------------------------------------
// Summary
// -----------------------------------------------------------------
echo "\n====================================================================\n";
echo "Release 4 Test Results: Passed: {$passed} | Failed: {$failed}\n";
echo "====================================================================\n";

if ($failed > 0) {
    exit(1);
}
exit(0);
