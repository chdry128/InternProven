<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'credential_id',
        'user_id',
        'internship_id',
        'curriculum_version_id',
        'program_title',
        'discipline',
        'student_name',
        'issued_date',
        'total_hours_completed',
        'skills_demonstrated',
        'instructor_name',
        'instructor_title',
        'verification_url',
    ];

    protected function casts(): array
    {
        return [
            'total_hours_completed' => 'integer',
            'skills_demonstrated' => 'array',
            'issued_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class, 'curriculum_version_id');
    }

    /**
     * Get canonical verification URL, dynamically ensuring the current canonical domain.
     */
    public function getVerificationUrlAttribute(?string $value): string
    {
        $canonicalBase = rtrim((string) config('app.url', 'https://internproven.in'), '/');
        if (app()->environment('production') || str_contains($canonicalBase, 'localhost') || str_contains($canonicalBase, '127.0.0.1') || empty($canonicalBase)) {
            $canonicalBase = 'https://internproven.in';
        }

        if (!empty($this->credential_id)) {
            return "{$canonicalBase}/verify/{$this->credential_id}";
        }

        if (!empty($value)) {
            return preg_replace('#^https?://[^/]+#i', $canonicalBase, $value);
        }

        return "{$canonicalBase}/verify";
    }
}

