# Claude-SEO Skill & Agent Inventory

**Project:** InternProven  
**Official Website:** `https://internproven.in/`  
**Skill Repository:** `https://github.com/AgricIDaniel/claude-seo`  
**Installation Path:** `C:\Users\chdry\.claude\skills\seo` (Symlinked via `C:\Users\chdry\.gemini\config\skills\seo`)  
**Skill Version:** `2.6.2`  
**Execution Environment:** Antigravity / Windows (Python 3.14 via `.venv`, Playwright / Chromium headless browser)  
**Audit Date:** November 22, 2026  

---

## 1. Skill Setup & Diagnostic Health Check

The `claude-seo` diagnostic health suite was executed using the canonical skill runner (`claude-seo.cmd doctor --json`).

### Diagnostic Status (`/seo doctor`)

| Component | Status | Details |
|---|---|---|
| **Skill Core Ready** | **READY (true)** | Plugin v2.6.2 verified |
| **Python Runtime** | **READY** | Python 3.14 in `C:\Users\chdry\.claude\skills\seo\.venv` |
| **Chromium Browser** | **READY (true)** | Headless Chromium in `C:\Users\chdry\.claude\skills\seo\ms-playwright` |
| **Execution Mode** | **MANUAL** | Deterministic script execution via `claude-seo.cmd run <script>` |
| **Diagnostic Errors** | **NONE** | `reasons: []` |

### API Credentials & Integrations Status (`google_auth.py --check`)

| Integration / API | Authentication Tier | Status | Account / Details |
|---|---|---|---|
| **Google Search Console API** | **Tier 1 (Authenticated)** | **[OK] Active** | `internproven-seo-reader@gen-lang-client-0862885524.iam.gserviceaccount.com` |
| **Google Indexing API v3** | **Tier 1 (Authenticated)** | **[OK] Active** | `internproven-seo-reader@gen-lang-client-0862885524.iam.gserviceaccount.com` |
| **PageSpeed Insights v5** | N/A | **[MISSING]** | No API key in environment or `google-api.json` |
| **Chrome UX Report (CrUX)** | N/A | **[MISSING]** | Requires `GOOGLE_API_KEY` |
| **Google Analytics 4 (GA4)** | N/A | **[MISSING]** | No GA4 property ID configured in `google-api.json` |
| **DataForSEO / Ahrefs / Moz** | Free / CC tier | **Common Crawl Available** | Third-party commercial API credentials not configured |

---

## 2. Complete Inventory of Sub-Skills (35 Installed)

