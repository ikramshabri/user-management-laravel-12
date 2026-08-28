<?php

use Illuminate\Support\ServiceProvider;

return [
    'name' => env('APP_NAME', 'User Management'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => 'Asia/Jakarta',
    'locale' => 'id',
    'fallback_locale' => 'en',
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
    // Provider bawaan Laravel diperlukan untuk Filesystem, View, Database, dan lainnya.
    'providers' => ServiceProvider::defaultProviders()->toArray(),
];
