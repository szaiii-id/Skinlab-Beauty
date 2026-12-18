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

Diukur 2026-12-18 dari suite yang sama (PHP: PCOV; frontend: Vitest v8,
lingkup `lib/` + `composables/`). Angka PHP sesudah PR 6 (311 test).

PHP per direktori `app/` (line coverage):

| Direktori           | %      | Catatan                                                     |
| ------------------- | ------ | ----------------------------------------------------------- |
| `app/Services`      | 84.42  | gate floor 83.5                                             |
| `app/Repositories`  | 93.98  | report-only                                                 |
| `app/Observers`     | 100.00 | report-only                                                 |
| `app/Policies`      | 100.00 | report-only                                                 |
| `app/Exports`       | 100.00 | report-only; workbook nyata teruji sejak Bundel 3           |
| `app/Http`          | 38.84  | gate floor 37; controller tipis, logika didorong ke service |
| `app/Models`        | 45.30  | report-only; accessor sebagian ter-cover                    |
| `app/Notifications` | 31.20  | report-only; konten notifikasi sebagian                     |
| TOTAL               | 57.50  | gate floor 56                                               |

Frontend per direktori (line coverage):

| Direktori                  | %     | Catatan                                                                |
| -------------------------- | ----- | ---------------------------------------------------------------------- |
| `resources/js/lib`         | 98.73 | gate per-glob 96                                                       |
| `resources/js/composables` | 26.08 | gate per-glob 24; naik dari 14.74 setelah 4 composable tambahan teruji |
| Global (lib+composables)   | 29.13 | gate 27                                                                |

PHPStan level 6 berjalan sebagai gate regresi terhadap baseline 783 error legacy
(728 entri, `phpstan-baseline.neon`); itu verifikasi statik, bukan pengganti test.
Semua file PHP di `app/` memakai `declare(strict_types=1)`; nilai dari request,
route, dan agregat DB di-cast eksplisit di batas agar tidak memicu `TypeError`.

## 1. Auth & onboarding

| Fitur                                                        | Role  | Jalur                     | Status              | Bukti                                                                                                    |
| ------------------------------------------------------------ | ----- | ------------------------- | ------------------- | -------------------------------------------------------------------------------------------------------- |
| Register + verifikasi OTP 6-digit                            | G→C   | happy                     | Ter-cover           | `e2e/journeys.spec.ts` (Mailpit), `tests/Feature/Auth/RegistrationTest.php`, `EmailVerificationTest.php` |
| Register                                                     | G     | email duplikat / validasi | Ter-cover           | `RegistrationTest.php`                                                                                   |
| Kode OTP salah ditolak, kode benar tetap diterima setelahnya | C     | negatif                   | Ter-cover           | `e2e/journeys.spec.ts` (journey wrong-OTP; pesan "Kode salah", dashboard mental sebelum verifikasi)      |
| Login sukses/gagal                                           | C, SA | happy + kredensial salah  | Ter-cover           | `AuthenticationTest.php`, E2E smoke + authenticated                                                      |
| Rate-limit login (429 setelah 5 gagal)                       | G     | negatif                   | Ter-cover           | `tests/Feature/Auth/RateLimitTest.php`                                                                   |
| Logout, password reset, konfirmasi password, ganti password  | C     | happy + validasi          | Ter-cover           | `PasswordResetTest.php`, `PasswordConfirmationTest.php`, `tests/Feature/Settings/*`                      |
| Profil update                                                | C     | happy + validasi          | Ter-cover           | `ProfileUpdateTest.php`                                                                                  |
| 2FA setup & challenge                                        | C     | happy + tantangan         | Ter-cover (backend) | `TwoFactorAuthenticationTest.php`, `TwoFactorChallengeTest.php`                                          |
| 2FA login end-to-end di browser                              | C     | happy                     | **Belum**           | fixture E2E sengaja tanpa 2FA (`E2ETestSeeder`)                                                          |
| Notifikasi verifikasi terkirim                               | C     | event                     | Ter-cover           | `VerificationNotificationTest.php`                                                                       |

## 2. Catalog, harga & promo

