<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificateSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'issuer_name',
        'tagline_text',
        'motto_text',
        'footer_motto',
        'signatory_name',
        'signatory_designation',
        'signature_image_path',
        'signature_scale',
        'signature_ink',
        'verify_display_url',
        'use_global_signatory',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'use_global_signatory' => 'boolean',
            'signature_scale' => 'integer',
        ];
    }

    public function updatedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Singleton accessor for the global certificate design and signatory configuration.
     */
    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'issuer_name' => 'InternProven',
                'tagline_text' => 'Real Experience. Verified Skills.',
                'motto_text' => 'Your Skills. Our Commitment.',
                'footer_motto' => 'LEARN • BUILD • GROW',
                'signatory_name' => 'Authorized Signatory',
                'signatory_designation' => 'Founder & CEO, InternProven',
                'signature_scale' => 100,
                'signature_ink' => 'navy',
                'verify_display_url' => 'www.internproven.in/verify',
                'use_global_signatory' => true,
            ]
        );
    }

    /**
     * Extensionless versioned URL for the uploaded global transparent signature image.
     */
    public function getSignatureImageUrlAttribute(): ?string
    {
        if (!$this->signature_image_path) {
            return null;
        }

        if (str_starts_with($this->signature_image_path, 'http://') || str_starts_with($this->signature_image_path, 'https://')) {
            return $this->signature_image_path;
        }

        $timestamp = $this->updated_at?->timestamp ?? time();
        $ink = $this->signature_ink ?: 'navy';
        $version = $timestamp . '-' . substr(md5($this->signature_image_path . '|' . $ink), 0, 8);

        return '/storage/certificate-signature/' . $version;
    }

    /**
     * Normalized payload passed to Inertia frontend components and previews.
     */
    public function toClientArray(): array
    {
        return [
            'id' => $this->id,
            'issuerName' => $this->issuer_name ?: 'InternProven',
            'taglineText' => $this->tagline_text ?: 'Real Experience. Verified Skills.',
            'mottoText' => $this->motto_text ?: 'Your Skills. Our Commitment.',
            'footerMotto' => $this->footer_motto ?: 'LEARN • BUILD • GROW',
            'signatoryName' => $this->signatory_name ?: 'Authorized Signatory',
            'signatoryDesignation' => $this->signatory_designation ?: 'Founder & CEO, InternProven',
            'signatureImagePath' => $this->signature_image_path,
            'signatureImageUrl' => $this->signature_image_url,
            'signatureScale' => (int) ($this->signature_scale ?: 100),
            'signatureInk' => $this->signature_ink ?: 'navy',
            'verifyDisplayUrl' => $this->verify_display_url ?: 'www.internproven.in/verify',
            'useGlobalSignatory' => (bool) ($this->use_global_signatory ?? true),
            'updatedAt' => $this->updated_at?->format('M d, Y h:i A'),
        ];
    }
}
