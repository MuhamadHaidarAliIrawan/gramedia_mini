<?php

return [
    'mercant_id' => env('MIDTRANS_MERCHAT_ID'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'signature_secret_key' => env('MIDTRANS_SIGNATURE_SECRET_KEY'),

    'is_production' => false,
    'is_sanitized' => false,
    'is_3ds' => false,

    // sinkronkan status checkout pending lewat API Midtrans saat halaman dibuka
    'auto_sync' => env('MIDTRANS_AUTO_SYNC', true),
];
