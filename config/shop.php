<?php

return [
    'locales' => [
        'en' => 'English',
        'uk' => 'Українська',
    ],
    'default_locale' => 'en',
    'admin_email' => env('STORE_ADMIN_EMAIL', env('ADMIN_EMAIL', 'admin@example.com')),
    'pagination' => 12,
];
