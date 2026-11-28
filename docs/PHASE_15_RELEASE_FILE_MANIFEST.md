# INTERNPROVEN — PHASE 15 RELEASE FILE MANIFEST
**Authoritative Deployment File Ledger & Ingestion Specification**

- **Date:** November 24, 2026
- **Release Target:** Staging Acceptance & 12-Program Curriculum Deployment
- **Repository Commit:** `4c643ce` (`origin/main`)
- **Package Strategy:** Segregated Application Bundle, Storage Asset Archive, and Scoped Data Migration

---

## 1. Release Manifest Summary

| Manifest Category | Total Files Inspected | Recommended for Release | Excluded / Deferred | Primary Risk Level |
| :--- | :---: | :---: | :---: | :---: |
| **Backend Code & Routing** | 4 | 4 | 0 | **LOW** |
| **Frontend Code & Types** | 6 | 6 | 0 | **LOW** |
| **Fonts & Public Assets** | 2 | 2 | 0 | **LOW** |
| **Curriculum Seeders** | 12 | 12 (Via Scoped Migration) | 0 | **MEDIUM (If run raw)** |
| **Storage Assets (Templates)** | 8+ | 8+ | 0 | **LOW** |
| **Test Suites** | 3 | 3 | 0 | **LOW** |
| **Documentation & Reports** | 19 | 0 (Retain in Git) | 19 | **LOW** |
| **Screenshots & Temp Artifacts** | 1 dir | 0 | 1 dir | **LOW** |

---

## 2. Granular Release File Ledger

### A. Backend Code, Routing & Models (Runtime Required)

| File Path | Status | Category | Runtime? | DB Req? | Test Only? | Risk Level | Recommendation | Rationale |
| :--- | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| `app/Http/Controllers/Admin/ProgramManagementController.php` | Modified | Backend Controller | **YES** | No | No | Low | **INCLUDE** | Validates `background_context`, `submission_config`, and 100-pt rubrics. |
| `app/Http/Controllers/Student/TaskWorkspaceController.php` | Modified | Backend Controller | **YES** | No | No | Low | **INCLUDE** | Implements `downloadTemplate()` and universal payload processing for student submissions. |
| `app/Models/Internship.php` | Modified | Eloquent Model | **YES** | No | No | Low | **INCLUDE** | Provides `getOverviewAttribute` fallback accessor so `$internship->overview` resolves cleanly. |
| `routes/web.php` | Modified | Application Routing | **YES** | No | No | Low | **INCLUDE** | Defines `GET /tasks/templates/{filename}` route for student starter template streaming. |

### B. Frontend Components, Pages & Types (Runtime Required)

| File Path | Status | Category | Runtime? | DB Req? | Test Only? | Risk Level | Recommendation | Rationale |
| :--- | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| `resources/js/components/tasks/submission-form-universal.tsx` | Untracked | React Component | **YES** | No | No | **HIGH (If missing)** | **MUST INCLUDE** | Universal submission form required by `TaskWorkspace.tsx`. If omitted, frontend build fails. |
| `resources/js/pages/student/TaskWorkspace.tsx` | Modified | Inertia Page | **YES** | No | No | Low | **INCLUDE** | Standardizes 60 passing score fallback and integrates universal submission form. |
| `resources/js/types/task.ts` | Modified | TypeScript Types | **YES** | No | No | Low | **INCLUDE** | Defines `UniversalSubmissionConfig` interface and updates union type. |
| `resources/js/components/dashboard/recommended-internships.tsx` | Modified | React Component | **YES** | No | No | Low | **INCLUDE** | Case-insensitive discipline icon resolver supporting new Science/Robotics programs. |
| `resources/js/components/internships/internship-card.tsx` | Modified | React Component | **YES** | No | No | Low | **INCLUDE** | Case-insensitive discipline icon resolver and prevents ligature text-transform styling bug. |
| `resources/js/layouts/admin-layout.tsx` | Modified | Inertia Layout | **YES** | No | No | Low | **INCLUDE** | Mobile responsive navigation drawer improvements and enlarged touch targets. |
| `resources/js/pages/admin/ReviewDetail.tsx` | Modified | Inertia Page | **YES** | No | No | Low | **INCLUDE** | Enhances revision request instructions prompt for reviewers with 3-part structured guidance. |
| `resources/js/pages/student/SubmissionDetailAndFeedback.tsx` | Modified | Inertia Page | **YES** | No | No | Low | **INCLUDE** | Displays detailed rubric criteria score breakdown and mentor remarks. |

