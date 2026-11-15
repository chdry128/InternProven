# PATHWAY STUDENT PORTAL WORKFLOW STABILIZATION REPORT

**Date:** October 30, 2026  
**Auditor:** Senior Full-Stack Software Engineer, Laravel Architect & Application Security Specialist  
**Repository:** `D:\internshipProject`  
**Test Suite Status:** 144 Passed, 0 Failed (100% Pass Rate)

---

## 1. Executive Summary

A comprehensive audit, defect remediation, and stabilization phase of the Pathway Student Portal was successfully conducted. All workflows specified in the Master Prompt have been stabilized with database-backed transactional integrity, strict server-side state machines, sequential milestone unlocking, true multipart document upload pipelines, standards-compliant PDF certificate generation and download streaming, and enhanced academic student registration.

Crucially:
- **Zero data loss:** No tables were truncated, no records were wiped, and no destructive migrations were run.
- **Admin Portal protected:** All Admin Portal workflows (evaluation console, review queue, curriculum management, deliverable downloads) remain 100% operational with 0 regressions.
- **Automated test suite expanded:** From 96 assertions to **144 comprehensive assertions**, covering all edge cases, bypass attempts, concurrency locks, IDOR prevention, and role escalation attacks.

---

## 2. Phase-by-Phase Implementation & Verification Matrix

| Phase | Description | Status | Verification Summary |
|---|---|---|---|
| **Phase 1** | Task Submission Lifecycle | **PASS** | Implemented row-locking concurrency checks in `TaskWorkspaceController@submit`. Single submission enforced; `submitted` and `under_review` lock the submission form; `approved` permanently disables resubmission; `revision_requested` unlocks the form while archiving version history in `submission_payload['version_history']`. |
| **Phase 2** | Sequential Task Unlocking System | **PASS** | Implemented `checkTaskUnlocked()` server-side helper. Milestone 1 unlocked by default; Milestone $N$ unlocks strictly when all preceding milestones $1..(N-1)$ have `approved` submissions. Direct URL navigation to `/tasks/{lockedId}` and direct POST submissions are blocked and redirected with informative flash warnings. Multi-internship isolation verified. |
| **Phase 3** | Deliverable Document Upload Pipeline | **PASS** | Fixed `SubmissionFormFile.tsx` to preserve native browser `File` objects. Updated `TaskWorkspace.tsx` to submit via multipart `FormData` with `forceFormData: true`. Backend validates MIME types (`pdf, doc, docx, txt, zip, png, jpg, jpeg`) up to 15MB and stores files safely in `storage/app/deliverables/`. Both student and admin download endpoints verified. |
| **Phase 4** | Certificate Generation & Download Pipeline | **PASS** | Created `CertificatePdfService.php` providing pure-PHP standards-compliant PDF 1.4 generation (valid header, catalog, pages, Type 1 fonts, graphic borders, and xref table). Added authenticated student route `/certificates/{id}/download` with strict ownership and milestone completion verification. Replaced cosmetic fake `setTimeout` in `Certificates.tsx` with direct file download streaming. |
| **Phase 5** | Student Registration Form Enhancement | **PASS** | Expanded `RegisteredUserController@store` and `Registration.tsx` to capture and validate `institution` (required), `degree` (required), `contact_number` (optional), `github_username` (optional), and `linkedin_url` (optional). Server-side role assignment strictly forces `role = 'student'` (preventing privilege escalation attacks). Existing user accounts remain 100% backward-compatible. |
| **Phase 6** | Dashboard, Workspace & Notifications | **PASS** | Verified progress metrics calculate strictly from approved milestones. Notification center generates valid links for submissions and review decisions. Verified clean Vite production build (`npm run build`) with 0 TypeScript errors. |

---

## 3. Detailed Technical Changes

### 3.1 Task Submission Lifecycle (`TaskWorkspaceController.php` & `TaskWorkspace.tsx`)
- **Row-level concurrency lock:** `Submission::where(...)->lockForUpdate()->first()` inside `DB::transaction()` prevents double-click and concurrent submission race conditions.
- **State machine transitions:**
  - `submitted` / `under_review`: Throws `DomainException('This task is currently awaiting mentor review. Duplicate submissions are not permitted.')`.
  - `approved`: Throws `DomainException('This milestone has already been evaluated and approved. Resubmission is disabled.')`.
  - `revision_requested`: Archives current attempt into `version_history`, resets `status` to `submitted`, and clears `revision_required`.
