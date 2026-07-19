<?php

return [
    'locales' => [
        'en' => 'English',
        'uk' => 'Українська',
    ],
    'default_locale' => 'en',
    'admin_email' => env('STORE_ADMIN_EMAIL', env('ADMIN_EMAIL', 'admin@example.com')),
    'instagram_url' => env('STORE_INSTAGRAM_URL', 'https://www.instagram.com/vtishno'),
    'pagination' => 12,
];
