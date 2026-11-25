<?php

namespace App\Http\Controllers;

use App\Services\SkillPassportService;
use App\Support\CanonicalUrl;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SkillPassportController extends Controller
{
    public function __construct(
        private SkillPassportService $passportService
    ) {}

    public function show(string $slug): Response
    {
        // 1. Basic slug format validation
        if (!preg_match('/^[a-z0-9-]{3,30}$/', $slug)) {
            abort(404);
        }

        // 2. Fetch public passport data via service
        $passportData = $this->passportService->getPublicPassportData($slug);

        if (!$passportData) {
            // Generic 404 — strictly do not reveal whether user exists
            abort(404);
        }

        // 3. Extract public-safe passport structure (Zero Data Leakage: no user id, password, internal models)
        $displayName = $passportData['display_name'];
        $bio = $passportData['bio'] ?: 'Verified skills and certificates from InternProven.';

        $safePassport = [
            'display_name' => $displayName,
            'bio' => $passportData['bio'],
            'avatar_url' => $passportData['avatar_url'],
            'skills' => $passportData['skills'],
            'projects' => $passportData['projects'],
            'certificates' => $passportData['certificates'],
            'education' => $passportData['education'],
            'contact_links' => $passportData['contact_links'],
            'stats' => $passportData['stats'],
            'verification_url' => $passportData['verification_url'],
            'slug' => $passportData['slug'],
        ];

        // 4. Build SEO metadata
        $passportUrl = CanonicalUrl::forPath('/student/' . $slug);
        $ogImageUrl = CanonicalUrl::forPath('/og-image.png');
        $seoDesc = Str::limit(strip_tags($bio), 160);
        $seo = [
            'title' => $displayName . ' — InternProven Skill Passport',
            'description' => $seoDesc,
            'canonical' => $passportUrl,
            'ogTitle' => $displayName . ' — Skill Passport',
            'ogDescription' => $seoDesc,
            'ogType' => 'profile',
            'ogUrl' => $passportUrl,
            'ogImage' => $ogImageUrl,
            'twitterCard' => 'summary_large_image',
            'twitterTitle' => $displayName . ' — Skill Passport',
            'twitterDescription' => $seoDesc,
            'twitterImage' => $ogImageUrl,
        ];

        return Inertia::render('SkillPassport', [
            'passport' => $safePassport,
            'seo' => $seo,
        ]);
    }
}

