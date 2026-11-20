<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Internship Offer Letter - {{ $offerLetter->letter_number }}</title>
    <style>
        @page {
            margin: 28pt 35pt 35pt 35pt;
            size: a4 portrait;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #172B43;
            background-color: #FFFFFF;
            font-size: 10pt;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* Top Header & Letterhead */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #142B4A;
            padding-bottom: 12pt;
            margin-bottom: 14pt;
        }

        .brand-logo {
            font-size: 20pt;
            font-weight: 800;
            color: #142B4A;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .brand-tagline {
            font-size: 8pt;
            font-weight: 600;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2pt;
        }

        .header-meta {
            text-align: right;
            font-size: 8pt;
            color: #64748B;
            line-height: 1.35;
        }

        .header-meta strong {
            color: #142B4A;
        }

        /* Document Title */
        .doc-title-container {
            text-align: center;
            margin: 10pt 0 14pt 0;
        }

        .doc-badge {
            display: inline-block;
            background-color: #F0FDF4;
            color: #187A63;
            border: 1px solid #BBF7D0;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 3pt 10pt;
            border-radius: 12pt;
            margin-bottom: 4pt;
        }

        .doc-title {
            font-size: 15pt;
            font-weight: 800;
            color: #142B4A;
            letter-spacing: -0.2px;
            margin: 0;
            text-transform: uppercase;
        }

        /* Reference Grid */
        .meta-table {
            width: 100%;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6pt;
            padding: 8pt 12pt;
            margin-bottom: 14pt;
            font-size: 8.5pt;
        }

        .meta-table td {
            padding: 2pt 4pt;
        }

        .meta-label {
            color: #64748B;
            font-weight: 600;
            width: 25%;
        }

        .meta-value {
            color: #142B4A;
            font-weight: 700;
            width: 25%;
        }

        /* Salutation & Body Text */
        .salutation {
            font-size: 11pt;
            font-weight: 700;
            color: #142B4A;
            margin-bottom: 8pt;
        }

        .body-p {
            margin: 0 0 9pt 0;
            text-align: justify;
            color: #334155;
            font-size: 9.5pt;
            line-height: 1.45;
        }

        /* Program Framework Table */
        .framework-title {
            font-size: 10pt;
            font-weight: 700;
            color: #142B4A;
            margin: 10pt 0 5pt 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #187A63;
            padding-left: 6pt;
        }

        .framework-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10pt;
            font-size: 8.5pt;
        }

        .framework-table th, .framework-table td {
            border: 1px solid #E2E8F0;
            padding: 5pt 8pt;
        }

        .framework-table th {
            background-color: #F1F5F9;
            color: #142B4A;
            text-align: left;
            font-weight: 700;
            width: 32%;
        }

        .framework-table td {
            background-color: #FFFFFF;
            color: #334155;
            font-weight: 500;
        }

        /* Key Responsibilities list */
        .milestones-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 4pt;
            padding: 8pt 10pt;
            margin-bottom: 10pt;
            font-size: 8.5pt;
        }

        .milestones-box ul {
            margin: 3pt 0 0 16pt;
            padding: 0;
            color: #334155;
        }

        .milestones-box li {
            margin-bottom: 3pt;
        }

        /* Disclaimer Box */
        .disclaimer-box {
            background-color: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 3px solid #F59E0B;
            padding: 6pt 8pt;
            margin-bottom: 12pt;
            font-size: 7.5pt;
            color: #78350F;
            line-height: 1.35;
        }

        /* Signatory & Verification Block */
        .footer-table {
            width: 100%;
            border-top: 1px solid #E2E8F0;
            padding-top: 10pt;
            margin-top: 8pt;
        }

        .sig-block {
            width: 55%;
            vertical-align: top;
        }

        .sig-seal {
            width: 45%;
            vertical-align: top;
            text-align: right;
        }

        .sig-name {
            font-size: 10pt;
            font-weight: 700;
            color: #142B4A;
            margin: 0;
        }

        .sig-title {
            font-size: 8.5pt;
            font-weight: 600;
            color: #187A63;
            margin: 1pt 0;
        }

        .sig-org {
            font-size: 8pt;
            color: #64748B;
            margin: 0;
        }

        .verify-card {
            display: inline-block;
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 4pt;
            padding: 6pt 10pt;
            text-align: left;
            font-size: 7.5pt;
        }

        .verify-card-header {
            font-weight: 700;
            color: #142B4A;
            margin-bottom: 2pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .verify-card-url {
            color: #187A63;
            font-family: monospace;
            font-size: 7.5pt;
            word-break: break-all;
        }

        .verify-card-token {
            color: #64748B;
            font-family: monospace;
            font-size: 6.5pt;
            margin-top: 2pt;
        }

        .official-seal-badge {
            display: inline-block;
            border: 2px solid #142B4A;
            border-radius: 3pt;
            padding: 3pt 6pt;
            margin-top: 6pt;
            font-size: 6.5pt;
            font-weight: 700;
            color: #142B4A;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <!-- Letterhead -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="vertical-align: middle;">
                <div class="brand-logo">InternProven</div>
                <div class="brand-tagline">Real Experience. Verified Skills.</div>
            </td>
            <td class="header-meta" style="vertical-align: middle;">
                <strong>Official Issuing Directorate</strong><br>
                InternProven Career & Practical Education Platform<br>
                Kathmandu, Nepal &bull; admissions@internproven.in<br>
                Verification: <strong>https://internproven.in</strong>
            </td>
        </tr>
    </table>

    <!-- Document Title -->
    <div class="doc-title-container">
        <div class="doc-badge">Official Academic Fellowship Offer</div>
        <h1 class="doc-title">Letter of Internship Offer &amp; Acceptance</h1>
    </div>

    <!-- Metadata Strip -->
    <table class="meta-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="meta-label">Letter Reference No:</td>
            <td class="meta-value">{{ $offerLetter->letter_number }}</td>
            <td class="meta-label">Date of Issuance:</td>
            <td class="meta-value">{{ $offerLetter->issue_date->format('F d, Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Enrolled Student:</td>
            <td class="meta-value">{{ $offerLetter->student_name }}</td>
            <td class="meta-label">Commencement Date:</td>
            <td class="meta-value">{{ $offerLetter->start_date ? $offerLetter->start_date->format('F d, Y') : $offerLetter->issue_date->format('F d, Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Student Email:</td>
            <td class="meta-value">{{ $offerLetter->student_email }}</td>
            <td class="meta-label">Academic Stream:</td>
            <td class="meta-value">{{ $offerLetter->academic_category ?: 'Practical Industry Track' }}</td>
        </tr>
    </table>

    <!-- Salutation & Acceptance Statement -->
    <div class="salutation">Dear {{ $offerLetter->student_name }},</div>

    <p class="body-p">
        On behalf of <strong>InternProven</strong>, we are pleased to extend this formal offer of acceptance for the 
        <strong>{{ $offerLetter->internship_title }}</strong> program. Based on your enrollment and registration, you have been admitted as a <strong>{{ $offerLetter->position_title ?: 'Practical Intern & Research Trainee' }}</strong>.
    </p>

    <p class="body-p">
        InternProven is committed to bridging the divide between theoretical academics and high-standard industry practice. As part of this program, you will undertake hands-on, sequential milestones designed by subject-matter mentors to simulate professional problem-solving and produce tangible deliverables.
    </p>

    <!-- Program Framework Table -->
    <div class="framework-title">Program Specifications &amp; Parameters</div>
    <table class="framework-table" cellpadding="0" cellspacing="0">
        <tr>
            <th>Internship Title</th>
            <td><strong>{{ $offerLetter->internship_title }}</strong></td>
        </tr>
        <tr>
            <th>Domain / Discipline</th>
            <td>{{ $offerLetter->discipline ?: 'Applied Practical Sciences' }}</td>
        </tr>
        <tr>
            <th>Estimated Program Duration</th>
            <td>{{ $offerLetter->estimated_duration ?: '4 Weeks (Self-Paced Sequential Milestones)' }}</td>
        </tr>
        <tr>
            <th>Recommended Weekly Effort</th>
            <td>{{ $offerLetter->weekly_effort ?: '5 - 8 Hours per week' }}</td>
        </tr>
        <tr>
            <th>Delivery &amp; Mentorship Model</th>
            <td>100% Online &bull; Asynchronous Guided Tasks &bull; Expert Review &amp; Feedback</td>
        </tr>
    </table>

    <!-- Core Expectations -->
    <div class="milestones-box">
        <strong style="color: #142B4A; text-transform: uppercase; font-size: 8pt; letter-spacing: 0.5px;">Core Academic &amp; Project Requirements:</strong>
        <ul>
            <li><strong>Practical Milestone Execution:</strong> You are expected to complete each assigned task sequentially, producing substantive evidence and reports.</li>
            <li><strong>Mentor Review &amp; Revisions:</strong> All deliverables undergo rigorous evaluation. Students may incorporate mentor feedback and resubmit revisions to achieve competency.</li>
            <li><strong>Certification &amp; Portfolio:</strong> Upon successful verification of all program tasks, you will be awarded an official InternProven Certificate of Completion and verifiable Skill Passport credential.</li>
        </ul>
    </div>

    <!-- Legal & Academic Nature Disclaimer -->
    <div class="disclaimer-box">
        <strong>ACADEMIC NOTICE &amp; DISCLAIMER:</strong> This offer represents acceptance into an educational experiential learning and skill-building fellowship. This appointment is educational in nature and does not constitute an employer-employee relationship or an offer of employment. Continued enrollment is subject to adherence to the InternProven Academic Honor Code and Terms of Service.
    </div>

    <!-- Signatory & Security Footer -->
    <table class="footer-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="sig-block">
                <p style="font-size: 8pt; color: #64748B; margin-bottom: 12pt;">Sincerely &amp; with warm regards,</p>
                <div class="sig-name">{{ $offerLetter->signatory_name }}</div>
                <div class="sig-title">{{ $offerLetter->signatory_designation }}</div>
                <div class="sig-org">{{ $offerLetter->issuer_name }} Directorate</div>
                <div class="official-seal-badge">&bull; Digitally Authenticated Credential &bull;</div>
            </td>
            <td class="sig-seal">
                <div class="verify-card">
                    <div class="verify-card-header">&bull; Digital Credential Verification &bull;</div>
                    <div>Verify online at our central registry:</div>
                    <div class="verify-card-url">{{ $offerLetter->getVerificationUrl() }}</div>
                    <div class="verify-card-token">Token: {{ substr($offerLetter->verification_token, 0, 24) }}...</div>
                    <div style="margin-top: 3pt; color: #94A3B8; font-size: 6.5pt;">
                        Letter ID: {{ $offerLetter->letter_number }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
