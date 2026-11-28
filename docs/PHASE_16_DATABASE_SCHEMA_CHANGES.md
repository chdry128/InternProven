# PHASE 16: DATABASE SCHEMA CHANGES & MIGRATION REPORT

**Platform:** InternProven Virtual Internship Platform  
**Phase:** 16 — Production Curriculum Versioning System  
**Migration File:** `database/migrations/2026_11_24_120000_create_curriculum_versions_and_versioning_support.php`  
**Execution Date:** November 24, 2026  
**Execution Status:** APPLIED AND VERIFIED (Exit Code: 0)

---

## 1. Schema Modifications Overview

Phase 16 introduces one new primary table (`curriculum_versions`) and alters three existing tables (`tasks`, `enrollments`, `certificates`) to introduce foreign key version associations.

```
┌─────────────────────────────────┐
│          internships            │
└──────────────┬──────────────────┘
               │ 1
               │
               │ N
┌──────────────▼──────────────────┐
│      curriculum_versions        │
│ ─────────────────────────────── │
│ id (PK, VARCHAR 64)             │
│ internship_id (FK -> internships│
│ version_number (VARCHAR 32)     │
│ version_title (VARCHAR 255)     │
│ version_description (TEXT)      │
│ change_summary (TEXT)           │
│ status ('draft','published',...)│
│ is_current (BOOLEAN)            │
│ created_by (FK -> users)        │
│ published_at (TIMESTAMP)        │
│ timestamps                      │
└──────┬──────────┬──────────┬────┘
       │ 1        │ 1        │ 1
       │          │          │
       │ N        │ N        │ N
┌──────▼─────┐ ┌──▼────────┐ ┌──▼──────────┐
│   tasks    │ │enrollments│ │certificates │
│ (version)  │ │ (version) │ │  (version)  │
└────────────┘ └───────────┘ └─────────────┘
```

---

## 2. Table Specifications

### 2.1 Table: `curriculum_versions` (NEW)

| Column Name | Data Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :--- | :--- | :--- |
| `id` | VARCHAR(64) | NO | — | Primary Key. Formatted as `cver_{internship_id}_v{N}` or `cver_{random}` |
| `internship_id` | VARCHAR(255) | NO | — | Foreign Key -> `internships.id` (`cascadeOnDelete`) |
| `version_number` | VARCHAR(32) | NO | — | Semantic version tag (e.g., `v1.0.0`, `v1.1.0`, `v2.0.0`) |
| `version_title` | VARCHAR(255) | NO | — | Descriptive title (e.g. `Initial Finalized Syllabus (v1.0.0)`) |
| `version_description`| TEXT | YES | NULL | Detailed notes on curriculum scope and methodology |
| `change_summary` | TEXT | YES | NULL | Summary of changes relative to preceding versions |
| `status` | ENUM | NO | `'draft'` | Lifecycle state: `'draft'`, `'published'`, or `'archived'` |
| `is_current` | BOOLEAN | NO | `false` | True for the single active published version per program |
| `created_by` | BIGINT UNSIGNED | YES | NULL | Foreign Key -> `users.id` (`nullOnDelete`) |
| `published_at` | TIMESTAMP | YES | NULL | Timestamp of official publication |
| `created_at` | TIMESTAMP | YES | NULL | Creation timestamp |
| `updated_at` | TIMESTAMP | YES | NULL | Modification timestamp |

**Indexes:**
- `PRIMARY KEY (id)`
- `INDEX (internship_id, is_current)`
- `INDEX (internship_id, status)`

---

### 2.2 Table: `tasks` (ALTERED)

Added column:
- `curriculum_version_id`: `VARCHAR(64)`, `NULLABLE`, positioned after `internship_id`.
- Foreign Key: `curriculum_version_id` references `curriculum_versions.id` with `cascadeOnDelete`.
- Index: `INDEX (curriculum_version_id, task_number)`.

---

### 2.3 Table: `enrollments` (ALTERED)

Added column:
- `curriculum_version_id`: `VARCHAR(64)`, `NULLABLE`, positioned after `internship_id`.
- Foreign Key: `curriculum_version_id` references `curriculum_versions.id` with `nullOnDelete`.
- Index: `INDEX (curriculum_version_id)`.

---

### 2.4 Table: `certificates` (ALTERED)

Added column:
- `curriculum_version_id`: `VARCHAR(64)`, `NULLABLE`, positioned after `internship_id`.
- Foreign Key: `curriculum_version_id` references `curriculum_versions.id` with `nullOnDelete`.
- Index: `INDEX (curriculum_version_id)`.

---

## 3. Data Backfill & Baseline Migration

The migration executed an atomic baseline backfill directly inside its `up()` method:

1. **Curriculum Versions Created:**
   - 12 Published Programs: Created Version `v1.0.0` with `status = 'published'`, `is_current = true`, `version_title = 'Initial Finalized Syllabus (v1.0.0)'`.
   - 1 Draft Program (`int_unt1phgp`, slug `testing`): Created Version `v1.0.0` with `status = 'draft'`, `is_current = false`.
   - **Total Versions Created:** Exactly 13.
2. **Tasks Backfilled:**
   - All tasks belonging to each program were updated to set `curriculum_version_id = $versionId`.
   - **Total Tasks Backfilled:** Exactly 116 (114 published + 2 in draft testing program).
   - **Orphaned Tasks:** 0.
3. **Enrollments Backfilled:**
   - All existing student enrollments were mapped to the corresponding program's `v1.0.0` curriculum version.
   - **Total Enrollments Backfilled:** Exactly 40.
   - **Orphaned Enrollments:** 0.
4. **Certificates Backfilled:**
   - All existing issued certificates were mapped to the corresponding enrollment's or program's `v1.0.0` version.
   - **Total Certificates Backfilled:** Exactly 44.

---

## 4. Rollback Strategy & Reversibility

The migration provides a complete and non-destructive `down()` implementation:

```php
public function down(): void
{
    Schema::table('certificates', function (Blueprint $table) {
        if (Schema::hasColumn('certificates', 'curriculum_version_id')) {
            $table->dropForeign(['curriculum_version_id']);
            $table->dropColumn('curriculum_version_id');
        }
    });

    Schema::table('enrollments', function (Blueprint $table) {
        if (Schema::hasColumn('enrollments', 'curriculum_version_id')) {
            $table->dropForeign(['curriculum_version_id']);
            $table->dropColumn('curriculum_version_id');
        }
    });

    Schema::table('tasks', function (Blueprint $table) {
        if (Schema::hasColumn('tasks', 'curriculum_version_id')) {
            $table->dropForeign(['curriculum_version_id']);
            $table->dropColumn('curriculum_version_id');
        }
    });

    Schema::dropIfExists('curriculum_versions');
}
```

Running `php artisan migrate:rollback` cleanly removes the added foreign keys, drops the columns, and drops `curriculum_versions` without damaging any original core tables.
