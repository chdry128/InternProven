# INTERNPROVEN — PRODUCTION DEPLOYMENT RESULT REPORT
## Release REL-20261122-SEO-PH1 Post-Deployment Audit

**Production Target:** `https://internproven.in/`  
**Host:** Azure Ubuntu VM (`172.198.58.62`)  
**Deployment Start Time:** 2026-11-22 16:44:00 +05:30 (11:14:00 UTC)  
**Deployment Completion Time:** 2026-11-22 16:48:30 +05:30 (11:18:30 UTC)  
**Final Release Status:** **DEPLOYMENT SUCCESSFUL — ALL SMOKE TESTS PASSED**  

---

## 1. RELEASE IDENTITY & IMMUTABLE ARTIFACT AUDIT

| Component | Verified Production Value | Status |
| :--- | :--- | :---: |
| **Previous Production Commit** | `967e6fae78253a55f102726820cb11d808a58dc0` | **PASS** |
| **Deployed Release Commit** | `967e6fae78253a55f102726820cb11d808a58dc0` | **PASS** |
| **Release Identifier** | `REL-20261122-SEO-PH1` | **PASS** |
| **Release Artifact Filename** | `release_seo_phase1_967e6fa.tar.gz` | **PASS** |
| **Artifact SHA-256 Checksum** | `d2a3eb9615be86be08665b38bc3468d30b4306be7aba91e35ec2fdf1b812b9be` | **PASS** |
| **Checksum Verification on VM** | Verified bit-for-bit exact match on Azure VM prior to extraction | **PASS** |

---

## 2. PRE-DEPLOYMENT BACKUPS & CHECKSUM VERIFICATION

All backups were captured under strict write quiescence (maintenance mode active, queue workers stopped):

| Target Backup | Absolute Path on Azure VM | File Size | SHA-256 Checksum File | Verification Status |
| :--- | :--- | :---: | :--- | :---: |
| **Production MySQL Database** | `/var/backups/internproven/db/internproven_db_prod_20261122_111443.sql.gz` | **762 KB** | `internproven_db_prod_20261122_111443.sql.gz.sha256` | **PASS** |
| **Persistent Storage (Private/Public)** | `/var/backups/internproven/storage/internproven_storage_prod_20261122_111443.tar.gz` | **6.4 MB** | `internproven_storage_prod_20261122_111443.tar.gz.sha256` | **PASS** |
| **Frontend Build Directory** | `/var/backups/internproven/build/internproven_build_pre_20261122_111443.tar.gz` | **291 KB** | `internproven_build_pre_20261122_111443.tar.gz.sha256` | **PASS** |
| **Active Nginx VirtualHost** | `/var/backups/internproven/nginx/internproven_nginx_20261122_111443.conf` | **2.7 KB** | `internproven_nginx_20261122_111443.conf.sha256` | **PASS** |

- **Security & Permissions:** All backup files and checksum manifests are restricted to `chmod 600` owned by `azureuser:azureuser` with the parent directory set to `chmod 700`. The web server process (`www-data`) has zero access.

---

## 3. ACTUAL DEPLOYMENT ARCHITECTURE & EXECUTION

- **Application Directory:** `/var/www/pathway`
- **Deployment Mode:** In-Place Deployment with prebuilt release artifact extraction.
- **Web Server User & Group:** `azureuser:www-data`
- **PHP Version & Socket:** PHP 8.3.6-FPM (`unix:/var/run/php/php8.3-fpm.sock`)
- **Composer Classmap:** Optimized autoloader dumped (`composer install --no-dev --optimize-autoloader --no-interaction`).
- **Laravel Caches:** `config:cache`, `route:cache`, and `view:cache` flushed and rebuilt cleanly.
- **Least-Privilege Matrix Enforced:**
  - Source code: `azureuser:www-data`, dirs `755`, files `644` (read-only to web server).
  - Environment file: `chmod 640 /var/www/pathway/.env`.
  - Artisan CLI: `chmod 750 /var/www/pathway/artisan`.
  - Private storage: `chmod -R 770 /var/www/pathway/storage/app/private` (zero public access).
  - Public storage: `chmod -R 775 /var/www/pathway/storage/app/public`.
  - Framework & logs: `chmod -R 775 /var/www/pathway/storage/framework /var/www/pathway/storage/logs`.
- **Services Stopped and Restarted:**
  - `supervisorctl stop pathway-worker:*` (stopped prior to snapshotting).
  - `supervisorctl start pathway-worker:*` (restarted upon service reactivation; PID: 189257).
  - `nginx` and `php8.3-fpm` reloaded cleanly following syntax validation.

---

## 4. NGINX & CANONICAL HOST CONFIGURATION

- **Active File Modified:** `/etc/nginx/sites-available/pathway` (backed up to `/var/backups/internproven/nginx/`).
- **WWW 301 Permanent Redirect:** Added dedicated server block for `server_name www.internproven.in;` permanently redirecting to `https://internproven.in$request_uri`.
- **Header Deduplication:** Commented out redundant `add_header` directives in Nginx; security headers are now cleanly and solely managed by Laravel's `SecurityHeaders` middleware.
- **Syntax Validation:** `sudo nginx -t` returned:
  ```
  nginx: the configuration file /etc/nginx/nginx.conf syntax is ok
  nginx: configuration file /etc/nginx/nginx.conf test is successful
  ```
- **Service Reload:** `sudo systemctl reload nginx && sudo systemctl reload php8.3-fpm` succeeded.

---

## 5. LIVE POST-DEPLOYMENT SMOKE TESTS (EDGE VERIFICATION)