| Fitur                                                  | Role              | Jalur                 | Status    | Bukti                                                                                                         |
| ------------------------------------------------------ | ----------------- | --------------------- | --------- | ------------------------------------------------------------------------------------------------------------- |
| Listing/search katalog                                 | G→C (wajib login) | happy, guest redirect | Ter-cover | `CatalogServicesTest.php`, `e2e/smoke.spec.ts`, journey search                                                |
| Instant search dropdown                                | C                 | happy                 | Ter-cover | `e2e/journeys.spec.ts`                                                                                        |
| Detail produk & varian                                 | C                 | happy                 | Ter-cover | journey catalog, `ProductResourceContractTest.php`                                                            |
| Harga promo / `final_price` tanpa promo aktif (`null`) | C                 | happy + tepi          | Ter-cover | `PromoBannerServiceTest.php`, `QueryBudgetTest.php` (listing card memakai relasi `promoBanners` eager-loaded) |
| Produk sold-out: status & aksi beli nonaktif           | C                 | negatif               | Ter-cover | `e2e/journeys.spec.ts`                                                                                        |
| Kategori/brand (admin CRUD, slug, pencarian admin)     | SA                | happy + hapus         | Ter-cover | `CatalogServicesTest.php` (kategori & brand), unit `useTaxonomyCrud` (debounce, modal, delete confirm/cancel) |

## 3. Cart & Wishlist (session)

| Fitur                                                                                                                         | Role | Jalur                 | Status    | Bukti                                                                  |
| ----------------------------------------------------------------------------------------------------------------------------- | ---- | --------------------- | --------- | ---------------------------------------------------------------------- |
| Add to cart + validasi stok kumulatif                                                                                         | C    | happy + melebihi stok | Ter-cover | `CartServiceTest.php` (16 test)                                        |
| Add varian tidak dikenal                                                                                                      | C    | negatif               | Ter-cover | `CartServiceTest.php`                                                  |
| `getCart` self-healing (prune varian terhapus, clamp jumlah ke stok, harga segar, default qty 1, item stok 0 tetap terdaftar) | C    | tepi                  | Ter-cover | `CartServiceTest.php`                                                  |
| Update quantity (termasuk penolakan di atas stok & no-op) / remove item (termasuk no-op)                                      | C    | happy + negatif       | Ter-cover | `CartServiceTest.php`                                                  |
| Wishlist add/duplicate/missing, remove & count, refresh membersihkan varian terhapus                                          | C    | happy + tepi          | Ter-cover | `RoutineWishlistAddressServicesTest.php`, E2E wishlist→cart            |
| Logika halaman cart (total item terpilih, select-all, guard banned/kosong, payload checkout)                                  | C    | unit                  | Ter-cover | `useCartPage.test.ts`                                                  |
| Helper wishlist (ambang stok, diskon %)                                                                                       | C    | unit                  | Ter-cover | `useWishlistAbout.test.ts`, komponen `WishlistItemDesktopCard.test.ts` |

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

| Fitur                                                                                                                    | Role | Jalur           | Status    | Bukti                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------ | ---- | --------------- | --------- | ---------------------------------------------------------------------------------------- |
| Daftar/detail order milik sendiri                                                                                        | C    | happy           | Ter-cover | `CustomerDashboardServicesTest.php`, E2E                                                 |
| Akses order/tracking milik orang lain ditolak                                                                            | C    | keamanan        | Ter-cover | `PolicyOwnershipTest.php`, `OrderTrackingTest.php`                                       |
| Cancel oleh customer (validasi alasan + stok kembali)                                                                    | C    | happy + negatif | Ter-cover | `FormRequestEndpointsTest.php` (`test_cancel_order_validates_reason_and_restores_stock`) |
| Cancel/approval oleh admin (restore stok, catat pembatalan, tidak bisa cancel order selesai, event ke user)              | SA   | happy + negatif | Ter-cover | `AdminOrderActionsTest.php`                                                              |
| Review hanya untuk order selesai, duplikat ditolak, +10 poin                                                             | C    | negatif + happy | Ter-cover | `ReviewAndReturnTest.php`                                                                |
| Return hanya untuk order selesai, duplikat ditolak, milik orang lain tidak ditemukan                                     | C    | negatif + happy | Ter-cover | `ReviewAndReturnTest.php`                                                                |
| Kartu order customer (render + emit review/return/bayar)                                                                 | C    | komponen        | Ter-cover | `CustomerOrderCard.test.ts`                                                              |
| Logika halaman orders customer (infinite scroll, filter, modal cancel/return/tracking/review, snap, konfirmasi diterima) | C    | unit            | Ter-cover | `useCustomerOrders.test.ts`                                                              |

## 6. Rewards & membership

