# Piramida Pengujian (Unit, Component, Integration, E2E)

> **Status implementasi (PR 1–6):** fondasi terpasang — integration test PHP/MySQL
> (147 test lulus, termasuk regresi error-handling, kepemilikan tracking, shared
> props, dan suite domain uang: checkout/rollback/cap diskon, transisi & idempotensi
> pembayaran, reward, cart session, review/return, matriks role admin, kontrak
> ProductResource), unit test Vitest untuk `lib/format.ts` & `lib/order-status.ts`, component
> test Vue Test Utils untuk `ProductCard`, dan E2E smoke Playwright untuk alur
> guest (beranda, gerbang login katalog, login gagal, halaman 404) yang berjalan
> lokal dan di workflow `e2e`. Yang belum tersisa: E2E terautentikasi (journey checkout/admin, perlu fixture
> pengguna terverifikasi), concurrency checkout paralel nyata, test HTTP webhook
> Midtrans dengan signature asli, dan axe/WCAG otomatis. Bagian "baseline" di
> bawah adalah potret awal sebelum refactor, dipertahankan sebagai konteks.

Ketentuan proyek: 4 tingkat piramida, backend (PHP/Laravel) dan frontend (**Vue**, bukan Svelte — padanan `.svelte`→`.vue`, `.svelte.ts`→`composables/*.ts`). Performance/load/stress **di luar piramida**: non-fungsional, dijalankan akhir di staging, bukan pekerjaan harian.

## Kondisi sekarang (baseline)

- Backend: PHPUnit 11, `tests/Unit` hanya `ExampleTest`; `tests/Feature` 12 file — semuanya auth/settings/dashboard. **Tidak ada** test untuk domain order/checkout/review/return/skin/routine/admin.
- `phpunit.xml`: SQLite `:memory:`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `SESSION_DRIVER=array`. Culprit: query MySQL-only (`DATE_FORMAT`, `HOUR`, `FIELD`, `whereJsonContains` di `ProductService`, `DashboardService`, `HandleInertiaRequests`, `Admin\DashboardController`) bisa lolos di SQLite test tapi gagal/diragukan di MySQL nyata, atau sebaliknya. Integration test kritis wajib jalan di MySQL (Docker PR 1).
- Factory baru ada untuk Product, ProductVariant, User. Domain lain perlu factory baru (Order, OrderItem, UserAddress, Review, PromoBanner, Reward/UserReward, OrderReturn, SkinProfile, Routine).
- Frontend: **belum ada** Vitest/Vue Test Utils/Playwright terpasang di `package.json`. `npm run lint` memakai `--fix` (mode tulis), tidak ada `vue-tsc`.
- Hasil terakhir: 33 test gagal karena Elasticsearch mati (lingkungan, bukan regresi). Setelah PR 1 (Elastic dicabut) baseline diukur ulang sebelum menambah test baru.

## Tingkat 1 — Unit test (logika murni, tanpa DB/DOM)

Backend (`tests/Unit`, PHPUnit murni):

- **BVA**: kalkulasi diskon voucher mentok subtotal (`OrderService`: `min(discount, subtotal)`), diskon persen 0%/100%, jumlah routine per hari, poin reward tidak negatif.
- **Equivalence partitioning**: validasi input fungsi murni (diskon fixed vs percent; tipe kulit dari jawaban kuesioner `SkinAnalysisService::determineSkinType`).
- **Edge/corner**: array kosong, `null` concerns, wishlist/cart kosong, harga 0 (data pulihan), qty melebihi stok.
- **Happy/negative path fungsi**: exception dengan pesan domain yang benar (setelah `05-error-handling.md`: pesan aman, bukan pesan DB).

Frontend (`resources/js/lib/*.ts`, `composables/*.ts` — Vitest, environment `node`):

- `lib/format.ts`: `formatRupiah(0)`, `1.500.000`, nilai negatif, `null/undefined` yang diizinkan tipe.
- `lib/order-status.ts`: setiap status punya label+ikon+token; status tak dikenal jatuh ke fallback yang disengaja (bukan `undefined`).
- Komputasi client-side checkout (subtotal, ongkir, total) bila diekstrak ke `.ts` murni — ekstrak dulu dari `.vue` agar bisa diunit-test (PR 3).

## Tingkat 2 — Component test (UI terisolasi)

Tool: Vitest + `@vue/test-utils` + `jsdom`/`happy-dom`; mock Inertia router/props, axios, dan global state. Satu komponen, tanpa server Laravel.

- **Props & rendering**: `ProductCard` tampilkan harga coret hanya bila `final_price` ada; `OrderStatusBadge` untuk semua status; empty state wishlist/cart.
- **Interaksi**: klik tambah cart memanggil handler dengan `variantId`+qty benar; submit form invalid tidak memanggil `router.post`; toggle routine memancarkan event.
- **Reactivity**: ubah props `items` → DOM checkout berubah; checklist routine ter-toggle visual sebelum respons server (optimistic state yang disengaja).
- **A11y komponen**: tombol icon-only punya `aria-label`; input punya `<label>`; fokus terlihat. (Bagian dari WCAG, lihat bawah.)

## Tingkat 3 — Integration test (API, DB, service, security)

Backend Feature test (PHPUnit, DB MySQL Docker untuk yang menyentuh SQL/MySQL; SQLite hanya untuk yang terbukti portabel):

