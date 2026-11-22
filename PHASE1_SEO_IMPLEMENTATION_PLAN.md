# PHASE 1 — CRITICAL TECHNICAL SEO REPAIR IMPLEMENTATION PLAN

**Project:** InternProven  
**Canonical Domain:** `https://internproven.in/`  
**Working Environment:** Local Development Only (`D:\internshipProject`)  
**Document Created:** November 22, 2026  
**Status:** Pre-Implementation Architectural Blueprint

---

## 1. Audit Verification & Local Source Code Status

Before modifying any source code, an inspection of the current local codebase was performed against the live production audit findings.

### A. Root Causes & Source Code Verification Table

| Audit Finding | Source File | Pre-Repair Status in Codebase | Root Cause in Source Code |
|---|---|---|---|
| **Subpage Canonical Loop** | `resources/views/app.blade.php` | Partially addressed locally; production still serves static `<link rel="canonical" href="{{ url('/') }}">` | Hardcoded `url('/')` in Blade template forced every subpage to point its canonical tag to the homepage. In local development, dynamic `$canonicalUrl` was introduced but needs strict normalization to prevent query strings and trailing slash discrepancies. |
| **Robots.txt Outdated Sitemap** | `public/robots.txt`, `routes/web.php`, `SeoController.php` | Local `SeoController` created; production still serves static file referencing `https://pathway.edu.np/sitemap.xml` | `public/robots.txt` on disk was a static legacy file. `routes/web.php` used `file_exists()` fallback, which served the stale static file rather than generating fresh rules. |
| **Sitemap Gaps & Lastmod Accuracy** | `app/Http/Controllers/Public/SeoController.php` | Dynamic XML generator created locally | Homepage `lastmod` was using volatile `now()->toDateString()`. Needs accurate timestamp derived from latest published internship `updated_at`. Private routes and offer letter verification URLs must be strictly omitted. |
| **JSON-LD Blade Syntax Error** | `resources/views/app.blade.php` | Production has `"<?php $__contextArgs = ..."` | Raw Blade `@context` syntax in production was evaluated by Laravel's Blade engine as a directive. Local code uses `{!! json_encode(...) !!}` which fixes this, but private views still fell through to the public WebSite `@else` block. |
| **Inertia Double-Branding in Title** | `resources/js/app.tsx` | Line 360: `title: (title) => (title ? `${title} — InternProven` : ...)` | When a controller passes `'title' => 'InternProven — Real Experience. Verified Skills.'`, Inertia appends `— InternProven` again, producing `InternProven — Real Experience. Verified Skills. — InternProven`. |
| **Non-WWW to WWW Consolidation** | Infrastructure / Web Server | No local middleware exists to enforce host canonicalization | `www.internproven.in` resolves to HTTP 200 independently of `internproven.in`, splitting link equity. Needs both local application middleware for safety and Cloudflare 301 redirect rule. |
| **JavaScript Hydration Gap** | `resources/views/app.blade.php` & `resources/js/app.tsx` | Standard Inertia `<div id="app" data-page="..."></div>` renders 0 visible words and 0 links in raw HTML | Inertia mounts client-side. Search engines and non-JS scrapers see an empty body until React hydrates. Needs a lightweight, crawlable semantic server-rendered fallback inside `<div id="app">`. |
| **Private Page Indexing Leak** | `resources/views/app.blade.php`, `routes/web.php` | Auth middleware redirects to `/login`; Blade lacks consistent robots tag for authenticated views | Authenticated views on `/dashboard`, `/admin/*`, `/my-internships`, etc. must always render `<meta name="robots" content="noindex, nofollow">` in raw HTML. |

---

## 2. Step-by-Step Implementation Blueprint

### Step 1: Fix Canonical URLs
* **Target File:** `resources/views/app.blade.php`
* **Implementation:**
  1. Define `$canonicalBase = 'https://internproven.in'`.
  2. For the homepage: strictly `https://internproven.in/` (with trailing slash matching GSC property).
  3. For all subpages: strictly `https://internproven.in/{clean-path}` (no trailing slash, stripped query/tracking parameters like `?ref=`, `?fbclid=`, `?utm_source=`).
  4. Never render public `<link rel="canonical">` on private student or admin routes (`$isPrivateArea = true`).
  5. Check that two distinct internships (`/internships/data-analysis-internship` and `/internships/cybersecurity-fundamentals`) render distinct, non-overlapping canonical tags.

