<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'task_id',
        'internship_id',
        'status',
        'submission_type',
        'submission_payload',
        'submitted_at',
        'reviewed_at',
        'reviewer_name',
        'reviewer_role',
        'general_notes',
        'revision_required',
        'revision_instructions',
        'rubric_scores',
    ];

    protected function casts(): array
    {
        return [
            'submission_payload' => 'array',
            'rubric_scores' => 'array',
            'revision_required' => 'boolean',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }
}

