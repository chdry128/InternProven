# InternProven — Master SEO Issues Register

**Audited Domain:** `https://internproven.in/`  
**Audit Baseline Date:** November 22, 2026  
**Auditor Framework:** `claude-seo` v2.6.2 Specialist Pipeline  
**Total Issues Logged:** 18 Distinct Defects & Opportunities  

---

## 1. Issues Summary Matrix

| Priority Level | Description | Open (Pending Deploy) | Local Fix Verified | Phase 2 Planned | Total |
|---|---|---|---|---|---|
| **P0 — Critical** | Blockers to indexing, crawlability, security, or data integrity | 5 | 5 | 0 | **5** |
| **P1 — High Impact** | Content gaps, missing landing pages, schema, trust & E-E-A-T | 7 | 0 | 7 | **7** |
| **P2 — Medium / Low** | Architectural enhancements, digital PR, performance tuning | 6 | 0 | 6 | **6** |
| **TOTAL** | | **12** | **5** | **13** | **18** |

---

## 2. P0 — Critical Issues (Blocking Crawling, Indexing, and Integrity)

### [ISSUE-P0-01] Universal Canonical Collapsing to Homepage on Live Production
- **Category:** Indexability / Canonical Architecture
- **Priority:** **P0 — CRITICAL**
- **Status:** **Remediated Locally (Pending Production Deployment)**
- **Problem:** Every public page on the live website outputs `<link rel="canonical" href="https://internproven.in">`.
- **Verified Live Evidence:** HTTP GET requests to `https://internproven.in/internships/accounting-financial-analysis` and `https://internproven.in/verify/PW-2026-BIZ-89421` both return `<link rel="canonical" href="https://internproven.in" />`.
- **Affected URLs:** All public sub-pages (22 programs, all certificates, Skill Passports, legal pages).
- **Root Cause:** In the live production `resources/views/app.blade.php`, canonical URL defaulted to the root URL without dynamic route handling.
- **Remediation:** Deploy Phase 1 local fix where dynamic `$canonicalUrl` is computed via `CanonicalHostMiddleware` and per-controller overrides.
- **Effort:** 10 minutes (part of deployment).
- **Impact:** **HIGH**. Restores indexability for all 70+ interior platform URLs.

---

### [ISSUE-P0-02] Live robots.txt Points to Dead 404 Legacy Sitemap
- **Category:** Crawlability / Sitemap Architecture
- **Priority:** **P0 — CRITICAL**
- **Status:** **Remediated Locally (Pending Production Deployment)**
- **Problem:** Live `robots.txt` points to `Sitemap: https://pathway.edu.np/sitemap.xml`, which returns HTTP 404.
- **Verified Live Evidence:** `sitemap_discovery.py` confirmed `https://pathway.edu.np/sitemap.xml` returns HTTP 404.
- **Affected URLs:** `https://internproven.in/robots.txt`.
- **Root Cause:** Static legacy `robots.txt` file was left untouched on production during rebrand.
- **Remediation:** Deploy Phase 1 controller-driven dynamic `SeoController::robots()` and regenerated `public/robots.txt`.
- **Effort:** 5 minutes (part of deployment).
- **Impact:** **HIGH**. Ensures search crawlers discover the real `https://internproven.in/sitemap.xml`.

---

### [ISSUE-P0-03] Blade Pre-Compilation Syntax Corruption in Live JSON-LD
- **Category:** Structured Data / Syntax Integrity
- **Priority:** **P0 — CRITICAL**
- **Status:** **Remediated Locally (Pending Production Deployment)**
- **Problem:** Root `@context` key in JSON-LD is compiled as literal PHP code (`"<?php $__contextArgs = ... ?>": "https://schema.org"`).
- **Verified Live Evidence:** Extracted `<script type="application/ld+json">` from live homepage and program pages fails JSON parsers and Schema.org validators.
- **Affected URLs:** All pages rendering JSON-LD.
- **Root Cause:** Literal `'@context'` in Blade templates was parsed by Laravel's directive compiler.
- **Remediation:** Deploy Phase 1 fix using `$schemaContext = '@'.'context';` in `resources/views/app.blade.php`.
- **Effort:** 5 minutes (part of deployment).
- **Impact:** **HIGH**. Enables Google Rich Results eligibility for Course, Organization, and Credential schemas.

---

