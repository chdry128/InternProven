<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    /**
     * Determine whether the user can view the submission.
     */
    public function view(User $user, Submission $submission): bool
    {
        return $user->role === 'admin' || $user->id === $submission->user_id;
    }

    /**
     * Determine whether the user can download the deliverable.
     */
    public function download(User $user, Submission $submission): bool
    {
        return $user->role === 'admin' || $user->id === $submission->user_id;
    }

    /**
     * Determine whether the user can evaluate the submission.
     */
    public function evaluate(User $user, Submission $submission): bool
    {
        return $user->role === 'admin';
    }
}

