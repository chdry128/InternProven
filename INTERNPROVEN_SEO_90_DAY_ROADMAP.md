# InternProven — 90-Day SEO Action Plan & Roadmap

**Domain:** `https://internproven.in/`  
**Framework:** `claude-seo` Strategic Methodology (PERCEIVE → ANALYZE → VALIDATE → ACT)  
**Execution Horizon:** 90 Days (Divided into 3 Strategic 30-Day Sprints)  
**Safety Gate:** All local changes verified (54/54 release gate). Deployment requires explicit approval.  

---

## 1. Roadmap Architecture & Sprint Overview

```mermaid
flowchart TD
    subgraph Sprint1["Sprint 1: Days 1–14 (P0 Critical Infrastructure & Indexing)"]
        Deploy["1. Deploy Phase 1 to Azure VM<br/>(Canonicals, robots.txt, dynamic @context)"]
        SubmitGSC["2. Submit sitemap.xml in GSC<br/>(Unlock discovery for 70 live URLs)"]
        ConsolidateWWW["3. Fix Nginx WWW Redirection<br/>(301 www -> non-www)"]
        HeaderClean["4. Deduplicate HTTP Headers<br/>(Clean Nginx vs Laravel headers)"]
    end

    subgraph Sprint2["Sprint 2: Days 15–45 (P1 Core Architecture & Trust Foundations)"]
        TrustPages["5. Launch Institutional Trust Pages<br/>(/about, /how-it-works, safeguarding)"]
        LandingPlusTwo["6. Create +2 Students Hub<br/>(/for-plus-two-students)"]
        DegreeHubs["7. Create BCA & CSIT Alignment Hubs<br/>(/tracks/bca, /tracks/csit)"]
        SyllabusOutlines["8. Enrich 22 Detail Pages with Syllabi<br/>(Module outlines, tools, prerequisites)"]
        AEOPrep["9. Publish /llms.txt & AI Crawler Rules<br/>(AI search citability)"]
    end

    subgraph Sprint3["Sprint 3: Days 46–90 (P2 Long-term Authority & Growth Engine)"]
        ResourceGuides["10. Publish 5 Pillar Career Guides<br/>(High-intent informational search)"]
        CampusOutreach["11. Nepal College Placement Outreach<br/>(TU, PoU, KU faculty partnerships)"]
        PortfolioShowcase["12. Scale Public Skill Passports<br/>(Natural viral student backlinks)"]
    end

    Deploy --> SubmitGSC
    SubmitGSC --> TrustPages
    ConsolidateWWW --> TrustPages
    HeaderClean --> TrustPages
    TrustPages --> LandingPlusTwo
    TrustPages --> DegreeHubs
    LandingPlusTwo --> ResourceGuides
    DegreeHubs --> CampusOutreach
```

---

## 2. Sprint 1: Days 1–14 — P0 Critical Indexing & Technical Unblockers

### Action 1.1: Deploy Phase 1 Release Gate Changes to Azure Production VM
- **Priority:** **P0 — CRITICAL BLOCKER**
- **First-Principle Observation (THINK):** Search engines cannot index pages that declare they should not be indexed. On live production, every single page canonicalizes to the homepage (`https://internproven.in`), and JSON-LD is corrupted with PHP code.
- **Evidence:** Live HTTP responses show `<link rel="canonical" href="https://internproven.in" />` on all sub-pages, and JSON-LD contains `"<?php $__contextArgs = ... ?>": "https://schema.org"`.
- **Affected URLs:** All public pages (Homepage, 22 internship detail pages, certificate verification, skill passports).
- **Why It Matters:** Googlebot currently drops all interior URLs from its index because every page declares the homepage as its canonical master.
- **Recommended Solution:** Execute production deployment following `PHASE1_SEO_DEPLOYMENT_CHECKLIST.md` (pull latest Git branch, clear and cache views, regenerate sitemap, build Vite assets).
- **Estimated Effort:** 1–2 hours.
- **Expected Benefit:** Unblocks 100% of internal pages for search engine indexation; fixes JSON-LD validity across the entire domain.
- **Dependencies:** User authorization to connect to Azure VM.
- **Falsifiability Check (ACCEPT):** How would we know this failed? If `curl -s https://internproven.in/internships/accounting-financial-analysis | grep canonical` still outputs `href="https://internproven.in"`.
- **Leading Indicator (GROW):** Google Search Console URL inspection shifts from "Duplicate without user-selected canonical" to "User-declared canonical: https://internproven.in/internships/...".