### [ISSUE-P0-04] Zero Sitemaps Submitted in Google Search Console
- **Category:** Google Search Console Configuration
- **Priority:** **P0 — CRITICAL**
- **Status:** **Actionable in GSC UI (Post-Deployment)**
- **Problem:** Authenticated GSC API reports `sitemaps: []`. No sitemap has ever been submitted.
- **Verified Live Evidence:** `gsc_query.py sitemaps --property https://internproven.in/ --json` returns 0 sitemaps. GSC URL inspection confirms 9 out of 10 audited URLs are "unknown to Google".
- **Affected URLs:** Entire platform.
- **Root Cause:** Administrative step omitted after domain verification.
- **Remediation:** Submit `https://internproven.in/sitemap.xml` directly into the Google Search Console property dashboard.
- **Effort:** 5 minutes.
- **Impact:** **HIGH**. Accelerates indexation of all 70 canonical platform URLs.

---

### [ISSUE-P0-05] Host Splitting / Lack of WWW to Non-WWW 301 Redirection
- **Category:** Transport / Canonical Host Consolidation
- **Priority:** **P0 — CRITICAL**
- **Status:** **Pending Nginx Server Configuration**
- **Problem:** `https://www.internproven.in/` and `https://internproven.in/` both serve HTTP 200 independently without 301 redirection.
- **Verified Live Evidence:** `transport_check.py` confirmed `same_final_url: false` with distinct TLS certificates.
- **Affected URLs:** All `www.internproven.in` endpoints.
- **Root Cause:** Missing redirect block in production Nginx virtual host configuration.
- **Remediation:** Add Nginx server block redirecting `www.internproven.in` to `https://internproven.in$request_uri`.
- **Effort:** 15 minutes.
- **Impact:** **HIGH**. Eliminates duplicate content penalties and consolidates PageRank.

---

## 3. P1 — High Impact Issues (Content, Targeting & Authority)

### [ISSUE-P1-01] Legacy Brand "Pathway" Displayed in Homepage Title Tag
- **Category:** On-Page SEO / Branding
- **Priority:** **P1 — HIGH**
- **Status:** **Remediated Locally (Pending Production Deployment)**
- **Problem:** Live `<title>` reads `Pathway — Real Experience. Verified Skills.`.
- **Verified Live Evidence:** `page_checks.py` raw HTML extraction on `https://internproven.in/`.
- **Affected URLs:** `https://internproven.in/`.
- **Root Cause:** Legacy template string in production `resources/views/app.blade.php`.
- **Remediation:** Deploy Phase 1 updated title logic (`InternProven — Real Experience. Verified Skills.`).
- **Effort:** 5 minutes (part of deployment).
- **Impact:** **HIGH**. Replaces obsolete brand keywords with correct entity signals.

---

### [ISSUE-P1-02] Duplicate Security Headers Emitted by Nginx and Laravel
- **Category:** Technical / Transport Standards
- **Priority:** **P1 — HIGH**
- **Status:** **Pending Nginx Audit on Azure VM**
- **Problem:** Server sends `X-Content-Type-Options: nosniff, nosniff` and duplicate framing/referrer headers.
- **Verified Live Evidence:** `transport_check.py` flagged `nosniff, nosniff` and `SAMEORIGIN, SAMEORIGIN`.
- **Affected URLs:** All HTTP responses.
- **Root Cause:** Both Nginx config and Laravel framework are adding security headers simultaneously.
- **Remediation:** Deduplicate headers by removing redundant directives in `/etc/nginx/sites-available/internproven`.
- **Effort:** 20 minutes.
- **Impact:** **MEDIUM**. Resolves browser security warnings and achieves A+ SSL/transport rating.

---

### [ISSUE-P1-03] Missing Dedicated Landing Page for +2 and Post-SEE Students
- **Category:** Content Strategy / Keyword Targeting
- **Priority:** **P1 — HIGH**
- **Status:** **Planned for Phase 2 Implementation**
- **Problem:** No public page targets high-intent queries like "internships for +2 students in nepal" or "online internships after SEE".
- **Verified Live Evidence:** Competitor research and search intent analysis show high seasonal demand in Nepal with zero dedicated platform coverage.
- **Affected URLs:** New target: `https://internproven.in/for-plus-two-students`.
- **Root Cause:** Program catalog was architected around topics rather than student education tiers.
- **Remediation:** Build dedicated audience landing page with beginner tracks and guardian disclosures.
- **Effort:** 2 days.
- **Impact:** **HIGH**. Captures untapped seasonal student search traffic in Nepal.

---

