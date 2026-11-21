<?php

namespace App\Services;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificatePdfService
{
    /**
     * Generate an official, executive-quality landscape A4 PDF Certificate of Completion
     * embedding a high-resolution, offline-generated vector QR code for instant mobile verification.
     */
    public static function generate(Certificate $cert): string
    {
        $credentialId = $cert->credential_id ?: $cert->id;
        $verificationUrl = $cert->verification_url ?: url("/verify/{$credentialId}");

        // Generate vector QR code SVG Data URI (offline, 0 external network requests)
        $qrDataUri = QrCodeService::svgDataUri($verificationUrl, 160, '#142B4A', '#FFFFFF');

        $pdf = Pdf::loadView('certificates.template', [
            'cert' => $cert,
            'verificationUrl' => $verificationUrl,
            'qrDataUri' => $qrDataUri,
        ]);

        $pdf->setPaper('a4', 'landscape');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Helvetica',
            'dpi' => 150,
        ]);

        return $pdf->output();
    }
}
