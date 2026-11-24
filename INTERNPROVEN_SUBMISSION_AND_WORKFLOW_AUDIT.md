# INTERNPROVEN — SUBMISSION AND WORKFLOW AUDIT
**Platform-Wide Curriculum & Quality Audit (Phase 13)**

This document provides a comprehensive technical audit of the student submission pipeline, file handling and validation infrastructure, state machine concurrency controls, sequential gating logic, administrative evaluation workflows, progress recalculation, and credential issuance across all 12 programs.

---

## 1. Submission Formats and Modalities Across All 114 Tasks

The platform implements a flexible, multi-modal submission engine capable of accepting source code, live URLs, enterprise spreadsheets, academic manuscripts, CAD/circuit files, and Figma design boards.

### 1.1 Modality Breakdown
- **Document / Research Reports:** 59 tasks (51.8%) — `.pdf`, `.docx`, `.pptx`
- **Spreadsheets / Financial Models / Datasets:** 33 tasks (28.9%) — `.xlsx`, `.csv`
- **File Upload / Engineering Schematics:** 15 tasks (13.2%) — `.zip`, `.ino`, `.c`, `.cpp`, `.pcap`, `.sql`, `.json`
- **External Git Repository / Live URLs:** 6 tasks (5.3%) — GitHub URL, Vercel/Netlify live links
- **Interactive Code / Notebooks:** 1 task (0.9%) — `.ipynb`, inline queries

### 1.2 Constraint Breakdown
- `requires_file = true`: **107 tasks (93.9%)**
- `requires_file = false`: **7 tasks (6.1%)** (Web Dev milestones requiring pure GitHub repository and live web URLs)
- `requires_link = true`: **15 tasks (13.2%)** (Tasks requiring repository or Figma canvas links)
- `accepted_file_types`: Explicitly configured on 114 / 114 tasks (0 tasks with undefined file types).

---

## 2. Student End-to-End Submission Pipeline

The submission entry point resides in `app/Http/Controllers/Student/TaskWorkspaceController.php::submit`. The pipeline enforces 5 sequential stages of validation and state control:

```
[Student Submits Deliverable]
           │
           ▼
[1. Role & Enrollment Check] ──> Reject if user is not student or not enrolled in internship
           │
           ▼
[2. Sequential Milestone Lock Check] ──> checkTaskUnlocked(): Reject if any prior milestone is not approved
           │
           ▼
[3. Input Sanitation & URL Validation] ──> Validate external links (FILTER_VALIDATE_URL) & sanitize student notes
           │
           ▼
[4. Multi-Layer File Security Defense] ──> Extension blacklist -> 10MB limit -> finfo_open MIME inspection -> Private hash storage
           │
           ▼
[5. Transactional Concurrency Lock] ──> lockForUpdate() on existing submission
           ├─ If 'approved' ──────────> Block resubmission (Terminal state)
           ├─ If 'under_review' ──────> Block duplicate submission (Queue concurrency protection)
           ├─ If 'revision_requested' ─> Archive current version to version_history -> Reset to 'submitted'
           └─ If new ─────────────────> Create new submission record with UUID
           │
           ▼
[6. Authoritative Recalculation] ──> Enrollment::recalculateProgress()
           │
           ▼
[7. Student Notification] ──> Generate in-app confirmation notification
```

---

## 3. File Upload Security & MIME Inspection

To prevent malicious upload of executable scripts or spoofed extensions, `TaskWorkspaceController::submit` incorporates a 4-tier security defense:

### 3.1 Blacklist of Dangerous Executables & Scripts
```php
$blockedExtensions = ['php', 'phtml', 'exe', 'sh', 'bat', 'js', 'html', 'htm', 'py', 'cmd', 'vbs', 'dll', 'cgi', 'pl', 'jar'];
$extension = strtolower($file->getClientOriginalExtension());
if (in_array($extension, $blockedExtensions)) {
    abort(422, 'File extension is blocked for security.');
}
```

### 3.2 File Size Constraints
File size is verified both in code and through Laravel validation rules:
```php
if ($file->getSize() > 10 * 1024 * 1024) {
    abort(422, 'File size exceeds maximum allowed limit of 10MB.');
}
```

### 3.3 Deep Binary MIME-Type Inspection
Relying solely on the browser-provided client MIME type allows spoofing (e.g. renaming `malicious.exe` to `report.pdf`). The platform executes content-based inspection via PHP's Fileinfo library:
```php
if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $actualMime = finfo_file($finfo, $file->path());
    finfo_close($finfo);

    $allowedMimes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/zip',
        'application/x-zip-compressed',
        'text/plain',
        'text/csv',
        'text/x-sql',
        'application/sql',
        'image/png',
        'image/jpeg',
    ];

    if (! in_array($actualMime, $allowedMimes)) {
        abort(422, 'Invalid file content: Spoofed or forbidden MIME type.');
    }
}
```

