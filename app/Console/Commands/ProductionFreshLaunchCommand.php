<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Internship;
use App\Models\Task;
use App\Models\CurriculumVersion;
use Database\Seeders\AccountingCurriculumSeeder;
use Database\Seeders\AIWorkflowAutomationCurriculumSeeder;
use Database\Seeders\AutonomousRoboticsCurriculumSeeder;
use Database\Seeders\BiologyResearchCurriculumSeeder;
use Database\Seeders\BusinessResearchCurriculumSeeder;
use Database\Seeders\CybersecurityCurriculumSeeder;
use Database\Seeders\DataAnalysisCurriculumSeeder;
use Database\Seeders\DigitalMarketingCurriculumSeeder;
use Database\Seeders\EnvironmentalResearchCurriculumSeeder;
use Database\Seeders\MathematicsAnalyticsCurriculumSeeder;
use Database\Seeders\UIUXDigitalProductDesignCurriculumSeeder;
use Database\Seeders\WebDevelopmentCurriculumSeeder;

class ProductionFreshLaunchCommand extends Command
{
    protected $signature = 'app:production-fresh-launch
                            {--admin-email= : Email for the primary administrator account}
                            {--admin-password= : Password for the primary administrator account}
                            {--admin-name=Admin Pathway : Display name for administrator}
                            {--force : Force execution without interactive confirmation}';

    protected $description = 'Perform an explicitly authorized fresh launch: clean student test data, seed 12 canonical programs (114 tasks), initialize Batch 01 for each, and configure the administrator.';

