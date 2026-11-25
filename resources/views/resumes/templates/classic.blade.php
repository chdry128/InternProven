<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>{{ $full_name }} — Resume</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 42pt 46pt 42pt 46pt;
        }
        body, h1, h2, h3, p, ul, ol, li, div, table, tr, td {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times-Roman', Times, Georgia, serif;
            font-size: 10pt;
            line-height: 1.48;
            color: #111827;
            background: #FFFFFF;
        }

        /* Executive Classic Header */
        .header-container {
            border-bottom: 1.5pt solid #1E293B;
            padding-bottom: 10pt;
            margin-bottom: 14pt;
        }
        .header-centered {
            text-align: center;
        }
        .header-split-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-text-cell {
            vertical-align: middle;
            text-align: left;
            padding-right: 14pt;
        }
        .header-photo-cell {
            width: 78pt;
            vertical-align: middle;
            text-align: right;
        }
        .passport-photo-frame {
            display: inline-block;
            border: 1pt solid #94A3B8;
            padding: 2pt;
            background-color: #FFFFFF;
        }
        .passport-photo {
            width: 68pt;
            max-height: 88pt;
            height: auto;
            display: block;
        }
        .header-name {
            font-size: 21pt;
            font-weight: bold;
            letter-spacing: 1.5pt;
            text-transform: uppercase;
            color: #0F172A;
            line-height: 1.15;
            margin-bottom: 3pt;
        }
        .header-headline {
            font-size: 10.5pt;
            font-style: italic;
            color: #334155;
            margin-bottom: 5pt;
        }
        .contact-bar {
            font-size: 9pt;
            color: #334155;
            line-height: 1.45;
        }
        .contact-item {
            display: inline-block;
            margin-right: 6pt;
        }
        .header-centered .contact-item {
            margin: 0 4pt;
        }
        .contact-link {
            color: #1E293B;
            text-decoration: none;
        }

        /* Section Title */
        .section-block {
            margin-top: 12pt;
        }
        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1pt;
            border-bottom: 0.75pt solid #334155;
            padding-bottom: 2.5pt;
            margin-bottom: 7pt;
            color: #0F172A;
            page-break-after: avoid;
        }

        /* Summary */
        .summary-text {
            font-size: 9.5pt;
            line-height: 1.52;
            color: #1F2937;
            text-align: left;
        }

        /* Entries */
        .entry {
            margin-bottom: 9pt;
            page-break-inside: avoid;
        }
        .entry-header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5pt;
        }
        .entry-title {
            font-size: 10pt;
            font-weight: bold;
            color: #0F172A;
            text-align: left;
            vertical-align: baseline;
        }
        .entry-dates {
            font-size: 9pt;
            font-style: italic;
            color: #475569;
            text-align: right;
            white-space: nowrap;
            vertical-align: baseline;
            padding-left: 8pt;
        }
        .entry-subtitle {
            font-size: 9.5pt;
            font-style: italic;
            color: #334155;
            margin-bottom: 2.5pt;
        }
        .entry-description {
            font-size: 9pt;
            color: #1F2937;
            line-height: 1.45;
            white-space: pre-line;
        }

        /* Skills Table */
        .skills-table {
            width: 100%;
            border-collapse: collapse;
        }
        .skills-row td {
            padding-bottom: 3pt;
            vertical-align: top;
            font-size: 9.5pt;
            line-height: 1.45;
        }
        .skills-category {
            width: 135pt;
            font-weight: bold;
            color: #0F172A;
            padding-right: 8pt;
        }
        .skills-list {
            color: #1F2937;
        }

        /* Projects */
        .project-tech {
            font-size: 8.5pt;
            font-style: italic;
            color: #475569;
            margin-bottom: 2pt;
        }
        .entry-link {
            font-size: 8.5pt;
            color: #1E3A5F;
            text-decoration: underline;
            margin-top: 2pt;
            display: inline-block;
        }

        /* Certifications */
        .cert-name {
            font-weight: bold;
            color: #0F172A;
            font-size: 9.5pt;
            text-align: left;
            vertical-align: baseline;
        }
        .cert-meta {
            font-size: 9pt;
            color: #475569;
            margin-top: 1pt;
        }
    </style>
