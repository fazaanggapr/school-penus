<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Override semua folder penulisan ke direktori temporary Vercel (/tmp)
$_ENV['APP_SERVICES_CACHE'] = '/tmp/services.php';
$_ENV['APP_PACKAGES_CACHE'] = '/tmp/packages.php';
$_ENV['APP_CONFIG_CACHE']   = '/tmp/config.php';
$_ENV['APP_ROUTES_CACHE']   = '/tmp/routes.php';
$_ENV['VIEW_COMPILED_PATH'] = '/tmp';

putenv('VIEW_COMPILED_PATH=/tmp');

// Load Autoloader
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Force binding storage path ke /tmp
$app->useStoragePath('/tmp');

// Handle HTTP Request
$app->handleRequest(
    Request::capture()
);