<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Admin\AdminOfferLetterController;
use App\Http\Controllers\Admin\OfferLetterSettingsController;
use App\Models\OfferLetter;
use App\Models\OfferLetterSetting;
use App\Models\User;
use App\Services\OfferLetterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

echo "===============================================\n";
echo "   TESTING PHASE 8 & 9: ADMIN & BACKFILL       \n";
echo "===============================================\n\n";

Mail::fake();

$admin = User::where('role', 'admin')->first() ?: User::first();
$service = new OfferLetterService();

echo "1. Testing AdminOfferLetterController::index...\n";
$adminController = new AdminOfferLetterController();
$request = Request::create('/admin/offer-letters', 'GET');
$request->setUserResolver(fn() => $admin);

$response = $adminController->index($request);
$props = $response->toResponse($request)->getOriginalContent()['page']['props'];

echo "   Stats: Total = {$props['stats']['totalIssued']}, Active = {$props['stats']['activeCount']}, Revoked = {$props['stats']['revokedCount']}\n";
echo "   Loaded offer letters count: " . count($props['offerLetters']) . "\n";
if (!isset($props['stats']['totalIssued'])) {
    echo "   FAILED: Stats not returned.\n";
    exit(1);
}

echo "\n2. Testing AdminOfferLetterController::download...\n";
$letter = OfferLetter::first();
if ($letter) {
    $downloadReq = Request::create("/admin/offer-letters/{$letter->id}/download", 'GET');
    $downloadReq->setUserResolver(fn() => $admin);
    $downRes = $adminController->download($downloadReq, $letter->id, $service);
    echo "   Admin download status: " . $downRes->getStatusCode() . "\n";
    echo "   Content-Type: " . $downRes->headers->get('Content-Type') . "\n";
    if ($downRes->getStatusCode() !== 200) {
        echo "   FAILED: Admin download did not return 200.\n";
        exit(1);
    }
}

echo "\n3. Testing AdminOfferLetterController::revoke & resend...\n";
if ($letter) {
    // Revoke
    $revokeReq = Request::create("/admin/offer-letters/{$letter->id}/revoke", 'POST', [
        'reason' => 'Administrative unit test verification reason',
    ]);
    $revokeReq->setUserResolver(fn() => $admin);
    $adminController->revoke($revokeReq, $letter->id, $service);
    $revokedLetter = $letter->fresh();
    echo "   Revocation status: " . $revokedLetter->status . "\n";
    echo "   Reason: " . $revokedLetter->revocation_reason . "\n";

    // Restore to active for resend test
    $revokedLetter->update(['status' => 'active', 'revocation_reason' => null, 'revoked_at' => null, 'revoked_by' => null]);

    // Resend
    $resendReq = Request::create("/admin/offer-letters/{$letter->id}/resend", 'POST');
    $resendReq->setUserResolver(fn() => $admin);
    $adminController->resend($resendReq, $letter->id, $service);
    echo "   Resend dispatched: Email status = " . $letter->fresh()->email_status . "\n";
}

echo "\n4. Testing OfferLetterSettingsController...\n";
$settingsController = new OfferLetterSettingsController();
$settingsReq = Request::create('/admin/settings/offer-letters', 'GET');
$settingsReq->setUserResolver(fn() => $admin);

$settingsRes = $settingsController->index();
$settingsProps = $settingsRes->toResponse($settingsReq)->getOriginalContent()['page']['props'];
echo "   Current Issuer: " . $settingsProps['settings']['issuerName'] . "\n";
echo "   Current Signatory: " . $settingsProps['settings']['signatoryName'] . "\n";

// Update settings
$updateReq = Request::create('/admin/settings/offer-letters', 'POST', [
    'issuer_name' => 'InternProven Directorate',
    'signatory_name' => 'Admissions & Certification Board',
    'signatory_designation' => 'Director of Academic Affairs',
    'official_email' => 'admissions@internproven.in',
    'contact_phone' => '+977-1-4791111',
    'company_address' => 'Kathmandu, Nepal',
    'website_url' => 'https://internproven.in',
]);
$updateReq->setUserResolver(fn() => $admin);
$settingsController->update($updateReq);

$updatedSetting = OfferLetterSetting::current();
echo "   Updated Signatory: " . $updatedSetting->signatory_name . "\n";
echo "   Updated Designation: " . $updatedSetting->signatory_designation . "\n";
if ($updatedSetting->signatory_designation !== 'Director of Academic Affairs') {
    echo "   FAILED: Setting did not update.\n";
    exit(1);
}

echo "\n5. Testing Safe Backfill Artisan Command...\n";
// Dry run test
$exitCodeDry = Artisan::call('offer-letters:backfill', ['--dry-run' => true]);
echo "   Artisan offer-letters:backfill --dry-run Exit Code: {$exitCodeDry}\n";
echo "   Output: " . trim(Artisan::output()) . "\n\n";

// Live execution test
$exitCodeLive = Artisan::call('offer-letters:backfill');
echo "   Artisan offer-letters:backfill Exit Code: {$exitCodeLive}\n";
echo "   Output: " . trim(Artisan::output()) . "\n";

if ($exitCodeDry !== 0 || $exitCodeLive !== 0) {
    echo "   FAILED: Backfill command returned non-zero exit code.\n";
    exit(1);
}

echo "\n===============================================\n";
echo "   PHASE 8 & 9 VERIFICATION: ALL PASSED!      \n";
echo "===============================================\n";
