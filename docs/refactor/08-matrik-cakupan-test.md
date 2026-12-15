# Matriks Ketertelusuran Cakupan Test

Dokumen ini adalah jawaban yang dapat diaudit atas pertanyaan "fitur apa, role apa,
jalur apa saja yang sudah ter-cover test?" Setiap baris yang berstatus **Ter-cover**
menunjuk ke file test nyata; baris tanpa bukti ditulis **Parsial** atau **Belum**.
Tidak ada baris yang diklaim berdasarkan ingatan.

Status:

- **Ter-cover** — ada test yang mengeksekusi perilaku itu dan assertion-nya bermakna.
- **Parsial** — ada test untuk sebagian jalur/cabang; jalur sisanya disebut eksplisit.
- **Belum** — tidak ditemukan test untuk perilaku tersebut.

Aturan pemeliharaan: test baru wajib tercermin di matriks pada PR yang sama.
Coverage floor di `scripts/coverage_gate.py` (PHP) dan `vitest.config.ts`
(frontend) hanya boleh naik, dan kenaikan dilakukan pada PR yang menaikkan coverage.
Rencana induk: `docs/superpowers/plans/2026-12-16-professional-test-coverage.md`.

Role: `G` guest, `C` customer, `SA` super_admin, `WH` warehouse, `MK` marketing.

## Baseline coverage terukur

Diukur 2026-12-16 dari suite yang sama (PHP: PCOV; frontend: Vitest v8,
lingkup `lib/` + `composables/`).

PHP per direktori `app/` (line coverage):

| Direktori           | %        | Catatan                                                     |
| ------------------- | -------- | ----------------------------------------------------------- |
| `app/Services`      | 78.26    | gate floor 77                                               |
| `app/Repositories`  | 89.92    | report-only                                                 |
| `app/Observers`     | 100.00   | report-only                                                 |
| `app/Policies`      | 100.00   | report-only                                                 |
| `app/Http`          | 30.99    | gate floor 30; controller tipis, logika didorong ke service |
| `app/Models`        | 38.49    | report-only; accessor sebagian ter-cover                    |
| `app/Notifications` | 31.20    | report-only; konten notifikasi sebagian                     |
| `app/Exports`       | **1.50** | **gap nyata, lihat baris Reports**                          |
| TOTAL               | 50.17    | gate floor 49                                               |

Frontend per direktori (line coverage):

| Direktori                  | %     | Catatan                                             |
| -------------------------- | ----- | --------------------------------------------------- |
| `resources/js/lib`         | 93.88 | gate per-glob 91                                    |
| `resources/js/composables` | 14.74 | gate per-glob 13; mayoritas composable belum teruji |
| Global (lib+composables)   | 16.84 | gate 15                                             |

PHPStan level 5 berjalan sebagai gate regresi terhadap baseline 186 error legacy
(`phpstan-baseline.neon`); itu verifikasi statik, bukan pengganti test.

## 1. Auth & onboarding

| Fitur                                                       | Role  | Jalur                     | Status              | Bukti                                                                                                    |
| ----------------------------------------------------------- | ----- | ------------------------- | ------------------- | -------------------------------------------------------------------------------------------------------- |
| Register + verifikasi OTP 6-digit                           | G→C   | happy                     | Ter-cover           | `e2e/journeys.spec.ts` (Mailpit), `tests/Feature/Auth/RegistrationTest.php`, `EmailVerificationTest.php` |
| Register                                                    | G     | email duplikat / validasi | Ter-cover           | `RegistrationTest.php`                                                                                   |
| Kode OTP salah ditolak                                      | C     | negatif                   | **Belum**           | tidak ada test yang mengisi kode salah                                                                   |
| Login sukses/gagal                                          | C, SA | happy + kredensial salah  | Ter-cover           | `AuthenticationTest.php`, E2E smoke + authenticated                                                      |
| Rate-limit login (429 setelah 5 gagal)                      | G     | negatif                   | Ter-cover           | `tests/Feature/Auth/RateLimitTest.php`                                                                   |
| Logout, password reset, konfirmasi password, ganti password | C     | happy + validasi          | Ter-cover           | `PasswordResetTest.php`, `PasswordConfirmationTest.php`, `tests/Feature/Settings/*`                      |
| Profil update                                               | C     | happy + validasi          | Ter-cover           | `ProfileUpdateTest.php`                                                                                  |
| 2FA setup & challenge                                       | C     | happy + tantangan         | Ter-cover (backend) | `TwoFactorAuthenticationTest.php`, `TwoFactorChallengeTest.php`                                          |
| 2FA login end-to-end di browser                             | C     | happy                     | **Belum**           | fixture E2E sengaja tanpa 2FA (`E2ETestSeeder`)                                                          |
| Notifikasi verifikasi terkirim                              | C     | event                     | Ter-cover           | `VerificationNotificationTest.php`                                                                       |

