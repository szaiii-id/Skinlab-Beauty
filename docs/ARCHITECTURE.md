# Arsitektur & Alur Aplikasi Saat Ini

Dokumen ini mencatat alur aplikasi **apa adanya sekarang** (kode + database hasil pemulihan), bukan target refactor. Untuk rencana perubahan lihat `docs/refactor/README.md`.

## Stack

- Laravel 12.42 (PHP), Inertia 2, Vue 3.5, Tailwind CSS 4 (tema di `resources/css/app.css`, masih grayscale default shadcn).
- Database aktif: MySQL `skinlab_beauty` (Docker, lihat `refactor/06-pemulihan-database.md`).
- Cache/session/queue: Redis menurut `.env`. Search: Elasticsearch menurut `.env` (9 paket Scout/Elastic terpasang).
- Frontend pages: `resources/js/pages/**/*.vue`, layouts di `resources/js/layouts/`.

## Alur customer

1. `/` publik (Home): new releases, best sellers, banner promo; rekomendasi personal jika login (`HomeController`, cache Redis).
2. Halaman statis publik: `/about`, `/contact`, `/faq`, `/terms-of-service`, `/privacy-policy`.
3. **Belanja wajib login + verified.** Katalog (`/catalog`, `/products/{slug}/{id}`, kategori/brand/search/promo), wishlist, cart, checkout semuanya di grup `auth + verified` (`routes/web.php`).
4. Katalog: pencarian publik memakai query DB (`ProductRepository::searchProducts`); pencarian admin memakai Elastic (`::search`). Instant search navbar memakai `LIKE` DB.
5. Wishlist & cart berbasis **session** (hanya ID varian + qty); nama/harga/stok diambil segar dari DB.
6. Checkout: alamat default ditampilkan, ongkir dihitung via Komerce, voucher reward divalidasi. `OrderService::createOrder` dalam transaksi: kunci varian, cek stok, **kurangi stok saat order dibuat**, simpan snapshot item, terbitkan Snap token Midtrans bila `online_payment` dan total > 0.
7. Pembayaran: Midtrans Snap di browser; webhook `POST /api/midtrans-callback` (CSRF-exempt). `settlement/capture` → `paid` + order `processing` + grant poin. Gagal/expire/cancel → `failed` + `cancelled` + stok kembali.
8. Order: user list, track, complete, cancel (langsung atau minta persetujuan admin bila sudah diproses), return dengan foto bukti, review.
9. Reward: poin dari transaksi selesai, review, dan checklist rutinitas; ditukar menjadi voucher (`UserReward`) untuk checkout.
10. Skin analysis: kuesioner → tipe kulit & concerns berbasis aturan (`SkinAnalysisService`), rekomendasi produk dari `suitability_tags`. Routine disimpan per user dengan pengingat terjadwal tiap menit via FCM.
11. Notifikasi: DB notifications + FCM (token device didaftarkan via `POST api/fcm-token`).

## Alur admin (`/skinlab-center`, guard `admin`)

- **Super admin**: semua area + CRUD staff + approve ban request.
- **Warehouse** (+ super admin): produk/brand/kategori/varian, stock opname, fulfillment order (booking Komerce → resi, cetak label PDF ke `storage/app/public/labels/`, schedule pickup, aksi massal), retur.
- **Marketing** (+ super admin): banner promo, reward, moderasi review, rekomendasi skin analysis manual/bulk, customer (gift, request ban).
- **Semua role**: dashboard revenue (hanya order `completed`), laporan print/export.

## Integrasi eksternal

| Layanan | Pemakaian | Catatan |
|---|---|---|
| Midtrans | Snap payment + webhook | Keys ada di `.env`; webhook tidak bisa menembus localhost tanpa tunnel |
| Komerce | Ongkir, booking, label, tracking, pickup, webhook | Base URL di `ShippingService` masih **sandbox hardcoded** |
| Elasticsearch | Scout search admin + sync 5 model | Driver di `.env`; mati = search admin error |
| Redis | Session, cache (+tags), queue | Mati = halaman gagal (observer cache) |
| Firebase/FCM | Push notification | Perlu worker queue |
| Geocoding | Alamat + koordinat | `GeocodingService`, `useAddress.js` |

## Service layer & repository

- `app/Services/*`: Cart, Order, Payment, Shipping/Komerce, Product, Brand, Category, PromoBanner, Review, Reward/Point, Membership, SkinAnalysis, SkincareRoutine, Wishlist, Address, Region, Customer, Dashboard, Fcm, Geocoding.
- `app/Repositories/*`: hanya Product, Brand, Category, PromoBanner. Area lain langsung Eloquent di service/controller.
- Controller admin gemuk yang belum terurai penuh: `AdminOrderController`, `StockOpnameController`, `CustomerController`, `ReportController`, `DashboardController` (raw SQL `DATE_FORMAT/HOUR`).

## Blocker kondisi saat ini

| Blocker | Dampak |
|---|---|
| 100 varian hasil pulihan: harga 0, stok 0 | Checkout menyaring `stock > 0` → **0 produk bisa dibeli** sampai admin mengisi harga/stok |
| Redis mati | Session/cache/queue gagal; home & simpan produk berpotensi 500 |
| Elasticsearch mati | Admin search error; 33 test gagal |
| Tabel users/orders/banners/reviews/rewards kosong | Alur reward/review/promo belum punya data |
| Komerce sandbox | Ongkir/booking belum production |
| Webhook lokal | Callback Midtrans tidak terjangkau dari internet tanpa tunnel |

Lihat `refactor/01-fondasi-docker.md` untuk rencana menghilangkan blocker infrastruktur, dan `refactor/06-pemulihan-database.md` untuk konteks data.
