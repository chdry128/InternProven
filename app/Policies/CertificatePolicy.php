<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    /**
     * Determine whether the user can view the certificate.
     */
    public function view(?User $user, Certificate $certificate): bool
    {
        return true;
    }

    /**
     * Determine whether the user can download the certificate.
     */
    public function download(User $user, Certificate $certificate): bool
    {
        return $user->role === 'admin' || $user->id === $certificate->user_id;
    }
}

