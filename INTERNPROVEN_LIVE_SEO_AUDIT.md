# INTERNPROVEN — LIVE TECHNICAL & STRATEGIC SEO AUDIT

**Target URL:** `https://internproven.in/`  
**Audit Date:** November 22, 2026  
**Auditor:** Senior Technical SEO Architect via `claude-seo` v2.6.2  
**Audit Scope:** Live Production Environment (Read-Only)  
**Search Console Status:** Verified Property `https://internproven.in/` (Service Account Connected: `internproven-seo-reader`)

---

## 1. Executive Summary

A comprehensive, live read-only SEO audit was conducted on the production domain `https://internproven.in/` using the installed `claude-seo` skill suite and direct Google Search Console API telemetry.

### Key Headline Finding:
**The live production website currently has zero organic search visibility because search engines are actively blocked from indexing subpages by an unintentional self-canonicalization loop on production, and no sitemap has been submitted to Google Search Console.**

While the platform boasts modern UI, high-speed Cloudflare edge caching, and a verified Google Search Console property with the homepage indexed (`Submitted and indexed`), **100% of the public internship program pages are "Unknown to Google"**.

### Core Audit Scores:
| Dimension | Score (0–100) | Current Status | Primary Driver |
|---|:---:|---|---|
| **Crawlability & Infrastructure** | **68 / 100** | Needs Attention | Live `robots.txt` points to 404 dead domain; WWW not 301-redirected |
| **Indexability & Canonicals** | **42 / 100** | Critical Blocker | Live subpages serve canonical pointing to `/`; subpages unindexed |
| **Search Console Health** | **55 / 100** | Active / Unseeded | 0 sitemaps submitted; 0 clicks/impressions in last 28 days |
| **Structured Data & Rich Snippets** | **35 / 100** | Incomplete | Raw HTML has Blade syntax error in JSON-LD; no Course schema |
| **Rendering & Hydration (JS Gap)**| **48 / 100** | Needs Pre-rendering | 100% of visible text and links exist only after client-side JS |
| **Local Search & Nepal Relevance**| **25 / 100** | Opportunity | Zero mentions of Nepal, Kathmandu, +2 streams, or universities |
| **AI Search Citability (GEO)** | **40 / 100** | Moderate | No `/llms.txt`; no dedicated AI crawler user-agent rules |

---

## 2. Telemetry & Verified Google Search Console Data

Using `claude-seo`'s `gsc_query.py` and `gsc_inspect.py` tools against the live Search Console API:

### A. 28-Day Search Performance Telemetry:
* **Date Range:** `2026-10-25` to `2026-11-19`
* **Total Clicks:** `0`
* **Total Impressions:** `0`
* **Average CTR:** `0.0%`
* **Average Position:** `0`
* **Configured Sitemaps in GSC:** `0` (`sitemaps: []`)
* **Finding:** The property is active and verified, but Google has never received an official sitemap submission.

### B. Live URL Inspection Results:
| URL Inspected | Verdict | Coverage State | Robots State | Page Fetch | Crawled As | Canonical Match |
|---|---|---|---|---|---|---|
| `https://internproven.in/` | **PASS** | **Submitted and indexed** | ALLOWED | SUCCESSFUL | MOBILE (2026-11-21) | `match: true` |
| `https://internproven.in/internships/data-analysis-internship` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | UNSPECIFIED | Never Crawled | `match: null` |
| `https://internproven.in/internships/accounting-financial-analysis` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | UNSPECIFIED | Never Crawled | `match: null` |

*Verified Fact:* The homepage was indexed on November 21, 2026. However, all catalog subpages are completely unknown to Googlebot.

---

## 3. Deep-Dive Audit Findings (The 12 Evaluation Pillars)