### Step 2: Fix Robots.txt & Sitemap.xml
* **Target Files:**
  - `app/Http/Controllers/Public/SeoController.php`
  - `routes/web.php`
  - `app/Console/Commands/GenerateSitemap.php`
* **Implementation:**
  1. `robots.txt` strictly outputs `Sitemap: https://internproven.in/sitemap.xml`.
  2. Add `Disallow: /verify-offer/` to protect student offer letter tokens.
  3. Ensure `Allow: /build/` is declared so Googlebot Smartphone can crawl CSS/JS bundles.
  4. In `sitemap.xml`:
     - Homepage `lastmod` uses `$latestPublishedUpdate = Internship::where('status', 'published')->max('updated_at')`.
     - Filter internships by `where('status', 'published')->whereNotNull('slug')`.
     - Include public syllabus download endpoints (`/internships/{slug}/syllabus`).
     - Include public Skill Passports where `public_profile_enabled = true`.
     - Include verified certificates (capped at recent 100).
     - Strictly exclude private paths (`/admin`, `/dashboard`, `/tasks`, `/submissions`, `/payments`, `/offer-letters`).

### Step 3: Fix Structured Data (Schema.org JSON-LD)
* **Target File:** `resources/views/app.blade.php`
* **Implementation:**
  1. Enclose all JSON-LD in `{!! json_encode([...], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}`.
  2. Homepage (`$currentPageComponent === 'Home'`): Output `@graph` with `@type: WebSite` and `@type: EducationalOrganization`.
  3. Internship Detail (`$currentPageComponent === 'student/InternshipDetail'`): Output `@type: Course` with provider, NPR price `Offer`, and 3-step `BreadcrumbList`.
  4. Skill Passport (`$currentPageComponent === 'SkillPassport'`): Output `@type: Person` with `knowsAbout` and `hasCredential`.
  5. Certificate Verification (`$currentPageComponent === 'CertificateVerification'`): Output `@type: EducationalOccupationalCredential`.
  6. On private routes (`$isPrivateArea = true`): Suppress all JSON-LD output.

### Step 4: WWW Host Redirection
* **Target Files:**
  - `app/Http/Middleware/CanonicalHostMiddleware.php` (new)
  - `bootstrap/app.php` (register in global web middleware stack)
* **Implementation:**
  1. If incoming request host is `www.internproven.in` (or starts with `www.`):
     - Perform an immediate 301 Permanent redirect to `https://internproven.in{path}{query}`.
  2. Document production Cloudflare redirect rule in `PHASE1_SEO_DEPLOYMENT_CHECKLIST.md`.

### Step 5: Server-Rendered Content Investigation & Semantic Fallback
* **Target Files:**
  - `resources/views/app.blade.php`
  - `resources/js/app.tsx`
* **Investigation Findings:**
  - Inertia.js renders client-side by mounting into `<div id="app" data-page="...">`.
  - While Googlebot's Web Rendering Service renders JavaScript, non-JS search engines, social media crawlers, and AI search scrapers receive 0 body words.
  - Full Inertia SSR requires running an active Node.js server on Azure port 13714.
  - **Safe Improvement without breaking Inertia:** We will provide semantic HTML inside `<div id="app">...</div>` (or a crawlable `<noscript>` and semantic fallback) that contains the H1, lead paragraph, and catalog links. When React's `createRoot` executes in the browser, it seamlessly mounts the dynamic Inertia app without breaking student or admin workflows.
  - Fix title double branding in `resources/js/app.tsx`.

### Step 6: Private Page Indexing Protection
* **Target Files:**
  - `resources/views/app.blade.php`
  - `app/Http/Controllers/Public/SeoController.php`
* **Implementation:**
  1. Ensure all authenticated routes return `<meta name="robots" content="noindex, nofollow" />`.
  2. Confirm sitemap excludes all authenticated URLs.
  3. Confirm `robots.txt` disallows all authenticated prefixes.

### Step 7: Automated Verification Suite
* **Target File:** `tests/test_seo_automation.php`
* **Implementation:**
  - Validate all 7 core criteria + canonical uniqueness test across two internships.
  - Test host canonicalization middleware.
  - Execute `npm run build`.

---

## 3. Production Safety Certification
All implementation steps will be executed strictly on the local development environment (`D:\internshipProject`). No deployments, remote database queries, or Cloudflare DNS modifications will be made.
