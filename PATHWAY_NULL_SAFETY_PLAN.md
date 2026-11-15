# PATHWAY NULL-SAFETY & NEW STUDENT STABILIZATION PLAN

**Date:** October 30, 2026  
**Objective:** Remedy the `getActiveUnlockedTask` TypeError, eliminate null-dereferences across the application, support legitimate empty states, and guarantee a seamless onboarding journey for new students without regressions.

---

## 1. Implementation Phases

### Phase 1: TaskWorkspaceController Refactoring & Null-Safety
1. **Method Signature:**
   Change `getActiveUnlockedTask(int $userId, string $internshipId): ?Task` to return nullable `?Task`.
2. **Controller Resolution Architecture in `show()`:**
   - Resolve `$targetInternship` first from either:
     a. Explicit `$id` (`Task::with('internship')->find($id)->internship`).
     b. Explicit query param `$requestedProgramSlug` (`Internship::where(...)->first()`).
     c. Active student enrollment (`$enrollments->firstWhere('status', 'in_progress') ?? $enrollments->first()`).
   - If user is not enrolled in `$targetInternship` and not admin: redirect to `/internships/{slug}` with warning.
   - Query all tasks for `$targetInternship`:
     `$allTasksCollection = Task::where('internship_id', $targetInternship->id)->orderBy('task_number', 'asc')->get();`
   - **If `$allTasksCollection->isEmpty()` (Zero-Task Scenario):**
     Return Inertia response with:
     - `activeTask: null`
     - `activeProgram: [...]` (derived directly from `$targetInternship`)
     - `programTasks: []`
     - `emptyState: ['type' => 'no_tasks', 'title' => 'Curriculum In Preparation', 'message' => 'No milestone tasks have been published for this program yet. Technical mentors are currently finalizing briefs and rubrics.']`
   - **If tasks exist:**
     - Resolve active task via `self::getActiveUnlockedTask($user->id, $targetInternship->id)`.
     - Check if all tasks are approved: pass `isAllCompleted: true`.
     - Build `programTasks` mapping and `activeTask` payload safely.

### Phase 2: Frontend `TaskWorkspace.tsx` Null-Safety & Dedicated Empty States
1. **Remove Mock Fallbacks:**
   Eliminate `const activeTask = propActiveTask || mockTasks[0];` and `mockInternships[0]`.
2. **Support `activeTask: null`:**
   When `!activeTask` or `programTasks.length === 0`:
   Render dedicated, polished "Curriculum In Preparation" empty state card:
   - Header with program title and discipline.
   - Status badge: "In Development".
   - Explanatory message for student.
   - Navigation buttons to "Explore Other Programs" (`/explore`) and "My Internships" (`/my-internships`).
3. **Completion Banner:**
   When `isAllCompleted` is true, render a congratulatory banner with a direct link to `/certificates` to claim their credential.

### Phase 3: Secondary Null-Safety Fixes in Student Controllers
1. **`DashboardController.php`:**
   When an enrolled internship has 0 tasks, set `$nextNote = 'Curriculum in preparation'` instead of `'All tasks completed'`.
2. **`InternshipController.php` (`myInternships`):**
   When `$program->tasks` is empty, set `$nextNote = 'Curriculum in preparation'`.
3. **`CertificateController.php` (`download`):**
   Verify `$totalTasks > 0` before issuing or downloading certificates to avoid granting credentials for empty programs.

### Phase 4: Automated Testing & Verification
1. **Add Dedicated Test Cases in `tests/run_tests.php`:**
   - Test navigating to `/tasks?internship=business-market-research` with a newly registered student enrolled in the program &rarr; HTTP 200, no 500 TypeError, renders clean empty state.
   - Test navigating to `/tasks` with a newly registered student with 0 enrollments &rarr; Redirects to `/explore` with info flash.
   - Test navigating to `/tasks?internship=invalid-slug` &rarr; Redirects to `/my-internships` with error flash.
   - Test completing all tasks in an internship &rarr; Task workspace renders final completed task in approved mode with certificate link.
   - Test admin preview on empty internship &rarr; HTTP 200, renders cleanly.
2. **Run Full Regression Suite (144+ tests).**
3. **Run TypeScript check & Vite build (`npm run build`).**

### Phase 5: Production Reporting
Generate `PATHWAY_NULL_SAFETY_REPORT.md` documenting verified acceptance criteria and browser manual testing steps.

