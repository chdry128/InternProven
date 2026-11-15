<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SkillPassportSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'public_profile_enabled',
        'featured_on_homepage',
        'public_slug',
        'public_bio',
        'show_profile_picture',
        'show_full_name',
        'show_education',
        'show_projects',
        'show_skills',
        'show_certificates',
        'show_contact_links',
        'contact_links',
    ];

    protected $attributes = [
        'public_profile_enabled' => false,
        'featured_on_homepage' => false,
        'show_profile_picture' => false,
        'show_full_name' => false,
        'show_education' => false,
        'show_projects' => true,
        'show_skills' => true,
        'show_certificates' => true,
        'show_contact_links' => false,
    ];

    protected function casts(): array
    {
        return [
            'public_profile_enabled' => 'boolean',
            'featured_on_homepage' => 'boolean',
            'show_profile_picture' => 'boolean',
            'show_full_name' => 'boolean',
            'show_education' => 'boolean',
            'show_projects' => 'boolean',
            'show_skills' => 'boolean',
            'show_certificates' => 'boolean',
            'show_contact_links' => 'boolean',
            'contact_links' => 'array',
        ];
    }

    /**
     * Cache invalidation hooks on model lifecycle.
     */
    protected static function booted(): void
    {
        $clearCache = function ($setting) {
            if ($setting->public_slug) {
                \Illuminate\Support\Facades\Cache::forget("public_skill_passport_{$setting->public_slug}");
            }
            \Illuminate\Support\Facades\Cache::forget('homepage_featured_passports');
        };

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a unique slug from a user's name.
     * Format: first-name-last-name, with -2, -3 suffixes if taken.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreUserId = null): string
    {
        $base = Str::slug($name);
        if (empty($base)) {
            $base = 'student-' . strtolower(Str::random(6));
        }

        $slug = $base;
        $counter = 2;

        while (self::where('public_slug', $slug)
            ->when($ignoreUserId, fn($q) => $q->where('user_id', '!=', $ignoreUserId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
