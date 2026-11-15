<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const PROVIDER_MANUAL_QR = 'manual_qr';

    protected $fillable = [
        'payment_reference',
        'user_id',
        'internship_id',
        'amount',
        'currency',
        'provider',
        'transaction_id',
        'payment_date',
        'payment_screenshot_path',
        'status',
        'admin_note',
        'submitted_at',
        'verified_by',
        'verified_at',
        'resubmission_history',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'payment_date' => 'date:Y-m-d',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
            'resubmission_history' => 'array',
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

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isUnderReview(): bool
    {
        return $this->status === self::STATUS_UNDER_REVIEW;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Generate a collision-resistant human-readable payment reference code.
     * e.g. PW-PAY-2026-A1B2C3
     */
    public static function generatePaymentReference(): string
    {
        $year = date('Y');
        do {
            $code = 'PW-PAY-' . $year . '-' . strtoupper(Str::random(6));
        } while (self::where('payment_reference', $code)->exists());

        return $code;
    }
}

