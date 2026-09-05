<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Set direktori temporary untuk compiled views
$_ENV['VIEW_COMPILED_PATH'] = '/tmp';
putenv('VIEW_COMPILED_PATH=/tmp');

// Load Autoloader
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi Laravel 12
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Paksa eksekusi booting pada aplikasi
$app->boot();

// Handle request
$app->handleRequest(
    Request::capture()
);