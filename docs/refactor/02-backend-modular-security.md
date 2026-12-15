# PR 2 — Backend Modular + Perbaikan Security Kritis

Tujuan: struktur backend konsisten (Controller tipis → FormRequest → Policy → Service → Repository/Eloquent), status order satu sumber kebenaran, dan temuan High/Medium tertutup dengan test regresi. Lingkup security yang disepakati: **perbaiki kritis + test**, bukan audit full 6 fase.

## A. Temuan terkonfirmasi (sumber + bukti)

| # | Sev | Temuan | Bukti (sebelum refactor) | Fix terkecil |
|---|---|---|---|---|
| 1 | High | **IDOR tracking**: user login mana pun dapat membuka tracking order orang lain (ID numerik, tanpa cek pemilik) | `OrderController.php:144` `Order::with(...)->findOrFail($id)`; route `/orders/{id}/track` hanya `auth` | Query wajib `where('user_id', Auth::id())` atau Policy `view` pada Order |
| 2 | High | Endpoint publik `/api/orders/{id}/track-public` tanpa auth, ID berurutan → enumerasi order + alamat; exception ditampilkan mentah (500) | `routes/api.php`, `ShippingController.php:92-106` | Hapus endpoint publik, atau wajibkan signed URL ber-hash (`order_number` + token) dan rate-limit; error generik |
| 3 | Medium | Hitungan admin global (open orders, returns, bans, reviews) dibagikan ke semua user login | `HandleInertiaRequests.php:99-118` (`counts` tanpa scope `user_id`) | Bedakan shared props per guard: customer hanya hitungan miliknya; admin hanya di guard `admin` |
| 4 | Medium | Search katalog UI menelan exception → hasil kosong menyesatkan saat Elastic mati | `ProductService.php:159` + `ProductPageController` `search()` try/catch kosong | Selesai dengan PR 1 (query DB). Hapus try/catch penelan; tampilkan pesan error manusiawi (lihat `05-error-handling.md`) |
| 5 | Medium | `trustProxies(at: '*')` → IP spoofing bypass rate-limit/log di belakang proxy tak tepercaya | `bootstrap/app.php:18` | `trustProxies(at: env('TRUSTED_PROXIES'))`, default `null`/`REMOTE_ADDR` di non-proxy |
| 6 | Medium | Password admin default `password123` di seeder | `AdminSeeder.php` | Password dari env `ADMIN_INITIAL_PASSWORD`, wajib ganti saat login pertama, update `.env.example` |
| 7 | Low | Status order tersebar: 5 konstanta vs ±13 string; `'paid'` dipakai sebagai `order_status`; `schedule_pickup` vs `pickup_scheduled` vs `PICKUP_SCHEDULED`; route `orders/schedule-pickup` terdaftar dua kali | `Order.php:25-34`, `web.php:209,214` | Enum + normalisasi data (bagian C) |

Catatan yang **bukan** temuan (sudah benar, jangan diutak-atik tanpa alasan): guard admin terpisah + `EnsureAdminRole`; ownership pada `OrderController::index` (`where user_id`), cancel/complete (`HandleInertiaRequests`/controller memakai `where('user_id', Auth::id())` di beberapa titik), `OrderReturnService` (scope user), `ReviewService::validateReviewEligibility`; rate limit Fortify login (5/menit) dan `AdminLoginRequest`; CSRF hanya dikecualikan untuk callback Midtrans (sengaja, webhook).

## B. Modularisasi backend

Target struktur per domain (contoh Order):

```text
app/Http/Controllers/OrderController.php      // tipis: authorize, panggil service, redirect/render
app/Http/Requests/Order/StoreReturnRequest.php
app/Policies/OrderPolicy.php                  // view/cancel/return/complete
app/Services/OrderService.php                 // aturan bisnis + transaksi (sudah ada, pertahankan)
app/Enums/OrderStatus.php                     // sumber kebenaran status
```

