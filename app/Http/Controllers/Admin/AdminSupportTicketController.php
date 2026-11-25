<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminSupportReplyStudentMail;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AdminSupportTicketController extends Controller
{
    /**
     * Display a listing of all support tickets with filters and search.
     */
    public function index(Request $request): Response
    {
        $query = SupportTicket::query()
            ->with([
                'user:id,name,email,institution',
                'latestMessage.sender:id,name,role',
            ]);

        // Status Filter
        if ($request->filled('status') && in_array($request->status, SupportTicket::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        // Category Filter
        if ($request->filled('category') && in_array($request->category, SupportTicket::CATEGORIES, true)) {
            $query->where('category', $request->category);
        }

        // Search Filter (Subject, Student Name, Student Email)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $tickets = $query->orderBy('updated_at', 'desc')
            ->paginate(15)
            ->withQueryString()
            ->through(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'subject' => $ticket->subject,
                    'category' => $ticket->category,
                    'status' => $ticket->status,
                    'createdAt' => $ticket->created_at?->format('M d, Y H:i'),
                    'updatedAt' => $ticket->updated_at?->format('M d, Y H:i'),
                    'student' => [
                        'id' => $ticket->user?->id,
                        'name' => $ticket->user?->name ?? 'Unknown Student',
                        'email' => $ticket->user?->email ?? 'No email',
                        'institution' => $ticket->user?->institution,
                    ],
                    'latestMessage' => $ticket->latestMessage ? [
                        'message' => $ticket->latestMessage->message,
                        'senderName' => $ticket->latestMessage->sender?->name ?? 'User',
                        'senderRole' => $ticket->latestMessage->sender?->role ?? 'student',
                        'createdAt' => $ticket->latestMessage->created_at?->format('M d, Y H:i'),
                    ] : null,
                ];
            });

        // Quick metrics
        $counts = [
            'all' => SupportTicket::count(),
            'open' => SupportTicket::where('status', SupportTicket::STATUS_OPEN)->count(),
            'in_progress' => SupportTicket::where('status', SupportTicket::STATUS_IN_PROGRESS)->count(),
            'resolved' => SupportTicket::where('status', SupportTicket::STATUS_RESOLVED)->count(),
            'closed' => SupportTicket::where('status', SupportTicket::STATUS_CLOSED)->count(),
        ];

        return Inertia::render('admin/SupportInbox', [
            'tickets' => $tickets,
            'filters' => [
                'status' => $request->input('status', ''),
                'category' => $request->input('category', ''),
                'search' => $request->input('search', ''),
            ],
            'categories' => SupportTicket::CATEGORIES,
            'statuses' => SupportTicket::STATUSES,
            'counts' => $counts,
        ]);
    }

    /**
     * Display the specified ticket conversation with admin controls.
     */
    public function show(int $id): Response
    {
        $ticket = SupportTicket::with([
            'user:id,name,email,institution,degree',
            'messages.sender:id,name,role',
        ])->findOrFail($id);

        return Inertia::render('admin/SupportTicketDetail', [
            'ticket' => [
                'id' => $ticket->id,
                'subject' => $ticket->subject,
                'category' => $ticket->category,
                'status' => $ticket->status,
                'createdAt' => $ticket->created_at?->format('M d, Y H:i'),
                'updatedAt' => $ticket->updated_at?->format('M d, Y H:i'),
                'student' => [
                    'id' => $ticket->user?->id,
                    'name' => $ticket->user?->name ?? 'Unknown Student',
                    'email' => $ticket->user?->email ?? 'N/A',
                    'institution' => $ticket->user?->institution ?? 'N/A',
                    'degree' => $ticket->user?->degree ?? 'N/A',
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
            'statuses' => SupportTicket::STATUSES,
            'categories' => SupportTicket::CATEGORIES,
        ]);
    }

    /**
     * Admin reply to a support ticket.
     */
    public function reply(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::findOrFail($id);

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:5000'],
            'status' => ['nullable', 'string', Rule::in(SupportTicket::STATUSES)],
        ]);

        $message = SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'sender_id' => $request->user()->id,
            'message' => trim($validated['message']),
        ]);

        // Update status: default to in_progress if currently open and no explicit status chosen
        if (!empty($validated['status'])) {
            $ticket->status = $validated['status'];
        } elseif ($ticket->status === SupportTicket::STATUS_OPEN) {
            $ticket->status = SupportTicket::STATUS_IN_PROGRESS;
        }

        $ticket->touch();
        $ticket->save();

        // Non-blocking safe notification to student
        if ($ticket->user?->email) {
            try {
                Mail::to($ticket->user->email)->send(new AdminSupportReplyStudentMail($ticket, $message));
            } catch (\Throwable $e) {
                Log::error('Support Ticket Admin Reply Notification Failed: ' . $e->getMessage(), [
                    'ticket_id' => $ticket->id,
                ]);
            }
        }

        return back()->with('success', 'Reply posted and student notified.');
    }

    /**
     * Update the status of a support ticket.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(SupportTicket::STATUSES)],
        ]);

        $ticket->status = $validated['status'];
        $ticket->touch();
        $ticket->save();

        return back()->with('success', "Ticket status updated to " . strtoupper($ticket->status) . ".");
    }
}
