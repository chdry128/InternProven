<?php

/**
 * InternProven Automated SEO and Google Crawlability Test Suite (Phase 1 Remediation)
 */

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "======================================================\n";
echo "INTERNPROVEN PHASE 1 SEO AUTOMATED REMEDIATION SUITE\n";
echo "======================================================\n\n";

$passes = 0;
$fails = 0;

function assertTest(string $description, bool $condition, string $details = '') {
    global $passes, $fails;
    if ($condition) {
        $passes++;
        echo " [PASS] {$description}\n";
    } else {
        $fails++;
        echo " [FAIL] {$description}\n";
        if ($details) {
            echo "        Details: {$details}\n";
        }
    }
}

// -------------------------------------------------------------
// TEST 1: GET /robots.txt
// -------------------------------------------------------------
echo "\n--- 1. Testing /robots.txt ---\n";
$request = \Illuminate\Http\Request::create('/robots.txt', 'GET');
$response = $kernel->handle($request);
$statusCode = $response->getStatusCode();
$contentType = $response->headers->get('Content-Type');
$content = $response->getContent();

assertTest("Robots.txt returns HTTP 200", $statusCode === 200, "Received HTTP {$statusCode}");
assertTest("Robots.txt Content-Type is text/plain", str_contains($contentType, 'text/plain'), "Received {$contentType}");
assertTest("Robots.txt contains User-agent: *", str_contains($content, 'User-agent: *'));
assertTest("Robots.txt allows public homepage and internships", str_contains($content, 'Allow: /') && str_contains($content, 'Allow: /internships/'));
assertTest("Robots.txt allows /build/ for static assets", str_contains($content, 'Allow: /build/'));
assertTest("Robots.txt disallows /admin/", str_contains($content, 'Disallow: /admin/'));
assertTest("Robots.txt disallows /dashboard", str_contains($content, 'Disallow: /dashboard'));
assertTest("Robots.txt disallows /submissions/", str_contains($content, 'Disallow: /submissions/'));
assertTest("Robots.txt disallows /verify-offer/ (private offer letter tokens)", str_contains($content, 'Disallow: /verify-offer/'));
assertTest("Robots.txt contains canonical Sitemap URL", str_contains($content, 'Sitemap: https://internproven.in/sitemap.xml'), "Content:\n{$content}");
assertTest("Robots.txt contains NO legacy pathway.edu.np domain", !str_contains($content, 'pathway.edu.np'));

// Check physical public/robots.txt file
$publicRobotsPath = public_path('robots.txt');
assertTest("public/robots.txt exists on disk", file_exists($publicRobotsPath));
if (file_exists($publicRobotsPath)) {
    $fileContent = file_get_contents($publicRobotsPath);
    assertTest("public/robots.txt has Sitemap: https://internproven.in/sitemap.xml", str_contains($fileContent, 'https://internproven.in/sitemap.xml'));
    assertTest("public/robots.txt has NO legacy pathway.edu.np", !str_contains($fileContent, 'pathway.edu.np'));
}

// -------------------------------------------------------------
// TEST 2: GET /sitemap.xml
// -------------------------------------------------------------
echo "\n--- 2. Testing /sitemap.xml ---\n";
$request = \Illuminate\Http\Request::create('/sitemap.xml', 'GET');
$response = $kernel->handle($request);
$statusCode = $response->getStatusCode();
$contentType = $response->headers->get('Content-Type');
$xmlContent = $response->getContent();

assertTest("Sitemap.xml returns HTTP 200", $statusCode === 200, "Received HTTP {$statusCode}");
assertTest("Sitemap.xml Content-Type is application/xml", str_contains($contentType, 'application/xml') || str_contains($contentType, 'text/xml'), "Received {$contentType}");
assertTest("Sitemap.xml contains NO legacy pathway.edu.np domain", !str_contains($xmlContent, 'pathway.edu.np'));

// Validate XML parsing
libxml_use_internal_errors(true);
$xmlObj = simplexml_load_string($xmlContent);
$xmlErrors = libxml_get_errors();
libxml_clear_errors();

