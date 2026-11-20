<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferLetterSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'issuer_name',
        'signatory_name',
        'signatory_designation',
        'official_email',
        'contact_phone',
        'company_address',
        'website_url',
        'signature_image_path',
        'stamp_image_path',
        'updated_by',
    ];

    public function updatedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the active settings record (singleton row pattern).
     */
    public static function current(): self
    {
        return static::firstOrCreate([], [
            'issuer_name' => 'InternProven',
            'signatory_name' => 'Admissions & Academic Board',
            'signatory_designation' => 'Program Coordinator',
            'official_email' => 'admissions@internproven.in',
            'contact_phone' => '+977-1-4790000',
            'company_address' => 'Kathmandu, Nepal',
            'website_url' => 'https://internproven.in',
        ]);
    }
}
