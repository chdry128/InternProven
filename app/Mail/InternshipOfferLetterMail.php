<?php

namespace App\Mail;

use App\Models\OfferLetter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class InternshipOfferLetterMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public OfferLetter $offerLetter
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Official Internship Offer Letter — {$this->offerLetter->internship_title} [{$this->offerLetter->letter_number}]",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.offer-letter',
            with: [
                'offerLetter' => $this->offerLetter,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if ($this->offerLetter->file_path && Storage::disk('local')->exists($this->offerLetter->file_path)) {
            return [
                Attachment::fromStorageDisk('local', $this->offerLetter->file_path)
                    ->as('InternProven-Offer-Letter-' . $this->offerLetter->letter_number . '.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
