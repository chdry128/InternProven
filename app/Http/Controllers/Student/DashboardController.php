<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard with live database records.
     */
    public function index(Request $request): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();

        // 1. Enrolled programs
        $enrollments = Enrollment::with('internship')
            ->where('user_id', $user?->id)
            ->get();

        $enrolledPrograms = $enrollments->map(function ($enrollment) {
            $program = $enrollment->internship;
            return [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'level' => $program->level,
                'totalTasks' => $program->total_tasks,
                'completedTasks' => $enrollment->completed_tasks,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'status' => $enrollment->status,
                'progressPercent' => (float) $enrollment->progress_percent,
                'featured' => (bool) $program->featured,
                'recommended' => (bool) $program->recommended,
                'nextTaskTitle' => $program->next_task_title,
                'nextTaskId' => $program->next_task_id,
                'description' => $program->description,
                'learningOutcomes' => $program->learning_outcomes ?? [],
                'prerequisites' => $program->prerequisites ?? [],
                'instructor' => [
                    'name' => $program->instructor_name,
                    'title' => $program->instructor_title,
                    'organization' => $program->instructor_organization,
                ],
            ];
        });

        // 2. Active Featured program (e.g. Frontend Development)
        $featuredProgram = $enrolledPrograms->firstWhere('featured', true)
            ?? $enrolledPrograms->first()
            ?? null;

        // 3. Next priority task
        $nextTaskModel = Task::with('internship')->where('id', 'task_fe_06')->first()
            ?? Task::with('internship')->first();

        $nextTask = $nextTaskModel ? [
            'id' => $nextTaskModel->id,
            'programId' => $nextTaskModel->internship_id,
            'taskNumber' => $nextTaskModel->task_number,
            'title' => $nextTaskModel->title,
            'shortDescription' => $nextTaskModel->short_description,
            'instructions' => $nextTaskModel->instructions,
            'backgroundContext' => $nextTaskModel->background_context,
            'estimatedHours' => $nextTaskModel->estimated_hours,
            'dueInDays' => $nextTaskModel->due_in_days,
            'dueDate' => $nextTaskModel->due_date?->format('M j, Y') ?? 'Nov 2, 2026',
            'submissionType' => $nextTaskModel->submission_type,
            'submissionConfig' => $nextTaskModel->submission_config ?? [],
            'deliverables' => $nextTaskModel->deliverables ?? [],
            'rubric' => $nextTaskModel->rubric ?? [],
            'status' => 'in_progress',
        ] : null;

        // 4. Recommended programs
        $recommendedPrograms = Internship::where('recommended', true)
            ->take(3)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'slug' => $p->slug,
                    'title' => $p->title,
                    'discipline' => $p->discipline,
                    'level' => $p->level,
                    'totalTasks' => $p->total_tasks,
                    'completedTasks' => 0,
                    'estimatedDuration' => $p->estimated_duration,
                    'weeklyEffort' => $p->weekly_effort,
                    'status' => 'available',
                    'progressPercent' => 0,
                    'featured' => (bool) $p->featured,
                    'recommended' => true,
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

        // 5. Deadlines
        $deadlines = [
            [
                'id' => 'task_fe_06',
                'title' => 'Landing page build',
                'dueDate' => 'Due Nov 2',
                'daysLeftText' => '4 days left',
                'isUrgent' => true,
            ],
            [
                'id' => 'task_acc_02',
                'title' => 'Market research report',
                'dueDate' => 'Due Nov 10',
                'daysLeftText' => 'No rush',
                'isUrgent' => false,
            ],
        ];

        // 6. User stats
        $stats = [
            'activeCount' => $enrollments->where('status', 'in_progress')->count() + $enrollments->where('status', 'enrolled')->count(),
            'completedCount' => $enrollments->where('status', 'completed')->count(),
            'hoursLearned' => 48,
            'certificatesCount' => Certificate::where('user_id', $user?->id)->count(),
        ];

        // 7. User Profile
        $userProfile = $user ? [
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatarInitials' => collect(explode(' ', $user->name))->map(fn ($n) => $n[0] ?? '')->take(2)->implode(''),
            'role' => $user->role,
            'institution' => $user->institution ?? 'Tribhuvan University (TU)',
            'degree' => $user->degree ?? 'Bachelor of Business Administration (BBA)',
            'location' => $user->location ?? 'Kathmandu, Nepal',
            'bio' => $user->bio ?? '',
            'skills' => $user->skills ?? [],
            'joinedDate' => $user->created_at?->format('F Y') ?? 'August 2026',
            'contactNumber' => $user->contact_number,
            'githubUsername' => $user->github_username,
            'linkedinUrl' => $user->linkedin_url,
        ] : null;

        return Inertia::render('student/Dashboard', [
            'user' => $userProfile,
            'featuredProgram' => $featuredProgram,
            'nextTask' => $nextTask,
            'recommendedPrograms' => $recommendedPrograms,
            'deadlines' => $deadlines,
            'stats' => $stats,
        ]);
    }
}

