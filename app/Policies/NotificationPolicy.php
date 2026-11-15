<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    /**
     * Determine whether the user can view the notification.
     */
    public function view(User $user, Notification $notification): bool
    {
        return $user->role === 'admin' || $user->id === $notification->user_id;
    }

    /**
     * Determine whether the user can update/mark read the notification.
     */
    public function update(User $user, Notification $notification): bool
    {
        return $user->role === 'admin' || $user->id === $notification->user_id;
    }
}

