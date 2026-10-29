<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProgramManagementController extends Controller
{
    /**
     * Display a listing of all internship programs.
     */
    public function index(Request $request): Response
    {
        $disciplineFilter = $request->query('discipline');
        $search = $request->query('search');

        $query = Internship::withCount(['tasks', 'enrollments']);

        if ($disciplineFilter && $disciplineFilter !== 'All') {
            $query->where('discipline', $disciplineFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('discipline', 'like', "%{$search}%");
            });
        }

        $programs = $query->get()->map(function ($program) {
            $completedEnrollments = Enrollment::where('internship_id', $program->id)
                ->where('status', 'completed')
                ->count();

            return [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'level' => $program->level,
                'totalTasks' => $program->tasks_count,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'description' => $program->description,
                'instructorName' => $program->instructor_name,
                'instructorTitle' => $program->instructor_title,
                'featured' => (bool) $program->featured,
                'recommended' => (bool) $program->recommended,
                'enrollmentsCount' => $program->enrollments_count,
                'completedCount' => $completedEnrollments,
            ];
        });

        $totalEnrollments = Enrollment::count();
        $totalCompleted = Enrollment::where('status', 'completed')->count();
        $disciplines = Internship::distinct()->pluck('discipline')->values();

        return Inertia::render('admin/ProgramsList', [
            'programs' => $programs,
            'stats' => [
                'totalPrograms' => Internship::count(),
                'totalEnrollments' => $totalEnrollments,
                'totalCompleted' => $totalCompleted,
                'activeDisciplines' => $disciplines->count(),
            ],
            'disciplines' => $disciplines,
            'filters' => [
                'discipline' => $disciplineFilter ?: 'All',
                'search' => $search ?: '',
            ],
        ]);
    }

    /**
     * Display the specified program with its tasks and enrolled students.
     */
    public function show(string $id): Response
    {
        $program = Internship::with(['tasks' => function ($q) {
            $q->orderBy('task_number', 'asc');
        }, 'enrollments.user'])->where('id', $id)->orWhere('slug', $id)->firstOrFail();

        $enrolledStudents = $program->enrollments->map(function ($enrollment) {
            return [
                'id' => $enrollment->id,
                'studentName' => $enrollment->user->name,
                'studentEmail' => $enrollment->user->email,
                'status' => $enrollment->status,
                'completedTasks' => $enrollment->completed_tasks,
                'progressPercent' => (float) $enrollment->progress_percent,
                'enrolledAt' => $enrollment->enrolled_at?->format('M d, Y'),
            ];
        });

        $tasks = $program->tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'taskNumber' => $task->task_number,
                'title' => $task->title,
                'shortDescription' => $task->short_description,
                'instructions' => $task->instructions,
                'estimatedHours' => $task->estimated_hours,
                'submissionType' => $task->submission_type,
                'rubric' => $task->rubric ?? [],
                'deliverables' => $task->deliverables ?? [],
            ];
        });

        return Inertia::render('admin/ProgramDetail', [
            'program' => [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'level' => $program->level,
                'totalTasks' => $program->total_tasks,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'description' => $program->description,
                'learningOutcomes' => $program->learning_outcomes ?? [],
                'prerequisites' => $program->prerequisites ?? [],
                'instructorName' => $program->instructor_name,
                'instructorTitle' => $program->instructor_title,
                'instructorOrganization' => $program->instructor_organization,
                'tasks' => $tasks,
                'enrolledStudents' => $enrolledStudents,
            ],
        ]);
    }

    /**
     * Store a newly created internship program.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'discipline' => 'required|string|max:100',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'description' => 'required|string',
            'estimated_duration' => 'nullable|string',
            'weekly_effort' => 'nullable|string',
            'instructor_name' => 'nullable|string',
            'instructor_title' => 'nullable|string',
            'instructor_organization' => 'nullable|string',
            'learning_outcomes' => 'nullable|array',
            'prerequisites' => 'nullable|array',
        ]);

        $slug = Str::slug($validated['title']);
        if (Internship::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        $id = 'int_' . strtolower(Str::random(8));

        Internship::create([
            'id' => $id,
            'slug' => $slug,
            'title' => $validated['title'],
            'discipline' => $validated['discipline'],
            'level' => $validated['level'],
            'total_tasks' => 0,
            'estimated_duration' => $validated['estimated_duration'] ?? '4-6 weeks',
            'weekly_effort' => $validated['weekly_effort'] ?? '6-8 hrs/week',
            'description' => $validated['description'],
            'learning_outcomes' => $validated['learning_outcomes'] ?? [],
            'prerequisites' => $validated['prerequisites'] ?? [],
            'instructor_name' => $validated['instructor_name'] ?? 'Academic Board',
            'instructor_title' => $validated['instructor_title'] ?? 'Program Supervisor',
            'instructor_organization' => $validated['instructor_organization'] ?? 'Pathway Academic Network',
            'featured' => false,
            'recommended' => false,
        ]);

        return redirect()->back()->with('success', "Program '{$validated['title']}' created successfully.");
    }

    /**
     * Update an internship program.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $program = Internship::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'discipline' => 'required|string|max:100',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'description' => 'required|string',
            'estimated_duration' => 'nullable|string',
            'weekly_effort' => 'nullable|string',
            'learning_outcomes' => 'nullable|array',
            'prerequisites' => 'nullable|array',
        ]);

        $program->update($validated);

        return redirect()->back()->with('success', "Program '{$program->title}' updated successfully.");
    }

    /**
     * Add a task to the internship program.
     */
    public function storeTask(Request $request, string $id): RedirectResponse
    {
        $program = Internship::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'instructions' => 'required|string',
            'submission_type' => 'required|string',
            'estimated_hours' => 'nullable',
            'rubric' => 'nullable|array',
            'deliverables' => 'nullable|array',
        ]);

        $nextNumber = ($program->tasks()->max('task_number') ?? 0) + 1;
        $taskId = 'task_' . strtolower(Str::random(8));

        Task::create([
            'id' => $taskId,
            'internship_id' => $program->id,
            'task_number' => $nextNumber,
            'title' => $validated['title'],
            'short_description' => $validated['short_description'],
            'instructions' => $validated['instructions'],
            'submission_type' => $validated['submission_type'],
            'estimated_hours' => isset($validated['estimated_hours']) ? (is_numeric($validated['estimated_hours']) ? $validated['estimated_hours'] . ' hours' : (string) $validated['estimated_hours']) : '4-6 hours',
            'rubric' => $validated['rubric'] ?? [
                ['criterion' => 'Requirements & Completeness', 'points' => 5],
                ['criterion' => 'Technical Execution & Accuracy', 'points' => 5],
                ['criterion' => 'Documentation & Structure', 'points' => 5],
            ],
            'deliverables' => $validated['deliverables'] ?? ['Completed deliverable per instructions'],
        ]);

        $program->increment('total_tasks');

        return redirect()->back()->with('success', "Task '{$validated['title']}' added to program.");
    }

    /**
     * Update an existing task.
     */
    public function updateTask(Request $request, string $taskId): RedirectResponse
    {
        $task = Task::findOrFail($taskId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'instructions' => 'required|string',
            'submission_type' => 'required|string',
            'estimated_hours' => 'nullable',
            'rubric' => 'nullable|array',
            'deliverables' => 'nullable|array',
        ]);

        $task->update($validated);

        return redirect()->back()->with('success', "Task '{$task->title}' updated successfully.");
    }
}

