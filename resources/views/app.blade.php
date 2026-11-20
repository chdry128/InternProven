<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title inertia>{{ config('app.name', 'InternProven') }} — Real Experience. Verified Skills.</title>
    <meta name="description" content="InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios." />

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="alternate icon" href="/favicon.ico" />
    <link rel="manifest" href="/site.webmanifest" />
    <meta name="theme-color" content="#142B4A" />

    <!-- Open Graph & Social Sharing -->
    <meta property="og:site_name" content="InternProven" />
    <meta property="og:title" content="InternProven — Real Experience. Verified Skills." />
    <meta property="og:description" content="InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:image" content="{{ url('/og-image.png') }}" />
    <link rel="canonical" href="{{ url('/') }}" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="InternProven — Real Experience. Verified Skills." />
    <meta name="twitter:description" content="InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios." />
    <meta name="twitter:image" content="{{ url('/og-image.png') }}" />

    <!-- Plausible Analytics (Production Only) -->
    @env('production')
    <script defer data-domain="{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'internproven.in' }}" src="https://plausible.io/js/script.js"></script>
    @endenv

    <!-- Dynamic JSON-LD Structured Data -->
    @php
      $currentPageComponent = $page['component'] ?? '';
      $pageProps = $page['props'] ?? [];
    @endphp

    @if ($currentPageComponent === 'student/InternshipDetail' && (!empty($pageProps['program']) || !empty($pageProps['internship'])))
      @php
        $prog = $pageProps['program'] ?? $pageProps['internship'];
      @endphp
      <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $prog['title'] ?? 'Internship',
        'description' => $prog['short_description'] ?? ($prog['description'] ?? ''),
        'provider' => [
          '@type' => 'EducationalOrganization',
          'name' => 'InternProven',
          'url' => url('/'),
        ],
      ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
      </script>
    @elseif ($currentPageComponent === 'SkillPassport' && !empty($pageProps['passport']))
      @php
        $passport = $pageProps['passport'];
        $personData = [
          '@context' => 'https://schema.org',
          '@type' => 'Person',
          'name' => $passport['display_name'] ?? 'Student',
          'url' => $passport['verification_url'] ?? url('/student/' . ($passport['slug'] ?? '')),
        ];
        if (!empty($passport['bio'])) {
          $personData['description'] = $passport['bio'];
        }
        if (!empty($passport['skills']) && is_array($passport['skills'])) {
          $personData['knowsAbout'] = array_map(fn($s) => is_array($s) ? ($s['name'] ?? '') : (string)$s, $passport['skills']);
        }
        if (!empty($passport['certificates']) && is_array($passport['certificates'])) {
          $personData['hasCredential'] = array_map(fn($c) => [
            '@type' => 'EducationalOccupationalCredential',
            'identifier' => is_array($c) ? ($c['credential_id'] ?? '') : '',
            'name' => is_array($c) ? ($c['program_title'] ?? '') : '',
          ], $passport['certificates']);
        }
      @endphp
      <script type="application/ld+json">
      {!! json_encode($personData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
      </script>
    @elseif ($currentPageComponent === 'CertificateVerification' && !empty($pageProps['certificate']))
      @php
        $cert = $pageProps['certificate'];
      @endphp
      <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOccupationalCredential',
        'identifier' => $cert['credential_id'] ?? '',
        'name' => ($cert['program_name'] ?? 'Internship') . ' Certificate',
        'description' => 'Certificate issued by InternProven for ' . ($cert['student_name'] ?? ''),
        'dateCreated' => $cert['issue_date'] ?? '',
        'recognizedBy' => [
          '@type' => 'Organization',
          'name' => 'InternProven',
          'url' => url('/'),
        ],
      ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
      </script>
    @else
      <script type="application/ld+json">
      {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'InternProven',
        'description' => 'Real Experience. Verified Skills. Practical Virtual Internships.',
        'url' => url('/'),
      ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
      </script>
    @endif
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <!-- Material Symbols Outlined -->
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
      rel="stylesheet"
    />
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    @inertiaHead
  </head>
  <body class="bg-background font-body-md text-body-md text-on-surface antialiased">
    @inertia
  </body>
</html>

