# INTERNPROVEN — PHASE 15 GIT CHANGE OWNERSHIP MATRIX
**Exhaustive File-by-File Classification & Overlap Analysis**

- **Date:** November 24, 2026
- **Base Commit:** `4c643ce` (`origin/main`)
- **Inspection Scope:** 20 Modified Tracked Files + 31 Untracked Files/Directories (51 Total)
- **Methodology:** AST diff inspection, seeder code analysis, commit history tracing

---

## 1. Classification Categories

Every modified and untracked file has been investigated and mapped to one or more of the following 11 functional domains:
1. **Curriculum Implementation** (12-program task definitions, rubrics, syllabi)
2. **Phase 14 Remediation** (Tier normalization, 60-pt threshold, overview restoration, template upgrades)
3. **Responsive UI Overhaul** (Mobile layout adjustments, padding, drawer states)
4. **SEO Implementation** (Sitemap, canonical tags, Course schema, meta cards)
5. **Submission/Review Workflow** (Task submission state machine, review detail, universal submission handler)
6. **Offer-Letter/Certificate Functionality** (Offer letter issuing, verification, PDF generation)
7. **Tests and Verification Scripts** (Automated regression suites, download checks, integrity scripts)
8. **Documentation/Reports** (Audit reports, implementation logs, phase documentation)
9. **Generated Artifacts/Screenshots** (Build caches, test screenshots)
10. **Existing Pre-existing Changes** (Unstaged work from earlier approved initiatives)
11. **Unknown Ownership** (Changes requiring user clarification)

---

## 2. Modified Tracked Files Matrix (20 Files)

| File Path | Primary Category | Secondary Category | Originating Phase / Feature | Overlap & Preservation Analysis | Release Recommendation |
| :--- | :--- | :--- | :--- | :--- | :---: |
| `app/Http/Controllers/Admin/ProgramManagementController.php` | Curriculum Implementation | Submission/Review Workflow | Phase 1–5 / Curriculum Expansion | Adds `background_context`, `submission_config`, and 100-pt rubric validation defaults. Clean, non-destructive. | **INCLUDE** |
| `app/Http/Controllers/Student/TaskWorkspaceController.php` | Submission/Review Workflow | Phase 14 Remediation | Phase 5 / Phase 14 | Adds `downloadTemplate()` endpoint and universal payload parsing (`requires_file`, `requires_link`, file upload handling). | **INCLUDE** |
| `app/Models/Internship.php` | Phase 14 Remediation | Curriculum Implementation | Phase 14 Remediation | Adds `getOverviewAttribute(): string` fallback accessor so `$internship->overview` gracefully returns `description`. | **INCLUDE** |
| `database/seeders/AccountingCurriculumSeeder.php` | Curriculum Implementation | Phase 14 Remediation | Phase 4 / Phase 14 | 10 assignments, 100-pt rubrics, 60 passing score. Populates `final_project_title`. | **INCLUDE (Via Migration)** |
| `database/seeders/BusinessResearchCurriculumSeeder.php` | Curriculum Implementation | Phase 14 Remediation | Phase 3 / Phase 14 | 10 assignments, 100-pt rubrics, 60 passing score. Populates `final_project_title`. | **INCLUDE (Via Migration)** |
| `database/seeders/CybersecurityCurriculumSeeder.php` | Curriculum Implementation | Phase 14 Remediation | Phase 5 / Phase 14 | 10 assignments, 100-pt rubrics, 60 passing score. Populates `final_project_title`. | **INCLUDE (Via Migration)** |
| `database/seeders/DataAnalysisCurriculumSeeder.php` | Curriculum Implementation | Phase 14 Remediation | Phase 2 / Phase 14 | 10 assignments, 100-pt rubrics, 60 passing score. Populates `final_project_title`. | **INCLUDE (Via Migration)** |
| `database/seeders/DigitalMarketingCurriculumSeeder.php` | Curriculum Implementation | Phase 14 Remediation | Phase 9 / Phase 14 | 10 assignments, 100-pt rubrics, 60 passing score. Normalizes `academic_tier` to `'bachelor'`. | **INCLUDE (Via Migration)** |
| `database/seeders/WebDevelopmentCurriculumSeeder.php` | Curriculum Implementation | Phase 14 Remediation | Phase 1 / Phase 14 | 10 assignments, standardized from 70 to 60 passing score. Populates `final_project_title`. | **INCLUDE (Via Migration)** |
| `public/sitemap.xml` | SEO Implementation | Curriculum Implementation | SEO Release / Phase 14 | Re-generated to include all 12 published programs and syllabi with `lastmod: 2026-11-24`. | **INCLUDE** |
| `resources/fonts/material-symbols-outlined.woff2` | Responsive UI Overhaul | Curriculum Implementation | Mobile Perf / Phases 6–12 | Font binary updated (125.6 KB $\to$ 132.4 KB) to incorporate icon ligatures for Science, Robotics, and Marketing. | **INCLUDE** |
| `resources/js/components/dashboard/recommended-internships.tsx` | Responsive UI Overhaul | Curriculum Implementation | Mobile UI / Phase 12 | Case-insensitive icon resolution supporting new disciplines (`science`, `business`, `ai`, `marketing`). | **INCLUDE** |
| `resources/js/components/internships/internship-card.tsx` | Responsive UI Overhaul | Curriculum Implementation | Mobile UI / Phase 12 | Case-insensitive icon resolver, prevents ligature text-transform bugs, shrinks icon container. | **INCLUDE** |
| `resources/js/layouts/admin-layout.tsx` | Responsive UI Overhaul | Submission/Review Workflow | Mobile UI Overhaul | Mobile drawer touch-target improvements and slide-out navigation enhancements. | **INCLUDE** |
| `resources/js/pages/admin/ReviewDetail.tsx` | Submission/Review Workflow | Responsive UI Overhaul | Quality Overhaul / Phase 13 | Specific revision instructions for students (3-part prompt), rubric point recalculation. | **INCLUDE** |
| `resources/js/pages/student/SubmissionDetailAndFeedback.tsx` | Submission/Review Workflow | Responsive UI Overhaul | Quality Overhaul / Phase 13 | Rubric score breakdown display, status badge color formatting, responsive padding. | **INCLUDE** |
| `resources/js/pages/student/TaskWorkspace.tsx` | Submission/Review Workflow | Phase 14 Remediation | Phases 5–12 / Phase 14 | Standardizes passing score fallback to 60; integrates universal submission handler for all 12 programs. | **INCLUDE** |
| `resources/js/types/task.ts` | Submission/Review Workflow | Curriculum Implementation | Phase 5 / Universal Submissions | Defines `UniversalSubmissionConfig` interface and adds it to `TaskSubmissionConfig` union. | **INCLUDE** |
| `routes/web.php` | Submission/Review Workflow | Curriculum Implementation | Phase 14 Remediation | Registers `GET /tasks/templates/{filename}` endpoint for student workspace template downloads. | **INCLUDE** |
| `tests/test_all_document_downloads.php` | Tests and Verification | Offer-Letter/Certificate | Phase 14 Remediation | Adjusts minimum size threshold for classic resume template assertion from 2,000B to 1,000B. | **INCLUDE (Test Only)** |

