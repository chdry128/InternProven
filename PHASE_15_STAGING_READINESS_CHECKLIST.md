# INTERNPROVEN — PHASE 15 STAGING READINESS CHECKLIST
**Comprehensive Pre-Flight, Verification & Quality Sign-Off Checklist**

- **Date:** November 24, 2026
- **Target Environment:** Staging / Controlled Acceptance Environment
- **Auditor:** Antigravity Autonomous Systems Directorate
- **Status:** **CHECKLIST ESTABLISHED — READY FOR STAGING VERIFICATION**

---

## 1. Host Server & Runtime Prerequisites

| Item # | Verification Check | Required Specification | Verification Method | Status |
| :-: | :--- | :--- | :--- | :---: |
| **1.1** | **PHP Version** | PHP 8.2 or PHP 8.3 (`^8.2` in `composer.json`) | `php -v` | [ ] PENDING STAGING CHECK |
| **1.2** | **PHP Extensions** | `pdo_mysql`, `gd`, `zip`, `fileinfo`, `mbstring`, `bcmath`, `curl`, `xml` | `php -m` | [ ] PENDING STAGING CHECK |
| **1.3** | **PHP Memory Limit** | `memory_limit >= 256M` (for DomPDF rendering) | `php -i \| grep memory_limit` | [ ] PENDING STAGING CHECK |
| **1.4** | **Upload Limits** | `upload_max_filesize >= 25M`, `post_max_size >= 25M` | `php -i \| grep upload_max` | [ ] PENDING STAGING CHECK |
| **1.5** | **Execution Time** | `max_execution_time >= 60` | `php -i \| grep max_execution` | [ ] PENDING STAGING CHECK |
| **1.6** | **Nginx Max Body** | `client_max_body_size 25M;` in Nginx configuration | `nginx -T \| grep client_max` | [ ] PENDING STAGING CHECK |
| **1.7** | **Supervisor Daemon**| `pathway-worker:*` managed and running | `supervisorctl status` | [ ] PENDING STAGING CHECK |
| **1.8** | **Storage Symlink** | `public/storage` symlinked to `storage/app/public` | `ls -l public/storage` | [ ] PENDING STAGING CHECK |

---

## 2. Release Artifacts & Codebase Pre-Flight

| Item # | Verification Check | Required Specification | Verification Method | Status |
| :-: | :--- | :--- | :--- | :---: |
| **2.1** | **Untracked Form Component** | `submission-form-universal.tsx` included in release package | File exists in `resources/js/components/tasks/` | [ ] PENDING STAGING CHECK |
| **2.2** | **Frontend Production Build** | `public/build/` freshly compiled without TypeScript/Vite errors | Check bundle timestamps and asset hashes | [ ] PENDING STAGING CHECK |
| **2.3** | **Offline WOFF2 Font** | `material-symbols-outlined.woff2` (132.4 KB) bundled in release | Check file size in `public/build/assets/` | [ ] PENDING STAGING CHECK |
| **2.4** | **Starter Templates** | All 8 upgraded Web Dev templates + datasets in `storage/app/templates/` | `ls -la storage/app/templates/` | [ ] PENDING STAGING CHECK |
| **2.5** | **Template Download Route**| `GET /tasks/templates/{filename}` registered | `php artisan route:list --name=tasks.template` | [ ] PENDING STAGING CHECK |
| **2.6** | **Passing Score Fallback** | `TaskWorkspace.tsx` line 551 defaults to 60 | Code inspect | [ ] PENDING STAGING CHECK |
| **2.7** | **Overview Accessor** | `app/Models/Internship.php` defines `getOverviewAttribute` | Code inspect | [ ] PENDING STAGING CHECK |

---

## 3. Database & Seeder Pre-Flight

