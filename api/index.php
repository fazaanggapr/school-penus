<?php

// Load Autoloader bawaan Composer
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi Laravel 12
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Jalankan penanganan request
$app->handleRequest(
    Illuminate\Http\Request::capture()
);