<?php

namespace App\Support;

class CanonicalUrl
{
    /**
     * Resolve the normalized canonical base URL without a trailing slash.
     */
    public static function base(): string
    {
        $configured = rtrim((string) config('seo.canonical_domain', config('app.url', 'https://internproven.in')), '/');

        if (
            app()->environment('production')
            || empty($configured)
            || str_contains($configured, 'localhost')
            || str_contains($configured, '127.0.0.1')
        ) {
            return 'https://internproven.in';
        }

        return preg_replace('#^https?://(www\.)?internproven\.in#i', 'https://internproven.in', $configured) ?: 'https://internproven.in';
    }

    /**
     * Build a normalized canonical URL for a given path.
     * Root path always keeps a trailing slash; non-root paths omit trailing slashes.
     */
    public static function forPath(string $path = '/'): string
    {
        $base = self::base();
        $cleanPath = trim((string) strtok($path, '?'), '/');

        return $cleanPath === '' ? $base . '/' : $base . '/' . $cleanPath;
    }

    /**
     * Normalize an incoming or generated URL onto the canonical host and slash convention.
     */
    public static function normalize(?string $url, string $fallbackPath = '/'): string
    {
        if (empty($url)) {
            return self::forPath($fallbackPath);
        }

        $base = self::base();
        $stripped = (string) strtok($url, '?');
        $normalized = preg_replace('#^https?://(localhost|127\.0\.0\.1)(:\d+)?#i', $base, $stripped);
        $normalized = preg_replace('#^https?://(www\.)?internproven\.in#i', 'https://internproven.in', (string) $normalized);

        if ($normalized === $base) {
            return $base . '/';
        }

        return $normalized ?: self::forPath($fallbackPath);
    }
}