---

### Action 1.2: Submit XML Sitemap in Google Search Console
- **Priority:** **P0 — CRITICAL BLOCKER**
- **First-Principle Observation (THINK):** Crawlers need a deterministic manifest to discover pages on client-side rendered Single Page Applications.
- **Evidence:** `gsc_query.py sitemaps` reports `sitemaps: []`. In Search Console, zero sitemaps are submitted.
- **Affected URLs:** Entire sitemap manifest (`https://internproven.in/sitemap.xml` containing 70 canonical URLs).
- **Why It Matters:** Without a submitted sitemap, Googlebot terminated crawl exploration after visiting only the homepage.
- **Recommended Solution:** In Google Search Console, submit `https://internproven.in/sitemap.xml`.
- **Estimated Effort:** 10 minutes.
- **Expected Benefit:** Direct discovery and crawling of all 22 published internship programs, 44 recent certificates, and key platform pages.
- **Dependencies:** Completion of Action 1.1 (so sitemap contains valid canonical targets).
- **Falsifiability Check (ACCEPT):** In GSC, sitemap status shows "Couldn't fetch" or "Error".
- **Leading Indicator (GROW):** GSC "Discovered pages" count rises from 1 to 70+ within 5–10 business days.

---

### Action 1.3: Consolidate WWW to Non-WWW via 301 Redirect in Nginx
- **Priority:** **P0 — CRITICAL**
- **First-Principle Observation (THINK):** Serving identical content on `www` and `non-www` splits domain ranking signals and creates duplicate content.
- **Evidence:** `transport_check.py` confirmed `https://www.internproven.in/` and `https://internproven.in/` both return HTTP 200 independently without redirection.
- **Affected URLs:** All `www.internproven.in` URLs.
- **Why It Matters:** Inbound links and brand authority are bifurcated between two hostnames.
- **Recommended Solution:** In `/etc/nginx/sites-available/internproven`, add a permanent 301 redirect block:
  ```nginx
  server {
      listen 443 ssl http2;
      server_name www.internproven.in;
      return 301 https://internproven.in$request_uri;
  }
  ```
- **Estimated Effort:** 30 minutes.
- **Expected Benefit:** Unifies 100% of link equity, PageRank, and crawl budget onto `https://internproven.in`.
- **Dependencies:** Access to Nginx configuration on Azure VM.
- **Falsifiability Check (ACCEPT):** `curl -I https://www.internproven.in/` returns HTTP 200 instead of HTTP 301.
- **Leading Indicator (GROW):** `transport_check.py` returns `same_final_url: true`.

---

### Action 1.4: Eliminate Duplicate Security Headers in Web Server
- **Priority:** **P0 — HIGH INTEGRITY**
- **First-Principle Observation (THINK):** Malformed or duplicate HTTP headers violate RFC standards and can cause browser or crawler security validation errors.
- **Evidence:** Live headers report `nosniff, nosniff`, `SAMEORIGIN, SAMEORIGIN`, and duplicate `Referrer-Policy`.
- **Affected URLs:** Entire domain response headers.
- **Why It Matters:** Browsers may flag header syntax warnings and fail strict transport checks.
- **Recommended Solution:** Remove redundant `add_header` directives from Nginx configuration if Laravel middleware (`HandleInertiaRequests` or `SecurityHeadersMiddleware`) is already sending them.
- **Estimated Effort:** 30 minutes.
- **Expected Benefit:** Clean, standards-compliant HTTP transport score (A+ grade).
- **Dependencies:** Nginx access on Azure VM.
- **Falsifiability Check (ACCEPT):** `curl -I https://internproven.in/` still shows commas separating identical header values.
- **Leading Indicator (GROW):** `transport_check.py` reports zero header syntax issues.

---

## 3. Sprint 2: Days 15–45 — P1 Core Architecture & Trust Foundations

