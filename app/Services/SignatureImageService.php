<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class SignatureImageService
{
    /**
     * Normalize an uploaded signature image (PNG/JPG/WEBP):
     * - Strips near-white paper backgrounds into smooth transparent alpha
     * - Auto-crops empty transparent/white borders tightly around the ink strokes
     * - Outputs a clean RGBA PNG binary string (or null if GD is unavailable)
     */
    public static function processUploadedToCleanPng(string $filePath): ?string
    {
        $raw = @file_get_contents($filePath);
        if ($raw === false || $raw === '') {
            return null;
        }

        $processed = self::processRawBytes($raw, 'original');
        return $processed['bytes'] ?? null;
    }

    /**
     * Render stored signature bytes with optional ink tint ('navy' fountain-pen ink or 'original')
     * and tight bounding-box trim for crisp, prominent display in both previews and PDFs.
     */
    public static function renderForDisplay(string $storagePath, string $inkMode = 'navy'): ?array
    {
        if (empty($storagePath) || !Storage::disk('local')->exists($storagePath)) {
            return null;
        }

        $raw = Storage::disk('local')->get($storagePath);
        if (!$raw) {
            return null;
        }

        $ext = strtolower(pathinfo($storagePath, PATHINFO_EXTENSION));
        $fallbackMime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        $processed = self::processRawBytes($raw, $inkMode);
        if ($processed !== null) {
            return $processed;
        }

        return ['bytes' => $raw, 'mime' => $fallbackMime];
    }

    /**
     * Core GD pipeline: trims empty margins, strips white paper background, and optionally tints ink.
     */
    private static function processRawBytes(string $raw, string $inkMode): ?array
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('imagepng')) {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w <= 0 || $h <= 0) {
            imagedestroy($src);
            return null;
        }

        $canvas = imagecreatetruecolor($w, $h);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);

        $minX = $w;
        $minY = $h;
        $maxX = -1;
        $maxY = -1;

        // Executive fountain-pen navy (#133A6E)
        $tintR = 19;
        $tintG = 58;
        $tintB = 110;

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgba = imagecolorat($src, $x, $y);
                $gdAlpha = ($rgba >> 24) & 0x7F; // 0 = opaque, 127 = transparent
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                if ($gdAlpha >= 118) {
                    continue;
                }

                $lum = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
                if ($lum >= 242) {
                    continue; // Near-white background becomes transparent
                }

                $finalAlpha = $gdAlpha;
                if ($lum > 200) {
                    $finalAlpha = max($gdAlpha, min(126, (int) round(127 * (($lum - 200) / 42.0))));
                }

                if ($finalAlpha < 118) {
                    if ($x < $minX) $minX = $x;
                    if ($y < $minY) $minY = $y;
                    if ($x > $maxX) $maxX = $x;
                    if ($y > $maxY) $maxY = $y;

                    if ($inkMode === 'navy') {
                        $color = imagecolorallocatealpha($canvas, $tintR, $tintG, $tintB, $finalAlpha);
                    } else {
                        $color = imagecolorallocatealpha($canvas, $r, $g, $b, $finalAlpha);
                    }
                    imagesetpixel($canvas, $x, $y, $color);
                }
            }
        }

        imagedestroy($src);

        if ($maxX < $minX || $maxY < $minY) {
            imagedestroy($canvas);
            return null;
        }

        $pad = max(3, (int) round(min($maxX - $minX + 1, $maxY - $minY + 1) * 0.03));
        $cropX = max(0, $minX - $pad);
        $cropY = max(0, $minY - $pad);
        $cropW = min($w - $cropX, ($maxX - $minX + 1) + ($pad * 2));
        $cropH = min($h - $cropY, ($maxY - $minY + 1) + ($pad * 2));

        $cropped = imagecreatetruecolor($cropW, $cropH);
        imagealphablending($cropped, false);
        imagesavealpha($cropped, true);
        $cropTrans = imagecolorallocatealpha($cropped, 0, 0, 0, 127);
        imagefill($cropped, 0, 0, $cropTrans);
        imagecopy($cropped, $canvas, 0, 0, $cropX, $cropY, $cropW, $cropH);
        imagedestroy($canvas);

        ob_start();
        imagepng($cropped, null, 6);
        $pngBytes = ob_get_clean();
        imagedestroy($cropped);

        return ($pngBytes && strlen($pngBytes) > 0)
            ? ['bytes' => $pngBytes, 'mime' => 'image/png']
            : null;
    }
}
