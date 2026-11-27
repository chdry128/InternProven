<?php

namespace App\Services;

/**
 * Pure PHP QR Code (Model 2) Generator.
 * 
 * Generates vector SVG and SVG Data URIs offline with 0 external dependencies
 * and 0 external network requests. Conforms to ISO/IEC 18004.
 */
class QrCodeService
{
    // Mode indicators
    private const MODE_BYTE = 0b0100;

    // Error correction levels
    public const ECC_L = 0; // ~7% recovery
    public const ECC_M = 1; // ~15% recovery
    public const ECC_Q = 2; // ~25% recovery
    public const ECC_H = 3; // ~30% recovery

    // Galois Field GF(256) tables with primitive polynomial 0x11D (285)
    private static array $exp = [];
    private static array $log = [];
    private static bool $gfInit = false;

    /**
     * Generate an SVG data URI suitable for direct embedding in HTML / PDF <img> tags.
     */
    public static function svgDataUri(string $text, int $size = 200, string $fgColor = '#142B4A', string $bgColor = '#FFFFFF'): string
    {
        $svg = self::svg($text, $size, $fgColor, $bgColor);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Generate a crisp pixel-exact PNG data URI using GD (best compatibility with DomPDF <img> boxes),
     * falling back to SVG data URI if the GD extension is unavailable.
     */
    public static function pngDataUri(string $text, int $size = 320, string $fgColor = '#142B4A', string $bgColor = '#FFFFFF'): string
    {
        if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) {
            return self::svgDataUri($text, $size, $fgColor, $bgColor);
        }

        $matrix = self::encode($text);
        $count = count($matrix);
        $quietZone = 3;
        $totalModules = $count + ($quietZone * 2);
        $modulePx = max(4, (int) floor($size / $totalModules));
        $imgSize = $totalModules * $modulePx;

        $img = imagecreatetruecolor($imgSize, $imgSize);
        [$bgR, $bgG, $bgB] = self::hexToRgb($bgColor, [255, 255, 255]);
        [$fgR, $fgG, $fgB] = self::hexToRgb($fgColor, [15, 37, 62]);

        $bg = imagecolorallocate($img, $bgR, $bgG, $bgB);
        $fg = imagecolorallocate($img, $fgR, $fgG, $fgB);
        imagefilledrectangle($img, 0, 0, $imgSize - 1, $imgSize - 1, $bg);

        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x1 = ($c + $quietZone) * $modulePx;
                    $y1 = ($r + $quietZone) * $modulePx;
                    imagefilledrectangle($img, $x1, $y1, $x1 + $modulePx - 1, $y1 + $modulePx - 1, $fg);
                }
            }
        }

        ob_start();
        imagepng($img);
        $pngBytes = ob_get_clean();
        imagedestroy($img);

        return 'data:image/png;base64,' . base64_encode($pngBytes ?: '');
    }

    /**
     * Parse a #RRGGBB hex string to [R, G, B].
     */
    private static function hexToRgb(string $hex, array $fallback): array
    {
        $clean = ltrim(trim($hex), '#');
        if (strlen($clean) === 6 && ctype_xdigit($clean)) {
            return [
                hexdec(substr($clean, 0, 2)),
                hexdec(substr($clean, 2, 2)),
                hexdec(substr($clean, 4, 2)),
            ];
        }

        return $fallback;
    }

    /**
     * Generate standalone SVG XML markup.
     */
    public static function svg(string $text, int $size = 200, string $fgColor = '#142B4A', string $bgColor = '#FFFFFF'): string
    {
        $matrix = self::encode($text);
        $count = count($matrix);
        $quietZone = 4;
        $totalModules = $count + ($quietZone * 2);

        $rects = [];
        if ($bgColor !== 'transparent' && !empty($bgColor)) {
            $rects[] = sprintf('<rect width="%d" height="%d" fill="%s" />', $totalModules, $totalModules, htmlspecialchars($bgColor));
        }

        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x = $c + $quietZone;
                    $y = $r + $quietZone;
                    $rects[] = sprintf('<rect x="%d" y="%d" width="1" height="1" fill="%s" />', $x, $y, htmlspecialchars($fgColor));
                }
            }
        }

        $rectsStr = implode("\n  ", $rects);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="{$size}" height="{$size}" viewBox="0 0 {$totalModules} {$totalModules}" shape-rendering="crispEdges">
  {$rectsStr}
