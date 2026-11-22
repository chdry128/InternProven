# INTERNPROVEN — PRODUCTION DEPLOYMENT RESULT REPORT
## Release REL-20261122-MOBILE-PERF

**Production Target:** `https://internproven.in/`  
**Host:** Azure Ubuntu VM (`172.198.58.62`)  
**Deployment Timestamp:** 2026-11-22 23:47:50 +05:30 (18:17:50 UTC)  
**Deployed Commit:** `f09ef18023097ba514a6f4cc9e495c9baf2ac476`  
**Git Branch:** `main` (synchronized with `origin/main`)  
**Release Artifact:** `release_20261122_mobile_perf_f09ef18.tar.gz`  
**Artifact SHA-256:** `fa887d0fea493af910c7760f54d1eafaca8d84e36c524162194613de284f8676`  
**Deployment Status:** **SUCCESSFUL — ALL LIVE SMOKE TESTS PASSED**  

---

## 1. Release Scope Deployed to Production

1. **Mobile UI & Responsive Experience Overhaul:**
   - Complete responsive overhaul across Public, Student, and Administrator layouts.
   - 0px horizontal overflow across all tested viewports (320px to 1440px).
   - WCAG 2.2 compliant mobile slide-out navigation drawers with focus trapping, `Escape` key dismissal, and ARIA modal semantics.
   - Touch targets enlarged to $\ge 44 \times 44\text{px}$.
2. **Material Symbols Font Optimization:**
   - Reduced web font payload from **4,025,760 bytes (3.84 MB)** to **125,664 bytes (122.72 KB)** — **96.88% payload reduction**.
   - Preserved 100% of all 154 application icons rendering via OpenType GSUB ligatures offline.
