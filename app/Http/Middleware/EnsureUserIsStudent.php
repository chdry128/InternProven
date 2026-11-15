<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    /**
     * Handle an incoming request for student-specific actions.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        if ($user->role !== 'student') {
            abort(403, 'Unauthorized: This action is reserved for enrolled students.');
        }

        return $next($request);
    }
}

