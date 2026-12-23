<?php

return [
    'name' => env('STORE_NAME', 'RPM'),
    'full_name' => env('STORE_FULL_NAME', 'Road Parts Market'),
    'tagline' => env('STORE_TAGLINE', "We don't sell goods; we sell trust."),
    'address' => env('STORE_ADDRESS', 'Lahore, Pakistan'),
    'phone' => env('STORE_PHONE', '+92 300 1234567'),
    'whatsapp' => env('STORE_WHATSAPP', '923001234567'),
    'email' => env('STORE_EMAIL', 'info@rpm.pk'),
    'hours' => env('STORE_HOURS', 'Mon – Sat, 9:00 AM – 8:00 PM'),
    'currency' => 'Rs.',
    'social' => [
        'facebook' => env('STORE_FACEBOOK', ''),
        'youtube' => env('STORE_YOUTUBE', ''),
        'instagram' => env('STORE_INSTAGRAM', ''),
        'tiktok' => env('STORE_TIKTOK', ''),
    ],
];
