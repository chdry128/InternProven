<?php

namespace App\Services;

use App\Models\User;
use App\Models\SkillPassportSetting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class SkillPassportService
{
    /**
     * Build the full public-facing data for a Skill Passport.
     * Returns null if the passport is disabled or the slug doesn't exist.
     * Cached for 5 minutes per slug to optimize database performance.
     */
    public function getPublicPassportData(string $slug): ?array
    {
        return \Illuminate\Support\Facades\Cache::remember("public_skill_passport_{$slug}", 300, function () use ($slug) {
            $setting = SkillPassportSetting::where('public_slug', $slug)
                ->where('public_profile_enabled', true)
                ->with(['user.certificates', 'user.submissions.task'])
                ->first();

            if (!$setting) {
                return null;
            }

            $user = $setting->user;
            if (!$user) {
                return null;
            }

            return [
                'setting' => $setting,
                'user' => $user,
                'display_name' => $this->getDisplayName($user, $setting),
                'bio' => $setting->public_bio,
                'avatar_url' => $setting->show_profile_picture ? $this->getAvatarUrl($user) : null,
                'skills' => $setting->show_skills ? $this->getVerifiedSkills($user) : [],
                'projects' => $setting->show_projects ? $this->getProjects($user) : [],
                'certificates' => $setting->show_certificates ? $this->getPublicCertificates($user) : [],
                'education' => $setting->show_education ? $this->getEducation($user) : null,
                'contact_links' => $setting->show_contact_links ? ($setting->contact_links ?? []) : [],
                'stats' => $this->getStats($user),
                'verification_url' => Route::has('skill_passport.public')
                    ? route('skill_passport.public', $slug)
                    : url("/student/{$slug}"),
                'slug' => $slug,
            ];
        });
    }

    /**
     * Get up to N featured passports for homepage display.
     * Only returns passports where:
     * - public_profile_enabled = true
     * - featured_on_homepage = true
     * - public_slug is not null
     * 
     * @param int $limit Max number of passports to return (default 3)
     * @return array<array> Array of public passport data
     */
    public function getFeaturedPassports(int $limit = 3): array
    {
        $settings = SkillPassportSetting::where('public_profile_enabled', true)
            ->where('featured_on_homepage', true)
            ->whereNotNull('public_slug')
            ->with('user')
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        $result = [];
        foreach ($settings as $setting) {
            $passportData = $this->getPublicPassportData($setting->public_slug);
            if ($passportData) {
                $result[] = $passportData;
            }
        }

        return $result;
    }

    /**
     * Returns display name based on privacy setting.
     * - show_full_name = true: "Abhay Sharma"
     * - show_full_name = false: "Abhay S."
     */
    public function getDisplayName(User $user, SkillPassportSetting $setting): string
    {
        $name = trim($user->name ?: 'Student');

        if ($setting->show_full_name) {
            return $name;
        }

        // First name + last initial (e.g. "Abhay S." or "Dipendra T.")
        $parts = preg_split('/\s+/', $name);
        $firstName = $parts[0] ?? '';
        $lastWord = count($parts) > 1 ? end($parts) : '';
        $lastInitial = !empty($lastWord)
            ? strtoupper(substr($lastWord, 0, 1)) . '.'
            : '';

        return trim($firstName . ' ' . $lastInitial);
    }

    /**
     * Get skills aggregated from all certificates, with count of how many
     * certificates verified each skill.
     */
    public function getVerifiedSkills(User $user): array
    {
        $certificates = $user->certificates()->get(['skills_demonstrated']);

        $skillCounts = [];
        foreach ($certificates as $cert) {
            $skills = $cert->skills_demonstrated ?? [];
            if (is_array($skills)) {
                foreach ($skills as $skill) {
                    if (is_string($skill) && trim($skill) !== '') {
                        $skillName = trim($skill);
                        if (!isset($skillCounts[$skillName])) {
                            $skillCounts[$skillName] = 0;
                        }
                        $skillCounts[$skillName]++;
                    }
                }
            }
        }

        $result = [];
        foreach ($skillCounts as $skill => $count) {
            $result[] = [
                'name' => $skill,
                'certificates_count' => $count,
            ];
        }

        // Sort by certificate count desc, then alphabetically
        usort($result, function ($a, $b) {
            if ($a['certificates_count'] !== $b['certificates_count']) {
                return $b['certificates_count'] - $a['certificates_count'];
            }
            return strcmp($a['name'], $b['name']);
        });

        return $result;
    }

    /**
     * Get approved submissions as portfolio projects.
     */
    public function getProjects(User $user): array
    {
        $submissions = $user->submissions()
            ->where('status', 'approved')
            ->with('task:id,title,short_description,instructions,submission_type')
            ->orderBy('reviewed_at', 'desc')
            ->limit(20)
            ->get();

        return $submissions->map(function ($submission) {
            $payload = $submission->submission_payload ?? [];
            $repoUrl = $payload['githubUrl'] ?? $payload['repoUrl'] ?? $payload['repo_url'] ?? null;
            $demoUrl = $payload['liveUrl'] ?? $payload['demoUrl'] ?? $payload['demo_url'] ?? null;

            $description = $submission->task?->short_description;
            if (!$description && $submission->task?->instructions) {
                $description = Str::limit(strip_tags($submission->task->instructions), 160);
            }

            return [
                'id' => $submission->id,
                'title' => $submission->task?->title ?? 'Milestone Project',
                'description' => $description ?? '',
                'type' => $submission->submission_type ?? $submission->task?->submission_type ?? 'written_answer',
                'submitted_at' => $submission->submitted_at?->toDateString(),
                'approved_at' => $submission->reviewed_at?->toDateString(),
                'repo_url' => $repoUrl,
                'demo_url' => $demoUrl,
            ];
        })->toArray();
    }

    /**
     * Get certificates with public-facing data only.
     */
    public function getPublicCertificates(User $user): array
    {
        return $user->certificates()
            ->orderBy('issued_date', 'desc')
            ->get()
            ->map(function ($cert) {
                $issuedDateStr = $cert->issued_date
                    ? (is_string($cert->issued_date) ? $cert->issued_date : $cert->issued_date->format('Y-m-d'))
                    : null;

                return [
                    'credential_id' => $cert->credential_id,
                    'program_title' => $cert->program_title,
                    'discipline' => $cert->discipline,
                    'issued_date' => $issuedDateStr,
                    'verification_url' => Route::has('certificates.verify')
                        ? route('certificates.verify', $cert->credential_id)
                        : url("/verify/{$cert->credential_id}"),
                ];
            })
            ->toArray();
    }

    /**
     * Get education info if available (from users table).
     */
    public function getEducation(User $user): ?array
    {
        if (empty($user->institution) && empty($user->degree)) {
            return null;
        }

        return [
            'institution' => $user->institution ?: null,
            'degree' => $user->degree ?: null,
            'field' => null,
        ];
    }

    /**
     * Get avatar URL if profile picture exists.
     */
    public function getAvatarUrl(User $user): ?string
    {
        // Users table currently relies on initials; returns null for fallback avatar
        return null;
    }

    /**
     * Get summary stats for the passport.
     */
    public function getStats(User $user): array
    {
        return [
            'certificates_count' => $user->certificates()->count(),
            'projects_count' => $user->submissions()->where('status', 'approved')->count(),
            'skills_count' => count($this->getVerifiedSkills($user)),
        ];
    }

    /**
     * Validate a slug for availability and format.
     */
    public function validateSlug(string $slug, ?int $ignoreUserId = null): array
    {
        $errors = [];

        // Format check: lowercase letters, numbers, hyphens; 3-30 chars
        if (!preg_match('/^[a-z0-9-]{3,30}$/', $slug)) {
            $errors[] = 'Slug must be 3-30 characters, lowercase letters, numbers, and hyphens only.';
        }

        // Can't start or end with hyphen
        if (str_starts_with($slug, '-') || str_ends_with($slug, '-')) {
            $errors[] = 'Slug cannot start or end with a hyphen.';
        }

        // Can't have consecutive hyphens
        if (str_contains($slug, '--')) {
            $errors[] = 'Slug cannot contain consecutive hyphens.';
        }

        // Reserved words
        $reserved = ['admin', 'api', 'login', 'register', 'verify', 'student', 'internships', 'dashboard', 'settings'];
        if (in_array(strtolower($slug), $reserved, true)) {
            $errors[] = 'This slug is reserved. Please choose another.';
        }

        // Uniqueness
        $exists = SkillPassportSetting::where('public_slug', $slug)
            ->when($ignoreUserId, fn($q) => $q->where('user_id', '!=', $ignoreUserId))
            ->exists();
        if ($exists) {
            $errors[] = 'This slug is already taken. Please choose another.';
        }

        return $errors;
    }
}