### Action 2.1: Publish Organizational Trust & Methodology Pages (`/about`, `/how-it-works`)
- **Priority:** **P1 — HIGH IMPACT**
- **First-Principle Observation (THINK):** Search engines (and users) require proof of legitimacy, operator identity, and clear operational mechanics before trusting an educational platform.
- **Evidence:** `/about` is currently missing or an empty placeholder shell; evaluation rubrics are unstated.
- **Affected URLs:** `https://internproven.in/about`, `https://internproven.in/how-it-works`.
- **Why It Matters:** Establishes essential E-E-A-T signals required by Google's Quality Rater Guidelines.
- **Recommended Solution:** Author and deploy rich, transparent pages detailing who operates InternProven, physical contact info in Kathmandu, team bios, and a 4-step evaluation walkthrough.
- **Estimated Effort:** 2–3 days.
- **Expected Benefit:** Dramatic increase in brand authority, search rater trust scores, and student conversion confidence.
- **Dependencies:** Content authoring & corporate disclosure sign-off.
- **Falsifiability Check (ACCEPT):** Pages rank poorly for brand queries or bounce rates exceed 85%.
- **Leading Indicator (GROW):** Google Knowledge Graph association and indexed brand queries.

---

### Action 2.2: Launch the +2 & Post-SEE Student Audience Hub (`/for-plus-two-students`)
- **Priority:** **P1 — HIGH IMPACT**
- **First-Principle Observation (THINK):** Capturing an unserved search audience before competitors provides rapid, uncontested organic traffic.
- **Evidence:** High search intent in Nepal for "internships for +2 students", with zero structured platforms catering to them.
- **Affected URLs:** `https://internproven.in/for-plus-two-students`.
- **Why It Matters:** Captures thousands of high school students during annual post-exam breaks.
- **Recommended Solution:** Build a dedicated landing page tailored to Grade 11–12 and post-SEE students featuring beginner tracks, college application advice, and guardian safety disclosures.
- **Estimated Effort:** 2 days.
- **Expected Benefit:** First-page organic rankings for high-intent seasonal Nepal student searches.
- **Dependencies:** Design & React component assembly.
- **Falsifiability Check (ACCEPT):** Zero organic impressions in GSC for `+2` queries after 30 days.
- **Leading Indicator (GROW):** GSC impressions for queries containing "+2", "grade 12", and "SEE".

---

### Action 2.3: Build Curriculum Alignment Hubs for BCA and BSc CSIT (`/tracks/bca`, `/tracks/csit`)
- **Priority:** **P1 — HIGH IMPACT**
- **First-Principle Observation (THINK):** Aligning content directly with university course codes and degree requirements captures high-intent academic search traffic.
- **Evidence:** Tribhuvan University, Pokhara University, and Purbanchal University mandate 7th/8th semester internships for BCA/CSIT students.
- **Affected URLs:** `https://internproven.in/tracks/bca`, `https://internproven.in/tracks/csit`.
- **Why It Matters:** Directly answers the academic requirements of tens of thousands of Nepali undergraduates.
- **Recommended Solution:** Create specialized degree landing pages showing which InternProven projects satisfy academic project guidelines.
- **Estimated Effort:** 2–3 days.
- **Expected Benefit:** Dominant positioning for high-intent academic queries (`BCA internship nepal`, `BSc CSIT project work`).
- **Dependencies:** Review of university syllabus guidelines.
- **Falsifiability Check (ACCEPT):** Lack of university student signups or low time on page (<60s).
- **Leading Indicator (GROW):** Inbound search traffic from campus IPs or college network referrals.

---

### Action 2.4: Enrich 22 Program Detail Pages with Syllabus & Prerequisite Outlines
- **Priority:** **P1 — HIGH IMPACT**
- **First-Principle Observation (THINK):** Thin content on product/course pages limits topical depth and fails to rank for long-tail technical queries.
- **Evidence:** Current detail pages have only 2–3 sentences of overview text before user login.
- **Affected URLs:** All 22 URLs under `https://internproven.in/internships/{slug}`.
- **Why It Matters:** Expands indexable text from 100 words to 500+ words of helpful, relevant curriculum information.
- **Recommended Solution:** Update Inertia page props to render public module outlines, software prerequisites (e.g. Python, Git, Figma), and practical deliverables on every published program page.
- **Estimated Effort:** 3–4 days.
- **Expected Benefit:** Eligible for rich Course schema; increases long-tail keyword visibility.
- **Dependencies:** Program curriculum data extraction.
- **Falsifiability Check (ACCEPT):** Pages remain stuck at >50 average position in GSC.
- **Leading Indicator (GROW):** Expansion in distinct search queries per program page in GSC.

---

