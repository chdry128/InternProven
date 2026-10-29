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
        $email = $request->user()?->email 
            ?? $request->session()->get('user')['email'] 
            ?? 'abhay@example.com';

        return Inertia::render('auth/EmailVerification', [
            'email' => $email,
            'status' => session('status'),
        ]);
    }
}

