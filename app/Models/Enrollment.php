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

    /**
     * Authoritatively recalculate completed tasks and progress percent
     * strictly based on distinct approved submissions.
     */
    public static function recalculateProgress(int $userId, string $internshipId): ?self
    {
        $enrollment = self::where('user_id', $userId)
            ->where('internship_id', $internshipId)
            ->first();

        if (! $enrollment) {
            return null;
        }

        $internship = Internship::find($internshipId);
        $totalTasks = max(1, ($internship?->tasks()->count() ?: ($internship?->total_tasks ?: 1)));

        $approvedTasksCount = Submission::where('user_id', $userId)
            ->where('internship_id', $internshipId)
            ->where('status', 'approved')
            ->distinct('task_id')
            ->count('task_id');

        $enrollment->completed_tasks = $approvedTasksCount;
        $enrollment->progress_percent = min(100.0, round(($approvedTasksCount / $totalTasks) * 100, 2));

        if ($approvedTasksCount >= $totalTasks && $totalTasks > 0) {
            if ($enrollment->status !== 'completed') {
                $enrollment->status = 'completed';
                $enrollment->completed_at = now();
                $enrollment->save();

                try {
                    \App\Services\CertificateService::issueForEnrollment($enrollment);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("Certificate issue error in recalculateProgress: " . $e->getMessage());
                }
            } else {
                $enrollment->save();
            }
        } else {
            if ($enrollment->status === 'completed') {
                $enrollment->status = 'in_progress';
                $enrollment->completed_at = null;
            }
            $enrollment->save();
        }

        return $enrollment;
    }
}

