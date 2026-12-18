<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pesan error untuk pengguna
    |--------------------------------------------------------------------------
    |
    | Semua teks error yang dilihat pengguna diambil dari katalog ini. Jangan
    | menulis pesan error baru langsung di controller, service, atau komponen
    | Vue. Detail teknis hanya boleh masuk log server.
    |
    */

    'generic' => 'Terjadi kendala pada server. Silakan coba lagi.',
    'server' => 'Terjadi kendala pada server. Tim kami sudah diberi tahu. Silakan coba lagi.',
    'service_unavailable' => 'Layanan sedang tidak tersedia. Silakan coba beberapa saat lagi.',

    'not_found' => 'Data yang Anda cari tidak ditemukan.',
    'forbidden' => 'Anda tidak memiliki akses ke halaman ini.',
    'session_expired' => 'Sesi Anda telah berakhir. Silakan muat ulang halaman.',
    'too_many_attempts' => 'Terlalu banyak percobaan. Silakan coba lagi dalam :seconds detik.',
    'request_timeout' => 'Permintaan memakan waktu terlalu lama. Silakan coba lagi.',

    'verification_invalid' => 'Kode verifikasi tidak valid. Periksa kembali atau minta kode baru.',
    'verification_session_missing' => 'Sesi verifikasi tidak ditemukan. Silakan buka kembali halaman verifikasi.',
    'verification_already_verified' => 'Email ini sudah terverifikasi. Silakan masuk dengan akun Anda.',

    'cart' => 'Keranjang tidak dapat diperbarui. Silakan coba lagi.',
    'checkout' => 'Pesanan gagal dibuat. Silakan periksa kembali data Anda.',
    'order' => 'Pesanan tidak dapat diproses. Silakan coba lagi.',
    'wishlist' => 'Wishlist tidak dapat diperbarui. Silakan coba lagi.',
    'review' => 'Review tidak dapat disimpan. Silakan coba lagi.',
    'return' => 'Permintaan pengembalian tidak dapat diproses. Silakan coba lagi.',
    'reward' => 'Reward tidak dapat diproses. Silakan coba lagi.',
    'shipping' => 'Gagal memproses pengiriman. Silakan coba lagi.',
    'payment' => 'Pembayaran tidak dapat diproses. Silakan coba lagi.',
    'stock' => 'Stok tidak mencukupi. Kurangi jumlah atau pilih varian lain.',
    'upload' => 'Berkas gagal diunggah. Periksa format dan ukuran berkas.',

    'admin_update' => 'Perubahan tidak dapat disimpan. Silakan coba lagi.',
    'admin_action' => 'Tindakan tidak dapat dijalankan. Silakan coba lagi.',
    'admin_cancel' => 'Pesanan tidak dapat dibatalkan saat ini. Silakan coba lagi.',
    'admin_booking' => 'Booking pengiriman gagal. Silakan coba lagi.',
    'admin_schedule' => 'Penjadwalan pickup gagal. Silakan coba lagi.',
    'admin_label' => 'Label pengiriman gagal dicetak. Silakan coba lagi.',
];
