# INTERNPROVEN — FINAL FIX ROADMAP
**Staging Acceptance & Production Readiness (Phase 14 Release Gate)**

- **Date:** November 23, 2026
- **Target Phase:** Phase 14 (Controlled Staging Deployment & Acceptance)
- **Status:** **APPROVED AUDIT BLUEPRINT**

---

## 1. Release Gate Strategy

The Phase 13 audit confirmed that the InternProven platform architecture is stable, secure, highly performant, and pedagogically sound. Zero critical security vulnerabilities or architectural flaws were found.

To achieve seamless transition to staging and production, the remediation items identified in [INTERNPROVEN_AUDIT_FINDINGS_AND_SEVERITY.md](file:///d:/internshipProject/INTERNPROVEN_AUDIT_FINDINGS_AND_SEVERITY.md) are structured into three distinct priority release gates:

```
[Phase 13 Audit Completed]
           │
           ▼
[P0 Gate: Pre-Staging Release Blockers] ──> Critical catalog filtering fixes
           │
           ▼
[P1 Gate: Staging Acceptance Quality Polish] ──> Passing score harmonization & metadata population
           │
           ▼
[Controlled Staging Deployment (Phase 14)] ──> Full regression testing in staging environment
           │
           ▼
[P2 Gate: Pre-Production Polish & Backlog] ──> Rich template expansions & cosmetic metadata
           │
           ▼
[Production Deployment Acceptance]
```

---

## 2. Prioritized Action Plan

### P0 — Release Blockers (Required Before Staging Deployment)

#### Task P0.1: Standardize `academic_tier` Database Column & Fix Filter Query
- **Target Finding:** `FINDING-CAT-01`
- **Files Affected:**
  - `database/seeders/InternshipJuniorSeeder.php` (or a targeted migration/update seeder)
  - `app/Http/Controllers/Student/InternshipController.php`
- **Technical Steps:**
  1. Author a dedicated database migration or data patch seeder `database/seeders/StandardizeAcademicTiersSeeder.php`.
  2. Normalize the `academic_tier` field values:
     - Update `int_jr_math_02` from `'+2 Science / Grade 11-12'` to `'junior'`.
     - Update `int_mkt_05` from `'Undergraduate / +2 / Early Career'` to `'bachelor'` (or configure multi-tier lookup).
     - Update `int_nc5aghbm` from `'Undergraduate / Engineering / +2 Science'` to `'bachelor'`.
  3. In `InternshipController.php:37`, ensure tier filtering seamlessly handles multi-tier associations if necessary:
     ```php
     if ($selectedTier === 'junior') {
         $query->where(function ($q) {
             $q->where('academic_tier', 'junior')
               ->orWhere('academic_tier', 'like', '%+2%');
         });
     } elseif ($selectedTier === 'bachelor') {
         $query->where(function ($q) {
             $q->where('academic_tier', 'bachelor')
               ->orWhere('academic_tier', 'like', '%undergraduate%');
         });
     }
     ```
  4. Ensure the display badge in the frontend continues to show "+2 Science / Grade 11–12" for junior programs.
- **Verification Criteria:**
  - `GET /internships?tier=junior` returns 3 programs: Biology, Environmental Science, and Mathematics.
  - `GET /internships?tier=bachelor` returns the 9 undergraduate tracks.

---

### P1 — Staging Acceptance Quality Polish (Execute in Phase 14 Early Sprint)

#### Task P1.1: Harmonize Milestone Passing Score to 60/100 Platform Standard
- **Target Finding:** `FINDING-CURR-01`
- **Files Affected:**
  - `database/seeders/InternshipCurriculumSeeder.php` (Web Dev tasks)
  - `resources/js/pages/student/TaskWorkspace.tsx`
- **Technical Steps:**
  1. Update the 10 tasks of `web-development-internship` (`int_fe_01`) so `submission_config['passing_score'] = 60`, matching all other 11 programs.
  2. In `TaskWorkspace.tsx:551`, update the fallback value from 70 to 60:
     ```tsx
     Passing Score: {activeTask.submissionConfig?.passing_score ?? 60} / {totalRubricPoints}
     ```
- **Verification Criteria:**
  - Run database query: `SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(submission_config, '$.passing_score')) FROM tasks;` -> Result: Exactly `[60]`.
  - Frontend task workspace displays "Passing Score: 60 / 100" consistently across all 12 programs.

#### Task P1.2: Populate Missing Overview Text on Mathematics Program
- **Target Finding:** `FINDING-CURR-02`
- **Files Affected:**
  - Database record for `int_jr_math_02` (`internships` table)
- **Technical Steps:**
  1. Populate `int_jr_math_02.overview` with the validated curriculum narrative:
     > "Welcome to the Mathematics & Applied Data Analytics Internship at Himalayan Insights Analytics (HIA). Designed specifically for Nepal's Grade 11–12 (+2) students, this 4-week program bridges theoretical high-school mathematics (probability, statistics, algebra) and practical data analytics. Working under the guidance of Er. Ritesh Sharma, you will explore real-world educational datasets, formulate measurable hypotheses, calculate statistical indices, identify linear correlations, and present executive evidence to institutional leaders."
- **Verification Criteria:**
  - Query `SELECT LENGTH(overview) FROM internships WHERE id = 'int_jr_math_02';` -> Exceeds 200 characters.
  - Navigate to `/internships/mathematics-data-analytics` and confirm rich overview renders.

#### Task P1.3: Execute Offer Letter Backfill Utility
- **Target Finding:** `FINDING-OPS-01`
- **Technical Steps:**
  1. Execute the built-in CLI artisan utility on the environment:
     ```bash
     php artisan offer-letters:backfill
     ```
  2. Verify that all 8 historical test enrollments receive official PDF offer letters in `storage/app/offer-letters`.
- **Verification Criteria:**
  - Running `php artisan offer-letters:backfill --dry-run` reports `Found 0 enrollment(s) missing an offer letter.`

---

### P2 — Future Enhancements & Pre-Production Polish (Backlog)

#### Task P2.1: Backfill Optional Descriptive Columns
- **Target Finding:** `FINDING-DATA-01`
- **Files Affected:** `internships` table
- **Technical Steps:**
  1. Provide meaningful strings for `final_project_title` across Programs 1–5 (e.g., "Full-Stack Himalayan Teas E-Commerce Platform", "SwasthaBite Market Entry Strategy & Playbook", etc.).
  2. Standardize `curriculum_connections` JSON array across earlier programs.
- **Verification Criteria:**
  - Zero null values in `final_project_title` across all 12 published programs.

#### Task P2.2: Expand Minimal Starter Templates to Rich Multi-Page Documents
- **Target Finding:** `FINDING-TMPL-01`
- **Files Affected:** `storage/app/templates/`
- **Technical Steps:**
  1. Upgrade the 6 minimal starter files (`Technical_README_and_Fix_Summary_Template.md`, `Final_Project_Report_Template.docx`, `Project_Requirements_Specification_Template.docx`, etc.) with comprehensive multi-heading guidelines, table frameworks, and evaluation checklists matching the depth of templates created in Phases 4–12.
- **Verification Criteria:**
  - All template files in `storage/app/templates` have file sizes greater than 1,000 bytes.

---

## 3. Staging Acceptance Checklist (Phase 14 Entry Gate)

Before deploying to staging, verify each of the following:

- [ ] **P0.1 Verified:** Junior filter displays all 3 junior programs (`biology-life-science-research`, `environmental-science-sustainability-research`, `mathematics-data-analytics`).
- [ ] **P1.1 Verified:** All 114 published tasks have passing score 60/100.
- [ ] **P1.2 Verified:** Mathematics internship has rich narrative overview text.
- [ ] **P1.3 Verified:** `offer-letters:backfill` runs with 0 missing letters.
- [ ] **Regression Suite:** `tests/test_seo_automation.php` passes with 74/74 checks.
- [ ] **Master Suite:** `tests/test_master_suite.php` passes with 14/14 checks.
- [ ] **Frontend Build:** `npm run build` compiles with 0 TypeScript/Vite errors.
- [ ] **Template Audit:** 175/175 distinct template files exist in `storage/app/templates`.
- [ ] **Rubric Balance:** 114/114 tasks total exactly 100 rubric points.
