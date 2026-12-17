# Panduan Bahasa Antarmuka

> Aturan copy untuk seluruh permukaan yang dilihat pengguna: toko, dashboard
> pelanggan, panel admin, email/notifikasi, dan pesan validasi.
> Tujuan: satu nada, satu istilah, tanpa jargon internal. Rujukan temuan:
> `09-audit-ui-ux.md`; rencana eksekusi: `10-perbaikan-ui-ux.md`.

## 1. Prinsip nada

1. **Tenang dan jelas.** Kalimat pendek, satu gagasan per baris. Hindari
   superlatif ("terbaik", "revolusioner") dan tanda seru.
2. **Bicara sebagai toko, bukan sebagai sistem.** "Pesananmu sedang dikemas",
   bukan "Status order diproses oleh sistem".
3. **Selalu beri langkah berikutnya.** "Pembayaran belum selesai. Pilih metode
   pembayaran untuk melanjutkan." bukan "Payment failed".
4. **Jangan bocorkan mesin.** Tidak ada nama vendor, nama tabel, nama enum,
   SQLSTATE, path, kelas, atau payload di UI. Detail hanya di log + `X-Request-Id`.
5. **Tanpa emoji.** Ikon memakai `lucide-vue-next`; emoji dilarang di copy,
   notifikasi, dan log.
6. **Konsisten.** Satu konsep = satu istilah (lihat glosarium), termasuk di
   tombol, judul kolom, toast, dan email.

## 2. Glosarium

| Konsep | Pakai | Jangan pakai |
|---|---|---|
| Pesanan pelanggan | **Pesanan** | Order, orderan, transaksi (untuk objek pesanan) |
| Orang yang membeli | **Pelanggan** | User, customer, member |
| Daftar belanja sementara | **Keranjang** | Cart |
| Daftar keinginan | **Wishlist** (sudah lazim) atau **Disimpan** | Favorit (bila berbeda makna) |
| Proses bayar | **Pembayaran** | Payment, gateway, transaksi pembayaran |
| Status uang diterima | **Lunas** | Paid, settled |
| Status uang belum diterima | **Belum dibayar** | Unpaid, pending payment |
| Pengiriman | **Pengiriman** | Shipping, logistik |
| Nomor pelacak kiriman | **Nomor resi** | AWB, tracking number |
| Kurir | **Kurir** | Courier, ekspedisi (kecuali nama layanan) |
| Pengembalian barang | **Pengembalian** | Return, refund (refund = dana kembali) |
| Ulasan | **Ulasan** | Review, rating (rating = nilai bintang) |
| Analisis kulit | **Analisis kulit** | Skin analysis, scan |
| Rutinitas perawatan | **Rutinitas** | Routine, checklist (kecuali konteks harian) |
| Poin loyalitas | **Poin** | Points, beauty points |
| Voucher diskon | **Voucher** | Kupon (bila bukan istilah promosi resmi) |
| Staf toko | **Staf** | Staff, admin (untuk peran) |
| Peran akses | **Peran** | Role |
| Stok opname | **Stok opname** | Stock opname, SO |
| Laporan | **Laporan** | Report, analytics |
| Dasbor | **Ringkasan** | Dashboard (kecuali nama menu yang sudah disepakati) |

Nama produk, brand, dan istilah bahan (niacinamide, retinol) tetap apa adanya.

## 3. Jargon terlarang di UI pelanggan

| Jargon | Ganti dengan |
|---|---|
| Midtrans, Snap, gateway | **Pembayaran online** |
| Virtual account | **Nomor pembayaran** atau **kode pembayaran** (sesuai yang ditampilkan penyedia) |
| E-wallet | **Dompet digital** |
| Token pembayaran / `snap_token` | **Kode pembayaran** |
| `payment_status`, `order_status` | **Status pembayaran**, **Status pesanan** |
| `pending`, `processing`, `pickup_scheduled` | **Menunggu**, **Diproses**, **Siap diambil kurir** |
| `super_admin`, `warehouse`, `marketing` | **Super Admin**, **Gudang**, **Pemasaran** |
| Callback, webhook, endpoint | Tidak ditampilkan ke pengguna |
| Sandbox, production | Tidak ditampilkan ke pengguna |

Pengecualian: halaman admin boleh menyebut nama penyedia pembayaran **hanya**
jika staf perlu mencocokkan transaksi di dasbor penyedia (mis. pada detail
pembayaran), dan tetap tanpa token/ID internal.

## 4. Pemetaan status

### Status pesanan

| Nilai internal | Label UI |
|---|---|
| `pending` | Menunggu |
| `paid` | Dibayar |
| `processing` | Diproses |
| `pickup_scheduled` | Pickup terjadwal |
| `shipped` | Dikirim |
| `completed` | Selesai |
| `cancelled` | Dibatalkan |
| `cancellation_requested` | Pembatalan diminta |
| `return_requested` | Pengembalian diminta |
| `returned` | Dikembalikan |

Sumber tunggal: `resources/js/lib/order-status.ts` (`orderStatusLabel`,
`orderStatusClass`). Jangan menulis pemetaan baru di komponen.

