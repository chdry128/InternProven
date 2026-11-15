# Pathway V1 — Admin Portal Comprehensive Audit Report

**Date:** October 30, 2026  
**Auditor:** Senior Full-Stack Software Engineer & Application Security Auditor  
**Scope:** Admin Portal Audit, Data Integrity, Deliverable Pipeline, & 4-Level Review Architecture  
**Target Environment:** Local PHP 8.2 / Laravel 12 / React + TypeScript / Inertia.js / MariaDB (XAMPP)  

---

## 1. Executive Summary

A comprehensive, read-only architectural audit of the Pathway Admin Portal was conducted to inspect all admin controllers, models, database schemas, API routes, and React components. 

The audit confirmed that while the basic CRUD flows and evaluation actions existed, significant architectural gaps and high-severity functional bugs were present:
1. **Critical Deliverable Inspection Failure (Bug 1):** In `resources/js/pages/admin/ReviewDetail.tsx`, file deliverable inspection was stubbed with a JavaScript `alert('Deliverable document: ...')`. No dedicated admin download route existed in `routes/web.php` for administrative inspection of deliverables.
2. **Review Queue Flat Hierarchy (Bug 2):** In `resources/js/pages/admin/ReviewQueue.tsx` and `SubmissionReviewController.php`, submissions were displayed in an unorganized flat table. Admins lacked a structured, hierarchical drill-down to inspect a student's entire portfolio, enrolled internships, and task progression matrix.
3. **Hardcoded Evaluator Identity in UI:** The admin navigation layout (`admin-layout.tsx`) hardcoded evaluator identity ("Dr. Aruna Shakya") instead of reading the authenticated admin's details from Inertia page props.
4. **Deliverable Payload Schema Inconsistencies:** Submissions across tasks use differing payload keys (`repoUrl` vs `githubUrl`, `writtenContent` vs `content`, `filePath` vs `fileUrl`), causing deliverable viewers to fail or render blank states.
5. **Security & Authorization Hardening:** While student route boundaries were protected, admin deliverable downloads lacked an isolated, sanitized download pipeline with path traversal safeguards.

---

## 2. Architecture & Route Mapping

### 2.1 Backend Admin Routes (`routes/web.php`)

All admin routes are registered under `Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])`.

| Route Name | Method | URI | Controller Action | Status & Notes |
|---|---|---|---|---|
| `admin.dashboard` | GET | `/admin` | `ProgramManagementController@index` | Maps to program listing |
| `admin.programs.index` | GET | `/admin/programs` | `ProgramManagementController@index` | Lists programs with counts |
| `admin.programs.store` | POST | `/admin/programs` | `ProgramManagementController@store` | Creates new internship |
| `admin.programs.show` | GET | `/admin/programs/{id}` | `ProgramManagementController@show` | Shows program, tasks, enrolled students |
| `admin.programs.update` | PATCH | `/admin/programs/{id}` | `ProgramManagementController@update` | Updates program details |
| `admin.programs.tasks.store` | POST | `/admin/programs/{id}/tasks` | `ProgramManagementController@storeTask` | Adds new task to program |
| `admin.tasks.update` | PATCH | `/admin/tasks/{taskId}` | `ProgramManagementController@updateTask` | Modifies existing task |
| `admin.submissions.index` | GET | `/admin/submissions` | `SubmissionReviewController@index` | **Gaps Found:** Flat list, no 4-level navigation |
| `admin.submissions.show` | GET | `/admin/submissions/{id}` | `SubmissionReviewController@show` | Shows evaluation console |
| `admin.submissions.evaluate` | POST | `/admin/submissions/{id}/evaluate` | `SubmissionReviewController@evaluate` | Approves or requests revisions |
| *Missing* | GET | `/admin/submissions/{id}/download` | *None* | **BUG 1:** Missing admin download route |
| `admin.certificates.index` | GET | `/admin/certificates` | `CertificateWorkflowController@index` | Certificates ledger |
| `admin.certificates.issue` | POST | `/admin/certificates/issue` | `CertificateWorkflowController@issue` | Manually issues credential |
| `admin.certificates.destroy` | DELETE | `/admin/certificates/{id}` | `CertificateWorkflowController@destroy` | Revokes certificate |

---

## 3. Detailed Bug & Gap Findings

