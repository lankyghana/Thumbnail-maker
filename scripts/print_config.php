<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo 'session.driver=' . config('session.driver') . PHP_EOL;
echo 'session.domain=' . (config('session.domain') ?? 'null') . PHP_EOL;
echo 'app.url=' . config('app.url') . PHP_EOL;
