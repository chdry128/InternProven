<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\OfferLetter;
use App\Services\OfferLetterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class OfferLetterController extends Controller
{
    /**
     * Download standard PDF offer letter with strict IDOR ownership checks.
     * Supports lookup by primary ID, letter_number, verification_token, or enrollment_id.
     */
    public function download(Request $request, string $id, OfferLetterService $offerLetterService): Response
    {
        $user = $request->user();

        // Resilient lookup: Find by primary key (ol_...), letter_number (IP-OFR-...), verification_token, or enrollment_id
        $offerLetter = OfferLetter::where('id', $id)
            ->orWhere('letter_number', $id)
            ->orWhere('verification_token', $id)
            ->orWhere('enrollment_id', $id)
            ->firstOrFail();

        // Strict IDOR protection: only the student who owns this letter or a platform admin can download it
        if ($offerLetter->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized: You do not have permission to download this offer letter.');
        }

        // Ensure PDF is generated and safely stored in private storage
        $storedFilename = $offerLetterService->ensurePdfStored($offerLetter);
        $offerLetter->refresh();

        $filePath = $offerLetter->file_path ?: $storedFilename;

        if (!Storage::disk('local')->exists($filePath)) {
            // Self-healing fallback: Generate PDF on-the-fly and store
            $pdfContent = $offerLetterService->generatePdfContent($offerLetter);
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
}
