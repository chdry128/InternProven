# INTERNPROVEN — AUDIT FINDINGS AND SEVERITY REGISTRY
**Platform-Wide Curriculum & Quality Audit (Phase 13)**

This document catalogs all technical, architectural, structural, and content findings identified during the comprehensive Phase 13 platform audit. Each finding includes formal evidence, impact analysis, assigned severity, recommended remediation steps, and verification acceptance criteria.

---

## 1. Findings Summary Matrix

| Finding ID | Component | Summary | Severity | Remediation Priority |
| :--- | :--- | :--- | :---: | :---: |
| **FINDING-CAT-01** | Catalog / Query Filtering | Non-standard `academic_tier` strings break tier filtering on explore page | **HIGH** | **P0 (Release Blocker)** |
| **FINDING-CURR-01** | Curriculum / Evaluation | Passing score discrepancy (Phase 1 = 70 vs. Phases 2–12 = 60; UI fallback 70) | **MEDIUM** | **P1 (Pre-Staging Gate)** |
| **FINDING-CURR-02** | Catalog / Database Record | Empty string in `overview` column for `int_jr_math_02` (Mathematics) | **MEDIUM** | **P1 (Pre-Staging Gate)** |
| **FINDING-OPS-01** | Ops / Local Database | 8 legacy test enrollments in local DB missing offer letters | **MEDIUM** | **P1 (Pre-Staging Gate)** |
| **FINDING-DATA-01** | Database Schema / Models | Nullable optional columns (`curriculum_connections`, `final_project_title`) | **LOW** | **P2 (Backlog Polish)** |
| **FINDING-TMPL-01** | Storage / Assets | 6 starter templates have minimal placeholder content (< 200 bytes) | **LOW** | **P2 (Backlog Polish)** |

---

## 2. Detailed Findings Itemization

### FINDING-CAT-01: Inconsistent Academic Tier Strings Break Catalog Filtering
- **Component:** `app/Http/Controllers/Student/InternshipController.php` & `internships.academic_tier` column
- **Severity:** **HIGH**
- **Discovery Date:** 2026-11-23
- **Description:**  
  The internship exploration catalog supports tab filtering by academic tier (`all`, `junior`, `bachelor`). In `InternshipController.php:37`, the controller executes:
  ```php
  $selectedTier = $request->query('tier', 'all');
  if ($selectedTier === 'junior') {
      $query->where('academic_tier', 'junior');
  } elseif ($selectedTier === 'bachelor') {
      $query->where('academic_tier', 'bachelor');
  }
  ```
  However, the `academic_tier` column in the database contains mixed, non-standard string formats:
  - `int_jr_bio_03` & `int_jr_env_01` use `'junior'` (Matches filter)
  - `int_jr_math_02` uses `'+2 Science / Grade 11-12'` (Fails filter)
  - `int_mkt_05` uses `'Undergraduate / +2 / Early Career'` (Fails both filters)
  - `int_nc5aghbm` uses `'Undergraduate / Engineering / +2 Science'` (Fails both filters)
- **Evidence:**  
  ```sql
  SELECT id, slug, academic_tier FROM internships WHERE status = 'published';
  -- Result:
  -- int_jr_math_02 | mathematics-data-analytics           | +2 Science / Grade 11-12
  -- int_mkt_05     | digital-marketing-internship         | Undergraduate / +2 / Early Career
  -- int_nc5aghbm   | autonomous-robotics-embedded-systems | Undergraduate / Engineering / +2 Science
  ```
- **Impact Assessment:**  
  When high school (+2) students click the "Junior (+2)" filter tab on the `/internships` explore page, the Mathematics & Applied Data Analytics internship vanishes from the results, despite being an 8-task curriculum tailored specifically for Grade 11–12 students. Similarly, Robotics and Marketing fail to appear under either bachelor or junior filters.
- **Recommended Correction:**  
  1. Standardize the database values in `academic_tier` to canonical keys: `'junior'` and `'bachelor'`.
  2. For display purposes, use a dedicated accessor or existing display columns (`target_audience` or a frontend label helper) so students see the descriptive "+2 Science / Grade 11–12" badge in the UI while query filtering remains deterministic.
  3. Update `InternshipController.php` to handle multi-tier programs if a program belongs to both categories (e.g. `whereIn('academic_tier', ...)`).
- **Verification Test:**  
  Issue request `GET /internships?tier=junior`. Assert that `mathematics-data-analytics`, `biology-life-science-research`, and `environmental-science-sustainability-research` all return in the JSON collection.

---

### FINDING-CURR-01: Passing Score Discrepancy & Frontend Fallback Mismatch
- **Component:** `tasks.submission_config['passing_score']` & `resources/js/pages/student/TaskWorkspace.tsx`
- **Severity:** **MEDIUM**
- **Discovery Date:** 2026-11-23
- **Description:**  
  There is a policy inconsistency regarding task passing scores:
  1. **Phase 1 (Web Development):** All 10 tasks specify `passing_score = 70`.
  2. **Phases 2 through 12 (11 Programs, 104 Tasks):** All specify `passing_score = 60`.
  3. **Frontend Component:** In `TaskWorkspace.tsx:551`, the fallback displays:
     ```tsx
     Passing Score: {activeTask.submissionConfig?.passing_score || 70} / {totalRubricPoints}
     ```
     If a task were ever missing `submission_config.passing_score`, it would display "70" instead of the standard "60".