### C. Public Assets, Fonts & SEO (Runtime Required)

| File Path | Status | Category | Runtime? | DB Req? | Test Only? | Risk Level | Recommendation | Rationale |
| :--- | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| `resources/fonts/material-symbols-outlined.woff2` | Modified | Font Binary | **YES** | No | No | Low | **INCLUDE** | Updated 132.4 KB font subset containing all 154+ application icons including Science and Robotics. |
| `public/sitemap.xml` | Modified | SEO XML | **YES** | No | No | Low | **INCLUDE** | Production XML sitemap listing all 12 published programs and syllabi with current `lastmod`. |

### D. Curriculum Seeders (Database Deployment)

> [!WARNING]
> Due to destructive `delete()` statements in 9 of the seeders targeting obsolete tasks, these seeders must be executed via the safe **Non-Destructive Data Migration** (`Deploy12ProgramCurriculumDataMigration.php`) or modified prior to running on production.

| File Path | Status | Category | Runtime? | DB Req? | Test Only? | Risk Level | Recommendation | Rationale |
| :--- | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| `database/seeders/WebDevelopmentCurriculumSeeder.php` | Modified | Seeder | No | **YES** | No | Low | **INCLUDE** | Updates Web Development tasks 1–10 to 60 passing score. Safe (checks `$hasSubs`). |
| `database/seeders/DataAnalysisCurriculumSeeder.php` | Modified | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 Data Analysis tasks, rubrics, and capstone title. Contains destructive delete on obsolete tasks. |
| `database/seeders/BusinessResearchCurriculumSeeder.php` | Modified | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 Business tasks, rubrics, and capstone title. Contains destructive delete on obsolete tasks. |
| `database/seeders/AccountingCurriculumSeeder.php` | Modified | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 Accounting tasks, rubrics, and capstone title. Remaps `task_a1gt2e4b` to `task_ac_01`. |
| `database/seeders/CybersecurityCurriculumSeeder.php` | Modified | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 Cybersecurity tasks, rubrics, and capstone title. Contains destructive delete on obsolete tasks. |
| `database/seeders/DigitalMarketingCurriculumSeeder.php` | Modified | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 Digital Marketing tasks, `tier = 'bachelor'`. Contains destructive delete on obsolete tasks. |
| `database/seeders/BiologyResearchCurriculumSeeder.php` | Untracked | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 8 Biology tasks, `tier = 'junior'`, 60 passing score. Contains destructive delete on obsolete tasks. |
| `database/seeders/EnvironmentalResearchCurriculumSeeder.php` | Untracked | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 8 Environmental tasks, `tier = 'junior'`, 60 passing score. Contains destructive delete on obsolete tasks. |
| `database/seeders/MathematicsAnalyticsCurriculumSeeder.php` | Untracked | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 8 Math tasks, 1,295-char overview, `tier = 'junior'`. Contains destructive delete on obsolete tasks. |
| `database/seeders/AutonomousRoboticsCurriculumSeeder.php` | Untracked | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 Robotics tasks, `tier = 'bachelor'`. Contains destructive delete on obsolete tasks. |
| `database/seeders/AIWorkflowAutomationCurriculumSeeder.php` | Untracked | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 AI Automation tasks, rubrics, capstone title. Contains destructive delete on obsolete tasks. |
| `database/seeders/UIUXDigitalProductDesignCurriculumSeeder.php` | Untracked | Seeder | No | **YES** | No | Medium | **INCLUDE (Scoped)** | 10 UI/UX Design tasks, rubrics, capstone title. Contains destructive delete on obsolete tasks. |

