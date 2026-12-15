# Error Handling: Manusiawi untuk User, Detail Hanya di Log

Keputusan pemilik proyek: semua error yang dilihat pengguna harus **berbahasa manusiawi, jelas apa yang terjadi dan apa langkah berikutnya**, dan **tidak pernah membocorkan** pesan internal yang rawan (SQLSTATE, stack trace, nama tabel/kolom, respons provider, path file, payload webhook, token).

## Kondisi sekarang

- **16 titik** mengembalikan `$e->getMessage()` langsung ke user:
  `OrderReturnController:36`, `WishlistController:46,73`, `ShippingController:41,65,85,104,123,143,174`, `CheckoutController:149`, `OrderController:113`, `CartController:46`, `ReviewController:33`, `AdminOrderController:590,612`.
- `APP_DEBUG=true` di `.env` **dan** `.env.example` (`.env.example` harusnya `false` untuk contoh non-local).
- Belum ada `withExceptions()` di `bootstrap/app.php`, belum ada katalog `lang/id/errors.php`, belum ada halaman `Error.vue` (folder pages tidak punya error page; Inertia menampilkan default Laravel).
- Sebagian service sudah benar: exception bisnis dilempar dengan pesan domain (`OrderService`: "Voucher tidak valid...", "Out of stock for product: ...") — pesan-pesan ini yang dipindahkan ke katalog, bukan dibuang.

## Desain target

### 1. Satu pintu rendering

Di `bootstrap/app.php`:

```php
->withExceptions(function (Exceptions $exceptions) {
    // render untuk request Inertia (web) dan JSON (api) dari satu pemetaan
})
```

Kontroller berhenti menangkap `Exception` generik untuk sekadar meneruskan pesannya. Yang boleh ditangkap controller hanyalah `DomainException` (untuk flash/toast spesifik) — itupun pesannya berasal dari katalog.

### 2. DomainException yang aman secara kontrak

`App\Exceptions\DomainException` dan turunannya memuat **pesan aman** sebagai satu-satunya teks yang boleh keluar:

| Exception | Contoh pesan user (katalog ID) |
|---|---|
| `OutOfStockException` | "Stok {produk} tersisa {n}. Kurangi jumlah atau coba lagi nanti." |
| `VoucherInvalidException` | "Kode voucher tidak berlaku atau sudah digunakan." |
| `VoucherMinSpendException` | "Belanja minimum untuk voucher ini Rp{n}." |
| `OrderNotCancelableException` | "Pesanan ini sudah tidak bisa dibatalkan." |
| `PaymentFailedException` | "Pembayaran gagal atau kedaluwarsa. Silakan coba lagi." |
| `ReviewNotEligibleException` | "Review hanya dapat diberikan untuk produk yang sudah dibeli dan diterima." |
| `AccountRestrictedException` (ban) | "Akun Anda dibatasi. Hubungi dukungan untuk informasi." |

Detail teknis exception (penyebab, konteks) ditulis ke log terstruktur dengan request ID — tidak pernah ke respons.

### 3. Katalog bahasa

`lang/id/errors.php` menampung semua copy error user-facing (web + API menggunakannya): validasi generik, 403, 404, 419 sesi berakhir, 429 terlalu banyak percobaan (dengan detik tunggu), 500 generik, dan pesan domain di atas. Tidak ada string error baru di controller/Vue selain mengambil dari katalog/props.

### 4. Pemetaan status

| Status | Pesan user | Langkah user | Dilarang muncul |
|---|---|---|---|
| 422 | Per-field: "Email sudah digunakan.", "Jumlah melebihi stok tersisa (3)." | Perbaiki field merah | Nama kolom DB, SQLSTATE, aturan validasi mentah |
| 419 | "Sesi Anda berakhir. Muat ulang halaman untuk melanjutkan." | Reload | Token CSRF |
| 429 | "Terlalu banyak percobaan. Coba lagi dalam {n} detik." | Tunggu | IP, kunci rate limiter, limit internal |
| 403 | "Anda tidak memiliki akses ke halaman ini." | Kembali ke dashboard | Nama role/policy/class |
| 404 | "Data yang Anda cari tidak ditemukan." | Kembali | ID, nama model/tabel |
| 500/503 | "Terjadi kendala di server. Tim kami sudah diberi tahu. Kode: `{requestId}`" | Coba lagi / hubungi admin dengan kode itu | Stack trace, path, pesan provider (Midtrans/Komerce/FCM), isi webhook |

### 5. Request ID & log redaction

- Middleware `AssignRequestId`: UUID per request, header `X-Request-Id`, dilampirkan ke semua log.
- Redaction sebelum log: `DB_PASSWORD`, `MIDTRANS_SERVER_KEY`, key Komerce, `FCM_*`, header `Authorization/Cookie`, body webhook Midtrans/Komerce, payload Snap. Log lama yang mengandung itu harus dirotasi, bukan dibaca sebagai dokumentasi.

### 6. Frontend

- `resources/js/pages/Error.vue`: layout sama dengan aplikasi (navbar/footer Inertia), judul manusiawi per status, kode request bila ada, tombol kembali/muat ulang. Inertia `exceptions` handler mengarah ke sini.
- Toast error hanya menrender string dari props flash (katalog), tidak pernah `error.message` dari axios mentah. `useAddress.js` dan kawan-kawannya berhenti `console.log` payload alamat (saat ini mencetak `🟡/🟢/🔴` + data) — logging produksi minimal dan tanpa PII.

## Daftar migrasi 16 titik bocor

| File:baris | Sekarang | Target |
|---|---|---|
| `OrderReturnController:36`, `ReviewController:33`, `OrderController:113`, `WishlistController:46,73`, `CartController:46`, `CheckoutController:149` | `toast_error = $e->getMessage()` | Tangkap `DomainException` → pesan katalog; `Throwable` lain → generic 500 + log |
| `ShippingController:41,65,85,104,123,143,174` | JSON `message=$e->getMessage()` status 500 | JSON generik `{message: errors.server}` + request id; detail ke log |
| `AdminOrderController:590,612` | `message=$e->getMessage()` | Sama; admin pun tidak butuh bocoran SQL/path — log lengkap tersedia server-side |

## Test yang wajib menyertai (detail piramida di `04-testing-piramida.md`)

- Dipaksa gagal di checkout (DB exception / stok habis di tengah transaksi) → respons 500 generik, **assert tidak mengandung** `SQLSTATE`, `Exception`, path file, nama tabel.
- 422 menampilkan pesan katalog per-field dalam bahasa Indonesia.
- 419 sesi berakhir, 429 rate-limit, 403 IDOR, 404 generic — masing-masing assert copy katalog.
- Webhook Midtrans duplikat: respons aman, tidak ada payload di body/log uji.
- Guard test konfigurasi: `APP_DEBUG` wajib `false` di luar `local` (assert config/environment production).

## Terkait security (OWASP)

- Error generik menutup information disclosure (CWE-209/215) dan membantu mencegah enumerasi (endpoint publik tracking pada PR 2 memakai pesan yang sama untuk order tidak ada dan token salah).
- `APP_DEBUG=false` di luar local + `trustProxies` dari env (PR 2 #5) + redaction log = permukaan bocor utama ditutup.
- Header keamanan (CSP, HSTS di HTTPS, `X-Content-Type-Options`, `Referrer-Policy`) diatur di PR 5 — dicatat di sini agar tidak tertukar lingkup dengan error rendering.
