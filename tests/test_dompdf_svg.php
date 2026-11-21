<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 10 10"><rect width="10" height="10" fill="#142B4A"/><rect x="2" y="2" width="6" height="6" fill="#ffffff"/></svg>';
$b64 = 'data:image/svg+xml;base64,' . base64_encode($svg);
$html = '<html><body><h1>Test Header</h1><img src="' . $b64 . '" width="100" height="100" /></body></html>';

try {
    $pdf = Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
    $output = $pdf->output();
    echo "SUCCESS: PDF generated with SVG data URI, length = " . strlen($output) . "\n";
} catch (\Throwable $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}