- **UI State Cards:**
  - `approved`: Displays "Milestone Approved" card with score percentage, evaluator feedback, and a button to advance to the next milestone.
  - `submitted` / `under_review`: Displays "Awaiting Evaluation" card with deliverable name, submission timestamp, and link to audit detail.
  - `locked`: Displays "Milestone Locked" card explaining that previous milestones must be approved first.

### 3.2 Sequential Milestone Task Unlocking (`TaskWorkspaceController.php` & `InternshipController.php`)
- **`TaskWorkspaceController::checkTaskUnlocked(int $userId, Task $task): bool`:**
  - Milestone 1 is always unlocked for enrolled students.
  - Milestone $N$ ($N > 1$) checks that all tasks in the same internship with `task_number < N` have submissions with `status = 'approved'` by the authenticated student.
  - Submissions in `submitted`, `under_review`, or `revision_requested` do NOT unlock subsequent tasks.
- **URL Tampering Protection:** If a student navigates directly to `/tasks/{lockedTaskId}`, `TaskWorkspaceController@show` intercepts the request and redirects to `getActiveUnlockedTask()` with flash warning:
  `"Milestone {taskNumber} is locked. You must receive mentor approval on previous milestones before accessing this task."`
- **Syllabus Synchronization:** `InternshipController@show` utilizes the exact same check to display milestones as `locked`, `available`, `submitted`, `under_review`, or `approved`, disabling clicks on locked milestones.

### 3.3 Deliverable Document Upload Pipeline (`submission-form-file.tsx` & `TaskWorkspace.tsx`)
- In `submission-form-file.tsx`: Retains native `File` object from both file input dialog and drag-and-drop events:
  ```tsx
  const [selectedFile, setSelectedFile] = useState<{ file: File; name: string; size: string } | null>(null);
  ```
- In `TaskWorkspace.tsx`: Inspects incoming data payload. If `data.file instanceof File`, dispatches multipart `FormData`:
  ```tsx
  router.post(`/tasks/${activeTask.id}/submit`, {
    file: data.file,
    notes: data.notes || '',
    fileName: data.fileName,
    fileSize: data.fileSize,
  }, { preserveScroll: true, forceFormData: true });
  ```
- In `TaskWorkspaceController.php`: Validates and persists:
  ```php
  $storedPath = $file->store('deliverables', 'local');
  ```
  Saves `filePath`, `fileName`, `fileSize`, and `mimeType` in `submission_payload`.

### 3.4 Official PDF Certificate Generator (`CertificatePdfService.php` & `CertificateController.php`)
- **Pure-PHP PDF 1.4 Architecture:**
  - Generates binary-standard `%PDF-1.4` document stream without external third-party Composer packages.
  - A4 Landscape (842 x 595 pt) geometry with double-line ornamental borders in Pathway brand colors (`#172B46` Navy and `#1D775B` Evergreen).
  - Emits proper `xref` table byte offsets, `/Root`, `/Pages`, and `/Trailer` sections.
  - Renders Recipient Name, Program Title, Discipline, Practical Hours, Credential ID, Verification URL, and Academic Directorate Signature block.
- **Controller Download Route:**
  - Route: `GET /certificates/{id}/download` (mapped to `CertificateController@download`).
  - Strict IDOR ownership check: Verifies `certificate->user_id === auth()->id()`.
  - Eligibility check: Verifies all milestone tasks for the program are completed and approved.
  - Streams binary response with `Content-Type: application/pdf` and `Content-Disposition: attachment; filename="Pathway-Certificate-{id}.pdf"`.

### 3.5 Student Registration Profile Enhancement (`RegisteredUserController.php` & `Registration.tsx`)
- Form inputs added for:
  - `institution` (required)
  - `degree` (required)
  - `contact_number` (optional, formatted tel)
  - `github_username` (optional)
  - `linkedin_url` (optional)
- Server-side validation and role protection:
  ```php
  $user = User::create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'role' => 'student', // Strict server-side role assignment
      'institution' => $request->institution,
      'degree' => $request->degree,
      'contact_number' => $request->contact_number,
      'github_username' => $request->github_username,
      'linkedin_url' => $request->linkedin_url,
  ]);
  ```

