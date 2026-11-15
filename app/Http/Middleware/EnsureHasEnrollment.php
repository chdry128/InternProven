<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasEnrollment
{
    /**
     * Reject access if the authenticated user has no enrollments.
     * Used to gate the Resume Builder behind first enrollment.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasAnyEnrollment()) {
            return redirect()->route('resume.locked');
        }

        return $next($request);
    }
}