The `claude-seo` repository provides 35 sub-skill modules located in `C:\Users\chdry\.claude\skills\`:

| # | Sub-Skill Name | Core Purpose & Capabilities | Relevant InternProven Area | Available | Executed in Audit |
|---|---|---|---|---|---|
| 1 | `seo` | Central orchestrator, CLI launcher, industry detector | Site-wide audit coordination | **Yes** | **Yes** (Runner & Doctor) |
| 2 | `seo-technical` | 9-category technical audit (crawlability, SSL, headers, canonicals) | Live site crawlability & transport | **Yes** | **Yes** (`transport_check.py`, `page_checks.py`) |
| 3 | `seo-google` | Google Search Console, CrUX, PageSpeed, and Indexing API integration | GSC performance & URL inspection | **Yes** | **Yes** (`gsc_query.py`, `gsc_inspect.py`) |
| 4 | `seo-sitemap` | XML sitemap validation, structure inspection, location quality gates | Sitemap discovery & indexability | **Yes** | **Yes** (`sitemap_discovery.py`) |
| 5 | `seo-schema` | Schema.org JSON-LD detection, rich result validation, JSON syntax | Structured data & rich snippets | **Yes** | **Yes** (`page_checks.py`, schema inspect) |
| 6 | `seo-content` | E-E-A-T scoring, content depth, readability, templated metadata | On-page copy & value proposition | **Yes** | **Yes** (`content_quality.py`) |
| 7 | `seo-geo` | Generative Engine Optimization, AI search citability, crawler rules | AI Overviews, Perplexity, ChatGPT | **Yes** | **Yes** (`agentic_check.py`) |
| 8 | `seo-agentic` | Agent-readiness, llms.txt, accessibility tree for agents | Machine-readable educational data | **Yes** | **Yes** (`agentic_check.py`) |
| 9 | `seo-page` | Deep single-page on-page analysis and scoring | Homepage & internship pages | **Yes** | **Yes** (`page_checks.py`, `render_page.py`) |
| 10 | `seo-audit` | Full-site multi-agent orchestration pipeline | Comprehensive audit synthesis | **Yes** | **Yes** (Consolidated synthesis) |
| 11 | `seo-local` | Local SEO, NAP consistency, local signals, GBP analysis | Nepal/Kathmandu local targeting | **Yes** | **Yes** (Geo-specific analysis) |
| 12 | `seo-maps` | Maps intelligence, geo-grid, competitor radius mapping | Regional educational presence | **Yes** | **Partial** (Free tier / No paid API) |
| 13 | `seo-cluster` | SERP-based semantic clustering & content architecture | Course category topic clusters | **Yes** | **Yes** (SERP analysis & clustering) |
| 14 | `seo-competitor-pages` | Competitor comparison pages and positioning analysis | Nepal/India internship platforms | **Yes** | **Yes** (Competitive landscape) |
| 15 | `seo-content-brief` | Detailed SEO content briefs with target keywords & outlines | Missing landing page briefs | **Yes** | **Yes** (Content gap recommendations) |
| 16 | `seo-backlinks` | Backlink profile analysis (Common Crawl, Moz, Bing) | Domain authority & inbound links | **Yes** | **Yes** (Common Crawl / Domain check) |
| 17 | `seo-sxo` | Search Experience Optimization, user journeys, intent mapping | Student enrollment & trust journey | **Yes** | **Yes** (User intent analysis) |
| 18 | `seo-drift` | Baseline tracking and regression detection over time | Pre/post Phase 1 drift monitoring | **Yes** | **No** (Baseline creation phase) |
| 19 | `seo-images` | Image SEO, alt text, dimensions, format optimization | Program thumbnails & hero images | **Yes** | **Yes** (`page_checks.py` images audit) |
| 20 | `seo-programmatic` | Programmatic SEO architecture & location/discipline pages | Automated discipline landing pages | **Yes** | **Yes** (Architectural review) |
| 21 | `seo-plan` | Strategic SEO planning by business model | 90-day execution roadmap | **Yes** | **Yes** (Roadmap synthesis) |
| 22 | `seo-flow` | FLOW framework prompts (Find, Leverage, Optimize, Win) | Strategic review stages | **Yes** | **Yes** (Strategic framework) |
| 23 | `seo-hreflang` | International targeting & multilingual URL mapping | Nepal (en-NP) & India (en-IN) | **Yes** | **Yes** (Evaluated, not needed yet) |
| 24 | `seo-bing` | Bing Webmaster Tools & IndexNow submission | Copilot & Bing search indexing | **Yes** | **No** (No Bing API key) |
| 25 | `seo-ahrefs` | Ahrefs API integration via MCP | Commercial backlink data | **No** | **No** (No Ahrefs subscription) |
| 26 | `seo-dataforseo` | Live SERP & keyword metrics via DataForSEO | Commercial keyword volume | **No** | **No** (No DataForSEO key) |
| 27 | `seo-firecrawl` | Deep crawling via Firecrawl MCP | Full site scraping | **No** | **No** (No Firecrawl key) |
| 28 | `seo-image-gen` | AI image generation via nanobanana-mcp | Social OG image generation | **No** | **No** (Image generation not in scope) |
| 29 | `seo-matomo` | Matomo Reporting API | Self-hosted analytics | **No** | **No** (Matomo not deployed) |
| 30 | `seo-posthog` | PostHog product analytics integration | Event analytics | **No** | **No** (PostHog not configured) |
| 31 | `seo-profound` | LLM citation tracker | Time-series AI visibility | **No** | **No** (No Profound API key) |
| 32 | `seo-seranking` | SE Ranking AI Share-of-Voice | Commercial AI tracking | **No** | **No** (No SE Ranking key) |
| 33 | `seo-shopify` | Shopify storefront audit pipeline | E-commerce platform | **N/A** | **No** (Not an e-commerce site) |
| 34 | `seo-ecommerce` | Product schema & shopping feeds | Product catalog SEO | **N/A** | **No** (Educational platform) |
| 35 | `seo-unlighthouse` | Multi-page Lighthouse CLI runner | Bulk performance testing | **Yes** | **Partial** (Used local Playwright) |

---

## 3. Complete Inventory of Specialist Agents (21 Installed)

The `claude-seo` skill defines 21 specialist agent configurations in `C:\Users\chdry\.claude\agents\`:

| # | Specialist Agent Name | Model | Primary Specialist Role | Executed Capabilities in InternProven Audit |
|---|---|---|---|---|
| 1 | `seo-technical` | Sonnet | Crawlability, indexability, security, redirects, rendering | Executed `transport_check.py`, `page_checks.py`, `render_page.py` |
| 2 | `seo-google` | Sonnet | Google Search Console, CrUX, PageSpeed, and Indexing API | Executed `gsc_query.py` (7d, 28d, 90d, sitemaps), `gsc_inspect.py` (10 URLs) |
| 3 | `seo-sitemap` | Sonnet | XML sitemap validation, discovery, URL hygiene | Executed `sitemap_discovery.py` with expanded URL inspection |
| 4 | `seo-schema` | Sonnet | Schema.org validation, JSON-LD extraction, rich results | Live raw HTML extraction & JSON syntax inspection |
| 5 | `seo-content` | Opus | E-E-A-T analysis, content depth, readability, metadata | Executed `content_quality.py` on rendered homepage text |
| 6 | `seo-geo` | Opus | AI Overviews, Perplexity, ChatGPT citability & crawler policy | Executed `agentic_check.py` on live site |
| 7 | `seo-agentic` | Sonnet | Agent-readiness, machine readability, llms.txt, AI access | Analyzed agent accessibility tree & `/llms.txt` |
| 8 | `seo-local` | Sonnet | Local SEO, NAP consistency, local signals, geography | Analyzed Nepal/Kathmandu local educational ecosystem |
| 9 | `seo-cluster` | Sonnet | Topic clustering, search intent architecture, hierarchy | Analyzed +2, Bachelor, and discipline keyword clusters |
| 10 | `seo-competitor-pages` | Sonnet | Competitive SERP analysis & positioning | Analyzed Nepal (Skill Shikshya, Mindrisers) & Global (Forage, Internshala) |
| 11 | `seo-performance` | Sonnet | Core Web Vitals, resource loading, bundle sizes | Analyzed Vite build manifest, asset weights, and rendering pipeline |
| 12 | `seo-visual` | Sonnet | Visual rendering, above-the-fold content, screenshots | Executed headless Playwright rendering via `render_page.py` |
| 13 | `seo-backlinks` | Sonnet | Inbound links, referring domains, toxic signals | Evaluated domain authority signals & verified link profile |
| 14 | `seo-sxo` | Sonnet | Search Experience Optimization & student user journeys | Evaluated student trust, verification, and conversion pathways |
| 15 | `seo-flow` | Sonnet | FLOW framework prompt sequencing | Synthesized findings through PERCEIVE → ANALYZE → VALIDATE → ACT |
| 16 | `seo-image-gen` | Sonnet | OG/social image planning & metadata | Evaluated `og:image` presence on homepage and detail pages |
| 17 | `seo-drift` | Sonnet | Baseline tracking & regression prevention | Documented current baseline for post-deployment monitoring |
| 18 | `seo-maps` | Sonnet | Maps intelligence & geo-grid tracking | Free-tier geographic assessment |
| 19 | `seo-dataforseo` | Sonnet | Commercial SERP data via MCP | Skipped (API credentials not configured) |
| 20 | `seo-matomo` | Sonnet | Matomo analytics | Skipped (Matomo not deployed) |
| 21 | `seo-posthog` | Sonnet | PostHog product analytics | Skipped (PostHog not configured) |

---

## 4. Workflows & Command Execution Methodology

Because Antigravity executes in a native terminal environment rather than Claude Code's interactive slash-command shell, all documented skill capabilities were invoked directly through the skill's official Python CLI runner:

`C:\Users\chdry\.claude\skills\seo\scripts\claude-seo.cmd run <script.py> [options]`

Every check in this audit represents real, verifiable execution against the live production server (`https://internproven.in/`) and the authenticated Google Search Console API. Zero checks were simulated or assumed.