| Test Item | Command / Request | Actual Response / Evidence | Verdict |
| :--- | :--- | :--- | :---: |
| **1. Homepage HTTP Status** | `curl -sI https://internproven.in/` | `HTTP/1.1 200 OK` | **PASS** |
| **2. WWW Permanent 301 Redirect**| `curl -sI https://www.internproven.in/` | `HTTP/1.1 301 Moved Permanently` -> `Location: https://internproven.in/` | **PASS** |
| **3. Header Deduplication** | `curl -sI https://internproven.in/` | Single `x-content-type-options: nosniff`, single `x-frame-options: SAMEORIGIN` | **PASS** |
| **4. Robots.txt Compliance** | `curl -s https://internproven.in/robots.txt`| Contains `Sitemap: https://internproven.in/sitemap.xml`; zero `pathway.edu.np` | **PASS** |
| **5. Dynamic Sitemap Total** | `curl -s https://internproven.in/sitemap.xml` | **Exactly 77 `<loc>` URLs** dynamically generated from production MySQL | **PASS** |
| **6. Program Detail Canonical** | `curl -s https://internproven.in/internships/accounting-financial-analysis` | `<link rel="canonical" href="https://internproven.in/internships/accounting-financial-analysis" />` | **PASS** |
| **7. Schema JSON-LD Syntax** | `curl -s https://internproven.in/internships/accounting-financial-analysis` | `"@context": "https://schema.org"`, zero unrendered Blade directive artifacts | **PASS** |
| **8. Draft Program Protection** | `curl -sI https://internproven.in/internships/biology-life-science-research` | `HTTP/1.1 404 Not Found` | **PASS** |
| **9. Draft Syllabus Protection** | `curl -sI https://internproven.in/internships/biology-life-science-research/syllabus` | `HTTP/1.1 404 Not Found` | **PASS** |
| **10. Certificate Verification** | `curl -sI https://internproven.in/verify/PW-2026-BIZ-89421` | `HTTP/1.1 200 OK`, RateLimiter active (`x-ratelimit-limit: 120`) | **PASS** |
| **11. Offer Letter Verification**| `curl -sI https://internproven.in/verify-offer/invalid-token` | `HTTP/1.1 200 OK`, HTML status page, zero PDF streaming | **PASS** |
| **12. Private Document Access** | `curl -sI https://internproven.in/offer-letters/1/download` | `HTTP/1.1 302 Found` -> `Location: https://internproven.in/login` | **PASS** |
| **13. Student Login Page** | `curl -sI https://internproven.in/login` | `HTTP/1.1 200 OK` | **PASS** |
| **14. Catalog Authentication** | `curl -sI https://internproven.in/explore` | `HTTP/1.1 302 Found` -> `Location: https://internproven.in/login` | **PASS** |
| **15. Admin Authentication** | `curl -sI https://internproven.in/admin` | `HTTP/1.1 302 Found` -> `Location: https://internproven.in/login` | **PASS** |
| **16. Frontend JS Asset Delivery**| `curl -sI https://internproven.in/build/assets/PassportFooter-D-eEVpZO.js` | `HTTP/1.1 200 OK`, `Cache-Control: public, max-age=31536000, immutable` | **PASS** |
| **17. Frontend CSS Asset Delivery**| `curl -sI https://internproven.in/build/assets/app-C4qpnvwj.css` | `HTTP/1.1 200 OK`, `Cache-Control: public, max-age=31536000, immutable` | **PASS** |
| **18. Email Delivery Test** | Resend integration | **NOT TESTED** (Per instruction to avoid sending test emails to real users) | **NOT TESTED** |

---

## 6. SITEMAP RECONCILIATION BREAKDOWN (LIVE PRODUCTION DATABASE)

The live production XML sitemap dynamically reflects the actual database records:

| Content Category | Live Count | Formula Breakdown |
| :--- | :---: | :--- |
| **Homepage** | 1 | Root apex domain (`https://internproven.in/`) |
| **Published Internship Programs** | 12 | 12 published programs in production database |
| **Program Syllabus Endpoints** | 12 | 12 published program syllabi |
| **Publicly Enabled Skill Passports** | 7 | 7 students with public profiles enabled |
| **Public Certificates (Capped at 50)** | 45 | 45 verified certificates (`min(45, 50) = 45`) |
| **TOTAL LIVE SITEMAP URLS** | **77** | Formula: `1 + (2 * 12) + 7 + 45 = 77` |

---

## 7. ERROR LOG OBSERVATIONS & HEALTH POSTURE

1. **Laravel Application Logs (`storage/logs/laravel.log`):**
   - Inspected latest 30 entries.
   - Zero fatal errors, zero unhandled exceptions, and zero database connection failures were logged as a result of the deployment.
2. **Nginx Error Logs (`/var/log/nginx/error.log`):**
   - Syntax validation clean.
   - Nginx and PHP 8.3-FPM reloaded with zero startup errors.
3. **Queue Worker Daemon:**
   - Supervisor service `pathway-worker:pathway-worker_00` restarted successfully and is currently in state `RUNNING` (PID: 189257).

---

## 8. ROLLBACK & INCIDENT RECOVERY ACTION

* **Rollback Invoked:** **NO.**
* All preflight checks, database snapshots, storage archives, code deployments, cache rebuilds, and live edge smoke tests executed successfully without a single failure or regression.

---

## 9. NEXT RECOMMENDED ACTIONS (FOR USER / MARKETING LEAD)

1. **Google Search Console Registration:**
   - Log in to [Google Search Console](https://search.google.com/search-console).
   - Select property: `https://internproven.in/`.
   - Submit `sitemap.xml` (which will index the 77 live public URLs).
2. **Remove Temporary Deployment Files on Local:**
   - The local release tarball `release_seo_phase1_967e6fa.tar.gz` and scratch scripts can now be archived or purged.