### 3.1 BUG 1: Deliverable Inspection Failure & Missing Admin Download Pipeline
- **Observation:** In `resources/js/pages/admin/ReviewDetail.tsx` (lines 253-259), clicking "Inspect" on an uploaded file deliverable triggered:
  ```typescript
  onClick={() => alert(`Deliverable document: ${payload.fileName || 'file'}`)}
  ```
  Additionally, for `spreadsheet` and `cybersecurity_report` deliverables, no download or view action was rendered.
- **Root Cause:** No dedicated download controller action existed for admins in `SubmissionReviewController.php`, and `routes/web.php` only defined a student-scoped download route `/submissions/{id}/download`.
- **Payload Variance:** Deliverable payloads contain varying keys depending on task submission type:
  - GitHub: `payload.repoUrl` or `payload.githubUrl`
  - Written Text: `payload.writtenContent` or `payload.content` or `payload.answerText`
  - Files: `payload.filePath` or `payload.fileUrl` or `payload.fileName`
- **Impact:** Admins could not review or download actual student artifacts before approving or requesting revisions.

### 3.2 BUG 2: Lack of 4-Level Navigation Hierarchy in Review Queue
- **Observation:** `SubmissionReviewController@index` fetched all `Submission` records into a flat collection and passed it to `ReviewQueue.tsx`.
- **Requirements Gap:** The administrative evaluation workflow requires a 4-level hierarchical mental model:
  - **Level 1 — Student Directory:** List of students with aggregated metrics (enrolled programs, pending reviews, approved milestones, revisions needed) with filtering and search.
  - **Level 2 — Selected Student Profile & Enrolled Programs:** Detailed student overview showing all internships the student is currently enrolled in, completion %, and pending items.
  - **Level 3 — Selected Internship Task Matrix:** A complete matrix of all curriculum tasks for that internship, mapped against the student's submission status (`Not Started`, `In Progress`, `Submitted`, `Under Review`, `Revision Requested`, `Approved`).
  - **Level 4 — Task Submission Review Workspace:** The existing evaluation console (`/admin/submissions/{id}`) with real deliverable inspection, rubric scoring, and evaluation actions.
- **Impact:** Admins could not view a student's holistic progress, could not track unsubmitted milestones, and had to search through isolated submissions without curricular context.

### 3.3 Evaluation Identity Hardcoding
- **Observation:** `resources/js/layouts/admin-layout.tsx` lines 80-92 hardcoded "Dr. Aruna Shakya" and "AS".
- **Impact:** Any authenticated admin sees the hardcoded placeholder name rather than their own name, credentials, and avatar.

### 3.4 Data Integrity & Program Management
- `ProgramManagementController::index` correctly aggregates counts via `withCount(['tasks', 'enrollments'])`.
- `Task` creation via `storeTask` correctly increments `total_tasks` and does not generate phantom submissions or enrollments (Bug A verified eliminated).
- All metric calculations derive from real database relationships.

---

## 4. Remediation Strategy

1. **Implement Admin Deliverable Download Pipeline:**
   - Register `GET /admin/submissions/{id}/download` in `routes/web.php`.
   - Implement `download()` in `SubmissionReviewController.php` with:
     - Strict admin role verification.
     - Storage existence checks via `Storage::disk('local')`.
     - Realpath / directory traversal sanitization.
     - Proper MIME type headers and filename delivery.
   - Upgrade `ReviewDetail.tsx` to render real download links, inline code viewers, secure GitHub links, and structured previews.

2. **Implement 4-Level Review Architecture:**
   - Expand `SubmissionReviewController@index` to handle hierarchical query parameters:
     - No params: Returns Level 1 (Student Directory with real aggregates: enrolled count, pending reviews, approved tasks, revisions needed).
     - `?student={id}`: Returns Level 2 (Selected Student profile & all enrolled programs with progress stats).
     - `?student={id}&internship={id}`: Returns Level 3 (Complete task status matrix for that student and internship).
     - Preserve a "Global Feed" tab for admins wanting a flat submissions list.
   - Refactor `ReviewQueue.tsx` with responsive, accessible views for Levels 1, 2, and 3, complete with breadcrumbs, status badges, and direct links to Level 4.

3. **Admin Layout & User Identity Derivation:**
   - Dynamically extract authenticated user name and initials from Inertia page props `auth.user`.

4. **Expand Automated Regression Suite:**
   - Add automated assertions to `tests/run_tests.php` covering Level 1-4 data endpoints, download authorization, path traversal protection, and evaluation lifecycle.
   - Verify that all existing 64 student tests remain 100% green.

---

## 5. Conclusion

The audit identifies clear, actionable fixes that directly resolve the user's requirements without requiring destructive schema modifications or disrupting the working Student Portal.

