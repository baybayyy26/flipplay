<?php

/*
|--------------------------------------------------------------------------
| [MODUL 5 - CORS] Cross-Origin Resource Sharing
|--------------------------------------------------------------------------
| Dibuat dengan: php artisan config:publish cors (modul 5.1)
|
| Origin = scheme + host + port.
|   API FlipPlay  : http://127.0.0.1:8000
|   Frontend React: http://localhost:5173   -> BEDA origin, jadi browser butuh izin CORS.
| Postman TIDAK terkena CORS (CORS hanya aturan browser).
*/

return [

    /// [MODUL 5 - CORS] hanya route API yang diberi izin CORS line 18
    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    /// [MODUL 5 - CORS] origin frontend yang diizinkan, diambil dari .env FRONTEND_URL line 23 - 26
    'allowed_origins' => array_filter(array_map(
        'trim',
        explode(',', env('FRONTEND_URL', 'http://localhost:5173'))
    )),

    'allowed_origins_patterns' => [],

    /// [MODUL 5 - CORS] header Authorization wajib diizinkan supaya Bearer Token bisa dikirim line 31
    'allowed_headers' => ['Content-Type', 'Accept', 'Authorization', 'X-Requested-With'],

    'exposed_headers' => [],

    'max_age' => 0,

    // false: JWT dikirim lewat header Authorization, bukan cookie
    'supports_credentials' => false,

];
