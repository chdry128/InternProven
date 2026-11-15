<?php

namespace App\Policies;

use App\Models\Resume;
use App\Models\User;

class ResumePolicy
{
    /**
     * Determine whether the user can view any resumes.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'student' || $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the resume.
     */
    public function view(User $user, Resume $resume): bool
    {
        return $user->role === 'admin' || $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can update the resume.
     */
    public function update(User $user, Resume $resume): bool
    {
        return $user->role === 'admin' || $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can delete the resume.
     */
    public function delete(User $user, Resume $resume): bool
    {
        return $user->role === 'admin' || $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can download the resume.
     */
    public function download(User $user, Resume $resume): bool
    {
        return $user->role === 'admin' || $user->id === $resume->user_id;
    }
}

