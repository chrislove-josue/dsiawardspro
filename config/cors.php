<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_unique(array_filter(array_merge([
        'http://127.0.0.1:3000',
        'http://localhost:3000',
        'http://127.0.0.1:3001',
        'http://localhost:3001',
        'http://127.0.0.1:3002',
        'http://localhost:3002',
        'http://127.0.0.1:8000',
        'http://localhost:8000',
        'https://dsiawards.bj',
        'https://www.dsiawards.bj',
        'https://new.dsiawards.bj',
        'https://www.new.dsiawards.bj',
        'https://essai.dsiawards.bj',
        'https://www.essai.dsiawards.bj',
        'https://demo.dsiawards.bj',
        'https://www.demo.dsiawards.bj',
    ], array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', ''))
    )))))),

    // Les motifs doivent être délimités : fruitcake/php-cors les passe tels quels
    // à preg_match() (vendor/fruitcake/php-cors/src/CorsService.php:183).
    // Sans délimiteur, preg_match() lève « Delimiter must not be alphanumeric... »
    // et toute requête portant un en-tête Origin échoue en 500.
    'allowed_origins_patterns' => [
        '#^http://localhost:[0-9]+$#',
        '#^http://127\.0\.0\.1:[0-9]+$#',
    ],

    'allowed_headers' => ['*', 'cache-control', 'pragma'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