---

## 3. Untracked Files Matrix (31 Items)

| Item Path | Functional Domain | Sub-Category | Purpose & Content | Release Recommendation |
| :--- | :--- | :--- | :--- | :---: |
| `database/seeders/AIWorkflowAutomationCurriculumSeeder.php` | Curriculum Implementation | Seeder | Phase 11 seeder: 10 assignments, 100-pt rubrics, 60 passing score. | **INCLUDE (Via Migration)** |
| `database/seeders/AutonomousRoboticsCurriculumSeeder.php` | Curriculum Implementation | Seeder | Phase 10 seeder: 10 assignments, `academic_tier = 'bachelor'`, 60 passing score. | **INCLUDE (Via Migration)** |
| `database/seeders/BiologyResearchCurriculumSeeder.php` | Curriculum Implementation | Seeder | Phase 6 seeder: 8 assignments for +2 Science, `academic_tier = 'junior'`, 60 passing score. | **INCLUDE (Via Migration)** |
| `database/seeders/EnvironmentalResearchCurriculumSeeder.php` | Curriculum Implementation | Seeder | Phase 7 seeder: 8 assignments for +2 Science, `academic_tier = 'junior'`, 60 passing score. | **INCLUDE (Via Migration)** |
| `database/seeders/MathematicsAnalyticsCurriculumSeeder.php` | Curriculum Implementation | Seeder | Phase 8 seeder: 8 assignments, 1,295-char overview, `academic_tier = 'junior'`, 60 passing score. | **INCLUDE (Via Migration)** |
| `database/seeders/UIUXDigitalProductDesignCurriculumSeeder.php` | Curriculum Implementation | Seeder | Phase 12 seeder: 10 assignments, 100-pt rubrics, 60 passing score. | **INCLUDE (Via Migration)** |
| `resources/js/components/tasks/submission-form-universal.tsx` | Submission/Review Workflow | Frontend Component | **CRITICAL RUNTIME COMPONENT:** Universal form handling file uploads, links, code, and notes. Required by `TaskWorkspace.tsx`. | **MUST INCLUDE** |
| `storage/` (`storage/app/templates/*`) | Curriculum Implementation | Storage Assets | 8 upgraded templates (PDF, DOCX, XLSX, MD) + starter files across 12 programs. Required for `/tasks/templates/{filename}`. | **PACKAGE IN STORAGE RELEASE** |
| `tests/test_phase14_curriculum_integrity.php` | Tests and Verification | Test Script | 35-assertion automated test suite verifying all 12 programs, 114 tasks, and rubrics. | **INCLUDE IN TEST SUITE** |
| `tests/test_phase14_student_admin_regression.php` | Tests and Verification | Test Script | 21-assertion end-to-end regression test suite verifying 14-step student and 10-step admin lifecycles. | **INCLUDE IN TEST SUITE** |
| `public/screenshots/` | Generated Artifacts | Screenshots | Visual regression audit screenshots from mobile UI overhaul. | **EXCLUDE FROM RELEASE** |
| `INTERNPROVEN_12_PROGRAM_CURRICULUM_MATRIX.md` | Documentation/Reports | Audit Report | Phase 13 master matrix of all 12 programs. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `INTERNPROVEN_AUDIT_FINDINGS_AND_SEVERITY.md` | Documentation/Reports | Audit Report | Phase 13 findings ledger. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `INTERNPROVEN_FINAL_FIX_ROADMAP.md` | Documentation/Reports | Audit Report | Phase 13 remediation roadmap. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `INTERNPROVEN_PHASE_13_MASTER_AUDIT_REPORT.md` | Documentation/Reports | Audit Report | Phase 13 master audit report. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `INTERNPROVEN_SECURITY_AND_PRIVACY_AUDIT.md` | Documentation/Reports | Audit Report | Phase 13 security and storage audit report. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `INTERNPROVEN_SUBMISSION_AND_WORKFLOW_AUDIT.md` | Documentation/Reports | Audit Report | Phase 13 submission workflow audit report. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_6_BIOLOGY_LIFE_SCIENCE_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 6 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_7_ENVIRONMENTAL_SCIENCE_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 7 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_8_MATHEMATICS_APPLIED_DATA_ANALYTICS_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 8 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_9_DIGITAL_MARKETING_GROWTH_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 9 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_10_AUTONOMOUS_ROBOTICS_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 10 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_11_AI_BUSINESS_WORKFLOW_AUTOMATION_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 11 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_12_UI_UX_DIGITAL_PRODUCT_DESIGN_IMPLEMENTATION_REPORT.md` | Documentation/Reports | Implementation Report | Phase 12 completion documentation. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_14_BASELINE_AND_CHANGE_LOG.md` | Documentation/Reports | Remediation Report | Phase 14 baseline and modification history. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_14_CURRICULUM_INTEGRITY_RESULTS.md` | Documentation/Reports | Remediation Report | Phase 14 curriculum integrity verification output. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_14_REMAINING_FINDINGS.md` | Documentation/Reports | Remediation Report | Phase 14 post-remediation advisory ledger. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_14_REMEDIATION_REPORT.md` | Documentation/Reports | Remediation Report | Phase 14 finding-by-finding remediation evidence. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_14_STUDENT_ADMIN_REGRESSION_RESULTS.md` | Documentation/Reports | Remediation Report | Phase 14 regression workflow verification evidence. | **EXCLUDE FROM PROD BUILD (Git Doc)** |
| `PHASE_14_TEST_EXECUTION_LOG.md` | Documentation/Reports | Remediation Report | Phase 14 test execution commands and logs. | **EXCLUDE FROM PROD BUILD (Git Doc)** |

