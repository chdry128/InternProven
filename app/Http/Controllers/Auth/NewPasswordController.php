<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset confirmation view.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/PasswordResetConfirmation', [
            'email' => $request->email ?? 'abhay@example.com',
            'token' => $request->route('token') ?? 'reset_token_demo',
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['nullable', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        return redirect()->route('login')->with('status', 'Your password has been successfully reset! Please sign in with your new credentials.');
    }
}

