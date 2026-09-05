<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Mengatur direktori kompilasi view dan cache ke /tmp (direktori yang dapat ditulis di Vercel)
$_ENV['VIEW_COMPILED_PATH'] = '/tmp';
putenv('VIEW_COMPILED_PATH=/tmp');

// Load Autoloader bawaan Composer
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi Laravel 12
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Daftarkan FilesystemServiceProvider & ViewServiceProvider secara eksplisit
$app->register(\Illuminate\Filesystem\FilesystemServiceProvider::class);
$app->register(\Illuminate\View\ViewServiceProvider::class);

// Jalankan penanganan HTTP request
$app->handleRequest(
    Request::capture()
);