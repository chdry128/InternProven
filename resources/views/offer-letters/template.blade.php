<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Internship Offer Letter - {{ $offerLetter->letter_number }}</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 24pt 32pt 24pt 32pt;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #0F172A;
            background-color: #FFFFFF;
            font-size: 8.5pt;
            line-height: 1.38;
            margin: 0;
            padding: 0;
        }

        /* Top Header & Letterhead */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border-bottom: 2px solid #0E1E38;
            padding-bottom: 6pt;
            margin-bottom: 8pt;
        }

        .brand-td {
            width: 58%;
            vertical-align: middle;
        }

        .meta-td {
            width: 42%;
            vertical-align: middle;
            text-align: right;
        }

        .brand-lockup-table {
            border-collapse: collapse;
        }

        .brand-icon-td {
            width: 30pt;
            vertical-align: middle;
            padding-right: 7pt;
        }

        .brand-icon {
            width: 28pt;
            height: 28pt;
            display: block;
        }

        .brand-text-td {
            vertical-align: middle;
        }

        .brand-logo {
            font-size: 18pt;
            font-weight: 800;
            color: #0E1E38;
            letter-spacing: -0.5px;
            line-height: 1.1;
            margin: 0;
        }

        .brand-badge {
            display: inline-block;
            background-color: #FEF3C7;
            color: #92400E;
            font-size: 6pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 1.5pt 4pt;
            border-radius: 2pt;
            margin-left: 3pt;
            vertical-align: middle;
        }

        .brand-tagline {
            font-size: 7pt;
            font-weight: 700;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2pt;
        }

        .header-meta {
            font-size: 7.5pt;
            color: #64748B;
            line-height: 1.3;
        }

        .header-meta strong {
            color: #0E1E38;
        }

        /* Document Title */
        .doc-title-container {
            text-align: center;
            margin: 6pt 0 8pt 0;
        }

        .doc-badge {
            display: inline-block;
            background-color: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
            font-size: 7pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 2pt 8pt;
            border-radius: 10pt;
            margin-bottom: 3pt;
        }

        .doc-title {
            font-size: 13pt;
            font-weight: 800;
            color: #0E1E38;
            letter-spacing: -0.2px;
            margin: 0;
            text-transform: uppercase;
        }

        /* Metadata Strip */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 4pt;
            margin-bottom: 8pt;
        }

        .meta-table td {
            padding: 3.5pt 6pt;
            border: 1px solid #E2E8F0;
            vertical-align: middle;
            font-size: 8pt;
        }

        .meta-label {
            color: #64748B;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 6.5pt;
            letter-spacing: 0.3px;
            background-color: #F1F5F9;
            width: 20%;
        }

        .meta-value {
            color: #0E1E38;
            font-weight: 600;
            width: 30%;
        }

        /* Salutation & Body Text */
        .salutation {
            font-size: 9.5pt;
            font-weight: 700;
            color: #0E1E38;
            margin-bottom: 4pt;
        }

        .body-p {
            margin: 0 0 5pt 0;
            text-align: justify;
            color: #334155;
            font-size: 8.5pt;
            line-height: 1.4;
        }

        /* Program Framework Table */
        .framework-title {
            font-size: 8.5pt;
            font-weight: 800;
            color: #0E1E38;
            margin: 6pt 0 4pt 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #187A63;
            padding-left: 5pt;
        }

        .framework-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 6pt;
            font-size: 8pt;
        }

        .framework-table th, .framework-table td {
            border: 1px solid #E2E8F0;
            padding: 3.5pt 6pt;
            vertical-align: middle;
        }

        .framework-table th {
            background-color: #F1F5F9;
            color: #0E1E38;
            text-align: left;
            font-weight: 700;
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            width: 25%;
        }

        .framework-table td {
            background-color: #FFFFFF;
            color: #334155;
            font-weight: 500;
            width: 75%;
        }

        /* Key Responsibilities list */
        .milestones-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-left: 3px solid #0E1E38;
            border-radius: 3pt;
            padding: 5pt 8pt;
            margin-bottom: 6pt;
            font-size: 7.5pt;
            line-height: 1.35;
        }

        .milestones-box strong.box-title {
            color: #0E1E38;
            text-transform: uppercase;
            font-size: 7pt;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 2pt;
        }

        .milestones-box ul {
            margin: 0 0 0 12pt;
            padding: 0;
            color: #334155;
        }

        .milestones-box li {
            margin-bottom: 1.5pt;
        }

        /* Academic Notice / Disclaimer */
        .disclaimer-box {
            background-color: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 3px solid #D97706;
            padding: 4pt 6pt;
            margin-bottom: 8pt;
            font-size: 6.8pt;
            color: #92400E;
            line-height: 1.3;
        }

        /* Signatory & Verification Block */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border-top: 1.5px solid #0E1E38;
            padding-top: 6pt;
            margin-top: 4pt;
        }

        .sig-block {
            width: 54%;
            vertical-align: top;
            padding-top: 4pt;
        }

        .sig-seal {
            width: 46%;
            vertical-align: top;
            text-align: right;
            padding-top: 4pt;
        }

        .sig-salute {
            font-size: 7.5pt;
            color: #64748B;
            margin-bottom: 4pt;
        }

        .sig-name {
            font-size: 9.5pt;
            font-weight: 800;
            color: #0E1E38;
            margin: 0;
            line-height: 1.2;
        }

        .sig-title {
            font-size: 8pt;
            font-weight: 700;
            color: #187A63;
            margin: 1pt 0;
        }

        .sig-org {
            font-size: 7.5pt;
            color: #64748B;
            margin: 0;
        }

        .official-seal-badge {
            display: inline-block;
            border: 1.5px solid #0E1E38;
            background-color: #F8FAFC;
            border-radius: 3pt;
            padding: 2.5pt 5pt;
            margin-top: 5pt;
            font-size: 6.5pt;
            font-weight: 800;
            color: #0E1E38;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .verify-card {
            display: inline-block;
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 4pt;
            padding: 5pt 7pt;
            text-align: left;
            font-size: 7pt;
            width: 95%;
        }

        .verify-card-header {
            font-weight: 800;
            color: #0E1E38;
            margin-bottom: 1.5pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 6.8pt;
        }

        .verify-card-url {
            color: #187A63;
            font-family: monospace;
            font-size: 6.8pt;
            word-break: break-all;
            margin: 1.5pt 0;
        }

        .verify-card-token {
            color: #64748B;
            font-family: monospace;
            font-size: 6.2pt;
        }
    </style>
