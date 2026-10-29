<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InternshipController extends Controller
{
    /**
     * Explore available programs across all disciplines.
     */
    public function explore(Request $request): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        $enrolledIds = Enrollment::where('user_id', $user?->id)->pluck('internship_id')->toArray();

        $programs = Internship::all()->map(function ($p) use ($enrolledIds) {
            $isEnrolled = in_array($p->id, $enrolledIds);
            return [
                'id' => $p->id,
                'slug' => $p->slug,
                'title' => $p->title,
                'discipline' => $p->discipline,
                'level' => $p->level,
                'totalTasks' => $p->total_tasks,
                'completedTasks' => $isEnrolled ? 5 : 0,
                'estimatedDuration' => $p->estimated_duration,
                'weeklyEffort' => $p->weekly_effort,
                'status' => $isEnrolled ? 'enrolled' : 'available',
                'progressPercent' => $isEnrolled ? 62.5 : 0,
                'featured' => (bool) $p->featured,
                'recommended' => (bool) $p->recommended,
                'nextTaskTitle' => $p->next_task_title,
                'nextTaskId' => $p->next_task_id,
                'description' => $p->description,
                'learningOutcomes' => $p->learning_outcomes ?? [],
                'prerequisites' => $p->prerequisites ?? [],
                'instructor' => [
                    'name' => $p->instructor_name,
                    'title' => $p->instructor_title,
                    'organization' => $p->instructor_organization,
                ],
            ];
        });

        return Inertia::render('student/ExploreInternships', [
            'programs' => $programs,
        ]);
    }

    /**
     * Program detail view with syllabus and learning outcomes.
     */
    public function show(Request $request, string $slug = 'frontend-development-internship'): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        $programModel = Internship::with('tasks')->where('slug', $slug)->first()
            ?? Internship::with('tasks')->first();

        $enrollment = Enrollment::where('user_id', $user?->id)
            ->where('internship_id', $programModel->id)
            ->first();

        $isEnrolled = $enrollment !== null;

        $program = [
            'id' => $programModel->id,
            'slug' => $programModel->slug,
            'title' => $programModel->title,
            'discipline' => $programModel->discipline,
            'level' => $programModel->level,
            'totalTasks' => $programModel->total_tasks,
            'completedTasks' => $enrollment?->completed_tasks ?? 0,
            'estimatedDuration' => $programModel->estimated_duration,
            'weeklyEffort' => $programModel->weekly_effort,
            'status' => $enrollment?->status ?? 'available',
            'progressPercent' => (float) ($enrollment?->progress_percent ?? 0),
            'featured' => (bool) $programModel->featured,
            'recommended' => (bool) $programModel->recommended,
            'nextTaskTitle' => $programModel->next_task_title,
            'nextTaskId' => $programModel->next_task_id,
            'description' => $programModel->description,
            'learningOutcomes' => $programModel->learning_outcomes ?? [],
            'prerequisites' => $programModel->prerequisites ?? [],
            'instructor' => [
                'name' => $programModel->instructor_name,
                'title' => $programModel->instructor_title,
                'organization' => $programModel->instructor_organization,
            ],
        ];

        $tasks = $programModel->tasks->map(function ($task) {
            return [
                'number' => $task->task_number,
                'title' => $task->title,
                'submissionType' => match ($task->submission_type) {
                    'github_url' => 'GitHub URL',
                    'code' => 'Code submission',
                    'spreadsheet' => 'Spreadsheet (.xlsx)',
                    'cybersecurity_report' => 'Security report',
                    default => 'File upload',
                },
                'icon' => match ($task->submission_type) {
                    'github_url' => 'link',
                    'code' => 'code',
                    'spreadsheet' => 'table_chart',
                    'cybersecurity_report' => 'security',
                    default => 'upload_file',
                },
                'status' => $task->task_number <= 5 ? 'approved' : ($task->task_number === 6 ? 'in_progress' : 'locked'),
            ];
        });

        return Inertia::render('student/InternshipDetail', [
            'slug' => $slug,
            'program' => $program,
            'tasks' => $tasks,
            'isEnrolled' => $isEnrolled,
        ]);
    }

    /**
     * Enroll authenticated user in an internship.
     */
    public function enroll(Request $request, string $id): RedirectResponse
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        $internship = Internship::findOrFail($id);

        Enrollment::firstOrCreate(
            [
                'user_id' => $user->id,
                'internship_id' => $internship->id,
            ],
            [
                'status' => 'enrolled',
                'progress_percent' => 0.00,
                'completed_tasks' => 0,
                'enrolled_at' => now(),
            ]
        );

        return back()->with('success', "You have enrolled in {$internship->title}!");
    }

    /**
     * Display enrolled programs for student.
     */
    public function myInternships(Request $request): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();

        $enrolledPrograms = Enrollment::with('internship')
            ->where('user_id', $user?->id)
            ->get()
            ->map(function ($enr) {
                $p = $enr->internship;
                $statusKey = $enr->status === 'completed' ? 'completed' : ($enr->status === 'in_progress' ? 'in-progress' : 'awaiting');
                return [
                    'id' => (string) $enr->id,
                    'slug' => $p->slug,
                    'discipline' => $p->discipline,
                    'title' => $p->title,
                    'subtitle' => $p->description,
                    'progressPercent' => (float) $enr->progress_percent,
                    'completedTasks' => $enr->completed_tasks,
                    'totalTasks' => $p->total_tasks,
                    'status' => $statusKey,
                    'statusLabel' => ucfirst(str_replace('_', ' ', $enr->status)),
                    'statusColorClass' => $enr->status === 'completed'
                        ? 'bg-emerald-50 text-emerald-800'
                        : 'bg-surface-container text-on-secondary-container',
                    'nextNote' => $p->next_task_title ? "Next: {$p->next_task_title}" : 'All tasks completed',
                    'isCertificateIssued' => $enr->status === 'completed',
                ];
            });

        return Inertia::render('student/MyInternships', [
            'enrolledPrograms' => $enrolledPrograms,
        ]);
    }
}

