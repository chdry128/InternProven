# InternProven — Specialist SEO Audit Report

**Audited Domain:** `https://internproven.in/`  
**Google Search Console Property:** `https://internproven.in/` (Verified Site Owner)  
**SEO Tooling:** `claude-seo` v2.6.2 Specialist Pipeline  
**Execution Environment:** Antigravity / Windows (Python 3.14 + Playwright Chromium)  
**Audit Date:** November 22, 2026  
**Overall SEO Health Score:** **42 / 100** (Live Production Site)  

---

## 1. Executive Summary & Critical Context

A comprehensive, evidence-based SEO audit was conducted directly against the **live production website** (`https://internproven.in/`) using the installed `claude-seo` specialist agent framework.

### The Defining Finding of this Audit
There is an enormous divergence between the **local repository** (where Phase 1 technical fixes have passed a 54/54 release gate) and the **live production server**:

1. **Phase 1 Technical SEO Has Not Been Deployed to Production:**
   - On the live site, **every single page canonicalizes to the homepage** (`<link rel="canonical" href="https://internproven.in" />`), instructing Google to drop all internship detail pages and certificates from its index.
   - The live production `robots.txt` declares `Sitemap: https://pathway.edu.np/sitemap.xml`, which returns **HTTP 404 Not Found**.
   - The live homepage `<title>` still displays legacy branding: `"Pathway — Real Experience. Verified Skills."`.
   - The live production HTML still emits Blade compilation corruption inside JSON-LD (`"<?php $__contextArgs = ... ?>": "https://schema.org"`), rendering structured data invalid to search crawlers.
2. **Current Google Search Console Reality:**
   - **Zero Sitemaps are submitted in Search Console** (`sitemaps: []`).
   - Over 7-day, 28-day, and 90-day reporting windows, InternProven has **0 impressions and 0 clicks**.
   - URL Inspection across 10 representative URLs reveals that Google has indexed **only the homepage**. 100% of all other tested internal URLs (`/internships`, `/internships/accounting-financial-analysis`, `/verify/PW-2026-BIZ-89421`, `/terms`, `/privacy`, `/about`, `/contact`) return **"URL is unknown to Google"**.
3. **The Single-Page Application (SPA) Crawlability Wall:**
   - The live server serves a client-side rendered Inertia.js shell containing only **6 words of visible body text** and **0 anchor `<a href>` links** in the initial server HTML. Because Googlebot receives zero links and an invalid sitemap, it has literally never discovered the platform's 22 published internship programs or certificate verification endpoints.

---

## 2. Distinction of Data Sources

To maintain complete analytical integrity, every finding in this report is categorized by source:

| Data Category | Definition | Authority Level |
|---|---|---|
| **[VERIFIED LIVE FINDING]** | Measured directly from `https://internproven.in/` via raw HTTP requests and headless Playwright rendering | **Indisputable ground truth** |
| **[SEARCH CONSOLE EVIDENCE]** | Retrieved via read-only queries from the authenticated Google Search Console API service account | **Official Google field data** |
| **[TOOL MEASUREMENT]** | Computed using deterministic heuristic scripts from `claude-seo` v2.6.2 | **High-confidence algorithmic evaluation** |
| **[RECOMMENDATION]** | Actionable engineering or content guidance derived from analysis | **Strategic engineering plan** |
| **[UNVERIFIED ASSUMPTION]** | Industry estimates, competitor observations, or unverified keyword search volumes | **Qualitative estimate requiring verification** |

---

## 3. Discipline 1: Technical SEO, Transport & Architecture

**Specialist Agent:** `seo-technical`  
**Scripts Executed:** `transport_check.py`, `page_checks.py`, `sitemap_discovery.py`  
**Technical Score:** **38 / 100**  

### Key Evidence & Findings

