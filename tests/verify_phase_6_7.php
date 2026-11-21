<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Enrollment;
use App\Models\OfferLetter;
use App\Models\User;
use App\Http\Controllers\Public\OfferLetterVerificationController;
use App\Http\Controllers\Student\OfferLetterController;
use App\Services\OfferLetterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

echo "===============================================\n";
echo "   TESTING PHASE 6 & 7: VERIFICATION & ACCESS \n";
echo "===============================================\n\n";

$offerLetter = OfferLetter::first();
if (!$offerLetter) {
    echo "ERROR: No offer letter in database.\n";
    exit(1);
}

$service = new OfferLetterService();

echo "1. Testing Public OfferLetterVerificationController...\n";
$verifyController = new OfferLetterVerificationController();

// A. Valid token lookup
$request = Request::create("/verify-offer/{$offerLetter->verification_token}", 'GET');
$response = $verifyController->verify($request, $offerLetter->verification_token);
$props = $response->toResponse($request)->getOriginalContent()['page']['props'];

echo "   Lookup by verification_token: Status = {$props['status']}\n";
if ($props['status'] !== 'valid') {
    echo "   FAILED: Expected valid status.\n";
    exit(1);
}
echo "   Student Name verified: {$props['offerLetter']['studentName']}\n";
echo "   Internship Title verified: {$props['offerLetter']['internshipTitle']}\n";

// B. Lookup by Letter Number
$responseByNumber = $verifyController->verify($request, $offerLetter->letter_number);
$propsByNumber = $responseByNumber->toResponse($request)->getOriginalContent()['page']['props'];
echo "   Lookup by letter_number ({$offerLetter->letter_number}): Status = {$propsByNumber['status']}\n";
if ($propsByNumber['status'] !== 'valid') {
    echo "   FAILED: Expected valid status for letter number lookup.\n";
    exit(1);
}

// C. Non-existent token lookup
$notFoundResponse = $verifyController->verify($request, 'NON-EXISTENT-TOKEN-12345');
$propsNotFound = $notFoundResponse->toResponse($request)->getOriginalContent()['page']['props'];
echo "   Lookup for non-existent token: Status = {$propsNotFound['status']}\n";
if ($propsNotFound['status'] !== 'not_found') {
    echo "   FAILED: Expected not_found status.\n";
    exit(1);
}

// D. Revoked offer letter lookup
$admin = User::where('role', 'admin')->first() ?: User::first();
$service->revoke($offerLetter, $admin, 'Security compliance audit test');
$revokedResponse = $verifyController->verify($request, $offerLetter->verification_token);
$propsRevoked = $revokedResponse->toResponse($request)->getOriginalContent()['page']['props'];
echo "   Lookup for revoked offer letter: Status = {$propsRevoked['status']}\n";
echo "   Revocation reason verified: {$propsRevoked['offerLetter']['revocationReason']}\n";
if ($propsRevoked['status'] !== 'revoked') {
    echo "   FAILED: Expected revoked status.\n";
    exit(1);
}

// Restore status to active
$offerLetter->update(['status' => 'active', 'revocation_reason' => null, 'revoked_at' => null, 'revoked_by' => null]);

echo "\n2. Testing Student Download & IDOR Protection...\n";
$downloadController = new OfferLetterController();

// A. Authorized student download
$owner = $offerLetter->user;
$authRequest = Request::create("/offer-letters/{$offerLetter->id}/download", 'GET');
$authRequest->setUserResolver(fn() => $owner);

$downloadResponse = $downloadController->download($authRequest, $offerLetter->id, $service);
echo "   Owner download response status: " . $downloadResponse->getStatusCode() . "\n";
echo "   Content-Type: " . $downloadResponse->headers->get('Content-Type') . "\n";
echo "   Content-Disposition: " . $downloadResponse->headers->get('Content-Disposition') . "\n";
if ($downloadResponse->getStatusCode() !== 200 || $downloadResponse->headers->get('Content-Type') !== 'application/pdf') {
    echo "   FAILED: Owner could not download PDF.\n";
    exit(1);
}

// B. Strict IDOR protection test: User B attempts to download User A's letter
$otherUser = User::where('id', '!=', $owner->id)->where('role', '!=', 'admin')->first();
if ($otherUser) {
    $idorRequest = Request::create("/offer-letters/{$offerLetter->id}/download", 'GET');
    $idorRequest->setUserResolver(fn() => $otherUser);

    try {
        $downloadController->download($idorRequest, $offerLetter->id, $service);
        echo "   FAILED: IDOR check did not block unauthorized user!\n";
        exit(1);
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        echo "   IDOR Protection Verified: Status " . $e->getStatusCode() . " Forbidden correctly returned for unauthorized user.\n";
    }
} else {
    echo "   Skipping IDOR test (single user in test database).\n";
}

// C. Admin can download any offer letter
if ($admin) {
    $adminRequest = Request::create("/offer-letters/{$offerLetter->id}/download", 'GET');
    $adminRequest->setUserResolver(fn() => $admin);
    $adminResponse = $downloadController->download($adminRequest, $offerLetter->id, $service);
    echo "   Admin download override: Status " . $adminResponse->getStatusCode() . " OK.\n";
}

echo "\n===============================================\n";
echo "   PHASE 6 & 7 VERIFICATION: ALL PASSED!      \n";
echo "===============================================\n";
