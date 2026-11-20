<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Console\Commands\BackfillOfferLettersCommand;
use App\Http\Controllers\Admin\AdminOfferLetterController;
use App\Http\Controllers\Admin\OfferLetterSettingsController;
use App\Http\Controllers\Public\OfferLetterVerificationController;
use App\Http\Controllers\Student\OfferLetterController;
use App\Jobs\SendOfferLetterJob;
use App\Mail\InternshipOfferLetterMail;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\OfferLetter;
use App\Models\OfferLetterSetting;
use App\Models\Payment;
use App\Models\User;
use App\Services\OfferLetterService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

echo "\n=================================================================\n";
echo "    INTERNPROVEN — FULL END-TO-END OFFER LETTER SYSTEM TEST      \n";
echo "=================================================================\n\n";

Mail::fake();
$service = new OfferLetterService();
$paymentService = new PaymentService();
$admin = User::where('role', 'admin')->first() ?: User::first();
$student = User::where('role', 'student')->first() ?: User::first();

// -------------------------------------------------------------
// 1. FREE ENROLLMENT LIFECYCLE
// -------------------------------------------------------------
echo "[TEST 1] Free Internship Enrollment Hook & Offer Letter Issuance...\n";
$freeInternship = Internship::where('enrollment_fee', 0)->first() ?: Internship::first();
$enrollment = Enrollment::firstOrCreate(
    ['user_id' => $student->id, 'internship_id' => $freeInternship->id],
    ['status' => 'in_progress', 'progress_percent' => 0.0, 'completed_tasks' => 0, 'enrolled_at' => now()]
);
$freeLetter = $service->issueForEnrollment($enrollment);
assert($freeLetter instanceof OfferLetter);
assert($freeLetter->status === 'active');
assert(!empty($freeLetter->file_path));
echo "  ✓ Free Offer Letter Issued: {$freeLetter->letter_number}\n";

// -------------------------------------------------------------
// 2. IDEMPOTENCY
// -------------------------------------------------------------
echo "[TEST 2] Strict Idempotency...\n";
$duplicateAttempt = $service->issueForEnrollment($enrollment);
assert($duplicateAttempt->id === $freeLetter->id);
echo "  ✓ Re-issuance returned identical record without duplicate DB entries\n";

// -------------------------------------------------------------
// 3. PDF INTEGRITY ON PRIVATE STORAGE
// -------------------------------------------------------------
echo "[TEST 3] Private Storage PDF Binary Verification...\n";
assert(Storage::disk('local')->exists($freeLetter->file_path));
$pdfData = Storage::disk('local')->get($freeLetter->file_path);
assert(str_starts_with($pdfData, '%PDF'));
assert(strlen($pdfData) > 5000);
echo "  ✓ Valid PDF binary on private disk: " . strlen($pdfData) . " bytes\n";

// -------------------------------------------------------------
// 4. TRANSACTIONAL EMAIL & QUEUE
// -------------------------------------------------------------
echo "[TEST 4] Queued Transactional Email Delivery...\n";
$job = new SendOfferLetterJob($freeLetter->id);
$job->handle($service);
$freshLetter = $freeLetter->fresh();
assert($freshLetter->email_status === 'sent');
assert($freshLetter->email_sent_at !== null);
echo "  ✓ SendOfferLetterJob processed: Status = sent\n";

// -------------------------------------------------------------
// 5. PUBLIC VERIFICATION ENDPOINT
// -------------------------------------------------------------
echo "[TEST 5] Public Verification Endpoint (/verify-offer/{token})...\n";
$verifyController = new OfferLetterVerificationController();
$req = Request::create("/verify-offer/{$freeLetter->verification_token}", 'GET');
$res = $verifyController->verify($req, $freeLetter->verification_token);
$props = $res->toResponse($req)->getOriginalContent()['page']['props'];
assert($props['status'] === 'valid');
assert($props['offerLetter']['letterNumber'] === $freeLetter->letter_number);
echo "  ✓ Public verification verified for valid token\n";

