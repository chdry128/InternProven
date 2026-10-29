<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    /**
     * Display student activity notifications.
     */
    public function index(Request $request): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();

        $notifications = Notification::where('user_id', $user?->id)
            ->latest()
            ->get()
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title,
                    'description' => $n->message,
                    'timestamp' => $n->created_at?->diffForHumans() ?? 'Recently',
                    'isUnread' => !$n->is_read,
                    'icon' => match ($n->type) {
                        'submission_approved' => 'check_circle',
                        'revision_requested' => 'chat_bubble',
                        'certificate_issued' => 'workspace_premium',
                        'deadline_reminder' => 'timer',
                        default => 'notifications',
                    },
                    'targetPath' => $n->link_path ?? 'dashboard',
                ];
            });

        return Inertia::render('student/Notifications', [
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark single notification as read.
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        Notification::where('user_id', $user->id)->where('id', $id)->update(['is_read' => true]);

        return back();
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $user = $request->user() ?: User::where('role', 'student')->first();
        Notification::where('user_id', $user->id)->update(['is_read' => true]);

        return back();
    }
}