### Status pembayaran

| Nilai internal | Label UI | Warna |
|---|---|---|
| `paid` | Lunas | emerald |
| `unpaid` | Belum dibayar | amber |
| `pending` | Menunggu pembayaran | amber |
| `expired` | Kedaluwarsa | red |
| `failed` | Gagal | red |
| `refunded` | Dana dikembalikan | netral |
| `cancelled` | Dibatalkan | netral |

Sumber tunggal: `paymentStatusLabel`, `paymentStatusClass` pada berkas yang sama.

### Pergerakan stok

| Nilai internal | Label UI |
|---|---|
| `IN` | Stok masuk |
| `OUT` | Stok keluar |
| `MATCH` | Hasil opname |

## 5. Pola pesan

### Sukses

> Pesanan dibuat. Selesaikan pembayaran dalam 24 jam agar tidak dibatalkan otomatis.

> Pesan terkirim. Kami balas dalam 1×24 jam kerja.

### Gagal (tanpa kebocoran)

> Pembayaran belum selesai. Coba lagi atau pilih metode lain.
> Kode permintaan: `abc123`.

> Produk gagal disimpan. Periksa kembali data yang ditandai, lalu coba lagi.

Dilarang: "Payment failed or cancelled.", "Something went wrong", "Error 500",
"SQLSTATE...", nama kelas, path berkas, respons penyedia.

### Kosong

> Belum ada pesanan. Mulai dari katalog untuk melakukan pembelian pertama.

> Belum ada pergerakan stok.

> Belum ada data penjualan untuk periode ini. Coba rentang tanggal lain.

### Konfirmasi destruktif

> Batalkan pesanan #INV-2026-001? Stok akan dikembalikan dan pembayaran yang
> sudah masuk akan diproses untuk pengembalian dana.

Tombol: **Batalkan pesanan** / **Kembali**. Bukan "OK"/"Cancel".

### Loading

> Memuat pesanan…

> Menyiapkan kode pembayaran…

## 6. Format angka, tanggal, dan satuan

- Rupiah: `formatIDR()` (`Rp1.250.000`), selalu `tabular-nums` di tabel.
- Tanggal: `formatDate`/`formatDateTime` Indonesia (`16 Des 2026`, `16 Des 2026,
  14.05`), bukan `2026-12-16`.
- Berat/volume: `30 ml`, `1,5 kg` (koma desimal, spasi sebelum satuan).
- Persentase: `75%` tanpa spasi; progres rutin `3/5 langkah`.
- Jumlah item: `2 item`, bukan `2 items`; header pesanan tidak menampilkan `0 item`
  saat data belum termuat — sembunyikan atau tampilkan "Memuat item…".

## 7. Aksesibilitas copy

- Setiap input punya `<label>` terlihat atau `sr-only`; `placeholder` bukan label.
- Tombol ikon wajib `aria-label` berbahasa Indonesia ("Buka menu navigasi").
- Gambar bermakna punya `alt` deskriptif; gambar dekoratif `alt=""`.
- `role="img"` pada grafik disertai ringkasan ("Grafik tren pendapatan harian,
  10–16 Desember").
- Teks status tidak boleh mengandalkan warna saja — selalu ada label.

## 8. Contoh sebelum/sesudah

| Sebelum | Sesudah |
|---|---|
| `Pembayaran Online via Midtrans — transfer virtual account bank, e-wallet, atau kartu.` | `Pembayaran online — transfer bank, dompet digital, atau kartu.` |
| `Token pembayaran belum tersedia.` | `Kode pembayaran belum siap. Muat ulang halaman sebentar lagi.` |
| `Payment failed or cancelled.` | `Pembayaran belum selesai. Coba lagi atau pilih metode lain.` |
| `No customers found` | `Pelanggan tidak ditemukan` |
| `Showing 1 to 10 of 42 results` | `Menampilkan 1–10 dari 42 pelanggan` |
| `Sign Out` | `Keluar` |
| `Good Morning, Admin!` | `Selamat pagi, Admin` |
| `Global Rating` | `Rating keseluruhan` |
| `Read Reviews` | `Lihat ulasan` |
| `Order Management` | `Manajemen pesanan` |
| `1 Day / 1 Week` | `1 hari / 1 minggu` |

## 9. Pemeliharaan

1. Copy baru ditulis di komponen (UI) atau `lang/id/*` (validasi/notifikasi),
   bukan di controller.
2. Pesan error pengguna yang berasal dari exception wajib lewat
   `App\Exceptions\DomainException` atau `lang/id/errors.php`.
3. Setiap PR yang menambah UI wajib memeriksa:
   - `rg -n "Midtrans|gateway|Snap|virtual account|e-wallet|token pembayaran" resources/js`
   - `rg -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" resources/js app lang`
4. Test `copy-guard` (Vitest) akan menolak jargon dan emoji pada template;
   pengecualian harus eksplisit di daftar izin berkas admin.
5. Perubahan istilah dilakukan sekaligus di UI, email, notifikasi, dan test,
   agar tidak ada sinonim bercabang.
