<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Services\ProgramContentService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicPageController extends Controller
{
    /**
     * Resolve the canonical base URL for public metadata.
     */
    private function getCanonicalUrl(string $path): string
    {
        $baseUrl = rtrim((string) config('app.url', 'https://internproven.in'), '/');
        if (empty($baseUrl) || str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
            $baseUrl = 'https://internproven.in';
        }
        return $baseUrl . '/' . ltrim($path, '/');
    }

    /**
     * Helper to construct unified SEO metadata structure.
     */
    private function buildSeo(string $title, string $description, string $path): array
    {
        $canonical = $this->getCanonicalUrl($path);
        $fullTitle = "{$title} — InternProven";

        return [
            'title' => $fullTitle,
            'description' => $description,
            'canonical' => $canonical,
            'ogTitle' => $fullTitle,
            'ogDescription' => $description,
            'ogType' => 'website',
            'ogUrl' => $canonical,
            'ogImage' => $this->getCanonicalUrl('/og-image.png'),
            'twitterCard' => 'summary_large_image',
            'twitterTitle' => $fullTitle,
            'twitterDescription' => $description,
            'twitterImage' => $this->getCanonicalUrl('/og-image.png'),
        ];
    }

    /**
     * Public Program Catalog.
     */
    public function programs(Request $request): Response
    {
        $programs = Internship::where('status', 'published')
            ->orderBy('id')
            ->get()
            ->map(function ($p) {
                return ProgramContentService::enrich($p);
            });

        return Inertia::render('public/Programs', [
            'programs' => $programs,
            'seo' => $this->buildSeo(
                'Explore Practical Internship Programs',
                'Discover all 12 structured virtual internship programs in technology, finance, marketing, research, and data. 100-point rubrics, simulated industry projects, and verifiable credentials.',
                '/programs'
            ),
        ]);
    }

    /**
     * About InternProven page.
     */
    public function about(): Response
    {
        return Inertia::render('public/About', [
            'seo' => $this->buildSeo(
                'About InternProven',
                'Learn about InternProven, an independent practical learning and skill-development platform connecting classroom study to real-world execution.',
                '/about'
            ),
        ]);
    }

    /**
     * Our Mission page.
     */
    public function mission(): Response
    {
        return Inertia::render('public/Mission', [
            'seo' => $this->buildSeo(
                'Our Mission',
                'InternProven aims to make structured practical learning accessible to students in Nepal, India, and across South Asia through transparent, project-based simulations.',
                '/mission'
            ),
        ]);
    }

    /**
     * How It Works page.
     */
    public function howItWorks(): Response
    {
        return Inertia::render('public/HowItWorks', [
            'seo' => $this->buildSeo(
                'How It Works',
                'Explore the real 7-step learning workflow: from registration and batch enrollment to practical assignments, rubric evaluation, and verifiable certificates.',
                '/how-it-works'
            ),
        ]);
    }

    /**
     * Learning Approach page.
     */
    public function learningApproach(): Response
    {
        return Inertia::render('public/LearningApproach', [
            'seo' => $this->buildSeo(
                'Learning Approach',
                'Discover InternProven\'s pedagogical methodology: structured curricula, realistic assignments, transparent 100-point rubrics, and evidence-based human reviews.',
                '/learning-approach'
            ),
        ]);
    }

    /**
     * Help & Support / Contact page.
     */
    public function help(): Response
    {
        return Inertia::render('public/HelpAndSupport', [
            'seo' => $this->buildSeo(
                'Help & Support',
                'Get answers to frequently asked questions about student accounts, program assignments, submission workflows, and certificate verification.',
                '/help'
            ),
            'supportEmailPlaceholder' => config('branding.support_email', 'support@internproven.in'),
            'contactEmailPlaceholder' => config('branding.contact_email', 'contact@internproven.in'),
        ]);
    }

    /**
     * Terms of Service page.
     */
    public function terms(): Response
    {
        return Inertia::render('public/TermsOfService', [
            'seo' => $this->buildSeo(
                'Terms of Service',
                'Review the Terms of Service governing the use of the InternProven practical learning platform, student accounts, and credential services.',
                '/terms'
            ),
        ]);
    }

    /**
     * Privacy Policy page.
     */
    public function privacy(): Response
    {
        return Inertia::render('public/PrivacyPolicy', [
            'seo' => $this->buildSeo(
                'Privacy Policy',
                'Understand how InternProven collects, protects, and uses personal data in compliance with fundamental privacy principles.',
                '/privacy'
            ),
        ]);
    }

    /**
     * Refund Policy page.
     */
    public function refundPolicy(): Response
    {
        return Inertia::render('public/RefundPolicy', [
            'seo' => $this->buildSeo(
                'Refund Policy',
                'Read InternProven\'s transparent refund policy regarding program enrollments, verification fees, and evaluation services.',
                '/refund-policy'
            ),
        ]);
    }

    /**
     * Student Guidelines page.
     */
    public function studentGuidelines(): Response
    {
        return Inertia::render('public/StudentGuidelines', [
            'seo' => $this->buildSeo(
                'Student Guidelines',
                'Standards for academic honesty, original deliverable submissions, constructive peer feedback, and respectful community conduct.',
                '/student-guidelines'
            ),
        ]);
    }

    /**
     * Account & Data Deletion page.
     */
    public function accountDeletion(): Response
    {
        return Inertia::render('public/AccountDeletion', [
            'seo' => $this->buildSeo(
                'Account & Data Deletion',
                'Information on how students can request full account closure and personal data deletion from InternProven systems.',
                '/account-deletion'
            ),
        ]);
    }
}
