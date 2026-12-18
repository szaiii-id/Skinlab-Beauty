<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Batas laju endpoint publik
    |--------------------------------------------------------------------------
    |
    | Fortify hanya membatasi login dan 2FA. Endpoint pendaftaran dan reset
    | password dibatasi di tingkat aplikasi oleh ThrottleSensitiveEndpoints.
    | Nilai dapat di-override di test untuk menjaga suite tetap cepat.
    |
    */

    'rate_limits' => [
        'register' => 5,
        'forgot_password' => 5,
        'reset_password' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Content-Security-Policy
    |--------------------------------------------------------------------------
    |
    | Mulai dengan mode Report-Only agar pelanggaran bisa diamati sebelum
    | ditegakkan. Set CSP_ENFORCE=true setelah semua skrip inline memakai
    | nonce dan tidak ada violation yang tersisa.
    |
    */

    'csp_enforce' => env('CSP_ENFORCE', false),

    'csp' => "default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; "
        ."script-src 'self' 'nonce-{nonce}' https://app.sandbox.midtrans.com https://app.midtrans.com; "
        ."style-src 'self' 'nonce-{nonce}' 'unsafe-inline' https://fonts.bunny.net; "
        ."font-src 'self' https://fonts.bunny.net data:; img-src 'self' data: blob: https:; "
        ."connect-src 'self' https://api.midtrans.com https://app.sandbox.midtrans.com https://app.midtrans.com; "
        ."frame-src 'self' https://app.sandbox.midtrans.com https://app.midtrans.com; form-action 'self'",
];
