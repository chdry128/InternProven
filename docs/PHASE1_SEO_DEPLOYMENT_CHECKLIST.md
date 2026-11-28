# InternProven — Phase 1 SEO Deployment Checklist

**Target Production Domain:** `https://internproven.in/`  
**Target Infrastructure:** Azure VM (Ubuntu / Nginx / PHP-FPM / MySQL) + Cloudflare Edge CDN + Google Search Console  
**Prerequisites:** All local tests passing (74/74 SEO automation + 54/54 release gate) and front-end bundle compiled cleanly.

> [!IMPORTANT]
> This checklist is for production deployment. Follow every step in sequential order. Do not skip verification commands.

---

## Stage 1: Pre-Deployment Verification

Before connecting to the server, ensure your local Git branch is committed and pushed to your remote repository:

```bash
# 1. Verify local status is clean
git status

# 2. Add modified files
git add app/Console/Commands/GenerateSitemap.php \
        app/Http/Controllers/Public/OfferLetterVerificationController.php \
        app/Http/Controllers/Public/SeoController.php \
        app/Http/Controllers/Student/InternshipController.php \
        app/Http/Middleware/CanonicalHostMiddleware.php \
        app/Models/Certificate.php \
        app/Models/Internship.php \
        app/Providers/AppServiceProvider.php \
        bootstrap/app.php \
        public/robots.txt \
        public/sitemap.xml \
        resources/js/app.tsx \
        resources/views/app.blade.php \
        routes/web.php

# 3. Commit changes
git commit -m "feat(seo): complete Phase 1 critical technical SEO repairs"

# 4. Push to remote
git push origin <your-deploy-branch>
```

---

## Stage 2: Production Server Deployment (Azure VM)

SSH into the Azure production virtual machine:

```bash
ssh <user>@<production-vm-ip>
cd /var/www/internproven # or your production document root
```

### 1. Enable Maintenance Mode (Optional / Recommended for safety)
```bash
php artisan down --secret="internproven-seo-deploy-2026"
```

### 2. Pull Latest Code
```bash
git fetch origin
git pull origin <your-deploy-branch>
```

### 3. Update Dependencies & Optimize Laravel
```bash
composer install --no-dev --optimize-autoloader
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. Regenerate Sitemap & Robots on Production
```bash
php artisan sitemap:generate
```
*Verify that `public/robots.txt` and `public/sitemap.xml` are updated and have proper permissions (`chmod 644 public/robots.txt public/sitemap.xml`).*

### 5. Build Front-End Production Assets
```bash
npm ci # or npm install if lockfile matches
npm run build
```

### 6. Disable Maintenance Mode
```bash
php artisan up
```

---

## Stage 3: Web Server / Nginx Configuration & Header Review

Ensure Nginx does not duplicate headers already set by Laravel or Cloudflare.

### 1. Inspect Nginx Site Configuration
Check `/etc/nginx/sites-available/internproven` (or equivalent):

```bash
sudo nano /etc/nginx/sites-available/internproven
```

### 2. Review Security Headers
Look for lines like:
```nginx
add_header X-Frame-Options "SAMEORIGIN";
add_header X-Content-Type-Options "nosniff";
```

> [!NOTE]
> If both Nginx and Laravel send `X-Content-Type-Options: nosniff`, browsers receive duplicate headers (`nosniff, nosniff`).
> If duplicate headers are observed during curl checks:
> 1. Remove or comment out the duplicate `add_header` lines in Nginx.
> 2. Test configuration: `sudo nginx -t`
> 3. Reload Nginx: `sudo systemctl reload nginx`

---

## Stage 4: Cloudflare Edge CDN Configuration

### 1. Configure WWW -> Non-WWW 301 Redirect Rule
While Laravel's `CanonicalHostMiddleware` will catch and 301 redirect any `www.` requests reaching the origin, redirecting at Cloudflare Edge saves server resources and provides sub-millisecond 301 responses.

1. Log in to the Cloudflare Dashboard.
2. Select the **`internproven.in`** domain.
3. Navigate to **Rules** > **Redirect Rules** (or **Page Rules**).
4. Click **Create Rule**:
   - **Rule Name:** `Redirect WWW to Apex (internproven.in)`
   - **Incoming Request Matching:**
     - Field: `Hostname`
     - Operator: `equals`
     - Value: `www.internproven.in`
   - **Then... (URL Redirect):**
     - Type: `Dynamic`
     - Target URL Expression: `concat("https://internproven.in", http.request.uri.path)` (or preserve query string: `concat("https://internproven.in", http.request.uri.path, (http.request.uri.query ne "" ? concat("?", http.request.uri.query) : ""))`)
     - Status Code: `301 - Moved Permanently`
     - Preserve Query String: **Enabled**
5. Click **Deploy**.

### 2. Purge Cloudflare Edge Cache
Ensure old cached responses for robots, sitemap, and homepage HTML are cleared immediately:
1. Navigate to **Caching** > **Configuration**.
2. Under **Purge Cache**, select **Custom Purge**.
3. Enter the following URLs:
   - `https://internproven.in/robots.txt`
   - `https://internproven.in/sitemap.xml`
   - `https://internproven.in/`
   - `https://www.internproven.in/`
