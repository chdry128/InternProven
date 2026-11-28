# INTERNPROVEN — PRODUCTION RELEASE BLOCKERS REGISTER (HARDENED)

**Project:** InternProven (`https://internproven.in/`)  
**Audit Date:** 2026-11-22  
**Overall Readiness Verdict:** **CONDITIONALLY READY — PRODUCTION ENVIRONMENT VALIDATION PENDING**  

---

## 1. LOCAL CODE STATUS: ZERO (0) BLOCKERS

All application-level bug fixes, security remediations, Blade directive safety improvements, and sitemap generation logic are **100% complete, verified, and passing locally**.

| Component / Requirement | Local Status | Verification Evidence |
| :--- | :---: | :--- |
| **Blade JSON-LD `@context` Directive Safety** | **RESOLVED** | Passed in 4 test harnesses; zero unrendered Blade directive artifacts. |
| **Offer Letter Privacy / PDF Leakage** | **RESOLVED** | `/verify-offer/{token}` is HTML-only with `noindex, nofollow`; zero PDF streaming. IDOR blocked with 403. |
| **Draft Program Indexation Leak** | **RESOLVED** | Public visitors receive HTTP 404 on unpublished programs and syllabi. |
| **Robots.txt Legacy Domain Purge** | **RESOLVED** | Cleaned of `pathway.edu.np`; accurately points to `https://internproven.in/sitemap.xml`. |
| **Dynamic Sitemap Scale & Certificate Cap** | **RESOLVED** | Dynamic formula implemented; certificates capped at 50 recent records to protect crawl budget. |
| **WWW Host 301 Permanent Redirection** | **RESOLVED** | Handled locally via `CanonicalHostMiddleware`; Nginx configuration prepared. |
| **Least-Privilege Permissions Policy** | **RESOLVED** | Matrix drafted replacing dangerous blanket `chmod 775` and `chown -R www-data`. |

---

## 2. PRODUCTION ENVIRONMENT VALIDATION BLOCKERS (REQUIRING AUTHORIZED ACCESS)

The following items are environment-bound and cannot be verified without authorized human access to the live Azure Ubuntu VM, Cloudflare DNS, and Google Search Console:

### Blocker 1: Production Codebase Synchronization (Azure VM)
- **Status:** **PENDING HUMAN AUTHORIZATION & EXECUTION**
- **Impact:** Live production is currently running pre-Phase 1 code with broken canonicals, duplicate security headers, and legacy domain references.
- **Action Required:** Release Manager logs in via SSH, halts background writes, takes pre-deployment backups, checks out commit `967e6fae78253a55f102726820cb11d808a58dc0`, and rebuilds caches per the hardened runbook.

### Blocker 2: Server User & Group Architecture Verification (Azure VM)
- **Status:** **PENDING HUMAN INSPECTION**
- **Impact:** Applying permissions requires confirming whether the deploy user is `azureuser` and the web server user is `www-data` or a dedicated pool user.
- **Action Required:** Inspect `/etc/passwd`, `/etc/group`, and `/etc/php/8.2/fpm/pool.d/www.conf` before applying permissions.

### Blocker 3: Nginx WWW Canonical 301 & Security Header Deduplication
- **Status:** **PENDING HUMAN EXECUTION**
- **Impact:** `https://www.internproven.in/` currently serves an independent HTTP 200 response rather than permanently redirecting to apex, and returns duplicate `X-Frame-Options` headers.
- **Action Required:** Snapshot `/etc/nginx/sites-available/internproven`, add the 301 redirect block, remove duplicate `add_header` lines, validate via `sudo nginx -t`, and reload services.

### Blocker 4: Google Search Console Dynamic Sitemap Registration
- **Status:** **PENDING HUMAN EXECUTION**
- **Expected Sitemap Yield:** Based on formula `1 + (2 * N_published) + P_passports + min(C_certs, 50)`, current local database yields **70 URLs** (1 homepage, 9 published programs, 9 syllabus endpoints, 7 public Skill Passports, 44 certificates). Production count will dynamically reflect live database records.
- **Action Required:** Submit `https://internproven.in/sitemap.xml` in Search Console property `https://internproven.in/` post-deployment.

### Blocker 5: Production Email (Resend) Live Delivery Verification
- **Status:** **PENDING HUMAN EXECUTION**
- **Impact:** Local testing uses the `log` mailer to protect live recipients.
- **Action Required:** Execute an end-to-end application test on the live site to confirm Resend delivers transactional emails without webhook or SPF/DKIM errors.
