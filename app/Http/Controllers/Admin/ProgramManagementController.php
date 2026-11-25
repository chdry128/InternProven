<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use App\Services\IndexNowService;
use App\Support\CanonicalUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
                'academicTier' => $program->academic_tier ?? 'bachelor',
                'status' => $program->status ?? 'published',
                'targetAudience' => $program->target_audience,
                'totalTasks' => $program->tasks_count,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'description' => $program->description,
                'shortDescription' => $program->short_description ?? '',
                'instructorName' => $program->instructor_name,
                'instructorTitle' => $program->instructor_title,
                'enrollmentFee' => (float) ($program->enrollment_fee ?? 0.00),
                'currency' => $program->currency ?? 'NPR',
                'isFree' => (float) ($program->enrollment_fee ?? 0.00) <= 0.00,
                'featured' => (bool) $program->featured,
                'isFeatured' => (bool) $program->is_featured,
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
                'studentPhone' => $enrollment->user->contact_number,
                'studentWhatsApp' => $enrollment->user->whatsapp_number,
                'country' => $enrollment->user->country,
                'city' => $enrollment->user->city,
                'currentYear' => $enrollment->user->current_year,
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
                'academicTier' => $program->academic_tier ?? 'bachelor',
                'academic_tier' => $program->academic_tier ?? 'bachelor',
                'status' => $program->status ?? 'published',
                'targetAudience' => $program->target_audience,
                'finalProjectTitle' => $program->final_project_title,
                'curriculumConnections' => $program->curriculum_connections,
                'totalTasks' => $program->total_tasks,
                'estimatedDuration' => $program->estimated_duration,
                'weeklyEffort' => $program->weekly_effort,
                'description' => $program->description,
                'shortDescription' => $program->short_description ?? '',
                'isFeatured' => (bool) $program->is_featured,
                'enrollmentFee' => (float) ($program->enrollment_fee ?? 0.00),
                'currency' => $program->currency ?? 'NPR',
                'isFree' => (float) ($program->enrollment_fee ?? 0.00) <= 0.00,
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
            'short_description' => 'nullable|string|max:255',
            'enrollment_fee' => 'nullable|numeric|min:0|max:999999.99',
            'currency' => 'nullable|string|in:NPR',
            'is_featured' => 'nullable|boolean',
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

        $internship = Internship::create([
            'id' => $id,
            'slug' => $slug,
            'title' => $validated['title'],
            'discipline' => $validated['discipline'],
            'level' => $validated['level'],
            'enrollment_fee' => (float) ($validated['enrollment_fee'] ?? 0.00),
            'currency' => $validated['currency'] ?? 'NPR',
            'total_tasks' => 0,
            'estimated_duration' => $validated['estimated_duration'] ?? '4-6 weeks',
            'weekly_effort' => $validated['weekly_effort'] ?? '6-8 hrs/week',
            'description' => $validated['description'],
            'short_description' => $validated['short_description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'learning_outcomes' => $validated['learning_outcomes'] ?? [],
            'prerequisites' => $validated['prerequisites'] ?? [],
            'instructor_name' => $validated['instructor_name'] ?? 'Academic Board',
            'instructor_title' => $validated['instructor_title'] ?? 'Program Supervisor',
            'instructor_organization' => $validated['instructor_organization'] ?? 'InternProven Academic Network',
            'featured' => false,
            'recommended' => false,
        ]);

        AuditLog::log('program.created', 'program', $internship->id, [
            'title' => $internship->title,
            'slug' => $internship->slug,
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
            'short_description' => 'nullable|string|max:255',
            'enrollment_fee' => 'nullable|numeric|min:0|max:999999.99',
            'currency' => 'nullable|string|in:NPR',
            'is_featured' => 'nullable|boolean',
            'estimated_duration' => 'nullable|string',
            'weekly_effort' => 'nullable|string',
            'academic_tier' => 'nullable|string|in:junior,bachelor',
            'status' => 'nullable|string|in:draft,published,archived',
            'target_audience' => 'nullable|string|max:150',
            'final_project_title' => 'nullable|string|max:255',
            'curriculum_connections' => 'nullable|array',
            'learning_outcomes' => 'nullable|array',
            'prerequisites' => 'nullable|array',
        ]);

        if ($request->has('is_featured')) {
            $validated['is_featured'] = $request->boolean('is_featured');
        }

        if ($request->has('enrollment_fee')) {
            $validated['enrollment_fee'] = (float) $request->input('enrollment_fee');
        }

        if ($request->has('currency')) {
            $validated['currency'] = $request->input('currency', 'NPR');
        }

        $program->update($validated);

        // Ensure all application caches for catalogs and homepage are purged immediately
        \Illuminate\Support\Facades\Cache::forget('featured_internships');
        \Illuminate\Support\Facades\Cache::forget('homepage_catalog_all');
        \Illuminate\Support\Facades\Cache::forget('internship_categories');
        \Illuminate\Support\Facades\Cache::forget('seo.sitemap.xml');
        if ($program->discipline) {
            \Illuminate\Support\Facades\Cache::forget("homepage_catalog_{$program->discipline}");
        }

        AuditLog::log('program.updated', 'program', $program->id, [
            'title' => $program->title,
            'enrollment_fee' => $program->enrollment_fee,
            'currency' => $program->currency,
            'academic_tier' => $program->academic_tier,
        ]);

        if (app()->environment('production') && ($program->status ?? 'published') === 'published' && $program->slug) {
            app(IndexNowService::class)->submitUrls([
                CanonicalUrl::forPath('/programs'),
                CanonicalUrl::forPath('/internships/' . $program->slug),
            ]);
        }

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
            'background_context' => 'nullable|string',
            'submission_type' => 'required|string',
            'submission_config' => 'nullable|array',
            'estimated_hours' => 'nullable',
            'rubric' => 'nullable|array',
            'deliverables' => 'nullable|array',
        ]);

        $nextNumber = ($program->tasks()->max('task_number') ?? 0) + 1;
        $taskId = 'task_' . strtolower(Str::random(8));

        $task = Task::create([
            'id' => $taskId,
            'internship_id' => $program->id,
            'task_number' => $nextNumber,
            'title' => $validated['title'],
            'short_description' => $validated['short_description'],
            'instructions' => $validated['instructions'],
            'background_context' => $validated['background_context'] ?? null,
            'submission_type' => $validated['submission_type'],
            'submission_config' => $validated['submission_config'] ?? [],
            'estimated_hours' => isset($validated['estimated_hours']) ? (is_numeric($validated['estimated_hours']) ? $validated['estimated_hours'] . ' hours' : (string) $validated['estimated_hours']) : '4-6 hours',
            'rubric' => $validated['rubric'] ?? [
                ['criterion' => 'Requirements & Completeness', 'points' => 30],
                ['criterion' => 'Technical Execution & Accuracy', 'points' => 30],
                ['criterion' => 'Documentation & Structure', 'points' => 25],
                ['criterion' => 'Professional Presentation', 'points' => 15],
            ],
            'deliverables' => $validated['deliverables'] ?? ['Completed deliverable per instructions'],
        ]);

        $program->increment('total_tasks');

        AuditLog::log('task.created', 'task', $task->id, [
            'internship_id' => $program->id,
            'title' => $task->title,
        ]);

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
            'background_context' => 'nullable|string',
            'submission_type' => 'required|string',
            'submission_config' => 'nullable|array',
            'estimated_hours' => 'nullable',
            'rubric' => 'nullable|array',
            'deliverables' => 'nullable|array',
        ]);

        if (isset($validated['estimated_hours'])) {
            $validated['estimated_hours'] = is_numeric($validated['estimated_hours'])
                ? $validated['estimated_hours'] . ' hours'
                : (string) $validated['estimated_hours'];
        }

        $task->update($validated);

        AuditLog::log('task.updated', 'task', $task->id, [
            'title' => $task->title,
        ]);

        return redirect()->back()->with('success', "Task '{$task->title}' updated successfully.");
    }

    /**
     * Delete a milestone task and re-synchronize curriculum and enrollment stats.
     */
    public function destroyTask(Request $request, string $taskId): RedirectResponse
    {
        $task = Task::with('internship')->findOrFail($taskId);
        $internship = $task->internship;
        $taskTitle = $task->title;

        AuditLog::log('task.deleted', 'task', $task->id, [
            'title' => $taskTitle,
            'internship_id' => $internship->id,
        ]);

        DB::transaction(function () use ($task, $internship) {
            // Delete any submissions for this task
            Submission::where('task_id', $task->id)->delete();

            // Delete the task itself
            $task->delete();

            // Re-order remaining tasks sequentially
            $remainingTasks = Task::where('internship_id', $internship->id)
                ->orderBy('task_number', 'asc')
                ->get();

            foreach ($remainingTasks as $index => $t) {
                if ($t->task_number !== ($index + 1)) {
                    $t->task_number = $index + 1;
                    $t->save();
                }
            }

            // Update total_tasks count on internship
            $internship->update([
                'total_tasks' => $remainingTasks->count(),
            ]);

            // Re-calculate enrollment progress for enrolled students
            $enrollments = Enrollment::where('internship_id', $internship->id)->get();
            foreach ($enrollments as $enrollment) {
                Enrollment::recalculateProgress($enrollment->user_id, $internship->id);
            }
        });

        return redirect()->back()->with('success', "Milestone Task '{$taskTitle}' was deleted successfully.");
    }
}

