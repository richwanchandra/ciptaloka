<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::create('/', 'GET'));

$content = $response->getContent();
preg_match('/<head>(.*?)<\/head>/s', $content, $matches);

echo "==================== RENDERED HEAD ====================\n";
echo $matches[1] ?? 'NOT FOUND';
echo "\n=======================================================\n";
