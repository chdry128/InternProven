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
        'enrollment_fee',
        'currency',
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
        'is_featured',
        'short_description',
        'recommended',
        'next_task_title',
        'next_task_id',
        'academic_tier',
        'status',
        'target_audience',
        'curriculum_connections',
        'final_project_title',
    ];

    protected function casts(): array
    {
        return [
            'learning_outcomes' => 'array',
            'prerequisites' => 'array',
            'curriculum_connections' => 'array',
            'featured' => 'boolean',
            'is_featured' => 'boolean',
            'recommended' => 'boolean',
            'total_tasks' => 'integer',
            'enrollment_fee' => 'float',
        ];
    }

    public function isFree(): bool
    {
        return (float) ($this->enrollment_fee ?? 0.00) <= 0.00;
    }

    public function isPaid(): bool
    {
        return (float) ($this->enrollment_fee ?? 0.00) > 0.00;
    }

    public function isJunior(): bool
    {
        return strtolower($this->academic_tier ?? '') === 'junior';
    }

    public function isPublished(): bool
    {
        return strtolower($this->status ?? 'published') === 'published';
    }

    /**
     * Cache invalidation hooks on model lifecycle.
     */
    protected static function booted(): void
    {
        $clearCache = function ($internship) {
            \Illuminate\Support\Facades\Cache::forget('featured_internships');
            \Illuminate\Support\Facades\Cache::forget('homepage_catalog_all');
            \Illuminate\Support\Facades\Cache::forget('internship_categories');
            \Illuminate\Support\Facades\Cache::forget('seo.sitemap.xml');
            if ($internship && $internship->discipline) {
                \Illuminate\Support\Facades\Cache::forget("homepage_catalog_{$internship->discipline}");
            }
        };

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    /**
     * Associated tasks.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'internship_id')->orderBy('task_number');
    }

    /**
     * Payments submitted for this program.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'internship_id');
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

    /**
     * Issued offer letters.
     */
    public function offerLetters(): HasMany
    {
        return $this->hasMany(OfferLetter::class, 'internship_id');
    }
}