assertTest("Sitemap.xml is valid XML structure", $xmlObj !== false, empty($xmlErrors) ? '' : $xmlErrors[0]->message);

if ($xmlObj !== false) {
    $urls = $xmlObj->url;
    $count = count($urls);
    assertTest("Sitemap.xml contains URLs ({$count} entries found)", $count > 0);

    $hasLocalhost = false;
    $hasHttp = false;
    $hasPrivateDisallow = false;
    $hasOfferLetters = false;
    $hasHomepage = false;
    $hasInternships = false;
    $hasSyllabus = false;
    $hasDraftProgram = false;

    $draftInternships = \App\Models\Internship::where('status', '!=', 'published')->pluck('slug')->toArray();

    foreach ($urls as $u) {
        $loc = (string) $u->loc;
        if (str_contains($loc, 'localhost') || str_contains($loc, '127.0.0.1')) {
            $hasLocalhost = true;
        }
        if (str_starts_with($loc, 'http://')) {
            $hasHttp = true;
        }
        if (str_contains($loc, '/admin') || str_contains($loc, '/dashboard') || str_contains($loc, '/tasks') || str_contains($loc, '/submissions') || str_contains($loc, '/payments')) {
            $hasPrivateDisallow = true;
        }
        if (str_contains($loc, '/offer-letters') || str_contains($loc, '/verify-offer')) {
            $hasOfferLetters = true;
        }
        if ($loc === 'https://internproven.in/') {
            $hasHomepage = true;
        }
        if (str_contains($loc, 'https://internproven.in/internships/') && !str_contains($loc, '/syllabus')) {
            $hasInternships = true;
        }
        if (str_contains($loc, '/syllabus')) {
            $hasSyllabus = true;
        }
        foreach ($draftInternships as $dSlug) {
            if ($dSlug && str_contains($loc, $dSlug)) {
                $hasDraftProgram = true;
            }
        }
    }

    assertTest("Sitemap contains homepage (https://internproven.in/)", $hasHomepage);
    assertTest("Sitemap contains published internship programs", $hasInternships);
    assertTest("Sitemap contains syllabus download endpoints", $hasSyllabus);
    assertTest("Sitemap contains NO localhost or 127.0.0.1 URLs", !$hasLocalhost);
    assertTest("Sitemap contains NO unencrypted http:// URLs", !$hasHttp);
    assertTest("Sitemap contains NO private admin/student URLs", !$hasPrivateDisallow);
    assertTest("Sitemap contains NO offer letter URLs", !$hasOfferLetters);
    assertTest("Sitemap contains NO draft/unpublished programs", !$hasDraftProgram);
}

// -------------------------------------------------------------
// TEST 3: Raw HTML & Googlebot Crawlability (Homepage)
// -------------------------------------------------------------
echo "\n--- 3. Testing Homepage Raw HTML Crawlability ---\n";
$request = \Illuminate\Http\Request::create('/', 'GET');
$response = $kernel->handle($request);
$statusCode = $response->getStatusCode();
$html = $response->getContent();

assertTest("Homepage returns HTTP 200", $statusCode === 200, "Received HTTP {$statusCode}");
assertTest("Homepage raw HTML contains canonical tag pointing to https://internproven.in/", str_contains($html, '<link rel="canonical" href="https://internproven.in/" />'), "HTML excerpt: " . substr($html, 0, 1000));

// Count canonical tags on homepage
$canonicalCount = substr_count($html, 'rel="canonical"');
assertTest("Homepage has exactly 1 canonical tag (no duplicates)", $canonicalCount === 1, "Found {$canonicalCount} canonical tags");