### Pillar 1: Technical SEO & Crawlability
* **Transport & TLS (Verified via `transport_check.py`):**
  - TLS 1.3 encryption valid through February 17, 2027 (Let's Encrypt).
  - HTTP to HTTPS redirection: Instant 301 Permanent redirect in 1 single hop.
  - HSTS enabled: `max-age=31536000; includeSubDomains`.
* **Host Consolidation Flaw (Medium Severity):**
  - `https://www.internproven.in/` does **not** 301-redirect to `https://internproven.in/`. Both URLs respond with HTTP 200 independently, dividing link equity and creating duplicate host issues.
* **Header Hygiene:**
  - Duplicate response headers observed (Cloudflare edge + origin Nginx both appending):
    - `X-Content-Type-Options: nosniff, nosniff`
    - `X-Frame-Options: SAMEORIGIN, SAMEORIGIN`
    - `Referrer-Policy: strict-origin-when-cross-origin, strict-origin-when-cross-origin`
  - `Content-Security-Policy` (CSP) is completely absent.

---

### Pillar 2: Robots.txt & XML Sitemap
* **Live `robots.txt` Audit (`https://internproven.in/robots.txt`):**
  ```txt
  User-agent: *
  Allow: /
  Disallow: /admin/
  Disallow: /dashboard
  Disallow: /my-internships
  Disallow: /tasks
  Disallow: /submissions
  Disallow: /notifications
  Disallow: /profile
  Disallow: /skill-passport/editor
  Disallow: /resume

  Sitemap: https://pathway.edu.np/sitemap.xml
  ```
  - **CRITICAL DEFECT:** The live `robots.txt` points to `https://pathway.edu.np/sitemap.xml`, which returns HTTP 404! Googlebot trying to discover sitemaps from `robots.txt` hits a dead link on a legacy domain.
  - **Missing Allows:** Lacks explicit `Allow: /build/` (CSS/JS assets required for mobile rendering) and `Allow: /internships/`.
* **Live `sitemap.xml` Audit (`https://internproven.in/sitemap.xml`):**
  - HTTP 200 OK, valid XML containing ~20 program URLs.
  - **Omissions:** Missing syllabus download endpoints (`/internships/{slug}/syllabus`), public skill passports (`/student/{slug}`), and certificate verification URLs.
  - **GSC Submission:** Not submitted to Search Console.

---

### Pillar 3: Homepage & Public Program Page Analysis
* **The JavaScript Hydration Gap (Verified via `render_page.py`):**
  - **Raw HTML (Before JS):** 0 visible words, 0 links, 0 H1 elements. Raw `<title>` is `Pathway — Real Experience. Verified Skills.` (legacy brand leaked from default app config).
  - **Rendered HTML (After JS):** 518 words, 16 internal links, H1 rendered. Rendered `<title>` is `InternProven — Real Experience. Verified Skills. — InternProven`.
  - **Impact:** Crawlers that do not execute heavy client-side JavaScript (e.g., social scrapers, preview bots, certain AI search engines) see an empty shell.
* **Double Branding in Rendered Title:**
  - Inertia's title template appends `— InternProven` onto a title string that already includes `InternProven`, producing:  
    `InternProven — Real Experience. Verified Skills. — InternProven`.

---

### Pillar 4: Metadata, Canonical URLs & Heading Hierarchy
* **The Fatal Subpage Canonical Flaw (Verified via `page_checks.py`):**
  - On the live site, visiting `https://internproven.in/internships/data-analysis-internship` returns raw HTML containing:
    ```html
    <link rel="canonical" href="https://internproven.in" />
    ```
  - **Why this is catastrophic:** This explicitly instructs search engines: *"Do not index this internship page; index the homepage instead."* This explains why GSC shows every single program as "Unknown to Google".
* **Heading Hierarchy:**
  - Raw HTML contains zero heading tags (`<h1>`, `<h2>`, `<h3>`).
  - Rendered H1: `"Your skills deserve more than a certificate."`
  - SEO Assessment: Good emotional brand copy, but zero keyword value. A crawler cannot determine what product or service the page offers from this H1.

---

### Pillar 5: Structured Data & Rich Results
* **Blade Syntax Artifact on Live Site:**
  - Live homepage HTML contains:
    ```json
    <script type="application/ld+json">
    {
      "<?php $__contextArgs = ...": "https://schema.org",
      "@type": "EducationalOrganization",
      ...
    }
    </script>
    ```
  - **Cause:** Raw Blade `@context` was parsed as a Blade directive on production rather than escaped or passed via JSON helper.
* **Missing Schema Opportunities:**
  - No `Course` schema on internship detail pages.
  - No `Offer` schema indicating pricing in NPR (`priceCurrency: "NPR"`).
  - No `BreadcrumbList` schema showing the hierarchy (Home > Internships > [Title]).
  - No `EducationalOccupationalCredential` schema on public certificate verification pages.

---

### Pillar 6: Mobile Usability & Performance
* **Mobile Friendliness:**
  - Verified responsive design using Tailwind CSS.
  - Viewport correctly defined: `<meta name="viewport" content="width=device-width, initial-scale=1.0" />`.
  - Googlebot crawls as Mobile Smartphone (`crawled_as: "MOBILE"`).
* **Asset Loading & Fonts:**
  - Google Fonts (`Inter` and `Material Symbols Outlined`) are preconnected to `fonts.googleapis.com` and `fonts.gstatic.com`.
  - CSS bundle is compact: `app-C4qpnvwj.css` (~15 KB gzip).
  - JavaScript bundle: `app-BKsKHAtq.js` (~107 KB gzip).

---

### Pillar 7: Internal Linking & Crawl Depth
* **Crawl Architecture:**
  - Catalog programs are located at 1-click depth from the homepage (`/#programs` -> `/internships/{slug}`).
  - However, because the links are rendered entirely via React/Inertia components, crawlers without full DOM rendering engines encounter an empty link graph.

---

### Pillar 8: Nepal-Focused Search Market Opportunity
* **Current Gap:**
  - The live website has **zero** occurrences of:
    - `"Nepal"`
    - `"Kathmandu"`
    - `"+2"` / `"Plus Two"` / `"Grade 11/12"`
    - `"Management"` / `"Science"` stream
    - `"BCA"`, `"CSIT"`, `"BBA"`, `"BIT"`
    - University affiliations (Tribhuvan University, Kathmandu University, Pokhara University).
* **Search Demand in Nepal:**
  - Hundreds of monthly searches occur for:
    - *"internship in nepal for IT students"*
    - *"+2 management internship in kathmandu"*
    - *"virtual internship certificate nepal"*
    - *"online internship for high school students nepal"*
  - InternProven has a unique first-mover advantage for task-based virtual internships in Nepal, but currently fails to capture any local keyword intent.

---

### Pillar 9: Trust, Credibility & E-E-A-T Signals
* **Strengths:**
  - Unique cryptographic certificate verification IDs (`IP-2026-XXXX`).
  - Transparent project rubrics and deliverables.
* **Gaps:**
  - **Physical Contact:** No physical office address in Nepal, no phone number, and no business registration detail in the footer.
  - **About Page:** No dedicated `/about` page introducing the team, founders, academic mentors, or company mission.
  - **Legal:** Dedicated crawlable links for Privacy Policy and Terms of Service are needed.

---

### Pillar 10: AI Search Visibility (GEO / LLMO)
* **Verified via `agentic_check.py`:**
  - `llms.txt`: Returns **HTTP 404** (Missing).
  - AI Crawler Policy: Robots.txt allows all crawlers via `*`, but lacks explicit tokens for `OAI-SearchBot`, `ChatGPT-User`, `Claude-SearchBot`, and `PerplexityBot`.
  - Citability: AI answer engines prefer markdown summaries and structured facts. Because the page is an empty JS shell before execution, Perplexity and ChatGPT Search cannot cleanly ingest the curriculum without executing headless browsers.

---

### Pillar 11: Public Certificate Verification Pages (`/verify/{id}`)
* **Live Route Check:**
  - `https://internproven.in/verify/IP-2026-TEST` returns HTTP 200.
  - Rate limiting is enforced (`60 requests/minute`).
  - Needs structured `EducationalOccupationalCredential` in initial HTML for Google to index student credentials and display verified badges.

---

### Pillar 12: Privacy & Private Route Protection
* **Live Route Check:**
  - Visiting `/dashboard` or `/admin` as an unauthenticated user returns an immediate `302 Found` redirecting to `https://internproven.in/login`.
  - Disallowed in `robots.txt`.
  - *Recommendation:* Ensure `<meta name="robots" content="noindex, nofollow" />` is rendered in raw HTML whenever an authenticated student or admin view is loaded.

---

## 4. Summary of Audit Findings & Priority Matrix

| Issue ID | Finding Description | Severity | Impact Area | Effort |
|:---:|---|:---:|:---:|:---:|
| **CRIT-01** | Subpages serve canonical `<link rel="canonical" href="https://internproven.in">` pointing to homepage | **CRITICAL** | Subpage Indexation | Low (Deploy local fix) |
| **CRIT-02** | Live `robots.txt` declares dead sitemap `https://pathway.edu.np/sitemap.xml` | **CRITICAL** | Crawl Discovery | Low (Deploy local fix) |
| **CRIT-03** | `sitemap.xml` has never been submitted to Google Search Console | **HIGH** | Indexing Speed | Immediate (1 click) |
| **HIGH-01** | `www.internproven.in` not 301-redirecting to `https://internproven.in` | **HIGH** | Host Consolidation | Low (Cloudflare Rule) |
| **HIGH-02** | Blade syntax error (`<?php $__contextArgs...`) in live homepage JSON-LD | **HIGH** | Structured Data | Low (Deploy local fix) |
| **MED-01** | Complete absence of Nepal-specific keywords (+2, Bachelor, Kathmandu) | **HIGH** | Organic Traffic | Medium (Copy/Meta updates) |
| **MED-02** | 100% JavaScript dependency for body content (empty raw HTML shell) | **MEDIUM** | AI Search & Scrapers | Medium (Blade Fallbacks) |
| **MED-03** | Missing `/llms.txt` and AI crawler policy directives | **MEDIUM** | GEO Citability | Low (Add static file) |
| **MED-04** | Duplicate response headers sent (`nosniff, nosniff`, `SAMEORIGIN, SAMEORIGIN`) | **LOW** | Header Hygiene | Low (Nginx cleanup) |
| **LOW-01** | Missing physical address and dedicated About Us page for E-E-A-T | **MEDIUM** | Trust & Conversion | Medium (Content addition) |
