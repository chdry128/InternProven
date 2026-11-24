<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Submission;
use App\Models\Task;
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
        $user = $request->user();
        $selectedProgramSlug = $request->query('program');

        // 1. Enrolled programs for this authenticated user
        $enrollments = Enrollment::with([
            'internship',
            'curriculumVersion.tasks' => function ($q) {
                $q->orderBy('task_number', 'asc');
            },
            'internship.tasks' => function ($q) {
                $q->orderBy('task_number', 'asc');
            }
        ])
            ->where('user_id', $user->id)
            ->get();

        $userSubmissions = Submission::where('user_id', $user->id)->get();

        $enrolledPrograms = $enrollments->map(function ($enrollment) use ($userSubmissions) {
            $program = $enrollment->internship;
            if (! $program) {
                return null;
            }

            // Scoped version tasks: use enrollment's curriculum version tasks if assigned
            $tasks = ($enrollment->curriculumVersion && $enrollment->curriculumVersion->tasks->isNotEmpty())
                ? $enrollment->curriculumVersion->tasks
                : $program->tasks;

            $subs = $userSubmissions->where('internship_id', $program->id);
            $approvedTaskIds = $subs->where('status', 'approved')->pluck('task_id')->toArray();
            $revisionSub = $subs->where('status', 'revision_requested')->first();
            $underReviewSub = $subs->whereIn('status', ['submitted', 'under_review'])->first();

            $nextTaskId = null;
            $nextTaskTitle = null;
            $nextNote = 'Continue program';

            if ($revisionSub) {
                $revTask = $tasks->firstWhere('id', $revisionSub->task_id);
                $nextTaskId = $revTask?->id;
                $nextTaskTitle = $revTask ? "Task {$revTask->task_number} — {$revTask->title}" : 'Task revision required';
                $nextNote = $revTask ? "Action required: Revise Task {$revTask->task_number}" : 'Action required: Task revision';
            } elseif ($underReviewSub) {
                $revTask = $tasks->firstWhere('id', $underReviewSub->task_id);
                $nextTaskId = $revTask?->id;
                $nextTaskTitle = $revTask ? "Task {$revTask->task_number} — {$revTask->title}" : 'Deliverable under review';
                $nextNote = $revTask ? "Task {$revTask->task_number} under review" : 'Deliverable under review';
            } else {
                $nextTask = $tasks->whereNotIn('id', $approvedTaskIds)->first();
                if ($nextTask) {
                    $nextTaskId = $nextTask->id;
                    $nextTaskTitle = "Task {$nextTask->task_number} — {$nextTask->title}";
                    $nextNote = "Next: Task {$nextTask->task_number} — {$nextTask->title}";
                } else {
                    $isZeroTasks = $tasks->isEmpty();
                    $nextTaskTitle = $isZeroTasks ? 'Curriculum in preparation' : 'All tasks completed';
                    $nextNote = $isZeroTasks ? 'Curriculum in preparation' : 'All tasks completed';
                }
            }

            $statusKey = $enrollment->status === 'completed'
                ? 'completed'
                : ($underReviewSub ? 'awaiting' : 'in_progress');

            return [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'level' => $program->level,
                'batchName' => $enrollment->curriculumVersion?->batch_name ?? 'Batch 01',
                'batchNumber' => $enrollment->curriculumVersion?->batch_number ?? 1,
                'totalTasks' => $tasks->count() > 0 ? $tasks->count() : $program->total_tasks,
                'completedTasks' => (int) $enrollment->completed_tasks,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'status' => $statusKey,
                'progressPercent' => (float) $enrollment->progress_percent,
                'featured' => (bool) $program->featured,
                'recommended' => (bool) $program->recommended,
                'nextTaskTitle' => $nextTaskTitle,
                'nextTaskId' => $nextTaskId,
                'nextNote' => $nextNote,
                'description' => $program->description,
                'learningOutcomes' => $program->learning_outcomes ?? [],
                'prerequisites' => $program->prerequisites ?? [],
                'instructor' => [
                    'name' => $program->instructor_name,
                    'title' => $program->instructor_title,
                    'organization' => $program->instructor_organization,
                ],
            ];
        })->filter()->values();

        // 2. Active Featured program deterministic selection:
        // a. If requested by slug in URL
        // b. If student has program with pending revision
        // c. First in-progress program
        // d. First enrolled program
        $featuredProgram = null;
        if ($selectedProgramSlug) {
            $featuredProgram = $enrolledPrograms->firstWhere('slug', $selectedProgramSlug);
        }
        if (! $featuredProgram) {
            $featuredProgram = $enrolledPrograms->first(fn ($p) => str_contains($p['nextNote'] ?? '', 'Action required'))
                ?? $enrolledPrograms->firstWhere('status', 'in_progress')
                ?? $enrolledPrograms->first()
                ?? null;
        }

        // 3. Next priority task (scoped strictly to the selected featured program)
        $nextTask = null;
        if ($featuredProgram) {
            $matchingEnrollment = $enrollments->firstWhere('internship_id', $featuredProgram['id']);
            $programModel = $matchingEnrollment?->internship ?? Internship::with(['tasks' => function ($q) {
                $q->orderBy('task_number', 'asc');
            }])->find($featuredProgram['id']);

            if ($programModel) {
                $approvedTaskIds = $userSubmissions->where('internship_id', $programModel->id)
                    ->where('status', 'approved')
                    ->pluck('task_id')
                    ->toArray();

                $revisionSub = $userSubmissions->where('internship_id', $programModel->id)
                    ->where('status', 'revision_requested')
                    ->first();

                $nextTaskModel = null;
                if ($revisionSub) {
                    $nextTaskModel = $programModel->tasks->firstWhere('id', $revisionSub->task_id);
                } else {
                    $nextTaskModel = $programModel->tasks->whereNotIn('id', $approvedTaskIds)->first()
                        ?? $programModel->tasks->last();
                }

                if ($nextTaskModel) {
                    $userSub = $userSubmissions->where('task_id', $nextTaskModel->id)->first();

                    $nextTask = [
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
                        'status' => $userSub ? $userSub->status : 'in_progress',
                    ];
                }
            }
        }

        // 4. Recommended programs (filtered to un-enrolled programs where possible)
        $enrolledIds = $enrollments->pluck('internship_id')->toArray();
        $recommendedPrograms = Internship::where('recommended', true)
            ->whereNotIn('id', $enrolledIds)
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

        // 5. Upcoming deadlines (derived from student's enrolled incomplete tasks)
        $deadlines = [];
        if ($enrollments->isNotEmpty()) {
            $enrolledInternshipIds = $enrollments->pluck('internship_id')->toArray();
            $approvedTaskIds = Submission::where('user_id', $user->id)
                ->where('status', 'approved')
                ->pluck('task_id')
                ->toArray();

            $deadlines = Task::whereIn('internship_id', $enrolledInternshipIds)
                ->whereNotIn('id', $approvedTaskIds)
                ->orderBy('task_number', 'asc')
                ->take(3)
                ->get()
                ->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'title' => $t->title,
                        'dueDate' => $t->due_date ? 'Due ' . $t->due_date->format('M j') : 'Due in ' . ($t->due_in_days ?? 4) . ' days',
                        'daysLeftText' => ($t->due_in_days ?? 4) . ' days left',
                        'isUrgent' => ($t->due_in_days ?? 4) <= 3,
                    ];
                })
                ->toArray();
        }

        // 6. User metrics & progress stats
        $awaitingReviewCount = Submission::where('user_id', $user->id)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();

        $needsRevisionCount = Submission::where('user_id', $user->id)
            ->where('status', 'revision_requested')
            ->count();

        $totalCompletedTasks = $enrollments->sum('completed_tasks');
        $hoursLearned = $totalCompletedTasks * 6; // Dynamic: 6 hours per completed task milestone

        $stats = [
            'activeCount' => $enrollments->where('status', 'in_progress')->count() + $enrollments->where('status', 'enrolled')->count(),
            'completedCount' => $enrollments->where('status', 'completed')->count(),
            'awaitingReviewCount' => $awaitingReviewCount,
            'needsRevisionCount' => $needsRevisionCount,
            'hoursLearned' => $hoursLearned,
            'certificatesCount' => Certificate::where('user_id', $user->id)->count(),
        ];

        // 7. Recent notifications / activity
        $recentNotifications = Notification::where('user_id', $user->id)
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'type' => $n->type,
                    'title' => $n->title,
                    'message' => $n->message,
                    'timestamp' => $n->created_at->diffForHumans(),
                    'isRead' => (bool) $n->is_read,
                    'linkPath' => $n->link_path,
                    'actionText' => $n->action_text,
                ];
            });

        // 8. User Profile
        $userProfile = [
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
        ];

        return Inertia::render('student/Dashboard', [
            'user' => $userProfile,
            'featuredProgram' => $featuredProgram,
            'enrolledPrograms' => $enrolledPrograms,
            'selectedProgramSlug' => $selectedProgramSlug,
            'nextTask' => $nextTask,
            'recommendedPrograms' => $recommendedPrograms,
            'deadlines' => $deadlines,
            'stats' => $stats,
            'notifications' => $recentNotifications,
            'isAdminViewing' => $user->role === 'admin',
        ]);
    }
}