Aturan pengerjaan:

1. **Enum** (PHP 8.2 backed enum): `OrderStatus` (`pending, processing, pickup_scheduled, shipped, completed, cancelled, cancellation_requested, return_requested`), `PaymentStatus` (`unpaid, paid, expired, failed`), `ReturnStatus`, `BanStatus`. Cast di model (`protected function casts()`), ganti semua literal string di PHP **dan** Vue (satu `lib/order-status.ts` di frontend, bagian PR 3).
2. **Migration normalisasi**: `schedule_pickup`/`PICKUP_SCHEDULED` → `pickup_scheduled`; baris `order_status='paid'` (bila ada) dipindah sesuai maknanya ke `payment_status`. Migration data wajib idempoten dan diuji dengan fixture.
3. **FormRequest** untuk semua endpoint tulis yang sekarang `validate()` inline atau tanpa validasi (`StoreOrderReturnRequest`, `StoreReviewRequest`, `StoreRoutineRequest`, `StoreSkinAnalysisRequest` sudah ada — jadikan pola): checkout, cart, address, admin product/brand/category/banner/reward, stock opname, return admin, ban.
4. **Policy**: `OrderPolicy`, `UserAddressPolicy`, `ReviewPolicy` (create hanya untuk pembeli produk pada order `completed`, satu review per pasangan order+produk sesuai `ReviewService`), `OrderReturnPolicy`. Ganti pengecekan manual tersebar.
5. **Controller gemuk → Service**: petakan dulu isinya, pindahkan per domain, jangan big-bang:
   - `AdminOrderController` (bulk actions + Komerce booking): pisah `AdminOrderFulfillmentService` (book/label/pickup/bulk) dari query listing.
   - `StockOpnameController`: hitung selisih +penyesuaian stok + `StockHistory` ke `StockOpnameService`.
   - `CustomerController` + `CustomerService`: gift/ban request sudah sebagian di service; rapikan sisanya, ban approval tetap dipagar `role:super_admin` di route (cek `BanRequestController` saat eksekusi — sekarang berada di grup marketing).
   - `ReportController`/`Admin\DashboardController`: pindah raw SQL agregasi ke service report; pertahankan parameter `range` yang sudah allowlist via `switch` (sudah aman dari injection karena `$groupBy/$orderBy` dari konstanta switch — jangan ubah jadi input bebas).
6. **Repository**: pertahankan yang ada (Product/Brand/Category/PromoBanner). Domain lain tetap Eloquent di service sampai ada alasan konkret menambah repository — jangan buat repository kosong demi simetri.
7. **Index DB** (migration terpisah, ukur dulu): `orders(user_id, created_at)`, `orders(order_status, created_at)`, `order_items(order_id)`, `products(slug)` (kolom slug sekarang nullable tanpa unique — putuskan: unique + backfill, atau index biasa), `product_variants(sku)` sudah unique, `notifications(user lookup)` sesuai query aktual. Jangan tambah index spekulatif.

## C. Test regresi minimal untuk PR 2 (detail di `04-testing-piramida.md`)

- Feature test: user A tidak bisa membuka `GET /orders/{id}/track` milik B (403/404), admin tetap bisa.
- Feature test: endpoint publik tracking tidak lagi membocorkan data tanpa token valid; token salah → 403 generik.
- Feature test: shared props customer tidak mengandung `pending_returns/pending_bans`.
- Unit test: mapping enum & normalisasi status lama.
- Integration: cancel order me-restore stok sekali; webhook dobel tidak menggandakan poin (detail di `04-...`).

## D. Di luar lingkup PR 2

- Full audit OWASP Top 10 dengan artifacts (ditunda; hardening di PR 5).
- Mengganti Midtrans/Komerce provider atau URL sandbox→production (keputusan deploy terpisah; sandbox hardcoded dicatat di `AGENTS.md`).
- Mengubah skema tabel besar (pisah DB, multi-tenancy).
