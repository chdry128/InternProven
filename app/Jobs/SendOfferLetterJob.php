<?php

namespace App\Jobs;

use App\Mail\InternshipOfferLetterMail;
use App\Models\OfferLetter;
use App\Services\OfferLetterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOfferLetterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        public string $offerLetterId
    ) {}

    public function handle(OfferLetterService $offerLetterService): void
    {
        $offerLetter = OfferLetter::find($this->offerLetterId);

        if (!$offerLetter) {
            Log::warning("SendOfferLetterJob: Offer letter {$this->offerLetterId} not found.");
            return;
        }

        // Do not deliver if revoked
        if ($offerLetter->isRevoked()) {
            Log::info("SendOfferLetterJob: Offer letter {$offerLetter->letter_number} is revoked; skipping delivery.");
            return;
        }

        try {
            // Ensure the PDF document exists in private storage before attaching
            $offerLetterService->ensurePdfStored($offerLetter);

            // Send transactional email
            Mail::to($offerLetter->student_email)->send(new InternshipOfferLetterMail($offerLetter));

            $offerLetter->update([
                'email_status' => 'sent',
                'email_sent_at' => now(),
                'email_error' => null,
            ]);

            Log::info("SendOfferLetterJob: Successfully sent offer letter {$offerLetter->letter_number} to {$offerLetter->student_email}");
        } catch (\Throwable $e) {
            $offerLetter->increment('email_retry_count');
            $offerLetter->update([
                'email_status' => 'failed',
                'email_error' => substr($e->getMessage(), 0, 1000),
            ]);

            Log::error("SendOfferLetterJob: Failed delivering offer letter {$offerLetter->letter_number} to {$offerLetter->student_email}: " . $e->getMessage());

            // Re-throw so Laravel queue manager can retry if attempts remain
            throw $e;
        }
    }
}
