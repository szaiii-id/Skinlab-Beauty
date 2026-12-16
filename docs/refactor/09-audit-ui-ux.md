# Audit UI/UX Berbasis Bukti

> Tanggal audit: 2026-12-16 · Lingkup: seluruh permukaan (guest, customer, admin),
> desktop 1440×900 dan mobile 390×844.
> Dokumen ini mencatat **temuan yang benar-benar dieksekusi alat**, bukan opini.
> Rencana perbaikannya ada di `10-perbaikan-ui-ux.md`; aturan bahasa ada di
> `11-panduan-bahasa-ui.md`.

## 1. Metodologi

| Alat | Konfigurasi | Yang diukur |
|---|---|---|
| Playwright 1.66 + Chromium | viewport 1440×900 dan 390×844, login sekali per sesi | render halaman, `documentElement.scrollWidth`, elemen yang melewati viewport, tabel yang `scrollWidth > width`, 404 aset, error konsol, request 4xx |
| `@axe-core/playwright` | tag `wcag2a`, `wcag2aa`, `wcag21aa`, `wcag22aa` | pelanggaran kontras, label form, nama aksesibel |
| `impeccable detect` | `resources/js/pages|components|layouts` | anti-pattern visual (palet AI, font overused, easing bounce, gradient teks) |
| Screenshot | 536 berkas (desktop + mobile + contact sheet) | verifikasi visual manual; `screenshots/` di-gitignore |
| Pembacaan kode | `rg` pada seluruh `resources/js`, `app`, `lang` | sumber penyebab, bukan gejala |

Halaman yang dipindai (37 rute × 2 viewport):

- Guest: `/`, `/about`, `/contact`, `/faq`, `/terms-of-service`, `/privacy-policy`.
- Customer: `/dashboard`, `/catalog`, `/search?q=serum`, `/orders`, `/my-routine`,
  `/skin-analysis`, `/rewards`, `/wishlist`, `/cart`, `/settings/profile`,
  `/settings/addresses`, `/settings/password`, `/settings/appearance`,
  `/checkout/payment/145` (COD), `/checkout/payment/146` (online).
- Admin: `/skinlab-center/dashboard`, `products`, `products/create`, `categories`,
  `brands`, `orders`, `orders/{id}`, `customers`, `banners`, `rewards`, `reviews`,
  `returns`, `reports`, `stock-opname`, `skin-analysis`, `ban-requests`, `staff`.

Fixture: `e2e-customer@example.test`, `e2e-admin@example.test`,
`e2e-warehouse@example.test` (password `password`). Data demo: order 145 (COD,
belum bayar, tanpa token), order 146 (online, belum bayar, punya `snap_token`).

## 2. Angka ringkas

| Metrik | Hasil | Arti |
|---|---|---|
| Halaman dengan horizontal overflow | **0 / 74** | masalahnya bukan layout halaman pecah, tapi komponen di dalamnya |
| URL gambar 404 | **6** | `/images/about-hero.jpg`, `about-1..4.jpg`, `placeholder.png` |
| `placeholder.png` direferensikan | 8 tempat | Searchbar, ReviewFormFields, AdminReviewsList, SkinAnalysisRecommendationCard |
| Emoji di UI/log | **29** pada 18 berkas | dilarang `AGENTS.md` |
| `backdrop-blur` / `bg-clip-text` | **55 berkas** | glassmorphism & gradient teks (anti-pattern) |
| Warna dekoratif non-brand | **±448 pemakaian** (blue 142, orange 101, yellow 31, purple 28, indigo 28, violet 26, sky 9, teal 3, cyan 2) | melanggar peran warna (brand + semantik saja) |
| Dua skala netral | `gray-*` 2.034 vs `slate-*` 574 | admin dan toko memakai netral berbeda |
| Radius "lonjong" | 41 (`rounded-[2rem]`/`rounded-3xl`) di admin | bentuk tidak konsisten dengan token `--radius-card` |
| Pelanggaran axe (serius/kritis) | 7 temuan pada 5 halaman | lihat §5 |

