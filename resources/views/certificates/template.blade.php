<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>CERTIFICATE OF COMPLETION - {{ $cert->credential_id ?: $cert->id }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 0;
        }

        @if(!empty($fontPaths['playfair_regular']))
        @font-face {
            font-family: 'Playfair Display';
            font-style: normal;
            font-weight: 400;
            src: url("{{ $fontPaths['playfair_regular'] }}") format('truetype');
        }
        @endif
        @if(!empty($fontPaths['playfair_bold']))
        @font-face {
            font-family: 'Playfair Display';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontPaths['playfair_bold'] }}") format('truetype');
        }
        @endif
        @if(!empty($fontPaths['playfair_italic']))
        @font-face {
            font-family: 'Playfair Display';
            font-style: italic;
            font-weight: 400;
            src: url("{{ $fontPaths['playfair_italic'] }}") format('truetype');
        }
        @endif
        @if(!empty($fontPaths['playfair_bold_italic']))
        @font-face {
            font-family: 'Playfair Display';
            font-style: italic;
            font-weight: 700;
            src: url("{{ $fontPaths['playfair_bold_italic'] }}") format('truetype');
        }
        @endif
        @if(!empty($fontPaths['sans_regular']))
        @font-face {
            font-family: 'Plus Jakarta Sans';
            font-style: normal;
            font-weight: 400;
            src: url("{{ $fontPaths['sans_regular'] }}") format('truetype');
        }
        @endif
        @if(!empty($fontPaths['sans_semibold']))
        @font-face {
            font-family: 'Plus Jakarta Sans';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontPaths['sans_semibold'] }}") format('truetype');
        }
        @endif
        @if(!empty($fontPaths['sans_bold']))
        @font-face {
            font-family: 'Plus Jakarta Sans';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontPaths['sans_bold'] }}") format('truetype');
        }
        @endif

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 297mm;
            height: 210mm;
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            color: #0F253E;
            background: #FCF9F2;
        }

        .cert-canvas {
            position: relative;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
        }

        .cert-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
        }

        /* Top Brand Logo (left of center wreath, sitting above horizontal gold rule) */
        .top-brand {
            position: absolute;
            top: 12.2mm;
            left: 41mm;
            width: 88mm;
        }

        .brand-table {
            border-collapse: collapse;
        }

        .brand-icon-td {
            width: 12.5mm;
            vertical-align: middle;
            padding-right: 2.2mm;
        }

        .brand-icon {
            width: 12mm;
            height: 12mm;
            display: block;
        }

        .brand-text-td {
            vertical-align: middle;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 16pt;
            font-weight: 700;
            color: #0F253E;
            letter-spacing: -0.4px;
            line-height: 1.05;
        }

        .brand-tagline {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 7.8pt;
            font-weight: 400;
            color: #1E293B;
            letter-spacing: 0.25px;
            white-space: nowrap;
            margin-top: 0.5mm;
        }

        /* Top Right Motto */
        .top-motto {
            position: absolute;
            top: 16.5mm;
            right: 22mm;
            width: 78mm;
            text-align: right;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-style: italic;
            font-weight: 400;
            font-size: 10.5pt;
            color: #1E293B;
        }

        /* Central Typographic Block */
        .center-block {
            position: absolute;
            top: 34mm;
            left: 24mm;
            width: 249mm;
            text-align: center;
        }

        .heading-main {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 700;
            font-size: 38pt;
            color: #0F253E;
            letter-spacing: 2.8px;
            line-height: 0.95;
            text-transform: uppercase;
        }

        .heading-sub {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 700;
            font-size: 13.5pt;
            color: #0D6A4E;
            letter-spacing: 3.2px;
            text-transform: uppercase;
            margin-top: 1.5mm;
            line-height: 1.1;
        }

        .lead-in {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 400;
            font-size: 12pt;
            color: #1E293B;
            margin-top: 2.8mm;
            line-height: 1.2;
        }

        .recipient-name {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-style: italic;
            font-weight: 700;
            color: #0F253E;
            line-height: 1.08;
            margin-top: 0.8mm;
        }

        .name-rule-wrap {
            width: 156mm;
            margin: 2.6mm auto 0 auto;
            position: relative;
            height: 3.6mm;
        }

        .name-rule-line-full {
            position: absolute;
            top: 1.5mm;
            left: 0;
            width: 100%;
            border-top: 1.1pt solid #C59B43;
        }

        .name-rule-diamond-center {
            position: relative;
            display: inline-block;
            background: #FCF9F2;
            padding: 0 1.8mm;
            line-height: 1;
        }

        .name-rule-diamond {
            width: 3mm;
            height: 3mm;
            display: block;
        }

        .completion-intro {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 400;
            font-size: 11.4pt;
            color: #1E293B;
            margin-top: 1.8mm;
            line-height: 1.2;
        }

        .program-headline {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 700;
            color: #0F253E;
            line-height: 1.12;
            margin-top: 0.8mm;
        }

        .narrative-body {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 400;
            font-size: 10.6pt;
            color: #1E293B;
            line-height: 1.32;
            width: 175mm;
            margin: 1.5mm auto 0 auto;
        }

        /* 3-Column Program / Duration / Issue Date Row (in normal flow inside center-block to never overlap) */
        .meta-strip {
            width: 206mm;
            margin: 3.2mm auto 0 auto;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .meta-cell {
            width: 33.33%;
            padding: 1mm 4mm;
            vertical-align: middle;
        }

        .meta-cell-divider {
            border-right: 1pt solid #C9A961;
        }

        .meta-inner-table {
            margin: 0 auto;
            border-collapse: collapse;
        }

        .meta-icon-td {
            width: 10.5mm;
            vertical-align: middle;
            text-align: center;
            padding-right: 2.2mm;
        }

        .meta-icon {
            width: 9mm;
            height: 9mm;
            display: block;
        }

        .meta-text-td {
            vertical-align: middle;
            text-align: left;
        }

        .meta-label {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 7.5pt;
            font-weight: 600;
            color: #475569;
            letter-spacing: 1px;
            text-transform: uppercase;
            line-height: 1.15;
        }

        .meta-val {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-weight: 700;
            color: #0F253E;
            line-height: 1.2;
            margin-top: 0.6mm;
        }

        /* Bottom Left: Signature + Signatory (anchored from bottom so larger signatures grow upward) */
        .sig-block {
            position: absolute;
            bottom: 19.5mm;
            left: 23.5mm;
            width: 78mm;
            text-align: center;
        }

        .sig-img {
            max-width: {{ $sigMaxWidthMm ?? 64 }}mm;
            max-height: {{ $sigMaxHeightMm ?? 23 }}mm;
            display: inline-block;
            vertical-align: bottom;
        }

        .sig-rule {
            width: 68mm;
            border-top: 1.2pt solid #1E3A5F;
            margin: 0.6mm auto 2.2mm auto;
        }

        .sig-name {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 11.5pt;
            font-weight: 700;
            color: #0F253E;
            line-height: 1.15;
        }

        .sig-title {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 8.8pt;
            font-weight: 400;
            color: #334155;
            margin-top: 0.8mm;
            line-height: 1.2;
        }

        /* Bottom Center Footer Motto Cutting Across Bottom Gold Rule */
        .bottom-motto-wrap {
            position: absolute;
            top: 199.1mm;
            left: 103.5mm;
            width: 90mm;
            text-align: center;
        }

        .bottom-motto-pill {
            display: inline-block;
            background-color: #FCF9F2;
            padding: 0.4mm 4.5mm;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 600;
            font-size: 9pt;
            color: #0F253E;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        /* Bottom Right: QR Code + Certificate ID + Verify URL */
        .qr-block {
            position: absolute;
            top: 165.5mm;
            left: 196mm;
            width: 82mm;
        }

        .qr-block-table {
            border-collapse: collapse;
        }

        .qr-td {
            vertical-align: middle;
            padding-right: 3.5mm;
        }

        .qr-frame {
            border: 1.3pt solid #C59B43;
            background: #FFFFFF;
            padding: 1.3mm;
            display: inline-block;
        }

        .qr-img {
            width: 21mm;
            height: 21mm;
            display: block;
        }

        .qr-info-td {
            vertical-align: middle;
            border-left: 1pt solid #C9A961;
            padding-left: 3.5mm;
            text-align: left;
        }

        .cert-id-label {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 8.2pt;
            font-weight: 600;
            color: #475569;
            line-height: 1.15;
        }

        .cert-id-val {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 11pt;
            font-weight: 700;
            color: #0F253E;
            margin-top: 0.6mm;
            margin-bottom: 2.2mm;
            letter-spacing: 0.2px;
        }

        .verify-label {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 7.8pt;
            font-weight: 400;
            color: #475569;
            line-height: 1.2;
        }

        .verify-url {
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif;
            font-size: 8.2pt;
            font-weight: 600;
            color: #0F253E;
            margin-top: 0.3mm;
        }
    </style>
</head>
<body>
    <div class="cert-canvas">
        @if(!empty($bgDataUri))
            <img class="cert-bg" src="{{ $bgDataUri }}" alt="" />
        @endif

        <!-- Top Left: Brand Lockup -->
        <div class="top-brand">
            <table class="brand-table" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="brand-icon-td">
                        <img class="brand-icon" src="{{ $logoDataUri }}" alt="InternProven" />
                    </td>
                    <td class="brand-text-td">
                        @php($resolvedIssuer = $settings->issuer_name ?: 'InternProven')
                        <div class="brand-name">@if($resolvedIssuer === 'InternProven')<span style="color:#0F253E;">Intern</span><span style="color:#007651;">Proven</span>@else{{ $resolvedIssuer }}@endif</div>
                        <div class="brand-tagline">{{ $settings->tagline_text ?: 'Real Experience. Verified Skills.' }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Top Right: Motto -->
        <div class="top-motto">{{ $settings->motto_text ?: 'Your Skills. Our Commitment.' }}</div>

        <!-- Center Dynamic Content -->
        <div class="center-block">
            <div class="heading-main">CERTIFICATE</div>
            <div class="heading-sub">OF INTERNSHIP COMPLETION</div>

            <div class="lead-in">This certificate is proudly presented to</div>

            <div class="recipient-name" style="font-size: {{ $nameFontSizePt }}pt;">
                {{ $studentName }}
            </div>

            <div class="name-rule-wrap">
                <div class="name-rule-line-full"></div>
                <span class="name-rule-diamond-center">
                    <img class="name-rule-diamond" src="{{ $diamondDataUri }}" alt="" />
                </span>
            </div>

            <div class="completion-intro">for successfully completing the practical internship program in</div>

            <div class="program-headline" style="font-size: {{ $programFontSizePt }}pt;">
                {{ $programTitle }}
            </div>

            <div class="narrative-body">
                at {{ $settings->issuer_name ?: 'InternProven' }}, demonstrating commitment to learning through<br>
                hands-on projects, real-world skills and assessed performance.
            </div>

            <!-- 3-Column Program Details Strip (directly below narrative) -->
            <div class="meta-strip">
                <table class="meta-table" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="meta-cell meta-cell-divider">
                            <table class="meta-inner-table" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="meta-icon-td">
                                        <img class="meta-icon" src="{{ $laptopIconUri }}" alt="" />
                                    </td>
                                    <td class="meta-text-td">
                                        <div class="meta-label">PROGRAM</div>
                                        <div class="meta-val" style="font-size: {{ $metaValueFontSizePt }}pt;">{{ $shortProgram }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td class="meta-cell meta-cell-divider">
                            <table class="meta-inner-table" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="meta-icon-td">
                                        <img class="meta-icon" src="{{ $clockIconUri }}" alt="" />
                                    </td>
                                    <td class="meta-text-td">
                                        <div class="meta-label">DURATION</div>
                                        <div class="meta-val" style="font-size: 10.5pt;">{{ $cert->total_hours_completed ?: 40 }} Hours</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td class="meta-cell">
                            <table class="meta-inner-table" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="meta-icon-td">
                                        <img class="meta-icon" src="{{ $calendarIconUri }}" alt="" />
                                    </td>
                                    <td class="meta-text-td">
                                        <div class="meta-label">ISSUE DATE</div>
                                        <div class="meta-val" style="font-size: 10.5pt;">{{ $issuedDateFormatted }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Bottom Left: Uploaded Transparent Signature & Signatory -->
        <div class="sig-block">
            <table style="width: 100%; border-collapse: collapse;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="height: 16mm; text-align: center; vertical-align: bottom;">
                        @if(!empty($signatureDataUri))
                            <img class="sig-img" src="{{ $signatureDataUri }}" alt="Authorized Signature" />
                        @endif
                    </td>
                </tr>
            </table>
            <div class="sig-rule"></div>
            <div class="sig-name">{{ $signatoryName }}</div>
            <div class="sig-title">{{ $signatoryDesignation }}</div>
        </div>

        <!-- Bottom Center Motto -->
        <div class="bottom-motto-wrap">
            <span class="bottom-motto-pill">{{ $settings->footer_motto ?: 'LEARN • BUILD • GROW' }}</span>
        </div>

        <!-- Bottom Right: Scannable QR Code & Credential Verification ID -->
        <div class="qr-block">
            <table class="qr-block-table" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="qr-td">
                        <div class="qr-frame">
                            <img class="qr-img" src="{{ $qrDataUri }}" alt="Verify Certificate QR" />
                        </div>
                    </td>
                    <td class="qr-info-td">
                        <div class="cert-id-label">Certificate ID</div>
                        <div class="cert-id-val">{{ $cert->credential_id ?: $cert->id }}</div>
                        <div class="verify-label">Verify at:</div>
                        <div class="verify-url">{{ $verifyDisplayUrl }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