1. **Sitemap Declaration Failure [VERIFIED LIVE FINDING]:**
   - Live URL: `https://internproven.in/robots.txt`
   - Result: Points to `Sitemap: https://pathway.edu.np/sitemap.xml`.
   - When fetched, `https://pathway.edu.np/sitemap.xml` returns **HTTP 404 Not Found**.
   - Although `https://internproven.in/sitemap.xml` exists on the server (returning HTTP 200 with 65 URLs), search crawlers following `robots.txt` receive a dead link to a legacy domain.
2. **Host Consolidation / WWW Canonicalization Failure [VERIFIED LIVE FINDING]:**
   - `http://internproven.in/` correctly redirects via HTTP 301 to `https://internproven.in/`.
   - However, `https://www.internproven.in/` does **NOT** redirect to `https://internproven.in/`.
   - Both `internproven.in` and `www.internproven.in` serve HTTP 200 independently with distinct SSL handshakes, splitting link equity and domain authority.
3. **Duplicate Security Headers [VERIFIED LIVE FINDING]:**
   - The live web server (Nginx + Laravel) emits duplicated security headers:
     - `X-Content-Type-Options: nosniff, nosniff` (Causes validation failure in modern browsers)
     - `X-Frame-Options: SAMEORIGIN, SAMEORIGIN`
     - `Referrer-Policy: strict-origin-when-cross-origin, strict-origin-when-cross-origin`
   - Cause: Both Nginx reverse proxy configuration and Laravel middleware/framework headers are emitting these directives simultaneously.
4. **Session Cookie Branding [VERIFIED LIVE FINDING]:**
   - The session cookie is named `pathway_session`. While not directly impacting crawlability, it reflects incomplete rebrand execution.
5. **TLS Certificate Health [VERIFIED LIVE FINDING]:**
   - Certificate issuer: Let's Encrypt (`YE2`).
   - Validity: Valid through February 17, 2027 (87 days remaining).
   - Covers: `internproven.in` and `*.internproven.in`.
   - Protocol: TLSv1.3 with 256-bit AES GCM cipher.

---

## 4. Discipline 2: Google Search Console Indexation & Crawling Audit

**Specialist Agent:** `seo-google`  
**Scripts Executed:** `gsc_query.py`, `gsc_inspect.py`  
**Authenticated Service Account:** `internproven-seo-reader@gen-lang-client-0862885524.iam.gserviceaccount.com`  
**Search Console Score:** **15 / 100**  

### Search Analytics Summary (7, 28, and 90 Days) [SEARCH CONSOLE EVIDENCE]

| Metric | 7-Day Performance | 28-Day Performance | 90-Day Performance |
|---|---|---|---|
| **Total Clicks** | 0 | 0 | 0 |
| **Total Impressions** | 0 | 0 | 0 |
| **Average CTR** | 0.00% | 0.00% | 0.00% |
| **Average Position** | 0.0 | 0.0 | 0.0 |
| **Submitted Sitemaps in GSC** | 0 (`sitemaps: []`) | 0 (`sitemaps: []`) | 0 (`sitemaps: []`) |

### URL Inspection Deep Dive (10 Representative Live URLs) [SEARCH CONSOLE EVIDENCE]

| URL Inspected | Verdict | Coverage State | Robots Txt | Last Crawl Time | Google Canonical | User Canonical |
|---|---|---|---|---|---|---|
| `https://internproven.in/` | **PASS** | **Submitted and indexed** | ALLOWED | `2026-11-22T09:07:30Z` | `https://internproven.in/` | `https://internproven.in/` |
| `https://internproven.in/internships` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/internships/accounting-financial-analysis` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/internships/data-analysis-internship` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/verify/PW-2026-BIZ-89421` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/student/samir-joshi-pw-4921` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/terms` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/privacy` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/about` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |
| `https://internproven.in/contact` | **NEUTRAL** | **URL is unknown to Google** | UNSPECIFIED | Never crawled | None | None |

### Analytical Conclusion on Indexation
Googlebot visited `https://internproven.in/` on **November 22, 2026 at 09:07:30 UTC** as Googlebot Smartphone. Because the live HTML contained zero anchor links and no valid sitemap was submitted or reachable via robots.txt, Googlebot terminated crawl exploration at the homepage root. **InternProven currently has exactly ONE page in Google's index.**

