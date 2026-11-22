# INTERNPROVEN — TECHNICAL SEO IMPLEMENTATION DOCUMENTATION

**Project:** InternProven  
**Canonical Domain:** `https://internproven.in`  
**Date:** November 21, 2026  
**Implementation Scope:** Local Development Environment Only  

---

## 1. Architectural Overview

To resolve crawlability, indexing, and canonical metadata issues, we implemented a robust, decoupled, and dynamic SEO architecture. The core pillars of this solution are:

1. **`App\Http\Controllers\Public\SeoController`**: Handles real-time generation and caching of `/robots.txt` and `/sitemap.xml`.
2. **`resources/views/app.blade.php` Overhaul**: Delivers crawlable raw HTML metadata (canonical URLs, OpenGraph, Twitter Cards, robots directives, Schema.org JSON-LD).
3. **Cache Invalidation Lifecycle**: Model hooks on `Internship` ensure the sitemap is purged when internship programs are published, updated, or archived.
4. **Artisan Automation (`php artisan sitemap:generate`)**: CLI utility to sync physical files to disk as fallback for static Nginx/web server delivery.

---

## 2. Robots.txt Implementation (`SeoController::robots`)

The crawl policy allows public search bots to index the marketing website, program catalog, public syllabi, verified credentials, and public skill passports, while strictly disallowing private administrative and authenticated student areas.

### Crawl Policy Specification:
```txt
User-agent: *
Allow: /
Allow: /internships/
Allow: /student/
Allow: /verify/
Allow: /verify-offer/
Allow: /build/

# Authenticated Student & Admin Workspaces
Disallow: /admin/
Disallow: /dashboard
Disallow: /my-internships
Disallow: /tasks/
Disallow: /submissions/
Disallow: /notifications
Disallow: /profile
Disallow: /skill-passport/editor
Disallow: /resume
Disallow: /payments/
Disallow: /offer-letters/
Disallow: /forgot-password
Disallow: /reset-password
Disallow: /verify-email

Sitemap: https://internproven.in/sitemap.xml
```

* **Headers:** `Content-Type: text/plain; charset=utf-8`, `Cache-Control: public, max-age=86400`.
* **Disk Synchronization:** Synchronizes `public/robots.txt` safely on disk to support high-performance static file serving by reverse proxies.

---

## 3. XML Sitemap Implementation (`SeoController::sitemap`)

### Key Design Principles:
1. **Canonical HTTPS URLs Only:** All `<loc>` tags are strictly enforced with `https://internproven.in`. Localhost and unencrypted HTTP URLs are purged.
2. **Dynamic Inclusions:**
   - **Homepage:** Priority `1.0`, Changefreq `daily`.
   - **Published Internships:** Priority `0.9`, Changefreq `weekly` (filtered by `status = 'published'`).
   - **Official Syllabus Downloads:** Priority `0.7`, Changefreq `monthly` (`/internships/{slug}/syllabus`).
   - **Publicly Enabled Skill Passports:** Priority `0.6`, Changefreq `weekly` (filtered by `public_profile_enabled = true`).
   - **Verified Certificates:** Priority `0.5`, Changefreq `monthly` (recent issued credentials).
3. **Strict Exclusions:**
   - Draft and archived programs.
   - Private student workspace, task submission, and payment routes.
   - Administrative review queues and management endpoints.
4. **Caching & Invalidation:**
   - Caches the XML output using `Cache::remember('seo.sitemap.xml', 3600, ...)`.
   - Hook in `App\Models\Internship::booted()` triggers `Cache::forget('seo.sitemap.xml')` whenever an internship is saved or deleted.

---

## 4. Crawlability & Metadata Architecture (`app.blade.php`)

Because Googlebot processes the initial raw HTML payload returned by Laravel before evaluating JavaScript bundles, all critical SEO tags are embedded directly in the server-side Blade template:

### 1. Dynamic Canonical URL Resolution:
```php
$canonicalBase = rtrim(config('app.url', 'https://internproven.in'), '/');
if (app()->environment('production') || str_contains($canonicalBase, 'localhost') || str_contains($canonicalBase, '127.0.0.1') || empty($canonicalBase)) {
    $canonicalBase = 'https://internproven.in';
}
$currentPath = trim(request()->path(), '/');
if (!empty($seo['canonical'])) {
    $canonicalUrl = preg_replace('#^https?://(localhost|127\.0\.0\.1)(:\d+)?#i', $canonicalBase, $seo['canonical']);
    $canonicalUrl = preg_replace('#^http://internproven\.in#i', 'https://internproven.in', $canonicalUrl);
} else {
    $canonicalUrl = empty($currentPath) ? $canonicalBase . '/' : $canonicalBase . '/' . $currentPath;
}

if ($canonicalUrl === $canonicalBase) {
    $canonicalUrl = $canonicalBase . '/';
}
```

### 2. Robots Meta Directives:
```blade
@if ($isPrivateArea)
<meta name="robots" content="noindex, nofollow" />
@else
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
<link rel="canonical" href="{{ $canonicalUrl }}" />
@endif
```

### 3. OpenGraph & Social Sharing:
- `og:site_name`: `InternProven`
- `og:title` & `twitter:title`: Dynamic page title
- `og:description` & `twitter:description`: Dynamic page description (capped to 160 characters)
- `og:url`: Normalized canonical URL
- `og:image`: High-resolution banner (`/og-image.png`)

---

## 5. Schema.org JSON-LD Structured Data

Implemented according to Schema.org standard schemas without misleading accreditation claims:

1. **Homepage:**
   - `@type`: `WebSite` & `EducationalOrganization`
   - Defines platform identity, description, and branding.
2. **Internship Detail (`/internships/{slug}`):**
   - `@type`: `Course` with embedded `provider` (`EducationalOrganization`).
   - `@type`: `Offer` with `priceCurrency: 'NPR'`, price, and category.
   - `@type`: `BreadcrumbList` (Home > Internships > [Program Title]).
3. **Public Skill Passport (`/student/{slug}`):**
   - `@type`: `Person` with `knowsAbout` skills and `hasCredential` credentials.
4. **Certificate Verification (`/verify/{credentialId}`):**
   - `@type`: `EducationalOccupationalCredential` with `identifier`, `recognizedBy`, and date.

---

## 6. Route Registry Updates (`routes/web.php`)

```php
Route::middleware('public')->group(function () {
    Route::get('/sitemap.xml', [\App\Http\Controllers\Public\SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [\App\Http\Controllers\Public\SeoController::class, 'robots'])->name('robots');
});
```
