# PATHWAY STUDENT PORTAL WORKFLOW STABILIZATION PLAN

**Date:** October 30, 2026  
**Objective:** Execute phased remediation of all Student Portal workflow defects, submission lifecycles, milestone sequencing, deliverable uploads, certificate streaming, and registration enhancements without regressions or database corruption.

---

## Phased Implementation Roadmap

### Phase 1: Task Submission Lifecycle & Transactional Lockout
- **Backend (`TaskWorkspaceController.php`):**
  - Wrap submission processing in `DB::transaction()` using `lockForUpdate()`.
  - Check current submission status:
    - If `submitted` or `under_review`: reject resubmission with error message ("This task is currently under mentor evaluation. Duplicate submissions are not permitted.").
    - If `approved`: reject resubmission with error message ("This task has already been evaluated and approved.").
    - If `revision_requested`: archive existing payload into `submission_payload['version_history']`, update status to `submitted`, and clear `revision_required`.
- **Frontend (`TaskWorkspace.tsx`):**
  - When `existingSubmission.status` is `submitted` or `under_review`: display an informative "Awaiting Mentor Evaluation" read-only panel with submission timestamps, deliverable details, and disable the input form.
  - When `approved`: display a "Milestone Approved" badge, grade/rubric results, mentor notes, and hide the submission form.
  - When `revision_requested`: display mentor revision feedback prominently and render the submission form unlocked for resubmission.

### Phase 2: Sequential Task Unlocking System
- **Backend (`TaskWorkspaceController.php` & `InternshipController.php`):**
  - Create milestone unlocking validation helper `isTaskUnlocked(User $user, Task $task)`:
    - Milestone 1 is unlocked by default for any enrolled student.
    - Milestone $K$ ($K > 1$) is unlocked IF AND ONLY IF all preceding milestones $1..(K-1)$ have `approved` submissions by this student in the same internship.
    - Tasks that are merely `submitted`, `under_review`, or `revision_requested` do NOT unlock subsequent tasks.
  - In `TaskWorkspaceController@show`:
    - Calculate unlocked status for all tasks in the internship.
    - If student requests a locked task via `/tasks/{id}`, abort access, redirect to the highest unlocked task, and set a flash warning ("Milestone locked. Complete and receive mentor approval on previous milestones to unlock this task.").
  - In `TaskWorkspaceController@submit`:
    - If task is locked, abort submission with 403 Forbidden.
  - In `InternshipController@show`:
    - Return precise status (`locked`, `available`, `in_progress`, `submitted`, `revision_requested`, `approved`) for each task in the syllabus.
- **Frontend (`TaskWorkspace.tsx` & `InternshipDetail.tsx`):**
  - Visually distinguish locked tasks with lock icons, subdued opacity, and disabled navigation links.

### Phase 3: Deliverable Document Upload Pipeline Fix
- **Frontend Component (`submission-form-file.tsx`):**
  - Store the real `File` object in state (`rawFile: File | null`).
  - Update `onSubmit` callback to pass `{ file: rawFile, fileName, fileSize, notes }`.
  - Validate file extensions (`.pdf, .docx, .xlsx, .zip, .txt, .png, .jpg, .jpeg`) and max size (15MB).
- **Workspace Page (`TaskWorkspace.tsx`):**
  - In `handleSubmit(data)`: if `data.file` is present, construct multipart request via `router.post(..., data, { forceFormData: true })`.
- **Backend (`TaskWorkspaceController.php`):**
  - Safely validate incoming uploaded file: `mimes:pdf,docx,xlsx,zip,txt,png,jpg,jpeg|max:15360`.
  - Store file securely on `local` disk under `deliverables/`.
  - Store filename, file size, relative path, and MIME type in `submission_payload`.
  - Ensure student can download own file (`/submissions/{id}/download`) and admin can download from evaluation console (`/admin/submissions/deliverable/{id}`).

### Phase 4: Certificate Generation & Download Pipeline
- **PDF Service (`app/Services/CertificatePdfService.php`):**
  - Implement a pure-PHP standards-compliant PDF 1.4 generator.
  - Render high-resolution certificate canvas with Pathway header, decorative vector borders, student name, internship title, total hours, credential ID, verification URL, issue date, and director signature block.
- **Controller & Routes (`CertificateController.php` & `routes/web.php`):**
  - Add route `GET /certificates/{id}/download` with student auth middleware.
  - Verify student ownership (`certificate->user_id === auth()->id()`).
  - Verify internship completion status.
  - Stream valid PDF response with `Content-Type: application/pdf` and `Content-Disposition: attachment; filename="Pathway-Certificate-{id}.pdf"`.
- **Frontend (`Certificates.tsx`):**
  - Replace fake `setTimeout` with direct download action navigating to `/certificates/${activeCert.id}/download`.
  - Display clear disabled state if internship is incomplete.

### Phase 5: Student Registration Form Audit & Enhancement
- **Backend (`RegisteredUserController.php`):**
  - Add validation for `institution` (required), `degree` (required), `contact_number` (string/nullable), `github_username` (string/nullable), `linkedin_url` (url/nullable).
  - Explicitly force `'role' => 'student'`.
  - Persist fields into `users` table.
- **Frontend (`Registration.tsx`):**
  - Add clean, responsive form inputs matching the Pathway design system for Institution, Degree, Contact Number, and optional profile links.
  - Maintain compatibility with existing accounts.

### Phase 6: Dashboard, Workspace, Regression Testing & Verification
- **Dashboard & Workspaces:**
  - Verify dashboard progress bar reflects approved tasks only.
  - Verify multi-internship isolation.
  - Verify notifications trigger on submission and review with valid links.
- **Test Suite (`tests/run_tests.php`):**
  - Add comprehensive automated test scenarios verifying all phases.
  - Verify zero regressions on Admin Portal.
  - Run frontend build `npm run build` and TypeScript check.

