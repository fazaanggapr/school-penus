<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Load Autoloader bawaan Composer
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap aplikasi Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Registrasi Service Provider Inti Framework untuk Serverless
$providers = [
    \Illuminate\Auth\AuthServiceProvider::class,
    \Illuminate\Broadcasting\BroadcastServiceProvider::class,
    \Illuminate\Bus\BusServiceProvider::class,
    \Illuminate\Cache\CacheServiceProvider::class,
    \Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
    \Illuminate\Cookie\CookieServiceProvider::class,
    \Illuminate\Database\DatabaseServiceProvider::class,
    \Illuminate\Encryption\EncryptionServiceProvider::class,
    \Illuminate\Filesystem\FilesystemServiceProvider::class,
    \Illuminate\Foundation\Providers\FoundationServiceProvider::class,
    \Illuminate\Hashing\HashServiceProvider::class,
    \Illuminate\Mail\MailServiceProvider::class,
    \Illuminate\Notifications\NotificationServiceProvider::class,
    \Illuminate\Pagination\PaginationServiceProvider::class,
    \Illuminate\Pipeline\PipelineServiceProvider::class,
    \Illuminate\Queue\QueueServiceProvider::class,
    \Illuminate\Redis\RedisServiceProvider::class,
    \Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
    \Illuminate\Session\SessionServiceProvider::class,
    \Illuminate\Translation\TranslationServiceProvider::class,
    \Illuminate\Validation\ValidationServiceProvider::class,
    \Illuminate\View\ViewServiceProvider::class,
    \App\Providers\AppServiceProvider::class,
];

foreach ($providers as $provider) {
    $app->register($provider);
}

// Jalankan Penanganan Request
$app->handleRequest(
    Request::capture()
);