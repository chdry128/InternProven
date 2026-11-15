<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'template',
        'personal_info',
        'summary',
        'education',
        'experience',
        'skills',
        'projects',
        'certifications',
        'last_auto_fill_at',
        'download_count',
        'last_downloaded_at',
    ];

    protected $casts = [
        'personal_info' => 'array',
        'education' => 'array',
        'experience' => 'array',
        'skills' => 'array',
        'projects' => 'array',
        'certifications' => 'array',
        'last_auto_fill_at' => 'datetime',
        'download_count' => 'integer',
        'last_downloaded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Available template options.
     */
    public static function getAvailableTemplates(): array
    {
        return [
            'modern' => 'Modern — Clean, sans-serif, accent color',
            'classic' => 'Classic — Traditional, serif, black and white',
            'minimal' => 'Minimal — Lots of whitespace, single column',
        ];
    }

    /**
     * Get a section as a guaranteed array (handles null/empty).
     */
    public function getSection(string $section): array
    {
        $value = $this->{$section};
        if (!is_array($value)) {
            return [];
        }
        return $value;
    }

    /**
     * Check if a section has any entries.
     */
    public function hasSection(string $section): bool
    {
        return count($this->getSection($section)) > 0;
    }

    /**
     * Generate a unique ID for a new entry within a JSON section.
     * (Used by frontend and service when adding new entries.)
     */
    public static function generateEntryId(): string
    {
        return Str::uuid()->toString();
    }
}

