<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Force folder compiled views ke /tmp agar tidak error di read-only filesystem Vercel
$_ENV['VIEW_COMPILED_PATH'] = '/tmp';
putenv('VIEW_COMPILED_PATH=/tmp');

// Load Autoloader
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi Laravel 12
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Register ViewServiceProvider & Session jika belum ter-bind oleh container
if (!$app->bound('view')) {
    $app->register(\Illuminate\View\ViewServiceProvider::class);
}
if (!$app->bound('session')) {
    $app->register(\Illuminate\Session\SessionServiceProvider::class);
}

// Handle request
$app->handleRequest(
    Request::capture()
);