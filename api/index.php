<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Konfigurasi direktori temporary untuk compiled views di lingkungan read-only Vercel
$_ENV['VIEW_COMPILED_PATH'] = '/tmp';
putenv('VIEW_COMPILED_PATH=/tmp');

// Load Autoloader
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi Laravel 12
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Daftarkan Service Providers bawaan yang dibutuhkan runtime Vercel
$providers = [
    \Illuminate\Events\EventServiceProvider::class,
    \Illuminate\Filesystem\FilesystemServiceProvider::class,
    \Illuminate\Translation\TranslationServiceProvider::class,
    \Illuminate\View\ViewServiceProvider::class,
    \Illuminate\Session\SessionServiceProvider::class,
    \Illuminate\Cookie\CookieServiceProvider::class,
    \Illuminate\Database\DatabaseServiceProvider::class,
];

foreach ($providers as $provider) {
    $app->register($provider);
}

// Jalankan penanganan HTTP request
$app->handleRequest(
    Request::capture()
);