# Konteks Pemulihan Database (Fakta Historis)

Dokumen ini wajib dibaca sebelum menyentuh data/`storage/`. Semuanya sudah terjadi; bukan rencana.

## Kronologi

1. Aplikasi dikerjakan di Ubuntu lama oleh pemilik proyek.
2. Saat berpindah komputer, **database MariaDB `skinlab_beauty` lupa di-export**. Ubuntu lama kini sudah tidak ada → dump asli tidak dapat diambil lagi.
3. Yang terbawa ke komputer ini hanya kode dan file upload di `storage/app/public/` (175 file, ±17 MB): 100 thumbnail produk, 71 gambar varian, 1 banner, 1 label pengiriman PDF, 1 bukti retur.
4. Pencarian dump di mesin ini negatif: tidak ada `.sql` Skinlab di home/Downloads (yang ada file proyek lain), tidak ada volume Docker bernama skinlab, dan `database/database.sqlite` di repo berukuran 0 byte (tidak dipakai; `.env` menunjuk MariaDB).
5. Database dibangun ulang: dibuat database `skinlab_beauty` di MySQL Docker yang sedang berjalan (container `smartpass_mysql`, port host 3306) dengan user khusus `skinlab` (username di `.env` diganti dari `root` → `skinlab`; password tidak berubah). Semua migration (`php artisan migrate`) berhasil.

## Hasil pemulihan (terverifikasi)

| Item | Jumlah | Sumber |
|---|---:|---|
| Produk | 100 | File di `storage/app/public/products/*.webp` (langsung di folder products) |
| Varian placeholder | 100 | Dibuat seeder: harga 0, stok 0, volume `-`, SKU `SLB-REC-<hash8>` |
| Brand | 17 | Tebakan kata pertama slug; perbaikan khusus: `grace-glow-`→Grace & Glow, `dalba-`→d'Alba, `skin1004-`→SKIN1004, `cosrx-`→COSRX, `seo-senka-`→Senka, `pigeon-teens-`→Pigeon Teens, `viva-`→Viva Cosmetics |
| Kategori | 13 | Tebakan kata kunci slug (Sunscreen, Serum, Cleanser, Toner, Moisturizer, Body Care, Hair Care, Masker, Makeup, Parfum, Suplemen, Treatment, Lainnya) |
| Gambar varian yatim | 71 | `storage/app/public/products/variants/SLB-*.webp`; SKU terbaca dari nama file, produk induk **tidak tercatat di mana pun** |
| Wilayah | 38 provinsi, 514 kota, 7.285 kecamatan | Seeder Laravolt (tabel `indonesia_provinces/cities/districts`) |
| Admin | 3 akun | `AdminSeeder`: `admin@skinlab.com`, `warehouse@skinlab.com`, `marketing@skinlab.com` (password default seeder — **wajib rotasi**, PR 5) |

Mekanisme nama file (dari `app/Services/ProductService.php`):

- Thumbnail produk: `Str::slug(nama) . '-' . random(10) . '.webp'` → slug nama asli = nama file tanpa segmen random terakhir. Itu sebabnya nama produk bisa dipulihkan.
- Varian: `SKU . '-' . random(6) . '.webp'`, SKU default `SLB-` + 2 digit tahun + 5 char acak. Hanya SKU yang terbaca; tautan ke produk hilang.

Tidak ada file gambar yang byte-identik antara thumbnail dan varian (cek md5 saat pemulihan), jadi pencocokan varian yatim harus visual/manual — daftarnya di `database/recovery/varian-yatim.csv`.

## Artefak pemulihan

| Path | Isi |
|---|---|
| `database/seeders/RecoveredProductSeeder.php` | Import idempoten 100 produk dari `storage/`; sekarang berisi workaround `disableSearchSyncing` (dihapus pada PR 1) |
| `database/exports/skinlab_beauty-recovered-20261215-112645.sql` | Dump database hasil pulihan (1,3 MB, dari MySQL 8.0.46) — baseline rollback |
| `database/recovery/produk-pulihan.csv` | Checklist 100 produk: nama, brand, kategori, file, SKU placeholder, kolom kosong harga/stok/volume asli |
| `database/recovery/varian-yatim.csv` | 71 SKU varian yatim + path file + keterangan pencocokan manual |
| `database/seeders/DatabaseSeeder.php` | Baris `RecoveredProductSeeder` ditambahkan **terkomentari** (sengaja: `UserSeeder` menjalankan 50.000 user dummy bila seeder utama dijalankan) |

## Yang hilang permanen (tidak ada di file gambar)

Harga asli, stok, volume/shade varian, deskripsi produk, `suitability_tags`, data user/customer, order & transaksi, review, banner aktif, reward/voucher, poin, membership, riwayat chat/notifikasi. Jangan mengklaim bisa dipulihkan dari gambar: nama produk hanya terbaca dari slug; sisanya harus diisi ulang admin dari catatan pemilik.

## Aturan untuk refactor ke depan

- `storage/` adalah satu-satunya salinan gambar asli. **Tidak pernah dihapus, dipindah massal, atau di-rename** tanpa backup terverifikasi.
- Setiap export `.sql` baru memakai nama bertimestamp; jangan menimpa dump baseline di atas.
- Mengisi harga/stok/volume dilakukan lewat panel admin atau seeder baru yang eksplisit — bukan dengan mengedit dump secara manual.
- Jumlah 0 produk bisa dibeli (stok 0) adalah kondisi yang disengaja agar tidak ada transaksi dengan harga 0 sebelum data diisi.