    public function handle(): int
    {
        $this->info("=================================================================");
        $this->info(" INTERNPROVEN — PRODUCTION FRESH CURRICULUM & DATA INITIALIZATION");
        $this->info("=================================================================");

        if (!$this->option('force')) {
            if (!$this->confirm('This will purge all student accounts, enrollments, submissions, and initialize fresh 12-program curriculum. Proceed?')) {
                $this->warn('Operation cancelled by operator.');
                return 1;
            }
        }

        // STEP 1: Purge old student test data across all operational tables
        $this->info("\n[1/6] Purging test student application data...");
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $deletedSubmissions = DB::table('submissions')->delete();
        $deletedEnrollments = DB::table('enrollments')->delete();
        $deletedCerts = DB::table('certificates')->delete();
        $deletedLetters = DB::table('offer_letters')->delete();
        $deletedPayments = DB::table('payments')->delete();
        $deletedResumes = DB::table('resumes')->delete();
        $deletedNotifications = DB::table('notifications')->delete();
        $deletedStudents = DB::table('users')->where('role', 'student')->delete();

        // Remove test internship 'int_unt1phgp' (Testing) if it exists
        $deletedDrafts = DB::table('internships')->where('status', 'draft')->orWhere('slug', 'testing')->delete();
        DB::table('tasks')->where('internship_id', 'int_unt1phgp')->delete();
        DB::table('curriculum_versions')->where('internship_id', 'int_unt1phgp')->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->line(" - Purged submissions: {$deletedSubmissions}");
        $this->line(" - Purged enrollments: {$deletedEnrollments}");
        $this->line(" - Purged certificates: {$deletedCerts}");
        $this->line(" - Purged offer letters: {$deletedLetters}");
        $this->line(" - Purged payments: {$deletedPayments}");
        $this->line(" - Purged resumes: {$deletedResumes}");
        $this->line(" - Purged notifications: {$deletedNotifications}");
        $this->line(" - Purged student accounts: {$deletedStudents}");
        $this->line(" - Removed test draft internships: {$deletedDrafts}");

        // STEP 2: Storage file cleanup
        $this->info("\n[2/6] Cleaning up test file uploads while preserving templates...");
        $deliverablesPath = storage_path('app/private/deliverables');
        if (File::exists($deliverablesPath)) {
            $files = File::files($deliverablesPath);
            foreach ($files as $file) {
                File::delete($file);
            }
            $this->line(" - Cleaned " . count($files) . " test deliverables from storage/app/private/deliverables");
        }

        $resumesPath = storage_path('app/public/resumes');
        if (File::exists($resumesPath)) {
            $files = File::files($resumesPath);
            foreach ($files as $file) {
                File::delete($file);
            }
            $this->line(" - Cleaned " . count($files) . " test resumes from storage/app/public/resumes");
        }

        // STEP 3: Seed 12 Canonical Curriculum Programs
        $this->info("\n[3/6] Initializing 12 Canonical Programs and 114 Assignments...");
        $seeders = [
            WebDevelopmentCurriculumSeeder::class,
            DataAnalysisCurriculumSeeder::class,
            BusinessResearchCurriculumSeeder::class,
            AccountingCurriculumSeeder::class,
            CybersecurityCurriculumSeeder::class,
            BiologyResearchCurriculumSeeder::class,
            EnvironmentalResearchCurriculumSeeder::class,
            MathematicsAnalyticsCurriculumSeeder::class,
            DigitalMarketingCurriculumSeeder::class,
            AutonomousRoboticsCurriculumSeeder::class,
            AIWorkflowAutomationCurriculumSeeder::class,
            UIUXDigitalProductDesignCurriculumSeeder::class,
        ];

        foreach ($seeders as $seederClass) {
            $seeder = new $seederClass();
            $seeder->run();
            $this->line(" - Executed " . class_basename($seederClass));
        }

        // STEP 4: Standardize Curriculum Versions as Batch 01
        $this->info("\n[4/6] Initializing Batch 01 for all 12 programs...");
        $canonicalIds = [
            'int_fe_01',
            'int_data_06',
            'int_biz_03',
            'int_acc_04',
            'int_cyber_02',
            'int_jr_bio_03',
            'int_jr_env_01',
            'int_jr_math_02',
            'int_mkt_05',
            'int_nc5aghbm',
            'int_sgviyuxs',
            'int_uiux_12',
        ];

        $programs = Internship::whereIn('id', $canonicalIds)->get();

        foreach ($programs as $prog) {
            // Delete non-baseline versions for clean start
            CurriculumVersion::where('internship_id', $prog->id)
                ->where('version_number', '!=', 'v1.0.0')
                ->delete();

            $taskCount = Task::where('internship_id', $prog->id)->count();
            $versionId = 'cver_' . $prog->id . '_v1';

            $version = CurriculumVersion::updateOrCreate(
                ['id' => $versionId],
                [
                    'internship_id' => $prog->id,
                    'batch_number' => 1,
                    'batch_name' => 'Batch 01',
                    'version_number' => 'v1.0.0',
                    'version_title' => 'Initial Curriculum Baseline',
                    'version_description' => "Initial accredited curriculum baseline comprising {$taskCount} practical assignments.",
                    'change_summary' => 'Initial production launch baseline curriculum.',
                    'status' => 'published',
                    'enrollment_status' => 'open',
                    'is_current' => 1,
                    'created_by' => null,
                    'published_at' => now(),
                ]
            );

            // Associate all tasks to this version
            Task::where('internship_id', $prog->id)->update([
                'curriculum_version_id' => $versionId,
            ]);

            $this->line(" - Configured {$prog->title} -> Batch 01 (v1.0.0, {$taskCount} tasks, status: published/open)");
        }

        // STEP 5: Administrator Account Configuration
        $this->info("\n[5/6] Configuring Administrator Account...");
        $adminEmail = $this->option('admin-email') ?: env('ADMIN_EMAIL', 'admin@internproven.in');
        $adminPassword = $this->option('admin-password') ?: env('ADMIN_PASSWORD');
        $adminName = $this->option('admin-name') ?: 'Admin Pathway';

        if (!$adminPassword) {
            // Check if existing admin exists
            $existingAdmin = User::where('role', 'admin')->first();
            if ($existingAdmin) {
                $this->info(" - Preserving existing verified administrator account: {$existingAdmin->email}");
                $adminEmail = $existingAdmin->email;
            } else {
                $this->error("No admin password provided and no existing admin found! Please specify --admin-password.");
                return 1;
            }
        } else {
            $admin = User::updateOrCreate(
                ['email' => strtolower(trim($adminEmail))],
                [
                    'name' => $adminName,
                    'password' => Hash::make($adminPassword),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                    'institution' => 'InternProven Academic Administration',
                    'degree' => 'Program Evaluator & Administrator',
                    'location' => 'Kathmandu, Nepal',
                    'country' => 'Nepal',
                    'country_code' => 'NP',
                    'city' => 'Kathmandu',
                ]
            );
            $this->info(" - Successfully provisioned administrator account: {$admin->email}");
        }

        // STEP 6: Final Audit & Sanity Check
        $this->info("\n[6/6] Verifying Target State...");
        $finalProgramsCount = Internship::whereIn('id', $canonicalIds)->count();
        $finalTasksCount = Task::whereIn('internship_id', $canonicalIds)->count();
        $finalBatchesCount = CurriculumVersion::where('is_current', 1)->where('status', 'published')->count();
        $studentCount = User::where('role', 'student')->count();
        $adminCount = User::where('role', 'admin')->count();

        $finalStudents = $studentCount;
        $this->info("=================================================================");
        $this->info(" FINAL AUDIT RESULTS:");
        $this->info(" - Total Canonical Programs : {$finalProgramsCount} / 12");
        $this->info(" - Total Practical Tasks    : {$finalTasksCount} / 114");
        $this->info(" - Active Initial Batches   : {$finalBatchesCount} / 12");
        $this->info(" - Remaining Student Count  : {$finalStudents}");
        $this->info(" - Active Administrator     : {$adminCount}");
        $this->info("=================================================================");

        if ($finalProgramsCount === 12 && $finalTasksCount === 114 && $finalBatchesCount === 12 && $finalStudents === 0) {
            $this->info("STATUS: SUCCESS — PRODUCTION DATABASE IS CLEAN AND READY FOR LAUNCH!");
            return 0;
        } else {
            $this->error("STATUS: MISMATCH DETECTED — Please review discrepancies above.");
            return 1;
        }
    }
}