- **Evidence:**  
  Database inspection confirms:
  - `int_fe_01` (10 tasks): `passing_score: 70`
  - All other 104 tasks: `passing_score: 60`
- **Impact Assessment:**  
  Students in Web Development are held to a 70% threshold, whereas students in Software/Robotics/AI and Business are evaluated at 60%. While mentor grading is currently decision-based (`approved` vs `revision_requested`), displaying disparate standards across tracks causes student confusion.
- **Recommended Correction:**  
  1. Align all 12 programs to the platform standard passing score of **60/100** (or intentionally document the 70/100 threshold for engineering tracks if desired).
  2. Update `TaskWorkspace.tsx:551` to fallback to `60` instead of `70` (`activeTask.submissionConfig?.passing_score ?? 60`).
- **Verification Test:**  
  Query all tasks in DB and verify `submission_config->passing_score` equals 60. Inspect task workspace UI to verify "Passing Score: 60 / 100".

---

### FINDING-CURR-02: Missing Overview Field in Mathematics Program Record
- **Component:** `internships.overview` column (`int_jr_math_02`)
- **Severity:** **MEDIUM**
- **Discovery Date:** 2026-11-23
- **Description:**  
  The `overview` text field for the Mathematics & Applied Data Analytics internship (`int_jr_math_02`) contains an empty string (`""`), whereas all other 11 programs have detailed 2–3 paragraph narrative overviews explaining the simulated enterprise context and role expectations.
- **Evidence:**  
  ```php
  $p = Internship::find('int_jr_math_02');
  echo strlen($p->overview); // Outputs: 0
  ```
- **Impact Assessment:**  
  On the public internship detail page (`/internships/mathematics-data-analytics`), the Program Overview section renders empty or truncated compared to other programs, reducing institutional presentation quality.
- **Recommended Correction:**  
  Populate `overview` via a targeted migration or seeder update using the validated curriculum description established in the Phase 8 documentation.
- **Verification Test:**  
  Assert `strlen(Internship::find('int_jr_math_02')->overview) > 200`.

---

### FINDING-OPS-01: Legacy Unissued Offer Letters on Local Test Fixtures
- **Component:** Local database `enrollments` table & `OfferLetter` relationship
- **Severity:** **MEDIUM**
- **Discovery Date:** 2026-11-23
- **Description:**  
  The automated verification suite detected 8 enrollment records created during previous manual test cycles (such as `abhay@example.com` and `progress_student@internproven.local`) that do not possess associated `OfferLetter` records.
- **Evidence:**  
  Output of `php artisan offer-letters:backfill --dry-run`:
  `Found 8 enrollment(s) missing an offer letter (Enrollment IDs: 543, 544, 545, 546, 547, 548, 549, 550).`
- **Impact Assessment:**  
  If a student logs into one of these 8 historical local test enrollments and navigates to `/offer-letters`, the UI may report an unissued state or show a missing offer letter badge.
- **Recommended Correction:**  
  Execute `php artisan offer-letters:backfill` during the Phase 14 staging preparation to guarantee 100% offer letter coverage across all active enrollments.
- **Verification Test:**  
  Run `php artisan offer-letters:backfill --dry-run` and assert 0 unassigned enrollments found.

---

### FINDING-DATA-01: Nullable Optional Columns Across Earlier Seeders
- **Component:** `internships` table schema
- **Severity:** **LOW**
- **Discovery Date:** 2026-11-23
- **Description:**  
  Columns such as `curriculum_connections`, `final_project_title`, `next_task_id`, and `next_task_title` were introduced in later database migrations (Phases 6–10). Earlier programs (Phases 1–5) have `NULL` values in these columns.
- **Evidence:**  
  Programs `int_fe_01`, `int_biz_03`, `int_cyber_02`, `int_data_06`, `int_acc_04` have `null` for `curriculum_connections` and `final_project_title`.
- **Impact Assessment:**  
  These columns are optional metadata fields. The application code safely handles null values with fallback defaults. There is zero runtime exception risk.
- **Recommended Correction:**  
  Backfill descriptive titles for `final_project_title` (e.g., "Full-Stack E-Commerce Capstone", "Comprehensive Financial Reporting Package") for aesthetic consistency.
- **Verification Test:**  
  Verify all published internships have non-null string values for `final_project_title`.

---

### FINDING-TMPL-01: Minimal Starter Template Footprints on Select Tasks
- **Component:** `storage/app/templates/`
- **Severity:** **LOW**
- **Discovery Date:** 2026-11-23
- **Description:**  
  While all 175 referenced template files exist on disk with 0 missing files, approximately 6 templates have file sizes under 250 bytes (e.g. `Technical_README_and_Fix_Summary_Template.md` [153 bytes], `Final_Project_Report_Template.docx` [214 bytes], `Project_Requirements_Specification_Template.docx` [253 bytes]).
- **Evidence:**  
  Directory listing indicates minimal starter stubs created in Phase 1 before rich binary document generators were standardized in Phases 4–12.
- **Impact Assessment:**  
  Students downloading these specific templates receive a basic text heading stub rather than a structured multi-section document model.
- **Recommended Correction:**  
  Upgrade these 6 legacy templates to rich multi-page starter documents matching the depth of templates created in Phases 4–12.
- **Verification Test:**  
  Verify all `.docx` and `.xlsx` templates exceed 1,000 bytes.
