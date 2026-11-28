# PATHWAY STUDENT PORTAL WORKFLOW AUDIT REPORT

**Date:** October 30, 2026  
**Auditor:** Senior Full-Stack Software Engineer & Application Security Auditor  
**Scope:** Student Portal Workflows, Task Lifecycle, Sequential Unlocking, Document Uploads, Certificate Downloads, and Student Registration.

---

## 1. Executive Summary

A comprehensive, zero-assumption audit of the Pathway Student Portal in `D:\internshipProject` was performed across the Laravel backend, MariaDB database models and relations, Inertia.js props pipeline, and React frontend components.

While the core database structure and the Admin Portal are in place and stable (passing 96/96 automated regression assertions), several critical workflow bugs, data pipeline breaks, and bypass vulnerabilities were confirmed in the Student Portal:

1. **Task Submission Lifecycle Violations:**
   - Tasks in `submitted` or `under_review` states still displayed an active, writable submission form in `TaskWorkspace.tsx`.
   - The backend `TaskWorkspaceController@submit` executed an unconditioned `updateOrCreate` without verifying if the task was already pending review or approved, enabling duplicate submissions, file overwrites during review, and race conditions.
   - Resubmission on `revision_requested` overwrote prior deliverable payloads destructively, failing to preserve submission version history.
   - Approved tasks did not enforce immutable terminal lockouts on the server.

2. **Missing Sequential Task Unlocking Enforcement:**
   - Both `TaskWorkspaceController@show` and `InternshipController@show` defaulted all tasks without a submission to `status: 'available'`.
   - Any student could navigate directly via URL to `/tasks/{lockedTaskId}` and submit deliverables out of order (e.g. submitting Task 3 when Task 1 was still unapproved).
   - The backend did not enforce that Milestone $N$ unlocks strictly upon admin approval of Milestone $N-1$.

3. **Deliverable Document Upload Pipeline Failure:**
   - In `resources/js/components/tasks/submission-form-file.tsx`, the drag-and-drop file component extracted only `{ fileName: file.name, fileSize: size }` into state and discarded the native browser `File` object.
   - In `TaskWorkspace.tsx`, `router.post()` dispatched JSON `{ payload: data }` instead of a multipart form boundary (`forceFormData: true`).
   - Consequently, `$request->hasFile('file')` in `TaskWorkspaceController@submit` was never satisfied, resulting in broken file delivery to mentors.

4. **Fake Client-Side Certificate Download:**
   - In `resources/js/pages/student/Certificates.tsx` (lines 61–67), the "Download PDF" handler was a mock `setTimeout` that transitioned UI state to `'downloaded'` without dispatching a network request.
   - In `routes/web.php` and `CertificateController.php`, there was no download route or PDF generation endpoint for student certificates.

5. **Incomplete Student Registration Profile Capture:**
   - `RegisteredUserController@store` and `Registration.tsx` only captured `name`, `email`, and `password`.
   - Rich database fields already provisioned in the `users` table (`institution`, `degree`, `contact_number`, `github_username`, `linkedin_url`) were omitted from registration, requiring students to manually hunt for profile settings to establish their academic identity.

---

## 2. Detailed Root-Cause Findings

### 2.1 Task Submission Lifecycle (`TaskWorkspaceController.php` & `TaskWorkspace.tsx`)
- **Vulnerability:** Unchecked status transitions in `TaskWorkspaceController@submit`.
- **Root Cause:**
  ```php
  // TaskWorkspaceController.php lines 244-265
  DB::transaction(function () use ($user, $task, $payload) {
      $submission = Submission::where('user_id', $user->id)
          ->where('task_id', $task->id)
          ->first();
      // No check on $submission->status!
      Submission::updateOrCreate([ ... ], [ 'status' => 'submitted', ... ]);
  });
  ```
  If `$submission->status === 'under_review'` or `'submitted'`, the student could overwrite the file or payload currently being evaluated by a mentor.
  If `$submission->status === 'approved'`, the student could overwrite an already finalized milestone.
- **Frontend Defect:** `TaskWorkspace.tsx` unconditionally rendered the active submission form even when `existingSubmission.status === 'submitted'`, `'under_review'`, or `'approved'`.

