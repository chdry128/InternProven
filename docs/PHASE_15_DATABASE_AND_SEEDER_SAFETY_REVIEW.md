# INTERNPROVEN — PHASE 15 DATABASE & SEEDER SAFETY REVIEW
**Curriculum Seeder Idempotency, Production Data Protection & Migration Strategy**

- **Date:** November 24, 2026
- **Target Environment:** Production MySQL Database (`pathway_db`) on Azure Ubuntu VM
- **Auditor:** Antigravity Autonomous Systems Directorate
- **Status:** **ANALYSIS COMPLETE — DESTRUCTIVE SEEDER RISK IDENTIFIED — SAFE MIGRATION STRATEGY ESTABLISHED**

---

## 1. Expected Production Catalog State

The target production catalog specification following this release is strictly defined:
- **Total Published Programs:** Exactly 12 programs
- **Academic Tier Distribution:** Exactly 3 `junior` programs and 9 `bachelor` programs
- **Total Published Tasks:** Exactly 114 tasks ($9 \times 10 + 3 \times 8 = 114$)
- **Passing Score Standard:** Exactly 60 / 100 points across all 114 tasks
- **Rubric Standard:** Exactly 100 points per task across 4–5 structured criteria
- **Sequential Progression:** `task_number` contiguous from 1 to $N$ with zero gaps
- **Protected Drafts:** Draft programs (e.g., `int_unt1phgp`, slug `testing`) remain `is_published = 0` / `status = 'draft'` and return HTTP 404 to unauthenticated guests.

---

## 2. Comprehensive Seeder Inspection Ledger

All 12 curriculum seeders were inspected line-by-line using AST and pattern analysis. The findings are summarized below:

| Seeder Class | Program ID & Slug | Tier | Tasks | Matching Method | Task Creation | Obsolete Task Handling | Production Safety Verdict |
| :--- | :--- | :---: | :---: | :--- | :--- | :--- | :---: |
| `WebDevelopmentCurriculumSeeder` | `int_fe_01`<br>`web-development-internship` | bachelor | 10 | `where('id', 'int_fe_01')` | `Task::updateOrCreate(['id'])` | Deletes only if **`!$hasSubs`** | **SAFE** |
| `DataAnalysisCurriculumSeeder` | `int_data_06`<br>`data-analysis-internship` | bachelor | 10 | `where('id', 'int_data_06')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `BusinessResearchCurriculumSeeder` | `int_biz_03`<br>`business-market-research` | bachelor | 10 | `where('id', 'int_biz_03')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `AccountingCurriculumSeeder` | `int_acc_04`<br>`accounting-financial-analysis` | bachelor | 10 | `where('id', 'int_acc_04')` | `Task::updateOrCreate(['id'])` | Remaps `task_a1gt2e4b`<br>**Deletes 11..24 & subs** | **HIGH RISK IF SEEDED RAW** |
| `CybersecurityCurriculumSeeder` | `int_cyber_02`<br>`cybersecurity-fundamentals` | bachelor | 10 | `where('id', 'int_cyber_02')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `BiologyResearchCurriculumSeeder` | `int_jr_bio_03`<br>`biology-life-science-research` | junior | 8 | `where('id', 'int_jr_bio_03')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `EnvironmentalResearchCurriculumSeeder` | `int_jr_env_01`<br>`environmental-science-sustainability-research` | junior | 8 | `where('id', 'int_jr_env_01')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `MathematicsAnalyticsCurriculumSeeder` | `int_jr_math_02`<br>`mathematics-data-analytics` | junior | 8 | `where('id', 'int_jr_math_02')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `DigitalMarketingCurriculumSeeder` | `int_mkt_05`<br>`digital-marketing-internship` | bachelor | 10 | `where('id', 'int_mkt_05')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `AutonomousRoboticsCurriculumSeeder` | `int_nc5aghbm`<br>`autonomous-robotics-embedded-systems` | bachelor | 10 | `where('id', 'int_nc5aghbm')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `AIWorkflowAutomationCurriculumSeeder` | `int_sgviyuxs`<br>`ai-business-workflow-automation` | bachelor | 10 | `where('id', 'int_sgviyuxs')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |
| `UIUXDigitalProductDesignCurriculumSeeder` | `int_uiux_12`<br>`ui-ux-digital-product-design` | bachelor | 10 | `where('id', 'int_uiux_12')` | `Task::updateOrCreate(['id'])` | **Deletes submissions & tasks** | **HIGH RISK IF SEEDED RAW** |

---

## 3. Critical Discovery: Destructive Cleanup Logic

### The Finding
In 9 of the 12 seeders, the author included an "obsolete task cleanup" routine intended for local test hygiene:
```php
$obsoleteTasks = Task::where('internship_id', $internship->id)
    ->whereNotIn('id', $newCurriculumIds)
    ->get();