| Fitur                                                                                                                                   | Role | Jalur                   | Status    | Bukti                                                                                                                                           |
| --------------------------------------------------------------------------------------------------------------------------------------- | ---- | ----------------------- | --------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| Redeem reward, potong poin & stok reward                                                                                                | C    | happy + negatif         | Ter-cover | `RewardRedemptionTest.php` (6 test)                                                                                                             |
| Membership: ambang Silver 1.5jt & Gold 5jt tepat di batas, bonus sekali per naik level, firstOrCreate untuk user tanpa baris membership | C    | happy + batas + regresi | Ter-cover | `MembershipServiceTest.php` (8 test). Menemukan & memperbaiki bug nyata: `withDefault()` membuat `increment()` menyentuh semua baris membership |
| Form reward admin (logika)                                                                                                              | SA   | unit                    | **Belum** | `useRewardForm` tanpa test unit                                                                                                                 |

## 7. Skin analysis & routine

| Fitur                                           | Role | Jalur        | Status    | Bukti                                              |
| ----------------------------------------------- | ---- | ------------ | --------- | -------------------------------------------------- |
| Penentuan tipe kulit (equivalence partitioning) | C    | happy + tepi | Ter-cover | `SkinAnalysisServiceTest.php` (9 test)             |
| concerns skin digabung & dedup                  | C    | tepi         | Ter-cover | `SkinAnalysisServiceTest.php`                      |
| Routine CRUD & relasi wishlist/address          | C    | happy        | Ter-cover | `RoutineWishlistAddressServicesTest.php` (12 test) |

## 8. Alamat, region, geocoding, shipment

| Fitur                                                                                                             | Role    | Jalur | Status                        | Bukti                                                                                        |
| ----------------------------------------------------------------------------------------------------------------- | ------- | ----- | ----------------------------- | -------------------------------------------------------------------------------------------- |
| CRUD alamat + alamat default                                                                                      | C       | happy | Ter-cover                     | `RoutineWishlistAddressServicesTest.php`                                                     |
| Region lookup ter-cache                                                                                           | C       | happy | Ter-cover                     | `RegionGeocodingTrackingServicesTest.php`                                                    |
| Geocoding & tracking pengiriman                                                                                   | C/admin | happy | Ter-cover (parsial eksternal) | `RegionGeocodingTrackingServicesTest.php`, `ShipmentServicesTest.php`; HTTP eksternal difake |
| Cascading provinsi→kota→distrik saat ganti pilihan                                                                | C       | unit  | Ter-cover                     | `useRegions.test.ts`, `useAddressForm.test.ts`                                               |
| Form alamat: validasi, autofill kode pos dari peta + perlindungan edit manual, submit create/update, error server | C       | unit  | Ter-cover                     | `useAddressForm.test.ts` (12 test)                                                           |
| Peta lokasi (map picker)                                                                                          | C       | unit  | **Belum**                     | `useMapPicker` tanpa test unit                                                               |

## 9. Panel admin & matriks role

| Fitur                                                                                                         | Role     | Jalur          | Status              | Bukti                                                                                               |
| ------------------------------------------------------------------------------------------------------------- | -------- | -------------- | ------------------- | --------------------------------------------------------------------------------------------------- |
| Matriks akses area admin per role                                                                             | SA/WH/MK | negatif (403)  | Ter-cover           | `AdminRoleMatrixTest.php`; E2E warehouse ditolak dari banners                                       |
| Login admin & dashboard                                                                                       | SA       | happy          | Ter-cover           | `e2e/authenticated.spec.ts`                                                                         |
| Edit stok produk terlihat di storefront                                                                       | SA→C     | happy          | Ter-cover           | `e2e/journeys.spec.ts`; `ProductStockCacheInvalidationTest`                                         |
| Daftar & aksi order admin (proses, kirim, selesai, cancel approval)                                           | SA/WH    | happy + cabang | Ter-cover           | `AdminOrderListingTest.php`, `AdminOrderActionsTest.php` (12), `AdminOrderRemainingActionsTest.php` |
| Notifikasi admin dari event order                                                                             | SA       | event          | Ter-cover           | `EventDispatchTest.php`, `AdminNotifyEventsTest.php`                                                |
| Banner & slider (marketing)                                                                                   | MK/SA    | happy          | Ter-cover (backend) | `PromoBannerServiceTest.php`, `AdminOpsControllersTest.php`                                         |
| Moderasi review                                                                                               | SA       | happy          | Parsial             | backend ter-cover sebagian; `useAdminReviews` tanpa test unit                                       |
| Customers & ban requests                                                                                      | SA       | happy          | Parsial             | `CustomerService` ter-cover di suite domain; `useAdminCustomers`/`useBanRequests` tanpa test unit   |
| Form produk admin: split volume, tambah/hapus varian (min. 1), gabung volume saat submit, route create/update | SA/WH    | unit           | Ter-cover           | `useProductForm.test.ts`                                                                            |
| Sidebar admin (logika aktif/role)                                                                             | SA       | unit           | **Belum**           | `useAdminSidebar` tanpa test unit                                                                   |

