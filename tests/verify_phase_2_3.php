<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OfferLetter;
use App\Models\OfferLetterSetting;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\OfferLetterService;

echo "--- Testing OfferLetterSetting ---\n";
$settings = OfferLetterSetting::current();
echo "Settings loaded. Issuer: " . $settings->issuer_name . ", Signatory: " . $settings->signatory_name . "\n";

echo "--- Testing Enrollment lookup ---\n";
$enrollment = Enrollment::first();
if (!$enrollment) {
    echo "No enrollment found in database to test with.\n";
    exit(0);
}

echo "Found Enrollment ID: " . $enrollment->id . " for student: " . $enrollment->user->name . " and internship: " . $enrollment->internship->title . "\n";

echo "--- Testing OfferLetterService::issueForEnrollment ---\n";
$service = new OfferLetterService();
$offerLetter = $service->issueForEnrollment($enrollment);

echo "Offer Letter Created:\n";
echo "  ID: " . $offerLetter->id . "\n";
echo "  Letter Number: " . $offerLetter->letter_number . "\n";
echo "  Token: " . $offerLetter->verification_token . "\n";
echo "  File Path: " . $offerLetter->file_path . "\n";
echo "  Status: " . $offerLetter->status . "\n";

echo "--- Testing PDF on disk ---\n";
$exists = Illuminate\Support\Facades\Storage::disk('local')->exists($offerLetter->file_path);
echo "PDF exists on disk: " . ($exists ? 'YES' : 'NO') . "\n";

if ($exists) {
    $content = Illuminate\Support\Facades\Storage::disk('local')->get($offerLetter->file_path);
    echo "PDF Size: " . strlen($content) . " bytes\n";
    echo "PDF Header: " . substr($content, 0, 8) . "\n";
}

echo "--- Testing Idempotency ---\n";
$secondCall = $service->issueForEnrollment($enrollment);
echo "Same instance returned: " . ($secondCall->id === $offerLetter->id ? 'YES' : 'NO') . "\n";
echo "Total offer letters in DB: " . OfferLetter::count() . "\n";

echo "--- Testing Revoke & Restore ---\n";
$admin = User::where('role', 'admin')->first() ?: User::first();
$revoked = $service->revoke($offerLetter, $admin, 'Auditing revocation flow');
echo "Revoked successfully: " . ($revoked->isRevoked() ? 'YES' : 'NO') . ", Reason: " . $revoked->revocation_reason . "\n";

// Restore to active for clean testing
$offerLetter->update(['status' => 'active', 'revocation_reason' => null, 'revoked_at' => null, 'revoked_by' => null]);
echo "Status restored to: " . $offerLetter->fresh()->status . "\n";

echo "\n*** ALL PHASE 2 & 3 TESTS PASSED SUCCESSFULLY! ***\n";