## 3. Sepuluh keluhan pengguna dan buktinya

| # | Keluhan | Bukti | Dampak |
|---|---|---|---|
| 1 | Copy teknis "Midtrans" | `Checkout/Payment.vue:71,89,108,121,124,148,156` — "gateway Midtrans", "virtual account", "e-wallet", "Token pembayaran", "Midtrans Snap", error Swal "Payment failed or cancelled.", header `· 0 item` | pelanggan awam tidak paham langkah berikutnya |
| 2 | Widget dashboard terpotong | `DashboardStats.vue:24-27` — carousel `min-w-[85%]` + `gap-4` di 390px; kartu ke-3 selalu terpotong; palette biru/hijau/ungu; progress bar gradient + glow; copy Inggris | informasi tidak terbaca di mobile |
| 3 | Layout nama/email pelanggan | `AdminCustomersTable.vue` — badge ACTIVE/BANNED inline di samping nama **dan** kolom Status (duplikat); email `truncate` tanpa `min-w-0`/lebar maksimum sehingga meluber | baris tabel sulit dipindai, data bertabrakan |
| 4 | Filter admin terpotong | `AdminOrderStatusTabs.vue` — 8 tab `flex flex-wrap` menjadi 5 baris di mobile; `Admin/Orders/Index.vue` input search memakai `border-2 border-brand-600` permanen | filter mendominasi layar; input terlihat seperti state error |
| 5 | Tabel pesanan admin terpotong | `AdminOrderTable.vue` — tidak memakai `.responsive-table`; hanya 2 kolom terlihat; ID pesanan pecah per karakter; pagination keluar layar; emoji 🚚⚠️✓📅; status biru/ungu | admin tidak bisa memproses pesanan dari HP |
| 6 | Sidebar menyisakan ruang kosong | `AdminSidebar.vue:10` — `sticky top-0 h-screen` di dalam `min-h-screen flex`; `md:flex` + tidak ada trigger di `AdminHeader.vue` | void abu-abu di bawah sidebar; admin tidak punya navigasi mobile sama sekali |
| 7 | Layout dashboard admin | `Admin/Dashboard.vue` — KPI hanya 8/12 kolom, right rail berhenti lebih pendek; kartu "Global Rating" navy; 41 radius 2rem; `slate` vs `gray` | kesan "belum selesai", ruang kanan kosong |
| 8 | Laporan | `SalesReportSection.vue` — SVG `viewBox="0 0 500 150"` di wadah `h-64 flex-1 items-end` sehingga terjadi letterbox; angka indigo; tombol cetak dark-slate; volume `-`; `scale-[1.02]` pada tab aktif | grafik menempel bawah dengan ruang kosong besar; angka sulit dipindai |
| 9 | Tipografi | hanya Instrument Sans; tidak ada `tabular-nums` untuk rupiah; heading admin `uppercase` + `tracking-tighter`; skala huruf tidak konsisten | terasa seperti template, nominal sulit dibandingkan |
| 10 | Bahasa campur | FAQ/Syarat/Privasi 100% Inggris; About & Contact Inggris; admin campur; locale aplikasi `id` | kontras dengan janji produk dan SEO |

## 4. Temuan tambahan (blocker rilis)