## 10. Reports & exports

| Fitur                                                                                                                                             | Role | Jalur        | Status    | Bukti                                                                             |
| ------------------------------------------------------------------------------------------------------------------------------------------------- | ---- | ------------ | --------- | --------------------------------------------------------------------------------- |
| Endpoint export laporan penjualan: nama file & periode default                                                                                    | SA   | happy        | Ter-cover | `ReportExportTest.php` (`Excel::fake`)                                            |
| Isi workbook nyata: hanya order completed dalam periode, urutan terbaru, kartu ringkasan, agregasi ranking produk, periode kosong, fallback Guest | SA   | happy + tepi | Ter-cover | `ReportExportTest.php` (download nyata dibaca balik); coverage `app/Exports` 100% |

## 11. Frontend: lib, composable, komponen

| Area                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | Status                     | Bukti / catatan                                                                       |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------- | ------------------------------------------------------------------------------------- |
| `lib/format`                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Ter-cover (100% baris)     | `format.test.ts`                                                                      |
| `lib/order-status` (termasuk `paymentStatusLabel`/`paymentStatusClass`)                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Ter-cover                  | `order-status.test.ts`                                                                |
| `lib/design-tokens` (`cssToken`, `withAlpha`, `chartPalette`) | Ter-cover | `design-tokens.test.ts` (batch polish UI) |
| `lib/utils` (`cn`)                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Ter-cover                  | `utils.test.ts` (batch polish UI)                                     |
| Composable teruji: `useCartPage`, `useTaxonomyCrud`, `useSalesChart`, `useAdminOrderSelection`, `useAdminOrderDetailActions`, helper `useWishlistPage`, `useAboutPage`, `useRegions`, `useProductForm`, `useAddressForm`, `useCustomerOrders`, `useNotificationPolling`                                                                                                                                                                                                                         | Ter-cover (sebagian)       | file `*.test.ts` bersebelahan                                                         |
| Composable belum teruji (0%): `useMapPicker`, `useProductDetail`, `useRoutineForm`, `useRewardForm`, `useReturnOrderForm`, `useReviewForm`, `useRegisterForm`, `useTwoFactorAuth`, `useProfileSettings`, `useBannerCampaigns`, `useBanRequests`, `useAdminCustomers`, `useAdminReviews`, `useAdminSidebar`, `useAdminOrderListActions`, `useAdminSkinAnalysisList`, `useSkinAnalysisShow`, `useRoutine`, `useAddress`, `useAppearance`, `useAppNavbar`, `useInitials` | **Belum**                  | dinilai per kompleksitas pada pekerjaan lanjutan; yang berlogika padat diprioritaskan |
| Komponen teruji: `ProductCard`, `PaginationLinks`, `CustomerOrderCard`, `WishlistItemDesktopCard`, `DashboardStats`, `AdminOrderStatusTabs`, `AdminOrderTable`, `Checkout/Payment`                                                                                                                                                                                                                                                                                                                                                                     | Ter-cover (sebagian)       | component test Vitest                                                                 |
| Copy guard: tanpa emoji; tanpa jargon Midtrans/Snap/gateway di permukaan pelanggan | Ter-cover | `lib/copy-guard.test.ts` (PR 2) |
| Komponen lain                                                                                                                                                                                                                                                                                                                                                                                                                                                         | **Belum** (component test) | mayoritas presentasional; journey kritis ditutup E2E                                  |

## 12. E2E & aksesibilitas (16 test E2E)

| Journey                                                                       | Status                              |
| ----------------------------------------------------------------------------- | ----------------------------------- |
| Guest smoke: beranda, redirect login, kredensial salah, halaman 404 manusiawi | Ter-cover (`smoke.spec.ts`)         |
| Customer login → cart → checkout COD → orders; admin login → dashboard        | Ter-cover (`authenticated.spec.ts`) |
| Register → OTP via Mailpit → dashboard                                        | Ter-cover (`journeys.spec.ts`)      |
| OTP salah ditolak, kode benar tetap diterima                                  | Ter-cover (`journeys.spec.ts`)      |
| Catalog search → wishlist → move to cart                                      | Ter-cover                           |
| Sold-out negative path                                                        | Ter-cover                           |
| Admin edit stok → storefront; warehouse 403 marketing                         | Ter-cover                           |
| Axe WCAG beranda & login (critical/serious = 0)                               | Ter-cover (`accessibility.spec.ts`) |
| Admin mobile: drawer navigasi → pesanan (kartu responsif) → dashboard fit 390px | Ter-cover (`admin-mobile.spec.ts`)  |
| Login 2FA, reset password, checkout Midtrans popup                            | **Belum**                           |

