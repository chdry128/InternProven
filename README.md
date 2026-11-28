<div align="center">

<a href="https://internproven.in/">
  <img src="docs/assets/internproven-logo.svg" alt="InternProven — Learn · Build · Grow" width="380" />
</a>

<br /><br />

# InternProven

**Practical Virtual Internships & Verifiable Credential Platform**

[Website](https://internproven.in/) · [Program Catalog](https://internproven.in/programs) · [How It Works](https://internproven.in/how-it-works) · [Verify Credential](https://internproven.in/verify) · [Architecture](#architecture) · [Local Setup](#getting-started)

<br />

<a href="https://internproven.in/">
  <img src="docs/assets/hero-illustration.svg" alt="InternProven Learning Journey — Discover, Learn, Build, Submit, Assess, and Prove Your Potential" width="100%" />
</a>

</div>

---

## About InternProven

**InternProven** is an independent practical learning and virtual internship platform designed to help students build real-world deliverables through structured curriculum tracks, mentor rubric evaluations, and verifiable completion records.

Rather than relying on passive video checklists or unassessed quizzes, InternProven gates progression behind sequential practical assignments. Students execute industry-modeled briefs across technical, scientific, design, and business disciplines, iterate through structured evaluator feedback, and graduate with PDF credentials, scannable QR verification records, an auto-populated PDF resume builder, and an opt-in public **Skill Passport**.

> **Credential Positioning:** InternProven operates as an independent practical learning platform — not an accredited university or degree-granting body. An InternProven Certificate of Completion authenticates that a named candidate completed all required milestone deliverables and passed evaluation for the stated InternProven program; it does not imply academic degree credit or guaranteed employment.

---

## Table of Contents

- [Platform Workflow](#platform-workflow)
- [Core Features](#core-features)
- [Credential Generation & Verification](#credential-generation--verification)
- [Program Catalog Overview](#program-catalog-overview)
- [Technology Stack](#technology-stack)
- [Architecture](#architecture)
- [Getting Started](#getting-started)
- [Project Structure](#project-structure)
- [Security, Privacy & Implementation Notes](#security-privacy--implementation-notes)
- [Roadmap, Contributing & License](#roadmap-contributing--license)

---

## Platform Workflow

InternProven runs as a coordinated two-portal system built around deterministic state transitions: students unlock milestones through approved deliverables, while administrators govern curriculum versions, payment approvals, rubric evaluations, support tickets, and credential issuance.

<div align="center">
  <img src="docs/assets/platform-workflow.svg" alt="InternProven Student Execution and Administrator Quality Gate Workflow" width="100%" />
</div>

### Student Experience

1. **Discover & Inspect Syllabi:** Browse published programs on the public catalog by discipline and academic tier (`Bachelor / Career` or `Junior Science`), and download an official PDF syllabus before enrolling.
2. **Enroll & Onboard:** Enroll immediately in free programs or submit manual QR payment verification for fee-bearing tracks. Upon enrollment approval, an idempotent PDF **Offer Letter** is generated and dispatched via queued transactional email.
3. **Sequential Milestone Workspace:** Milestone `1` starts unlocked; Milestone `K` unlocks only after all preceding milestones (`1..K-1`) reach `approved` status. Students submit documents, spreadsheets, archives, or external repository/demo links alongside an originality declaration.
4. **Feedback & Revision Loop:** Submissions transition from `submitted` to `under_review` and resolve as either `approved` or `revision_requested`. When revisions are requested, prior payloads and evaluator feedback are archived in `version_history` so students can resubmit cleanly.
5. **Track Progress & Support:** Enrollment completion percentage recalculates exclusively from approved milestones. Students receive in-app notifications and can open categorized help-desk tickets.
6. **Build Portfolio & Verify Credentials:** Enrolled students unlock the **Resume Builder** (auto-populated from approved tasks and earned certificates) and can publish a customizable **Skill Passport** (`/student/{slug}`). Completed cohorts receive PDF **Certificates** verifiable publicly by credential ID or QR scan.

### Administrator & Evaluator Experience

1. **Program & Batch Curriculum Versioning:** Create or edit internship programs, manage milestone tasks and reference starter files, and draft, clone, reorder, and publish cohort-isolated `CurriculumVersion` releases (`Batch 01`, `Batch 02`, ...).
2. **4-Level Submission Review Queue:** Inspect work across a Student Directory, Student Profile, Internship Task Matrix, or Global Feed, download private student artifacts safely, score criterion-based rubrics, approve milestones, or request targeted revisions.
3. **Manual QR Payment Queue:** Configure centralized QR checkout assets, verify student transaction references and receipt screenshots against server-side fee records, approve enrollment + offer-letter issuance, or log rejection reasons.
4. **Global Certificate & Offer-Letter Governance:** Customize organization identity, tagline, mottos, verification URL, global signatory, and transparent ink signature (`SignatureImageService`), preview sample landscape PDFs, issue or revoke certificates, and audit actions.
5. **Support Resolution Desk:** Filter, inspect, reply to, resolve, and close student support tickets with automated email alerts.

---

## Core Features

<table>
  <tr>
    <td width="50%" valign="top">
      <table>
        <tr>
          <td width="88" valign="top">
            <img src="docs/assets/feature-programs.svg" alt="Structured Programs Icon" width="72" />
          </td>
          <td valign="top">
            <strong>Structured Internship Programs</strong><br />
            Cohort-versioned multi-week tracks pairing curated background briefs, learning outcomes, prerequisite guidance, downloadable templates, and instant PDF syllabi.
          </td>
        </tr>
      </table>
    </td>
    <td width="50%" valign="top">
      <table>
        <tr>
          <td width="88" valign="top">
            <img src="docs/assets/feature-assignments.svg" alt="Practical Assignments Icon" width="72" />
          </td>
          <td valign="top">
            <strong>Practical Assignments</strong><br />
            Sequential task gating ensures foundational deliverables pass before advancing. Supports MIME-validated file uploads (up to 10 MB), GitHub repositories, live demo links, and implementation notes.
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <table>
        <tr>
          <td width="88" valign="top">
            <img src="docs/assets/feature-assessments.svg" alt="Rubric Assessment Icon" width="72" />
          </td>
          <td valign="top">
            <strong>Assessment &amp; Feedback</strong><br />
            Evaluators grade against task-specific rubrics, attach actionable notes, and either approve work or request revisions inside a locked database transaction (<code>lockForUpdate</code>).
          </td>
        </tr>
      </table>
    </td>
    <td width="50%" valign="top">
      <table>
        <tr>
          <td width="88" valign="top">
            <img src="docs/assets/feature-dashboard.svg" alt="Student Dashboard Icon" width="72" />
          </td>
          <td valign="top">
            <strong>Student Dashboard &amp; Career Tools</strong><br />
            Centralizes completion metrics, notifications, offer-letter downloads, an enrollment-gated PDF <strong>Resume Builder</strong> (<code>modern</code>, <code>classic</code>, <code>minimal</code>), and public <strong>Skill Passport</strong> profiles.
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <table>
        <tr>
          <td width="88" valign="top">
            <img src="docs/assets/feature-certificates.svg" alt="Verifiable Certificates Icon" width="72" />
          </td>
          <td valign="top">
            <strong>Verifiable Certificates</strong><br />
            Generates A4 landscape DomPDF certificates with embedded static typography, auto-trimmed navy ink signatures, unique <code>IP-YYYY-XXXXXXXX</code> IDs, and offline-rendered QR verification codes.
          </td>
        </tr>
      </table>
    </td>
    <td width="50%" valign="top">
      <table>
        <tr>
          <td width="88" valign="top">
            <img src="docs/assets/feature-support.svg" alt="Student Support Desk Icon" width="72" />
          </td>
          <td valign="top">
            <strong>Student Support</strong><br />
            Built-in help desk organized across seven operational categories (Account, Enrollment, Program Tasks, Submissions, Certificates, Payments, Other) with ticket status controls and email updates.
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>

---

## Credential Generation & Verification

InternProven separates credential rendering from external CDN or third-party QR dependencies so official PDFs remain reproducible offline and verification pages operate cleanly under strict Content Security Policies.

<div align="center">
  <img src="docs/assets/credential-verification-flow.svg" alt="Certificate Rendering, Signature Processing, QR Code Embedding, and Public Verification Registry" width="100%" />
</div>

- **Global Signature Pipeline (`SignatureImageService`):** Uploaded PNG/JPG/WEBP signatures are processed through PHP GD to strip paper backgrounds into smooth alpha transparency, tightly crop whitespace padding, optionally tint ink to executive navy (`#133A6E`), and store outside the web root under `storage/app/private/`.
- **Offline QR Encoding (`QrCodeService`):** Generates ISO/IEC 18004 Model 2 QR codes natively in PHP (outputting pixel-exact GD PNG data URIs for DomPDF with an SVG fallback), pointing directly to `https://internproven.in/verify/{credentialId}`.
- **Public Verification Endpoints:**
  - `GET /verify/{credentialId?}` — Validates credential pattern (`IP-YYYY-...` / legacy `PW-YYYY-...`), checks active vs. revoked standing, and displays a live certificate card + verified metadata (`120 requests/minute` per-IP throttle).
  - `GET /verify-offer/{token}` — Confirms authenticity and standing of issued **Internship Offer Letters** (`60 requests/minute` throttle).
  - `GET /student/{slug}` — Renders opt-in public **Skill Passports** filtered strictly by student visibility toggles (`show_full_name`, `show_skills`, `show_projects`, `show_certificates`, `show_education`, `show_contact_links`) and cached for 5 minutes.

---

## Program Catalog Overview

The repository includes idempotent curriculum seeders covering **13 seeded core and specialized internship tracks** across engineering, data, robotics, design, business, finance, and foundational sciences:

| Program Title | Track / Discipline | Tier | Seeded Milestones & Duration |
|---|---|---|---|
| **Web Development Internship** | Technology & Software Development | Bachelor / Career | Structured multi-milestone syllabus |
| **Frontend Development Internship** | Technology & Development | Bachelor / Career | 8 tasks · ~6 weeks |
| **AI & Business Workflow Automation** | AI & Workflow Automation | Bachelor / Career | 10 milestones · 6 weeks |
| **UI/UX & Digital Product Design** | Design & Human-Computer Interaction | Bachelor / Career | 10 milestones · 6 weeks |
| **Autonomous Robotics & Embedded Systems** | Autonomous Robotics & Embedded Systems | Bachelor / Career | Multi-milestone robotics track |
| **Cybersecurity Fundamentals Internship** | Cybersecurity & Information Security | Bachelor / Career | 6+ milestones · ~5 weeks |
| **Data Analysis & Business Intelligence** | Data & Business Intelligence | Bachelor / Career | 6+ milestones · ~5 weeks |
| **Accounting & Financial Analysis** | Finance & Accounts | Bachelor / Career | 7+ milestones · ~6 weeks |
| **Digital Marketing & Growth** | Digital Marketing & Growth | Bachelor / Career | 5+ milestones · ~4 weeks |
| **Business & Market Research Internship** | Business Strategy & Market Research | Bachelor / Career | 5+ milestones · ~4 weeks |
| **Biology & Life Science Research** | Science · Biology & Life Sciences | Junior (`+2`) / Research | 10 milestones (`JuniorScience`) |
| **Environmental Science & Sustainability** | Science · Sustainability Research | Junior (`+2`) / Research | 10 milestones (`JuniorScience`) |
| **Mathematics & Applied Data Analytics** | Science · Mathematics & Data Analytics | Junior (`+2`) / Research | 10 milestones (`JuniorScience`) |

> Public catalog listings query `Internship::where('status', 'published')`, allowing administrators to author, version, and stage draft curricula safely before publishing.

---

## Technology Stack

Verified directly against [`composer.json`](composer.json) and [`package.json`](package.json):

<p>
  <img src="https://img.shields.io/badge/PHP-%5E8.2-102A56?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/Laravel-12.0-102A56?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/Inertia.js-2.0-079B78?style=flat-square" alt="Inertia.js 2.0" />
  <img src="https://img.shields.io/badge/React-18.3-102A56?style=flat-square&logo=react&logoColor=22C7A0" alt="React 18.3" />
  <img src="https://img.shields.io/badge/TypeScript-5.7-102A56?style=flat-square&logo=typescript&logoColor=white" alt="TypeScript 5.7" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.4-079B78?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 3.4" />
  <img src="https://img.shields.io/badge/Vite-5.4-102A56?style=flat-square&logo=vite&logoColor=D6A84F" alt="Vite 5.4" />
  <img src="https://img.shields.io/badge/MySQL-Relational_DB-079B78?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/DomPDF-3.1-102A56?style=flat-square" alt="barryvdh/laravel-dompdf 3.1" />
</p>

| Layer | Verified Technologies & Packages |
|---|---|
| **Backend Framework** | PHP `^8.2`, Laravel Framework `^12.0`, Laravel Tinker `^2.10.1` |
| **SPA Bridge & Auth** | `inertiajs/inertia-laravel` `^2.0`, `@inertiajs/react` `^1.2.0`, session auth with `MustVerifyEmail` |
| **Frontend & UI** | React `^18.3.1`, React DOM `^18.3.1`, TypeScript `^5.7.3`, Tailwind CSS `^3.4.17`, Vite `^5.4.14`, `laravel-vite-plugin` `^1.3.0` |
| **UI Utilities & Icons** | `lucide-react` `^0.475.0`, `material-symbols` `^0.49.0`, `clsx` `^2.1.1`, `tailwind-merge` `^2.6.0`, `qrcode.react` `^4.2.0`, `html-to-image` `^1.11.13`, `marked` `^18.2.1`, `dompurify` `^3.4.17` |
| **PDF & Image Rendering** | `barryvdh/laravel-dompdf` `^3.1`, PHP `gd` extension, static Playfair Display & Plus Jakarta Sans `.ttf` fonts (`storage/fonts/`) |
| **Database, Queues & Mail** | MySQL (29 schema migrations), Laravel `database` queue driver (`jobs` / `failed_jobs`), `resend/resend-laravel` `^1.7` |
| **Dev & QA Tooling** | `fakerphp/faker` `^1.23`, `mockery/mockery` `^1.6`, `nunomaduro/collision` `^8.6`, runnable PHP verification scripts in `tests/` |

---

## Architecture

InternProven is engineered as a modular Laravel 12 monolith paired with an Inertia.js + React TypeScript SPA. No external microservices are required: asynchronous offer-letter emails run on Laravel's database queue worker, PDFs compile locally via DomPDF, and sensitive student artifacts remain isolated inside `storage/app/private/`.

<div align="center">
  <img src="docs/assets/architecture.svg" alt="InternProven System Architecture Diagram" width="100%" />
</div>

### Request Lifecycle & Component Interaction

```mermaid
flowchart TB
    Browser["Browser SPA<br/>React 18 · TypeScript · Tailwind CSS"] -->|"Inertia XHR / HTTP"| Edge["Laravel HTTP Kernel<br/>CanonicalHost · SecurityHeaders · CSRF · Throttle"]
    Edge --> Routes["web.php Route Groups<br/>public · auth · student+verified · admin"]

    Routes --> PubCtrl["Public & SEO Controllers<br/>Home · PublicPage · Seo · SkillPassport · Verify"]
    Routes --> StuCtrl["Student Controllers<br/>TaskWorkspace · Certificate · Resume · Payment · Support"]
    Routes --> AdmCtrl["Admin Controllers<br/>Programs · CurriculumVersion · ReviewQueue · Certificates · Payments"]

    StuCtrl & AdmCtrl --> Policies["Laravel Gates & Policies<br/>Submission · Certificate · Resume · SupportTicket · Notification"]

    AdmCtrl & StuCtrl --> Services["Domain Services<br/>CertificatePdf · SignatureImage · QrCode · OfferLetter<br/>CurriculumVersioning · Payment · ResumePdf · SkillPassport · IndexNow"]

    Services -->|"DomPDF + GD + TTFs"| PrivateDisk[("storage/app/private/<br/>deliverables · offer-letters · payment_screenshots<br/>resume_photos · certificate-assets")]
    Services -->|"Eloquent"| MySQL[("MySQL Database<br/>29 Migrations · 18 Core Models")]
    Services -->|"Dispatch Job"| Queue[("Database Queue<br/>jobs / SendOfferLetterJob")]
    Queue --> Mailer["Laravel Mail / Resend SDK<br/>Offer Letters & Support Notifications"]
```

### Core Relational Data Model

```mermaid
erDiagram
    USERS ||--o{ ENROLLMENTS : "enrolls in"
    USERS ||--o{ SUBMISSIONS : "submits"
    USERS ||--o{ CERTIFICATES : "earns"
    USERS ||--o{ OFFER_LETTERS : "receives"
    USERS ||--o{ PAYMENTS : "initiates"
    USERS ||--o{ RESUMES : "authors"
    USERS ||--o| SKILL_PASSPORT_SETTINGS : "configures"
    USERS ||--o{ SUPPORT_TICKETS : "opens"

    INTERNSHIPS ||--o{ CURRICULUM_VERSIONS : "versions"
    INTERNSHIPS ||--o{ TASKS : "defines"
    INTERNSHIPS ||--o{ ENROLLMENTS : "hosts"
    CURRICULUM_VERSIONS ||--o{ TASKS : "snapshots"
    CURRICULUM_VERSIONS ||--o{ ENROLLMENTS : "assigns cohort"
    TASKS ||--o{ SUBMISSIONS : "receives"
    ENROLLMENTS ||--o| OFFER_LETTERS : "generates"
    SUPPORT_TICKETS ||--o{ SUPPORT_MESSAGES : "contains"
```

---

## Getting Started

These instructions set up an isolated **local development environment** matching `.env.example` and verified project scripts.

### Prerequisites

- **PHP `>= 8.2`** with extensions: `gd`, `fileinfo`, `pdo_mysql`, `mbstring`, `openssl`, `xml`, `ctype`, `json`
- **Composer `2.x`**
- **Node.js `>= 18`** & **npm**
- **MySQL `8.0+` / MariaDB** running locally (`127.0.0.1:3306`)

### 1. Clone & Install Dependencies

```bash
git clone <repository-url> internproven
cd internproven

# Install PHP dependencies
composer install

# Install frontend dependencies
npm install
```

> Note: `package.json` includes a `@rollup/wasm-node` override and `postinstall` copy step for cross-platform Vite/Rollup compatibility on Windows and Linux.

### 2. Configure Environment

Create `.env` from [`.env.example`](.env.example) and generate an application encryption key:

```bash
cp .env.example .env
php artisan key:generate
```

Update your local MySQL credentials in `.env` (keep `APP_ENV=local`, `APP_DEBUG=true`, and local drivers only):

```env
APP_NAME=InternProven
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pathway_db
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MAIL_MAILER=log
```

### 3. Database Setup & Migrations

Create the local database (`pathway_db` or your chosen name), run the 29 schema migrations, and optionally populate sample records:

```bash
# Create MySQL database first, e.g.:
# mysql -u root -e "CREATE DATABASE IF NOT EXISTS pathway_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate
php artisan db:seed
```

To seed the full specialized curricula or Junior Science tracks locally:

```bash
php artisan db:seed --class=JuniorScienceProgramsSeeder
```

*(Never run destructive seeders against a production database.)*

### 4. Storage Directories & Font Cache

Ensure DomPDF font metrics (`storage/fonts/`) and private document directories exist and are writable by your local PHP process. Laravel serves private artifacts directly via authorized routes rather than public symlinks, though you can link public storage if desired:

```bash
php artisan storage:link
```

### 5. Run Local Development Servers

Start the Vite dev server, Laravel development server, and (if testing queued offer-letter mail with `QUEUE_CONNECTION=database`) the queue worker in separate terminals:

```bash
# Terminal 1 — Laravel application server
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2 — Vite HMR frontend dev server
npm run dev

# Terminal 3 — Queue worker (optional; needed for queued email jobs locally)
php artisan queue:work
```

To compile type-checked production assets locally (`tsc && vite build`):

```bash
npm run build
```

### 6. Local Verification Scripts

Verification scripts live in `tests/` as standalone CLI PHP scripts (no PHPUnit or Pest dependency is configured in `composer.json`):

```bash
# Document PDF pipeline audit (Resume templates, Certificate PDF + QR, Syllabus PDF, Offer Letter PDF)
php tests/test_all_document_downloads.php

# Targeted module & workflow verifications
php tests/test_certificate_service.php
php tests/test_qr_service.php
php tests/test_syllabus_service.php
php tests/test_offer_letter_system.php
php tests/test_release1_public_brand.php
php tests/test_release2_legal_policies.php
php tests/test_release3_support_system.php
```

> Confirm PHP CLI has `gd` enabled (`php -m | grep -i gd`, or pass `-d extension=gd` where needed on Windows XAMPP) when running PDF/signature checks.

---

## Project Structure

```text
internproven/
├── app/
│   ├── Console/Commands/       # Sitemap, IndexNow, offer-letter backfill & launch commands
│   ├── Http/
│   │   ├── Controllers/        # Public/, Auth/, Student/, Admin/, HomeController, SkillPassportController
│   │   └── Middleware/         # CanonicalHost, SecurityHeaders (CSP/HSTS), HandleInertiaRequests, Role guards
│   ├── Jobs/                   # SendOfferLetterJob (queued async delivery)
│   ├── Mail/                   # Offer letter & support notification mailables
│   ├── Models/                 # 18 Eloquent models (User, Internship, Task, Submission, Certificate, etc.)
│   ├── Policies/               # Resource authorization policies (IDOR defense)
│   ├── Rules/                  # Custom validation rules (NoLongWords)
│   ├── Services/               # PDF, QR, Signature GD, CurriculumVersioning, Payment, SkillPassport, SEO
│   └── Support/                # BrandAsset, CanonicalUrl, Seo helpers
├── config/                     # branding, dompdf, mail, resend, seo, session
├── database/
│   ├── migrations/             # 29 timestamped schema migrations
│   └── seeders/                # Core & specialized curriculum seeders
├── docs/                       # Consolidated Markdown documentation & README SVG assets (`docs/assets/`)
├── public/
│   ├── fonts/                  # Web-served Playfair Display & Plus Jakarta Sans TTF fonts
│   └── images/                 # Public branding marks & clean certificate background artwork
├── resources/
│   ├── css/                    # Tailwind CSS & typography rules
│   ├── js/
│   │   ├── components/         # Branding, CertificatePreviewCard, Homepage, Layout & Task UI components
│   │   ├── layouts/            # PublicLayout, student-layout, admin-layout
│   │   ├── pages/              # Inertia pages across public/, auth/, student/, admin/
│   │   └── types/              # TypeScript interfaces for Inertia, Resume, Certificate, etc.
│   └── views/                  # Blade root (app.blade.php), PDF templates & email templates
├── routes/
│   ├── web.php                 # Public, auth, student+verified, resume, and admin routes
│   └── console.php             # Daily sitemap:generate --indexnow schedule
├── storage/fonts/              # DomPDF bundled static TTF directory & metric cache
└── tests/                      # Standalone PHP CLI verification suites
```

---

## Security, Privacy & Implementation Notes

### Security & Access Controls

- **Role & Policy Authorization:** Routes are segmented across `public`, `auth`, `student` + `verified`, `enrolled` (Resume Builder gating), and `admin` middleware, reinforced with resource Policies (`ResumePolicy`, `SubmissionPolicy`, `CertificatePolicy`, `NotificationPolicy`, `SupportTicketPolicy`).
- **Private Disk Isolation:** Student deliverables, payment receipt screenshots, resume passport photos, generated offer-letter PDFs, and admin signatures are saved under `storage/app/private/` outside `public/` and streamed only after IDOR ownership or role checks.
- **Upload Hardening:** Deliverable uploads reject dangerous executable/script extensions, enforce a `10 MB` cap, and verify true content MIME headers using `finfo_file()`. Administrative file downloads explicitly normalize and check `realpath()` roots against directory traversal (`..`).
- **HTTP Hardening & Rate Limiting:** `SecurityHeaders` enforces `Strict-Transport-Security`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, and Content Security Policies (`object-src 'none'`). Sensitive endpoints (auth forms, verification lookups, submissions, ticket replies) apply Laravel route throttles.
- **Public Verification & SEO Hygiene:** `CanonicalHostMiddleware` normalizes `www.` traffic with 301 redirects, `SeoController` outputs dynamic `robots.txt` and `sitemap.xml` excluding all private workspaces (`/admin/`, `/dashboard`, `/tasks/`, `/submissions/`, `/support/`), and public Skill Passports sanitize rendered content (`DOMPurify`) and respect privacy toggles.

### Important Implementation Notes

- **Human Evaluation & Verification Model:** Assignment evaluations and manual QR payment approvals are reviewed and actioned by administrators; there is no automated AI grading or automated payment gateway webhook integration.
- **Certificate Issuance:** Completing and approving milestones updates enrollment completion progress; certificates can be issued programmatically via `CertificateService::issueForEnrollment()` or by an administrator through the Credentials Ledger (`CertificateWorkflowController::issue()`).
- **GDPR / Data Minimization on Verification:** Public `/verify/{credentialId}` displays credential authenticity metadata without exposing private contact details, payment history, or unrelated student records.
- **Runtime Dependencies:** Certificate PDF rendering (`Playfair Display` / `Plus Jakarta Sans`), signature alpha cleaning, and PNG QR generation rely on the PHP `gd` extension being active and `storage/fonts/` remaining writable by the PHP process.

---

## Roadmap, Contributing & License

### Planned Enhancements

- Optional automated payment gateway webhook integration alongside the existing manual QR verification workflow.
- Direct PHPUnit/Pest test runner integration to complement the current standalone CLI PHP verification scripts.
- Automated batch-completion triggers and expanded instructor analytics inside the Admin Console.
- Richer curriculum analytics and student cohort pacing metrics.

### Contributing

1. Review the [architecture](#architecture) and [local setup guide](#getting-started) before making changes.
2. Create a focused feature branch from `main` without committing `.env` files, uploaded student artifacts, or generated DomPDF font cache files.
3. Run `npm run build` (`tsc && vite build`) and the relevant `tests/test_*.php` verification scripts to confirm TypeScript compilation, Blade caching (`php artisan view:cache`), and PDF rendering before opening a pull request.

### License & Official Links

- **License Metadata:** Declared as **MIT** inside [`composer.json`](composer.json) *(no separate `LICENSE` file is currently committed at repository root)*.
- **Official Website:** [https://internproven.in/](https://internproven.in/)
- **Help & Contact Portal:** [https://internproven.in/help](https://internproven.in/help)
- **Credential Registry:** [https://internproven.in/verify](https://internproven.in/verify)

---

<div align="center">
  <strong>InternProven</strong> — Learn • Build • Grow · <a href="https://internproven.in/">internproven.in</a>
</div>
