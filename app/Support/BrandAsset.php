<?php

namespace App\Support;

class BrandAsset
{
    /**
     * Read a local image file and return a base64 Data URI safe for DomPDF embedding.
     * Guards against PNG assets when the PHP GD extension is unavailable.
     */
    public static function fileToDataUri(string $path, string $mime): ?string
    {
        if (!is_file($path) || !is_readable($path)) {
            return null;
        }

        if ($mime === 'image/png' && !function_exists('imagecreatefrompng')) {
            return null;
        }

        $bytes = @file_get_contents($path);
        if ($bytes === false || $bytes === '') {
            return null;
        }

        return "data:{$mime};base64," . base64_encode($bytes);
    }

    /**
     * Official InternProven brand mark emblem as a base64 Data URI (PNG primary, SVG fallback).
     */
    public static function markDataUri(): string
    {
        $pngUri = self::fileToDataUri(resource_path('images/branding/brand-mark.png'), 'image/png');
        if ($pngUri !== null) {
            return $pngUri;
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="64" height="64">
  <polygon points="32,7 56,16 32,25 8,16" fill="#0F253E"/>
  <path d="M18,20 L18,27 C18,30 24,33 32,33 C40,33 46,30 46,27 L46,20 L32,26 Z" fill="#0F253E"/>
  <path d="M51,19 L51,31" stroke="#0F253E" stroke-width="2.5" stroke-linecap="round"/>
  <circle cx="51" cy="32" r="2.2" fill="#C59B43"/>
  <path d="M22,29 L22,57 C22,58.5 23.2,59.5 25,59.5 L29,59.5 C30.5,59.5 31.5,58.5 31.5,57 L31.5,47.5 C32.8,48 34.4,48.3 36.2,48.3 C42.8,48.3 47.5,43.8 47.5,37.8 C47.5,31.8 42.8,27.5 36.2,27.5 L24.5,27.5 C23,27.5 22,28.1 22,29 Z M31.5,35 C31.5,34.4 32,34 32.8,34 L35.8,34 C38.7,34 40.6,35.6 40.6,37.9 C40.6,40.2 38.7,41.8 35.8,41.8 C34.1,41.8 32.6,41.2 31.5,40.3 Z" fill="#0D7A56"/>
</svg>
SVG;
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
