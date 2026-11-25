<?php

namespace App\Mail;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewSupportTicketAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SupportTicket $ticket,
        public SupportMessage $initialMessage
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[New Support Ticket #{$this->ticket->id}] {$this->ticket->subject}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.support.new-ticket-admin',
            with: [
                'ticket' => $this->ticket,
                'messageBody' => $this->initialMessage->message,
                'student' => $this->ticket->user,
            ],
        );
    }
}
