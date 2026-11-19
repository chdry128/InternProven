<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user() ?? User::find($request->route('id'));

        if (! $user) {
            abort(404, 'User not found.');
        }

        if (! hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
            throw new AuthorizationException('Invalid verification hash.');
        }

        $isValid = $request->hasValidSignature();
        if (! $isValid && ! $request->isSecure()) {
            $httpsRequest = Request::create(
                preg_replace('/^http:/i', 'https:', $request->fullUrl()),
                $request->method(),
                [],
                $request->cookies->all(),
                [],
                $request->server->all()
            );
            $isValid = $httpsRequest->hasValidSignature();
        }

        if (! $isValid) {
            abort(403, 'Invalid or expired verification link.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        // Auto-authenticate verified user into their session so they immediately access dashboard
        if (! Auth::check() || Auth::id() !== $user->id) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        return redirect()->route('dashboard', ['verified' => 1]);
    }
}