- **Contract/API schema**: respons JSON tidak berubah diam-diam — snapshot/assert struktur `ProductResource`, `AdminProductResource`, tracking, instant search.
- **Security & authorization**: regresi IDOR (PR 2): user B tidak bisa tracking order A; Policy address/review/return; admin role matrix (`super_admin|warehouse|marketing`); percobaan injeksi pada parameter search/report (termasuk `range` dashboard yang sudah allowlist — kunci perilakunya dengan test).
- **Concurrency**: dua checkout bersamaan pada stok terakhir — satu sukses, satu `OutOfStock`, stok tidak negatif. (Mengandalkan `lockForUpdate` yang sudah ada di `OrderService`.)
- **Idempotency**: webhook Midtrans dikirim dua kali → poin & stok hanya berubah sekali; callback berstatus sama tidak menggandakan.
- **Data integrity & state transition**: `pending→processing` saat lunas; gagal bayar → `cancelled` + stok pulih; cancel order `processing` masuk `cancellation_requested`, bukan langsung hilang.
- **Rate limiting**: login Fortify 5/menit, admin login throttle, endpoint publik (setelah fix) — assert 429 setelah batas.
- **Error handling & rollback**: kegagalan di tengah `createOrder` (mis. varian kedua out-of-stock) me-rollback order pertama dan stoknya; UI menerima pesan manusiawi, bukan bocoran (detail `05-error-handling.md`).
- **Error response contract**: 422 per-field, 419, 403, 404 sesuai katalog `lang/id/errors.php`.

## Tingkat 4 — E2E (browser, pengguna akhir)

Tool: Playwright (`@playwright/test`), Chromium dulu; Firefox/WebKit setelah stabil. Tanpa `waitForTimeout` — web-first assertions, selector berbasis role/label teks.

Journey kritis (maksimum 5 dulu, sesuai prinsip e2e-bermanfaat):

1. Register → verifikasi email (mailpit) → login → dashboard tampil.
2. Katalog → cari "azarine" → detail produk → wishlist → cart.
3. **Checkout happy path** (prasyarat: 1 produk isi harga/stok nyata): alamat → ongkir (Komerce sandbox/mock HTTP) → order → Midtrans di-mock/dihentikan di Snap popup (jangan bawa ke halaman pembayaran asli) → status order tampil.
4. **Negative path UI**: checkout stok habis menampilkan error manusiawi dari katalog `lang/id/errors.php` (422 ditampilkan sebagai teks field, bukan toast mentah).
5. Admin: login `/skinlab-center` → ubah stok/harga satu produk → user melihat perubahan; admin role warehouse tidak bisa membuka area marketing (403 manusiawi).

Register E2E: `storageState` sekali login untuk customer dan sekali untuk admin; data test dari factory/seeder khusus testing, DB disposable, kredensial lewat env (`.env.e2e` ter-gitignore), tidak ada data produksi.

## Lintas tingkat: WCAG 2.2, OWASP, a11y

- **WCAG/a11y (E2E + component)**: axe-core via Playwright (`@axe-core/playwright`) pada halaman utama; target WCAG 2.2 AA — kontras, target 44px, keyboard-only checkout, focus visible, label form, status tidak hanya warna. Automated hanya ±30–50% isu; tambah cek keyboard manual sebagai checklist PR 4.
- **Layout & persepsi visual (PR 4, skill `impeccable` `layout`)**: screenshot Playwright 360/768/1440px + ultra-lebar + phone landscape dinilai dengan layout assessment — squint test menunjukkan fokus utama→sekunder→kelompok berurutan, grouping proximity jelas, ritme spacing disengaja (basis 4px), tidak ada halaman/kartu lonjong (gambar `aspect-ratio` tetap, nama panjang terpotong, hero tidak menghabiskan viewport), urutan DOM/fokus/visual tetap sama. Mechanical scan `impeccable detect --json --scope layout` dilaporkan terpisah dari penilaian hierarki. Kriteria lengkap di `../../DESIGN.md`.
- **OWASP (integration + review)**: input tidak dipercaya di semua endpoint tulis (FormRequest PR 2); upload gambar divalidasi tipe/ukuran (produk `max:2048`, review/return setara); output di-escape (perhatian `v-html` untuk pagination label — label dari server tepercaya, tetap diaudit; `PrivacyPolicy/TermsOfService` `v-html="point.details"` harus data statis/disanitasi); header keamanan di PR 5.
- **Error handling sebagai permukaan keamanan**: lihat `05-error-handling.md` — pesan generik, detail hanya di log.

## Aturan main

- Test baru ditulis bersama perubahan kode (PR 2 security selalu dengan test regresi).
- Satu test gagal karena lingkungan (Elastic/Redis mati) tidak boleh dibiarkan merah permanen — PR 1 memperbaikinya di akar.
- Dilarang `sleep`/`waitForTimeout` di E2E; dilarang kredensial asli di spec; dilarang menunjuk staging/production dari test.
- CI menjalankan: pint `--test` → format:check → lint:check → `vue-tsc` → PHPStan → `npm run build` → unit+integration → E2E (job terpisah, artefact report diunggah saat gagal).

## Di luar piramida (pelengkap, bukan pengganti)

Performance/load/stress di staging yang menyerupai production setelah PR 6: waktu halaman katalog/checkout, agregasi dashboard/report, dan webhook burst. Hasilnya menjadi issue terpisah, bukan kriteria merge harian.
