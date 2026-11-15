<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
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
        $user = $request->user();

        $rawNotifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $notifications = $rawNotifications->map(function ($notif) {
            return [
                'id' => $notif->id,
                'type' => $notif->type,
                'title' => $notif->title,
                'message' => $notif->message,
                'timestamp' => $notif->created_at->diffForHumans(),
                'isRead' => (bool) $notif->is_read,
                'linkPath' => $notif->link_path,
                'actionText' => $notif->action_text,
            ];
        });

        // Automatically mark unread notifications as read upon visiting the notifications center
        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return Inertia::render('student/Notifications', [
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark a single notification as read with ownership check.
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();

        $notification = Notification::findOrFail($id);

        if ($notification->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized: You cannot access or modify another student\'s notification.');
        }

        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back();
    }

    /**
     * Mark all notifications as read for authenticated user.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $user = $request->user();

        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back();
    }
}