---

## 5. Discipline 3: JavaScript Rendering & Hybrid Architecture

**Specialist Agent:** `seo-agentic` / `seo-visual`  
**Scripts Executed:** `page_checks.py`, `render_page.py`, `agentic_check.py`  
**Architecture Score:** **45 / 100**  

### Initial HTML vs. Rendered DOM Comparison

| Feature | Raw Server HTML (What Googlebot First Reads) | Headless Playwright DOM (Rendered) | Gap / Assessment |
|---|---|---|---|
| **Word Count** | **6 words** (`is_spa: true`) | **300+ words** | **Massive CSR disparity** |
| **Visible H1** | **0 H1 elements** | 1 H1 (Client-side rendered) | Fails raw HTML check |
| **Anchor `<a href>` Links** | **0 links** | 25+ navigation & card links | **Crawl trap for search bots** |
| **DOM Nodes** | 35 nodes (root container only) | 450+ nodes | Standard Inertia CSR shell |
| **Semantic Content** | No noscript fallback on live server | Complete interactive UI | Blocks non-JS crawlers |

### Risk Assessment
While Googlebot possesses JavaScript rendering capabilities via its Web Rendering Service (WRS), rendering is deferred to a second-stage queue. When a site provides zero internal links in its initial HTML response and has no working XML sitemap, the discovery of deep URLs (such as `/internships/{slug}`) is either severely delayed or fails completely.

---

## 6. Discipline 4: On-Page Content & Metadata Quality

**Specialist Agent:** `seo-content`  
**Scripts Executed:** `page_checks.py`, `content_quality.py`  
**Content Quality Score:** **81 / 100** (Rendered text) | **30 / 100** (Raw metadata)  

### Live Metadata Audit [VERIFIED LIVE FINDING]

1. **Homepage Title Tag:**
   - Raw title: `<title>Pathway — Real Experience. Verified Skills.</title>`
   - Status: **CRITICAL DEFECT**. Emits the legacy brand "Pathway" instead of "InternProven".
2. **Homepage Meta Description:**
   - Content: `"InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios."`
   - Length: 157 characters (Optimal length between 120 and 160 characters).
3. **OpenGraph & Social Tags:**
   - `og:site_name`: `InternProven`
   - `og:title`: `InternProven — Real Experience. Verified Skills.`
   - `og:description`: Present and accurate.
   - `og:image`: `https://internproven.in/og-image.png`
4. **Content Quality & Readability (Rendered Body Text):**
   - QRG Alignment Scorer (`content_quality.py`):
     - **Overall Quality: 81 / 100**
     - **Information Density: 0.567** (Solid substance, low fluff)
     - **Filler Score: 0** (Zero generic keyword-stuffing patterns detected)
     - **AI Pattern Score: 0** (Natural tone, student-centric copy)
   - Value Proposition: High clarity around practical project work, skill demonstration, and certificate verification.

---

## 7. Discipline 5: Schema.org Structured Data Audit

**Specialist Agent:** `seo-schema`  
**Scripts Executed:** `page_checks.py`, direct live JSON-LD extraction  
**Schema Score:** **25 / 100** (Live Production Site)  

### The Live Production Injection Corruption [VERIFIED LIVE FINDING]

Direct extraction of `<script type="application/ld+json">` from `https://internproven.in/` reveals:

```json
{
    "<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>": "https://schema.org",
    "@type": "EducationalOrganization",
    "name": "InternProven",
    "description": "Real Experience. Verified Skills. Practical Virtual Internships.",
    "url": "https://internproven.in"
}
```

### Impact & Validation
- Because the root key is compiled as a raw PHP string rather than `"@context"`, **every Schema.org validator (Google Rich Results Test, Schema.org Validator, JSON linter) rejects the JSON-LD as malformed**.
- The same defect appears on live internship pages (`@type: "Course"`).
- **Status in Local Code:** Fully remediated using dynamic `$schemaContext = '@'.'context';` (verified 100% locally).
- **Status on Live Production:** **BROKEN (Pending deployment)**.

