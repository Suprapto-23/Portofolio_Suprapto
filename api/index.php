<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Buat direktori sementara di /tmp karena filesystem Vercel bersifat read-only
$directories = [
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/testing',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($directories as $directory) {
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

// Muat autoloader Composer
require __DIR__ . '/../vendor/autoload.php';

// Jalankan aplikasi Laravel 12
/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Arahkan storage_path() ke /tmp/storage agar tidak gagal saat menulis cache/view
$app->useStoragePath('/tmp/storage');

$app->handleRequest(Request::capture());