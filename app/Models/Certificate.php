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
}