| Item # | Verification Check | Required Specification | Verification Method | Status |
| :-: | :--- | :--- | :--- | :---: |
| **3.1** | **Pre-Deployment Backup**| Full mysqldump gzip captured and verified restorable | `gzip -t backup.sql.gz` | [ ] PENDING STAGING CHECK |
| **3.2** | **No Raw Destructive Seeders**| Ensure raw `db:seed` with `delete()` statements is NOT run | Use `Deploy12ProgramCurriculumDataMigration` | [ ] PENDING STAGING CHECK |
| **3.3** | **Database Migration** | `php artisan migrate --force` executed cleanly | Check `migrations` table | [ ] PENDING STAGING CHECK |
| **3.4** | **Published Programs Count**| Exactly 12 published internships in database | `SELECT COUNT(*) FROM internships WHERE status='published'` | [ ] PENDING STAGING CHECK |
| **3.5** | **Junior Tier Programs** | Exactly 3 programs (`biology`, `environmental`, `mathematics`) | `WHERE academic_tier='junior'` | [ ] PENDING STAGING CHECK |
| **3.6** | **Bachelor Tier Programs**| Exactly 9 programs | `WHERE academic_tier='bachelor'` | [ ] PENDING STAGING CHECK |
| **3.7** | **Published Tasks Count** | Exactly 114 tasks associated with published programs | `SELECT COUNT(*) FROM tasks WHERE ...` | [ ] PENDING STAGING CHECK |
| **3.8** | **Passing Score Alignment**| Exactly 114 tasks configured with `passing_score = 60` | JSON extract on `submission_config` | [ ] PENDING STAGING CHECK |
| **3.9** | **Rubric Point Sum** | Exactly 114 tasks have rubrics summing to 100 points | Verified via automated test | [ ] PENDING STAGING CHECK |
| **3.10**| **Draft Isolation** | Program `int_unt1phgp` (slug `testing`) hidden from public | Public GET returns HTTP 404 | [ ] PENDING STAGING CHECK |

---

## 4. End-to-End Staging Acceptance Tests (Live Verification)

Execute these live user journey workflows on the staging environment:

### Student Lifecycle Smoke Tests
- [ ] **Catalog Discovery:** Visit `/explore?tier=all` (12 programs), `/explore?tier=junior` (3 programs), `/explore?tier=bachelor` (9 programs).
- [ ] **Program Detail Page:** Visit `/internships/mathematics-data-analytics`. Verify 1,295-char overview, syllabus, mentor info, and capstone title.
- [ ] **Enrollment & Offer Letter:** Enroll a test student. Verify offer letter issued, QR code generated, and PDF downloaded from `/student/offer-letter/{token}/download`.
- [ ] **Sequential Locking:** In Task Workspace, verify Task 1 is unlocked and Task 2 is locked.
- [ ] **Template Download:** Download starter template from Task 1. Verify valid file downloaded from `storage/app/templates/`.
- [ ] **Task Submission:** Submit Task 1 using the universal form (upload file, enter repository URL, add notes). Verify submission status transitions to `pending_review`.
- [ ] **Locked Task Protection:** Attempt to submit locked Task 2 directly via URL or API. Verify HTTP 403 Forbidden is returned.

### Admin Review & Progression Smoke Tests
- [ ] **Review Queue:** Login as admin. Verify pending submission appears in `/admin/reviews?status=pending`.
- [ ] **Rubric Grading (Failing):** Grade with score < 60 (e.g., 55). Verify status transitions to `needs_revision` and Task 2 remains locked for the student.
- [ ] **Rubric Grading (Passing):** Re-grade revised submission with score >= 60 (e.g., 75). Verify status transitions to `approved`.
- [ ] **Sequential Unlocking:** Return to student workspace. Verify Task 2 is now unlocked and accessible for submission.
- [ ] **Progress Recalculation:** Verify enrollment progress updates accurately (e.g., $1/8 = 12.5\%$ or $1/10 = 10\%$).
- [ ] **Audit Trail:** Check `/admin/audit-logs`. Verify administrative grading action is logged with timestamp, user ID, and resource ID.

---

## 5. Staging Sign-Off Decision

- **Pre-Flight Infrastructure:** Verified / Pending
- **Database Safety:** Verified / Pending
- **Curriculum Integrity:** Verified / Pending
- **Workflow Regression:** Verified / Pending

**Staging Acceptance Sign-Off:**  
*Authorized Lead Engineer:* _______________________________  
*Date of Sign-off:* _______________________________  
*Verdict:* **READY FOR PRODUCTION ROLLOUT / DEFECTS NOTED**