4. Click **Purge**.

---

## Stage 5: Live Production Verification Commands

Run these verification commands from your local machine or any external terminal to confirm live behavior:

### 1. Verify robots.txt
```bash
curl -ILs https://internproven.in/robots.txt
```
**Expected Results:**
- HTTP status: `200 OK`
- `Content-Type: text/plain`
- Contains: `User-agent: *`
- Contains: `Disallow: /verify-offer/`
- Contains: `Allow: /build/`
- Contains: `Sitemap: https://internproven.in/sitemap.xml`
- Does NOT contain: `pathway.edu.np`

### 2. Verify sitemap.xml
```bash
curl -ILs https://internproven.in/sitemap.xml | head -n 30
```
**Expected Results:**
- HTTP status: `200 OK`
- `Content-Type: application/xml`
- Valid XML structure with `https://internproven.in/`
- Does NOT contain: `pathway.edu.np` or `localhost`

### 3. Verify Homepage Canonical & Metadata
```bash
curl -s https://internproven.in/ | grep -E '(rel="canonical"|name="robots"|<title>)'
```
**Expected Results:**
- Canonical: `<link rel="canonical" href="https://internproven.in/">` (Only 1 tag)
- Robots: `<meta name="robots" content="index, follow" ...>`
- Title: Single `— InternProven` brand suffix (no double branding)

### 4. Verify Internship Canonical Uniqueness
```bash
curl -s https://internproven.in/internships/accounting-financial-analysis | grep 'rel="canonical"'
curl -s https://internproven.in/internships/business-market-research | grep 'rel="canonical"'
```
**Expected Results:**
- Each program outputs its own distinct canonical URL.
- Neither points to `https://internproven.in/`.

### 5. Verify Query Parameter Stripping
```bash
curl -s "https://internproven.in/internships/accounting-financial-analysis?utm_source=google&ref=promo" | grep 'rel="canonical"'
```
**Expected Result:**
- `<link rel="canonical" href="https://internproven.in/internships/accounting-financial-analysis">` (query parameters completely stripped)

### 6. Verify WWW Host 301 Redirection
```bash
curl -I https://www.internproven.in/
curl -I "https://www.internproven.in/internships/web-development?ref=test"
```
**Expected Results:**
- HTTP status: `301 Moved Permanently`
- `Location: https://internproven.in/` and `Location: https://internproven.in/internships/web-development?ref=test`

### 7. Verify Private Route & Offer-Letter Index Protection
```bash
curl -s https://internproven.in/dashboard | grep -E '(name="robots"|rel="canonical")'
curl -s https://internproven.in/verify-offer/325a64a57b0a33d783798d3656bc9ad5a399c1e47d81fdd59ae537c4af2b3878 | grep -E '(name="robots"|rel="canonical")'
```
**Expected Results:**
- Robots: `<meta name="robots" content="noindex, nofollow">` on both routes.
- Canonical: Omitted / not present on both routes.

### 8. Verify Schema.org JSON-LD Root @context
```bash
curl -s https://internproven.in/ | grep -A 2 -B 2 '"@context"'
```
**Expected Result:**
- Exact match: `"@context": "https://schema.org"`.
- Zero PHP/Blade compilation artifacts (no `<?php`, `contextArgs`, etc.).

### 9. Verify Unpublished / Draft Internship 404 Status
```bash
curl -Is https://internproven.in/internships/biology-life-science-research | head -n 5
```
**Expected Result:**
- HTTP status: `HTTP/2 404` (draft programs must return 404 to public visitors).

---

## Stage 6: Google Search Console Submission

Once the live verification commands pass with 100% accuracy:

### 1. Submit Updated Sitemap
1. Open [Google Search Console](https://search.google.com/search-console).
2. Select property: `https://internproven.in/`.
3. In the left navigation, click **Sitemaps**.
4. Under "Add a new sitemap", enter: `sitemap.xml`.
5. Click **Submit**.
6. Verify status shows "Success" and that 70+ URLs are discovered.

### 2. Request Homepage Re-Indexing
1. In the top URL Inspection bar, enter: `https://internproven.in/`.
2. Press Enter to inspect the live URL.
3. Click **Test Live URL**.
4. Confirm:
   - "URL is available to Google"
   - Canonical selected by user: `https://internproven.in/`
   - Page fetch: Successful
5. Click **Request Indexing**.

---

## Rollback Plan (If Critical Issues Arise)

If any unforeseen regressions occur during deployment:
1. Revert to previous Git commit: `git reset --hard HEAD~1`.
2. Clear caches: `php artisan optimize:clear`.
3. Re-run build: `npm run build`.
4. Restore previous sitemap: `php artisan sitemap:generate`.
5. Purge Cloudflare cache.