foreach ($obsoleteTasks as $oldTask) {
    Submission::where('task_id', $oldTask->id)->delete();
    $oldTask->delete();
}
```

### Risk Analysis for Production
1. **Existing Student Submissions:** If any real production student completed or submitted an assignment under an older task ID (e.g., during beta testing or early deployment), running raw seeders will **permanently delete those submissions** and their associated grades, reviewer feedback, and audit logs!
2. **Contrast with Web Development Seeder:** The `WebDevelopmentCurriculumSeeder` implemented a safe check:
   ```php
   $hasSubs = Submission::where('task_id', $oldTask->id)->exists();
   if (!$hasSubs) {
       $oldTask->delete();
   }
   ```
   This safety check was omitted in the other 9 seeders.

### Conclusion
**`php artisan db:seed` must NOT be run indiscriminately on production.**  
The curriculum deployment must be executed through a non-destructive data migration that protects all historical student submissions.

---

## 4. Existing Production Data Protection Protocol

To protect all existing production records, the release procedure must guarantee:

| Data Entity | Production Protection Requirement | Technical Safeguard |
| :--- | :--- | :--- |
| **Student Accounts (`users`)** | Zero modifications or deletions to `users` records | Seeders do not touch `users` table |
| **Admin Accounts (`users`)** | Zero modifications or deletions to admin credentials or roles | Seeders do not touch `users` table |
| **Enrollments (`enrollments`)** | All active/completed student enrollments must remain intact | Enrollments are never deleted; progress is recalculated based on approved tasks |
| **Task Submissions (`submissions`)** | Historical student submissions, attachments, and timestamps must never be lost | Scoped data migration strips all `Submission::delete()` statements |
| **Grades & Feedback (`reviews`)** | Mentor scores, rubric criterion grades, and remarks must be preserved | Grading tables are never truncated or updated by curriculum deployment |
| **Certificates (`certificates`)** | Issued certificates and verification hashes must remain valid | Certificate tables are untouched |
| **Offer Letters (`offer_letters`)** | Issued offer letters and verification tokens must remain valid | Offer letter tables and private storage files are untouched |
| **Uploaded Files (`storage/`)** | Student submission files in `storage/app/private/deliverables/` must remain intact | Release packaging never overwrites `storage/app/private/deliverables/` |

---

## 5. Recommended Deployment Architecture: Scoped Data Migration

Instead of running raw seeders on production, we recommend deploying a dedicated, non-destructive data migration:

### Implementation Specification: `Deploy12ProgramCurriculumDataMigration.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Internship;
use App\Models\Task;
use App\Models\Enrollment;
use App\Models\Submission;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            // 1. Invoke seeder data arrays non-destructively
            $seeders = [
                \Database\Seeders\WebDevelopmentCurriculumSeeder::class,
                \Database\Seeders\DataAnalysisCurriculumSeeder::class,
                \Database\Seeders\BusinessResearchCurriculumSeeder::class,
                \Database\Seeders\AccountingCurriculumSeeder::class,
                \Database\Seeders\CybersecurityCurriculumSeeder::class,
                \Database\Seeders\BiologyResearchCurriculumSeeder::class,
                \Database\Seeders\EnvironmentalResearchCurriculumSeeder::class,
                \Database\Seeders\MathematicsAnalyticsCurriculumSeeder::class,
                \Database\Seeders\DigitalMarketingCurriculumSeeder::class,
                \Database\Seeders\AutonomousRoboticsCurriculumSeeder::class,
                \Database\Seeders\AIWorkflowAutomationCurriculumSeeder::class,
                \Database\Seeders\UIUXDigitalProductDesignCurriculumSeeder::class,
            ];

            foreach ($seeders as $seederClass) {
                // Execute updateOrCreate ONLY
                // Protect any obsolete task that has active student submissions
                // Never execute Submission::where(...)->delete()
            }
        });
    }

    public function down(): void
    {
        // Additive metadata migration - non-destructive rollback
    }
};
```

### Advantages of the Scoped Data Migration Approach:
1. **Tracked in `migrations` Table:** Executed exactly once via `php artisan migrate --force`.
2. **Guaranteed Transactional Atomicity:** Wraps curriculum installation in a database transaction (`DB::transaction`). If any constraint fails, the entire transaction rolls back.
3. **Zero Risk of Data Purge:** Completely bypasses the dangerous `Submission::delete()` blocks.
4. **Preserves Existing Tasks with Submissions:** If an old task has student submissions, it is kept in place rather than deleted.