---

## 4. Overlapping Changes & Multi-Feature File Analysis

Special scrutiny was applied to files where changes from multiple phases intersect:

### 1. `resources/js/pages/student/TaskWorkspace.tsx`
- **Intersection:** Contains (1) Responsive UI padding fixes from the mobile overhaul, (2) Universal submission form integration from Phase 5/11/12, and (3) Passing score fallback changed from 70 to 60 in Phase 14 (`line 551`).
- **Resolution:** All three feature sets are tightly complementary. The universal form handles all submission configurations, and the fallback to 60 guarantees alignment with the platform rubric standard. **Must be included in its entirety.**

### 2. `app/Http/Controllers/Student/TaskWorkspaceController.php`
- **Intersection:** Contains (1) Transactional submission concurrency locking from the quality overhaul, (2) Flexible payload extraction for links/files, and (3) The `downloadTemplate` method added for curriculum asset distribution.
- **Resolution:** Non-conflicting. Enhances student submission robustness while enabling template downloads. **Must be included in its entirety.**

### 3. `resources/fonts/material-symbols-outlined.woff2`
- **Intersection:** Contains the OpenType GSUB subset created in the mobile performance release (125.6 KB), augmented with additional glyphs and ligatures during Phases 6–12 (132.4 KB).
- **Resolution:** Fully backwards-compatible superset. Includes all original 154 icons plus new icons (`science`, `psychology`, `precision_manufacturing`, `campaign`). **Must be included.**

---

## 5. Unknown Ownership & Disputed Items
**Zero files** have unknown ownership. Every file has been traced to a specific curriculum phase, quality overhaul, mobile responsive update, or audit deliverable.
