<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CurriculumVersion extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'internship_id',
        'batch_number',
        'batch_name',
        'version_number',
        'version_title',
        'version_description',
        'change_summary',
        'status',
        'enrollment_status',
        'is_current',
        'created_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'batch_number' => 'integer',
            'is_current' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'curriculum_version_id')->orderBy('task_number', 'asc');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'curriculum_version_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    public function isOpenForEnrollment(): bool
    {
        return $this->status === 'published' && $this->enrollment_status === 'open';
    }

    public function isClosed(): bool
    {
        return $this->enrollment_status === 'closed';
    }

    public function getBatchLabelAttribute(): string
    {
        $batch = $this->batch_name ?? ('Batch ' . sprintf('%02d', $this->batch_number ?? 1));
        return "{$batch} (Syllabus {$this->version_number})";
    }

    /**
     * Authoritative validation of this version prior to publication.
     */
    public function canBePublished(): array
    {
        $errors = [];
        $warnings = [];

        $tasks = $this->tasks()->orderBy('task_number')->get();

        if ($tasks->isEmpty()) {
            $errors[] = 'A curriculum version must have at least one assignment task before publication.';
            return ['valid' => false, 'errors' => $errors, 'warnings' => $warnings];
        }

        // 1. Task sequence check: contiguous task_number starting from 1
        $numbers = $tasks->pluck('task_number')->toArray();
        $expected = range(1, count($numbers));
        if ($numbers !== $expected) {
            $errors[] = 'Task sequence must be contiguous starting from 1 with zero gaps or duplicates.';
        }

        // 2. Per-task requirements
        foreach ($tasks as $task) {
            $num = $task->task_number;

            if (empty(trim($task->title ?? ''))) {
                $errors[] = "Task {$num} is missing a title.";
            }

            if (empty(trim($task->instructions ?? ''))) {
                $errors[] = "Task {$num} is missing instructions.";
            }

            // Rubric validation: total points must equal exactly 100
            $rubric = $task->rubric ?? [];
            if (empty($rubric)) {
                $errors[] = "Task {$num} must have a grading rubric defined.";
            } else {
                $totalPoints = 0;
                foreach ($rubric as $criterion) {
                    $pts = $criterion['points'] ?? ($criterion['maxScore'] ?? ($criterion['weight'] ?? 0));
                    $totalPoints += (int) $pts;
                }
                if ($totalPoints !== 100) {
                    $errors[] = "Task {$num} rubric criteria sum to {$totalPoints} points (must equal exactly 100).";
                }
            }

            // Passing score validation: must equal 60
            $config = $task->submission_config ?? [];
            $passingScore = $config['passing_score'] ?? null;
            if ($passingScore !== null && (int) $passingScore !== 60) {
                $errors[] = "Task {$num} passing score is configured as {$passingScore} (platform standard is 60).";
            }

            // Deliverables check
            $deliverables = $task->deliverables ?? [];
            if (empty($deliverables)) {
                $warnings[] = "Task {$num} has no explicitly defined deliverables checklist.";
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }
}
