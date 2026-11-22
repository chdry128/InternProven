<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>{{ $full_name }} — Resume</title>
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
            background: #FFFFFF;
        }

        /* Modern Executive Header */
        .header-container {
            border-bottom: 2px solid #142B4A;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .header-name {
            font-size: 22pt;
            font-weight: 800;
            color: #142B4A;
            letter-spacing: -0.5px;
            margin-bottom: 2px;
        }

        .header-headline {
            font-size: 11pt;
            font-weight: 600;
            color: #187A63;
            margin-bottom: 6px;
        }

        .contact-bar {
            font-size: 8.5pt;
            color: #64748B;
            line-height: 1.4;
        }

        .contact-item {
            display: inline-block;
            margin-right: 12px;
        }

        .contact-item strong {
            color: #334155;
        }

        /* Section Styling */
        .section-title {
            font-size: 10.5pt;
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

        /* Summary */
        .summary-text {
            font-size: 9pt;
            line-height: 1.55;
            color: #334155;
            margin-bottom: 6px;
            text-align: justify;
        }

        /* Entries */
        .entry {
            margin-bottom: 10px;
            page-break-inside: avoid;
        }

        .entry-header-table {
            width: 100%;
            margin-bottom: 2px;
        }

        .entry-title {
            font-size: 10pt;
            font-weight: 700;
            color: #0F172A;
            text-align: left;
        }

        .entry-dates {
            font-size: 8.5pt;
            font-weight: 600;
            color: #64748B;
            text-align: right;
            white-space: nowrap;
        }

        .entry-subtitle {
            font-size: 9pt;
            font-weight: 600;
            color: #187A63;
            margin-bottom: 3px;
        }

        .entry-description {
            font-size: 8.5pt;
            color: #334155;
            line-height: 1.45;
            white-space: pre-line;
        }

        /* Skills */
        .skills-group {
            margin-bottom: 4px;
            font-size: 9pt;
            line-height: 1.5;
            page-break-inside: avoid;
        }

        .skills-category {
            font-weight: 700;
            color: #142B4A;
            display: inline-block;
            min-width: 150px;
        }

        .skills-list {
            color: #334155;
        }

        /* Projects */
        .project-tech {
            font-size: 8pt;
            font-weight: 600;
            color: #187A63;
            margin-top: 2px;
        }

        .project-url {
            color: #187A63;
            text-decoration: none;
            font-size: 8pt;
        }

        /* Certifications */
        .cert-name {
            font-weight: 700;
            color: #0F172A;
            font-size: 9.5pt;
        }

        .cert-badge {
            display: inline-block;
            background-color: #ECFDF5;
            color: #187A63;
            border: 0.5px solid #A7F3D0;
            font-size: 7.5pt;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 3px;
            margin-left: 5px;
            text-transform: uppercase;
        }

        .cert-meta {
            font-size: 8.5pt;
            color: #64748B;
            margin-top: 1px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header-container">
        <h1 class="header-name">{{ $full_name }}</h1>
        @if(!empty($headline))
            <div class="header-headline">{{ $headline }}</div>
        @endif
        <div class="contact-bar">
            @if(!empty($email))<span class="contact-item"><strong>Email:</strong> {{ $email }}</span>@endif
            @if(!empty($phone))<span class="contact-item"><strong>Phone:</strong> {{ $phone }}</span>@endif
            @if(!empty($location))<span class="contact-item"><strong>Location:</strong> {{ $location }}</span>@endif
            @if(!empty($website))<span class="contact-item"><strong>Web:</strong>
            {{ preg_replace('#^https?://#', '', $website) }}</span>@endif
            @if(!empty($linkedin))<span class="contact-item"><strong>LinkedIn:</strong>
            {{ preg_replace('#^https?://#', '', $linkedin) }}</span>@endif
            @if(!empty($github))<span class="contact-item"><strong>GitHub:</strong>
            {{ preg_replace('#^https?://#', '', $github) }}</span>@endif
        </div>
    </div>

    @if(($is_empty ?? false) || (!$has_summary && !$has_experience && !$has_education && !$has_skills && !$has_projects && !$has_certifications))
        <div style="margin-top: 40px; text-align: center; color: #64748B;">
            <p style="font-size: 11pt; margin-bottom: 6px;">This resume does not have any content yet.</p>
            <p style="font-size: 9pt;">Add your credentials, experience, and education in the InternProven Resume Editor.
            </p>
        </div>
    @endif

    <!-- Professional Summary -->
    @if(!empty($summary))
        <section>
            <h2 class="section-title">Professional Summary</h2>
            <div class="summary-text">{{ $summary }}</div>
        </section>
    @endif

    <!-- Work Experience -->
    @if($has_experience)
        <section>
            <h2 class="section-title">Work &amp; Internship Experience</h2>
            @foreach($experience as $exp)
                <div class="entry">
                    <table class="entry-header-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="entry-title">{{ $exp['position'] ?? '' }}</td>
                            <td class="entry-dates">
                                {{ $exp['start_date'] ?? '' }}
                                @if(!empty($exp['current']) && $exp['current'])
                                    — Present
                                @elseif(!empty($exp['end_date']))
                                    — {{ $exp['end_date'] }}
                                @endif
                            </td>
                        </tr>
                    </table>
                    <div class="entry-subtitle">{{ $exp['company'] ?? '' }}</div>
                    @if(!empty($exp['description']))
                        <div class="entry-description">{{ $exp['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </section>
    @endif

    <!-- Key Projects -->
    @if($has_projects)
        <section>
            <h2 class="section-title">Key Projects</h2>
            @foreach($projects as $project)
                <div class="entry">
                    <table class="entry-header-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="entry-title">{{ $project['title'] ?? '' }}</td>
                            @if(!empty($project['date']))
                                <td class="entry-dates">{{ $project['date'] }}</td>
                            @endif
                        </tr>
                    </table>
                    @if(!empty($project['technologies']) && is_array($project['technologies']))
                        <div class="project-tech">Technologies: {{ implode(', ', $project['technologies']) }}</div>
                    @endif
                    @if(!empty($project['description']))
                        <div class="entry-description">{{ $project['description'] }}</div>
                    @endif
                    @if(!empty($project['url']))
                        <div style="margin-top: 2px;"><a href="{{ $project['url'] }}" class="project-url">{{ $project['url'] }}</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </section>
    @endif

    <!-- Skills & Competencies -->
    @if($has_skills)
        <section>
            <h2 class="section-title">Skills &amp; Competencies</h2>
            @foreach($skills as $category => $categorySkills)
                <div class="skills-group">
                    <span class="skills-category">{{ $category }}:</span>
                    <span class="skills-list">{{ collect($categorySkills)->pluck('name')->implode(', ') }}</span>
                </div>
            @endforeach
        </section>
    @endif

    <!-- Education -->
    @if($has_education)
        <section>
            <h2 class="section-title">Education</h2>
            @foreach($education as $edu)
                <div class="entry">
                    <table class="entry-header-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="entry-title">{{ $edu['institution'] ?? '' }}</td>
                            @if(!empty($edu['start_date']) || !empty($edu['end_date']))
                                <td class="entry-dates">
                                    {{ $edu['start_date'] ?? '' }}
                                    @if(!empty($edu['end_date']))
                                        — {{ $edu['end_date'] }}
                                    @endif
                                </td>
                            @endif
                        </tr>
                    </table>
                    <div class="entry-subtitle">
                        {{ $edu['degree'] ?? '' }}@if(!empty($edu['field'])), {{ $edu['field'] }}@endif
                    </div>
                    @if(!empty($edu['description']))
                        <div class="entry-description">{{ $edu['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </section>
    @endif

    <!-- Certifications & Credentials -->
    @if($has_certifications)
        <section>
            <h2 class="section-title">Certifications &amp; Credentials</h2>
            @foreach($certifications as $cert)
                <div class="entry">
                    <table class="entry-header-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="cert-name">
                                {{ $cert['name'] ?? '' }}
                                @if(!empty($cert['credential_id']))
                                    <span class="cert-badge">Verified</span>
                                @endif
                            </td>
                            @if(!empty($cert['date']))
                                <td class="entry-dates">{{ $cert['date'] }}</td>
                            @endif
                        </tr>
                    </table>
                    <div class="cert-meta">
                        Issued by {{ $cert['issuer'] ?? 'InternProven' }}
                        @if(!empty($cert['credential_id']))
                            &bull; Credential ID: {{ $cert['credential_id'] }}
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    @endif
</body>

</html>