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
            font-size: 9pt;
            line-height: 1.5;
            color: #2D3748;
            background: #FFFFFF;
        }

        /* Minimal Clean Header */
        .header-container {
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }
        .header-name {
            font-size: 20pt;
            font-weight: 300;
            letter-spacing: 0.5px;
            color: #1A202C;
            margin-bottom: 2px;
        }
        .header-headline {
            font-size: 10pt;
            font-weight: 400;
            color: #4A5568;
            margin-bottom: 6px;
        }
        .contact-bar {
            font-size: 8.5pt;
            color: #718096;
            line-height: 1.4;
        }
        .contact-item {
            display: inline-block;
            margin-right: 12px;
        }

        /* Section Title */
        .section-title {
            font-size: 8.5pt;
            font-weight: 600;
            color: #4A5568;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 3px;
            margin-top: 14px;
            margin-bottom: 8px;
            page-break-after: avoid;
        }

        /* Summary */
        .summary-text {
            font-size: 9pt;
            line-height: 1.55;
            color: #2D3748;
            margin-bottom: 6px;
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
            font-size: 9.5pt;
            font-weight: 600;
            color: #1A202C;
            text-align: left;
        }
        .entry-dates {
            font-size: 8pt;
            color: #A0AEC0;
            text-align: right;
            white-space: nowrap;
        }
        .entry-subtitle {
            font-size: 9pt;
            color: #4A5568;
            margin-bottom: 2px;
        }
        .entry-description {
            font-size: 8.5pt;
            color: #4A5568;
            line-height: 1.45;
            white-space: pre-line;
        }

        /* Skills */
        .skills-group {
            margin-bottom: 4px;
            font-size: 8.5pt;
            line-height: 1.5;
            page-break-inside: avoid;
        }
        .skills-category {
            font-weight: 600;
            color: #4A5568;
            display: inline-block;
            min-width: 150px;
        }
        .skills-list {
            color: #2D3748;
        }

        /* Projects */
        .project-tech {
            font-size: 8pt;
            color: #718096;
            margin-top: 2px;
        }

        /* Certifications */
        .cert-name {
            font-weight: 600;
            color: #1A202C;
            font-size: 9pt;
        }
        .cert-meta {
            font-size: 8pt;
            color: #A0AEC0;
            margin-top: 1px;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <h1 class="header-name">{{ $full_name }}</h1>
        @if(!empty($headline))
            <div class="header-headline">{{ $headline }}</div>
        @endif
        <div class="contact-bar">
            @if(!empty($email))<span class="contact-item">{{ $email }}</span>@endif
            @if(!empty($phone))<span class="contact-item">{{ $phone }}</span>@endif
            @if(!empty($location))<span class="contact-item">{{ $location }}</span>@endif
            @if(!empty($linkedin))<span class="contact-item">{{ preg_replace('#^https?://#', '', $linkedin) }}</span>@endif
            @if(!empty($github))<span class="contact-item">{{ preg_replace('#^https?://#', '', $github) }}</span>@endif
            @if(!empty($website))<span class="contact-item">{{ preg_replace('#^https?://#', '', $website) }}</span>@endif
        </div>
    </div>

    @if(($is_empty ?? false) || (!$has_summary && !$has_experience && !$has_education && !$has_skills && !$has_projects && !$has_certifications))
        <div style="margin-top: 40px; text-align: center; color: #64748B;">
            <p style="font-size: 11pt; margin-bottom: 6px;">This resume does not have any content yet.</p>
            <p style="font-size: 9pt;">Add your credentials, experience, and education in the InternProven Resume Editor.</p>
        </div>
    @endif

    @if(!empty($summary))
        <section>
            <h2 class="section-title">Summary</h2>
            <div class="summary-text">{{ $summary }}</div>
        </section>
    @endif

    @if($has_experience)
        <section>
            <h2 class="section-title">Experience</h2>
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

    @if($has_skills)
        <section>
            <h2 class="section-title">Skills</h2>
            @foreach($skills as $category => $categorySkills)
                <div class="skills-group">
                    <span class="skills-category">{{ $category }}:</span>
                    <span class="skills-list">{{ collect($categorySkills)->pluck('name')->implode(', ') }}</span>
                </div>
            @endforeach
        </section>
    @endif

    @if($has_projects)
        <section>
            <h2 class="section-title">Projects</h2>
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
                        <div class="project-tech">{{ implode(' &bull; ', $project['technologies']) }}</div>
                    @endif
                    @if(!empty($project['description']))
                        <div class="entry-description">{{ $project['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </section>
    @endif

    @if($has_certifications)
        <section>
            <h2 class="section-title">Certifications</h2>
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
                        {{ $cert['issuer'] ?? 'InternProven' }}
                        @if(!empty($cert['credential_id']))
                            &bull; {{ $cert['credential_id'] }}
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    @endif
</body>
</html>