assertTest("Homepage raw HTML contains robots 'index, follow'", str_contains($html, '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />'));
assertTest("Homepage raw HTML contains OpenGraph title and image", str_contains($html, '<meta property="og:title"') && str_contains($html, '<meta property="og:image"'));
assertTest("Homepage raw HTML contains WebSite JSON-LD", str_contains($html, '"@type": "WebSite"'));
assertTest("Homepage raw HTML contains EducationalOrganization JSON-LD", str_contains($html, '"@type": "EducationalOrganization"'));
assertTest("Homepage raw HTML does NOT leak legacy 'Pathway' in title", !str_contains($html, '<title inertia>Pathway'));
assertTest("Homepage raw HTML contains semantic noscript fallback with H1", str_contains($html, '<noscript>') && str_contains($html, '<h1'));

// -------------------------------------------------------------
// TEST 4: Raw HTML & Canonical Uniqueness (Internship Details)
// -------------------------------------------------------------
echo "\n--- 4. Testing Internship Detail Canonicals & Uniqueness ---\n";
$internships = \App\Models\Internship::where('status', 'published')->whereNotNull('slug')->limit(2)->get();
if ($internships->count() >= 2) {
    $int1 = $internships[0];
    $int2 = $internships[1];

    // Page 1
    $req1 = \Illuminate\Http\Request::create('/internships/' . $int1->slug, 'GET');
    $res1 = $kernel->handle($req1);
    $html1 = $res1->getContent();

    // Page 2
    $req2 = \Illuminate\Http\Request::create('/internships/' . $int2->slug, 'GET');
    $res2 = $kernel->handle($req2);
    $html2 = $res2->getContent();

    $expected1 = 'https://internproven.in/internships/' . $int1->slug;
    $expected2 = 'https://internproven.in/internships/' . $int2->slug;

    assertTest("Internship 1 ({$int1->slug}) returns HTTP 200", $res1->getStatusCode() === 200);
    assertTest("Internship 1 ({$int1->slug}) canonical matches its own URL", str_contains($html1, '<link rel="canonical" href="' . $expected1 . '" />'));
    assertTest("Internship 2 ({$int2->slug}) canonical matches its own URL", str_contains($html2, '<link rel="canonical" href="' . $expected2 . '" />'));
    assertTest("Internship 1 does NOT canonicalize to homepage", !str_contains($html1, '<link rel="canonical" href="https://internproven.in/" />'));
    assertTest("Internship 2 does NOT canonicalize to homepage", !str_contains($html2, '<link rel="canonical" href="https://internproven.in/" />'));
    assertTest("Two different internships have distinct canonical URLs", $expected1 !== $expected2 && !str_contains($html1, $expected2) && !str_contains($html2, $expected1));

    // Check duplicate canonical tags
    $count1 = substr_count($html1, 'rel="canonical"');
    $count2 = substr_count($html2, 'rel="canonical"');
    assertTest("Internship 1 has exactly 1 canonical tag (no duplicates)", $count1 === 1);
    assertTest("Internship 2 has exactly 1 canonical tag (no duplicates)", $count2 === 1);

    // Check query string stripping from canonical tag
    $reqQuery = \Illuminate\Http\Request::create('/internships/' . $int1->slug . '?ref=twitter&utm_source=social&fbclid=123', 'GET');
    $resQuery = $kernel->handle($reqQuery);
    $htmlQuery = $resQuery->getContent();
    assertTest("Canonical tag strips tracking query parameters (?ref=, ?fbclid=)", str_contains($htmlQuery, '<link rel="canonical" href="' . $expected1 . '" />') && !str_contains($htmlQuery, '?ref='));

    // Check Schema.org Course
    assertTest("Internship detail contains Schema.org Course JSON-LD", str_contains($html1, '"@type": "Course"'));
    assertTest("Internship detail contains Schema.org BreadcrumbList JSON-LD", str_contains($html1, '"@type": "BreadcrumbList"'));
}