---

## 4. Test Suite Execution Results

Running `C:\xampp\php\php.exe tests/run_tests.php` produced the following results:

```
======================================================
TEST SUMMARY: 144 Passed, 0 Failed
======================================================
ALL REGRESSION AND BETA SECURITY TESTS PASSED PERFECTLY!
```

### Breakdown of Test Suites:
- **Sections 1–8:** Guest Redirection, Role Boundaries, Task Idempotency, Enrollment Scoping, Submission Lifecycle, IDOR & Deliverable Downloads, Public Verification (27 assertions) -> **PASS**
- **Sections 9–15:** Multi-enrolled Student Workflows, Syllabus Isolation, Program Switching, Zero-Submission States, Notification Persistence (35 assertions) -> **PASS**
- **Sections 16–17:** Admin Portal 4-Level Review Hierarchy, Deliverable Inspections, Milestone Editing & Deletion (34 assertions) -> **PASS**
- **Section 18:** Sequential Milestone Task Unlocking System (12 assertions) -> **PASS**
- **Section 19:** Task Submission Lifecycle & Concurrency Restrictions (11 assertions) -> **PASS**
- **Section 20:** Deliverable File Upload Pipeline & Storage (7 assertions) -> **PASS**
- **Section 21:** Official PDF Certificate Generation & Secure Download (10 assertions) -> **PASS**
- **Section 22:** Student Registration Form Expansion & Role Security (8 assertions) -> **PASS**

---

## 5. Manual Testing Guide for the User

You can test all student portal workflows manually using the following steps:

### A. Testing Sequential Unlocking & Task Submission
1. Navigate to `http://localhost:8000/login` and log in as a student (`abhay@example.com` / `secretpassword`).
2. Visit **My Internships** (`/my-internships`) and select **Frontend Web Development**.
3. Observe the syllabus on `/internships/frontend-development-internship`:
   - Milestone 1 is available/in-progress.
   - Milestone 2, 3, etc. are shown with the lock icon ("Locked") and cannot be navigated to.
4. Try to bypass by typing `http://localhost:8000/tasks/task_fe_02` directly in the browser address bar:
   - Notice that you are automatically redirected back to Milestone 1 with a yellow warning message.
5. In Milestone 1, upload a deliverable document (PDF, Word, or code) and click **Submit Document for Review**.
6. Once submitted:
   - Notice the form disappears and is replaced by the **Awaiting Evaluation** status card.
   - You cannot submit again or overwrite the document while review is pending.

### B. Testing Revision & Approval
1. Open another browser / incognito window, log in as admin (`admin@pathway.edu.np` / `secretpassword`), and navigate to `http://localhost:8000/admin/submissions`.
2. Locate the student's submission and click **Request Revision** with instructions (e.g. "Please add responsive styles").
3. Refresh the student window:
   - Notice the orange **Revision Requested by Mentor** banner with instructions.
   - The submission form is now unlocked for resubmission.
4. Resubmit the revision. Then, in the Admin portal, click **Approve Milestone**.
5. Refresh the student window:
   - Milestone 1 is now marked **Milestone Approved** with a permanent lock and evaluation score.
   - The **Proceed to Task 2** button appears.
   - Milestone 2 is now unlocked!

### C. Testing PDF Certificate Download
1. Navigate to `http://localhost:8000/certificates`.
2. Select an earned certificate (e.g., Business Strategy or completed program).
3. Click the **Download PDF** button:
   - The browser immediately downloads `Pathway-Certificate-PW-2026-BIZ-89421.pdf`.
   - Open the PDF in Chrome, Adobe Acrobat, or Edge to verify the layout, navy/evergreen border, student name, and verification link.
4. For an incomplete internship, notice the progress indicator and that certificate download is not offered until all milestones are approved.

### D. Testing Enhanced Registration
1. In an incognito window, go to `http://localhost:8000/register`.
2. Notice the academic fields: **College / University**, **Degree / Major**, **Phone number**, and **GitHub username**.
3. Register a new student account:
   - The account is created immediately with role `student`.
   - The student is redirected directly to their new personalized dashboard.

