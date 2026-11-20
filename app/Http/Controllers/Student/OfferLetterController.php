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
     */
    public function download(Request $request, string $id, OfferLetterService $offerLetterService): Response
    {
        $user = $request->user();

        // Find by primary key (ol_...) or letter_number (IP-OFR-...)
        $offerLetter = OfferLetter::where('id', $id)
            ->orWhere('letter_number', $id)
            ->firstOrFail();

        // Strict IDOR protection: only the student who owns this letter or a platform admin can download it
        if ($offerLetter->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized: You do not have permission to download this offer letter.');
        }

        // Ensure PDF is generated and safely stored in private storage
        $offerLetterService->ensurePdfStored($offerLetter);

        if (!Storage::disk('local')->exists($offerLetter->file_path)) {
            abort(404, 'Offer letter document could not be located.');
        }

        $pdfContent = Storage::disk('local')->get($offerLetter->file_path);
        $filename = 'InternProven-Offer-Letter-' . $offerLetter->letter_number . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfContent),
            'Cache-Control' => 'no-cache, private',
        ]);
    }
}
