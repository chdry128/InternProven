<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (\App\Models\Internship::where('academic_tier', 'junior')->get() as $p) {
    echo "{$p->slug} => status: {$p->status}" . PHP_EOL;
}
