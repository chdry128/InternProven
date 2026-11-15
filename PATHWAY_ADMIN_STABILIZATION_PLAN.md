# Pathway Admin Portal — Stabilization & Implementation Plan

**Objective:** Transform the Pathway Admin Portal into an enterprise-grade evaluation and program management system with real deliverable inspection, a 4-level review queue hierarchy, zero mock data, and comprehensive test coverage.

---

## Phase Breakdown & Todo Roadmap

### Phase 1: Audit & Architectural Specification (Completed)
- [x] Audit existing admin controllers (`SubmissionReviewController`, `ProgramManagementController`, `CertificateWorkflowController`).
- [x] Inspect existing React components (`ReviewQueue.tsx`, `ReviewDetail.tsx`, `ProgramsList.tsx`, `ProgramDetail.tsx`, `CertificatesLedger.tsx`).
- [x] Audit database schemas (`users`, `enrollments`, `internships`, `tasks`, `submissions`, `certificates`).
- [x] Verify current test suite pass rate (64/64 tests passing).
- [x] Publish `PATHWAY_ADMIN_AUDIT_REPORT.md`.

---

### Phase 2: Deliverable Inspection & Secure Download Pipeline (Bug 1 Fix)
- [ ] **Task 2.1:** Register route `GET /admin/submissions/{id}/download` in `routes/web.php` with `['auth', 'admin']` middleware.
- [ ] **Task 2.2:** Implement `download(Request $request, string $id)` in `SubmissionReviewController.php`:
  - Enforce server-side admin role check.
  - Locate submission and inspect `submission_payload` for `filePath`, `fileUrl`, or `fileName`.
  - Validate file existence in `Storage::disk('local')`.
  - Prevent directory traversal attacks by validating resolved realpath.
  - Deliver file with appropriate MIME headers and sanitised filename.
- [ ] **Task 2.3:** Enhance `resources/js/pages/admin/ReviewDetail.tsx`:
  - Normalize payload keys (`githubUrl` / `repoUrl`, `filePath` / `fileUrl` / `fileName`, `writtenContent` / `content` / `answerText`, `notes` / `summary` / `explanation`).
  - Replace JavaScript `alert()` with real download button linking to `/admin/submissions/${submission.id}/download`.
  - Provide download buttons for `spreadsheet` and `cybersecurity_report` files.
  - Render secure external link for GitHub repositories (`target="_blank" rel="noopener noreferrer"`).
  - Add inline code syntax viewer with line count and copy button.
  - Display reviewer name dynamically based on logged-in admin.

---

### Phase 3: 4-Level Review Queue Hierarchy (Bug 2 Fix)
- [ ] **Task 3.1:** Update `SubmissionReviewController@index`:
  - **Level 1 (Student Directory):** When no student parameter is provided, fetch all students (`role: student`) with:
    - Enrolled internships count.
    - Pending reviews count (`whereIn('status', ['submitted', 'under_review'])`).
    - Approved tasks count.
    - Revisions needed count (`revision_requested`).
    - Support search by name/email, status filtering, and pagination.
  - **Level 2 (Selected Student):** When `?student={userId}` is provided:
    - Fetch student details.
    - Fetch all student enrollments with progress percentage, completed tasks count, pending reviews, and revision requests.
  - **Level 3 (Selected Internship):** When `?student={userId}&internship={internshipId}` is provided:
    - Fetch student details, program details, and ALL tasks for that program.
    - Map each task to the student's submission record (or lack thereof) with statuses: `Approved`, `Under Review`, `Submitted`, `Revision Requested`, `Not Started`.
    - Provide submission ID link for direct transition to Level 4.
  - **Flat Feed View:** Maintain `?view=feed` to allow administrators to switch back to the global submissions stream if desired.
- [ ] **Task 3.2:** Redesign `resources/js/pages/admin/ReviewQueue.tsx`:
  - Build Level 1 View: Student Directory cards and table with badges for pending reviews, approved milestones, and revision needs.
  - Build Level 2 View: Student profile banner and enrolled programs grid with progress bars and action buttons.
  - Build Level 3 View: Internship syllabus task matrix displaying every task, status badge, submission dates, and direct "Evaluate" buttons.
  - Implement full breadcrumb navigation (`Review Queue` > `Student Name` > `Program Title`).
  - Integrate search and status tab filtering across all views.

---

### Phase 4: Layout & Admin Identity Stabilization
- [ ] **Task 4.1:** Update `resources/js/layouts/admin-layout.tsx`:
  - Read authenticated admin user from `usePage().props.auth.user`.
  - Dynamically display the admin's actual name and computed initials.
  - Remove hardcoded "Dr. Aruna Shakya" and "AS".
- [ ] **Task 4.2:** Ensure active navigation state correctly highlights current admin section (`programs`, `submissions`, `certificates`).

---

### Phase 5: Automated Testing & Security Verification
- [ ] **Task 5.1:** Expand `tests/run_tests.php` to include:
  - Admin Review Queue Level 1 Student Directory data integrity assertions.
  - Admin Review Queue Level 2 Student Enrolled Programs assertions.
  - Admin Review Queue Level 3 Internship Task Matrix assertions.
  - Admin Review Queue Level 4 Submission Detail and Rubric assertions.
  - Admin Deliverable Download endpoint security checks (admin 200, student 403, guest 302, nonexistent 404).
  - Directory traversal prevention check.
  - Admin evaluation workflow (Approval + Revision request with database state assertion).
- [ ] **Task 5.2:** Run full test suite and ensure zero regressions across both Student and Admin portals.
- [ ] **Task 5.3:** Execute TypeScript validation (`npx tsc --noEmit`) and Vite production build (`npm run build`).

---

### Phase 6: Final Report & Acceptance Verification
- [ ] **Task 6.1:** Verify all 29 acceptance criteria from the master prompt.
- [ ] **Task 6.2:** Produce `PATHWAY_ADMIN_STABILIZATION_REPORT.md`.

