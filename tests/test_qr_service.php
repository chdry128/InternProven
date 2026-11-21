<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;

$url = 'https://interproven.in/verify/IP-2026-B8F2A1C9';

// 1. Test SVG generation
$svg = QrCodeService::svg($url, 160, '#142B4A', '#FFFFFF');
assert(str_contains($svg, '<svg'), 'SVG must contain <svg tag');
assert(str_contains($svg, 'viewBox='), 'SVG must define viewBox');
assert(str_contains($svg, '<rect'), 'SVG must contain rectangles');
echo "1. SVG generation: SUCCESS (length " . strlen($svg) . ")\n";

// 2. Test Data URI generation
$dataUri = QrCodeService::svgDataUri($url, 160, '#142B4A', '#FFFFFF');
assert(str_starts_with($dataUri, 'data:image/svg+xml;base64,'), 'Data URI must start with proper header');
echo "2. Data URI generation: SUCCESS (length " . strlen($dataUri) . ")\n";

// 3. Test Dompdf rendering with QR code
$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<style>
  @page { size: a4 landscape; margin: 0; }
  body { font-family: Helvetica, sans-serif; background: #fff; padding: 20px; }
  .cert { border: 4px solid #142B4A; padding: 30px; text-align: center; }
  .qr { margin-top: 20px; }
</style>
</head>
<body>
  <div class="cert">
    <h1>Certificate of Completion</h1>
    <p>Issued to: Jane Doe</p>
    <div class="qr">
      <img src="{$dataUri}" width="120" height="120" />
    </div>
  </div>
</body>
</html>
HTML;

$pdf = Pdf::loadHTML($html);
$pdf->setPaper('a4', 'landscape');
$output = $pdf->output();

assert(strlen($output) > 2000, 'PDF output must be greater than 2KB');
echo "3. Dompdf landscape rendering with QR code: SUCCESS (length " . strlen($output) . " bytes)\n";
echo "ALL QR TESTS PASSED!\n";