// -------------------------------------------------------------
// TEST 5: Protection of Unpublished / Draft Internships
// -------------------------------------------------------------
echo "\n--- 5. Testing Protection of Draft / Unpublished Internships ---\n";
$draftProgram = \App\Models\Internship::where('status', '!=', 'published')->first();
if ($draftProgram) {
    // Guest access to draft program page
    $reqDraft = \Illuminate\Http\Request::create('/internships/' . $draftProgram->slug, 'GET');
    $resDraft = $kernel->handle($reqDraft);
    assertTest("Draft internship ({$draftProgram->slug}) returns HTTP 404 to guest", $resDraft->getStatusCode() === 404, "Received HTTP {$resDraft->getStatusCode()}");

    // Guest access to draft program syllabus
    $reqDraftSyllabus = \Illuminate\Http\Request::create('/internships/' . $draftProgram->slug . '/syllabus', 'GET');
    $resDraftSyllabus = $kernel->handle($reqDraftSyllabus);
    assertTest("Draft syllabus download returns HTTP 404 to guest", $resDraftSyllabus->getStatusCode() === 404, "Received HTTP {$resDraftSyllabus->getStatusCode()}");

    // Admin access to draft program (should redirect to admin view or allow preview)
    $adminUser = \App\Models\User::where('role', 'admin')->first();
    if ($adminUser) {
        $reqAdmin = \Illuminate\Http\Request::create('/internships/' . $draftProgram->slug, 'GET');
        $app->instance('request', $reqAdmin);
        $app['auth']->guard('web')->setUser($adminUser);
        $reqAdmin->setUserResolver(fn() => $adminUser);
        $resAdmin = $kernel->handle($reqAdmin);
        assertTest("Admin preview of draft program redirects to admin portal (302)", $resAdmin->getStatusCode() === 302, "Received HTTP {$resAdmin->getStatusCode()}");
    }
}

// -------------------------------------------------------------
// TEST 6: Protection of Offer-Letter Verification Route & Tokens
// -------------------------------------------------------------
echo "\n--- 6. Testing Offer-Letter Verification Protection & Privacy ---\n";
$offer = \App\Models\OfferLetter::first();
$token = $offer ? $offer->verification_token : 'test-token-xyz';

// Check public verification page HTML output
$reqOffer = \Illuminate\Http\Request::create('/verify-offer/' . $token, 'GET');
$resOffer = $kernel->handle($reqOffer);
$offerHtml = $resOffer->getContent();

assertTest("Offer-letter verification page returns HTTP 200", $resOffer->getStatusCode() === 200);
assertTest("Offer-letter verification page emits noindex, nofollow", str_contains($offerHtml, '<meta name="robots" content="noindex, nofollow" />'));
assertTest("Offer-letter verification page suppresses canonical tag", !str_contains($offerHtml, '<link rel="canonical"'));
assertTest("Offer-letter verification page suppresses public JSON-LD", !str_contains($offerHtml, '<script type="application/ld+json">'));

// Verify that verification token CANNOT be used by guests to download private PDF
$app['auth']->guard('web')->logout();
$reqGuestDownload = \Illuminate\Http\Request::create('/offer-letters/' . $token . '/download', 'GET');
$app->instance('request', $reqGuestDownload);
$reqGuestDownload->setUserResolver(fn() => null);
$resGuestDownload = $kernel->handle($reqGuestDownload);
assertTest("Unauthenticated guest cannot download offer-letter PDF (redirects to login 302)", $resGuestDownload->getStatusCode() === 302, "Received HTTP {$resGuestDownload->getStatusCode()}");

// Verify that authenticated student owner CAN download their offer letter
if ($offer && $offer->user) {
    $reqStudentDownload = \Illuminate\Http\Request::create('/offer-letters/' . $offer->id . '/download', 'GET');
    $app->instance('request', $reqStudentDownload);
    $app['auth']->guard('web')->setUser($offer->user);
    $reqStudentDownload->setUserResolver(fn() => $offer->user);
    $resStudentDownload = $kernel->handle($reqStudentDownload);
    assertTest("Authenticated student owner can download offer-letter PDF (HTTP 200)", $resStudentDownload->getStatusCode() === 200);
    assertTest("Offer-letter download content-type is application/pdf", str_contains((string) $resStudentDownload->headers->get('Content-Type'), 'pdf'));
}

// -------------------------------------------------------------
// TEST 7: JSON-LD Schema @context Validity & No Blade Artifacts
// -------------------------------------------------------------
echo "\n--- 7. Testing JSON-LD Schema @context & Blade Artifact Absence ---\n";