## 13. Lintas-cutting

| Area                                                                                                                                                         | Status    | Bukti                                                                                                                     |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------- | ------------------------------------------------------------------------------------------------------------------------- |
| Error handling tanpa kebocoran (SQLSTATE/path/payload tidak ke respons; `X-Request-Id` tampil)                                                               | Ter-cover | `tests/Feature/Errors/ErrorHandlingTest.php`, E2E 404                                                                     |
| Shared Inertia props tidak regresi                                                                                                                           | Ter-cover | `tests/Feature/SharedPropsTest.php`                                                                                       |
| Statistik halaman About dari database (bukan hardcode) | Ter-cover | `tests/Feature/AboutPageTest.php` (batch polish UI) |
| Referensi gambar publik `/images/...` selalu ada di disk | Ter-cover | `tests/Feature/Security/ImageReferenceTest.php` (batch polish UI) |
| Validasi FormRequest di endpoint                                                                                                                             | Ter-cover | `FormRequestEndpointsTest.php`                                                                                            |
| Enum status order & migrasi normalisasi                                                                                                                      | Ter-cover | `tests/Unit/OrderStatusTest.php`, `OrderStatusMigrationTest.php`                                                          |
| Branch coverage (cabang if/else)                                                                                                                             | Parsial   | PCOV hanya line coverage; sensitivitas cabang modul kritis diukur mutation testing                                        |
| Query budget: listing produk/order-list tanpa query per-item, accessor rating memakai statistik eager-loaded, index DB hot listing (products.slug, orders, notifications) | Ter-cover | `tests/Feature/Performance/QueryBudgetTest.php` (4 test)                                                                  |
| Batas `strict_types`: nilai request/route/agregat DB di-cast eksplisit sebelum masuk parameter bertipe | Ter-cover | PHPStan level 6 (`phpstan-baseline.neon` 783 error legacy), `QueryBudgetTest.php`, E2E dashboard/OTP/wishlist move-to-cart |
| Mutation testing Orders+Rewards (Infection)                                                                                                                  | Ter-cover | Baseline 2026-12-16: 492 mutant, MSI & covered-MSI 100%; gate CI pada 98/98 (`infection.json5`), step di workflow `tests` |
| Push notification (FCM): tanpa token, tanpa kredensial, tanpa project, kirim per device, token UNREGISTERED dihapus, error lain & koneksi putus ditelan aman | Ter-cover | `FcmServiceTest.php` (`Http::fake`; seam `protected` untuk getAccessToken/getProjectId)                                   |
| Coverage % sebagai gate                                                                                                                                      | Ter-cover | floor ratchet PHP (`scripts/coverage_gate.py`) + Vitest thresholds                                                        |
| Formulir kontak publik: simpan + email admin, validasi Indonesia, honeypot, throttle 5/jam | Ter-cover | `tests/Feature/ContactMessageTest.php` (PR 2) |
| Inbox kontak admin (hanya super_admin): daftar, buka=tandai dibaca, tandai dibalas, matriks role | Ter-cover | `tests/Feature/Admin/ContactMessagesTest.php` (PR 2) |
| FAQ: Q&A Indonesia dari controller + JSON-LD FAQPage sinkron | Ter-cover | `tests/Feature/FaqPageTest.php` (PR 2) |

## Antrean penutupan tersisa (setelah Bundel 3)

1. Journey E2E login 2FA (backend-nya sudah ter-cover) dan reset password.
2. Unit composable tersisa yang berlogika padat (`useMapPicker`, `useProductDetail`, `useRoutineForm`, `useRewardForm`, `useReturnOrderForm`, `useReviewForm`, `useTwoFactorAuth`), lalu sisanya per kompleksitas; naikkan floor composables setiap kali bertambah.
3. `app/Http` (38.84%), `app/Models` (45.30%), `app/Notifications` (31.20%) tetap report-only di luar floor gate sampai feature test endpoint/accessor/notification-content ditambah atas dasar risiko.
4. ~~Mutation testing (Infection) pada `app/Services/Orders` + `app/Services/Rewards`~~ — selesai (Bundel 4): baseline MSI 100% (492 mutant), gate 98/98 di CI. Kandidat lanjutan: perluas scope ke Catalog pricing bila diinginkan.
