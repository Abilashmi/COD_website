<?php

$bool = static fn ($v) => in_array(strtolower((string) $v), ['1', 'true', 'yes', 'on'], true);

return [
    'name'      => env('APP_NAME', 'BRIX COD'),
    'env'       => env('APP_ENV', 'production'),
    'debug'     => $bool(env('APP_DEBUG', 'false')),
    'url'       => rtrim((string) env('APP_URL', 'http://localhost:8095'), '/'),
    'timezone'  => env('APP_TIMEZONE', 'Asia/Kolkata'),

    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => (int) env('DB_PORT', 3306),
        'name' => env('DB_NAME', 'brix_cod_site'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
    ],

    'upload_max_mb'    => (int) env('UPLOAD_MAX_MB', 5),
    'upload_max_px'    => 6000,
    'admin_idle_mins'  => 120,
    'per_page'         => 9,
];
