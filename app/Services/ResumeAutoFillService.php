<?php

namespace App\Services;

use App\Models\User;
use App\Models\Resume;
use App\Models\Internship;
use App\Models\Certificate;
use App\Models\Submission;
use Illuminate\Support\Str;

class ResumeAutoFillService
{
    /**
     * Auto-fill a resume from the user's InternProven data.
     * Overwrites sections with fresh data from the database.
     * Does NOT save — caller must call $resume->save().
     */
    public function autoFill(Resume $resume): Resume
    {
        $user = $resume->user;
        $existingPhotoPath = is_array($resume->personal_info) ? ($resume->personal_info['photo_path'] ?? null) : null;

        $personalInfo = $this->getPersonalInfo($user);
        if ($existingPhotoPath) {
            $personalInfo['photo_path'] = $existingPhotoPath;
        }

        $resume->personal_info = $personalInfo;
        $resume->summary = $this->generateSummary($user);
        $resume->education = $this->getEducation($user);
        $resume->experience = $this->getExperience($user);
        $resume->skills = $this->getSkills($user);
        $resume->projects = $this->getProjects($user);
        $resume->certifications = $this->getCertifications($user);
        $resume->last_auto_fill_at = now();

        return $resume;
    }

    /**
     * Get personal info from user's profile.
     */
    public function getPersonalInfo(User $user): array
    {
        return [
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->contact_number ?? null,
            'location' => $user->location ?? null,
            'website' => null,
            'linkedin' => $user->linkedin_url ?? null,
            'github' => $user->github_username
                ? "https://github.com/{$user->github_username}"
                : null,
            'summary_headline' => null,
        ];
    }

    /**
     * Generate a default professional summary based on user records.
     */
    public function generateSummary(User $user): ?string
    {
        $certificates = $user->certificates;
        $enrollments = $user->enrollments()->whereIn('status', ['enrolled', 'in_progress', 'completed'])->get();

        if ($certificates->isEmpty() && $enrollments->isEmpty()) {
            return null;
        }

        $parts = [];

        if ($user->degree && $user->institution) {
            $parts[] = "{$user->degree} student at {$user->institution}.";
        }

        if ($enrollments->isNotEmpty()) {
            $programs = $enrollments->map(fn($e) => $e->internship?->title)
                ->filter()
                ->unique()
                ->take(3);
            if ($programs->isNotEmpty()) {
                $parts[] = "Completed practical internships in " . $programs->join(', ') . ".";
            }
        }

        $skills = $this->getSkills($user);
        if (!empty($skills)) {
            $topSkills = collect($skills)->pluck('name')->take(5)->join(', ');
            $parts[] = "Skilled in {$topSkills}.";
        }

        return implode(' ', $parts);
    }

    /**
     * Get education from user's profile.
     */
    public function getEducation(User $user): array
    {
        if (empty(trim($user->institution ?? '')) && empty(trim($user->degree ?? ''))) {
            return [];
        }

        return [
            [
                'id' => Resume::generateEntryId(),
                'institution' => $user->institution ?? '',
                'degree' => $user->degree ?? '',
                'field' => null,
                'start_date' => null,
                'end_date' => null,
                'description' => null,
                'order' => 0,
            ],
        ];
    }

    /**
     * Get experience — derived from completed internships.
     */
    public function getExperience(User $user): array
    {
        $completedEnrollments = $user->enrollments()
            ->where('status', 'completed')
            ->with('internship')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Single pre-aggregated query for approved task counts across internships (eliminates N+1)
        $approvedCounts = $user->submissions()
            ->where('status', 'approved')
            ->selectRaw('internship_id, count(*) as count')
            ->groupBy('internship_id')
            ->pluck('count', 'internship_id');

        return $completedEnrollments->map(function ($enrollment, $index) use ($approvedCounts) {
            $internship = $enrollment->internship;
            $internshipTitle = $internship?->title ?? 'Internship';
            $approvedCount = $internship ? ($approvedCounts[$internship->id] ?? 0) : 0;

            return [
                'id' => Resume::generateEntryId(),
                'company' => 'InternProven',
                'position' => $internshipTitle . ' (Virtual Internship)',
                'start_date' => $enrollment->created_at?->toDateString(),
                'end_date' => $enrollment->updated_at?->toDateString(),
                'current' => false,
                'description' => $this->generateInternshipDescription($internship, (int) $approvedCount),
                'order' => $index,
            ];
        })->values()->toArray();
    }

