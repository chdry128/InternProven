<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalHostMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Ensure requests to www.internproven.in (or any host starting with www.)
     * are safely 301-redirected permanently to the canonical host https://internproven.in,
     * preserving request paths and query parameters.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->header('host');

        if ($host && str_starts_with(strtolower($host), 'www.')) {
            $canonicalHost = preg_replace('/^www\./i', '', $host);

            $path = $request->path();
            $targetPath = $path === '/' ? '/' : '/' . ltrim($path, '/');
            $queryString = $request->getQueryString();

            $targetUrl = 'https://' . $canonicalHost . $targetPath . ($queryString ? '?' . $queryString : '');

            return redirect()->away($targetUrl, 301, [
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        return $next($request);
    }
}
