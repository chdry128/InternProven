<?php

namespace App\Mail;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminSupportReplyStudentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SupportTicket $ticket,
        public SupportMessage $replyMessage
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[InternProven Support] Update on Ticket #{$this->ticket->id}: {$this->ticket->subject}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.support.admin-reply-student',
            with: [
                'ticket' => $this->ticket,
                'replyMessage' => $this->replyMessage,
                'student' => $this->ticket->user,
            ],
        );
    }
}