// Test pages: Homepage, Internship Detail, Skill Passport, Certificate Verification
$testUrls = ['/'];
if ($internships->count() > 0) {
    $testUrls[] = '/internships/' . $internships[0]->slug;
}
$passport = \App\Models\SkillPassportSetting::where('public_profile_enabled', true)->whereNotNull('public_slug')->first();
if ($passport) {
    $testUrls[] = '/student/' . $passport->public_slug;
}
$cert = \App\Models\Certificate::whereNotNull('credential_id')->first();
if ($cert) {
    $testUrls[] = '/verify/' . $cert->credential_id;
}

$allJsonValid = true;
$allContextsValid = true;
$noBladeSnippets = true;
$schemasChecked = 0;

foreach ($testUrls as $url) {
    $req = \Illuminate\Http\Request::create($url, 'GET');
    $res = $kernel->handle($req);
    $content = $res->getContent();

    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content, $matches);
    foreach ($matches[1] as $jsonStr) {
        $schemasChecked++;
        $decoded = json_decode(trim($jsonStr), true);
        if ($decoded === null) {
            $allJsonValid = false;
        } else {
            if (!isset($decoded['@context']) || $decoded['@context'] !== 'https://schema.org') {
                $allContextsValid = false;
            }
        }

        // Check for any PHP or Blade directive compilation artifacts
        if (str_contains($jsonStr, '<?php') || str_contains($jsonStr, 'contextArgs') || str_contains($jsonStr, '$value')) {
            $noBladeSnippets = false;
        }
    }
}

assertTest("All JSON-LD blocks parse as valid JSON ({$schemasChecked} schemas checked)", $allJsonValid && $schemasChecked > 0);
assertTest("Every JSON-LD root has exact '@context' => 'https://schema.org'", $allContextsValid);
assertTest("Zero PHP or Blade compilation artifacts in rendered JSON-LD", $noBladeSnippets);

// -------------------------------------------------------------
// TEST 8: Certificate Verification Rate Limiting & Crawl Safety
// -------------------------------------------------------------
echo "\n--- 8. Testing Certificate Verification Rate Limiter ---\n";

if ($cert) {
    // Check single normal verification request
    $req = \Illuminate\Http\Request::create('/verify/' . $cert->credential_id, 'GET');
    $res = $kernel->handle($req);
    assertTest("Certificate verification returns HTTP 200 for valid credential", $res->getStatusCode() === 200);

    // Test that 5 consecutive requests succeed without hitting rate limit
    $consecutivePass = true;
    for ($i = 0; $i < 5; $i++) {
        $cReq = \Illuminate\Http\Request::create('/verify/' . $cert->credential_id, 'GET');
        $cRes = $kernel->handle($cReq);
        if ($cRes->getStatusCode() !== 200) {
            $consecutivePass = false;
            break;
        }
    }
    assertTest("Certificate verification handles consecutive legitimate traffic cleanly", $consecutivePass);

    // Test named rate limiter existence
    $limiter = \Illuminate\Support\Facades\RateLimiter::limiter('certificate_verification');
    assertTest("Named rate limiter 'certificate_verification' is registered", $limiter !== null);
}

// -------------------------------------------------------------
// TEST 9: WWW Host Redirection Middleware
// -------------------------------------------------------------
echo "\n--- 9. Testing WWW Host Redirection Middleware ---\n";
$wwwRequest = \Illuminate\Http\Request::create('http://www.internproven.in/internships/data-analysis?page=2&ref=test', 'GET');
$wwwRequest->headers->set('host', 'www.internproven.in');

$middleware = new \App\Http\Middleware\CanonicalHostMiddleware();
$wwwResponse = $middleware->handle($wwwRequest, function ($req) {
    return new \Illuminate\Http\Response('OK', 200);
});