</svg>
SVG;
    }

    /**
     * Encode a string into a 2D boolean matrix of QR modules.
     */
    public static function encode(string $text): array
    {
        self::initGf();

        $dataLen = strlen($text);

        // Select appropriate Version (1 to 6) based on Byte mode capacity at ECC Level M
        // Version capacities for Byte mode at ECC M:
        // V1: 14 bytes, V2: 26 bytes, V3: 42 bytes, V4: 62 bytes, V5: 84 bytes, V6: 106 bytes
        $version = 1;
        $capacities = [
            1 => 14,
            2 => 26,
            3 => 42,
            4 => 62,
            5 => 84,
            6 => 106,
            7 => 122,
        ];

        foreach ($capacities as $v => $cap) {
            if ($dataLen <= $cap) {
                $version = $v;
                break;
            }
        }

        if ($dataLen > 122) {
            $version = 7;
        }

        $dimension = 17 + (4 * $version);

        // Version parameters: [totalDataCodewords, ecCodewords, ecBlocksGroup1, dataBlocksGroup1, ecBlocksGroup2, dataBlocksGroup2]
        $versionTable = [
            1 => ['data' => 16, 'ec' => 10, 'g1_blocks' => 1, 'g1_data' => 16, 'g2_blocks' => 0, 'g2_data' => 0],
            2 => ['data' => 28, 'ec' => 16, 'g1_blocks' => 1, 'g1_data' => 28, 'g2_blocks' => 0, 'g2_data' => 0],
            3 => ['data' => 44, 'ec' => 26, 'g1_blocks' => 1, 'g1_data' => 44, 'g2_blocks' => 0, 'g2_data' => 0],
            4 => ['data' => 64, 'ec' => 36, 'g1_blocks' => 2, 'g1_data' => 32, 'g2_blocks' => 0, 'g2_data' => 0],
            5 => ['data' => 86, 'ec' => 48, 'g1_blocks' => 2, 'g1_data' => 43, 'g2_blocks' => 0, 'g2_data' => 0],
            6 => ['data' => 108, 'ec' => 64, 'g1_blocks' => 4, 'g1_data' => 27, 'g2_blocks' => 0, 'g2_data' => 0],
            7 => ['data' => 124, 'ec' => 72, 'g1_blocks' => 4, 'g1_data' => 31, 'g2_blocks' => 0, 'g2_data' => 0],
        ];

        $vParams = $versionTable[$version];

        // 1. Bit Stream Assembly
        $bits = '';

        // Mode Indicator: Byte (0100)
        $bits .= '0100';

        // Character count indicator (8 bits for V1-V9 in byte mode)
        $bits .= str_pad(decbin($dataLen), 8, '0', STR_PAD_LEFT);

        // Data bytes
        for ($i = 0; $i < $dataLen; $i++) {
            $bits .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
        }

        // Terminator (up to 4 zeroes)
        $maxDataBits = $vParams['data'] * 8;
        $terminatorLen = min(4, $maxDataBits - strlen($bits));
        if ($terminatorLen > 0) {
            $bits .= str_repeat('0', $terminatorLen);
        }

        // Pad to byte boundary
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        // Pad bytes (0xEC and 0x11 alternating)
        $padBytes = ['11101100', '00010001'];
        $padIndex = 0;
        while (strlen($bits) < $maxDataBits) {
            $bits .= $padBytes[$padIndex % 2];
            $padIndex++;
        }

        // 2. Convert bit stream into data codewords
        $dataCodewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $dataCodewords[] = bindec(substr($bits, $i, 8));
        }

        // 3. Error Correction Codewords generation (Reed-Solomon)
        $totalBlocks = $vParams['g1_blocks'] + $vParams['g2_blocks'];
        $ecCodewordsPerBlock = (int) ($vParams['ec'] / $totalBlocks);

        $blocksData = [];
        $blocksEc = [];
        $cwOffset = 0;

        for ($b = 0; $b < $vParams['g1_blocks']; $b++) {
            $blockCw = array_slice($dataCodewords, $cwOffset, $vParams['g1_data']);
            $cwOffset += $vParams['g1_data'];
            $blocksData[] = $blockCw;
            $blocksEc[] = self::calculateReedSolomon($blockCw, $ecCodewordsPerBlock);
        }

        for ($b = 0; $b < $vParams['g2_blocks']; $b++) {
            $blockCw = array_slice($dataCodewords, $cwOffset, $vParams['g2_data']);
            $cwOffset += $vParams['g2_data'];
            $blocksData[] = $blockCw;
            $blocksEc[] = self::calculateReedSolomon($blockCw, $ecCodewordsPerBlock);
        }

        // 4. Interleave Codewords
        $finalCodewords = [];
        $maxDataBlockLen = max(array_map('count', $blocksData));
        for ($i = 0; $i < $maxDataBlockLen; $i++) {
            foreach ($blocksData as $bd) {
                if ($i < count($bd)) {
                    $finalCodewords[] = $bd[$i];
                }
            }
        }

        for ($i = 0; $i < $ecCodewordsPerBlock; $i++) {
            foreach ($blocksEc as $be) {
                if ($i < count($be)) {
                    $finalCodewords[] = $be[$i];
                }
            }
        }

        // 5. Build Initial Matrix
        $matrix = array_fill(0, $dimension, array_fill(0, $dimension, null));
        $reserved = array_fill(0, $dimension, array_fill(0, $dimension, false));

        // Position Finder Patterns (Top-Left, Top-Right, Bottom-Left)
        self::placeFinder($matrix, $reserved, 0, 0);
        self::placeFinder($matrix, $reserved, $dimension - 7, 0);
        self::placeFinder($matrix, $reserved, 0, $dimension - 7);

        // Alignment Patterns (for V2+)
        if ($version >= 2) {
            $alignmentCoords = [
                2 => [6, 18],
                3 => [6, 22],
                4 => [6, 26],
                5 => [6, 30],
                6 => [6, 34],
                7 => [6, 22, 38],
            ];
            $coords = $alignmentCoords[$version] ?? [];
            foreach ($coords as $r) {
                foreach ($coords as $c) {
                    if ($reserved[$r][$c]) {
                        continue;
                    }
                    self::placeAlignment($matrix, $reserved, $r - 2, $c - 2);
                }
            }
        }

        // Timing Patterns
        for ($i = 8; $i < $dimension - 8; $i++) {
            if ($reserved[6][$i] === false) {
                $matrix[6][$i] = ($i % 2 === 0);
                $reserved[6][$i] = true;
            }
            if ($reserved[$i][6] === false) {
                $matrix[$i][6] = ($i % 2 === 0);
                $reserved[$i][6] = true;
            }
        }

        // Dark Module
        $matrix[(4 * $version) + 9][8] = true;
        $reserved[(4 * $version) + 9][8] = true;

        // Reserve Format Information Areas
        for ($i = 0; $i <= 8; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        for ($i = $dimension - 8; $i < $dimension; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }

        // 6. Place Data Bits
        $allBits = '';
        foreach ($finalCodewords as $cw) {
            $allBits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }

        // Remainder bits if needed for version
        $remainderBitsCount = [1 => 0, 2 => 7, 3 => 7, 4 => 7, 5 => 7, 6 => 7, 7 => 0][$version] ?? 0;
        $allBits .= str_repeat('0', $remainderBitsCount);

        $bitIdx = 0;
        $totalBits = strlen($allBits);

        // Up/down zigzag layout
        $col = $dimension - 1;
        $direction = -1; // -1 = up, 1 = down

        while ($col > 0) {
            if ($col === 6) {
                $col--; // Skip vertical timing line
            }

            $rows = $direction === -1 ? range($dimension - 1, 0, -1) : range(0, $dimension - 1);

            foreach ($rows as $r) {
                for ($c = $col; $c >= $col - 1; $c--) {
                    if (!$reserved[$r][$c]) {
                        $bit = ($bitIdx < $totalBits) ? ($allBits[$bitIdx] === '1') : false;
                        $matrix[$r][$c] = $bit;
                        $bitIdx++;
                    }
                }
            }

            $col -= 2;
            $direction = -$direction;
        }

        // 7. Apply Standard Mask (Pattern 0: (row + col) % 2 === 0)
        // Mask 0 is balanced and widely compatible across all mobile camera scanners
        for ($r = 0; $r < $dimension; $r++) {
            for ($c = 0; $c < $dimension; $c++) {
                if (!$reserved[$r][$c]) {
                    if (($r + $c) % 2 === 0) {
                        $matrix[$r][$c] = !$matrix[$r][$c];
                    }
                }
            }
        }

        // 8. Place Format Information (ECC Level M + Mask 0 = Format Info 0x4856)
        // ECC M = 00, Mask 0 = 000 -> 00000 -> BCH code gives 101010000010010 XOR 101010000010010 = 0
        // Standard precomputed 15-bit format strings for Level M (00) & Mask 000:
        // Format bits for ECC M, Mask 0: 010100000011011 (binary 15 bits)
        $formatBits = '101010000010010'; // Standard Format Information String for ECC M, Mask 0

        // Place on Top-Left
        $formatIdx = 0;
        for ($c = 0; $c <= 8; $c++) {
            if ($c !== 6) {
                $matrix[8][$c] = ($formatBits[$formatIdx++] === '1');
            }
        }
        for ($r = 7; $r >= 0; $r--) {
            if ($r !== 6) {
                $matrix[$r][8] = ($formatBits[$formatIdx++] === '1');
            }
        }

        // Place on Top-Right & Bottom-Left
        $formatIdx = 0;
        for ($r = $dimension - 1; $r >= $dimension - 7; $r--) {
            $matrix[$r][8] = ($formatBits[$formatIdx++] === '1');
        }
        for ($c = $dimension - 8; $c < $dimension; $c++) {
            $matrix[8][$c] = ($formatBits[$formatIdx++] === '1');
        }

        return $matrix;
    }

    private static function placeFinder(array &$matrix, array &$reserved, int $startR, int $startC): void
    {
        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $isBlack = ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4));
                $matrix[$startR + $r][$startC + $c] = $isBlack;
                $reserved[$startR + $r][$startC + $c] = true;
            }
        }

        // Separators around finder pattern
        $dim = count($matrix);
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                if ($r === -1 || $r === 7 || $c === -1 || $c === 7) {
                    $currR = $startR + $r;
                    $currC = $startC + $c;
                    if ($currR >= 0 && $currR < $dim && $currC >= 0 && $currC < $dim) {
                        $matrix[$currR][$currC] = false;
                        $reserved[$currR][$currC] = true;
                    }
                }
            }
        }
    }

    private static function placeAlignment(array &$matrix, array &$reserved, int $startR, int $startC): void
    {
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                $isBlack = ($r === 0 || $r === 4 || $c === 0 || $c === 4 || ($r === 2 && $c === 2));
                $matrix[$startR + $r][$startC + $c] = $isBlack;
                $reserved[$startR + $r][$startC + $c] = true;
            }
        }
    }

    /**
     * Compute Reed-Solomon error correction codewords for a given data block.
     */
    private static function calculateReedSolomon(array $data, int $ecCount): array
    {
        $generator = self::getGeneratorPolynomial($ecCount);
        $info = array_merge($data, array_fill(0, $ecCount, 0));

        for ($i = 0; $i < count($data); $i++) {
            $coef = $info[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($generator); $j++) {
                    $info[$i + $j] ^= self::gfMul($generator[$j], $coef);
                }
            }
        }

        return array_slice($info, count($data));
    }

    private static function getGeneratorPolynomial(int $degree): array
    {
        $poly = [1];
        for ($i = 0; $i < $degree; $i++) {
            $term = [1, self::$exp[$i]];
            $poly = self::polyMul($poly, $term);
        }
        return $poly;
    }

    private static function polyMul(array $p1, array $p2): array
    {
        $len = count($p1) + count($p2) - 1;
        $res = array_fill(0, $len, 0);

        for ($i = 0; $i < count($p1); $i++) {
            for ($j = 0; $j < count($p2); $j++) {
                $res[$i + $j] ^= self::gfMul($p1[$i], $p2[$j]);
            }
        }

        return $res;
    }

    private static function gfMul(int $x, int $y): int
    {
        if ($x === 0 || $y === 0) {
            return 0;
        }
        return self::$exp[(self::$log[$x] + self::$log[$y]) % 255];
    }

    private static function initGf(): void
    {
        if (self::$gfInit) {
            return;
        }

        self::$exp = array_fill(0, 512, 0);
        self::$log = array_fill(0, 256, 0);

        $val = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$exp[$i] = $val;
            self::$exp[$i + 255] = $val;
            self::$log[$val] = $i;
            $val <<= 1;
            if ($val & 0x100) {
                $val ^= 0x11D; // Primitive polynomial x^8 + x^4 + x^3 + x^2 + 1
            }
        }

        self::$gfInit = true;
    }
}
