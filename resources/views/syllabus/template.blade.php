<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Curriculum Syllabus — {{ $internship->title }}</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 36pt 42pt 42pt 42pt;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.45;
            color: #1E293B;
            background-color: #FFFFFF;
            margin: 0;
            padding: 0;
        }

        /* Top Header & Letterhead */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border-bottom: 2.5px solid #0E1E38;
            margin-bottom: 14pt;
            padding-bottom: 8pt;
        }

        .brand-td {
            width: 60%;
            vertical-align: top;
            padding-bottom: 8pt;
        }

        .meta-td {
            width: 40%;
            vertical-align: top;
            text-align: right;
            padding-bottom: 8pt;
        }

        .brand-lockup-table {
            border-collapse: collapse;
        }

        .brand-icon-td {
            width: 32pt;
            vertical-align: middle;
            padding-right: 7pt;
        }

        .brand-icon {
            width: 30pt;
            height: 30pt;
            display: block;
        }

        .brand-text-td {
            vertical-align: middle;
        }

        .brand-title {
            font-size: 20pt;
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
            font-size: 6.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 1.5pt 5pt;
            border-radius: 3pt;
            margin-left: 4pt;
            vertical-align: middle;
        }

        .brand-tagline {
            font-size: 7.5pt;
            font-weight: 700;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 3pt;
        }

        .header-meta {
            font-size: 8pt;
            color: #64748B;
            line-height: 1.4;
        }

        .header-meta strong {
            color: #0E1E38;
        }

        .header-meta-url {
            color: #187A63;
            font-weight: 600;
        }

        /* Program Title Section */
        .title-block {
            margin-bottom: 12pt;
        }

        .doc-badge {
            display: inline-block;
            background-color: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 2.5pt 7pt;
            border-radius: 4pt;
            margin-bottom: 4pt;
        }

        .program-title {
            font-size: 17pt;
            font-weight: 800;
            color: #0E1E38;
            letter-spacing: -0.3px;
            line-height: 1.25;
            margin: 3pt 0 0 0;
        }

        /* Overview Metadata Grid */
        .overview-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 4pt;
            margin-bottom: 14pt;
        }

        .overview-table td {
            padding: 5pt 8pt;
            border: 1px solid #E2E8F0;
            vertical-align: middle;
            font-size: 8.5pt;
        }

        .overview-label {
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            font-size: 7pt;
            letter-spacing: 0.4px;
            background-color: #F1F5F9;
            width: 22%;
        }

        .overview-value {
            font-weight: 600;
            color: #0F172A;
            width: 28%;
        }

        /* Section Headings */
        .section-heading {
            font-size: 9.5pt;
            font-weight: 800;
            color: #0E1E38;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 1.5px solid #187A63;
            padding-bottom: 3pt;
            margin-top: 12pt;
            margin-bottom: 7pt;
            page-break-after: avoid;
        }

        .prose-p {
            font-size: 8.5pt;
            color: #334155;
            line-height: 1.5;
            margin-bottom: 8pt;
            text-align: justify;
        }

        .capstone-box {
            background-color: #F0FDF4;
            border: 1px solid #BBF7D0;
            border-left: 3.5px solid #187A63;
            padding: 6pt 10pt;
            margin-bottom: 10pt;
            border-radius: 3pt;
            font-size: 8.5pt;
            color: #166534;
            page-break-inside: avoid;
        }

        /* Milestones Cards */
        .milestone-card {
            border: 1px solid #E2E8F0;
            border-left: 3.5px solid #187A63;
            background-color: #FAFAFC;
            border-radius: 4pt;
            padding: 8pt 10pt;
            margin-bottom: 8pt;
            page-break-inside: avoid;
        }

        .milestone-header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 4pt;
        }

        .milestone-header-left {
            width: 75%;
            vertical-align: top;
        }

        .milestone-header-right {
            width: 25%;
            vertical-align: top;
            text-align: right;
        }

        .milestone-number {
            font-size: 7pt;
            font-weight: 800;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 1.5pt;
        }

        .milestone-title {
            font-size: 9.5pt;
            font-weight: 700;
            color: #0E1E38;
            line-height: 1.25;
        }

        .milestone-effort-pill {
            display: inline-block;
            background-color: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
            font-size: 7.5pt;
            font-weight: 700;
            padding: 1.5pt 6pt;
            border-radius: 3pt;
            white-space: nowrap;
        }

        .milestone-desc {
            font-size: 8pt;
            color: #334155;
            line-height: 1.45;
            margin-bottom: 5pt;
        }

        .milestone-footer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 3pt;
        }

        .milestone-deliverable-box {
            font-size: 7.5pt;
            color: #1E3A8A;
            background-color: #EFF6FF;
            border: 1px solid #DBEAFE;
            padding: 3pt 6pt;
            border-radius: 3pt;
            vertical-align: middle;
        }

        .milestone-deliverable-box strong {
            color: #1E40AF;
        }

        .milestone-passing-pill {
            font-size: 7pt;
            font-weight: 700;
            color: #047857;
            background-color: #ECFDF5;
            border: 1px solid #A7F3D0;
            padding: 2.5pt 5pt;
            border-radius: 3pt;
            text-align: right;
            white-space: nowrap;
            width: 120pt;
        }

        /* Evaluation & Quality Standard Box */
        .eval-box {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-left: 3.5px solid #0E1E38;
            border-radius: 4pt;
            padding: 8pt 10pt;
            margin-top: 12pt;
            margin-bottom: 12pt;
            font-size: 8pt;
            color: #334155;
            line-height: 1.45;
            page-break-inside: avoid;
        }

        .eval-title {
            font-size: 8pt;
            font-weight: 800;
            color: #0E1E38;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2pt;
        }

        /* Document Footer */
        .syllabus-footer {
            margin-top: 14pt;
            border-top: 1px solid #E2E8F0;
            padding-top: 6pt;
            font-size: 7pt;
            color: #94A3B8;
            width: 100%;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .footer-left {
            text-align: left;
            width: 70%;
        }

        .footer-right {
            text-align: right;
            width: 30%;
        }
    </style>
</head>
<body>
    <!-- Top Header & Letterhead -->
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
                            <div class="brand-title">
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
                    <strong>Official Academic Syllabus</strong><br>
                    Published: {{ $generatedAt }}<br>
                    Central Registry: <span class="header-meta-url">https://internproven.in</span><br>
                    Program Ref: <strong>{{ strtoupper(str_replace('-', '', $internship->slug ?? $internship->id)) }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <!-- Program Title Block -->
    <div class="title-block">
        <div class="doc-badge">Official Curriculum Framework</div>
        <h1 class="program-title">{{ $internship->title }}</h1>
    </div>

    <!-- Overview Metadata Grid -->
    <table class="overview-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="overview-label">Discipline / Field:</td>
            <td class="overview-value">{{ $internship->discipline }}</td>
            <td class="overview-label">Academic Track:</td>
            <td class="overview-value">{{ $internship->isJunior() ? '+2 Secondary / Junior Track' : 'Bachelor / Career Track' }}</td>
        </tr>
        <tr>
            <td class="overview-label">Estimated Duration:</td>
            <td class="overview-value">{{ $internship->estimated_duration ?: '6 Weeks' }}</td>
            <td class="overview-label">Weekly Workload:</td>
            <td class="overview-value">{{ $internship->weekly_effort ?: '6–8 Hours / Week' }}</td>
        </tr>
        <tr>
            <td class="overview-label">Proficiency Level:</td>
            <td class="overview-value">{{ ucfirst($internship->level ?: 'Intermediate') }}</td>
            <td class="overview-label">Milestone Structure:</td>
            <td class="overview-value">{{ $tasks->count() }} Sequential Tasks</td>
        </tr>
        <tr>
            <td class="overview-label">Passing Standard:</td>
            <td class="overview-value">60 / 100 Points per Task</td>
            <td class="overview-label">Credential Awarded:</td>
            <td class="overview-value">Certificate &amp; Skill Passport</td>
        </tr>
    </table>

    <!-- Program Overview & Learning Objectives -->
    <div class="section-heading">Program Overview &amp; Learning Objectives</div>
    <div class="prose-p">
        {{ $internship->description ?: 'This virtual internship provides structured, practical project milestones mirroring real-world industry demands. Students complete hands-on assignments, receive professional mentor evaluation, and accumulate verified portfolio deliverables.' }}
    </div>

    @if(!empty($internship->target_audience))
        <div class="section-heading">Target Audience &amp; Academic Scope</div>
        <div class="prose-p">
            <strong>Target Candidates:</strong> 
            @if(is_array($internship->target_audience))
                {{ implode(', ', $internship->target_audience) }}
            @else
                {{ $internship->target_audience }}
            @endif
            <br>
            @if(!empty($internship->curriculum_connections))
                <strong>Curriculum Alignment:</strong> 
                @if(is_array($internship->curriculum_connections))
                    @php
                        $connections = [];
                        foreach ($internship->curriculum_connections as $key => $val) {
                            $connections[] = is_string($key) && !is_numeric($key) ? "$key: $val" : $val;
                        }
                    @endphp
                    {{ implode(' • ', $connections) }}
                @else
                    {{ $internship->curriculum_connections }}
                @endif
            @endif
        </div>
    @endif

    @if(!empty($internship->final_project_title))
        <div class="section-heading">Capstone Deliverable &amp; Portfolio Asset</div>
        <div class="capstone-box">
            <strong>Final Portfolio Capstone:</strong> {{ $internship->final_project_title }}
        </div>
    @endif

    <!-- Sequential Curriculum Milestones -->
    <div class="section-heading">Sequential Milestone Curriculum ({{ $tasks->count() }} Milestones)</div>
    @if($tasks->isEmpty())
        <div class="prose-p" style="font-style: italic; color: #64748B;">
            Milestone task specifications are currently being updated by the academic evaluation board.
        </div>
    @else
        @foreach($tasks as $index => $task)
            @php
                $rawEffort = $task->estimated_hours ?? '';
                $cleanEffort = trim(preg_replace('/hours?(\s*estimated)?/i', '', $rawEffort));
                $effortText = $cleanEffort ? $cleanEffort . ' hrs workload' : '6–8 hrs workload';
                $milestoneNum = str_pad($task->task_number ?? ($index + 1), 2, '0', STR_PAD_LEFT);
            @endphp
            <div class="milestone-card">
                <table class="milestone-header-table" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="milestone-header-left">
                            <div class="milestone-number">Milestone {{ $milestoneNum }}</div>
                            <div class="milestone-title">{{ $task->title }}</div>
                        </td>
                        <td class="milestone-header-right">
                            <span class="milestone-effort-pill">{{ $effortText }}</span>
                        </td>
                    </tr>
                </table>

                @if(!empty($task->description))
                    <div class="milestone-desc">{{ Str::limit($task->description, 280) }}</div>
                @endif

                <table class="milestone-footer-table" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="milestone-deliverable-box">
                            <strong>Expected Deliverable:</strong>
                            {{ !empty($task->submission_guidelines) ? Str::limit($task->submission_guidelines, 130) : 'Professional milestone work product & documentation' }}
                        </td>
                        <td style="width: 10pt;"></td>
                        <td class="milestone-passing-pill">
                            Passing Score: 60/100
                        </td>
                    </tr>
                </table>
            </div>
        @endforeach
    @endif

    <!-- Evaluation, Grading & Certification -->
    <div class="eval-box">
        <div class="eval-title">&bull; Evaluation Standards &amp; Credential Verification &bull;</div>
        All submitted milestone deliverables undergo rigorous evaluation by InternProven academic evaluators against structured 100-point rubrics. Candidates must score at least 60/100 on each milestone to unlock subsequent tasks. Work requiring refinement may be resubmitted with mentor guidance. Upon successful completion of all 10 milestones, the candidate is awarded an official, cryptographically verifiable <strong>InternProven Certificate of Completion</strong> and an updated <strong>Skill Passport</strong> credential registered at <strong>https://internproven.in</strong>.
    </div>

    <!-- Document Footer -->
    <div class="syllabus-footer">
        <table class="footer-table" cellpadding="0" cellspacing="0">
            <tr>
                <td class="footer-left">
                    &copy; {{ date('Y') }} InternProven Directorate of Academic Certification. All rights reserved.
                </td>
                <td class="footer-right">
                    Official Verification: <strong>https://internproven.in</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
