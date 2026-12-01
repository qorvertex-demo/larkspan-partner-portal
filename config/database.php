<?php

return [
    // The portal's own database, as it came with the 2020 acquisition: partner
    // accounts and their logins.
    'default' => env('DB_CONNECTION', 'mysql'),

    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', 'portal-mysql'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'partner_portal'),
            'username' => env('DB_USERNAME', 'portal'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ],

        // The 2023 storefront's database, read directly for the catalogue and
        // a partner's order history. Read-only login; orders are placed through
        // order-service, never written here.
        'commerce' => [
            'driver' => 'pgsql',
            'host' => env('COMMERCE_DB_HOST', 'commerce-db'),
            'port' => env('COMMERCE_DB_PORT', '5432'),
            'database' => env('COMMERCE_DB_DATABASE', 'commerce'),
            'username' => env('COMMERCE_DB_USERNAME', 'partner_portal_ro'),
            'password' => env('COMMERCE_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'sslmode' => 'require',
        ],
    ],

    'migrations' => 'migrations',
];
