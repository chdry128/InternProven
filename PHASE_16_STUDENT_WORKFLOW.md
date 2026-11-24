# PHASE 16: STUDENT WORKFLOW & VERSION ISOLATION REPORT

**Platform:** InternProven Virtual Internship Platform  
**Phase:** 16 — Production Curriculum Versioning System  
**Audience:** Technical Leadership, Platform Architects & Student Support  
**Scope:** Verification of Student Isolation, Task Scoping, Submissions, and Progression

---

## 1. Student Experience Principles

Curriculum updates in academic and vocational education must never compromise student trust, progress, or fairness. A student who enrolled under a 4-week, 8-milestone syllabus should never wake up to find a 9th milestone retroactively added to their graduation requirements, or their submitted deliverable evaluated against revised rubric criteria they never saw.

InternProven enforces five core guarantees for every student:
1. **Permanent Version Pinning:** A student's enrollment is irrevocably attached to the curriculum version active at their enrollment date.
2. **Dedicated Workspace Scoping:** The student workspace renders exclusively the tasks, instructions, resources, and rubrics of the student's assigned version.
3. **Independent Progression:** Task unlocking logic (Milestone $K$ requires approval of Milestone $K-1$) evaluates prior milestones strictly within the student's version.
4. **Cross-Version Submission Prevention:** Students cannot submit deliverables against tasks belonging to other versions.
5. **Certificate Historical Authenticity:** Issued certificates permanently reference the curriculum version under which the student graduated.

---

## 2. End-to-End Student Lifecycle

```
[ Prospective Student ]
        │
        ▼ (Browses /explore or /internships/{slug})
  Views Current Published Version (e.g. v2.0.0)
        │
        ▼ (Completes Registration / Payment)
  Enrollment Record Created: curriculum_version_id = current_version->id
        │
        ▼
[ Active Student Workspace ]
  Loads Task 1..N strictly where curriculum_version_id = enrollment->curriculum_version_id
        │
        ▼
[ Milestone Submissions & Revisions ]
  Submissions link to Task (Versioned)
  Reviews & Rubric evaluations evaluate against versioned criteria
        │
        ▼
[ Program Completion ]
  Progress = 100% when all N tasks of assigned version are approved
  Certificate issued recording curriculum_version_id
```

---

## 3. Deep-Dive: System Scoping & Security Controls

### 3.1 Enrollment Version Assignment
In `app/Http/Controllers/Student/InternshipController.php` and `app/Services/PaymentService.php`:
```php
$currentVersion = $internship->currentCurriculumVersion();

$enrollment = Enrollment::create([
    'user_id' => $user->id,
    'internship_id' => $internship->id,
    'curriculum_version_id' => $currentVersion?->id,
    'status' => 'enrolled',
    'enrolled_at' => now(),
    'progress_percentage' => 0,
]);
```
- If a program has Version 1 live, student $A$ receives `v1.0.0`.
- If Version 2 is published later, student $B$ receives `v2.0.0`.
- Student $A$'s enrollment is never touched or updated.

---

### 3.2 Task Workspace Scoping
In `app/Http/Controllers/Student/TaskWorkspaceController.php::show()`:
```php
$tasks = Task::where('curriculum_version_id', $enrollment->curriculum_version_id)
    ->orderBy('task_number')
    ->get();
```
- Student $A$ only receives tasks where `curriculum_version_id = 'cver_prog_v1'`.
- Even if Version 2 added 2 new milestones, modified descriptions, or changed rubric criteria, Student $A$'s UI only loads the Version 1 tasks.

---

### 3.3 Sequential Milestone Unlocking
In `app/Http/Controllers/Student/TaskWorkspaceController.php::checkTaskUnlocked()`:
```php
private function checkTaskUnlocked(Task $task, User $user, Enrollment $enrollment): bool
{
    if ($task->task_number === 1) {
        return true;
    }

    // Previous tasks must belong strictly to the SAME curriculum version
    $priorTasks = Task::where('curriculum_version_id', $task->curriculum_version_id)
        ->where('task_number', '<', $task->task_number)
        ->pluck('id');

    $approvedCount = Submission::where('user_id', $user->id)
        ->where('internship_id', $task->internship_id)
        ->whereIn('task_id', $priorTasks)
        ->where('status', 'approved')
        ->count();

    return $approvedCount === $priorTasks->count();
}
```
- Task $K$ unlocks only when all prior tasks in the student's *enrolled version* are approved.
- Progression is completely insulated from task additions or renumbering in other versions.

---

### 3.4 Cross-Version Submission Boundary (Security Check)
In `app/Http/Controllers/Student/TaskWorkspaceController.php::submit()`:
```php
if ($task->curriculum_version_id !== $enrollment->curriculum_version_id) {
    return back()->withErrors([
        'task' => 'This assignment task does not belong to your enrolled curriculum version.',
    ]);
}
```
- Prevents cross-version tampering where a user could manipulate the URL or task ID payload to submit against a task belonging to a different version.

---

### 3.5 Accurate Progress Calculation
In `app/Models/Enrollment.php::recalculateProgress()`:
```php
$totalTasks = Task::where('curriculum_version_id', $this->curriculum_version_id)->count();

if ($totalTasks === 0) {
    $this->update(['progress_percentage' => 0]);
    return;
}

$completedTasks = Submission::where('user_id', $this->user_id)
    ->where('internship_id', $this->internship_id)
    ->whereIn('task_id', function ($query) {
        $query->select('id')
            ->from('tasks')
            ->where('curriculum_version_id', $this->curriculum_version_id);
    })
    ->where('status', 'approved')
    ->count();

$progress = round(($completedTasks / $totalTasks) * 100, 2);
$this->update(['progress_percentage' => min(100, $progress)]);
```
- The denominator is strictly the total tasks in the student's version.
- Progress percentage cannot fluctuate or break when admins alter task counts in newer versions.

---

### 3.6 Certificate Issuance & Authenticity
In `app/Services/CertificateService.php`:
- When a certificate is generated, `curriculum_version_id` is recorded directly on the `certificates` table.
- The public certificate verification page (`/verify-certificate/{code}`) displays the exact program title and curriculum version under which the credential was earned.
- Historical credentials remain 100% verifiable even years after a curriculum version has been archived.
