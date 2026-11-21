<?php

/**
 * Complete Local Bug Fix & Responsiveness Verification Test Suite
 *
 * This test suite validates:
 * 1. Strict Local Environment Isolation (Prohibition on production interaction)
 * 2. Issue 2: Offer Letter Download resilient lookups & on-the-fly generation
 * 3. Issue 3: Offer Letter Email PDF Attachment & zero serialization exceptions
 * 4. Issue 4: Centralized Progress Recalculation (revision requested does NOT increase progress)
 * 5. Issue 5: Internship Fee / Pricing Data Flow & Paid/Free transition
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Admin\ProgramManagementController;
use App\Http\Controllers\Admin\SubmissionReviewController;
use App\Http\Controllers\Student\InternshipController;
use App\Http\Controllers\Student\OfferLetterController;
use App\Mail\InternshipOfferLetterMail;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\OfferLetter;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\OfferLetterService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalBugFixTestSuite
{
    private int $passed = 0;
    private int $failed = 0;
    private array $errors = [];

    public function assert(bool $condition, string $message): void
    {
        if ($condition) {
            $this->passed++;
            echo "  [PASS] {$message}\n";
        } else {
            $this->failed++;
            $this->errors[] = $message;
            echo "  [FAIL] {$message}\n";
        }
    }

    public function run(): void
    {
        echo "====================================================================\n";
        echo " INTERNPROVEN LOCAL BUG FIX VERIFICATION SUITE\n";
        echo "====================================================================\n\n";

        $this->testEnvironmentIsolation();
        $this->testOfferLetterDownload();
        $this->testOfferLetterMailAttachment();
        $this->testProgressCalculation();
        $this->testPricingDataFlow();

        echo "\n====================================================================\n";
        echo " TEST SUMMARY: {$this->passed} PASSED, {$this->failed} FAILED\n";
        echo "====================================================================\n";

        if ($this->failed > 0) {
            echo "Failures:\n";
            foreach ($this->errors as $err) {
                echo " - {$err}\n";
            }
            exit(1);
        }
    }

    private function testEnvironmentIsolation(): void
    {
        echo "--- 1. Testing Local Environment Isolation ---\n";

        $dbHost = config('database.connections.mysql.host');
        $dbName = config('database.connections.mysql.database');
        $mailMailer = config('mail.default');
        $appEnv = config('app.env');

        $this->assert(
            in_array($dbHost, ['127.0.0.1', 'localhost', '::1']),
            "Database host is strictly local: '{$dbHost}'"
        );

        $this->assert(
            $dbName === 'pathway_db',
            "Database name is local development database: '{$dbName}'"
        );

        $this->assert(
            $mailMailer === 'log',
            "Mail mailer is configured to 'log' (prevents live Resend API sends): '{$mailMailer}'"
        );

        $this->assert(
            $appEnv === 'local',
            "Application environment is strictly 'local': '{$appEnv}'"
        );
    }

    private function testOfferLetterDownload(): void
    {
        echo "\n--- 2. Testing Issue 2: Offer Letter Download ---\n";

        // Find or create test student
        $student = User::firstOrCreate(
            ['email' => 'test_student_dl@internproven.local'],
            [
                'name' => 'Download Test Student',
                'password' => bcrypt('Password123!'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        // Find or create junior internship
        $internship = Internship::where('academic_tier', 'junior')->first();
        if (!$internship) {
            $internship = Internship::first();
        }

        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $student->id, 'internship_id' => $internship->id],
            [
                'status' => 'in_progress',
                'progress_percent' => 0.0,
                'completed_tasks' => 0,
                'enrolled_at' => now(),
            ]
        );

        $service = app(OfferLetterService::class);
        $offerLetter = $service->issueForEnrollment($enrollment);

        $this->assert(
            $offerLetter instanceof OfferLetter,
            "Offer letter created/retrieved: {$offerLetter->letter_number}"
        );

        // Test download controller by primary ID
        $controller = app(OfferLetterController::class);
        $request = Request::create("/offer-letters/{$offerLetter->id}/download", 'GET');
        $request->setUserResolver(fn () => $student);

        $response = $controller->download($request, $offerLetter->id, $service);
        $this->assert($response->getStatusCode() === 200, "Download by primary ID returns HTTP 200");
        $this->assert(
            $response->headers->get('Content-Type') === 'application/pdf',
            "Download response has 'application/pdf' content type"
        );
        $this->assert(
            str_contains($response->headers->get('Content-Disposition'), $offerLetter->letter_number),
            "Download response has valid Content-Disposition with letter number"
        );

        // Test download by letter_number
        $responseLetterNum = $controller->download($request, $offerLetter->letter_number, $service);
        $this->assert($responseLetterNum->getStatusCode() === 200, "Download by letter_number returns HTTP 200");

        // Test download by verification_token
        $responseToken = $controller->download($request, $offerLetter->verification_token, $service);
        $this->assert($responseToken->getStatusCode() === 200, "Download by verification_token returns HTTP 200");

        // Test download by enrollment_id
        $responseEnr = $controller->download($request, (string) $enrollment->id, $service);
        $this->assert($responseEnr->getStatusCode() === 200, "Download by enrollment_id returns HTTP 200");

        // Test IDOR protection: unauthorized user cannot download
        $otherStudent = User::firstOrCreate(
            ['email' => 'other_student_dl@internproven.local'],
            [
                'name' => 'Other Student',
                'password' => bcrypt('Password123!'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );
        $requestOther = Request::create("/offer-letters/{$offerLetter->id}/download", 'GET');
        $requestOther->setUserResolver(fn () => $otherStudent);

        try {
            $controller->download($requestOther, $offerLetter->id, $service);
            $this->assert(false, "IDOR check failed to abort unauthorized user");
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            $this->assert($e->getStatusCode() === 403, "IDOR check aborted unauthorized student with HTTP 403");
        }
    }

    private function testOfferLetterMailAttachment(): void
    {
        echo "\n--- 3. Testing Issue 3: Offer Letter Email PDF Attachment ---\n";

        $student = User::firstOrCreate(
            ['email' => 'test_student_mail@internproven.local'],
            [
                'name' => 'Mail Test Student',
                'password' => bcrypt('Password123!'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $internship = Internship::first();
        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $student->id, 'internship_id' => $internship->id],
            [
                'status' => 'in_progress',
                'progress_percent' => 0.0,
                'completed_tasks' => 0,
                'enrolled_at' => now(),
            ]
        );

        $service = app(OfferLetterService::class);
        $offerLetter = $service->issueForEnrollment($enrollment);

        // Verify Mailable does NOT implement ShouldQueue (eliminating Flysystem closure serialization crashes)
        $mailableReflection = new \ReflectionClass(InternshipOfferLetterMail::class);
        $this->assert(
            !$mailableReflection->implementsInterface(\Illuminate\Contracts\Queue\ShouldQueue::class),
            "InternshipOfferLetterMail does NOT implement ShouldQueue (SendOfferLetterJob handles queueing)"
        );

        $mailable = new InternshipOfferLetterMail($offerLetter);
        $attachments = $mailable->attachments();
        $this->assert(count($attachments) === 1, "Mailable defines exactly 1 attachment");

        // Verify email renders and dispatches cleanly through log mailer with zero serialization errors
        $mailSentCleanly = false;
        try {
            Mail::to($student->email)->send($mailable);
            $mailSentCleanly = true;
        } catch (\Throwable $e) {
            echo "  Error: " . $e->getMessage() . "\n";
        }
        $this->assert($mailSentCleanly, "Mail sent cleanly via log mailer without InvalidPayloadException or UTF-8 errors");

        // Read log to verify attachment headers
        $logPath = storage_path('logs/laravel.log');
        if (file_exists($logPath)) {
            $logContent = file_get_contents($logPath);
            $this->assert(
                str_contains($logContent, 'Content-Type: application/pdf') &&
                str_contains($logContent, 'InternProven-Offer-Letter-'),
                "Laravel log confirms MIME attachment with Content-Type application/pdf"
            );
        }
    }

    private function testProgressCalculation(): void
    {
        echo "\n--- 4. Testing Issue 4: Progress Recalculation on Revision Requested ---\n";

        $student = User::firstOrCreate(
            ['email' => 'progress_student@internproven.local'],
            [
                'name' => 'Progress Test Student',
                'password' => bcrypt('Password123!'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $internship = Internship::where('total_tasks', '>=', 2)->first() ?? Internship::first();
        $tasks = $internship->tasks()->orderBy('task_number', 'asc')->get();

        if ($tasks->count() < 2) {
            echo "  [SKIP] Internship has fewer than 2 tasks for multi-task progress test\n";
            return;
        }

        $task1 = $tasks[0];
        $task2 = $tasks[1];
        $totalTasks = $internship->tasks()->count();

        // Fresh enrollment
        $enrollment = Enrollment::updateOrCreate(
            ['user_id' => $student->id, 'internship_id' => $internship->id],
            [
                'status' => 'in_progress',
                'completed_tasks' => 0,
                'progress_percent' => 0.0,
                'enrolled_at' => now(),
            ]
        );

        // Clean any existing submissions
        Submission::where('user_id', $student->id)->where('internship_id', $internship->id)->delete();

        // 1. Submit Task 1
        $sub1 = Submission::create([
            'id' => 'sub_test_' . Str::random(8),
            'user_id' => $student->id,
            'task_id' => $task1->id,
            'internship_id' => $internship->id,
            'status' => 'submitted',
            'submission_type' => 'file_upload',
            'submitted_at' => now(),
        ]);

        // Evaluate Task 1 as APPROVED
        $reviewController = app(SubmissionReviewController::class);
        $admin = User::where('role', 'admin')->first() ?? $student;

        $requestApprove = Request::create("/admin/submissions/{$sub1->id}/evaluate", 'POST', [
            'decision' => 'approved',
            'reviewer_name' => 'Test Evaluator',
        ]);
        $requestApprove->setUserResolver(fn () => $admin);
        $reviewController->evaluate($requestApprove, $sub1->id);

        $enrollment->refresh();
        $this->assert($enrollment->completed_tasks === 1, "Task 1 approved: completed_tasks is 1");
        $expectedPercent = min(100.0, round((1 / $totalTasks) * 100, 2));
        $this->assert($enrollment->progress_percent === $expectedPercent, "Task 1 approved: progress_percent is {$expectedPercent}%");

        // 2. Submit Task 2
        $sub2 = Submission::create([
            'id' => 'sub_test_' . Str::random(8),
            'user_id' => $student->id,
            'task_id' => $task2->id,
            'internship_id' => $internship->id,
            'status' => 'submitted',
            'submission_type' => 'file_upload',
            'submitted_at' => now(),
        ]);

        // Evaluate Task 2 as REVISION_REQUESTED
        $requestRevision = Request::create("/admin/submissions/{$sub2->id}/evaluate", 'POST', [
            'decision' => 'revision_requested',
            'reviewer_name' => 'Test Evaluator',
            'revision_instructions' => 'Please provide more data on Section B',
        ]);
        $requestRevision->setUserResolver(fn () => $admin);
        $reviewController->evaluate($requestRevision, $sub2->id);

        $enrollment->refresh();
        $this->assert(
            $enrollment->completed_tasks === 1,
            "CRITICAL: Task 2 revision requested does NOT increase completed_tasks (remains 1)"
        );
        $this->assert(
            $enrollment->progress_percent === $expectedPercent,
            "CRITICAL: Task 2 revision requested does NOT increase progress_percent (remains {$expectedPercent}%)"
        );
        $this->assert(
            $enrollment->status !== 'completed',
            "Enrollment status remains 'in_progress' when tasks need revision"
        );

        // 3. What if Task 1 is changed from approved to revision_requested?
        $requestRevise1 = Request::create("/admin/submissions/{$sub1->id}/evaluate", 'POST', [
            'decision' => 'revision_requested',
            'reviewer_name' => 'Test Evaluator',
            'revision_instructions' => 'Re-verifying deliverable',
        ]);
        $requestRevise1->setUserResolver(fn () => $admin);
        $reviewController->evaluate($requestRevise1, $sub1->id);

        $enrollment->refresh();
        $this->assert(
            $enrollment->completed_tasks === 0,
            "When approved Task 1 is marked revision_requested, completed_tasks correctly decreases to 0"
        );
        $this->assert(
            $enrollment->progress_percent === 0.0,
            "When approved Task 1 is marked revision_requested, progress_percent correctly decreases to 0.0%"
        );
    }

    private function testPricingDataFlow(): void
    {
        echo "\n--- 5. Testing Issue 5: Internship Fee / Pricing Data Flow ---\n";

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Test Admin',
                'email' => 'admin_test_pricing@internproven.local',
                'password' => bcrypt('AdminPass123!'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }

        $program = Internship::where('academic_tier', 'junior')->first();
        if (!$program) {
            echo "  [SKIP] No junior internship found for pricing test\n";
            return;
        }

        $progController = app(ProgramManagementController::class);

        // 1. Admin sets enrollment_fee to 1500 NPR
        $requestUpdate = Request::create("/admin/programs/{$program->id}", 'PATCH', [
            'title' => $program->title,
            'discipline' => $program->discipline,
            'level' => $program->level,
            'description' => $program->description,
            'short_description' => $program->short_description ?? '',
            'enrollment_fee' => 1500.00,
            'currency' => 'NPR',
            'academic_tier' => 'junior',
            'estimated_duration' => $program->estimated_duration,
            'weekly_effort' => $program->weekly_effort,
        ]);
        $requestUpdate->setUserResolver(fn () => $admin);
        $progController->update($requestUpdate, $program->id);

        $program->refresh();
        $this->assert((float) $program->enrollment_fee === 1500.0, "Database updated enrollment_fee to 1500.00 NPR");
        $this->assert(!$program->isFree(), "Internship isFree() returns false for 1500 NPR");
        $this->assert($program->isPaid(), "Internship isPaid() returns true for 1500 NPR");

        // 2. Student explore endpoint receives paid details
        $student = User::firstOrCreate(
            ['email' => 'student_pricing_test@internproven.local'],
            [
                'name' => 'Pricing Test Student',
                'password' => bcrypt('StudentPass123!'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $studentController = app(InternshipController::class);
        $requestExplore = Request::create('/explore', 'GET');
        $requestExplore->setUserResolver(fn () => $student);
        $exploreResponse = $studentController->explore($requestExplore);

        $props = $exploreResponse->toResponse($requestExplore)->original->getData()['page']['props'];
        $programInCatalog = collect($props['programs'])->firstWhere('id', $program->id);

        $this->assert(
            $programInCatalog && (float) $programInCatalog['enrollmentFee'] === 1500.0,
            "Student explore endpoint delivers enrollmentFee = 1500.0"
        );
        $this->assert(
            $programInCatalog && $programInCatalog['isFree'] === false,
            "Student explore endpoint delivers isFree = false"
        );

        // 3. Student show endpoint receives paid details
        $requestShow = Request::create("/internships/{$program->slug}", 'GET');
        $requestShow->setUserResolver(fn () => $student);
        $showResponse = $studentController->show($requestShow, $program->slug);
        $showProps = $showResponse->toResponse($requestShow)->original->getData()['page']['props'];

        $this->assert((float) $showProps['enrollmentFee'] === 1500.0, "InternshipDetail page receives enrollmentFee = 1500.0");
        $this->assert($showProps['isFree'] === false, "InternshipDetail page receives isFree = false");

        // 4. Student enroll routes to payment checkout (NOT instant free enrollment)
        // Ensure student has no existing enrollment
        Enrollment::where('user_id', $student->id)->where('internship_id', $program->id)->delete();

        $paymentService = app(PaymentService::class);
        $requestEnroll = Request::create("/internships/{$program->id}/enroll", 'POST');
        $requestEnroll->setUserResolver(fn () => $student);
        $enrollRedirect = $studentController->enroll($requestEnroll, $program->id, $paymentService);

        $this->assert(
            str_contains($enrollRedirect->getTargetUrl(), '/payments/checkout/'),
            "Enrolling in paid program redirects to QR payment checkout: '{$enrollRedirect->getTargetUrl()}'"
        );

        // 5. Admin reverts price to 0 (Free)
        $requestRevert = Request::create("/admin/programs/{$program->id}", 'PATCH', [
            'title' => $program->title,
            'discipline' => $program->discipline,
            'level' => $program->level,
            'description' => $program->description,
            'enrollment_fee' => 0.00,
            'currency' => 'NPR',
            'academic_tier' => 'junior',
        ]);
        $requestRevert->setUserResolver(fn () => $admin);
        $progController->update($requestRevert, $program->id);

        $program->refresh();
        $this->assert((float) $program->enrollment_fee === 0.0, "Database reverted enrollment_fee to 0.00 (Free)");
        $this->assert($program->isFree(), "Internship isFree() returns true for 0.00 NPR");
    }
}

$suite = new LocalBugFixTestSuite();
$suite->run();
