<div align="center">

# SkinLab Beauty

**E-commerce skincare full-stack dengan panel admin multi-role, konsultasi kulit digital, dan fondasi quality engineering yang ketat.**

Laravel 12 · Inertia 2 · Vue 3.5 · Tailwind CSS 4 · MySQL 8 · Redis

[![Laravel 12](https://img.shields.io/badge/Laravel-12-E11D48?logo=laravel&logoColor=white)](https://laravel.com)
[![Vue 3.5](https://img.shields.io/badge/Vue-3.5-4FC08D?logo=vuedotjs&logoColor=white)](https://vuejs.org)
[![Inertia 2](https://img.shields.io/badge/Inertia-2-6259FA?logo=inertia&logoColor=white)](https://inertiajs.com)
[![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-38BDF8?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://php.net)
[![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)

![Tests PHP](https://img.shields.io/badge/tests-311%20passing-brightgreen)
![Vitest](https://img.shields.io/badge/vitest-171%20passing-brightgreen)
![E2E](https://img.shields.io/badge/playwright-16%20journeys-brightgreen)
![Mutation](https://img.shields.io/badge/Infection%20MSI-100%25%20(gate%2098)-brightgreen)

<img src="docs/screenshots/demo.gif" alt="Demo SkinLab Beauty — storefront, checkout, dan panel admin" width="880" />

*Demo alur: beranda tamu → katalog → detail produk → checkout → dashboard → rutinitas skincare → panel admin*

</div>

---

## Tentang Proyek

SkinLab Beauty adalah toko online skincare dengan alur berbeda dari e-commerce pada umumnya: **katalog, keranjang, dan checkout tidak bisa diakses tamu** — pengunjung wajib mendaftar dan memverifikasi email (OTP) sebelum bisa berbelanja.

Di dalam aplikasi terdapat dua sisi utama:

- **Sisi pelanggan** — katalog produk multi-brand & varian, keranjang + wishlist, checkout dengan pembayaran online (Midtrans Snap) maupun COD, pelacakan order, review berpoin, sistem reward & membership, serta layanan klinik ringan digital: **analisis kulit** (kuesioner → tipe & keluhan → rekomendasi produk) dan **rutinitas skincare pagi/malam** dengan checklist harian.
- **Sisi admin** (`/skinlab-center`) — panel terpisah dengan tiga peran (`super_admin` · `warehouse` · `marketing`), matriks akses per fitur, manajemen order/retur/stok (termasuk stock opname), banner promo, laporan terpusat dengan preview cetak & ekspor Excel, sampai inbox pesan kontak.

Proyek ini dibangun ulang dari nol setelah database asli hilang permanen — katalog dipulihkan dari gambar produk yang tersisa, dengan fondasi pengujian dan alur kerja profesional sebagai fokus utama. Detail di [docs/refactor/06-pemulihan-database.md](docs/refactor/06-pemulihan-database.md).

### Alur belanja dalam satu gambar

```mermaid
flowchart LR
    A[Tamu] -->|Daftar + OTP via email| B[Customer terverifikasi]
    B --> C[Katalog & Wishlist]
    C --> D[Keranjang]
    D --> E[Checkout<br/>alamat 3-tingkat + ongkir Komerce]
    E --> F{Metode bayar}
    F -->|Midtrans Snap| G[Webhook<br/>anti double-processing]
    F -->|COD| H[Order pending]
    G --> I[Order diproses<br/>stok dipotong saat order dibuat]
    H --> I
    I --> J[Tracking → diterima]
    J --> K[Review berpoin · Reward · Membership]
```

## Cuplikan Antarmuka

### Desktop

| Beranda (tamu) | Katalog |
|:---:|:---:|
| ![Beranda](docs/screenshots/desktop-guest-home.jpg) | ![Katalog](docs/screenshots/desktop-cust-catalog.jpg) |

| Detail Produk | Checkout |
|:---:|:---:|
| ![Detail Produk](docs/screenshots/desktop-cust-product-detail.jpg) | ![Checkout](docs/screenshots/desktop-cust-checkout.jpg) |

| Dashboard Pelanggan | Rutinitas Skincare |
|:---:|:---:|
| ![Dashboard](docs/screenshots/desktop-cust-dashboard.jpg) | ![Rutinitas](docs/screenshots/desktop-cust-routine.jpg) |

| Analisis Kulit | Panel Admin — Dashboard |
|:---:|:---:|
| ![Analisis Kulit](docs/screenshots/desktop-cust-skin-analysis.jpg) | ![Admin](docs/screenshots/desktop-admin-dashboard.jpg) |

| Admin — Pesanan | Admin — Laporan |
|:---:|:---:|
| ![Admin Pesanan](docs/screenshots/desktop-admin-orders.jpg) | ![Admin Laporan](docs/screenshots/desktop-admin-reports.jpg) |

### Mobile

Setiap permukaan dirender ulang untuk layar kecil — bottom navigation, bar aksi sticky di atas navbar, dan tabel admin berubah menjadi kartu.

| Katalog | Detail Produk | Dashboard |
|:---:|:---:|:---:|
| ![Katalog Mobile](docs/screenshots/mobile-cust-catalog.jpg) | ![Produk Mobile](docs/screenshots/mobile-cust-product-detail.jpg) | ![Dashboard Mobile](docs/screenshots/mobile-cust-dashboard.jpg) |

| Rutinitas | Admin Mobile | Detail Analisis |
|:---:|:---:|:---:|
| ![Rutinitas Mobile](docs/screenshots/mobile-cust-routine.jpg) | ![Admin Mobile](docs/screenshots/mobile-admin-dashboard.jpg) | ![Analisis Mobile](docs/screenshots/mobile-admin-skin-analysis-show.jpg) |

## Fitur Utama

| Fitur | Ringkasan |
|---|---|
| Katalog & keranjang | Produk + varian (SKU, stok, volume), wishlist, review produk. Keranjang & wishlist tersimpan di session. |
| Checkout & pembayaran | Midtrans Snap dengan webhook anti double-processing, plus opsi COD dengan instruksi pembayaran. |
| Pengiriman | Integrasi Komerce untuk cek ongkir; alamat 3-tingkat (provinsi/kota/kecamatan) dengan map picker & reverse geocoding. |
| Klinik digital | Analisis kulit (kuesioner → tipe & concerns → rekomendasi via suitability tags), rutinitas pagi/malam dengan checklist & pengingat push. |
| Reward & loyalty | Poin, redeem voucher, membership, hadiah voucher dari admin. |
| Panel admin | Matriks 3 peran, order/retur/stok/stock-opname, banner, laporan multi-tab dengan preview cetak + ekspor Excel, inbox pesan kontak. |
| Notifikasi | Push FCM, antrean Redis, pembersuhan harian terjadwal. |
| Keamanan | Verifikasi email OTP (Fortify), guard admin terpisah, role middleware, rate limiting + honeypot form kontak, pesan error generik (detail hanya ke log). |

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 12, Fortify, Sanctum, Wayfinder, Ziggy, Laravolt Indonesia |
| Frontend | Vue 3.5, Inertia 2, Tailwind CSS 4, shadcn-vue, TypeScript strict (0 error `vue-tsc`) |
| Database & infra | MySQL 8, Redis (session/cache/queue), Laravel Sail (Docker), Mailpit |
| Integrasi | Midtrans (pembayaran), Komerce (ongkir), FCM (push) |
| Kualitas | PHPUnit, Infection, Larastan, Pint, Vitest, Playwright, ESLint, Prettier |

## Quality Engineering

Pengujian mengikuti piramida empat tingkat (unit → component → integration → E2E), dan semuanya menjadi **gate CI yang tidak bisa diturunkan**:

- **311 test PHP / 1.250 assertion** — domain checkout/pembayaran/stok, reward, cart, review/return, matriks peran admin, regresi keamanan (error handling, ownership, shared props), dan anggaran query N+1.
- **Coverage ratchet** — baseline line coverage 57,50% (Services 84,42%) dipagari `scripts/coverage_gate.py`: angka hanya boleh naik.
- **Mutation testing** — Infection pada modul Orders + Rewards: 492 mutant dibunuh, MSI 100% (gate minimal 98).
- **Larastan level 6** dengan baseline legacy yang hanya boleh menyusut (ratchet).
- **171 test Vitest** — unit `lib/*`, composables, dan komponen.
- **16 journey Playwright** — smoke tamu, checkout COD end-to-end, register + verifikasi OTP via Mailpit, jalur negatif stok habis, scan aksesibilitas axe WCAG, dan responsivitas admin 390px.
- **CI GitHub Actions** — `tests` (PHP/MySQL), `lint` (Pint, Prettier, ESLint, Vitest, build), `e2e` (Playwright + MySQL + Redis + Mailpit).

## Instalasi

### Persyaratan

- PHP 8.2+, Composer, Node.js, Docker (MySQL 8, Redis, Mailpit via Sail)

### Cara cepat

```bash
composer run setup        # deps + .env + key + migrate + build frontend
vendor/bin/sail up -d      # hidupkan MySQL, Redis, Mailpit, queue, scheduler
vendor/bin/sail npm run build
```

Mode pengembangan (artisan serve + queue + pail + Vite dalam satu perintah):

```bash
composer run dev
```

Host database memakai port `3307` (`FORWARD_DB_PORT`) agar tidak bentrok dengan MySQL lokal lain. Seed demo: `e2e-customer@example.test` / `password`, admin `admin@skinlab.com` (password dari `ADMIN_SEED_PASSWORD`).

### Perintah penting

| Perintah | Fungsi |
|---|---|
| `composer run test` | Seluruh test PHP (skema MySQL `testing` via Sail) |
| `npm run test:unit` | Vitest — unit & komponen |
| `npm run test:e2e` | 16 journey Playwright (stack + build dulu) |
| `npm run typecheck` | `vue-tsc --noEmit` — wajib 0 error |
| `vendor/bin/pint --test` | Cek gaya PHP (read-only) |

## Arsitektur

```
Controller -> FormRequest -> Service -> Repository (katalog) -> Model
```

- **Service dikelompokkan per fitur** di `app/Services/`: `Orders/`, `Catalog/`, `Rewards/`, `Skin/`, `Customers/`, `Addresses/`; layanan integrasi vendor (Payment, Shipping, Komerce, FCM) di level atas.
- **Frontend dikelompokkan per fitur** di `resources/js/components/` (`orders/`, `catalog/`, `rewards/`, `skin/`, `addresses/`, `admin/`), komponen bersama di `ui/` (shadcn-vue).
- **Rute frontend digenerate otomatis** oleh Wayfinder; tipe TypeScript bersama di `resources/js/lib/*-types.ts`.
- **Props Inertia bersama** di `app/Http/Middleware/HandleInertiaRequests.php`.
- Peta lengkap: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Catatan Teknis yang Menarik

- Stok dipotong **saat order dibuat**, bukan saat pembayaran; kegagalan/kedaluwarsa pembayaran memulihkan stok via `OrderService::processPaymentFailure`.
- Webhook Midtrans CSRF-exempt dengan guard double-processing (`payment_status === 'paid'`).
- Status order berupa PHP enum (`App\Enums\OrderStatus`) — kode membandingkan enum case, bukan string.
- Error handling kontrak: hanya pesan `DomainException` yang user-safe ditampilkan; sisanya generik + `X-Request-Id`, copy dari `lang/id/errors.php`.
- `storage/` adalah satu-satunya salinan gambar produk asli — tidak boleh dihapus.

## Dokumentasi Lainnya

- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — alur aplikasi user, admin, dan integrasi eksternal.
- [docs/refactor/](docs/refactor/README.md) — peta rencana refactor, keputusan desain, matriks cakupan test, audit UI/UX.
- [PRODUCT.md](PRODUCT.md) · [DESIGN.md](DESIGN.md) — konteks produk & kontrak visual.
- [AGENTS.md](AGENTS.md) — panduan setup dan aturan kerja proyek.

## Lisensi

Dirilis dengan lisensi **MIT** (sesuai `composer.json`).

---

<div align="center">

**SkinLab Beauty** — dibangun dengan disiplin: setiap fitur diuji, setiap regresi dipagari.

</div>
