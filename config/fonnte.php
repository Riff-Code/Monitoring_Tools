<?php

return [
    'enabled' => env('FONNTE_ENABLE', false),
    'url'     => env('FONNTE_API_URL', 'https://api.fonnte.com/send'),
    'token'   => env('FONNTE_API_TOKEN', ''),
    'default_target' => env('FONNTE_DEFAULT_TARGET', ''),

    // default template pesan kalau mau dipakai di beberapa tempat
    'prefix' => '[Platform-Dayops]',
];
