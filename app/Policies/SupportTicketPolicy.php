<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    /**
     * Determine whether the user can view any tickets.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the specific ticket.
     */
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $user->role === 'admin' || $ticket->user_id === $user->id;
    }

    /**
     * Determine whether the user can create a ticket.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can reply to the ticket.
     */
    public function reply(User $user, SupportTicket $ticket): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        // Student owner can only reply if ticket is not closed
        return $ticket->user_id === $user->id && $ticket->canReply();
    }

    /**
     * Determine whether the user can update the status of the ticket.
     */
    public function updateStatus(User $user, SupportTicket $ticket): bool
    {
        return $user->role === 'admin';
    }
}