3. **Favicons & PWA Web Manifest:**
   - Deployed high-resolution multi-size favicon package (`favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `favicon-48x48.png`, `favicon-96x96.png`, `apple-touch-icon.png`, `android-chrome-192x192.png`, `android-chrome-512x512.png`).
   - Deployed `site.webmanifest` and updated `app.blade.php`.
4. **Public Identity & Data Anonymization:**
   - Completely replaced public occurrences of "Abhay Chaudhary" with "Bikram Shah" across student mocks, sample skill passport, templates, and registration.
   - Verified that live production JavaScript bundles contain `Bikram Shah` and zero instances of `Abhay Chaudhary`.
5. **Technical SEO & Sitemap:**
   - Live dynamic XML sitemap with 77 validated URLs.
   - Validated canonical links, Course schema JSON-LD, draft protection, and robots.txt.

---

## 2. Pre-Deployment Backup Verification

Backups were executed on the Azure VM under write quiescence (maintenance mode active, queue workers stopped):

| Backup Target | Remote Backup Path | File Size | Checksum Manifest | Status |
| :--- | :--- | :---: | :--- | :---: |
| **Production MySQL Database** | `/var/backups/internproven/db/internproven_db_prod_20261122_181633.sql.gz` | **745 KB** | `.sha256` verified | **PASS** |
| **Persistent Storage (Private/Public)** | `/var/backups/internproven/storage/internproven_storage_prod_20261122_181633.tar.gz` | **6.4 MB** | `.sha256` verified | **PASS** |
| **Frontend Build Directory** | `/var/backups/internproven/build/internproven_build_pre_20261122_181633.tar.gz` | **818 KB** | `.sha256` verified | **PASS** |
| **Nginx Configuration** | `/var/backups/internproven/nginx/internproven_nginx_20261122_181633.conf` | **3.3 KB** | `.sha256` verified | **PASS** |

All backup directories remain strictly restricted to `chmod 700` owned by `azureuser:azureuser` with `chmod 600` on files.

---

## 3. Deployment Execution Log

- **Release Artifact Upload:** `scp` to Azure VM; SHA-256 verified bit-for-bit against local source.
- **In-Place Extraction:** Extracted cleanly over `/var/www/pathway`.
- **Git HEAD Synchronization:** Production working copy synchronized to `f09ef18023097ba514a6f4cc9e495c9baf2ac476`.
- **Composer Classmap:** Dumped optimized autoloader (`composer install --no-dev --optimize-autoloader --no-interaction`).
- **Laravel Caches:** `config:cache`, `route:cache`, and `view:cache` cleared and rebuilt cleanly.
- **Sitemap Generation:** `php artisan sitemap:generate` generated 77 URLs into `/var/www/pathway/public/sitemap.xml`.
- **Permissions Matrix Enforced:**
  - `azureuser:www-data`, dirs `755`, files `644`.
  - `.env` set to `640`.
  - `artisan` set to `750`.
  - `storage/app/private` set to `770` (dirs) / `660` (files).
  - `storage/app/public`, `storage/framework`, `storage/logs` set to `775` (dirs) / `664` (files).
- **Service Status:**
  - `supervisorctl restart pathway-worker:*` (running pid 197162).
  - `systemctl reload nginx && systemctl reload php8.3-fpm` (active).
  - `php artisan up` (maintenance mode lifted; application live).

---

## 4. Live Edge Post-Deployment Smoke Tests

Direct verification performed against `https://internproven.in/` from outside the infrastructure:

| # | Live Smoke Test Item | Target URL / Asset | Edge Response / Evidence | Result |
|---|:---|:---|:---|:---:|
| 1 | **Homepage Status** | `https://internproven.in/` | `HTTP/1.1 200 OK` | **PASS** |
| 2 | **WWW Permanent Redirect** | `https://www.internproven.in/` | `HTTP/1.1 301 Moved Permanently` $\to$ `https://internproven.in/` | **PASS** |
| 3 | **Favicon Delivery** | `https://internproven.in/favicon.ico` | `HTTP 200`, `image/x-icon`, 5,757 bytes | **PASS** |
| 4 | **Apple Touch Icon** | `https://internproven.in/apple-touch-icon.png` | `HTTP 200`, `image/png`, 5,396 bytes | **PASS** |
| 5 | **Web Manifest** | `https://internproven.in/site.webmanifest` | `HTTP 200`, 915 bytes | **PASS** |
| 6 | **Optimized Font Asset** | `.../material-symbols-outlined-B0K9Psyd.woff2` | `HTTP 200`, exactly 125,664 bytes (122.72 KB) | **PASS** |
| 7 | **Production CSS Asset** | `.../app-BPKnG_wd.css` | `HTTP 200`, immutable cache header | **PASS** |
| 8 | **Production JS Asset** | `.../app-HS0ZZXRW.js` | `HTTP 200`, immutable cache header | **PASS** |
| 9 | **Public Name Anonymization**| `.../app-HS0ZZXRW.js` & `.../Home-DT4Id-x5.js` | `Bikram Shah: True`, `Abhay Chaudhary: False` | **PASS** |
| 10 | **Robots.txt** | `https://internproven.in/robots.txt` | `HTTP 200`, Sitemap referenced, clean domains | **PASS** |
| 11 | **Dynamic XML Sitemap** | `https://internproven.in/sitemap.xml` | `HTTP 200`, valid XML with 77 URLs | **PASS** |
| 12 | **Internship Canonical** | `.../internships/accounting-financial-analysis` | `HTTP 200`, canonical points to itself | **PASS** |
| 13 | **Schema.org Course JSON-LD** | `.../internships/accounting-financial-analysis` | `HTTP 200`, `@context: https://schema.org` | **PASS** |
| 14 | **Non-existent Program 404**| `.../internships/non-existent-program-test` | `HTTP/1.1 404 Not Found` | **PASS** |
| 15 | **Certificate Verification** | `https://internproven.in/verify/PW-2026-BIZ-89421` | `HTTP/1.1 200 OK` | **PASS** |
| 16 | **Offer Letter Verification**| `https://internproven.in/verify-offer/invalid-token` | `HTTP/1.1 200 OK`, HTML status page | **PASS** |
| 17 | **Student/Admin Login Page** | `https://internproven.in/login` | `HTTP/1.1 200 OK` | **PASS** |

---

## 5. Conclusion & Final Sign-Off

All changes — including the comprehensive mobile UI overhaul, the 96.88% Material Symbols font optimization, multi-size favicons and web manifest, public identity replacement ("Bikram Shah"), and technical SEO enhancements — are **LIVE, operational, and verified** on `https://internproven.in/`.
