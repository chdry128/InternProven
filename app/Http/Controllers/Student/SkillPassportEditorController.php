<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SkillPassportSetting;
use App\Services\SkillPassportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SkillPassportEditorController extends Controller
{
    public function __construct(
        private SkillPassportService $passportService
    ) {}

    /**
     * Display the Skill Passport private editor console for the authenticated student.
     */
    public function index(): Response
    {
        $user = auth()->user();
        $setting = $user->getSkillPassportSetting();

        // Generate a suggested slug if user does not currently have one
        $suggestedSlug = $setting->public_slug
            ?: SkillPassportSetting::generateUniqueSlug($user->name, $user->id);

        // Fetch live preview data if public profile is enabled
        $previewData = null;
        $publicUrl = null;
        if ($setting->public_profile_enabled && $setting->public_slug) {
            $previewData = $this->passportService->getPublicPassportData($setting->public_slug);
            $publicUrl = route('skill_passport.public', $setting->public_slug);
        }

        return Inertia::render('student/SkillPassportEditor', [
            'setting' => $setting,
            'suggested_slug' => $suggestedSlug,
            'public_passport_url' => $publicUrl,
            'preview_data' => $previewData,
            'available_skills' => $this->getAvailableSkillsForDisplay($user),
            'stats' => [
                'certificates_count' => $user->certificates()->count(),
                'projects_count' => $user->submissions()->where('status', 'approved')->count(),
                'skills_count' => count($this->passportService->getVerifiedSkills($user)),
            ],
        ]);
    }

    /**
     * Update settings & visibility toggles (excluding master toggle and slug).
     */
    public function update(Request $request): JsonResponse
    {
        $user = auth()->user();
        $setting = $user->getSkillPassportSetting();

        $validated = $request->validate([
            'public_bio' => 'nullable|string|max:500',
            'show_profile_picture' => 'boolean',
            'show_full_name' => 'boolean',
            'show_education' => 'boolean',
            'show_projects' => 'boolean',
            'show_skills' => 'boolean',
            'show_certificates' => 'boolean',
            'show_contact_links' => 'boolean',
            'featured_on_homepage' => 'boolean',
            'contact_links' => 'nullable|array',
            'contact_links.github' => ['nullable', 'url', 'max:255', 'regex:/^https:\/\//'],
            'contact_links.linkedin' => ['nullable', 'url', 'max:255', 'regex:/^https:\/\//'],
            'contact_links.portfolio' => ['nullable', 'url', 'max:255', 'regex:/^https:\/\//'],
            'contact_links.email' => 'nullable|email|max:255',
        ]);

        if (isset($validated['public_bio'])) {
            $validated['public_bio'] = strip_tags($validated['public_bio']);
        }

        // Prevent featuring a student whose public profile is disabled
        if (!$setting->public_profile_enabled && ($validated['featured_on_homepage'] ?? false)) {
            $validated['featured_on_homepage'] = false;
        }

        $setting->update($validated);

        // Recalculate preview data if enabled
        $previewData = null;
        if ($setting->public_profile_enabled && $setting->public_slug) {
            $previewData = $this->passportService->getPublicPassportData($setting->public_slug);
        }

        return response()->json([
            'success' => true,
            'setting' => $setting->fresh(),
            'preview_data' => $previewData,
        ]);
    }

    /**
     * Live slug format and availability validator.
     */
    public function validateSlug(Request $request): JsonResponse
    {
        $user = auth()->user();
        $slug = $request->input('slug');

        if (empty($slug)) {
            return response()->json([
                'valid' => false,
                'errors' => ['Slug is required.'],
            ]);
        }

        $errors = $this->passportService->validateSlug((string) $slug, $user->id);

        return response()->json([
            'valid' => empty($errors),
            'errors' => $errors,
        ]);
    }

    /**
     * Enable or disable public passport visibility with slug verification.
     */
    public function toggle(Request $request): JsonResponse
    {
        $user = auth()->user();
        $setting = $user->getSkillPassportSetting();

        $validated = $request->validate([
            'enabled' => 'required|boolean',
            'slug' => 'required_if:enabled,true|nullable|string|max:30',
        ]);

        if ($validated['enabled']) {
            $slug = $validated['slug'];
            $errors = $this->passportService->validateSlug($slug, $user->id);

            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'errors' => ['slug' => $errors],
                ], 422);
            }

            $setting->update([
                'public_profile_enabled' => true,
                'public_slug' => $slug,
            ]);
        } else {
            // Keep existing slug for seamless re-enabling, but unfeature from homepage
            $setting->update([
                'public_profile_enabled' => false,
                'featured_on_homepage' => false,
            ]);
        }

        $publicUrl = $setting->public_profile_enabled && $setting->public_slug
            ? route('skill_passport.public', $setting->public_slug)
            : null;

        $previewData = null;
        if ($setting->public_profile_enabled && $setting->public_slug) {
            $previewData = $this->passportService->getPublicPassportData($setting->public_slug);
        }

        return response()->json([
            'success' => true,
            'setting' => $setting->fresh(),
            'public_passport_url' => $publicUrl,
            'preview_data' => $previewData,
        ]);
    }

    /**
     * Helper to retrieve verified competencies available for passport display.
     */
    private function getAvailableSkillsForDisplay($user): array
    {
        return $this->passportService->getVerifiedSkills($user);
    }
}