assertTest("WWW host request returns HTTP 301 Moved Permanently", $wwwResponse->getStatusCode() === 301);
$locHeader = (string) $wwwResponse->headers->get('Location');
assertTest("WWW host redirects to https://internproven.in", str_starts_with($locHeader, 'https://internproven.in/internships/data-analysis?'));
assertTest("WWW host preserves both path and query parameters", str_contains($locHeader, 'page=2') && str_contains($locHeader, 'ref=test'));

// Non-WWW host passes through
$nonWwwRequest = \Illuminate\Http\Request::create('https://internproven.in/internships', 'GET');
$nonWwwRequest->headers->set('host', 'internproven.in');
$nonWwwResponse = $middleware->handle($nonWwwRequest, fn($req) => new \Illuminate\Http\Response('PASSTHROUGH', 200));
assertTest("Non-WWW host passes through with HTTP 200", $nonWwwResponse->getStatusCode() === 200 && $nonWwwResponse->getContent() === 'PASSTHROUGH');

// -------------------------------------------------------------
// TEST 10: Existing Student & Admin Workflows Regressions
// -------------------------------------------------------------
echo "\n--- 10. Testing Existing Student & Admin Workflows ---\n";

$student = \App\Models\User::where('role', 'student')->first();
$admin = \App\Models\User::where('role', 'admin')->first();

assertTest("Student user account exists", $student !== null);
assertTest("Admin user account exists", $admin !== null);

// RBAC
if ($student) {
    $req = \Illuminate\Http\Request::create('/admin', 'GET');
    $app->instance('request', $req);
    $app['auth']->guard('web')->setUser($student);
    $req->setUserResolver(fn() => $student);
    $res = $kernel->handle($req);
    assertTest("Student user is blocked from /admin (302/403)", in_array($res->getStatusCode(), [302, 403]));
}
if ($admin) {
    $req = \Illuminate\Http\Request::create('/admin', 'GET');
    $app->instance('request', $req);
    $app['auth']->guard('web')->setUser($admin);
    $req->setUserResolver(fn() => $admin);
    $res = $kernel->handle($req);
    assertTest("Admin user can access /admin", in_array($res->getStatusCode(), [200, 302]), "Received HTTP {$res->getStatusCode()}");
}

// Enrollment & Progress
$enrollment = \App\Models\Enrollment::with(['internship', 'user'])->first();
assertTest("Enrollment model and relationship intact", $enrollment !== null && $enrollment->internship !== null);
if ($enrollment) {
    $recalc = \App\Models\Enrollment::recalculateProgress($enrollment->user_id, $enrollment->internship_id);
    assertTest("Progress recalculation executes accurately", $recalc !== null && $recalc->progress_percent >= 0 && $recalc->progress_percent <= 100);
}

// Resume compilation
try {
    $resumeHtml = view('resumes.templates.modern', [
        'full_name' => 'Test Student',
        'name' => 'Test Student',
        'email' => 'student@example.com',
        'phone' => '+977-9800000000',
        'location' => 'Kathmandu, Nepal',
        'website' => 'https://internproven.in',
        'linkedin' => 'https://linkedin.com/in/test',
        'github' => 'https://github.com/test',
        'summary' => 'Enthusiastic intern with verified deliverables.',
        'experience' => [],
        'education' => [],
        'skills' => ['Laravel', 'React', 'PHP'],
        'projects' => [],
        'certifications' => [],
        'has_summary' => true,
        'has_experience' => false,
        'has_education' => false,
        'has_skills' => true,
        'has_projects' => false,
        'has_certifications' => false,
    ])->render();
    assertTest("Modern resume template renders cleanly", !empty($resumeHtml) && str_contains($resumeHtml, 'Test Student'));
} catch (\Throwable $e) {
    assertTest("Modern resume template renders cleanly", false, $e->getMessage());
}

// -------------------------------------------------------------
// SUMMARY
// -------------------------------------------------------------
echo "\n======================================================\n";
echo "TEST RESULTS SUMMARY: {$passes} PASSED, {$fails} FAILED\n";
echo "======================================================\n";

if ($fails > 0) {
    exit(1);
}
exit(0);
