<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

echo "====================================================================\n";
echo "       RELEASE 1: PUBLIC BRAND FOUNDATION VERIFICATION SUITE       \n";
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
// 1. PUBLIC ROUTE RESPONSES (HTTP 200)
// -------------------------------------------------------------------------
echo "--- 1. Testing Public Brand Routes ---\n";

$routesToTest = [
    '/' => 'Homepage',
    '/about' => 'About InternProven',
    '/mission' => 'Our Mission',
    '/how-it-works' => 'How It Works',
    '/learning-approach' => 'Learning Approach',
    '/help' => 'Help & Support',
    '/contact' => 'Contact Alias',
    '/terms' => 'Terms of Service',
    '/privacy' => 'Privacy Policy',
    '/refund-policy' => 'Refund Policy',
    '/student-guidelines' => 'Student Guidelines',
    '/account-deletion' => 'Account & Data Deletion',
    '/data-deletion' => 'Data Deletion Alias',
    '/verify' => 'Certificate Verification (Prompt Mode)',
];

foreach ($routesToTest as $uri => $label) {
    $res = makeRequest($kernel, $uri);
    $status = $res->getStatusCode();
    assertCheck("Route {$uri} ({$label}) returns HTTP 200", $status === 200, "Received HTTP {$status}");
}

// -------------------------------------------------------------------------
// 2. INERTIA PROPS & SEO METADATA AUDIT
// -------------------------------------------------------------------------
echo "\n--- 2. Testing SEO Metadata & Inertia Props ---\n";

$seoRoutes = [
    '/about' => 'About InternProven',
    '/mission' => 'Our Mission',
    '/how-it-works' => 'How It Works',
    '/learning-approach' => 'Learning Approach',
    '/help' => 'Help & Support',
    '/terms' => 'Terms of Service',
    '/privacy' => 'Privacy Policy',
    '/refund-policy' => 'Refund Policy',
    '/student-guidelines' => 'Student Guidelines',
    '/account-deletion' => 'Account & Data Deletion',
];

foreach ($seoRoutes as $uri => $expectedTitleFragment) {
    $res = makeRequest($kernel, $uri);
    $pageData = getInertiaData($res);
    $props = $pageData['props'] ?? [];
    $seo = $props['seo'] ?? [];

    $hasTitle = !empty($seo['title']) && str_contains($seo['title'], $expectedTitleFragment);
    $hasDescription = !empty($seo['description']) && strlen($seo['description']) >= 20;
    $hasCanonical = !empty($seo['canonical']) && str_starts_with($seo['canonical'], 'http');
    $hasOg = !empty($seo['ogTitle']) && !empty($seo['ogDescription']) && !empty($seo['ogType']);

    assertCheck("SEO metadata on {$uri} has valid title, description, canonical, and OG tags",
        $hasTitle && $hasDescription && $hasCanonical && $hasOg,
        "Title: " . ($seo['title'] ?? 'NONE') . " | Canonical: " . ($seo['canonical'] ?? 'NONE')
    );
}

// -------------------------------------------------------------------------
// 3. CONTENT & TRUST RESTRICTIONS AUDIT
// -------------------------------------------------------------------------
echo "\n--- 3. Testing Content & Trust Restrictions ---\n";

$bannedKeywords = [
    'guaranteed job',
    'guaranteed placement',
    'guaranteed salary',
    '100% placement',
    'recognized degree',
    'accredited degree-granting university',
];

$trustViolationFound = false;
$scannedRoutes = array_keys($seoRoutes);

foreach ($scannedRoutes as $uri) {
    $res = makeRequest($kernel, $uri);
    $content = $res->getContent();
    foreach ($bannedKeywords as $banned) {
        if (stripos($content, $banned) !== false) {
            $trustViolationFound = true;
            echo "   [VIOLATION] Found banned term '{$banned}' in {$uri}\n";
        }
    }
}

assertCheck("Zero prohibited claims (no job guarantees, salary promises, or accredited degree claims)", !$trustViolationFound);

// Check support placeholder
$helpRes = makeRequest($kernel, '/help');
$helpData = getInertiaData($helpRes);
$supportEmail = $helpData['props']['supportEmailPlaceholder'] ?? '';
assertCheck("Support email placeholder correctly injected as 'support@internproven.in'", $supportEmail === 'support@internproven.in');

// -------------------------------------------------------------------------
// 4. SITEMAP & ROBOTS VERIFICATION
// -------------------------------------------------------------------------
echo "\n--- 4. Testing Sitemap.xml & Robots.txt ---\n";

$seoController = new \App\Http\Controllers\Public\SeoController();
$sitemapXml = $seoController->generateSitemapXml();

$requiredSitemapPaths = [
    '/about',
    '/mission',
    '/how-it-works',
    '/learning-approach',
    '/help',
    '/terms',
    '/privacy',
    '/refund-policy',
    '/student-guidelines',
    '/account-deletion',
    '/verify',
];

$missingSitemap = [];
foreach ($requiredSitemapPaths as $p) {
    if (!str_contains($sitemapXml, "<loc>https://internproven.in{$p}</loc>")) {
        $missingSitemap[] = $p;
    }
}
assertCheck("Sitemap.xml contains all 11 new public brand and legal pages", empty($missingSitemap), "Missing: " . implode(', ', $missingSitemap));

$robotsTxt = $seoController->robots()->getContent();
$missingRobots = [];
foreach ($requiredSitemapPaths as $p) {
    if (!str_contains($robotsTxt, "Allow: {$p}")) {
        $missingRobots[] = $p;
    }
}
assertCheck("Robots.txt explicitly allows crawlers on all new public brand pages", empty($missingRobots), "Missing: " . implode(', ', $missingRobots));

// -------------------------------------------------------------------------
// 5. REGRESSION VERIFICATION (EXISTING WORKFLOWS)
// -------------------------------------------------------------------------
echo "\n--- 5. Testing Regression on Existing Core Workflows ---\n";

// Login page
$loginRes = makeRequest($kernel, '/login');
assertCheck("Existing /login route returns HTTP 200", $loginRes->getStatusCode() === 200);

// Register page
$registerRes = makeRequest($kernel, '/register');
assertCheck("Existing /register route returns HTTP 200", $registerRes->getStatusCode() === 200);

// Program detail page
$programDetailRes = makeRequest($kernel, '/internships/web-development-internship');
assertCheck("Existing /internships/{slug} detail page returns HTTP 200", $programDetailRes->getStatusCode() === 200);

// Program syllabus download
$syllabusRes = makeRequest($kernel, '/internships/web-development-internship/syllabus');
assertCheck("Existing syllabus PDF download returns HTTP 200 application/pdf", 
    $syllabusRes->getStatusCode() === 200 && str_contains($syllabusRes->headers->get('Content-Type') ?? '', 'pdf')
);

// -------------------------------------------------------------------------
// SUMMARY
// -------------------------------------------------------------------------
echo "\n====================================================================\n";
echo " TEST SUMMARY: Total: " . ($pass + $fail) . " | Passed: {$pass} | Failed: {$fail}\n";
echo "====================================================================\n";

if ($fail > 0) {
    exit(1);
}
exit(0);