## 2. Catalog, harga & promo

| Fitur                                                  | Role              | Jalur                 | Status    | Bukti                                                                                                         |
| ------------------------------------------------------ | ----------------- | --------------------- | --------- | ------------------------------------------------------------------------------------------------------------- |
| Listing/search katalog                                 | G→C (wajib login) | happy, guest redirect | Ter-cover | `CatalogServicesTest.php`, `e2e/smoke.spec.ts`, journey search                                                |
| Instant search dropdown                                | C                 | happy                 | Ter-cover | `e2e/journeys.spec.ts`                                                                                        |
| Detail produk & varian                                 | C                 | happy                 | Ter-cover | journey catalog, `ProductResourceContractTest.php`                                                            |
| Harga promo / `final_price` tanpa promo aktif (`null`) | C                 | happy + tepi          | Ter-cover | `PromoBannerServiceTest.php`                                                                                  |
| Produk sold-out: status & aksi beli nonaktif           | C                 | negatif               | Ter-cover | `e2e/journeys.spec.ts`                                                                                        |
| Kategori/brand (admin CRUD, slug, pencarian admin)     | SA                | happy + hapus         | Ter-cover | `CatalogServicesTest.php` (kategori & brand), unit `useTaxonomyCrud` (debounce, modal, delete confirm/cancel) |

## 3. Cart & Wishlist (session)

| Fitur                                                                                        | Role | Jalur                 | Status               | Bukti                                                                                        |
| -------------------------------------------------------------------------------------------- | ---- | --------------------- | -------------------- | -------------------------------------------------------------------------------------------- |
| Add to cart + validasi stok kumulatif                                                        | C    | happy + melebihi stok | Ter-cover            | `CartServiceTest.php` (4 test jalur add)                                                     |
| Add varian tidak dikenal                                                                     | C    | negatif               | Ter-cover            | `CartServiceTest.php`                                                                        |
| `getCart` self-healing (prune varian terhapus, harga/stok segar)                             | C    | tepi                  | **Parsial**          | `getCart()` ada di `CartService` tapi test yang ada hanya jalur add; coverage service 27.94% |
| Update quantity / remove item (backend)                                                      | C    | happy                 | **Belum** di backend | hanya ter-cover tidak langsung via UI; `updateQuantity`/`removeFromCart` tanpa test domain   |
| Wishlist add/duplicate/missing, remove & count, refresh membersihkan varian terhapus         | C    | happy + tepi          | Ter-cover            | `RoutineWishlistAddressServicesTest.php`, E2E wishlist→cart                                  |
| Logika halaman cart (total item terpilih, select-all, guard banned/kosong, payload checkout) | C    | unit                  | Ter-cover            | `useCartPage.test.ts`                                                                        |
| Helper wishlist (ambang stok, diskon %)                                                      | C    | unit                  | Ter-cover            | `useWishlistAbout.test.ts`, komponen `WishlistItemDesktopCard.test.ts`                       |

## 4. Checkout, payment & stok (modul paling kritis)

