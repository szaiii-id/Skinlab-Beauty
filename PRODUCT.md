# PRODUCT.md — Skinlab Beauty

Konteks produk untuk pekerjaan desain & pengembangan. Target visual ada di `DESIGN.md`.

## Apa produknya

Skin Lab Beauty adalah toko online skincare Indonesia (single-brand experience dengan kurasi multi-brand ±100 produk hasil pulihan dari katalog awal) dengan fitur pendukung:

- **Katalog & belanja**: kategori, brand, pencarian, detail produk dengan varian (volume/shade), harga coret promo.
- **Transaksi**: cart/wishlist (session), checkout dengan alamat bertingkat (provinsi/kota/kecamatan), ongkir Komerce, pembayaran Midtrans (Snap), voucher reward.
- **Purna-beli**: tracking, konfirmasi diterima, pembatalan (dengan dan tanpa persetujuan admin), retur dengan bukti foto, review berpoin.
- **Klinik ringan digital**: skin analysis (kuesioner → tipe kulit & concerns → rekomendasi produk via `suitability_tags`), routine pagi/malam dengan checklist harian + pengingat push, poin yang bisa ditukar voucher, membership.
- **Admin center** `/skinlab-center`: super admin, warehouse (produk/stok/fulfillment), marketing (banner, reward, review, rekomendasi, customer/ban).

## Pengguna

| Persona | Kebutuhan utama | Mode desain |
|---|---|---|
| Pembeli skincare (mobile-first, mayoritas HP) | Temukan produk yang cocok dengan kulitnya, checkout cepat, lacak order | Persuade di katalog/detail, Operate di checkout |
| Pengguna rutin skincare | Checklist harian, pengingat, poin dari kepatuhan | Operate |
| Staff gudang | Fulfillment cepat, label, pickup, stok akurat | Operate |
| Marketing | Kampanye (banner/voucher), moderasi review, rekomendasi ke customer | Operate |
| Super admin | Semua hal di atas + staff & ban approval | Operate |

## Nilai jual yang boleh diklaim (yang benar-benar ada di fitur)

- Rekomendasi berbasis tipe kulit & concerns dari kuesioner, bukan sekadar listing.
- Rutinitas yang bisa dijadwalkan dan diingatkan, dengan poin kepatuhan.
- Poin dari belanja/review/rutinitas yang bisa menjadi voucher.
- Fulfillment dengan resi & label resmi Komerce.

Klaim yang **tidak** boleh dipakai karena tidak terbukti di produk: efektivitas medis, sertifikasi, jumlah customer/produk palsu (halaman About saat ini memakai counter hardcoded — lihat `docs/refactor/03-frontend-modular-desain.md`), dan frasa marketing kosong.

## Arah visual yang disepakati pemilik proyek

**Clinical clean**: putih bersih dengan rose brand yang konsisten di semua permukaan (storefront dan admin), tipografi tegas, kesan klinik dermatologi yang terpercaya dan rapi — bukan pastel generik, bukan gradien ungu template AI. Warna hijau hanya dipakai semantik untuk status sukses. Detail token di `DESIGN.md`.

## Batasan nyata saat ini

- Database asli hilang; katalog pulihan masih placeholder harga/stok (lihat `docs/refactor/06-pemulihan-database.md`).
- Katalog belanja mensyaratkan login + verifikasi email.
- Satu-satunya bahasa UI saat ini campuran Indonesia/Inggris; target copy baru: Bahasa Indonesia yang manusiawi, konsisten (lihat `docs/refactor/05-error-handling.md`).
