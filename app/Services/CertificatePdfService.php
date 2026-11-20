<?php

namespace App\Services;

use App\Models\Certificate;

class CertificatePdfService
{
    /**
     * Escape special PDF string characters: \ ( )
     */
    private static function escapePdfString(string $str): string
    {
        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            $str
        );
    }

    /**
     * Generate standard, compliant PDF 1.4 document content.
     */
    public static function generate(Certificate $cert): string
    {
        $studentName = self::escapePdfString($cert->student_name ?? 'Student Recipient');
        $programTitle = self::escapePdfString($cert->program_title ?? 'Internship Program');
        $discipline = self::escapePdfString($cert->discipline ?? 'Professional Studies');
        $credentialId = self::escapePdfString($cert->credential_id ?? $cert->id);
        $issueDate = self::escapePdfString($cert->issued_date ? $cert->issued_date->format('F j, Y') : date('F j, Y'));
        $instructorName = self::escapePdfString($cert->instructor_name ?: 'Academic Evaluation Board');
        $instructorTitle = self::escapePdfString($cert->instructor_title ?: 'Program Director & Lead Mentor');
        $hours = $cert->total_hours_completed ?: 40;
        $verificationUrl = self::escapePdfString($cert->verification_url ?: url("/verify/{$credentialId}"));

        // Landscape A4 dimensions in points: 842 width x 595 height
        $width = 842;
        $height = 595;

        // Construct PDF graphic and text stream commands
        $stream = "";

        // Background: clean off-white canvas
        $stream .= "q\n";
        $stream .= "0.98 0.98 0.99 rg\n";
        $stream .= "0 0 {$width} {$height} re f\n";

        // Outer ornamental border: Deep Navy (#172B46 -> 0.09 0.17 0.27)
        $stream .= "0.09 0.17 0.27 RG\n";
        $stream .= "4 w\n";
        $stream .= "24 24 " . ($width - 48) . " " . ($height - 48) . " re S\n";

        // Inner fine border: InternProven Evergreen (#187A63 -> 0.11 0.47 0.36)
        $stream .= "0.11 0.47 0.36 RG\n";
        $stream .= "1.5 w\n";
        $stream .= "32 32 " . ($width - 64) . " " . ($height - 64) . " re S\n";

        // Corner decorative accents
        $stream .= "0.11 0.47 0.36 RG\n";
        $stream .= "2 w\n";
        // Top-left corner
        $stream .= "20 560 m 45 560 l S\n";
        $stream .= "40 575 m 40 550 l S\n";
        // Top-right corner
        $stream .= "822 560 m 797 560 l S\n";
        $stream .= "802 575 m 802 550 l S\n";
        // Bottom-left corner
        $stream .= "20 35 m 45 35 l S\n";
        $stream .= "40 20 m 40 45 l S\n";
        // Bottom-right corner
        $stream .= "822 35 m 797 35 l S\n";
        $stream .= "802 20 m 802 45 l S\n";
        $stream .= "Q\n";

        // Top Branding Header
        $stream .= "BT\n";
        $stream .= "/F2 13 Tf\n";
        $stream .= "0.11 0.47 0.36 rg\n";
        $stream .= "285 525 Td\n";
        $stream .= "(INTERNPROVEN ACADEMIC & PROFESSIONAL REGISTRY) Tj\n";
        $stream .= "ET\n";

        // Certificate Title
        $stream .= "BT\n";
        $stream .= "/F2 30 Tf\n";
        $stream .= "0.09 0.17 0.27 rg\n";
        $stream .= "200 475 Td\n";
        $stream .= "(CERTIFICATE OF COMPLETION) Tj\n";
        $stream .= "ET\n";

        // Decorative horizontal accent bar
        $stream .= "q\n";
        $stream .= "0.11 0.47 0.36 rg\n";
        $stream .= "340 460 162 3 re f\n";
        $stream .= "Q\n";

        // Subtitle "This certifies that"
        $stream .= "BT\n";
        $stream .= "/F3 14 Tf\n";
        $stream .= "0.35 0.38 0.42 rg\n";
        $stream .= "370 435 Td\n";
        $stream .= "(This officially certifies that) Tj\n";
        $stream .= "ET\n";

        // Recipient Name (Bold, Prominent)
        $stream .= "BT\n";
        $stream .= "/F2 26 Tf\n";
        $stream .= "0.09 0.17 0.27 rg\n";
        // Calculate rough center based on length
        $approxNameWidth = strlen($cert->student_name ?? 'Student Recipient') * 14;
        $nameX = max(60, (int) (($width - $approxNameWidth) / 2));
        $stream .= "{$nameX} 390 Td\n";
        $stream .= "({$studentName}) Tj\n";
        $stream .= "ET\n";

        // Name underline accent
        $stream .= "q\n";
        $stream .= "0.75 0.78 0.82 RG\n";
        $stream .= "0.8 w\n";
        $stream .= "200 380 442 0 re S\n";
        $stream .= "Q\n";

        // Narrative sentence
        $stream .= "BT\n";
        $stream .= "/F1 12 Tf\n";
        $stream .= "0.25 0.28 0.32 rg\n";
        $stream .= "140 350 Td\n";
        $stream .= "(has successfully completed all required industry milestone deliverables and evaluations for) Tj\n";
        $stream .= "ET\n";

        // Internship Program Title
        $stream .= "BT\n";
        $stream .= "/F2 20 Tf\n";
        $stream .= "0.11 0.47 0.36 rg\n";
        $approxProgWidth = strlen($cert->program_title ?? 'Internship') * 11;
        $progX = max(60, (int) (($width - $approxProgWidth) / 2));
        $stream .= "{$progX} 315 Td\n";
        $stream .= "({$programTitle}) Tj\n";
        $stream .= "ET\n";

        // Discipline and Practical Hours
        $stream .= "BT\n";
        $stream .= "/F1 11 Tf\n";
        $stream .= "0.40 0.43 0.47 rg\n";
        $stream .= "275 288 Td\n";
        $stream .= "({$discipline}  |  {$hours} Verified Practical Project Hours) Tj\n";
        $stream .= "ET\n";

        // Lower Footer Credential Metadata Box
        $stream .= "q\n";
        $stream .= "0.94 0.96 0.97 rg\n";
        $stream .= "60 90 722 135 re f\n";
        $stream .= "0.85 0.88 0.90 RG\n";
        $stream .= "1 w\n";
        $stream .= "60 90 722 135 re S\n";
        $stream .= "Q\n";

        // Left Column: Credential Details
        $stream .= "BT\n";
        $stream .= "/F2 10 Tf\n";
        $stream .= "0.09 0.17 0.27 rg\n";
        $stream .= "85 195 Td\n";
        $stream .= "(CREDENTIAL IDENTIFIER:) Tj\n";
        $stream .= "ET\n";

        $stream .= "BT\n";
        $stream .= "/F2 12 Tf\n";
        $stream .= "0.11 0.47 0.36 rg\n";
        $stream .= "85 175 Td\n";
        $stream .= "({$credentialId}) Tj\n";
        $stream .= "ET\n";

        $stream .= "BT\n";
        $stream .= "/F2 10 Tf\n";
        $stream .= "0.09 0.17 0.27 rg\n";
        $stream .= "85 145 Td\n";
        $stream .= "(ISSUED DATE:) Tj\n";
        $stream .= "ET\n";

        $stream .= "BT\n";
        $stream .= "/F1 11 Tf\n";
        $stream .= "0.25 0.28 0.32 rg\n";
        $stream .= "85 128 Td\n";
        $stream .= "({$issueDate}) Tj\n";
        $stream .= "ET\n";

        $stream .= "BT\n";
        $stream .= "/F1 9 Tf\n";
        $stream .= "0.45 0.48 0.52 rg\n";
        $stream .= "85 105 Td\n";
        $stream .= "(Online Verification: {$verificationUrl}) Tj\n";
        $stream .= "ET\n";

        // Right Column: Issuer Signature & Authority
        $stream .= "BT\n";
        $stream .= "/F3 18 Tf\n";
        $stream .= "0.09 0.17 0.27 rg\n";
        $stream .= "530 168 Td\n";
        $stream .= "({$instructorName}) Tj\n";
        $stream .= "ET\n";

        $stream .= "q\n";
        $stream .= "0.25 0.28 0.32 RG\n";
        $stream .= "1 w\n";
        $stream .= "520 160 230 0 re S\n";
        $stream .= "Q\n";

        $stream .= "BT\n";
        $stream .= "/F2 10 Tf\n";
        $stream .= "0.09 0.17 0.27 rg\n";
        $stream .= "530 144 Td\n";
        $stream .= "({$instructorTitle}) Tj\n";
        $stream .= "ET\n";

        $stream .= "BT\n";
        $stream .= "/F1 9 Tf\n";
        $stream .= "0.45 0.48 0.52 rg\n";
        $stream .= "530 128 Td\n";
        $stream .= "(InternProven Directorate of Academic & Industry Certification) Tj\n";
        $stream .= "ET\n";

        // Official Security Stamp Notice
        $stream .= "BT\n";
        $stream .= "/F2 8 Tf\n";
        $stream .= "0.55 0.58 0.62 rg\n";
        $stream .= "245 55 Td\n";
        $stream .= "(OFFICIAL SECURE CREDENTIAL  *  VERIFIABLE WORLDWIDE VIA INTERNPROVEN REGISTRY) Tj\n";
        $stream .= "ET\n";

        $streamLength = strlen($stream);

        // Build PDF 1.4 objects with tracked offsets
        $objects = [];

        // 1: Catalog
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        // 2: Pages
        $objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";

        // 3: Page
        $objects[3] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$width} {$height}] /Resources << /Font << /F1 4 0 R /F2 5 0 R /F3 6 0 R >> >> /Contents 7 0 R >>";

        // 4: Font Helvetica
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";

        // 5: Font Helvetica-Bold
        $objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";

        // 6: Font Times-Roman
        $objects[6] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-Roman /Encoding /WinAnsiEncoding >>";

        // 7: Contents Stream
        $objects[7] = "<< /Length {$streamLength} >>\nstream\n{$stream}\nendstream";

        // Assemble binary PDF with correct xref offsets
        $header = "%PDF-1.4\n%\xe2\xe3\xcf\xd3\n";
        $pdf = $header;
        $offsets = [];

        for ($i = 1; $i <= 7; $i++) {
            $offsets[$i] = strlen($pdf);
            $pdf .= "{$i} 0 obj\n" . $objects[$i] . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n";
        $pdf .= "0 8\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= 7; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n";
        $pdf .= "<< /Size 8 /Root 1 0 R >>\n";
        $pdf .= "startxref\n";
        $pdf .= "{$xrefOffset}\n";
        $pdf .= "%%EOF\n";

        return $pdf;
    }
}

