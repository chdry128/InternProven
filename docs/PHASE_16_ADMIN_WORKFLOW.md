# PHASE 16: ADMINISTRATOR WORKFLOW GUIDE

**Platform:** InternProven Virtual Internship Platform  
**Phase:** 16 — Production Curriculum Versioning System  
**Target Role:** Platform Administrators & Curriculum Directors  
**Interface Routes:** `/admin/programs/{internshipId}/versions` and `/admin/programs/{internshipId}/versions/{versionId}`

---

## 1. Overview of the Admin Versioning Interface

The curriculum versioning interface empowers administrators to design, revise, and deploy internship curricula with absolute confidence that active students will never experience disrupted tasks, altered rubrics, or broken submissions.

### Navigation Paths:
1. **From Programs Directory:** Navigate to `/admin/programs`. Each program row contains a new `Versions` button linking directly to `/admin/programs/{id}/versions`.
2. **From Program Detail:** Navigate to `/admin/programs/{id}`. The action panel includes a button titled `Curriculum Versions & Releases`.

---

## 2. Core Administrator Workflows

### 2.1 Viewing Version History & Ledger
On `/admin/programs/{id}/versions`, administrators can review:
- Current active published version badge (e.g. `v1.0.0` with emerald `CURRENT LIVE` indicator).
- Full audit list of all drafts and archived versions.
- Metadata: semantic version tag, version title, publication date, creator name, total milestone tasks, and number of enrolled students pinned to that version.

```
┌────────────────────────────────────────────────────────────────────────┐
│ Environmental Science & Sustainability Research — Curriculum Versions  │
├─────────┬──────────────────────┬──────────┬──────────┬────────┬────────┤
│ Version │ Title                │ Status   │ Tasks    │ Students│ Actions│
├─────────┼──────────────────────┼──────────┼──────────┼────────┼────────┤
│ v1.0.0  │ Initial Syllabus     │ Live (1) │ 8 tasks  │ 3 st.  │ Inspect│
│ v2.0.0  │ 2027 Fieldwork Update│ Draft    │ 8 tasks  │ 0 st.  │ Edit   │
│ v0.9.0  │ Pilot Alpha          │ Archived │ 8 tasks  │ 1 st.  │ View   │
└─────────┴──────────────────────┴──────────┴──────────┴────────┴────────┘
```

---

### 2.2 Creating a New Draft Version
To start updating a curriculum:
1. Click **"Create New Draft"** in the top-right corner.
2. A modal prompts for:
   - **Source Version:** Choose which existing version to clone (defaults to the currently published version).
   - **New Version Number:** Enter a semantic version (e.g., `v2.0.0`, `v1.1.0`).
   - **Version Title:** E.g., `2027 Sustainability Curriculum Modernization`.
   - **Change Summary:** Detailed changelog explaining the pedagogical motivation.
3. Click **"Create Draft Version"**.
4. The system executes a deep-clone:
   - A new record in `curriculum_versions` is created with status `draft`.
   - All tasks from the source version are cloned with fresh IDs, preserving all rubrics, deliverables, instructions, and configs.
   - The admin is redirected to the Version Workbench.

---

### 2.3 Editing Draft Curriculum (The Version Workbench)
On `/admin/programs/{id}/versions/{versionId}`:

#### A. Managing Metadata
- Click **"Edit Metadata"** to adjust title, description, or changelog summary.
- Modifications can only be performed while the version remains in `draft` state.

#### B. Adding Milestone Tasks
- Click **"Add Milestone Task"** to add a new task to the draft.
- The system automatically assigns the next available `task_number`.
- Fill in:
  - Task Title and Short Description.
  - Detailed Instructions and Background Context.
  - Estimated Hours (e.g., `5-7 hours`).
  - Deliverables Checklist.
  - Grading Rubric criteria and points (must total exactly 100 points).

#### C. Editing & Tuning Tasks
- Click the edit icon on any milestone card.
- Adjust instructions, tweak rubric point distributions, or refine deliverables.
- *Safety Guarantee:* Edits in this workbench are completely isolated to the draft version. Students currently enrolled in prior versions will not see or experience these changes.

#### D. Re-Sequencing Tasks
- Reorder milestones using the workbench ordering controls.
- The system automatically re-sequences `task_number` sequentially from 1 to N.

#### E. Deleting Milestone Tasks
- Click delete on a milestone in draft mode.
- Deletion removes the draft task and immediately compacts and renumbers the remaining milestones to maintain a contiguous 1..N sequence without gaps.

---

### 2.4 Live Quality Gate & Validation
The workbench includes an automated **Live Validation Engine**:
- **Rubric Sum Check:** Every task must sum to exactly 100 points. If a milestone sums to 90 or 105, a warning/error banner highlights the exact task.
- **Passing Score Standard:** Enforces standard 60-point passing threshold.
- **Sequence Contiguity Check:** Verifies that tasks run 1, 2, 3... N without duplicates or gaps.
- **Content Completeness:** Checks that titles and instructions are not blank.

The **"Publish Version"** button is automatically gated. If validation detects any discrepancy, the publish button displays a locked warning with the list of required fixes.

---

### 2.5 Comparing Versions & Migration Impact Preview
Before publishing, admins can open the **"Compare Versions & Migration Preview"** modal:
- Compares any two versions side-by-side.
- Lists added milestones, deleted milestones, title changes, and rubric adjustments.
- Displays the **Impact Analysis**: Shows exactly how many active students are enrolled in the current version and confirms that none of them will be disrupted upon publication.

---

### 2.6 Publishing a New Version
When the draft is finalized and all quality gates pass:
1. Click **"Publish Version"**.
2. A confirmation dialog outlines the atomic transaction:
   - The currently published version will transition to `archived` (`is_current = false`).
   - The draft will transition to `published` (`is_current = true`, `published_at = now()`).
   - The program's `total_tasks` counter will update to match the new version's task count.
   - All newly enrolling students will immediately receive this version.
   - Existing enrolled students will remain safely pinned to their existing version.
3. Confirm publication.
4. The system logs an `AuditLog` entry (`curriculum.version_published`) recording the admin identity, program ID, and version number.