| Fitur                                                                                                                   | Role    | Jalur           | Status    | Bukti                                                                                |
| ----------------------------------------------------------------------------------------------------------------------- | ------- | --------------- | --------- | ------------------------------------------------------------------------------------ |
| Buat order + deduksi stok                                                                                               | C       | happy           | Ter-cover | `OrderCheckoutTest` (`test_creates_order_and_deducts_stock`)                         |
| Rollback total bila item kedua stok kurang                                                                              | C       | negatif         | Ter-cover | `test_insufficient_stock_on_second_item_rolls_back_everything`                       |
| Customer banned tidak bisa checkout                                                                                     | C       | negatif         | Ter-cover | `test_banned_user_cannot_checkout`                                                   |
| Voucher fixed/percent, cap di subtotal, di bawah minimum, kode tak dikenal                                              | C       | happy + negatif | Ter-cover | `OrderCheckoutTest` (4 test voucher)                                                 |
| Payment success transisi sekali + poin sekali                                                                           | sistem  | idempotensi     | Ter-cover | `test_payment_success_transitions_once_and_grants_points_once`                       |
| Payment failure/expire mengembalikan stok tepat sekali                                                                  | sistem  | negatif         | Ter-cover | `test_payment_failure_restores_stock_exactly_once`                                   |
| Webhook Midtrans: signature manual, kunci kosong/gagal = 400, anti double-processing, mapping status delivered/returned | sistem  | negatif + tepi  | Ter-cover | `MidtransWebhookTest.php` (7 test)                                                   |
| Checkout konkuren paralel (fork nyata): tanpa oversell, nomor order unik                                                | C       | race            | Ter-cover | `CheckoutConcurrencyTest.php`                                                        |
| Invalidasi cache produk saat stok berubah                                                                               | C/admin | regresi         | Ter-cover | `ProductStockCacheInvalidationTest.php` (terverifikasi gagal tanpa fix)              |
| Checkout COD end-to-end di browser                                                                                      | C       | happy           | Ter-cover | `e2e/authenticated.spec.ts` (ongkir di-stub di network layer)                        |
| Checkout via popup Midtrans Snap di browser                                                                             | C       | happy           | **Belum** | sengaja dihindari di E2E; jalur webhook-nya ter-cover di backend                     |
| Tarif ongkir provider eksternal (Komerce)                                                                               | C       | integrasi       | Parsial   | `ShipmentServicesTest.php` + stub jaringan di E2E; panggilan live tidak pernah diuji |

## 5. Orders customer, review & return

| Fitur                                                                                                       | Role | Jalur           | Status    | Bukti                                                                                    |
| ----------------------------------------------------------------------------------------------------------- | ---- | --------------- | --------- | ---------------------------------------------------------------------------------------- |
| Daftar/detail order milik sendiri                                                                           | C    | happy           | Ter-cover | `CustomerDashboardServicesTest.php`, E2E                                                 |
| Akses order/tracking milik orang lain ditolak                                                               | C    | keamanan        | Ter-cover | `PolicyOwnershipTest.php`, `OrderTrackingTest.php`                                       |
| Cancel oleh customer (validasi alasan + stok kembali)                                                       | C    | happy + negatif | Ter-cover | `FormRequestEndpointsTest.php` (`test_cancel_order_validates_reason_and_restores_stock`) |
| Cancel/approval oleh admin (restore stok, catat pembatalan, tidak bisa cancel order selesai, event ke user) | SA   | happy + negatif | Ter-cover | `AdminOrderActionsTest.php`                                                              |
| Review hanya untuk order selesai, duplikat ditolak, +10 poin                                                | C    | negatif + happy | Ter-cover | `ReviewAndReturnTest.php`                                                                |
| Return hanya untuk order selesai, duplikat ditolak, milik orang lain tidak ditemukan                        | C    | negatif + happy | Ter-cover | `ReviewAndReturnTest.php`                                                                |
| Kartu order customer (render + emit review/return/bayar)                                                    | C    | komponen        | Ter-cover | `CustomerOrderCard.test.ts`                                                              |

## 6. Rewards & membership

| Fitur                                    | Role | Jalur           | Status      | Bukti                                                               |
| ---------------------------------------- | ---- | --------------- | ----------- | ------------------------------------------------------------------- |
| Redeem reward, potong poin & stok reward | C    | happy + negatif | Ter-cover   | `RewardRedemptionTest.php` (6 test)                                 |
| Membership (`total_spend` naik)          | C    | cabang          | **Parsial** | `MembershipService` 42.31% — cabang di luar jalur utama belum semua |
| Form reward admin (logika)               | SA   | unit            | **Belum**   | `useRewardForm` tanpa test unit                                     |

## 7. Skin analysis & routine

| Fitur                                           | Role | Jalur        | Status    | Bukti                                              |
| ----------------------------------------------- | ---- | ------------ | --------- | -------------------------------------------------- |
| Penentuan tipe kulit (equivalence partitioning) | C    | happy + tepi | Ter-cover | `SkinAnalysisServiceTest.php` (9 test)             |
| concerns skin digabung & dedup                  | C    | tepi         | Ter-cover | `SkinAnalysisServiceTest.php`                      |
| Routine CRUD & relasi wishlist/address          | C    | happy        | Ter-cover | `RoutineWishlistAddressServicesTest.php` (12 test) |

## 8. Alamat, region, geocoding, shipment

