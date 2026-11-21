<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Internship;
use App\Models\OfferLetter;
use App\Services\OfferLetterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class AdminOfferLetterController extends Controller
{
    /**
     * Display the paginated and searchable list of offer letters in admin console.
     */
    public function index(Request $request): Response
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $emailStatus = $request->query('email_status');
        $internshipId = $request->query('internship_id');

        $query = OfferLetter::with(['user', 'internship', 'revokedByAdmin'])
            ->orderBy('created_at', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                    ->orWhere('verification_token', 'like', "%{$search}%")
                    ->orWhere('student_name', 'like', "%{$search}%")
                    ->orWhere('student_email', 'like', "%{$search}%")
                    ->orWhere('internship_title', 'like', "%{$search}%");
            });
        }

        if (!empty($status) && in_array($status, ['active', 'revoked'])) {
            $query->where('status', $status);
        }

        if (!empty($emailStatus) && in_array($emailStatus, ['pending', 'sent', 'failed'])) {
            $query->where('email_status', $emailStatus);
        }

        if (!empty($internshipId) && $internshipId !== 'all') {
            $query->where('internship_id', $internshipId);
        }

        $offerLetters = $query->get()->map(function ($letter) {
            return [
                'id' => $letter->id,
                'letterNumber' => $letter->letter_number,
                'verificationToken' => $letter->verification_token,
                'studentName' => $letter->student_name,
                'studentEmail' => $letter->student_email,
                'internshipTitle' => $letter->internship_title,
                'discipline' => $letter->discipline,
                'academicCategory' => $letter->academic_category,
                'positionTitle' => $letter->position_title,
                'issueDate' => $letter->issue_date ? $letter->issue_date->format('M d, Y') : null,
                'startDate' => $letter->start_date ? $letter->start_date->format('M d, Y') : null,
                'status' => $letter->status,
                'revocationReason' => $letter->revocation_reason,
                'revokedAt' => $letter->revoked_at ? $letter->revoked_at->format('M d, Y H:i') : null,
                'revokedByName' => $letter->revokedByAdmin?->name,
                'emailStatus' => $letter->email_status,
                'emailSentAt' => $letter->email_sent_at ? $letter->email_sent_at->format('M d, Y H:i') : null,
                'emailError' => $letter->email_error,
                'emailRetryCount' => $letter->email_retry_count,
                'verificationUrl' => $letter->getVerificationUrl(),
                'downloadUrl' => route('admin.offer-letters.download', $letter->id),
            ];
        });

        $stats = [
            'totalIssued' => OfferLetter::count(),
            'activeCount' => OfferLetter::where('status', 'active')->count(),
            'revokedCount' => OfferLetter::where('status', 'revoked')->count(),
            'emailSentCount' => OfferLetter::where('email_status', 'sent')->count(),
            'emailFailedCount' => OfferLetter::where('email_status', 'failed')->count(),
        ];

        $internships = Internship::select('id', 'title')->orderBy('title')->get();

        return Inertia::render('admin/OfferLetters', [
            'offerLetters' => $offerLetters,
            'stats' => $stats,
            'filters' => [
                'search' => $search ?: '',
                'status' => $status ?: 'all',
                'email_status' => $emailStatus ?: 'all',
                'internship_id' => $internshipId ?: 'all',
            ],
            'internships' => $internships,
        ]);
    }

    /**
     * Download the standard Offer Letter PDF as admin.
     * Supports lookup by primary ID, letter_number, verification_token, or enrollment_id.
     */
    public function download(Request $request, string $id, OfferLetterService $service): SymfonyResponse
    {
        $offerLetter = OfferLetter::where('id', $id)
            ->orWhere('letter_number', $id)
            ->orWhere('verification_token', $id)
            ->orWhere('enrollment_id', $id)
            ->firstOrFail();

        $storedFilename = $service->ensurePdfStored($offerLetter);
        $offerLetter->refresh();

        $filePath = $offerLetter->file_path ?: $storedFilename;

        if (!Storage::disk('local')->exists($filePath)) {
            $pdfContent = $service->generatePdfContent($offerLetter);
            Storage::disk('local')->put($filePath, $pdfContent);
        } else {
            $pdfContent = Storage::disk('local')->get($filePath);
        }

        $filename = 'InternProven-Offer-Letter-' . $offerLetter->letter_number . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfContent),
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Revoke an active offer letter with a mandatory administrative reason.
     */
    public function revoke(Request $request, string $id, OfferLetterService $service): RedirectResponse
    {
        $offerLetter = OfferLetter::where('id', $id)->firstOrFail();

        $validated = $request->validate([
            'reason' => 'required|string|min:3|max:1000',
        ]);

        $service->revoke($offerLetter, $request->user(), $validated['reason']);

        return back()->with('success', "Offer letter {$offerLetter->letter_number} has been revoked successfully.");
    }

    /**
     * Re-send or retry transactional email for an offer letter.
     */
    public function resend(Request $request, string $id, OfferLetterService $service): RedirectResponse
    {
        $offerLetter = OfferLetter::where('id', $id)->firstOrFail();

        if ($offerLetter->isRevoked()) {
            return back()->with('error', "Cannot send an email for revoked offer letter {$offerLetter->letter_number}.");
        }

        $service->resendEmail($offerLetter);

        return back()->with('success', "Offer letter email delivery dispatched to {$offerLetter->student_email}.");
    }
}
