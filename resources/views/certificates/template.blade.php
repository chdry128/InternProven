<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Certificate of Completion - {{ $cert->credential_id ?: $cert->id }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 10mm;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #F8FAFC;
            color: #172B43;
            -webkit-print-color-adjust: exact;
        }

        /* Certificate Master Container with Double Border */
        .cert-outer-frame {
            border: 4px solid #142B4A;
            padding: 5px;
            background-color: #FFFFFF;
            height: 188mm;
        }
        .cert-inner-frame {
            border: 1.5px solid #C5A059;
            padding: 22px 35px;
            height: 184mm;
            position: relative;
            background-color: #FFFFFF;
        }

        /* Corner Decorative Motifs */
        .corner-tl { position: absolute; top: 8px; left: 8px; width: 22px; height: 22px; border-top: 3px solid #187A63; border-left: 3px solid #187A63; }
        .corner-tr { position: absolute; top: 8px; right: 8px; width: 22px; height: 22px; border-top: 3px solid #187A63; border-right: 3px solid #187A63; }
        .corner-bl { position: absolute; bottom: 8px; left: 8px; width: 22px; height: 22px; border-bottom: 3px solid #187A63; border-left: 3px solid #187A63; }
        .corner-br { position: absolute; bottom: 8px; right: 8px; width: 22px; height: 22px; border-bottom: 3px solid #187A63; border-right: 3px solid #187A63; }

        /* Header Branding */
        .cert-header {
            text-align: center;
            margin-bottom: 8px;
        }
        .brand-badge {
            font-size: 8.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #187A63;
            margin-bottom: 4px;
        }
        .cert-title {
            font-size: 26pt;
            font-weight: 800;
            color: #142B4A;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .title-divider {
            width: 140px;
            height: 3px;
            background-color: #C5A059;
            margin: 0 auto 10px auto;
        }
        .cert-subtext {
            font-size: 11pt;
            color: #64748B;
            font-style: italic;
            margin-bottom: 8px;
        }

        /* Recipient Name */
        .recipient-name {
            font-size: 24pt;
            font-weight: 800;
            color: #142B4A;
            text-align: center;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .name-underline {
            width: 380px;
            height: 1px;
            background-color: #CBD5E1;
            margin: 0 auto 12px auto;
        }

        /* Narrative */
        .narrative-text {
            font-size: 10pt;
            color: #475569;
            text-align: center;
            line-height: 1.5;
            max-width: 650px;
            margin: 0 auto 8px auto;
        }
        .program-title {
            font-size: 17pt;
            font-weight: 800;
            color: #187A63;
            text-align: center;
            margin-bottom: 4px;
            letter-spacing: 0.2px;
        }
        .program-discipline {
            font-size: 9.5pt;
            font-weight: 600;
            color: #64748B;
            text-align: center;
            margin-bottom: 14px;
        }

        /* Credential Footer Box */
        .footer-card {
            width: 100%;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 8px 14px;
            margin-top: 6px;
        }
        .footer-table {
            width: 100%;
        }
        .footer-table td {
            vertical-align: middle;
        }

        /* Left Column: Credential Info */
        .meta-col {
            width: 44%;
            font-size: 8pt;
            color: #475569;
            line-height: 1.45;
        }
        .meta-label {
            font-size: 7pt;
            font-weight: 700;
            color: #142B4A;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1px;
        }
        .meta-value-bold {
            font-size: 9pt;
            font-weight: 700;
            color: #187A63;
            font-family: monospace;
            margin-bottom: 5px;
        }
        .meta-url {
            color: #187A63;
            font-size: 7.5pt;
            word-break: break-all;
        }

        /* Center Column: Scannable QR Code */
        .qr-col {
            width: 20%;
            text-align: center;
            padding: 0 5px;
        }
        .qr-image {
            width: 82px;
            height: 82px;
            display: inline-block;
            border: 1px solid #CBD5E1;
            padding: 2px;
            background: #FFFFFF;
        }
        .qr-caption {
            font-size: 6.5pt;
            font-weight: 700;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* Right Column: Signature Block */
        .sig-col {
            width: 36%;
            text-align: right;
            padding-right: 5px;
        }
        .sig-line {
            width: 190px;
            border-bottom: 1px solid #475569;
            margin-left: auto;
            margin-bottom: 4px;
        }
        .sig-name {
            font-size: 9.5pt;
            font-weight: 700;
            color: #142B4A;
        }
        .sig-title {
            font-size: 7.5pt;
            color: #64748B;
            line-height: 1.3;
        }
        .sig-dept {
            font-size: 7pt;
            color: #187A63;
            font-weight: 600;
            margin-top: 2px;
        }

        /* Micro Security Notice */
        .security-badge {
            text-align: center;
            font-size: 6.5pt;
            font-weight: 700;
            color: #94A3B8;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 6px;
        }
    </style>
</head>
<body>
    <div class="cert-outer-frame">
        <div class="cert-inner-frame">
            <!-- Decorative Corners -->
            <div class="corner-tl"></div>
            <div class="corner-tr"></div>
            <div class="corner-bl"></div>
            <div class="corner-br"></div>

            <!-- Top Header -->
            <div class="cert-header">
                <div class="brand-badge">&bull; InternProven Academic &amp; Professional Registry &bull;</div>
                <h1 class="cert-title">Certificate of Completion</h1>
                <div class="title-divider"></div>
                <div class="cert-subtext">This is to officially certify that</div>
            </div>

            <!-- Recipient Name -->
            <div class="recipient-name">{{ $cert->student_name ?: 'Student Recipient' }}</div>
            <div class="name-underline"></div>

            <!-- Narrative -->
            <div class="narrative-text">
                has successfully fulfilled all industry milestone deliverables, evaluations, and practical requirements for the professional program:
            </div>

            <!-- Program Title & Discipline -->
            <div class="program-title">{{ $cert->program_title ?: 'Professional Internship Program' }}</div>
            <div class="program-discipline">
                {{ $cert->discipline ?: 'Applied Practical Track' }} &bull; {{ $cert->total_hours_completed ?: 40 }} Verified Project Hours
            </div>

            <!-- Credential & Verification Footer Box -->
            <div class="footer-card">
                <table class="footer-table" cellpadding="0" cellspacing="0">
                    <tr>
                        <!-- Left: Credential Metadata -->
                        <td class="meta-col">
                            <div class="meta-label">Credential Identifier:</div>
                            <div class="meta-value-bold">{{ $cert->credential_id ?: $cert->id }}</div>
                            <div class="meta-label">Date of Issuance:</div>
                            <div style="font-size: 8.5pt; color: #1E293B; margin-bottom: 4px;">
                                {{ $cert->issued_date ? $cert->issued_date->format('F j, Y') : date('F j, Y') }}
                            </div>
                            <div class="meta-label">Central Verification Registry:</div>
                            <div class="meta-url">{{ $verificationUrl }}</div>
                        </td>

                        <!-- Center: High-Resolution Scannable QR Code -->
                        <td class="qr-col">
                            <img class="qr-image" src="{{ $qrDataUri }}" alt="Scan to Verify" />
                            <div class="qr-caption">&bull; Scan to Verify &bull;</div>
                        </td>

                        <!-- Right: Signature Authority -->
                        <td class="sig-col">
                            <div class="sig-line"></div>
                            <div class="sig-name">{{ $cert->instructor_name ?: 'Academic Evaluation Board' }}</div>
                            <div class="sig-title">{{ $cert->instructor_title ?: 'Program Director & Lead Mentor' }}</div>
                            <div class="sig-dept">InternProven Directorate of Practical Credentialing</div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Bottom Security String -->
            <div class="security-badge">
                Official Secure Credential &bull; Cryptographically Indexed &bull; Verifiable Worldwide via InternProven Registry
            </div>
        </div>
    </div>
</body>
</html>