### 3.4 Isolated Storage Outside Web Root
Files are written to `storage/app/deliverables` using randomized hash filenames on Laravel's private `local` disk. Uploaded files cannot be accessed directly via HTTP URLs; access is mediated strictly through authenticated controller download methods.

---

## 4. State Machine, Concurrency & Version History

### 4.1 Concurrency Locking
Pessimistic row locking (`lockForUpdate()`) inside a database transaction guarantees that rapid clicks or concurrent browser tabs cannot trigger double submissions or race conditions.

### 4.2 Version History Preservation
When a mentor requests revisions, the student resubmits their work without losing previous submissions. The existing deliverable, reviewer notes, score, and timestamps are archived in an ordered `version_history` array within `submission_payload`:
```php
$history = $existingPayload['version_history'] ?? [];
$history[] = [
    'version' => count($history) + 1,
    'submitted_at' => $existingSubmission->submitted_at?->toISOString() ?? now()->toISOString(),
    'payload' => $existingPayload,
    'reviewer_notes' => $existingSubmission->general_notes,
    'revision_instructions' => $existingSubmission->revision_instructions,
    'score' => $existingSubmission->score,
];
$payload['version_history'] = $history;
```
This enables both the student and mentor to compare deliverable iterations directly in the workspace.

---

## 5. Administrative Evaluation Workflow

The administrative review workflow in `app/Http/Controllers/Admin/SubmissionReviewController.php` provides a 4-tier navigation model:
1. **Level 1 — Student Directory & Global Feed:** Overview of all students, enrollment counts, pending submissions, revision counts, and completed programs. Alternately offers a flat chronologically sorted review feed.
2. **Level 2 — Student Profile:** Detailed overview of a specific student's enrolled programs and completion statuses.
3. **Level 3 — Internship Task Matrix:** Task-by-task status board for a specific student and internship, highlighting approved, pending, revision-requested, and not-started milestones.
4. **Level 4 — Interactive Evaluation Console:** Side-by-side workspace displaying student submission files, download buttons, rubric criteria scoring inputs (each totaling 100 points), qualitative feedback notes, and revision instructions.

### Evaluation Execution
When an admin evaluates a task (`SubmissionReviewController::evaluate`):
- Updates status to `'approved'` or `'revision_requested'`.
- Records `reviewed_at`, `reviewer_name`, `reviewer_role`, `general_notes`, and `rubric_scores`.
- Emits an immutable audit log via `AuditLog::log('submission.evaluated', ...)`.
- Dispatches a targeted in-app notification to the student (`submission_approved` or `revision_requested`).
- Triggers authoritative recalculation of enrollment progress.

---

## 6. Progress Recalculation & Automated Credential Issuance

In `app/Models/Enrollment.php::recalculateProgress`, progress is computed authoritatively from the database:
```php
$approvedTasksCount = Submission::where('user_id', $userId)
    ->where('internship_id', $internshipId)
    ->where('status', 'approved')
    ->distinct('task_id')
    ->count('task_id');

$enrollment->completed_tasks = $approvedTasksCount;
$enrollment->progress_percent = min(100.0, round(($approvedTasksCount / $totalTasks) * 100, 2));
```

### Automatic Completion & Certificate Trigger
When `$approvedTasksCount >= $totalTasks`:
1. `enrollment->status` transitions to `'completed'`.
2. `enrollment->completed_at` is stamped with `now()`.
3. `CertificateService::issueForEnrollment($enrollment)` is invoked:
   - Generates a unique verifiable credential ID: `IP-2026-XXXXXXXX`.
   - Aggregates verified skills demonstrated from program learning outcomes.
   - Calculates total completed hours ($Weeks \times 10$).
   - Generates an in-app celebration notification with a direct link to `/certificates`.

---

## 7. Multi-Program Enrollment Isolation

The platform was tested and verified for multi-program enrollment isolation:
- A single student can be concurrently enrolled in multiple programs (e.g. Web Development and Digital Marketing).
- Submissions, sequential unlock states, and progress calculations are strictly scoped by `(user_id, internship_id)`.
- Passing Milestone 1 in Program A has zero effect on the locked status of Milestone 2 in Program B.
- Submissions history at `/submissions` supports program-level filtering, allowing students to inspect deliverables per enrolled track cleanly.
