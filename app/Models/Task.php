<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'internship_id',
        'curriculum_version_id',
        'task_number',
        'title',
        'short_description',
        'instructions',
        'background_context',
        'estimated_hours',
        'due_in_days',
        'due_date',
        'submission_type',
        'submission_config',
        'deliverables',
        'rubric',
    ];

    protected function casts(): array
    {
        return [
            'task_number' => 'integer',
            'due_in_days' => 'integer',
            'due_date' => 'date',
            'submission_config' => 'array',
            'deliverables' => 'array',
            'rubric' => 'array',
        ];
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class, 'curriculum_version_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'task_id');
    }

    public function getPassingScoreAttribute(): int
    {
        return (int) ($this->submission_config['passing_score'] ?? 60);
    }
}

