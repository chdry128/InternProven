<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Task;
use App\Services\CurriculumVersioningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CurriculumVersioningController extends Controller
{
    public function __construct(
        protected CurriculumVersioningService $versioningService
    ) {}

    /**
     * Display all curriculum versions for a specific internship program.
     */
    public function index(string $internshipId): Response
    {
        $program = Internship::withCount('enrollments')->findOrFail($internshipId);

        $versions = CurriculumVersion::with(['creator'])
            ->where('internship_id', $program->id)
            ->withCount(['tasks', 'enrollments'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($ver) {
                return [
                    'id' => $ver->id,
                    'batchNumber' => (int) ($ver->batch_number ?? 1),
                    'batchName' => $ver->batch_name ?? sprintf('Batch %02d', $ver->batch_number ?? 1),
                    'versionNumber' => $ver->version_number,
                    'versionTitle' => $ver->version_title,
                    'versionDescription' => $ver->version_description,
                    'changeSummary' => $ver->change_summary,
                    'status' => $ver->status,
                    'enrollmentStatus' => $ver->enrollment_status ?? ($ver->status === 'published' && $ver->is_current ? 'open' : 'closed'),
                    'isCurrent' => (bool) $ver->is_current,
                    'tasksCount' => $ver->tasks_count,
                    'enrollmentsCount' => $ver->enrollments_count,
                    'creatorName' => $ver->creator?->name ?? 'System Migration',
                    'publishedAt' => $ver->published_at?->format('M d, Y h:i A'),
                    'createdAt' => $ver->created_at->format('M d, Y'),
                ];
            });

        return Inertia::render('admin/CurriculumVersions', [
            'program' => [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
                'academicTier' => $program->academic_tier,
                'status' => $program->status,
                'totalTasks' => $program->total_tasks,
                'totalEnrollments' => $program->enrollments_count,
            ],
            'versions' => $versions,
        ]);
    }

    /**
     * View or edit a specific curriculum version.
     */
    public function show(string $internshipId, string $versionId): Response
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::with(['creator'])
            ->where('internship_id', $program->id)
            ->findOrFail($versionId);

        $tasks = $version->tasks()->orderBy('task_number', 'asc')->get()->map(function ($t) {
            $totalRubricPoints = 0;
            foreach ($t->rubric ?? [] as $r) {
                $totalRubricPoints += (int) ($r['points'] ?? ($r['maxScore'] ?? ($r['weight'] ?? 0)));
            }

            return [
                'id' => $t->id,
                'taskNumber' => $t->task_number,
                'title' => $t->title,
                'shortDescription' => $t->short_description,
                'instructions' => $t->instructions,
                'backgroundContext' => $t->background_context,
                'estimatedHours' => $t->estimated_hours,
                'submissionType' => $t->submission_type,
                'submissionConfig' => $t->submission_config,
                'deliverables' => $t->deliverables ?? [],
                'rubric' => $t->rubric ?? [],
                'totalRubricPoints' => $totalRubricPoints,
                'passingScore' => $t->submission_config['passing_score'] ?? 60,
            ];
        });

        $validation = $version->canBePublished();
        $enrollmentsCount = Enrollment::where('curriculum_version_id', $version->id)->count();

        // Other versions for comparison
        $otherVersions = CurriculumVersion::where('internship_id', $program->id)
            ->where('id', '!=', $version->id)
            ->orderBy('created_at', 'desc')
            ->get(['id', 'version_number', 'version_title', 'status']);

        return Inertia::render('admin/CurriculumVersionDetail', [
            'program' => [
                'id' => $program->id,
                'slug' => $program->slug,
                'title' => $program->title,
                'discipline' => $program->discipline,
            ],
            'version' => [
                'id' => $version->id,
                'batchNumber' => (int) ($version->batch_number ?? 1),
                'batchName' => $version->batch_name ?? sprintf('Batch %02d', $version->batch_number ?? 1),
                'versionNumber' => $version->version_number,
                'versionTitle' => $version->version_title,
                'versionDescription' => $version->version_description,
                'changeSummary' => $version->change_summary,
                'status' => $version->status,
                'enrollmentStatus' => $version->enrollment_status ?? ($version->status === 'published' && $version->is_current ? 'open' : 'closed'),
                'isCurrent' => (bool) $version->is_current,
                'creatorName' => $version->creator?->name ?? 'System Migration',
                'publishedAt' => $version->published_at?->format('M d, Y h:i A'),
                'createdAt' => $version->created_at->format('M d, Y'),
                'enrollmentsCount' => $enrollmentsCount,
            ],
            'tasks' => $tasks,
            'validation' => $validation,
            'otherVersions' => $otherVersions,
        ]);
    }

    /**
     * Create a new draft version cloned from an existing version.
     */
    public function createDraft(Request $request, string $internshipId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);

        $validated = $request->validate([
            'source_version_id' => 'nullable|string|exists:curriculum_versions,id',
            'version_number' => 'nullable|string|max:20',
            'version_title' => 'nullable|string|max:255',
            'change_summary' => 'nullable|string|max:1000',
        ]);

        $sourceVersion = null;
        if (!empty($validated['source_version_id'])) {
            $sourceVersion = CurriculumVersion::where('internship_id', $program->id)
                ->findOrFail($validated['source_version_id']);
        } else {
            $sourceVersion = $program->currentCurriculumVersion() ?? $program->curriculumVersions()->latest('created_at')->firstOrFail();
        }

        $draft = $this->versioningService->createDraft(
            $sourceVersion,
            $request->user(),
            $validated
        );

        return redirect()->route('admin.programs.versions.show', [$program->id, $draft->id])
            ->with('success', "New draft curriculum version {$draft->version_number} created successfully based on {$sourceVersion->version_number}.");
    }

    /**
     * Update draft version metadata.
     */
    public function updateDraft(Request $request, string $internshipId, string $versionId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);

        $validated = $request->validate([
            'version_title' => 'required|string|max:255',
            'version_description' => 'nullable|string',
            'change_summary' => 'nullable|string|max:1000',
        ]);

        $this->versioningService->updateDraft($version, $validated);

        return back()->with('success', "Draft version metadata updated.");
    }

    /**
     * Add a task to a draft curriculum version.
     */
    public function addTask(Request $request, string $internshipId, string $versionId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'instructions' => 'required|string',
            'background_context' => 'nullable|string',
            'submission_type' => 'required|string',
            'estimated_hours' => 'nullable|string',
            'rubric' => 'nullable|array',
            'deliverables' => 'nullable|array',
            'submission_config' => 'nullable|array',
        ]);

        $this->versioningService->addTask($version, $validated);

        return back()->with('success', "Task added to draft curriculum version.");
    }

    /**
     * Update a task inside a draft curriculum version.
     */
    public function updateTask(Request $request, string $internshipId, string $versionId, string $taskId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);
        $task = Task::where('curriculum_version_id', $version->id)->findOrFail($taskId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'instructions' => 'required|string',
            'background_context' => 'nullable|string',
            'submission_type' => 'required|string',
            'estimated_hours' => 'nullable|string',
            'rubric' => 'nullable|array',
            'deliverables' => 'nullable|array',
            'submission_config' => 'nullable|array',
        ]);

        $this->versioningService->updateTask($task, $validated);

        return back()->with('success', "Task #{$task->task_number} updated.");
    }

    /**
     * Delete a task from a draft version.
     */
    public function deleteTask(string $internshipId, string $versionId, string $taskId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);
        $task = Task::where('curriculum_version_id', $version->id)->findOrFail($taskId);

        $this->versioningService->deleteTask($task);

        return back()->with('success', "Task removed and remaining draft milestones re-sequenced.");
    }

    /**
     * Reorder tasks in a draft version.
     */
    public function reorderTasks(Request $request, string $internshipId, string $versionId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);

        $validated = $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'string|exists:tasks,id',
        ]);

        $this->versioningService->reorderTasks($version, $validated['task_ids']);

        return back()->with('success', "Task sequence reordered successfully.");
    }

    /**
     * Validate and publish a draft curriculum version.
     */
    public function publish(Request $request, string $internshipId, string $versionId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);

        try {
            $this->versioningService->publishVersion($version, $request->user());
            \Illuminate\Support\Facades\Cache::forget('seo.sitemap.xml');

            if (app()->environment('production') && ($program->status ?? 'published') === 'published' && $program->slug) {
                app(\App\Services\IndexNowService::class)->submitUrl(
                    \App\Support\CanonicalUrl::forPath('/internships/' . $program->slug)
                );
            }

            return redirect()->route('admin.programs.versions.index', $program->id)
                ->with('success', "Curriculum version {$version->version_number} has been published successfully. New enrollments will receive this version, while historical enrollments remain protected on their original versions.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->with('error', 'Curriculum version cannot be published due to validation errors.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Toggle enrollment status (open/closed) for a published batch.
     */
    public function toggleEnrollment(Request $request, string $internshipId, string $versionId): RedirectResponse
    {
        $program = Internship::findOrFail($internshipId);
        $version = CurriculumVersion::where('internship_id', $program->id)->findOrFail($versionId);

        try {
            $this->versioningService->toggleEnrollmentStatus($version, $request->user());
            return back()->with('success', "{$version->batch_name} enrollment status updated to {$version->enrollment_status}.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Compare two versions for migration planning.
     */
    public function migrationPreview(Request $request, string $internshipId): JsonResponse
    {
        $program = Internship::findOrFail($internshipId);

        $validated = $request->validate([
            'from_version_id' => 'required|string|exists:curriculum_versions,id',
            'to_version_id' => 'required|string|exists:curriculum_versions,id',
        ]);

        $fromVersion = CurriculumVersion::where('internship_id', $program->id)->findOrFail($validated['from_version_id']);
        $toVersion = CurriculumVersion::where('internship_id', $program->id)->findOrFail($validated['to_version_id']);

        $diff = $this->versioningService->generateVersionDiff($fromVersion, $toVersion);

        return response()->json($diff);
    }
}
