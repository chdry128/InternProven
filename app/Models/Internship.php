<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Internship extends Model
{
    use HasFactory;

    /**
     * Primary key is a string (e.g. 'int_fe_01').
     */
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'slug',
        'title',
        'discipline',
        'level',
        'total_tasks',
        'estimated_duration',
        'weekly_effort',
        'description',
        'learning_outcomes',
        'prerequisites',
        'instructor_name',
        'instructor_title',
        'instructor_organization',
        'featured',
        'recommended',
        'next_task_title',
        'next_task_id',
    ];

    protected function casts(): array
    {
        return [
            'learning_outcomes' => 'array',
            'prerequisites' => 'array',
            'featured' => 'boolean',
            'recommended' => 'boolean',
            'total_tasks' => 'integer',
        ];
    }

    /**
     * Associated tasks.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'internship_id')->orderBy('task_number');
    }

    /**
     * Enrollments for this program.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'internship_id');
    }

    /**
     * Enrolled students.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot(['status', 'progress_percent', 'completed_tasks', 'enrolled_at', 'completed_at'])
            ->withTimestamps();
    }

    /**
     * Submissions under this program.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'internship_id');
    }

    /**
     * Issued certificates.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'internship_id');
    }
}