| Fitur                                | Role    | Jalur | Status                        | Bukti                                                                                        |
| ------------------------------------ | ------- | ----- | ----------------------------- | -------------------------------------------------------------------------------------------- |
| CRUD alamat + alamat default         | C       | happy | Ter-cover                     | `RoutineWishlistAddressServicesTest.php`                                                     |
| Region lookup ter-cache              | C       | happy | Ter-cover                     | `RegionGeocodingTrackingServicesTest.php`                                                    |
| Geocoding & tracking pengiriman      | C/admin | happy | Ter-cover (parsial eksternal) | `RegionGeocodingTrackingServicesTest.php`, `ShipmentServicesTest.php`; HTTP eksternal difake |
| Form alamat & region picker (logika) | C       | unit  | **Belum**                     | `useAddressForm`, `useRegions`, `useMapPicker` tanpa test unit                               |

## 9. Panel admin & matriks role

| Fitur                                                               | Role     | Jalur          | Status              | Bukti                                                                                               |
| ------------------------------------------------------------------- | -------- | -------------- | ------------------- | --------------------------------------------------------------------------------------------------- |
| Matriks akses area admin per role                                   | SA/WH/MK | negatif (403)  | Ter-cover           | `AdminRoleMatrixTest.php`; E2E warehouse ditolak dari banners                                       |
| Login admin & dashboard                                             | SA       | happy          | Ter-cover           | `e2e/authenticated.spec.ts`                                                                         |
| Edit stok produk terlihat di storefront                             | SA→C     | happy          | Ter-cover           | `e2e/journeys.spec.ts`; `ProductStockCacheInvalidationTest`                                         |
| Daftar & aksi order admin (proses, kirim, selesai, cancel approval) | SA/WH    | happy + cabang | Ter-cover           | `AdminOrderListingTest.php`, `AdminOrderActionsTest.php` (12), `AdminOrderRemainingActionsTest.php` |
| Notifikasi admin dari event order                                   | SA       | event          | Ter-cover           | `EventDispatchTest.php`, `AdminNotifyEventsTest.php`                                                |
| Banner & slider (marketing)                                         | MK/SA    | happy          | Ter-cover (backend) | `PromoBannerServiceTest.php`, `AdminOpsControllersTest.php`                                         |
| Moderasi review                                                     | SA       | happy          | Parsial             | backend ter-cover sebagian; `useAdminReviews` tanpa test unit                                       |
| Customers & ban requests                                            | SA       | happy          | Parsial             | `CustomerService` 87.95% baris; `useAdminCustomers`/`useBanRequests` tanpa test unit                |
| Form produk admin (varian, volume split, submit)                    | SA/WH    | unit           | **Belum**           | `useProductForm` tanpa test unit (0%)                                                               |
| Sidebar admin (logika aktif/role)                                   | SA       | unit           | **Belum**           | `useAdminSidebar` tanpa test unit                                                                   |

## 10. Reports & exports

| Fitur                                                                                                         | Role | Jalur                  | Status    | Bukti                                                                                   |
| ------------------------------------------------------------------------------------------------------------- | ---- | ---------------------- | --------- | --------------------------------------------------------------------------------------- |
| Endpoint export laporan penjualan: nama file & periode default                                                | SA   | happy                  | Parsial   | `ReportExportTest.php` memakai `Excel::fake()` — hanya membuktikan download dipanggil   |
| Isi workbook nyata (`collection`/`map` pada `SalesReportExport`, `ProductRankSheet`, `DailyTransactionSheet`) | SA   | happy + periode kosong | **Belum** | coverage `app/Exports` 1.50%: method pemetaan tidak pernah tereksekusi di test mana pun |

## 11. Frontend: lib, composable, komponen