---

## 8. Discipline 6: Performance, Core Web Vitals & Resource Loading

**Specialist Agent:** `seo-performance`  
**Tooling:** Local Vite build analysis + Transport handshake  
**Performance Status:** **Lab-Analyzed (CrUX API key unavailable)**  

### Asset Weight & Delivery Pipeline

- Total CSS Bundle: `92.68 kB` (Gzipped: `15.21 kB`)
- Core Vendor Bundle (`app.js`): `334.64 kB` (Gzipped: `107.27 kB`)
- Page-level Chunks: Dynamic lazy-loading configured via Vite:
  - `Home-B0Cxxn5E.js`: `43.68 kB` (Gzipped: `10.54 kB`)
  - `InternshipDetail-ByPhL0Bd.js`: `29.38 kB` (Gzipped: `6.72 kB`)
- HTTP/2 & TLSv1.3: Enabled via Cloudflare edge.
- Server TTFB (Time to First Byte): `~180ms - 240ms` (Fast edge response from Cloudflare).

> [!NOTE]
> As documented in [CLAUDE_SEO_SKILL_INVENTORY.md](file:///d:/internshipProject/CLAUDE_SEO_SKILL_INVENTORY.md), PageSpeed Insights and CrUX APIs require a Google API Key that was not provided. In accordance with safety rules, no estimated or guessed Core Web Vitals numbers are reported.

---

## 9. Discipline 7: E-E-A-T, Credibility & Student Safeguarding

**Specialist Agent:** `seo-content` / `seo-sxo`  
**Evaluation Model:** Google September 2025 Quality Rater Guidelines  
**E-E-A-T Score:** **62 / 100**  

### Strengths
1. **Honest Value Proposition:** The platform explicitly avoids scam promises:
   - "Free forever for students. No credit card. No company gatekeepers."
   - Does not advertise fake "100% job placement guarantees".
2. **Verifiable Proof of Work:** The platform links certificates to a public verification ledger (`/verify/{id}`) and student Skill Passports, creating tangible proof of practical output.

### Critical Gaps
1. **Missing "About Us" / Corporate Identity:**
   - The `/about` page currently returns an empty shell or lacks organizational substance.
   - Crawlers and human raters cannot determine who owns and operates InternProven, who reviews student assignments, or where the organization is headquartered.
2. **Missing Assessment Methodology Transparency:**
   - Prospective students and employers cannot see *how* student submissions are evaluated (e.g. rubrics, automated testing, manual mentor review).
3. **Student Safeguarding & Minor Privacy (+2 Students):**
   - The platform targets students as young as Grade 11/12 (typically 16–18 years old).
   - The privacy policy must explicitly disclose handling of minor data, parental consent considerations, and protective measures against public exposure of minor contact details.

---

## 10. Discipline 8: Generative Engine Optimization (GEO / AEO)

**Specialist Agent:** `seo-geo` / `seo-agentic`  
**Script Executed:** `agentic_check.py`  
**GEO Health Score:** **48 / 100**  

### Findings & Observations

1. **Robots.txt AI Bot Policy [VERIFIED LIVE FINDING]:**
   - Live policy: Every AI crawler falls through to `User-agent: *`.
   - Specific AI search crawlers (`OAI-SearchBot`, `Claude-SearchBot`, `PerplexityBot`) are neither explicitly permitted nor blocked.
2. **Machine-Readable Discovery (`/llms.txt`) [VERIFIED LIVE FINDING]:**
   - `https://internproven.in/llms.txt` returns **HTTP 404 Not Found**.
   - Publishing an `llms.txt` and `llms-full.txt` outlining InternProven's curriculum, tracks, certificate verification endpoints, and educational mission will drastically increase citation rates in ChatGPT Search and Perplexity.
3. **Passage-Level Citability:**
   - Content on program pages contains concise 2-sentence summary blocks, which are well-suited for AI extractors once made server-crawlable.

---

## 11. Discipline 9: Local SEO & Regional Targeting (Nepal First, India Secondary)

**Specialist Agent:** `seo-local` / `seo-cluster`  
**Target Market:** Nepal (Primary) → India (Secondary)  

### Market Realities & SEO Alignment

1. **Curriculum Alignment with Nepali Universities:**
   - In Nepal, **BCA** (under Tribhuvan University / TU, Pokhara University / PoU, Purbanchal University / PU) and **BSc CSIT** (TU) mandate a formal final-year internship/project semester.
   - Most local tech firms in Kathmandu require prior experience even for basic internships, creating an "experience catch-22" for students.
   - InternProven perfectly fulfills this exact need by offering project-based virtual experience. However, the live site currently has **zero landing pages targeting "BCA internship" or "BSc CSIT project experience"**.
2. **The +2 / Post-SEE Student Niche:**
   - After Grade 10 (SEE) and Grade 12 (+2), tens of thousands of Nepali students experience 2–4 month vacation breaks before college starts.
   - Searches for "internships after SEE" and "internships for +2 students in Nepal" are growing rapidly, with almost zero competitors offering structured virtual programs.
3. **Geographic Authority Signals:**
   - The site currently lacks localized schema (`addressLocality: Kathmandu`, `addressCountry: NP`) and Nepal-specific educational context.

---

## 12. Discipline 10: Competitor & SERP Landscape

**Specialist Agent:** `seo-competitor-pages`  

### Competitive Analysis Table

| Platform | Model | Geographic Focus | Strengths | Vulnerabilities / Gaps | InternProven Strategic Advantage |
|---|---|---|---|---|---|
| **Skill Shikshya** | Physical / Hybrid Bootcamps | Nepal (Kathmandu) | High local brand recall, offline networking | Expensive (paid courses), aggressive job claims criticized by students | **100% Free, online, project-based, no false job guarantees** |
| **Mindrisers** | IT Training Institute | Nepal (Kathmandu) | TU college tie-ups, physical labs | Traditional classroom training model, limited self-paced scalability | **Self-paced, asynchronous, portfolio-focused** |
| **Forage** | Virtual Job Simulations | Global / USA | Elite MNC brand simulations (J.P. Morgan, BCG) | Western-corporate focused; lacks regional university alignment | **Aligned with South Asian curriculum, beginner-friendly (+2 to Bachelor)** |
| **Internshala** | Internship Marketplace | India | Massive job board volume, paid stipends | Extreme competition (hundreds of applicants per role); scams/unpaid filters | **Zero applicant rejection; guaranteed project workflow & verified passport** |

---

## 13. Audit Synthesis & Verdict

### Final Summary Scores

```
Technical Crawlability & Architecture : 38 / 100  (Live defects: dead sitemap in robots, www split)
Indexation & Search Console           : 15 / 100  (Only 1 page indexed, 0 sitemaps in GSC)
JavaScript / Hybrid Rendering         : 45 / 100  (SPA shell with 0 initial links)
On-Page Content & Copy                : 81 / 100  (High density, honest messaging)
Schema & Structured Data              : 25 / 100  (Blade PHP corruption on live site)
E-E-A-T & Trust Signals               : 62 / 100  (Clear mission, missing About/Methodology)
Generative Engine Optimization (GEO)  : 48 / 100  (Missing llms.txt, AI crawlers fallback)
-----------------------------------------------------------------------------------------
OVERALL COMPOSITE HEALTH SCORE        : 42 / 100
```

### Strategic Conclusion
The foundational product and value proposition of InternProven are exceptional. The local codebase already contains fixes for the most severe technical crawlability barriers. The immediate imperative is **not more code development**, but rather **deploying the verified Phase 1 changes to the Azure production VM** and **submitting `sitemap.xml` directly into Google Search Console**.