// -------------------------------------------------------------
// 6. STUDENT ACCESS & IDOR PROTECTION
// -------------------------------------------------------------
echo "[TEST 6] Student Access & IDOR Security Check...\n";
$studentController = new OfferLetterController();
$ownerReq = Request::create("/offer-letters/{$freeLetter->id}/download", 'GET');
$ownerReq->setUserResolver(fn() => $student);
$ownerRes = $studentController->download($ownerReq, $freeLetter->id, $service);
assert($ownerRes->getStatusCode() === 200);
assert($ownerRes->headers->get('Content-Type') === 'application/pdf');

$impostor = User::where('id', '!=', $student->id)->where('role', '!=', 'admin')->first();
if ($impostor) {
    $idorReq = Request::create("/offer-letters/{$freeLetter->id}/download", 'GET');
    $idorReq->setUserResolver(fn() => $impostor);
    try {
        $studentController->download($idorReq, $freeLetter->id, $service);
        echo "  FAILED: IDOR check failed!\n";
        exit(1);
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        assert($e->getStatusCode() === 403);
        echo "  ✓ IDOR protection verified: Status 403 Forbidden\n";
    }
}

// -------------------------------------------------------------
// 7. ADMIN MANAGEMENT (REVOCATION & AUDIT TRAIL)
// -------------------------------------------------------------
echo "[TEST 7] Admin Revocation & Audit Trail...\n";
$adminController = new AdminOfferLetterController();
$revokeReq = Request::create("/admin/offer-letters/{$freeLetter->id}/revoke", 'POST', [
    'reason' => 'Administrative QA test revocation',
]);
$revokeReq->setUserResolver(fn() => $admin);
$adminController->revoke($revokeReq, $freeLetter->id, $service);
assert($freeLetter->fresh()->status === 'revoked');

// Verify public page reflects revocation immediately
$revokedRes = $verifyController->verify($req, $freeLetter->verification_token);
$revokedProps = $revokedRes->toResponse($req)->getOriginalContent()['page']['props'];
assert($revokedProps['status'] === 'revoked');
echo "  ✓ Administrative revocation & public registry sync verified\n";

// Restore to active
$freeLetter->update(['status' => 'active', 'revocation_reason' => null, 'revoked_at' => null, 'revoked_by' => null]);

// -------------------------------------------------------------
// 8. ADMIN INSTITUTIONAL SETTINGS
// -------------------------------------------------------------
echo "[TEST 8] Admin Signatory Settings...\n";
$settingsController = new OfferLetterSettingsController();
$updateReq = Request::create('/admin/settings/offer-letters', 'POST', [
    'issuer_name' => 'InternProven Directorate',
    'signatory_name' => 'Admissions & Certification Board',
    'signatory_designation' => 'Program Coordinator',
    'official_email' => 'admissions@internproven.in',
    'contact_phone' => '+977-1-4790000',
    'company_address' => 'Kathmandu, Nepal',
    'website_url' => 'https://internproven.in',
]);
$updateReq->setUserResolver(fn() => $admin);
$settingsController->update($updateReq);
$setting = OfferLetterSetting::current();
assert($setting->signatory_name === 'Admissions & Certification Board');
echo "  ✓ Signatory settings updated and verified\n";

// -------------------------------------------------------------
// 9. ARTISAN BACKFILL COMMAND
// -------------------------------------------------------------
echo "[TEST 9] Safe Backfill Command Execution...\n";
$exit = Artisan::call('offer-letters:backfill', ['--dry-run' => true]);
assert($exit === 0);
echo "  ✓ Artisan offer-letters:backfill --dry-run executed successfully\n";

echo "\n=================================================================\n";
echo "   🎉 ALL 9 END-TO-END SYSTEM TESTS PASSED SUCCESSFULLY!         \n";
echo "=================================================================\n\n";