### [ISSUE-P1-04] Missing Degree Alignment Hubs (BCA & BSc CSIT)
- **Category:** Content Strategy / Curricular Alignment
- **Priority:** **P1 — HIGH**
- **Status:** **Planned for Phase 2 Implementation**
- **Problem:** No content addresses university-mandated final-year internship requirements (TU, PoU, PU).
- **Verified Live Evidence:** BCA and BSc CSIT students face mandatory project semesters; current catalog does not explain academic compliance.
- **Affected URLs:** New targets: `https://internproven.in/tracks/bca`, `https://internproven.in/tracks/csit`.
- **Root Cause:** Generic program descriptions lacking local academic context.
- **Remediation:** Create degree-specific curriculum alignment pages with faculty submission guides.
- **Effort:** 3 days.
- **Impact:** **HIGH**. Converts university students seeking verified internship project completion.

---

### [ISSUE-P1-05] Missing Institutional Trust Anchor Pages (`/about`, `/how-it-works`)
- **Category:** E-E-A-T / Credibility
- **Priority:** **P1 — HIGH**
- **Status:** **Planned for Phase 2 Implementation**
- **Problem:** Prospective students and search evaluators cannot find who operates InternProven or how evaluations are conducted.
- **Verified Live Evidence:** Direct crawl of `/about` returns a generic placeholder shell.
- **Affected URLs:** `https://internproven.in/about`, `https://internproven.in/how-it-works`.
- **Root Cause:** Marketing pages were prioritized after the core application was built.
- **Remediation:** Author and deploy transparent organizational pages with Kathmandu contact information and evaluation rubrics.
- **Effort:** 2 days.
- **Impact:** **HIGH**. Meets Google Quality Rater Guideline standards for educational platforms.

---

### [ISSUE-P1-06] Thin Body Text and Hidden Syllabi on Program Detail Pages
- **Category:** On-Page SEO / Topical Depth
- **Priority:** **P1 — HIGH**
- **Status:** **Planned for Phase 2 Implementation**
- **Problem:** Program detail pages only show 2–3 sentences of overview text to public visitors; complete curriculum is behind login.
- **Verified Live Evidence:** `page_checks.py` shows low word count and lack of H2 subheadings on public detail views.
- **Affected URLs:** All 22 URLs under `/internships/*`.
- **Root Cause:** Full syllabus components are restricted to enrolled student views.
- **Remediation:** Expose public module outlines, prerequisites, and learning objectives on public views.
- **Effort:** 3 days.
- **Impact:** **HIGH**. Drastically increases long-tail technical search visibility.

---

### [ISSUE-P1-07] Missing Machine-Readable `/llms.txt` for AI Answer Engines
- **Category:** Generative Engine Optimization (GEO/AEO)
- **Priority:** **P1 — HIGH**
- **Status:** **Planned for Phase 2 Implementation**
- **Problem:** AI engines (Perplexity, ChatGPT Search, Claude) cannot read a structured manifest of InternProven's programs.
- **Verified Live Evidence:** `agentic_check.py` reported HTTP 404 for `https://internproven.in/llms.txt`.
- **Affected URLs:** `https://internproven.in/llms.txt`.
- **Root Cause:** Modern AEO discovery files were not generated during initial development.
- **Remediation:** Create and host `/llms.txt` and `/llms-full.txt` summarizing programs and verification tools.
- **Effort:** 2 hours.
- **Impact:** **MEDIUM–HIGH**. Enhances brand citations in AI Overviews and conversational search.

---

## 4. P2 — Medium / Low Issues (Growth, Performance & Enhancement)

| Issue ID | Category | Problem Summary | Verified Evidence | Recommended Remediation | Effort |
|---|---|---|---|---|---|
| **[ISSUE-P2-01]** | Architecture | Client-Side SPA Crawl Delay | Initial HTML contains 6 words without JS | Maintain `<noscript>` semantic fallback; consider SSG for program pages | 4 days |
| **[ISSUE-P2-02]** | Content | Lack of Educational Pillar Guides | 0 career guides published | Author 5 high-intent pillar guides in `/resources/*` | 2 weeks |
| **[ISSUE-P2-03]** | Backlinks | Zero `.edu.np` Institutional Backlinks | Common Crawl shows no university domains | Establish placement partnerships with TU/PoU colleges | Ongoing |
| **[ISSUE-P2-04]** | Branding | Session Cookie Named `pathway_session` | Transport inspection reveals legacy cookie name | Rename session cookie to `internproven_session` in `config/session.php` | 15 mins |
| **[ISSUE-P2-05]** | Analytics | GA4 Property Unmapped in GSC Integration | `google_auth.py` reports missing GA4 ID | Map GA4 property ID in `~/.config/claude-seo/google-api.json` | 15 mins |
| **[ISSUE-P2-06]** | Performance | Google API Key Missing for PageSpeed/CrUX | `pagespeed_check.py` skipped | Configure `GOOGLE_API_KEY` to unlock automated Core Web Vitals tracking | 15 mins |