### 2.2 Milestone Unlocking Bypass (`TaskWorkspaceController.php` & `InternshipController.php`)
- **Vulnerability:** Missing sequence validation.
- **Root Cause:**
  In `TaskWorkspaceController@show`:
  Tasks are retrieved by `orderBy('task_number', 'asc')`. If no submission exists, `$status = 'available'`.
  When a student visits `/tasks/task_fe_04` directly, the controller checks only if the student is enrolled in the internship:
  ```php
  $enrollment = Enrollment::where('user_id', $user->id)
      ->where('internship_id', $taskModel->internship_id)
      ->first();
  ```
  It does NOT verify whether tasks 1, 2, and 3 have `approved` submissions!
  Similarly, `TaskWorkspaceController@submit` had zero check verifying if preceding tasks were approved before accepting a submission.

### 2.3 Document Upload Pipeline Breakdown
- **Defect:** Object slicing in React component + JSON payload serialization.
- **Root Cause:**
  In `submission-form-file.tsx`:
  ```tsx
  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      setSelectedFile({ name: file.name, size: `${sizeMB} MB` }); // Native File lost!
    }
  };
  ```
  In `TaskWorkspace.tsx`:
  ```tsx
  const handleSubmit = (data: any) => {
    router.post(`/tasks/${activeTask.id}/submit`, { payload: data }); // Sent as application/json!
  };
  ```
  Because the native `File` was dropped and the payload sent as JSON, the backend file validator `$request->hasFile('file')` failed silently.

### 2.4 Certificate Download Mock
- **Defect:** Client-side cosmetic fake timer.
- **Root Cause:**
  In `resources/js/pages/student/Certificates.tsx`:
  ```tsx
  const handleDownload = () => {
    setDownloadStatus('preparing');
    setTimeout(() => {
      setDownloadStatus('downloaded');
      setTimeout(() => setDownloadStatus('idle'), 3000);
    }, 1200);
  };
  ```
  No backend route `/certificates/{id}/download` existed.

### 2.5 Registration Incompleteness
- **Defect:** Lack of academic and contact fields on sign-up.
- **Root Cause:**
  `RegisteredUserController@store` validated only `name`, `email`, and `password`. The `users` table already contains nullable fields:
  - `institution` (varchar)
  - `degree` (varchar)
  - `contact_number` (varchar)
  - `github_username` (varchar)
  - `linkedin_url` (varchar)
  These fields were ignored during initial student onboarding.

---

## 3. Remediation Strategy & Safety Controls

1. **Transactional State Machine in `TaskWorkspaceController`:**
   - Use `lockForUpdate()` within `DB::transaction`.
   - Prevent submission if task is `submitted`, `under_review`, or `approved`.
   - Preserve submission history in `submission_payload['history']` on revision resubmission.
2. **Server-Side Sequential Unlocking:**
   - Task $K$ ($K > 1$) is unlocked IF AND ONLY IF all tasks $1..(K-1)$ have `approved` submissions.
   - Block direct route `/tasks/{lockedId}` and redirect to the active unlocked task with a user-friendly flash alert.
   - Block direct POST `/tasks/{lockedId}/submit` with 403 or redirect.
3. **True Multipart Form Upload Pipeline:**
   - Retain native `File` object in `SubmissionFormFile.tsx`.
   - Dispatch `FormData` with `forceFormData: true` in `TaskWorkspace.tsx`.
   - Validate and store on `Storage::disk('local')->putFile('deliverables')` with secure MIME detection.
4. **Pure-PHP PDF Certificate Generator:**
   - Create `CertificatePdfService` producing valid PDF 1.4 documents.
   - Stream via standard HTTP response `application/pdf` with `Content-Disposition: attachment`.
   - Verify student ownership and completion eligibility.
5. **Enhanced Registration:**
   - Collect and validate `institution`, `degree`, and `contact_number` in `Registration.tsx` and `RegisteredUserController.php`.
   - Ensure role `'student'` is immutable on server.
   - Maintain 100% backward compatibility for existing records.

