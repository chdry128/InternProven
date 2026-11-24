# INTERNPROVEN — SECURITY AND PRIVACY AUDIT
**Platform-Wide Curriculum & Quality Audit (Phase 13)**

This document presents a comprehensive security, privacy, and regulatory compliance audit of the InternProven platform across authentication boundaries, role-based access control (RBAC), Insecure Direct Object Reference (IDOR) defenses, file upload and storage isolation, Skill Passport privacy mechanisms, crawl surface controls, and educational simulation disclaimers.

---

## 1. Authentication and Role-Based Access Control (RBAC)

The platform implements strict boundary separation between student, administrator, and public unauthenticated contexts.

### 1.1 Role Definitions & Middleware Enforcement
- **Roles:** The `users.role` enum defines two primary authenticated roles: `'student'` and `'admin'`.
- **Administrative Protection:** All routes under `/admin/*` are shielded by the `auth` and `role:admin` middleware stacks. Any attempt by an unauthenticated guest or authenticated student user to access an admin route results in an immediate redirect to login (`302`) or an access denied (`403 Forbidden`) response. This was verified through automated test suites in `tests/test_seo_automation.php`.
- **Submission Protection:** In `TaskWorkspaceController::submit`, execution is strictly restricted to students:
  ```php
  if ($user->role !== 'student') {
      return back()->with('error', 'Only students can submit assignments.');
  }
  ```
  Administrators may view the workspace in a read-only preview mode (`isReadOnlyPreview = true`), preventing accidental test pollution in student evaluation queues.

---

## 2. Insecure Direct Object Reference (IDOR) Protections

The platform features comprehensive IDOR protection across task workspaces, submission views, file downloads, and offer letter retrieval.

### 2.1 Student Submission Detail & History IDOR Defense
In `app/Http/Controllers/Student/SubmissionController.php::show`, student deliverable inspection is guarded:
```php
$submissionModel = Submission::with(['task', 'internship', 'user'])
    ->where('id', $id)
    ->firstOrFail();

if ($submissionModel->user_id !== $user->id && $user->role !== 'admin') {
    abort(403, 'Unauthorized: You do not have permission to view this submission.');
}
```
An attacker attempting to guess submission UUIDs (`/submissions/{id}`) is stopped with an HTTP 403 Forbidden exception.

### 2.2 Student Deliverable Download IDOR Defense
In `SubmissionController::download`:
```php
$submission = Submission::findOrFail($id);
if ($submission->user_id !== $user->id && $user->role !== 'admin') {
    abort(403, 'Unauthorized access to deliverable file.');
}
```
Deliverable files stored on disk can only be streamed if the requesting session belongs to the authoring student or an authorized administrator.

### 2.3 Task Workspace Unenrolled Access Defense
In `TaskWorkspaceController::show`, access to milestone briefs, background context, and rubrics requires active enrollment:
```php
$enrollment = Enrollment::where('user_id', $user->id)
    ->where('internship_id', $targetInternship->id)
    ->first();

if (! $enrollment && ! $isAdmin) {
    return redirect()->route('internships.show', $targetInternship->slug)
        ->with('warning', 'You must enroll in this program to access its task workspace.');
}
```
Students cannot access internal task materials or submit work for programs in which they are not enrolled.

---

## 3. Path Traversal and File Download Defenses

To prevent directory traversal attacks (e.g. `../../etc/passwd` or accessing unauthorized internal application configs):

### 3.1 Public Template Download Traversal Defense
In `TaskWorkspaceController::downloadTemplate`:
```php
$safeName = basename($filename);
$templatePath = storage_path('app/templates/' . $safeName);

if (! file_exists($templatePath)) {
    abort(404, 'Template file not found.');
}
return response()->download($templatePath, $safeName);
```
Using `basename()` strips directory separators and traversal markers, restricting file lookups strictly to the `storage/app/templates` directory.

### 3.2 Administrative Deliverable Download Traversal Defense
In `SubmissionReviewController::download`:
```php
if (str_contains($path, '..') || str_starts_with($path, '/') || str_starts_with($path, '\\')) {
    abort(403, 'Invalid file path: Directory traversal detected.');
}

$storageRoot = realpath(Storage::disk('local')->path(''));
$fullPath = realpath(Storage::disk('local')->path($path));

if (! $fullPath || ! str_starts_with($fullPath, $storageRoot)) {
    abort(403, 'Unauthorized file path traversal.');
}
```
This multi-stage check ensures that even if a manipulated payload path was stored in the database, the absolute resolved path must strictly reside within the canonical storage root.

