<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OfferLetter extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'letter_number',
        'verification_token',
        'enrollment_id',
        'user_id',
        'internship_id',
        'student_name',
        'student_email',
        'internship_title',
        'discipline',
        'academic_category',
        'position_title',
        'estimated_duration',
        'weekly_effort',
        'issue_date',
        'start_date',
        'expected_completion_date',
        'issuer_name',
        'signatory_name',
        'signatory_designation',
        'file_path',
        'status',
        'revocation_reason',
        'revoked_at',
        'revoked_by',
        'email_status',
        'email_sent_at',
        'email_error',
        'email_retry_count',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'start_date' => 'date',
            'expected_completion_date' => 'date',
            'revoked_at' => 'datetime',
            'email_sent_at' => 'datetime',
            'email_retry_count' => 'integer',
        ];
    }

    public static function generateLetterNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(Str::random(6));
        return "IP-OFR-{$year}-{$random}";
    }

    public static function generateVerificationToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }

    public function revokedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    public function getVerificationUrl(): string
    {
        return url("/verify-offer/{$this->verification_token}");
    }
}
