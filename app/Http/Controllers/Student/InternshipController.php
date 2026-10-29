<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class InternshipController extends Controller
{
    /**
     * Display the multi-disciplinary catalog.
     */
    public function explore(Request $request): Response
    {
        $user = $request->user();
        $selectedDiscipline = $request->query('discipline', 'All');
        $search = $request->query('search');

        $query = Internship::with('tasks');

        if ($selectedDiscipline && $selectedDiscipline !== 'All') {
            $query->where('discipline', $selectedDiscipline);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('discipline', 'like', "%{$search}%");
            });
        }

        $enrolledInternshipIds = Enrollment::where('user_id', $user->id)
            ->pluck('internship_id')
            ->toArray();

        $programs = $query->get()->map(function ($p) use ($enrolledInternshipIds) {
            $isEnrolled = in_array($p->id, $enrolledInternshipIds);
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
                'status' => $isEnrolled ? 'enrolled' : 'available',
                'progressPercent' => 0,
                'featured' => (bool) $p->featured,
                'recommended' => (bool) $p->recommended,
                'description' => $p->description,
                'learningOutcomes' => $p->learning_outcomes ?? [],
                'prerequisites' => $p->prerequisites ?? [],
                'instructor' => [
                    'name' => $p->instructor_name,
                    'title' => $p->instructor_title,
                    'organization' => $p->instructor_organization,
                ],
                'isEnrolled' => $isEnrolled,
            ];
        });

        $disciplines = Internship::distinct()->pluck('discipline')->values();

        return Inertia::render('student/ExploreInternships', [
            'programs' => $programs,
            'disciplines' => $disciplines,
            'filters' => [
                'discipline' => $selectedDiscipline,
                'search' => $search ?: '',
            ],
        ]);
    }

    /**
     * Display detailed syllabus and milestones for a specific program.
     */
    public function show(Request $request, string $slug = 'frontend-development-internship'): Response
    {
        $user = $request->user();
        $programModel = Internship::with(['tasks' => function ($q) {
            $q->orderBy('task_number', 'asc');
        }])->where('slug', $slug)->first()
            ?? Internship::with(['tasks' => function ($q) {
                $q->orderBy('task_number', 'asc');
            }])->where('id', $slug)->firstOrFail();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('internship_id', $programModel->id)
            ->first();

        $isEnrolled = $enrollment !== null;

        // Fetch user's submissions for tasks in this program to compute real status
        $userSubmissions = Submission::where('user_id', $user->id)
            ->where('internship_id', $programModel->id)
            ->get()
            ->keyBy('task_id');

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

        // DYNAMIC STATUS COMPUTATION: Eliminates Bug A completely
        $tasks = $programModel->tasks->map(function ($task) use ($userSubmissions, $isEnrolled) {
            $sub = $userSubmissions->get($task->id);

            $status = 'locked';
            if ($sub) {
                $status = match ($sub->status) {
                    'approved' => 'approved',
                    'revision_requested' => 'revision_requested',
                    'under_review', 'submitted' => 'in_progress',
                    default => 'in_progress',
                };
            } elseif ($isEnrolled) {
                $status = 'available';
            }

            return [
                'id' => $task->id,
                'number' => $task->task_number,
                'title' => $task->title,
                'submissionType' => match ($task->submission_type) {
                    'github_url' => 'GitHub URL',
                    'code' => 'Code submission',
                    'spreadsheet' => 'Spreadsheet (.xlsx)',
                    'cybersecurity_report' => 'Security report',
                    'written_answer' => 'Executive brief',
                    default => 'File upload',
                },
                'icon' => match ($task->submission_type) {
                    'github_url' => 'link',
                    'code' => 'code',
                    'spreadsheet' => 'table_chart',
                    'cybersecurity_report' => 'security',
                    'written_answer' => 'edit_note',
                    default => 'upload_file',
                },
                'status' => $status,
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
     * Enroll authenticated user in an internship with transactional integrity.
     */
    public function enroll(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'student') {
            return back()->with('error', 'Only students can enroll in internship programs.');
        }

        $internship = Internship::findOrFail($id);

        DB::transaction(function () use ($user, $internship) {
            Enrollment::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'internship_id' => $internship->id,
                ],
                [
                    'status' => 'in_progress',
                    'progress_percent' => 0.0,
                    'completed_tasks' => 0,
                    'enrolled_at' => now(),
                ]
            );
        });

        return redirect()->route('internships.my')->with('success', "Enrolled in {$internship->title} successfully!");
    }

    /**
     * Display enrolled internships for the authenticated user.
     */
    public function myInternships(Request $request): Response
    {
        $user = $request->user();

        $enrollments = Enrollment::with('internship.tasks')
            ->where('user_id', $user->id)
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

        return Inertia::render('student/MyInternships', [
            'enrolledPrograms' => $enrolledPrograms,
        ]);
    }
}
