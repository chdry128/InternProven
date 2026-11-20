<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

\App\Models\Internship::where('academic_tier', 'junior')->update(['status' => 'published']);
echo "Published all 3 Junior Science programs on live production!" . PHP_EOL;
