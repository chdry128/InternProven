<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Internship Offer Letter - {{ $offerLetter->internship_title }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #F8FAFC;
            color: #172B43;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 24px;
            margin-bottom: 24px;
        }
        .header {
            background-color: #142B4A;
            padding: 28px 32px;
            text-align: left;
        }
        .brand-name {
            font-size: 24px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .brand-tagline {
            font-size: 11px;
            font-weight: 600;
            color: #7CE8D3;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 4px;
        }
        .content {
            padding: 32px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #142B4A;
            margin-bottom: 16px;
        }
        .lead-text {
            font-size: 15px;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 24px;
        }
        .details-card {
            background-color: #F1F5F9;
            border-left: 4px solid #187A63;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .card-row {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .card-row:last-child {
            margin-bottom: 0;
        }
        .card-label {
            color: #64748B;
            font-weight: 600;
            display: inline-block;
            width: 140px;
        }
        .card-val {
            color: #142B4A;
            font-weight: 700;
        }
        .attachment-alert {
            background-color: #ECFDF5;
            border: 1px solid #A7F3D0;
            border-radius: 6px;
            padding: 16px;
            margin-bottom: 28px;
            font-size: 14px;
            color: #065F46;
        }
        .btn-container {
            text-align: center;
            margin: 28px 0;
        }
        .btn {
            display: inline-block;
            background-color: #187A63;
            color: #FFFFFF !important;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(24, 122, 99, 0.2);
        }
        .verification-note {
            background-color: #F8FAFC;
            border: 1px dashed #CBD5E1;
            border-radius: 6px;
            padding: 14px;
            margin-top: 24px;
            font-size: 12px;
            color: #64748B;
            line-height: 1.5;
        }
        .verification-link {
            color: #187A63;
            word-break: break-all;
            text-decoration: underline;
        }
        .footer {
            background-color: #0F172A;
            padding: 24px 32px;
            text-align: center;
            font-size: 12px;
            color: #94A3B8;
            line-height: 1.6;
        }
        .footer a {
            color: #38BDF8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Brand Header -->
        <div class="header">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td style="vertical-align: middle; padding-right: 12px;">
                        <img src="{{ rtrim(config('app.url', 'https://internproven.in'), '/') }}/images/branding/brand-mark-white.png" alt="InternProven" width="44" height="44" style="display: block; width: 44px; height: 44px; border: 0;" />
                    </td>
                    <td style="vertical-align: middle;">
                        <div class="brand-name"><span style="color:#FFFFFF;">Intern</span><span style="color:#2ED3B7;">Proven</span></div>
                        <div class="brand-tagline">Real Experience. Verified Skills.</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Body Content -->
        <div class="content">
            <div class="greeting">Congratulations, {{ $offerLetter->student_name }}!</div>

            <p class="lead-text">
                We are delighted to confirm that your enrollment has been officially activated. You are formally accepted into the 
                <strong>{{ $offerLetter->internship_title }}</strong> program.
            </p>

            <!-- Program Summary Card -->
            <div class="details-card">
                <div class="card-row">
                    <span class="card-label">Program:</span>
                    <span class="card-val">{{ $offerLetter->internship_title }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Reference ID:</span>
                    <span class="card-val">{{ $offerLetter->letter_number }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Academic Track:</span>
                    <span class="card-val">{{ $offerLetter->academic_category ?: 'Practical Industry Track' }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Commencement:</span>
                    <span class="card-val">{{ $offerLetter->start_date ? $offerLetter->start_date->format('F d, Y') : $offerLetter->issue_date->format('F d, Y') }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Duration &amp; Pace:</span>
                    <span class="card-val">{{ $offerLetter->estimated_duration ?: '4 Weeks' }} (Self-Paced Sequential Tasks)</span>
                </div>
            </div>

            <!-- PDF Attachment Callout -->
            <div class="attachment-alert">
                <strong>📎 Formal Offer Letter Attached:</strong><br>
                Your official, tamper-proof Offer Letter PDF is attached to this email. It contains your program terms, milestone requirements, authorized signatories, and cryptographic verification token.
            </div>

            <!-- CTA Button -->
            <div class="btn-container">
                <a href="{{ url('/tasks') }}" class="btn" target="_blank">Access Your Curriculum Workspace &rarr;</a>
            </div>

            <p style="font-size: 14px; color: #475569; line-height: 1.5;">
                Your next milestone deliverable is ready in your student portal. Complete each assigned task sequentially, upload your deliverables for mentor evaluation, and earn your verified credentials.
            </p>

            <!-- Verification Info -->
            <div class="verification-note">
                <strong>Digital Credential Verification:</strong><br>
                This document is recorded in the InternProven central academic registry. Anyone wishing to confirm your active status or verify this offer may do so at:<br>
                <a href="{{ $offerLetter->getVerificationUrl() }}" class="verification-link" target="_blank">{{ $offerLetter->getVerificationUrl() }}</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} InternProven Directorate. All rights reserved.<br>
            Official Career &amp; Experiential Learning Platform &bull; Kathmandu, Nepal<br>
            Questions? Contact admissions: <a href="mailto:admissions@internproven.in">admissions@internproven.in</a>
        </div>
    </div>
</body>
</html>
