<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Curriculum Syllabus — {{ $internship->title }}</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 14mm 16mm 14mm 16mm;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            line-height: 1.45;
            color: #1E293B;
            background-color: #FFFFFF;
        }

        /* Header & Letterhead */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #142B4A;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand-title {
            font-size: 18pt;
            font-weight: 800;
            color: #142B4A;
            letter-spacing: -0.5px;
        }
        .brand-tagline {
            font-size: 8pt;
            font-weight: 700;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }
        .header-meta {
            text-align: right;
            font-size: 8pt;
            color: #64748B;
            line-height: 1.35;
        }

        /* Document Title */
        .doc-badge {
            display: inline-block;
            background-color: #ECFDF5;
            color: #187A63;
            border: 1px solid #A7F3D0;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 2px 8px;
            border-radius: 4px;
            margin-bottom: 6px;
        }
        .program-title {
            font-size: 18pt;
            font-weight: 800;
            color: #142B4A;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        /* Program Overview Grid */
        .overview-table {
            width: 100%;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 16px;
            font-size: 8.5pt;
        }
        .overview-table td {
            padding: 3px 6px;
        }
        .overview-label {
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            font-size: 7.5pt;
            width: 25%;
        }
        .overview-value {
            font-weight: 600;
            color: #0F172A;
            width: 25%;
        }

        /* Section Headings */
        .section-heading {
            font-size: 11pt;
            font-weight: 700;
            color: #142B4A;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 1.5px solid #187A63;
            padding-bottom: 3px;
            margin-top: 14px;
            margin-bottom: 8px;
            page-break-after: avoid;
        }

        .prose-p {
            font-size: 9pt;
            color: #334155;
            line-height: 1.5;
            margin-bottom: 10px;
            text-align: justify;
        }

        /* Milestones Cards */
        .milestone-card {
            border: 1px solid #E2E8F0;
            border-left: 3.5px solid #142B4A;
            background-color: #FAFAFA;
            border-radius: 4px;
            padding: 9px 12px;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }
        .milestone-header {
            width: 100%;
            margin-bottom: 4px;
        }
        .milestone-number {
            font-size: 8pt;
            font-weight: 700;
            color: #187A63;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .milestone-title {
            font-size: 10pt;
            font-weight: 700;
            color: #0F172A;
        }
        .milestone-effort {
            font-size: 8pt;
            font-weight: 600;
            color: #64748B;
            text-align: right;
            white-space: nowrap;
        }
        .milestone-desc {
            font-size: 8.5pt;
            color: #334155;
            line-height: 1.45;
            margin-bottom: 4px;
        }
        .milestone-deliverable {
            font-size: 8pt;
            font-weight: 600;
            color: #142B4A;
            background-color: #EFF6FF;
            padding: 3px 6px;
            border-radius: 3px;
            display: inline-block;
        }

        /* Evaluation Box */
        .eval-box {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 4px;
            padding: 10px 12px;
            margin-top: 14px;
            font-size: 8.5pt;
            page-break-inside: avoid;
        }
        .eval-box strong {
            color: #142B4A;
        }

        /* Footer */
        .syllabus-footer {
            margin-top: 20px;
            border-top: 1px solid #E2E8F0;
            padding-top: 8px;
            text-align: center;
            font-size: 7.5pt;
            color: #94A3B8;
        }
    </style>
</head>
<body>
    <!-- Top Header -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td>
                <div class="brand-title">InternProven</div>
                <div class="brand-tagline">Real Experience. Verified Skills.</div>
            </td>
            <td class="header-meta">
                <strong>Curriculum &amp; Syllabus Document</strong><br>
                Published: {{ $generatedAt }}<br>
                Official Verification: <span style="color: #187A63;">https://interproven.in</span>
            </td>
        </tr>
    </table>

    <!-- Program Title Block -->
    <div>
        <div class="doc-badge">Official Program Framework</div>
        <h1 class="program-title">{{ $internship->title }}</h1>
    </div>

    <!-- Overview Metadata Grid -->
    <table class="overview-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="overview-label">Discipline / Field:</td>
            <td class="overview-value">{{ $internship->discipline }}</td>
            <td class="overview-label">Academic Tier:</td>
            <td class="overview-value">{{ $internship->isJunior() ? '+2 Secondary / Junior' : 'Bachelor / Career Track' }}</td>
        </tr>
        <tr>
            <td class="overview-label">Estimated Duration:</td>
            <td class="overview-value">{{ $internship->estimated_duration ?: '4 Weeks' }}</td>
            <td class="overview-label">Weekly Effort:</td>
            <td class="overview-value">{{ $internship->weekly_effort ?: '5 - 8 Hours/Week' }}</td>
        </tr>
        <tr>
            <td class="overview-label">Difficulty Level:</td>
            <td class="overview-value">{{ ucfirst($internship->level ?: 'Intermediate') }}</td>
            <td class="overview-label">Total Milestones:</td>
            <td class="overview-value">{{ $tasks->count() }} Structured Tasks</td>
        </tr>
    </table>

    <!-- Executive Summary / Overview -->
    <div class="section-heading">Program Overview &amp; Learning Objectives</div>
    <div class="prose-p">
        {{ $internship->description ?: 'This virtual internship provides sequential, practical project milestones mirroring real-world industry demands. Students complete hands-on assignments, receive professional mentor evaluation, and accumulate verified portfolio deliverables.' }}
    </div>

    @if(!empty($internship->target_audience))
        <div class="section-heading">Target Audience &amp; Prerequisites</div>
        <div class="prose-p">
            <strong>Intended Audience:</strong> {{ $internship->target_audience }}<br>
            @if(!empty($internship->curriculum_connections))
                <strong>Academic Alignment:</strong> {{ $internship->curriculum_connections }}
            @endif
        </div>
    @endif

    @if(!empty($internship->final_project_title))
        <div class="section-heading">Capstone Deliverable</div>
        <div class="prose-p">
            <strong>Final Portfolio Asset:</strong> {{ $internship->final_project_title }}
        </div>
    @endif

    <!-- Sequential Curriculum Milestones -->
    <div class="section-heading">Sequential Milestone Curriculum</div>
    @if($tasks->isEmpty())
        <div class="prose-p" style="font-style: italic; color: #64748B;">
            Milestone task specifications are currently being updated by the academic evaluation board.
        </div>
    @else
        @foreach($tasks as $index => $task)
            <div class="milestone-card">
                <table class="milestone-header" cellpadding="0" cellspacing="0">
                    <tr>
                        <td>
                            <div class="milestone-number">Milestone {{ $task->task_number ?? ($index + 1) }}</div>
                            <div class="milestone-title">{{ $task->title }}</div>
                        </td>
                        @if(!empty($task->estimated_hours))
                            <td class="milestone-effort">{{ $task->estimated_hours }} Hours Estimated</td>
                        @endif
                    </tr>
                </table>
                @if(!empty($task->description))
                    <div class="milestone-desc">{{ Str::limit($task->description, 260) }}</div>
                @endif
                @if(!empty($task->submission_guidelines))
                    <div class="milestone-deliverable">
                        <strong>Expected Deliverable:</strong> {{ Str::limit($task->submission_guidelines, 140) }}
                    </div>
                @endif
            </div>
        @endforeach
    @endif

    <!-- Evaluation, Grading & Certification -->
    <div class="eval-box">
        <strong>EVALUATION &amp; CERTIFICATION CRITERIA:</strong><br>
        All submitted deliverables undergo thorough evaluation by InternProven academic and industry mentors. Deliverables requiring refinement may be resubmitted under mentor guidance. Upon successful approval of 100% of program milestones, the candidate is awarded an official, cryptographically verifiable <strong>Certificate of Completion</strong> and updated <strong>Skill Passport</strong>.
    </div>

    <!-- Document Footer -->
    <div class="syllabus-footer">
        &copy; {{ date('Y') }} InternProven Directorate of Academic Certification. All rights reserved. &bull; Registered at https://interproven.in
    </div>
</body>
</html>
