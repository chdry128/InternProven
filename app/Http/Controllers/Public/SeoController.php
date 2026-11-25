<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Internship;
use App\Models\SkillPassportSetting;
use App\Support\CanonicalUrl;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    /**
     * Resolve the canonical base URL for public URLs.
     */
    private function getCanonicalBaseUrl(): string
    {
        return CanonicalUrl::base();
    }

    /**
     * Serve IndexNow verification key file if requested via Laravel routing.
     */
    public function indexNowKey(): Response
    {
        $key = trim((string) config('seo.indexnow.key', ''));
        if ($key === '') {
            abort(404);
        }

        return response($key . "\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Generate dynamic and compliant robots.txt.
     */
    public function robots(): Response
    {
        $sitemapUrl = $this->getCanonicalBaseUrl() . '/sitemap.xml';

        $content = implode("\n", [
            '# Search & AI Search / Citability Crawlers',
            'User-agent: Googlebot',
            'User-agent: Bingbot',
            'User-agent: Applebot',
            'User-agent: OAI-SearchBot',
            'User-agent: Claude-SearchBot',
            'User-agent: PerplexityBot',
            'User-agent: *',
            'Allow: /',
            'Allow: /programs',
            'Allow: /about',
            'Allow: /mission',
            'Allow: /how-it-works',
            'Allow: /learning-approach',
            'Allow: /help',
            'Allow: /terms',
            'Allow: /privacy',
            'Allow: /refund-policy',
            'Allow: /student-guidelines',
            'Allow: /account-deletion',
            'Allow: /internships/',
            'Allow: /student/',
            'Allow: /verify',
            'Allow: /build/',
            '',
            '# Authenticated Student, Admin Workspaces & Private Support',
            'Disallow: /admin/',
            'Disallow: /dashboard',
            'Disallow: /my-internships',
            'Disallow: /support',
            'Disallow: /support/',
            'Disallow: /tasks/',
            'Disallow: /submissions/',
            'Disallow: /notifications',
            'Disallow: /profile',
            'Disallow: /skill-passport/editor',
            'Disallow: /resume',
            'Disallow: /payments/',
            'Disallow: /offer-letters/',
            'Disallow: /verify-offer/',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /verify-email',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        // Synchronize physical file in public/ as fallback for static web server delivery
        $staticPath = public_path('robots.txt');
        try {
            if (!file_exists($staticPath) || file_get_contents($staticPath) !== $content) {
                @file_put_contents($staticPath, $content);
            }
        } catch (\Throwable) {
            // Non-blocking in case of filesystem permission constraints
        }

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Generate standard compliant XML sitemap for search engine indexing.
     */
    public function sitemap(): Response
    {
        $xml = Cache::remember('seo.sitemap.xml', 3600, function () {
            return $this->generateSitemapXml();
        });

        // Synchronize physical file in public/ as fallback for static Nginx delivery
        $staticPath = public_path('sitemap.xml');
        try {
            if (!file_exists($staticPath) || file_get_contents($staticPath) !== $xml) {
                @file_put_contents($staticPath, $xml);
            }
        } catch (\Throwable) {
            // Non-blocking in case of filesystem permission constraints
        }

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Build standard XML sitemap string.
     */
    public function generateSitemapXml(): string
    {
        $baseUrl = $this->getCanonicalBaseUrl();
        $urls = [];

        // 1. Homepage — lastmod derived from latest published program update
        $latestProgramUpdate = Internship::where('status', 'published')->max('updated_at');
        $homepageLastmod = $latestProgramUpdate ? \Illuminate\Support\Carbon::parse($latestProgramUpdate)->toDateString() : '2026-11-22';

        $urls[] = [
            'loc' => $baseUrl . '/',
            'lastmod' => $homepageLastmod,
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];

        // 1b. Core Brand, Process, and Educational Pages
        $brandPages = [
            ['path' => '/programs', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/mission', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/how-it-works', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/learning-approach', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => '/help', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/verify', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/terms', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['path' => '/privacy', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['path' => '/refund-policy', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['path' => '/student-guidelines', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['path' => '/account-deletion', 'priority' => '0.4', 'changefreq' => 'monthly'],
        ];

        foreach ($brandPages as $page) {
            $urls[] = [
                'loc' => $baseUrl . $page['path'],
                'lastmod' => $homepageLastmod,
                'changefreq' => $page['changefreq'],
                'priority' => $page['priority'],
            ];
        }

        // 2. Published Internship Programs and Syllabi
        $internships = Internship::where('status', 'published')
            ->whereNotNull('slug')
            ->select('slug', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->get();

        foreach ($internships as $internship) {
            $lastmod = $internship->updated_at ? $internship->updated_at->toDateString() : now()->toDateString();

            // Program Detail Page
            $urls[] = [
                'loc' => "{$baseUrl}/internships/{$internship->slug}",
                'lastmod' => $lastmod,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];

            // Program Syllabus PDF Document
            $urls[] = [
                'loc' => "{$baseUrl}/internships/{$internship->slug}/syllabus",
                'lastmod' => $lastmod,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        // 3. Publicly Enabled Skill Passports
        $passports = SkillPassportSetting::where('public_profile_enabled', true)
            ->whereNotNull('public_slug')
            ->select('public_slug', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->get();

        foreach ($passports as $passport) {
            $urls[] = [
                'loc' => "{$baseUrl}/student/{$passport->public_slug}",
                'lastmod' => $passport->updated_at ? $passport->updated_at->toDateString() : now()->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        // 4. Public Certificate Verification Pages (capped at 50 recent to ensure fast generation and reliable crawling)
        $certificates = Certificate::whereNotNull('credential_id')
            ->select('credential_id', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->limit(50)
            ->get();

        foreach ($certificates as $cert) {
            $urls[] = [
                'loc' => "{$baseUrl}/verify/{$cert->credential_id}",
                'lastmod' => $cert->updated_at ? $cert->updated_at->toDateString() : now()->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ];
        }

        // Build valid XML document
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1, 'UTF-8');
            $xml .= '  <url>' . PHP_EOL;
            $xml .= "    <loc>{$loc}</loc>" . PHP_EOL;
            $xml .= "    <lastmod>{$entry['lastmod']}</lastmod>" . PHP_EOL;
            $xml .= "    <changefreq>{$entry['changefreq']}</changefreq>" . PHP_EOL;
            $xml .= "    <priority>{$entry['priority']}</priority>" . PHP_EOL;
            $xml .= '  </url>' . PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        return $xml;
    }
}