    /**
     * Generate a description for an internship experience entry.
     */
    private function generateInternshipDescription($internship, int $approvedCount = 0): string
    {
        $parts = [];

        if ($internship && $internship->description) {
            $parts[] = Str::limit(strip_tags($internship->description), 200);
        } elseif ($internship && $internship->short_description) {
            $parts[] = Str::limit(strip_tags($internship->short_description), 200);
        }

        if ($approvedCount > 0) {
            $parts[] = "Completed {$approvedCount} practical tasks with admin review and approval.";
        }

        return implode(' ', $parts);
    }

    /**
     * Get skills — aggregated from certificates' skills_demonstrated and user profile.
     */
    public function getSkills(User $user): array
    {
        $certificates = $user->certificates()->get(['skills_demonstrated']);

        $skillCounts = [];
        foreach ($certificates as $cert) {
            $skills = $cert->skills_demonstrated ?? [];
            if (is_array($skills)) {
                foreach ($skills as $skill) {
                    if (is_string($skill) && trim($skill) !== '') {
                        $s = trim($skill);
                        if (!isset($skillCounts[$s])) {
                            $skillCounts[$s] = 0;
                        }
                        $skillCounts[$s]++;
                    }
                }
            }
        }

        // If user has profile skills and no certificates, include profile skills
        if (empty($skillCounts) && is_array($user->skills)) {
            foreach ($user->skills as $skill) {
                if (is_string($skill) && trim($skill) !== '') {
                    $s = trim($skill);
                    $skillCounts[$s] = 1;
                }
            }
        }

        $result = [];
        $index = 0;
        foreach ($skillCounts as $skill => $count) {
            $result[] = [
                'id' => Resume::generateEntryId(),
                'name' => $skill,
                'category' => $this->categorizeSkill($skill),
                'order' => $index++,
            ];
        }

        // Sort by count descending, then alphabetically
        usort($result, function ($a, $b) use ($skillCounts) {
            $countA = $skillCounts[$a['name']] ?? 0;
            $countB = $skillCounts[$b['name']] ?? 0;
            if ($countA !== $countB) {
                return $countB - $countA;
            }
            return strcmp($a['name'], $b['name']);
        });

        // Re-index order
        foreach ($result as $i => &$item) {
            $item['order'] = $i;
        }

        return $result;
    }

