<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\CertificateSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CertificatePdfService
{
    /**
     * Generate an official, executive-quality landscape A4 PDF Certificate of Internship Completion
     * matching the branded InternProven certificate layout with dynamic metadata, global transparent
     * signatory image, and an offline-generated vector QR code.
     */
    public static function generate(Certificate $cert, ?CertificateSetting $settings = null): string
    {
        $settings = $settings ?: CertificateSetting::current();

        $credentialId = $cert->credential_id ?: $cert->id;
        $verificationUrl = $cert->verification_url ?: url("/verify/{$credentialId}");

        // Generate crisp pixel-exact QR code Data URI (PNG via GD with SVG fallback, 0 external network requests)
        $qrDataUri = QrCodeService::pngDataUri($verificationUrl, 360, '#0F253E', '#FFFFFF');

        // Load full-bleed A4-landscape background artwork
        $bgDataUri = self::fileToDataUri(resource_path('images/certificates/certificate-bg.jpg'), 'image/jpeg')
            ?? self::fileToDataUri(public_path('images/certificates/certificate-bg.jpg'), 'image/jpeg');

        // Resolve global transparent signature image (trimmed & tinted cleanly with GD)
        $inkMode = $settings->signature_ink ?: 'navy';
        $signatureDataUri = self::resolveSignatureDataUri($settings->signature_image_path, $inkMode);
        $sigScale = max(70, min(150, (int) ($settings->signature_scale ?: 100))) / 100.0;
        $sigMaxHeightMm = round(19.0 * $sigScale, 2);
        $sigMaxWidthMm = round(62.0 * $sigScale, 2);

        // Global signatory enforcement when enabled
        $useGlobal = (bool) ($settings->use_global_signatory ?? true);
        $signatoryName = $useGlobal
            ? ($settings->signatory_name ?: $cert->instructor_name ?: 'Authorized Signatory')
            : ($cert->instructor_name ?: $settings->signatory_name ?: 'Authorized Signatory');
        $signatoryDesignation = $useGlobal
            ? ($settings->signatory_designation ?: $cert->instructor_title ?: 'Founder & CEO, InternProven')
            : ($cert->instructor_title ?: $settings->signatory_designation ?: 'Founder & CEO, InternProven');

        // Clean concise program name for both headline and PROGRAM metadata slot
        $studentName = trim((string) ($cert->student_name ?: 'Student Recipient'));
        $programTitle = trim((string) ($cert->program_title ?: 'Practical Internship Program'));
        $shortProgram = preg_replace('/\s+Internship$/i', '', $programTitle) ?: $programTitle;

        // Dynamic sizing to prevent wrapping/overflow on long names or program titles
        $nameLen = mb_strlen($studentName);
        $nameFontSizePt = $nameLen > 30 ? 25 : ($nameLen > 22 ? 29 : 34);

        $progLen = mb_strlen($programTitle);
        $programFontSizePt = $progLen > 42 ? 14.5 : ($progLen > 28 ? 16.5 : 19);

        $shortProgLen = mb_strlen($shortProgram);
        $metaValueFontSizePt = $shortProgLen > 28 ? 8.5 : ($shortProgLen > 20 ? 9.5 : 10.5);

        $pdf = Pdf::loadView('certificates.template', [
            'cert' => $cert,
            'settings' => $settings,
            'verificationUrl' => $verificationUrl,
            'verifyDisplayUrl' => $settings->verify_display_url ?: 'www.internproven.in/verify',
            'qrDataUri' => $qrDataUri,
            'bgDataUri' => $bgDataUri,
            'signatureDataUri' => $signatureDataUri,
            'sigMaxHeightMm' => $sigMaxHeightMm,
            'sigMaxWidthMm' => $sigMaxWidthMm,
            'logoDataUri' => self::brandMarkDataUri(),
            'diamondDataUri' => self::diamondDataUri(),
            'laptopIconUri' => self::iconDataUri('laptop'),
            'clockIconUri' => self::iconDataUri('clock'),
            'calendarIconUri' => self::iconDataUri('calendar'),
            'studentName' => $studentName,
            'programTitle' => $programTitle,
            'shortProgram' => $shortProgram,
            'nameFontSizePt' => $nameFontSizePt,
            'programFontSizePt' => $programFontSizePt,
            'metaValueFontSizePt' => $metaValueFontSizePt,
            'signatoryName' => $signatoryName,
            'signatoryDesignation' => $signatoryDesignation,
            'issuedDateFormatted' => $cert->issued_date ? $cert->issued_date->format('M j, Y') : date('M j, Y'),
            'fontPaths' => self::fontPaths(),
        ]);

        $fontsDir = storage_path('fonts');

        $pdf->setPaper('a4', 'landscape');
        $pdf->setOption([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'defaultFont' => 'Plus Jakarta Sans',
            'dpi' => 150,
            'fontDir' => $fontsDir,
            'fontCache' => $fontsDir,
            'tempDir' => sys_get_temp_dir(),
            'chroot' => array_values(array_filter([
                realpath(base_path()),
                realpath($fontsDir),
            ])),
        ]);

        return $pdf->output();
    }

    /**
     * Resolve local TTF font paths for DomPDF @font-face declarations.
     */
    private static function fontPaths(): array
    {
        $base = storage_path('fonts');
        $files = [
            'playfair_regular' => $base . DIRECTORY_SEPARATOR . 'PlayfairDisplay-400.ttf',
            'playfair_bold' => $base . DIRECTORY_SEPARATOR . 'PlayfairDisplay-700.ttf',
            'playfair_italic' => $base . DIRECTORY_SEPARATOR . 'PlayfairDisplay-400Italic.ttf',
            'playfair_bold_italic' => $base . DIRECTORY_SEPARATOR . 'PlayfairDisplay-700Italic.ttf',
            'sans_regular' => $base . DIRECTORY_SEPARATOR . 'PlusJakartaSans-400.ttf',
            'sans_semibold' => $base . DIRECTORY_SEPARATOR . 'PlusJakartaSans-600.ttf',
            'sans_bold' => $base . DIRECTORY_SEPARATOR . 'PlusJakartaSans-700.ttf',
        ];

        $resolved = [];
        foreach ($files as $key => $path) {
            if (is_file($path)) {
                $resolved[$key] = str_replace('\\', '/', $path);
            }
        }

        return $resolved;
    }

    /**
     * Convert a local image file to a base64 data URI.
     */
    private static function fileToDataUri(string $path, string $mime): ?string
    {
        return \App\Support\BrandAsset::fileToDataUri($path, $mime);
    }

    /**
     * Resolve the global transparent signature image from private local storage to a base64 Data URI.
     */
    private static function resolveSignatureDataUri(?string $path, string $inkMode = 'navy'): ?string
    {
        if (empty($path)) {
            return null;
        }

        $rendered = SignatureImageService::renderForDisplay($path, $inkMode);
        if (!$rendered || empty($rendered['bytes'])) {
            return null;
        }

        $mime = $rendered['mime'] ?? 'image/png';

        // DomPDF requires GD extension to decode PNG alpha channels cleanly
        if ($mime === 'image/png' && !function_exists('imagecreatefrompng')) {
            return null;
        }

        return "data:{$mime};base64," . base64_encode($rendered['bytes']);
    }

    /**
     * Brand mark icon matching the InternProven cap-over-P emblem.
     */
    private static function brandMarkDataUri(): string
    {
        return \App\Support\BrandAsset::markDataUri();
    }

    /**
     * Gold diamond ornament for the recipient name divider.
     */
    private static function diamondDataUri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="16" height="16"><polygon points="8,1 15,8 8,15 1,8" fill="#C59B43" stroke="#A67E2E" stroke-width="1"/></svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Crisp vector icons for PROGRAM, DURATION, and ISSUE DATE metadata row.
     */
    private static function iconDataUri(string $name): string
    {
        $svg = match ($name) {
            'laptop' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 28" width="36" height="28" fill="none"><rect x="5" y="3" width="26" height="16" rx="2" stroke="#0F253E" stroke-width="2"/><path d="M2,21 L34,21 L32,24.5 L4,24.5 Z" fill="#0F253E"/><path d="M14,9 L11.5,11.5 L14,14 M22,9 L24.5,11.5 L22,14 M19.2,8.5 L16.8,14.5" stroke="#0F253E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'clock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32" fill="none"><circle cx="16" cy="16" r="12" stroke="#0F253E" stroke-width="2.1"/><path d="M16,9.5 L16,16.5 L20.8,19.2" stroke="#0F253E" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'calendar' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32" fill="none"><rect x="4" y="6" width="24" height="21" rx="2.5" stroke="#0F253E" stroke-width="2"/><line x1="4" y1="12" x2="28" y2="12" stroke="#0F253E" stroke-width="2"/><line x1="10.5" y1="3.5" x2="10.5" y2="8.5" stroke="#0F253E" stroke-width="2.1" stroke-linecap="round"/><line x1="21.5" y1="3.5" x2="21.5" y2="8.5" stroke="#0F253E" stroke-width="2.1" stroke-linecap="round"/><rect x="8.5" y="15.5" width="3" height="2.6" rx="0.5" fill="#0F253E"/><rect x="14.5" y="15.5" width="3" height="2.6" rx="0.5" fill="#0F253E"/><rect x="20.5" y="15.5" width="3" height="2.6" rx="0.5" fill="#0F253E"/><rect x="8.5" y="20.5" width="3" height="2.6" rx="0.5" fill="#0F253E"/><rect x="14.5" y="20.5" width="3" height="2.6" rx="0.5" fill="#0F253E"/><rect x="20.5" y="20.5" width="3" height="2.6" rx="0.5" fill="#0F253E"/></svg>',
            default => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"></svg>',
        };

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