### E. Storage Assets & Starter Templates (Storage Release Required)

| File Path | Status | Category | Runtime? | DB Req? | Test Only? | Risk Level | Recommendation | Rationale |
| :--- | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| `storage/app/templates/Himalayan_Organic_Teas_Client_Brief.pdf` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded client brief (5,558 B) for Web Dev Task 1. |
| `storage/app/templates/Website_Sitemap_Reference_Example.pdf` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded sitemap example (17,798 B) for Web Dev Task 2. |
| `storage/app/templates/Homepage_Wireframe_Grid_Template.pdf` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded wireframe grid guide (12,118 B) for Web Dev Task 3. |
| `storage/app/templates/Website_QA_Checklist_and_Bug_Report_Template.pdf` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded QA protocol PDF (3,826 B) for Web Dev Task 8. |
| `storage/app/templates/Project_Requirements_Specification_Template.docx` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded SRS Word template (4,106 B) for Web Dev Task 1. |
| `storage/app/templates/Final_Project_Report_Template.docx` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded project handover report (3,728 B) for Web Dev Task 10. |
| `storage/app/templates/Website_QA_Checklist_and_Bug_Report_Template.xlsx` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded 20-test QA matrix (4,025 B) for Web Dev Task 8. |
| `storage/app/templates/Technical_README_and_Fix_Summary_Template.md` | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | Upgraded GitHub README template (5,963 B) for Web Dev Task 9. |
| `storage/app/templates/*` (All other program datasets & templates) | Untracked | Storage Asset | **YES** | No | No | Low | **INCLUDE** | All program datasets (CSV, XLSX, PDF) required by student workspace tasks. |

### F. Automated Test Suites & Regression Verification (Test Only)

| File Path | Status | Category | Runtime? | DB Req? | Test Only? | Risk Level | Recommendation | Rationale |
| :--- | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| `tests/test_phase14_curriculum_integrity.php` | Untracked | Test Script | No | No | **YES** | Low | **INCLUDE IN REPO** | 35-assertion automated curriculum and rubric integrity verification suite. |
| `tests/test_phase14_student_admin_regression.php` | Untracked | Test Script | No | No | **YES** | Low | **INCLUDE IN REPO** | 21-assertion end-to-end student and admin lifecycle regression suite. |
| `tests/test_all_document_downloads.php` | Modified | Test Script | No | No | **YES** | Low | **INCLUDE IN REPO** | Document generation pipeline verification for resumes, offers, and certificates. |

### G. Excluded Development & Temporary Artifacts (Do NOT Release)

| File / Directory Path | Reason for Exclusion |
| :--- | :--- |
| `public/screenshots/` | Internal testing screenshots generated during UI audit; not needed at runtime. |
| `storage/app/private/deliverables/` | Local student test uploads; must never be deployed to production. |
| `storage/app/private/offer-letters/` | Local generated test offer letter PDFs; production maintains its own private storage. |
| `storage/app/backups/pathway_db_backup_pre_beta.sql` | Local database backup; must not be included in deployment bundle. |
| `storage/logs/laravel.log` | Local error log; production has its own logging. |
| `scratch/` | Transient inspection and test scripts; development only. |
| `*.md` (Phase 13/14/15 root audit & implementation reports) | Documentation and governance reports; retained in Git repository, excluded from web deployment tarball. |

---

## 3. Recommended Release Packaging Structure

To guarantee reproducible, safe deployment:
1. **Application Git Release (`release_app_v2.tar.gz`):**  
   Contains all modified tracked files + `submission-form-universal.tsx` + seeders + tests. Built via `npm run build` so `public/build/` is compiled.
2. **Curriculum Storage Archive (`release_storage_templates.tar.gz`):**  
   Archive of `storage/app/templates/*` extracted directly to `/var/www/pathway/storage/app/templates/`.
3. **Curriculum Data Migration Script:**  
   Non-destructive data migration executing `updateOrCreate` without deletion statements.
