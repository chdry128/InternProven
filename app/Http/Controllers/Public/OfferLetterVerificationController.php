<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\OfferLetter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OfferLetterVerificationController extends Controller
{
    /**
     * Public verification endpoint for an offer letter token or letter number.
     * Accessible by anyone worldwide; rate-limited.
     */
    public function verify(Request $request, string $token): Response
    {
        $cleanToken = trim($token);

        // Find by verification_token or letter_number (case-insensitive)
        $offerLetter = OfferLetter::with(['user', 'internship'])
            ->where('verification_token', $cleanToken)
            ->orWhere('letter_number', strtoupper($cleanToken))
            ->first();

        if (!$offerLetter) {
            return Inertia::render('OfferLetterVerification', [
                'status' => 'not_found',
                'token' => $cleanToken,
                'seo' => [
                    'title' => 'Offer Letter Not Found | InternProven',
                    'robots' => 'noindex, nofollow',
                ],
            ]);
        }

        $isRevoked = $offerLetter->isRevoked();

        return Inertia::render('OfferLetterVerification', [
            'status' => $isRevoked ? 'revoked' : 'valid',
            'token' => $cleanToken,
            'offerLetter' => [
                'id' => $offerLetter->id,
                'letterNumber' => $offerLetter->letter_number,
                'studentName' => $offerLetter->student_name,
                'internshipTitle' => $offerLetter->internship_title,
                'discipline' => $offerLetter->discipline,
                'academicCategory' => $offerLetter->academic_category ?: 'Practical Industry Track',
                'positionTitle' => $offerLetter->position_title ?: 'Practical Intern & Research Trainee',
                'estimatedDuration' => $offerLetter->estimated_duration ?: '4 Weeks',
                'weeklyEffort' => $offerLetter->weekly_effort ?: 'Flexible / Project-Based',
                'issueDate' => $offerLetter->issue_date ? $offerLetter->issue_date->format('F d, Y') : null,
                'startDate' => $offerLetter->start_date ? $offerLetter->start_date->format('F d, Y') : null,
                'expectedCompletionDate' => $offerLetter->expected_completion_date ? $offerLetter->expected_completion_date->format('F d, Y') : null,
                'issuerName' => $offerLetter->issuer_name ?: 'InternProven',
                'signatoryName' => $offerLetter->signatory_name ?: 'Admissions & Academic Board',
                'signatoryDesignation' => $offerLetter->signatory_designation ?: 'Program Coordinator',
                'status' => $offerLetter->status,
                'revocationReason' => $offerLetter->revocation_reason,
                'revokedAt' => $offerLetter->revoked_at ? $offerLetter->revoked_at->format('F d, Y H:i') : null,
                'verificationUrl' => $offerLetter->getVerificationUrl(),
            ],
            'seo' => [
                'title' => "Offer Letter Verification — {$offerLetter->student_name} | InternProven",
                'description' => "Official digital verification for InternProven Offer Letter {$offerLetter->letter_number} issued to {$offerLetter->student_name}.",
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }
}
