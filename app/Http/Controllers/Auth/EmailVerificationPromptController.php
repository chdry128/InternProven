<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): Response
    {
        $email = $request->user()?->email ?? '';

        return Inertia::render('auth/EmailVerification', [
            'email' => $email,
            'status' => session('status'),
        ]);
    }
}