| Area                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | Status                     | Bukti / catatan                                                                                                                                        |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `lib/format`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Ter-cover (100% baris)     | `format.test.ts`                                                                                                                                       |
| `lib/order-status`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | Ter-cover                  | `order-status.test.ts`                                                                                                                                 |
| `lib/utils` (`cn`)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | **Belum**                  | 0%; trivial, dicatat agar tidak hilang dari radar                                                                                                      |
| Composable teruji: `useCartPage`, `useTaxonomyCrud`, `useSalesChart`, `useAdminOrderSelection`, `useAdminOrderDetailActions`, helper `useWishlistPage`, `useAboutPage`                                                                                                                                                                                                                                                                                                                                                                       | Ter-cover (sebagian)       | file `*.test.ts` bersebelahan                                                                                                                          |
| Composable belum teruji (0%): `useProductForm`, `useMapPicker`, `useProductDetail`, `useCustomerOrders`, `useRegions`, `useAddressForm`, `useRoutineForm`, `useRewardForm`, `useReturnOrderForm`, `useReviewForm`, `useRegisterForm`, `useTwoFactorAuth`, `useProfileSettings`, `useBannerCampaigns`, `useBanRequests`, `useAdminCustomers`, `useAdminReviews`, `useAdminSidebar`, `useAdminOrderListActions`, `useAdminSkinAnalysisList`, `useSkinAnalysisShow`, `useRoutine`, `useAddress`, `useAppearance`, `useAppNavbar`, `useInitials` | **Belum**                  | prioritas Bundel 3 pada yang berlogika padat (`useProductForm`, `useAddressForm`, `useRegions`, `useCustomerOrders`); sisanya dinilai per kompleksitas |
| Komponen teruji: `ProductCard`, `PaginationLinks`, `CustomerOrderCard`, `WishlistItemDesktopCard`                                                                                                                                                                                                                                                                                                                                                                                                                                            | Ter-cover (sebagian)       | component test Vitest                                                                                                                                  |
| Komponen lain                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | **Belum** (component test) | mayoritas presentasional; journey kritis ditutup E2E                                                                                                   |

## 12. E2E & aksesibilitas (13 journey)

| Journey                                                                       | Status                              |
| ----------------------------------------------------------------------------- | ----------------------------------- |
| Guest smoke: beranda, redirect login, kredensial salah, halaman 404 manusiawi | Ter-cover (`smoke.spec.ts`)         |
| Customer login → cart → checkout COD → orders; admin login → dashboard        | Ter-cover (`authenticated.spec.ts`) |
| Register → OTP via Mailpit → dashboard                                        | Ter-cover (`journeys.spec.ts`)      |
| Catalog search → wishlist → move to cart                                      | Ter-cover                           |
| Sold-out negative path                                                        | Ter-cover                           |
| Admin edit stok → storefront; warehouse 403 marketing                         | Ter-cover                           |
| Axe WCAG beranda & login (critical/serious = 0)                               | Ter-cover (`accessibility.spec.ts`) |
| OTP salah, login 2FA, reset password, checkout Midtrans popup                 | **Belum**                           |

## 13. Lintas-cutting

| Area                                                                                           | Status                   | Bukti                                                                                                |
| ---------------------------------------------------------------------------------------------- | ------------------------ | ---------------------------------------------------------------------------------------------------- |
| Error handling tanpa kebocoran (SQLSTATE/path/payload tidak ke respons; `X-Request-Id` tampil) | Ter-cover                | `tests/Feature/Errors/ErrorHandlingTest.php`, E2E 404                                                |
| Shared Inertia props tidak regresi                                                             | Ter-cover                | `tests/Feature/SharedPropsTest.php`                                                                  |
| Validasi FormRequest di endpoint                                                               | Ter-cover                | `FormRequestEndpointsTest.php`                                                                       |
| Enum status order & migrasi normalisasi                                                        | Ter-cover                | `tests/Unit/OrderStatusTest.php`, `OrderStatusMigrationTest.php`                                     |
| Branch coverage (cabang if/else)                                                               | **Tidak terukur di CI**  | PCOV hanya line coverage; sensitivitas cabang modul kritis menjadi tugas mutation testing (Bundel 4) |
| Push notification (FCM)                                                                        | **Parsial menuju Belum** | `FcmService` 6.12% tanpa `Http::fake` test                                                           |
| Coverage % sebagai gate                                                                        | Ter-cover                | floor ratchet PHP (`scripts/coverage_gate.py`) + Vitest thresholds                                   |

## Antrean penutupan (Bundel 3–4, dari sel "Belum/Parsial" di atas)

1. Exports: test yang mengeksekusi isi workbook nyata termasuk periode kosong.
2. CartService: `getCart` refresh/prune, `updateQuantity`, `removeFromCart`.
3. MembershipService cabang sisanya; FcmService dengan `Http::fake`.
4. Journey negatif OTP salah; journey 2FA bila realistis (selain itu tetap tercatat belum).
5. Unit composable berlogika padat: `useProductForm`, `useAddressForm`, `useRegions`, `useCustomerOrders`, lalu yang terbukti perlu.
6. Mutation testing (Infection) pada `app/Services/Orders` + `app/Services/Rewards` dengan MSI baseline terukur; mutant selamat diperbaiki dengan assertion yang lebih kuat.
