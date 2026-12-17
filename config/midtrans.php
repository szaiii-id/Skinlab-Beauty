<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),

    // Snap.js endpoints. Controllers pick between these from
    // `is_production` at request time, so toggling the flag (or tests
    // overriding it) switches every page at once — never hardcode in JS.
    'snap_url_sandbox' => 'https://app.sandbox.midtrans.com/snap/snap.js',
    'snap_url_production' => 'https://app.midtrans.com/snap/snap.js',
];
