<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'internship_id',
        'status',
        'progress_percent',
        'completed_tasks',
        'enrolled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'float',
            'completed_tasks' => 'integer',
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getCompletedTasksCountAttribute(): int
    {
        return (int) $this->completed_tasks;
    }

    public function getProgressPercentageAttribute(): float
    {
        return (float) $this->progress_percent;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }

    public function offerLetter(): HasOne
    {
        return $this->hasOne(OfferLetter::class);
    }
}