</head>
<body>
    <div class="header-container {{ empty($photo_data_uri) ? 'header-centered' : '' }}">
        @if(!empty($photo_data_uri))
            <table class="header-split-table" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="header-text-cell">
                        <h1 class="header-name">{{ $full_name }}</h1>
                        @if(!empty($headline))
                            <div class="header-headline">{{ $headline }}</div>
                        @endif
                        <div class="contact-bar">
                            @if(!empty($email))<span class="contact-item">{{ $email }}</span>@endif
                            @if(!empty($phone))<span class="contact-item">&bull; {{ $phone }}</span>@endif
                            @if(!empty($location))<span class="contact-item">&bull; {{ $location }}</span>@endif
                            @if(!empty($linkedin))<span class="contact-item">&bull; <a href="{{ $linkedin }}" class="contact-link">{{ preg_replace('#^https?://(www\.)?#', '', $linkedin) }}</a></span>@endif
                            @if(!empty($github))<span class="contact-item">&bull; <a href="{{ $github }}" class="contact-link">{{ preg_replace('#^https?://(www\.)?#', '', $github) }}</a></span>@endif
                            @if(!empty($website))<span class="contact-item">&bull; <a href="{{ $website }}" class="contact-link">{{ preg_replace('#^https?://#', '', $website) }}</a></span>@endif
                        </div>
                    </td>
                    <td class="header-photo-cell">
                        <div class="passport-photo-frame">
                            <img src="{{ $photo_data_uri }}" alt="{{ $full_name }}" class="passport-photo" />
                        </div>
                    </td>
                </tr>
            </table>
        @else
            <h1 class="header-name">{{ $full_name }}</h1>
            @if(!empty($headline))
                <div class="header-headline">{{ $headline }}</div>
            @endif
            <div class="contact-bar">
                @if(!empty($email))<span class="contact-item">{{ $email }}</span>@endif
                @if(!empty($phone))<span class="contact-item">&bull; {{ $phone }}</span>@endif
                @if(!empty($location))<span class="contact-item">&bull; {{ $location }}</span>@endif
                @if(!empty($linkedin))<span class="contact-item">&bull; <a href="{{ $linkedin }}" class="contact-link">{{ preg_replace('#^https?://(www\.)?#', '', $linkedin) }}</a></span>@endif
                @if(!empty($github))<span class="contact-item">&bull; <a href="{{ $github }}" class="contact-link">{{ preg_replace('#^https?://(www\.)?#', '', $github) }}</a></span>@endif
                @if(!empty($website))<span class="contact-item">&bull; <a href="{{ $website }}" class="contact-link">{{ preg_replace('#^https?://#', '', $website) }}</a></span>@endif
            </div>
        @endif
    </div>

    @if(($is_empty ?? false) || (!$has_summary && !$has_experience && !$has_education && !$has_skills && !$has_projects && !$has_certifications))
        <div style="margin-top: 36pt; text-align: center; color: #64748B;">
            <p style="font-size: 11pt; margin-bottom: 5pt;">This resume does not have any content yet.</p>
            <p style="font-size: 9pt;">Add your credentials, experience, and education in the InternProven Resume Editor.</p>
        </div>
    @endif

    @if(!empty($summary))
        <div class="section-block">
            <h2 class="section-title">Professional Summary</h2>
            <div class="summary-text">{{ $summary }}</div>
        </div>
    @endif

    @if($has_experience)
        <div class="section-block">
            <h2 class="section-title">Professional Experience</h2>
            @foreach($experience as $exp)
                <div class="entry">
                    <table class="entry-header-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="entry-title">{{ $exp['position'] ?? '' }}</td>
                            <td class="entry-dates">
                                {{ $exp['start_date'] ?? '' }}
                                @if(!empty($exp['current']) && $exp['current'])
                                    @if(!empty($exp['start_date'])) &mdash; @endif Present
                                @elseif(!empty($exp['end_date']))
                                    @if(!empty($exp['start_date'])) &mdash; @endif {{ $exp['end_date'] }}
                                @endif
                            </td>
                        </tr>
                    </table>
                    @if(!empty($exp['company']))
                        <div class="entry-subtitle">{{ $exp['company'] }}</div>
                    @endif
                    @if(!empty($exp['description']))
                        <div class="entry-description">{{ $exp['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($has_education)
        <div class="section-block">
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
                                        @if(!empty($edu['start_date'])) &mdash; @endif {{ $edu['end_date'] }}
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
        </div>
    @endif

    @if($has_skills)
        <div class="section-block">
            <h2 class="section-title">Areas of Expertise</h2>
            <table class="skills-table" cellpadding="0" cellspacing="0">
                @foreach($skills as $category => $categorySkills)
                    <tr class="skills-row">
                        <td class="skills-category">{{ $category }}:</td>
                        <td class="skills-list">{{ collect($categorySkills)->pluck('name')->implode(', ') }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    @if($has_projects)
        <div class="section-block">
            <h2 class="section-title">Key Projects &amp; Implementations</h2>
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
                        <div><a href="{{ $project['url'] }}" class="entry-link">{{ preg_replace('#^https?://#', '', $project['url']) }}</a></div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($has_certifications)
        <div class="section-block">
            <h2 class="section-title">Certifications &amp; Accreditations</h2>
            @foreach($certifications as $cert)
                <div class="entry">
                    <table class="entry-header-table" cellpadding="0" cellspacing="0">
                        <tr>
                            <td class="cert-name">{{ $cert['name'] ?? '' }}</td>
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
                    @if(!empty($cert['url']))
                        <div><a href="{{ $cert['url'] }}" class="entry-link">{{ preg_replace('#^https?://#', '', $cert['url']) }}</a></div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>