    /**
     * Categorize a skill into a professional category.
     */
    public function categorizeSkill(string $skill): string
    {
        $skill_lower = strtolower($skill);

        $categories = [
            'Programming Languages' => ['javascript', 'python', 'php', 'java', 'c++', 'c#', 'ruby', 'go', 'typescript', 'swift', 'kotlin'],
            'Web Development' => ['html', 'css', 'react', 'vue', 'angular', 'laravel', 'django', 'node', 'express', 'tailwind', 'bootstrap', 'wordpress'],
            'Databases' => ['mysql', 'postgresql', 'mongodb', 'redis', 'sql', 'sqlite', 'firebase'],
            'Tools & DevOps' => ['git', 'github', 'docker', 'kubernetes', 'aws', 'linux', 'jenkins', 'ci/cd'],
            'Data & Analytics' => ['data analysis', 'pandas', 'numpy', 'excel', 'tableau', 'power bi', 'statistics'],
            'Design' => ['figma', 'photoshop', 'illustrator', 'ui/ux', 'design', 'canva'],
            'Marketing' => ['seo', 'social media', 'content', 'email marketing', 'google analytics', 'ads'],
            'Business' => ['business analysis', 'project management', 'strategy', 'operations', 'research', 'market sizing', 'business model', 'unit economics', 'pitch deck'],
            'Finance' => ['accounting', 'bookkeeping', 'financial analysis', 'taxation', 'auditing'],
            'Security' => ['cybersecurity', 'network security', 'penetration testing', 'cryptography'],
        ];

        foreach ($categories as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($skill_lower, $keyword)) {
                    return $category;
                }
            }
        }

        return 'Other';
    }

    /**
     * Get projects — derived from approved submissions.
     */
    public function getProjects(User $user): array
    {
        $submissions = $user->submissions()
            ->where('status', 'approved')
            ->with('task')
            ->orderBy('reviewed_at', 'desc')
            ->limit(20)
            ->get();

        return $submissions->map(function ($submission, $index) {
            $payload = $submission->submission_payload ?? [];
            $task = $submission->task;

            $description = null;
            if ($task && !empty($task->short_description)) {
                $description = Str::limit(strip_tags($task->short_description), 300);
            } elseif ($task && !empty($task->instructions)) {
                $description = Str::limit(strip_tags($task->instructions), 300);
            }

            $rawUrl = $payload['githubUrl'] ?? $payload['demoUrl'] ?? $payload['repo_url'] ?? null;
            $url = is_string($rawUrl) ? trim($rawUrl) : null;
            if ($url === '') {
                $url = null;
            } elseif ($url && !preg_match('/^[a-z][a-z0-9+.-]*:/i', $url) && preg_match('/^[^\s\/]+\.[^\s]+$/i', $url)) {
                $url = 'https://' . ltrim($url, '/');
            }

            return [
                'id' => Resume::generateEntryId(),
                'title' => $task->title ?? 'Untitled Project',
                'description' => $description,
                'url' => $url,
                'technologies' => [],
                'date' => $submission->reviewed_at ? substr($submission->reviewed_at, 0, 10) : null,
                'order' => $index,
            ];
        })->values()->toArray();
    }

    /**
     * Get certifications — from certificates table.
     */
    public function getCertifications(User $user): array
    {
        return $user->certificates()
            ->orderBy('issued_date', 'desc')
            ->get()
            ->map(function ($cert, $index) {
                return [
                    'id' => Resume::generateEntryId(),
                    'name' => $cert->program_title . ' Certificate',
                    'issuer' => 'InternProven',
                    'date' => $cert->issued_date,
                    'credential_id' => $cert->credential_id,
                    'url' => route('certificates.verify', $cert->credential_id),
                    'order' => $index,
                ];
            })
            ->toArray();
    }

    /**
     * Create a new resume with auto-filled data.
     */
    public function createAutoFilledResume(User $user, string $title = 'My Resume', string $template = 'modern'): Resume
    {
        $resume = new Resume([
            'user_id' => $user->id,
            'title' => $title,
            'template' => $template,
        ]);

        $this->autoFill($resume);
        $resume->save();

        return $resume->fresh();
    }

    /**
     * Re-auto-fill an existing resume.
     */
    public function refreshAll(Resume $resume): Resume
    {
        return $this->autoFill($resume);
    }

    /**
     * Get a preview of what auto-fill would produce, without saving.
     */
    public function previewAutoFill(User $user): array
    {
        $tempResume = new Resume(['user_id' => $user->id]);
        $this->autoFill($tempResume);

        return [
            'personal_info' => $tempResume->personal_info,
            'summary' => $tempResume->summary,
            'education' => $tempResume->education,
            'experience' => $tempResume->experience,
            'skills' => $tempResume->skills,
            'projects' => $tempResume->projects,
            'certifications' => $tempResume->certifications,
        ];
    }
}

