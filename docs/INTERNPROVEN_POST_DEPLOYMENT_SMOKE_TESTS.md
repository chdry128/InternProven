# INTERNPROVEN — POST-DEPLOYMENT SMOKE TESTS PROTOCOL

**Target Production Domain:** `https://internproven.in/`  
**Execution Context:** Production Azure VM / Live Internet Edge  
**Prerequisite:** Release deployment completed; maintenance mode deactivated (`php artisan up`).  

---

## 1. AUTOMATED EDGE CURL SMOKE TESTS

Execute these curl commands from any terminal connected to the internet:

```bash
# Test 1: Homepage Canonical & Single Security Headers
curl -sI https://internproven.in/
# Expected:
# HTTP/2 200
# x-content-type-options: nosniff (appears exactly once)
# x-frame-options: SAMEORIGIN (appears exactly once)

# Test 2: WWW to Apex 301 Permanent Redirect
curl -sI https://www.internproven.in/
# Expected:
# HTTP/2 301
# location: https://internproven.in/

# Test 3: robots.txt Cleanliness & Canonical Sitemap
curl -s https://internproven.in/robots.txt
# Expected:
# Contains: "Sitemap: https://internproven.in/sitemap.xml"
# Contains: "Disallow: /admin/"
# Contains: "Disallow: /verify-offer/"
# Does NOT contain: "pathway.edu.np"

# Test 4: sitemap.xml Delivery & Reconciled URL Count
curl -s https://internproven.in/sitemap.xml | grep -c "<loc>"
# Expected: Exactly 70

# Test 5: Published Internship Detail Self-Referencing Canonical
curl -s https://internproven.in/internships/accounting-financial-analysis | grep -o '<link rel="canonical" href="[^"]*"'
# Expected: <link rel="canonical" href="https://internproven.in/internships/accounting-financial-analysis"

# Test 6: Draft Internship Protection (Zero Indexing of Unpublished Programs)
curl -sI https://internproven.in/internships/biology-life-science-research
# Expected: HTTP/2 404

# Test 7: Public Certificate Verification Integrity
curl -sI https://internproven.in/verify/PW-2026-BIZ-89421
# Expected: HTTP/2 200

# Test 8: Offer Letter Verification Page (Noindex & HTML-Only)
curl -s https://internproven.in/verify-offer/ol_tok_test_sample | grep -E 'robots|canonical'
# Expected:
# Contains: <meta name="robots" content="noindex, nofollow">
# Canonical tag must be absent.

# Test 9: Private Document Download Protection (Zero Unauthorized Access)
curl -sI https://internproven.in/offer-letters/1/download
# Expected: HTTP/2 302 (redirecting to /login)
```

---

## 2. MANUAL FUNCTIONAL BROWSER VALIDATION CHECKLIST

Perform these interactive tests in Google Chrome or Firefox:

1. **Homepage Render & Hydration:**
   - Navigate to `https://internproven.in/`.
   - Open DevTools Console; confirm zero React hydration warnings and zero uncaught exceptions.
   - Inspect `<head>`; verify JSON-LD contains `"@context": "https://schema.org"`.
2. **Catalog & Program Details:**
   - Click **Explore Programs**; verify internship cards load with dynamic pricing.
   - Click a program detail page; confirm syllabus download button functions.
3. **Student Authentication & Portal:**
   - Log in with a verified student account.
   - Confirm `/dashboard` loads enrolled internships and accurate task completion percentages.
   - Navigate to `/offer-letters/{id}/download`; verify the PDF downloads cleanly.
4. **Task Revision Progress Test:**
   - Verify that any task marked for revision is not counted as completed in the student progress bar.
5. **Certificate Verification:**
   - Navigate to `https://internproven.in/verify/PW-2026-BIZ-89421`.
   - Verify that the certificate badge renders cleanly without exposing student phone or email.
6. **Admin Portal Security:**
   - Attempt to access `https://internproven.in/admin` while logged in as a student; verify access is denied with HTTP 403 or redirect.
   - Log in as administrator; verify program management and submission review dashboards load.
7. **Server Error Logs Check:**
   - On the Azure VM, run:
     ```bash
     tail -n 100 /var/www/internproven/storage/logs/laravel.log
     ```
   - Confirm zero unhandled `FatalThrowableError` or `PDOException` entries.
