<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OfferLetter;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class TestDirectMail extends Mailable
{
    use SerializesModels;

    public function __construct(public OfferLetter $offerLetter) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Test Offer Letter — {$this->offerLetter->letter_number}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.offer-letter',
            with: ['offerLetter' => $this->offerLetter],
        );
    }

    public function attachments(): array
    {
        $fullPath = Storage::disk('local')->path($this->offerLetter->file_path);
        echo "Attachment fullPath: {$fullPath}\n";
        echo "File exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";

        return [
            Attachment::fromPath($fullPath)
                ->as('InternProven-Offer-Letter-' . $this->offerLetter->letter_number . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}

$letter = OfferLetter::first();
Config::set('mail.default', 'log');

$mail = new TestDirectMail($letter);
Mail::to($letter->student_email)->send($mail);

echo "Mail sent successfully to log!\n";
$log = file_get_contents(storage_path('logs/laravel.log'));
$last500 = substr($log, -1500);
if (strpos($last500, 'Content-Type: application/pdf') !== false) {
    echo "SUCCESS: Content-Type: application/pdf confirmed in mail log!\n";
}
if (strpos($last500, 'filename=InternProven-Offer-Letter') !== false) {
    echo "SUCCESS: filename header confirmed in mail log!\n";
}
