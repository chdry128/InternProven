<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    @php
      $currentPageComponent = $page['component'] ?? '';
      $pageProps = $page['props'] ?? [];
      $pageUrl = $page['url'] ?? '';
      $seo = $pageProps['seo'] ?? [];
      $schemaContext = '@'.'context';
      $isPrivateArea = request()->is('admin*', 'dashboard*', 'my-internships*', 'tasks*', 'submissions*', 'notifications*', 'profile*', 'skill-passport/editor*', 'resume*', 'payments*', 'offer-letters*', 'verify-offer*')
          || preg_match('#^/(admin|dashboard|my-internships|tasks|submissions|notifications|profile|skill-passport/editor|resume|payments|offer-letters|verify-offer)#i', $pageUrl);
      
      $canonicalBase = \App\Support\CanonicalUrl::base();
      $currentPath = trim(request()->path(), '/');
      $rawCanonical = $seo['canonical'] ?? '';
      if (!empty($rawCanonical)) {
          $canonicalUrl = \App\Support\CanonicalUrl::normalize($rawCanonical);
      } else {
          $canonicalUrl = \App\Support\CanonicalUrl::forPath($currentPath);
      }

      if ($canonicalUrl === $canonicalBase) {
          $canonicalUrl = $canonicalBase . '/';
      }

      $appName = config('app.name');
      if (empty($appName) || in_array(strtolower($appName), ['laravel', 'pathway'])) {
          $appName = 'InternProven';
      }
      $metaTitle = $seo['title'] ?? $appName . ' — Real Experience. Verified Skills.';
      $metaDesc = $seo['description'] ?? 'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.';
      $rawOgImage = $seo['ogImage'] ?? $canonicalBase . '/og-image.png';
      $ogImage = preg_replace('#^https?://(localhost|127\.0\.0\.1)(:\d+)?#i', $canonicalBase, $rawOgImage);
      $rawOgUrl = $seo['ogUrl'] ?? $canonicalUrl;
      $ogUrl = preg_replace('#^https?://(localhost|127\.0\.0\.1)(:\d+)?#i', $canonicalBase, $rawOgUrl);
    @endphp

    <title inertia>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}" />

    <!-- Crawlability Directives & Canonical Link -->
    @if ($isPrivateArea)
    <meta name="robots" content="noindex, nofollow" />
    @else
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <link rel="canonical" href="{{ $canonicalUrl }}" />
    @endif

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg?v=3" />
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png?v=3" />
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=3" />
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=3" />
    <link rel="shortcut icon" href="/favicon.ico?v=3" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=3" />
    <link rel="manifest" href="/site.webmanifest?v=3" />
    <meta name="apple-mobile-web-app-title" content="InternProven" />
    <meta name="theme-color" content="#142B4A" />

    <!-- Open Graph & Social Sharing -->
    <meta property="og:site_name" content="InternProven" />
    <meta property="og:title" content="{{ $seo['ogTitle'] ?? $metaTitle }}" />
    <meta property="og:description" content="{{ $seo['ogDescription'] ?? $metaDesc }}" />
    <meta property="og:type" content="{{ $seo['ogType'] ?? 'website' }}" />
    <meta property="og:url" content="{{ $ogUrl }}" />
    <meta property="og:image" content="{{ $ogImage }}" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ $seo['twitterCard'] ?? 'summary_large_image' }}" />
    <meta name="twitter:title" content="{{ $seo['twitterTitle'] ?? $seo['ogTitle'] ?? $metaTitle }}" />
    <meta name="twitter:description" content="{{ $seo['twitterDescription'] ?? $seo['ogDescription'] ?? $metaDesc }}" />
    <meta name="twitter:image" content="{{ $seo['twitterImage'] ?? $ogImage }}" />

    @php
      $googleTagId = trim((string) config('seo.google_tag_id', ''));
      $cspNonce = request()->attributes->get('csp_nonce');
      $nonceAttr = $cspNonce ? ' nonce="' . e($cspNonce) . '"' : '';
    @endphp

    <!-- Analytics & Google Tag (Production Only) -->
    @env('production')
    @if ($googleTagId !== '')
    <script async src="https://www.googletagmanager.com/gtm.js?id={{ $googleTagId }}"{!! $nonceAttr !!}></script>
    <script{!! $nonceAttr !!}>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    @endif
    <script defer data-domain="{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'internproven.in' }}" src="https://plausible.io/js/script.js"></script>
    @endenv

    <!-- Dynamic JSON-LD Structured Data -->
    @if (!$isPrivateArea)
      @if ($currentPageComponent === 'student/InternshipDetail' && (!empty($pageProps['program']) || !empty($pageProps['internship'])))
        @php
          $prog = $pageProps['program'] ?? $pageProps['internship'];
          $courseUrl = $canonicalBase . '/internships/' . ($prog['slug'] ?? '');
          // Map level field to schema.org educationalLevel values
          $levelRaw = $prog['level'] ?? ($prog['academic_tier'] ?? '');
          $educationalLevel = match(strtolower((string)$levelRaw)) {
            'beginner', 'junior' => 'Beginner',
            'intermediate' => 'Intermediate',
            'advanced' => 'Advanced',
            default => 'Undergraduate',
          };
          // Map estimated_duration to ISO 8601 duration (default 4 weeks)
          $durationRaw = $prog['estimated_duration'] ?? ($prog['estimatedDuration'] ?? '');
          $timeRequired = 'P4W'; // default 4 weeks
          if (!empty($durationRaw)) {
            preg_match('/(\d+)\s*week/i', (string)$durationRaw, $wm);
            preg_match('/(\d+)\s*month/i', (string)$durationRaw, $mm);
            if (!empty($wm[1])) { $timeRequired = 'P' . $wm[1] . 'W'; }
            elseif (!empty($mm[1])) { $timeRequired = 'P' . $mm[1] . 'M'; }
          }
        @endphp
        <script type="application/ld+json">
        {!! json_encode([
          $schemaContext => 'https://schema.org',
          '@graph' => [
            [
              '@type' => 'Course',
              '@id' => $courseUrl . '#course',
              'name' => $prog['title'] ?? 'Internship',
              'description' => $prog['short_description'] ?? ($prog['description'] ?? ''),
              'url' => $courseUrl,
              'educationalLevel' => $educationalLevel,
              'timeRequired' => $timeRequired,
              'occupationalCredentialAwarded' => 'Certificate of Completion',
              'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => 'online',
                'courseWorkload' => 'PT6H',
              ],
              'provider' => [
                '@type' => 'EducationalOrganization',
                'name' => 'InternProven',
                'url' => $canonicalBase,
              ],
              'offers' => [
                '@type' => 'Offer',
                'price' => (float)($prog['enrollmentFee'] ?? $prog['enrollment_fee'] ?? 0),
                'priceCurrency' => 'NPR',
                'category' => (float)($prog['enrollmentFee'] ?? $prog['enrollment_fee'] ?? 0) <= 0 ? 'Free' : 'Paid',
              ],
            ],
            [
              '@type' => 'BreadcrumbList',
              '@id' => $courseUrl . '#breadcrumb',
              'itemListElement' => [
                [
                  '@type' => 'ListItem',
                  'position' => 1,
                  'name' => 'Home',
                  'item' => $canonicalBase,
                ],
                [
                  '@type' => 'ListItem',
                  'position' => 2,
                  'name' => 'Internships',
                  'item' => $canonicalBase . '/#programs',
                ],
                [
                  '@type' => 'ListItem',
                  'position' => 3,
                  'name' => $prog['title'] ?? 'Program',
                  'item' => $courseUrl,
                ],
              ],
            ],
          ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
      @elseif ($currentPageComponent === 'public/Programs' && !empty($pageProps['programs']))
        @php
          $programList = $pageProps['programs'];
          $itemListElements = [];
          foreach ($programList as $idx => $p) {
            $itemListElements[] = [
              '@type' => 'ListItem',
              'position' => $idx + 1,
              'name' => $p['title'] ?? ('Internship Program ' . ($idx + 1)),
              'url' => $canonicalBase . '/internships/' . ($p['slug'] ?? ''),
            ];
          }
        @endphp
        <script type="application/ld+json">
        {!! json_encode([
          $schemaContext => 'https://schema.org',
          '@graph' => [
            [
              '@type' => 'ItemList',
              '@id' => $canonicalBase . '/programs#list',
              'name' => 'InternProven Internship Programs',
              'description' => 'All published virtual internship programs offered by InternProven — structured, task-based, and industry-aligned.',
              'url' => $canonicalBase . '/programs',
              'numberOfItems' => count($itemListElements),
              'itemListElement' => $itemListElements,
            ],
            [
              '@type' => 'BreadcrumbList',
              '@id' => $canonicalBase . '/programs#breadcrumb',
              'itemListElement' => [
                [
                  '@type' => 'ListItem',
                  'position' => 1,
                  'name' => 'Home',
                  'item' => $canonicalBase,
                ],
                [
                  '@type' => 'ListItem',
                  'position' => 2,
                  'name' => 'Programs',
                  'item' => $canonicalBase . '/programs',
                ],
              ],
            ],
          ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
      @elseif ($currentPageComponent === 'SkillPassport' && !empty($pageProps['passport']))
        @php
          $passport = $pageProps['passport'];
          $personData = [
            $schemaContext => 'https://schema.org',
            '@type' => 'Person',
            'name' => $passport['display_name'] ?? 'Student',
            'url' => $passport['verification_url'] ?? ($canonicalBase . '/student/' . ($passport['slug'] ?? '')),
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
          $schemaContext => 'https://schema.org',
          '@type' => 'EducationalOccupationalCredential',
          'identifier' => $cert['credential_id'] ?? '',
          'name' => ($cert['program_name'] ?? 'Internship') . ' Certificate',
          'description' => 'Certificate issued by InternProven for ' . ($cert['student_name'] ?? ''),
          'dateCreated' => $cert['issue_date'] ?? '',
          'recognizedBy' => [
            '@type' => 'Organization',
            'name' => 'InternProven',
            'url' => $canonicalBase,
          ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
      @elseif ($currentPageComponent === 'Home')
        <script type="application/ld+json">
        {!! json_encode([
          $schemaContext => 'https://schema.org',
          '@graph' => [
            [
              '@type' => 'WebSite',
              '@id' => $canonicalBase . '/#website',
              'url' => $canonicalBase . '/',
              'name' => 'InternProven',
              'description' => 'Real Experience. Verified Skills. Task-Based Virtual Internships.',
              'publisher' => [
                '@id' => $canonicalBase . '/#organization',
              ],
              'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $canonicalBase . '/programs?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
              ],
            ],
            [
              '@type' => 'EducationalOrganization',
              '@id' => $canonicalBase . '/#organization',
              'name' => 'InternProven',
              'url' => $canonicalBase . '/',
              'description' => 'Real Experience. Verified Skills. Practical Virtual Internships.',
              'logo' => $canonicalBase . '/og-image.png',
              'sameAs' => [
                'https://www.linkedin.com/company/internproven',
                'https://github.com/chdry128',
              ],
              'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'email' => 'support@internproven.in',
                'availableLanguage' => ['English', 'Nepali'],
              ],
            ],
          ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
      @else
        <script type="application/ld+json">
        {!! json_encode([
          $schemaContext => 'https://schema.org',
          '@graph' => [
            [
              '@type' => 'WebSite',
              '@id' => $canonicalBase . '/#website',
              'url' => $canonicalBase . '/',
              'name' => 'InternProven',
              'description' => 'Real Experience. Verified Skills. Task-Based Virtual Internships.',
              'publisher' => [
                '@id' => $canonicalBase . '/#organization',
              ],
              'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $canonicalBase . '/programs?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
              ],
            ],
            [
              '@type' => 'EducationalOrganization',
              '@id' => $canonicalBase . '/#organization',
              'name' => 'InternProven',
              'url' => $canonicalBase . '/',
              'description' => 'Independent practical learning and virtual internship platform for students in Nepal and India.',
              'logo' => $canonicalBase . '/og-image.png',
              'sameAs' => [
                'https://www.linkedin.com/company/internproven',
                'https://github.com/chdry128',
              ],
              'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'email' => 'support@internproven.in',
                'availableLanguage' => ['English', 'Nepali'],
              ],
            ],
          ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
      @endif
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

    @if (!$isPrivateArea)
    <noscript>
      <div style="padding: 2rem; max-width: 900px; margin: 0 auto; font-family: system-ui, -apple-system, sans-serif; line-height: 1.6;">
        <h1 style="font-size: 1.75rem; font-weight: 700; color: #142B4A; margin-bottom: 0.75rem;">{{ $metaTitle }}</h1>
        <p style="color: #334155; font-size: 1rem; margin-bottom: 1rem;">{{ $metaDesc }}</p>
        <p style="color: #64748B; font-size: 0.875rem;">
          InternProven offers task-based virtual internships and verified skills credentials for high school (+2 Science, Management, Humanities) and Bachelor students. Complete real-world deliverables, get mentor evaluations, and earn verifiable portfolio certificates.
        </p>
        <nav style="margin-top: 1.5rem; display: flex; gap: 1rem;">
          <a href="{{ $canonicalBase }}/" style="color: #187A63; font-weight: 600; text-decoration: underline;">Home</a>
          <a href="{{ $canonicalBase }}/#programs" style="color: #187A63; font-weight: 600; text-decoration: underline;">Explore All Internships</a>
        </nav>
      </div>
    </noscript>
    @endif
  </body>
</html>