---

## 4. Storage Architecture and Web Root Protection

A major security vulnerability in web applications is storing user uploads within the public web root (`public/uploads`), enabling execution of uploaded scripts via direct URL requests.

InternProven isolates all storage:
- **Private Storage Disks:** Deliverables (`storage/app/deliverables`), templates (`storage/app/templates`), and offer letters (`storage/app/offer-letters`) are maintained entirely outside the public web root.
- **No Symlinks to Uploads:** There are no symlinks from `public/storage` pointing to user deliverable directories.
- **Randomized File Hashing:** Deliverable files are renamed with cryptographically random hashes upon ingestion (e.g. `deliverables/3aF8k...`), obscuring original file names on disk.

---

## 5. Skill Passport Privacy Architecture

The Skill Passport is an innovative, publicly shareable digital profile designed to showcase verified competencies. Because it interfaces with the public internet, privacy controls are enforced at multiple levels:

### 5.1 Privacy by Default
A student's Skill Passport is private by default. In `app/Models/SkillPassportSetting.php`, `public_profile_enabled` defaults to `false`. No passport URL is active until the student explicitly turns on public visibility.

### 5.2 Granular Display Toggles
Students possess independent toggle controls over every profile element:
- `show_full_name`: Controls whether full name or anonymized name is shown.
- `show_skills`: Toggles display of verified skill badges.
- `show_projects`: Toggles display of approved portfolio submissions.
- `show_certificates`: Toggles display of verified credentials.
- `show_education`: Toggles institution and degree details.
- `show_contact_links`: Toggles external portfolio and social links.

### 5.3 Anonymization Support
When `show_full_name` is disabled, `SkillPassportService::getDisplayName` automatically truncates the student's surname:
```php
// "Bikram Shah" -> "Bikram S."
// "Sneha Bhattarai" -> "Sneha B."
```

### 5.4 Zero Sensitive Data Leakage
The serialized public payload returned by `SkillPassportService::getPublicPassportData` explicitly selects only public-safe fields. The following sensitive fields are **never exposed**:
- Database User IDs
- Email addresses
- Hashed passwords or remember tokens
- Student phone numbers or private contact notes
- Internal rubric score deductions or mentor revision instructions

### 5.5 Robust Public Slug Validation
Custom slug creation in `SkillPassportService::validateSlug` enforces strict constraints:
- Regex format: `^[a-z0-9-]{3,30}$` (3–30 lowercase alphanumeric characters and hyphens).
- No leading or trailing hyphens.
- No consecutive hyphens (`--`).
- Blacklist of reserved platform keywords (`admin`, `api`, `login`, `register`, `verify`, `student`, `internships`, `dashboard`, `settings`).
- Database uniqueness verification across all users.

---

## 6. Public Surface, Crawl Boundaries & Rate Limiting

### 6.1 Robots.txt Crawl Boundaries
`public/robots.txt` strictly partitions crawler access:
- **Allowed:** `/`, `/internships`, `/internships/*`, `/student/*` (public skill passports), `/build/` (static assets).
- **Disallowed:** `/admin/`, `/dashboard`, `/submissions/`, `/verify-offer/`, `/skill-passport/editor`.
- **Sitemap Canonical:** Fully qualified reference to `https://internproven.in/sitemap.xml`.

### 6.2 Sitemap Integrity
The sitemap generator (`app/Http/Controllers/Public/SeoController.php::sitemap`) guarantees that:
- Only published programs with `status = 'published'` are included (drafts such as `testing` are excluded).
- Private URLs, student dashboards, and offer letter verification links are never leaked to search engines.
- Zero `localhost` or unencrypted `http://` URLs exist.

### 6.3 Rate Limiting on Verification Endpoints
To prevent brute-force token enumeration, public credential and offer letter verification routes are rate-limited via Laravel's named rate limiter `certificate_verification` (configured in `AppServiceProvider.php`).

---

## 7. Educational Simulation Disclaimers & Regulatory Compliance

To prevent consumer confusion, trademark disputes, or misrepresentation:
- All 12 virtual internships are explicitly framed as **simulated professional learning environments**.
- Each program operates under a fictional partner entity (e.g. *Everest Traders Ltd.*, *SwasthaBite Nepal*, *Himalayan Digital Security*, *Sahayak*, *Himalayan Robotics Lab*).
- Role-play scenarios clearly delineate that students act as "Junior Interns / Assistants" completing realistic internal tasks under mentor guidance.
- Credential titles issued by InternProven designate verified completion of educational project milestones rather than formal commercial employment contracts.