| Kode | Temuan | Bukti | Risiko |
|---|---|---|---|
| F1 | Foto About & placeholder tidak ada | `public/images/` hanya berisi `logo.png`; referensi `/images/about-hero.jpg`, `about-1..4.jpg`, `placeholder.png` | 6 request 404, gambar rusak di halaman publik dan fallback produk |
| F2 | Form kontak fiktif | `Contact.vue:19` — `alert('Message sent (simulation)!')` | pelanggan mengira pesan terkirim; reputasi |
| F3 | Snap sandbox hardcode | `Dashboard.vue:78` — `https://app.sandbox.midtrans.com/snap/snap.js`, `onError: () => alert('Pembayaran Gagal')` | produksi memakai sandbox; error tanpa panduan |
| F4 | Polling notifikasi untuk guest | `GET /notifications` → 401 di setiap kunjungan publik | noise konsol, request sia-sia |
| F5 | Statistik About fabrikasi | `useAboutPage.ts:16-19` — 150 produk, 10.000 pelanggan, 2 tahun (hardcode) | klaim tidak dapat diverifikasi |
| F6 | Role mentah di UI | `AdminHeader.vue:68` menampilkan `super_admin` | istilah internal bocor ke UI |
| F7 | Tidak ada navigasi admin mobile | `AdminLayout.vue` + `AdminSidebar.vue:10` (`md:flex`, tanpa drawer) | admin tidak bisa bekerja dari HP |
| F8 | Data tabel duplikatif | badge status inline + kolom Status pada tabel pelanggan | beban kognitif |

Catatan diagnosis: pesan CSP `script-src ... snap-assets.sandbox.midtrans.com`
di konsol berasal dari **iframe Midtrans**, bukan dari aplikasi ini. Aplikasi tidak
memasang header CSP (`curl -sI` tidak menemukan `Content-Security-Policy`, dan
tidak ada `script-src` di repo). Jangan mengejar pesan itu sebagai bug aplikasi.

## 5. Aksesibilitas (axe, WCAG 2.2 AA)

| Halaman | Aturan | Dampak | Detail |
|---|---|---|---|
| `/register` | `color-contrast` | serius | 4.48:1 — `#e11d48` pada `#fff8f8`, 12px (`.leading-snug`) |
| `/about` | `color-contrast` | serius | 4.2:1 — `#e22750` pada `#fff4f5`, 16px |
| `/dashboard` | `color-contrast` | serius | 3.67:1 — `#f43f5e` pada putih, 12px (16 node) |
| `/settings/profile` | `color-contrast` | serius | 3.8:1 — `#ec3039` pada `#fef2f2`, 14px |
| `/settings/profile` | `label` | **kritis** | kontrol `.cursor-not-allowed` tanpa `<label>`, `aria-label`, maupun teks |
| `/checkout/payment/146` | `color-contrast` | serius | 4.4:1 — teks header pada brand |

Target: 0 pelanggaran serius/kritis pada halaman yang disentuh PR.

## 6. Cara mereproduksi

```bash
# 1. Stack lokal
vendor/bin/sail up -d
npm run build

# 2. Audit layout + 404 + konsol (tanpa menyimpan berkas di repo)
node - <<'JS'
const { chromium } = require('playwright');
// ... skrip pemindaian viewport 1440x900 dan 390x844
// lihat riwayat sesi 2026-12-16; output: daftar elemen melewati viewport,
// tabel scrollWidth > width, gambar 4xx, error konsol
JS

# 3. Axe
node - <<'JS'
const { chromium } = require('playwright');
const AxeBuilder = require('@axe-core/playwright').default;
// login fixture lalu new AxeBuilder({ page })
//   .withTags(['wcag2a','wcag2aa','wcag21aa','wcag22aa']).analyze()
JS

# 4. Detektor anti-pattern
/home/z-code/.agents/skills/impeccable/scripts/impeccable detect resources/js/pages resources/js/components resources/js/layouts --json
```

Hasil mentah audit sesi ini tidak di-commit (berisi URL lokal dan data demo).
Angka di dokumen ini adalah ringkasan yang dapat diuji ulang dengan perintah di atas.

## 7. Batasan audit

- Tidak ada wawancara pengguna atau data analitik produksi; keputusan UX memakai
  bukti render, axe, dan heuristic review — bukan persona karangan.
- Data yang dipakai adalah data demo (`E2ETestSeeder` + order 145/146), sehingga
  panjang teks nyata (nama/email) bisa lebih ekstrem; perbaikan truncation tetap
  diuji dengan string panjang.
- Audit dijalankan pada build `develop` `7370aae` sebelum branch perbaikan.
