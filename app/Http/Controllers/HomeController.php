<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Services\SkillPassportService;
use App\Support\CanonicalUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(
        private SkillPassportService $skillPassportService
    ) {}

    /**
     * Display the public homepage or redirect authenticated users to their portal dashboard.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        if ($user = $request->user()) {
            return $user->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        // 1. Featured internships (cached 1 hour with eager loaded tasks)
        $featuredInternships = Cache::remember('featured_internships', 3600, function () {
            return Internship::where('is_featured', true)
                ->with('tasks')
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();
        });

        // 2. Full catalog (cached 5 minutes, keyed by category filter, with eager loaded tasks)
        $category = $request->query('category');
        $catalogCacheKey = $category ? "homepage_catalog_{$category}" : 'homepage_catalog_all';

        $allInternships = Cache::remember($catalogCacheKey, 300, function () use ($category) {
            $query = Internship::with('tasks')->orderBy('created_at', 'desc');
            if ($category) {
                $query->where('discipline', $category);
            }
            return $query->get();
        });

        // 3. Available categories list (cached 1 hour)
        $categories = Cache::remember('internship_categories', 3600, function () {
            return Internship::distinct()
                ->pluck('discipline')
                ->filter()
                ->values();
        });

        // 4. Featured student passports for homepage social proof (each passport data is cached in SkillPassportService)
        $featuredPassports = $this->skillPassportService->getFeaturedPassports(3);

        $canonicalHomeUrl = CanonicalUrl::forPath('/');
        $ogImageUrl = CanonicalUrl::forPath('/og-image.png');

        return Inertia::render('Home', [
            'featuredInternships' => $featuredInternships,
            'allInternships' => $allInternships,
            'categories' => $categories,
            'featuredPassports' => $featuredPassports,
            'hasRealFeaturedPassports' => count($featuredPassports) > 0,
            'seo' => [
                'title' => 'InternProven — Real Experience. Verified Skills.',
                'description' => 'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.',
                'canonical' => $canonicalHomeUrl,
                'ogTitle' => 'InternProven — Real Experience. Verified Skills.',
                'ogDescription' => 'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.',
                'ogType' => 'website',
                'ogUrl' => $canonicalHomeUrl,
                'ogImage' => $ogImageUrl,
                'twitterCard' => 'summary_large_image',
                'twitterTitle' => 'InternProven — Real Experience. Verified Skills.',
                'twitterDescription' => 'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.',
                'twitterImage' => $ogImageUrl,
            ],
        ]);
    }
}