</head>
<body>

    <!-- Letterhead -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="brand-td">
                <table class="brand-lockup-table" cellpadding="0" cellspacing="0">
                    <tr>
                        @if(!empty($logoDataUri))
                        <td class="brand-icon-td">
                            <img class="brand-icon" src="{{ $logoDataUri }}" alt="InternProven" />
                        </td>
                        @endif
                        <td class="brand-text-td">
                            <div class="brand-logo">
                                <span style="color:#0E1E38;">Intern</span><span style="color:#007651;">Proven</span>
                                <span class="brand-badge">VERIFIED</span>
                            </div>
                            <div class="brand-tagline">Real Experience. Verified Skills.</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="meta-td">
                <div class="header-meta">
                    <strong>Official Issuing Directorate</strong><br>
                    InternProven Career &amp; Practical Education Platform<br>
                    Verification Portal: <strong style="color: #187A63;">https://internproven.in</strong><br>
                    Kathmandu, Nepal &bull; admissions@internproven.in
                </div>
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
            <td class="meta-label">Letter Ref:</td>
            <td class="meta-value">{{ $offerLetter->letter_number }}</td>
            <td class="meta-label">Date of Issuance:</td>
            <td class="meta-value">{{ $offerLetter->issue_date->format('F d, Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Candidate Name:</td>
            <td class="meta-value">{{ $offerLetter->student_name }}</td>
            <td class="meta-label">Commencement Date:</td>
            <td class="meta-value">{{ $offerLetter->start_date ? $offerLetter->start_date->format('F d, Y') : $offerLetter->issue_date->format('F d, Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Candidate Email:</td>
            <td class="meta-value">{{ $offerLetter->student_email }}</td>
            <td class="meta-label">Academic Track:</td>
            <td class="meta-value">{{ $offerLetter->academic_category ?: 'Practical Industry Track' }}</td>
        </tr>
    </table>

    <!-- Salutation & Acceptance Statement -->
    <div class="salutation">Dear {{ $offerLetter->student_name }},</div>

    <p class="body-p">
        On behalf of <strong>InternProven</strong>, we are pleased to extend this formal offer of admission for the 
        <strong>{{ $offerLetter->internship_title }}</strong> experiential learning fellowship. You are officially designated as a 
        <strong>{{ $offerLetter->position_title ?: 'Practical Intern & Research Trainee' }}</strong>.
    </p>

    <p class="body-p">
        InternProven provides structured virtual workplace simulations that bridge academic coursework with high-standard industry practice. You will execute sequential practical milestones designed by experienced mentors to build verified portfolio evidence.
    </p>

    <!-- Program Framework Table -->
    <div class="framework-title">Program Specifications &amp; Parameters</div>
    <table class="framework-table" cellpadding="0" cellspacing="0">
        <tr>
            <th>Program Title</th>
            <td><strong>{{ $offerLetter->internship_title }}</strong></td>
        </tr>
        <tr>
            <th>Discipline / Domain</th>
            <td>{{ $offerLetter->discipline ?: 'Applied Practical Sciences' }}</td>
        </tr>
        <tr>
            <th>Duration &amp; Workload</th>
            <td>{{ $offerLetter->estimated_duration ?: '6 Weeks' }} &bull; Recommended effort: {{ $offerLetter->weekly_effort ?: '6–8 Hours / Week' }}</td>
        </tr>
        <tr>
            <th>Delivery &amp; Mentorship</th>
            <td>100% Online &bull; Asynchronous Guided Milestones &bull; Evaluator Rubric Feedback</td>
        </tr>
    </table>

    <!-- Core Academic Expectations -->
    <div class="milestones-box">
        <strong class="box-title">&bull; Core Fellowship Requirements &bull;</strong>
        <ul>
            <li><strong>Sequential Milestone Execution:</strong> Complete each practical task sequentially, producing substantive portfolio deliverables.</li>
            <li><strong>Mentor Review &amp; Passing Standard:</strong> All submissions are evaluated against 100-point rubrics (passing score: 60/100). Iterative revisions are supported.</li>
            <li><strong>Credential Verification:</strong> Upon successful approval of all milestones, an official <strong>Certificate of Completion</strong> and <strong>Skill Passport</strong> are issued.</li>
        </ul>
    </div>

    <!-- Legal & Academic Notice Disclaimer -->
    <div class="disclaimer-box">
        <strong>ACADEMIC NOTICE:</strong> This fellowship is an educational experiential learning appointment. It does not constitute an employer-employee relationship. Continued enrollment is governed by adherence to the InternProven Academic Honor Code and Terms of Service.
    </div>

    <!-- Signatory & Security Footer -->
    <table class="footer-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="sig-block">
                <div class="sig-salute">Sincerely &amp; with warm regards,</div>
                <div class="sig-name">{{ $offerLetter->signatory_name }}</div>
                <div class="sig-title">{{ $offerLetter->signatory_designation }}</div>
                <div class="sig-org">{{ $offerLetter->issuer_name }} Directorate</div>
                <div class="official-seal-badge">&bull; Digitally Authenticated Credential &bull;</div>
            </td>
            <td class="sig-seal">
                <div class="verify-card">
                    <div class="verify-card-header">&bull; Digital Verification Registry &bull;</div>
                    <div style="font-size: 6.5pt; color: #64748B;">Verify online at our central ledger:</div>
                    <div class="verify-card-url">{{ $offerLetter->getVerificationUrl() }}</div>
                    <div class="verify-card-token">Token: {{ substr($offerLetter->verification_token, 0, 24) }}...</div>
                    <div style="margin-top: 2pt; color: #94A3B8; font-size: 6.2pt;">
                        Letter Reference: <strong>{{ $offerLetter->letter_number }}</strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
