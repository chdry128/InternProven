<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Mail\NewSupportTicketAdminMail;
use App\Mail\StudentSupportReplyAdminMail;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SupportTicketController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the student's support tickets.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $tickets = SupportTicket::query()
            ->where('user_id', $user->id)
            ->with(['latestMessage.sender:id,name,role'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'subject' => $ticket->subject,
                    'category' => $ticket->category,
                    'status' => $ticket->status,
                    'canReply' => $ticket->canReply(),
                    'createdAt' => $ticket->created_at?->format('M d, Y H:i'),
                    'updatedAt' => $ticket->updated_at?->format('M d, Y H:i'),
                    'latestMessage' => $ticket->latestMessage ? [
                        'message' => $ticket->latestMessage->message,
                        'senderName' => $ticket->latestMessage->sender?->name ?? 'User',
                        'senderRole' => $ticket->latestMessage->sender?->role ?? 'student',
                        'createdAt' => $ticket->latestMessage->created_at?->format('M d, Y H:i'),
                    ] : null,
                ];
            });

        return Inertia::render('student/SupportIndex', [
            'tickets' => $tickets,
            'categories' => SupportTicket::CATEGORIES,
        ]);
    }

    /**
     * Show the form for creating a new support ticket.
     */
    public function create(): Response
    {
        return Inertia::render('student/SupportCreate', [
            'categories' => SupportTicket::CATEGORIES,
        ]);
    }

    /**
     * Store a newly created support ticket in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'min:5', 'max:200'],
            'category' => ['required', 'string', Rule::in(SupportTicket::CATEGORIES)],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $user = $request->user();

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'subject' => trim($validated['subject']),
            'category' => $validated['category'],
            'status' => SupportTicket::STATUS_OPEN,
        ]);

        $message = SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'sender_id' => $user->id,
            'message' => trim($validated['message']),
        ]);

        // Non-blocking safe notification to admin support mailbox
        try {
            $adminEmail = config('branding.support_email', 'support@internproven.in');
            Mail::to($adminEmail)->send(new NewSupportTicketAdminMail($ticket, $message));
        } catch (\Throwable $e) {
            Log::error('Support Ticket Admin Notification Failed: ' . $e->getMessage(), [
                'ticket_id' => $ticket->id,
            ]);
        }

        return redirect()->route('student.support.show', $ticket->id)
            ->with('success', 'Support ticket submitted successfully. Our team aims to respond within 24 hours.');
    }

    /**
     * Display the specified support ticket conversation.
     */
    public function show(Request $request, int $id): Response
    {
        $ticket = SupportTicket::with([
            'user:id,name,email,institution,degree',
            'messages.sender:id,name,role',
        ])->findOrFail($id);

        $this->authorize('view', $ticket);

        return Inertia::render('student/SupportShow', [
            'ticket' => [
                'id' => $ticket->id,
                'subject' => $ticket->subject,
                'category' => $ticket->category,
                'status' => $ticket->status,
                'canReply' => $ticket->canReply(),
                'createdAt' => $ticket->created_at?->format('M d, Y H:i'),
                'updatedAt' => $ticket->updated_at?->format('M d, Y H:i'),
                'user' => [
                    'id' => $ticket->user->id,
                    'name' => $ticket->user->name,
                    'email' => $ticket->user->email,
                ],
                'messages' => $ticket->messages->map(function ($msg) {
                    return [
                        'id' => $msg->id,
                        'message' => $msg->message,
                        'senderId' => $msg->sender_id,
                        'senderName' => $msg->sender?->name ?? 'User',
                        'senderRole' => $msg->sender?->role ?? 'student',
                        'createdAt' => $msg->created_at?->format('M d, Y H:i'),
                    ];
                }),
            ],
        ]);
    }

    /**
     * Add a student reply to an active support ticket.
     */
    public function reply(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::findOrFail($id);

        $this->authorize('reply', $ticket);

        if (!$ticket->canReply()) {
            return back()->with('error', 'This ticket is closed and cannot receive new replies.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        $message = SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'sender_id' => $request->user()->id,
            'message' => trim($validated['message']),
        ]);

        // If ticket was resolved, reopen as open so admin knows student responded
        if ($ticket->status === SupportTicket::STATUS_RESOLVED) {
            $ticket->status = SupportTicket::STATUS_OPEN;
        }
        $ticket->touch();
        $ticket->save();

        // Non-blocking safe notification to admin
        try {
            $adminEmail = config('branding.support_email', 'support@internproven.in');
            Mail::to($adminEmail)->send(new StudentSupportReplyAdminMail($ticket, $message));
        } catch (\Throwable $e) {
            Log::error('Support Ticket Student Reply Notification Failed: ' . $e->getMessage(), [
                'ticket_id' => $ticket->id,
            ]);
        }

        return back()->with('success', 'Your reply has been sent to the support team.');
    }
}
