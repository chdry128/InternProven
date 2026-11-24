<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CurriculumVersioningService
{
    /**
     * Create a new draft curriculum version by cloning a source version and its tasks.
     */
    public function createDraft(CurriculumVersion $sourceVersion, ?User $admin = null, array $metadata = []): CurriculumVersion
    {
        return DB::transaction(function () use ($sourceVersion, $admin, $metadata) {
            $nextVersionNumber = $metadata['version_number'] ?? $this->generateNextVersionNumber($sourceVersion);
            $nextBatchNumber = ($sourceVersion->internship->curriculumVersions()->max('batch_number') ?? 0) + 1;
            $batchName = $metadata['batch_name'] ?? sprintf('Batch %02d', $nextBatchNumber);

            $draftId = 'cver_' . strtolower(Str::random(12));

            $draftVersion = CurriculumVersion::create([
                'id' => $draftId,
                'internship_id' => $sourceVersion->internship_id,
                'batch_number' => $nextBatchNumber,
                'batch_name' => $batchName,
                'version_number' => $nextVersionNumber,
                'version_title' => $metadata['version_title'] ?? "{$batchName} ({$nextVersionNumber})",
                'version_description' => $metadata['version_description'] ?? $sourceVersion->version_description,
                'change_summary' => $metadata['change_summary'] ?? "Cloned from {$sourceVersion->version_number} for syllabus review.",
                'status' => 'draft',
                'enrollment_status' => 'closed',
                'is_current' => false,
                'created_by' => $admin?->id,
                'published_at' => null,
            ]);

            // Deep clone all tasks belonging to source version into the new draft version
            $sourceTasks = $sourceVersion->tasks()->orderBy('task_number', 'asc')->get();

            foreach ($sourceTasks as $sourceTask) {
                $newTaskId = 'task_' . strtolower(Str::random(10));

                Task::create([
                    'id' => $newTaskId,
                    'internship_id' => $draftVersion->internship_id,
                    'curriculum_version_id' => $draftVersion->id,
                    'task_number' => $sourceTask->task_number,
                    'title' => $sourceTask->title,
                    'short_description' => $sourceTask->short_description,
                    'instructions' => $sourceTask->instructions,
                    'background_context' => $sourceTask->background_context,
                    'estimated_hours' => $sourceTask->estimated_hours,
                    'due_in_days' => $sourceTask->due_in_days,
                    'due_date' => $sourceTask->due_date,
                    'submission_type' => $sourceTask->submission_type,
                    'submission_config' => $sourceTask->submission_config,
                    'deliverables' => $sourceTask->deliverables,
                    'rubric' => $sourceTask->rubric,
                ]);
            }

            // Log administrative action
            if ($admin) {
                AuditLog::create([
                    'id' => 'audit_' . strtolower(Str::random(12)),
                    'actor_id' => $admin->id,
                    'action' => 'curriculum_version_draft_created',
                    'resource_type' => 'CurriculumVersion',
                    'resource_id' => $draftVersion->id,
                    'details' => [
                        'internship_id' => $draftVersion->internship_id,
                        'source_version' => $sourceVersion->version_number,
                        'draft_version' => $draftVersion->version_number,
                        'cloned_tasks_count' => $sourceTasks->count(),
                    ],
                ]);
            }

            return $draftVersion->load('tasks');
        });
    }

    /**
     * Update metadata on an existing draft version.
     */
    public function updateDraft(CurriculumVersion $draftVersion, array $data): CurriculumVersion
    {
        if (! $draftVersion->isDraft()) {
            throw new \DomainException("Cannot modify metadata of a {$draftVersion->status} curriculum version.");
        }

        $draftVersion->update([
            'version_title' => $data['version_title'] ?? $draftVersion->version_title,
            'version_description' => $data['version_description'] ?? $draftVersion->version_description,
            'change_summary' => $data['change_summary'] ?? $draftVersion->change_summary,
        ]);

        return $draftVersion;
    }

    /**
     * Add a new task to a draft version.
     */
    public function addTask(CurriculumVersion $draftVersion, array $taskData): Task
    {
        if (! $draftVersion->isDraft()) {
            throw new \DomainException("Cannot add tasks to a published or archived curriculum version.");
        }

        $nextTaskNumber = ($draftVersion->tasks()->max('task_number') ?? 0) + 1;
        $taskId = 'task_' . strtolower(Str::random(10));

        return Task::create([
            'id' => $taskId,
            'internship_id' => $draftVersion->internship_id,
            'curriculum_version_id' => $draftVersion->id,
            'task_number' => $taskData['task_number'] ?? $nextTaskNumber,
            'title' => $taskData['title'] ?? "New Milestone {$nextTaskNumber}",
            'short_description' => $taskData['short_description'] ?? 'Assignment milestone description.',
            'instructions' => $taskData['instructions'] ?? 'Complete the assignment requirements according to standard rubric.',
            'background_context' => $taskData['background_context'] ?? null,
            'estimated_hours' => $taskData['estimated_hours'] ?? '4-6 hours',
            'submission_type' => $taskData['submission_type'] ?? 'file_upload',
            'submission_config' => $taskData['submission_config'] ?? [
                'type' => 'file_upload',
                'passing_score' => 60,
                'requires_file' => true,
            ],
            'deliverables' => $taskData['deliverables'] ?? [
                ['id' => 'd1', 'title' => 'Project Deliverable', 'required' => true],
            ],
            'rubric' => $taskData['rubric'] ?? [
                ['criterion' => 'Requirements & Completeness', 'points' => 30],
                ['criterion' => 'Technical Execution & Accuracy', 'points' => 30],
                ['criterion' => 'Documentation & Structure', 'points' => 25],
                ['criterion' => 'Professional Presentation', 'points' => 15],
            ],
        ]);
    }

    /**
     * Update a task inside a draft version.
     */
    public function updateTask(Task $task, array $data): Task
    {
        if (! $task->curriculumVersion || ! $task->curriculumVersion->isDraft()) {
            throw new \DomainException("Published task requirements are immutable. Create a new draft version to edit tasks.");
        }

        $task->fill($data);
        $task->save();

        return $task;
    }

    /**
     * Remove a task from a draft version and re-sequence remaining tasks.
     */
    public function deleteTask(Task $task): bool
    {
        if (! $task->curriculumVersion || ! $task->curriculumVersion->isDraft()) {
            throw new \DomainException("Cannot delete tasks from a published or archived curriculum version.");
        }

        $version = $task->curriculumVersion;

        DB::transaction(function () use ($task, $version) {
            $deletedNumber = $task->task_number;
            $task->delete();

            // Re-sequence remaining tasks
            $remaining = Task::where('curriculum_version_id', $version->id)
                ->where('task_number', '>', $deletedNumber)
                ->orderBy('task_number', 'asc')
                ->get();

            foreach ($remaining as $t) {
                $t->task_number = $t->task_number - 1;
                $t->save();
            }
        });

        return true;
    }

    /**
     * Reorder tasks in a draft version.
     */
    public function reorderTasks(CurriculumVersion $draftVersion, array $orderedTaskIds): void
    {
        if (! $draftVersion->isDraft()) {
            throw new \DomainException("Cannot reorder tasks in a published curriculum version.");
        }

        DB::transaction(function () use ($draftVersion, $orderedTaskIds) {
            foreach ($orderedTaskIds as $index => $taskId) {
                Task::where('id', $taskId)
                    ->where('curriculum_version_id', $draftVersion->id)
                    ->update(['task_number' => $index + 1]);
            }
        });
    }

    /**
     * Validate a curriculum version prior to publishing.
     */
    public function validateForPublishing(CurriculumVersion $version): array
    {
        return $version->canBePublished();
    }

    /**
     * Publish a validated draft version and transition previous versions to archived.
     */
    public function publishVersion(CurriculumVersion $draftVersion, ?User $admin = null): CurriculumVersion
    {
        if (! $draftVersion->isDraft()) {
            throw new \DomainException("Only draft versions can be published.");
        }

        $validation = $this->validateForPublishing($draftVersion);
        if (! $validation['valid']) {
            throw ValidationException::withMessages([
                'version' => $validation['errors'],
            ]);
        }

        return DB::transaction(function () use ($draftVersion, $admin) {
            // 1. Demote any currently published versions of this program to archived & close enrollment
            CurriculumVersion::where('internship_id', $draftVersion->internship_id)
                ->where('status', 'published')
                ->update([
                    'is_current' => false,
                    'status' => 'archived',
                    'enrollment_status' => 'closed',
                ]);

            // 2. Mark this draft version as published, current, and open for enrollment
            $draftVersion->update([
                'status' => 'published',
                'is_current' => true,
                'enrollment_status' => 'open',
                'published_at' => now(),
            ]);

            // 3. Re-synchronize total_tasks on internship model to reflect latest published curriculum
            $taskCount = $draftVersion->tasks()->count();
            $draftVersion->internship->update([
                'total_tasks' => $taskCount,
            ]);

            // 4. Audit Log
            if ($admin) {
                AuditLog::create([
                    'id' => 'audit_' . strtolower(Str::random(12)),
                    'actor_id' => $admin->id,
                    'action' => 'curriculum_version_published',
                    'resource_type' => 'CurriculumVersion',
                    'resource_id' => $draftVersion->id,
                    'details' => [
                        'internship_id' => $draftVersion->internship_id,
                        'batch_name' => $draftVersion->batch_name,
                        'version_number' => $draftVersion->version_number,
                        'total_tasks' => $taskCount,
                    ],
                ]);
            }

            return $draftVersion->load('tasks');
        });
    }

    /**
     * Toggle the enrollment status (open/closed) for a published batch.
     */
    public function toggleEnrollmentStatus(CurriculumVersion $version, ?User $admin = null): CurriculumVersion
    {
        if (! $version->isPublished()) {
            throw new \DomainException("Only published batches can have their enrollment status toggled.");
        }

        $newStatus = ($version->enrollment_status === 'open') ? 'closed' : 'open';
        $version->update(['enrollment_status' => $newStatus]);

        if ($admin) {
            AuditLog::create([
                'id' => 'audit_' . strtolower(Str::random(12)),
                'actor_id' => $admin->id,
                'action' => 'batch_enrollment_status_changed',
                'resource_type' => 'CurriculumVersion',
                'resource_id' => $version->id,
                'details' => [
                    'internship_id' => $version->internship_id,
                    'batch_name' => $version->batch_name,
                    'new_enrollment_status' => $newStatus,
                ],
            ]);
        }

        return $version;
    }

    /**
     * Foundational version comparison tool: diff two versions of an internship program.
     */
    public function generateVersionDiff(CurriculumVersion $fromVersion, CurriculumVersion $toVersion): array
    {
        $v1Tasks = $fromVersion->tasks()->orderBy('task_number', 'asc')->get();
        $v2Tasks = $toVersion->tasks()->orderBy('task_number', 'asc')->get();

        $enrolledCount = Enrollment::where('curriculum_version_id', $fromVersion->id)->count();

        $comparisons = [];
        $maxTasks = max($v1Tasks->count(), $v2Tasks->count());

        for ($i = 0; $i < $maxTasks; $i++) {
            $t1 = $v1Tasks->get($i);
            $t2 = $v2Tasks->get($i);

            $status = 'unchanged';
            $changes = [];

            if (!$t1 && $t2) {
                $status = 'added_in_v2';
            } elseif ($t1 && !$t2) {
                $status = 'removed_in_v2';
            } elseif ($t1 && $t2) {
                if ($t1->title !== $t2->title) {
                    $changes[] = 'title_modified';
                }
                if ($t1->submission_type !== $t2->submission_type) {
                    $changes[] = 'submission_type_modified';
                }
                if ($t1->rubric !== $t2->rubric) {
                    $changes[] = 'rubric_modified';
                }
                if ($t1->submission_config !== $t2->submission_config) {
                    $changes[] = 'config_modified';
                }
                if (!empty($changes)) {
                    $status = 'modified';
                }
            }

            $comparisons[] = [
                'task_index' => $i + 1,
                'v1_task' => $t1 ? ['id' => $t1->id, 'number' => $t1->task_number, 'title' => $t1->title, 'type' => $t1->submission_type] : null,
                'v2_task' => $t2 ? ['id' => $t2->id, 'number' => $t2->task_number, 'title' => $t2->title, 'type' => $t2->submission_type] : null,
                'status' => $status,
                'change_details' => $changes,
            ];
        }

        return [
            'from_version' => [
                'id' => $fromVersion->id,
                'version_number' => $fromVersion->version_number,
                'title' => $fromVersion->version_title,
                'task_count' => $v1Tasks->count(),
                'active_enrollments' => $enrolledCount,
            ],
            'to_version' => [
                'id' => $toVersion->id,
                'version_number' => $toVersion->version_number,
                'title' => $toVersion->version_title,
                'task_count' => $v2Tasks->count(),
            ],
            'task_matrix' => $comparisons,
            'summary' => [
                'added_count' => count(array_filter($comparisons, fn($c) => $c['status'] === 'added_in_v2')),
                'removed_count' => count(array_filter($comparisons, fn($c) => $c['status'] === 'removed_in_v2')),
                'modified_count' => count(array_filter($comparisons, fn($c) => $c['status'] === 'modified')),
                'unchanged_count' => count(array_filter($comparisons, fn($c) => $c['status'] === 'unchanged')),
            ],
        ];
    }

    /**
     * Compute the next semantic version number based on existing versions.
     */
    protected function generateNextVersionNumber(CurriculumVersion $sourceVersion): string
    {
        $existing = CurriculumVersion::where('internship_id', $sourceVersion->internship_id)
            ->pluck('version_number')
            ->toArray();

        $maxMajor = 1;
        $maxMinor = 0;

        foreach ($existing as $v) {
            $clean = ltrim($v, 'vV');
            $parts = explode('.', $clean);
            $major = isset($parts[0]) && is_numeric($parts[0]) ? (int) $parts[0] : 1;
            $minor = isset($parts[1]) && is_numeric($parts[1]) ? (int) $parts[1] : 0;

            if ($major > $maxMajor) {
                $maxMajor = $major;
                $maxMinor = $minor;
            } elseif ($major === $maxMajor && $minor > $maxMinor) {
                $maxMinor = $minor;
            }
        }

        $nextMinor = $maxMinor + 1;
        return "v{$maxMajor}.{$nextMinor}.0";
    }
}
