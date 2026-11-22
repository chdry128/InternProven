# INTERNPROVEN — RELEASE ARTIFACT MANIFEST

**Release Identifier:** `REL-20261122-SEO-PH1`  
**Git Baseline Commit:** `967e6fae78253a55f102726820cb11d808a58dc0`  
**Target Branch:** `main`  
**Build Timestamp:** `2026-11-22T16:15:00+05:30`  
**Target Domain:** `https://internproven.in/`  
**Database Migrations Required:** **NONE (0 migrations)**  

---

## 1. COMPILATION & TOOLCHAIN METADATA

| Environment Component | Local Tested Specification | Production Required Specification |
| :--- | :--- | :--- |
| **PHP Runtime** | PHP 8.2.12 (cli, ZTS x64) | PHP 8.2.x (fpm-fcgi on Ubuntu) |
| **Node.js** | v24.21.0 | Node.js >= 18.x (build-only, prebuilt preferred) |
| **npm** | 11.19.0 | npm >= 9.x |
| **Vite Bundler** | Vite 5.4.14 | Pre-compiled into `public/build/` |
| **CSS Framework** | Tailwind CSS 3.4.17 | Compiled via PostCSS / Autoprefixer |
| **Frontend Framework** | React 18.3.1 / Inertia.js 1.2.0 | Compiled via Vite React Plugin |
| **MySQL Engine** | 10.4.32-MariaDB / MySQL 8.0 compat | MySQL 8.0+ / InnoDB |

---

## 2. INCLUDED APPLICATION CODE INVENTORY & INTEGRITY CHECKSUMS

The release package consists strictly of 13 modified files and 2 newly introduced application files, plus 1 regression test suite:

| Relative File Path | Action | Type | SHA-256 Checksum (Prefix) | Primary Technical Purpose |
| :--- | :---: | :---: | :--- | :--- |
| `app/Console/Commands/GenerateSitemap.php` | Modified | Backend | `0808C3F1A5711F12` | Automates disk synchronization of `sitemap.xml` and `robots.txt` |
| `app/Http/Controllers/Public/OfferLetterVerificationController.php` | Modified | Backend | `1DB5C5D4D2024864` | Isolates public HTML verification; prevents PDF streaming |
| `app/Http/Controllers/Public/SeoController.php` | **NEW** | Backend | `F9555C14487943BB` | Generates dynamic robots.txt and sitemap (70 URLs, 50 cert cap) |
| `app/Http/Controllers/Student/InternshipController.php` | Modified | Backend | `334366887A30EC11` | Returns 404 for draft programs; preserves student coursework access |
| `app/Http/Middleware/CanonicalHostMiddleware.php` | **NEW** | Backend | `0584D761E4F4B4F5` | Enforces 301 permanent redirect from `www.` to apex domain |
| `app/Models/Certificate.php` | Modified | Backend | `7EDA552BC10690E1` | Dynamic `credential_url` accessor bound to canonical host |
| `app/Models/Internship.php` | Modified | Backend | `F5447203E4C0C8F2` | Dynamic pricing accessor using `enrollment_fee` and `currency` |
| `app/Providers/AppServiceProvider.php` | Modified | Backend | `9106F5236BEF02B8` | Registers certificate verification rate limiter (`120/min`) |
| `bootstrap/app.php` | Modified | Backend | `E97265515C016E62` | Mounts `CanonicalHostMiddleware` and `SecurityHeaders` |
| `public/robots.txt` | Modified | Asset | `A5DE0F71A382DBEF` | Standard crawler directives; references canonical sitemap |
| `public/sitemap.xml` | Modified | Asset | `10FBCB03D7D946F7` | Pre-rendered sitemap containing 70 canonical URLs |
| `resources/js/app.tsx` | Modified | Frontend | `632244BBC5D5682D` | Sets client-side page title template: `InternProven` |
| `resources/views/app.blade.php` | Modified | Blade | `0CD1E22137E5CDE7` | Safe JSON-LD `@context` generation; canonical tag logic |
| `resources/views/resumes/templates/modern.blade.php` | Modified | Blade | `B8136DD2DA4DF21E` | Null-safe operators (`??`) preventing runtime 500 errors |
| `routes/web.php` | Modified | Routing | `9015E5D7D08582F3` | Disallows draft catalog access; routes `/sitemap.xml` & `/robots.txt` |
| `tests/test_seo_automation.php` | **NEW** | Test | `A7D2C598F10298B3` | Automated 74-assertion Phase 1 regression harness |

---

## 3. FRONTEND BUILD PHYSICAL ASSET AUDIT

The frontend build artifact in `public/build/` was compiled cleanly in **9.11 seconds** with zero errors.

- **Vite Manifest:** Verified at `public/build/manifest.json`.
- **Referenced Assets Count:** **79 assets** (JavaScript bundles, CSS stylesheets, and icon chunks).
- **Physical Verification:** 100% of the 79 manifest entries were tested via `scratch/test_backup_restore_simulation.php` and confirmed present on disk with non-zero file sizes.

---

## 4. STRICT EXCLUSION MANIFEST (ZERO SECRETS LEAKAGE)

The following directories, credentials, and local runtime artifacts are strictly **EXCLUDED** from the release package:

1. **Environment & Secrets:**
   - `.env`, `.env.local`, `.env.backup`, `.env.production`
   - Any private keys (`*.key`, `*.pem`)
   - Google Service Account JSON files
2. **Local Databases & Dumps:**
   - `*.sql`, `*.sql.gz`
   - `scratch/` directory dumps and simulations
3. **Application Logs & Runtime Caches:**
   - `storage/logs/*`
   - `storage/framework/cache/*`
   - `storage/framework/sessions/*`
   - `storage/framework/views/*`
4. **Confidential Student Uploads & Deliverables:**
   - `storage/app/private/*` (preserves real student submissions and offer letters)
   - `storage/app/public/*`
5. **Development & Testing Dependencies:**
   - `node_modules/`
   - Temporary test scripts (`tests/test_*.php` except committed harnesses)
   - Git repository metadata (`.git/`)
