# INTERNPROVEN — TECHNICAL SEO AUDIT REPORT

**Project:** InternProven  
**Canonical Domain:** `https://internproven.in`  
**Audit Date:** November 21, 2026  
**Auditor:** Senior Laravel Architect & Technical SEO Engineer  
**Status:** Audit Completed & Remediated Locally (Production Untouched)

---

## 1. Executive Summary

An in-depth technical SEO and Google crawlability audit was conducted on the InternProven platform. The audit identified the exact root causes of why `/robots.txt` and `/sitemap.xml` were failing or misconfigured, why public URLs were at risk of canonical mismatch, and why private authenticated student and admin portals lacked raw HTML noindex directives.

All identified architectural and configuration defects have been identified, thoroughly root-caused, and remediated in the local environment without touching the live production infrastructure.

---

## 2. Root Cause Analysis: /robots.txt & /sitemap.xml Issues

### Issue A: `/robots.txt` Outdated & Mispointing Sitemap
* **Previous State:** A static file existed at `public/robots.txt` containing:
  ```txt
  User-agent: *
  Allow: /
  Disallow: /admin/
  ...
  Sitemap: https://pathway.edu.np/sitemap.xml
  ```
* **Root Cause:**
  1. The static file pointed to an old legacy domain (`pathway.edu.np`) from an earlier stage of project development.
  2. In `routes/web.php`, the `/robots.txt` route had a closure checking `if (!file_exists($path))` before generating content. Because the legacy static file already existed on disk, the route served the outdated static file directly, bypassing dynamic generation.
  3. When queried by search engine crawlers, Googlebot was given a sitemap URL on an unrelated domain, blocking sitemap discovery.

### Issue B: `/sitemap.xml` Leaking Localhost URLs & 404 Behavior
* **Previous State:** The static file at `public/sitemap.xml` contained:
  ```xml
  <url>
    <loc>http://localhost:8000/</loc>
    ...
  </url>
  ```
* **Root Cause:**
  1. The sitemap generation command (`php artisan sitemap:generate`) previously invoked `url('/')` while running in local CLI without a forced canonical base URL. This injected `http://localhost:8000` into every `<loc>` entry.
  2. In `routes/web.php`, `Route::get('/sitemap.xml')` returned the file contents of `public/sitemap.xml`. If missing or cached by CDN/Nginx with static rewrite rules, it would return 404 or serve localhost URLs to Google.
  3. Syllabus endpoints (`/internships/{slug}/syllabus`) and public certificates were omitted from the sitemap.

---

## 3. Crawlability & Inertia.js Raw HTML Inspection

### Issue C: Hardcoded Canonical URL in `app.blade.php` (Critical Duplicate Content Risk)
* **Previous State:**
  ```html
  <link rel="canonical" href="{{ url('/') }}" />
  ```
* **Root Cause:**
  Inside `resources/views/app.blade.php`, a static `<link rel="canonical">` was hardcoded pointing to `{{ url('/') }}`.
* **Impact on Googlebot:**
  Googlebot crawls the raw initial HTML response before client-side JavaScript execution. Because every single page rendered by Laravel had `<link rel="canonical" href="https://internproven.in/" />`, Googlebot interpreted every internship detail page, passport page, and verification page as a duplicate of the homepage. This actively prevented subpage indexing.

### Issue D: Missing `<meta name="robots" content="noindex, nofollow" />` on Private Routes
* **Previous State:**
  There were no robots directives in `app.blade.php` for authenticated routes (`/dashboard`, `/admin/*`, `/my-internships`, `/tasks/*`, `/submissions/*`, `/payments/*`).
* **Impact:**
  Although authentication middleware redirects unauthenticated crawlers, search engines receiving redirects or cached responses could index placeholder titles or private URL paths in search engine result pages (SERPs).

### Issue E: Domain & Protocol Inconsistencies
* In local development, `config('app.url')` evaluates to `http://127.0.0.1:8000` or `http://localhost:8000`. If controllers generate canonical tags using `route(...)` or `url(...)`, local URLs leak into production builds or staging environments if not strictly normalized.

---

## 4. Schema.org JSON-LD Structured Data Audit

* **Previous State:**
  1. Only a basic WebSite schema existed.
  2. Public internship pages (`/internships/{slug}`) lacked structured `Course`, `BreadcrumbList`, and `Offer` schemas.
  3. Skill Passport pages (`/student/{slug}`) lacked `Person` schemas with credentials.
  4. Certificate verification pages (`/verify/{credentialId}`) lacked `EducationalOccupationalCredential` schemas.
* **Policy Compliance:**
  Schema definitions must not falsely claim government affiliation or formal university accreditation.

---

## 5. Summary Table of Audit Findings

| Component | Pre-Audit Finding | Severity | Remediated Status |
|---|---|---|---|
| `/robots.txt` | Pointed to legacy `pathway.edu.np` domain | High | Fixed: Dynamic controller & canonical `https://internproven.in/sitemap.xml` |
| `/sitemap.xml` | Contained `http://localhost:8000` URLs; lacked syllabus/certificate URLs | High | Fixed: Dynamic generator with 100% canonical HTTPS URLs |
| Canonical Tag | Hardcoded to homepage `url('/')` across all subpages | Critical | Fixed: Dynamic canonical tag per page; normalized host |
| Private Routes | Lacked `noindex, nofollow` meta tag in raw HTML | Medium | Fixed: Conditional directive in `app.blade.php` for all private paths |
| JSON-LD Schema | Missing `Course`, `BreadcrumbList`, `Person`, and `Credential` | Medium | Fixed: Rich Schema.org graph implemented without deceptive claims |
| Cache & Invalidation | Sitemap was static or uninvalidated on internship edits | Low | Fixed: 1-hour cache with automatic model boot invalidation |