### Action 2.5: Publish Machine-Readable `/llms.txt` and AI Crawler Directives
- **Priority:** **P1 — HIGH IMPACT (GEO/AEO)**
- **First-Principle Observation (THINK):** Generative engines (Perplexity, ChatGPT Search, Claude) index structured markdown manifests to ground citations and provide direct answers.
- **Evidence:** `agentic_check.py` confirmed `https://internproven.in/llms.txt` returns HTTP 404.
- **Affected URLs:** `https://internproven.in/llms.txt`, `https://internproven.in/llms-full.txt`.
- **Why It Matters:** Enables InternProven to be recommended when students ask AI assistants "Where can I find free virtual internships in Nepal?".
- **Recommended Solution:** Deploy clean markdown summaries following the `llms.txt` standard detailing platform tracks, eligibility, and verification endpoints.
- **Estimated Effort:** 2 hours.
- **Expected Benefit:** High citability in AI Overviews and conversational answer engines.
- **Dependencies:** Static file placement in `public/`.
- **Falsifiability Check (ACCEPT):** `agentic_check.py` reports format errors or HTTP 404.
- **Leading Indicator (GROW):** Referral traffic from `chatgpt.com` or `perplexity.ai` in analytics.

---

## 4. Sprint 3: Days 46–90 — P2 Authority, Digital PR & Growth Engine

### Action 3.1: Publish 5 Comprehensive Pillar Educational Guides
- **Priority:** **P2 — LONG-TERM AUTHORITY**
- **First-Principle Observation (THINK):** Top-of-funnel informational queries build domain authority, earn natural editorial links, and nurture future students.
- **Evidence:** Competitors in Nepal (Skill Shikshya, Mindrisers) earn the majority of their organic backlinks from informational blog posts.
- **Affected URLs:** New educational resource directory (`/resources/*`).
- **Target Topics:**
  1. *Complete Guide to BCA & BSc CSIT Final Year Internships in Nepal*
  2. *How to Build an Impressive Tech Portfolio with Zero Prior Work Experience*
  3. *What to Do After Grade 12 (+2 Exams): Practical Skill Development in Nepal*
  4. *Understanding Virtual Internships: Are Online Simulations Recognized by Employers?*
  5. *BCA vs. BSc CSIT vs. BBA: Practical Differences & Career Paths in Nepal*
- **Estimated Effort:** 2 weeks (authoring + review).
- **Expected Benefit:** Organic search traffic pipeline capturing 5,000+ monthly visits across Nepal and India.
- **Dependencies:** Content creation resources.
- **Falsifiability Check (ACCEPT):** Guides generate zero inbound social shares or backlinks.
- **Leading Indicator (GROW):** Rising domain authority metrics and non-branded search impressions.

---

### Action 3.2: Regional College Partnership & Placement Outreach (Nepal)
- **Priority:** **P2 — LONG-TERM AUTHORITY**
- **First-Principle Observation (THINK):** Educational institutional (.edu / .edu.np) backlinks are the strongest trust and authority signals in Google's ranking algorithms.
- **Evidence:** InternProven currently has near-zero external referring domains in Common Crawl.
- **Why It Matters:** Legitimate `.edu.np` links cement InternProven as the official, recognized standard for student skill verification in Nepal.
- **Recommended Solution:** Partner with colleges in Kathmandu and Pokhara (TU / PoU affiliates) to provide Skill Passports as supplementary portfolio evidence for student project evaluations.
- **Estimated Effort:** Ongoing business development.
- **Expected Benefit:** Unassailable competitive moat, high-value authoritative backlinks, and direct campus adoption.
- **Dependencies:** Platform stability and Phase 1/2 deployment.
- **Falsifiability Check (ACCEPT):** Universities refuse to link or recognize student certificates.
- **Leading Indicator (GROW):** Referring domain count from `.edu.np` or `.edu` domains.

---

## 5. Summary Milestone Tracking

| Milestone Date | Target Deliverable | Success Criteria |
|---|---|---|
| **Day 7** | Phase 1 Production Deployment | 100% of sub-pages output unique self-referencing canonicals; JSON-LD valid |
| **Day 14** | Search Console Sitemap Submission | GSC confirms `sitemap.xml` processed with 70+ discovered URLs |
| **Day 30** | Institutional Trust & +2 Hub Live | `/about`, `/how-it-works`, and `/for-plus-two-students` deployed and indexed |
| **Day 45** | Degree Hubs & Program Syllabus Outlines | All 22 program pages provide public syllabi; BCA/CSIT landing pages live |
| **Day 60** | First GSC Organic Traffic Assessment | Real impressions and clicks measured across Nepal keyword clusters |
| **Day 90** | Educational Pillar Guides & College Partnerships | 5 pillar guides published; first `.edu.np` educational citations secured |
