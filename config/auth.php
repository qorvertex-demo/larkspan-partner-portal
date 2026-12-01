<?php

return [
    'defaults' => ['guard' => 'web', 'passwords' => 'partners'],

    'guards' => [
        'web' => ['driver' => 'session', 'provider' => 'partners'],
    ],

    'providers' => [
        'partners' => ['driver' => 'eloquent', 'model' => App\Models\Partner::class],
    ],
];
