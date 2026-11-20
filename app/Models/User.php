<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Route;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'institution',
        'degree',
        'location',
        'bio',
        'skills',
        'contact_number',
        'github_username',
        'linkedin_url',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'skills' => 'array',
        ];
    }

    /**
     * User enrollments.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Internships the user is enrolled in.
     */
    public function enrolledInternships(): BelongsToMany
    {
        return $this->belongsToMany(Internship::class, 'enrollments')
            ->withPivot(['status', 'progress_percent', 'completed_tasks', 'enrolled_at', 'completed_at'])
            ->withTimestamps();
    }

    /**
     * User submissions.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * User certificates.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * User internship offer letters.
     */
    public function offerLetters(): HasMany
    {
        return $this->hasMany(OfferLetter::class);
    }

    /**
     * User resumes.
     */
    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    /**
     * User payment submissions.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Check if user has at least one active enrollment.
     * Used for resume builder gating.
     */
    public function hasAnyEnrollment(): bool
    {
        return $this->enrollments()
            ->whereIn('status', ['enrolled', 'in_progress', 'completed'])
            ->exists();
    }

    /**
     * Check if user has unlocked the resume builder.
     * (Requires at least one enrollment.)
     */
    public function hasUnlockedResumeBuilder(): bool
    {
        return $this->hasAnyEnrollment();
    }

    /**
     * User notifications.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Skill passport settings for the user.
     */
    public function skillPassportSetting(): HasOne
    {
        return $this->hasOne(SkillPassportSetting::class);
    }

    /**
     * Convenience accessor: get settings, creating a default record if none exists.
     */
    public function getSkillPassportSetting(): SkillPassportSetting
    {
        return $this->skillPassportSetting()->firstOrCreate([]);
    }

    /**
     * Does this user have a public Skill Passport enabled?
     */
    public function hasPublicSkillPassport(): bool
    {
        $setting = $this->skillPassportSetting;
        return (bool) ($setting && $setting->public_profile_enabled && $setting->public_slug);
    }

    /**
     * Get the public URL of the user's Skill Passport, or null if disabled.
     */
    public function getSkillPassportUrl(): ?string
    {
        if (!$this->hasPublicSkillPassport()) {
            return null;
        }
        if (!Route::has('skill_passport.public')) {
            return null; // Route doesn't exist yet (Section 2B will add it)
        }
        return route('skill_passport.public', $this->skillPassportSetting->public_slug);
    }
}
