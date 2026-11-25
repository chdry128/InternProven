<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PaymentSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_method_enabled',
        'merchant_name',
        'provider_name',
        'account_information',
        'qr_image_path',
        'payment_instructions',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_method_enabled' => 'boolean',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Singleton accessor for global payment configuration.
     */
    public static function getSettings(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'payment_method_enabled' => true,
                'merchant_name' => 'InternProven Internship Network',
                'provider_name' => 'Fonepay / Mobile Banking QR',
                'account_information' => 'InternProven Global Tech (Nabil Bank)',
                'payment_instructions' => "1. Scan the QR code using any banking app or digital wallet (Fonepay, eSewa, Khalti, ConnectIPS).\n2. Verify the recipient name matches 'InternProven Internship Network'.\n3. Enter the exact fee in NPR.\n4. Complete the transfer and save a screenshot or transaction receipt.\n5. Enter the Transaction ID / Ref and upload the receipt screenshot below.",
            ]
        );
    }

    /**
     * Public URL accessor for the active central payment QR image.
     *
     * Uses an extensionless Laravel-routed path under /storage/ with a
     * content/timestamp version segment so Nginx static-extension rules,
     * missing/broken symlinks, APP_URL mismatches, and stale CDN caches
     * never prevent students from seeing newly uploaded QR codes.
     */
    public function getQrImageUrlAttribute(): ?string
    {
        if (!$this->qr_image_path) {
            return null;
        }

        if (str_starts_with($this->qr_image_path, 'http://') || str_starts_with($this->qr_image_path, 'https://')) {
            return $this->qr_image_path;
        }

        $timestamp = $this->updated_at?->timestamp ?? time();
        $version = $timestamp . '-' . substr(md5($this->qr_image_path), 0, 8);

        return '/storage/payment-qr/' . $version;
    }
}

