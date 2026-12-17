# Rencana Perbaikan UI/UX, SEO, dan Bahasa

> Turunan langsung dari `09-audit-ui-ux.md`. Setiap tugas menunjuk berkas nyata
> dan kriteria penerimaan yang bisa diukur.
> Keputusan sesi 2026-12-16: bahasa Indonesia **seluruh permukaan**, tipografi
> **Instrument Sans + serif editorial**, form kontak **endpoint nyata**, pekerjaan
> dibagi **2 PR bertumpuk**.

## 1. Ruang lingkup dan batas

Termasuk:

- sistem visual (warna, tipografi, radius, spacing, motion, ikon);
- shell admin (sidebar, header, drawer, footer, konten);
- tabel/filter/pagination responsif;
- chart dan grid dashboard;
- state UX (loading, kosong, error, sukses, konfirmasi);
- copy Indonesia + penghapusan jargon teknis;
- SEO halaman publik (meta, OG, JSON-LD FAQ, alt text, bahasa);
- aksesibilitas (kontras, label, fokus, reduced motion);
- bug rilis F1–F8 pada dokumen audit.

Tidak termasuk: perubahan rute/URL, alur bisnis checkout/pembayaran, logika stok,
nama brand, dan isi `storage/`. Skema DB hanya bertambah tabel `contact_messages`.

## 2. Sistem desain

### 2.1 Peran warna

| Peran | Token | Pemakaian |
|---|---|---|
| Brand | `brand-50..700` (rose) | aksi utama, tautan, navigasi aktif, aksen heading |
| Netral | `surface`, `surface-warm`, `ink`, `ink-soft`, `line` | latar, teks, garis, kartu |
| Sukses | `emerald-*` | lunas, selesai, stok masuk, progres tercapai |
| Peringatan | `amber-*` | menunggu, stok menipis, butuh tindakan |
| Bahaya | `red-*` | batal, gagal, blokir, hapus |

Dilarang: `violet`, `purple`, `indigo`, `blue`, `sky`, `cyan`, `teal`, `orange`
sebagai warna dekoratif. `gray-*` hanya untuk teks sekunder/permukaan netral;
`slate-*` dihapus dari `resources/js` (sweep 68 berkas).

### 2.2 Tipografi

| Peran | Kelas | Catatan |
|---|---|---|
| Heading marketing | `font-serif` (Instrument Serif) | hanya Home/About/FAQ/legal hero |
| Heading aplikasi | `text-2xl font-semibold tracking-tight` | admin & customer |
| Sub-judul | `text-sm font-semibold` | kartu, panel |
| Body | `text-sm` (14px) | admin; customer `text-base` untuk paragraf panjang |
| Label mikro | `text-xs font-semibold uppercase tracking-wide` | maksimal 1 per kartu |
| Angka | `tabular-nums` | semua rupiah, jumlah, persentase |

Larangan: `font-black`, `uppercase tracking-tighter` pada heading besar, dan
gabungan `uppercase` + `tracking-widest` di lebih dari satu elemen per layar.

### 2.3 Bentuk, jarak, gerak

- Radius: kartu `rounded-2xl`, kontrol `rounded-xl`, chip `rounded-full`.
  `rounded-[2rem]`, `rounded-3xl`, `rounded-[1.5rem]` dihapus dari admin.
- Jarak: grid `gap-4` (mobile) / `gap-6` (desktop); padding kartu `p-4 sm:p-5`.
- Gerak: transisi warna/opasitas 150–200ms. Dilarang `animate-pulse` dekoratif,
  `animate-bounce`, `scale-105` pada hover kartu, dan `hover:scale-[1.02]`.
- Ikon: `lucide-vue-next`, ukuran 16/20/24, `aria-hidden` bila dekoratif,
  `aria-label` bila berdiri sendiri sebagai tombol.

### 2.4 Pola komponen wajib

| Pola | Implementasi |
|---|---|
| Tabel admin | `<table class="responsive-table">` + `data-label` per `<td>`; sel multi-baris memakai `responsive-table-stack`; ID pesanan `font-mono whitespace-nowrap`; pagination di wadah `overflow-x-auto` |
| Filter status | segmented control `overflow-x-auto` + `shrink-0` + `role="tablist"`, bukan `flex-wrap` |
| Header halaman | judul `text-2xl`, subjudul `text-sm text-ink-soft`, aksi di kanan; tanpa gradient teks |
| Kartu statistik | label mikro → nilai `tabular-nums` → konteks/tautan; ikon kecil di kanan atas |
| Empty state | ikon + judul + 1 kalimat penjelas + CTA (bila ada aksi) |
| Error | kalimat Indonesia + langkah berikutnya + `X-Request-Id`; detail hanya di log |
| Loading | skeleton atau teks "Memuat…", bukan layar kosong |
| Konfirmasi destruktif | sebut objek + konsekuensi + tombol berlabel kerja (bukan "OK") |
| Grafik | tinggi tetap (`h-[280px]`), `viewBox` proporsional, sumbu + label, `role="img"` + ringkasan aksesibel |

### 2.5 Token baru

```css
@theme {
    --font-serif: 'Instrument Serif', ui-serif, Georgia, serif;
}
```

Font dimuat dari `fonts.bunny.net` (sudah ada preconnect) dan hanya dipakai
untuk heading marketing.

## 3. Workstream dan status

Legenda: ✅ selesai di branch · ⏳ belum · 🔁 perlu verifikasi ulang setelah
sweep berikutnya.

### A. Correctness dan aset

| Tugas | Berkas | Status |
|---|---|---|
| Foto About dari aset klien + alt text | `public/images/about-*.webp`, `components/about/*` | ✅ |
| Placeholder produk netral (bukan 404) | `public/images/placeholder.svg`, 9 referensi | ✅ |
| Form kontak nyata (lihat §5) | `Contact.vue`, controller, migrasi | ✅ (PR 2) |
| Snap dari config + dialog error | `pages/Dashboard.vue` | ✅ |
| Polling notifikasi hanya saat login | `NotificationDropdown.vue`/komposabel terkait | ✅ |
| Statistik About dari DB | `AboutController`, `useAboutPage.ts` | ✅ |
| Role enum → label manusia | `AdminHeader.vue` | ✅ |

### B. Sistem visual

| Tugas | Status |
|---|---|
| Satukan netral `slate` → `gray` (68 berkas) | ✅ |
| Hapus radius 2rem/3xl/lonjong di seluruh `resources/js` | ✅ |
| Sapu warna dekoratif ke brand/semantik | ✅ |
| Hapus emoji (29 pada 18 berkas) | ✅ |
| Hapus glassmorphism/gradient teks (55 berkas) | ✅ (scrim foto `from-black` dipertahankan) |
| Tambah `--font-serif` + terapkan di heading marketing | ✅ |
| `tabular-nums` untuk rupiah | ✅ (sebagian besar permukaan; sapuan visual PR 2) |
| Perbarui `DESIGN.md` (token rose, pola terlarang) | ✅ |

### C. Shell dan layout

| Tugas | Status |
|---|---|
| Sidebar `fixed` + konten `lg:pl-72` (hilangkan void) | ✅ |
| Drawer mobile (`ui/sheet`) + trigger header | ✅ |
| Header tanpa blur, sapaan Indonesia, role label, tautan toko | ✅ |
| Footer netral + bahasa Indonesia | ✅ |
| Sidebar data-driven (lucide, grup, badge, label ID) | ✅ |
| Skip-link "Lewati ke konten utama" | ✅ |
| Dashboard customer: grid kartu (bukan carousel) | ✅ |
| Hero customer tanpa emoji/glass/gradient | ✅ |

### D. Tabel, filter, pagination

| Tugas | Status |
|---|---|
| `AdminOrderTable` → `.responsive-table` + `data-label` | ✅ |
| ID pesanan `whitespace-nowrap`, chip pengiriman tanpa emoji | ✅ |
| Pagination `flex-wrap`/scroll, empty state Indonesia | ✅ |
| Tab status dapat digeser, bukan 5 baris | ✅ |
| Search admin tanpa border error permanen + label | ✅ |
| Tabel pelanggan: hapus badge duplikat, perbaiki truncation email | ✅ |
| `RecentOrders.vue` (dipakai dashboard customer) | ✅ |

### E. Chart dan dashboard

| Tugas | Status |
|---|---|
| KPI 4 kolom + kartu stok amber/netral | ✅ |
| Pipeline pesanan brand/amber/emerald | ✅ |
| Right rail: aktivitas stok + rating brand | ✅ |
| Profil kulit: label Indonesia, skala benar, empty state | ✅ |
| `RevenueChart`: token warna, label ID, tanpa pulse/scale | ✅ |
| Laporan penjualan: sumbu + tinggi tetap + copy ID | ✅ |
| Tab laporan Indonesia, tanpa `scale-[1.02]`, tombol cetak netral | ✅ |

### F. Bahasa dan SEO (PR 2)

| Tugas | Status |
|---|---|
| Glosarium dan larangan jargon (`11-panduan-bahasa-ui.md`) | ✅ dokumen |
| Payment tanpa jargon + hitungan item benar | ✅ |
| Home/About/Contact/FAQ/Syarat/Privasi Indonesia | ✅ |
| Auth, error page, email & notifikasi Indonesia | ✅ |
| Customer area (catalog→settings) Indonesia | ✅ |
| Admin area Indonesia | ✅ |
| JSON-LD `FAQPage`, `og:locale=id_ID`, meta description, alt text | ✅ |

### G. QA

| Tugas | Status |
|---|---|
| Kontras axe (halaman yang disentuh PR 1–2) | ✅ 0 serious/critical |
| Label form `/settings/profile` | ✅ (label eksplisit di kartu profil) |
| Test Vitest komponen baru | ✅ |
| Test PHP (About, gambar, kontak, FAQ) | ✅ |
| E2E admin mobile + kontak terverifikasi via feature test | ✅ |
| Screenshot verifikasi permukaan kunci (desktop + mobile) | ✅ (arsip lokal, tidak di-commit) |

## 4. Urutan PR

### PR 1 — `polish/ui-shell-design-system`

Isi: workstream A (kecuali kontak), B, C, D, E, G (kecuali test kontak).
Kriteria: audit visual bersih, axe 0 serius/kritis pada halaman yang disentuh,
semua gate hijau.

### PR 2 — `polish/bahasa-indonesia`

Isi: workstream F + kontak + test copy + SEO + update `AGENTS.md` dan
`08-matrik-cakupan-test.md`.
Kriteria: tidak ada jargon terlarang di UI, `copy-guard` test hijau, JSON-LD
valid, screenshot akhir diperbarui.

Keduanya merge berurutan ke `develop`; branch dihapus setelah merge.

## 5. Rancangan fitur pesan kontak

| Aspek | Keputusan |
|---|---|
| Tabel | `contact_messages`: `id`, `name`, `email`, `subject` (nullable), `message`, `user_id` (nullable), `ip_address`, `status` (`new|read|replied`), `timestamps` |
| Route publik | `POST /contact` (`contact.store`), throttle `5/jam` per IP, honeypot `website` |
| Validasi | `StoreContactMessageRequest`: nama 2–80, email valid, subjek ≤120, pesan 20–2000; pesan error dari `lang/id` |
| Notifikasi | email ke alamat admin (`config('mail.contact_address')` fallback `MAIL_FROM_ADDRESS`) via Mailable queued |
| Admin | `/skinlab-center/messages` (`super_admin`), daftar + detail + tandai dibaca; badge sidebar |
| UX | toast sukses "Pesan terkirim. Kami balas dalam 1×24 jam kerja.", reset form, error inline |
| Test | simpan sukses + mail fake, validasi, rate limit 429, honeypot diabaikan, matriks role admin |

## 6. Rencana test

### PHP

- `tests/Feature/AboutPageTest.php` — 200, props statistik dari DB, meta description.
- `tests/Feature/ContactMessageTest.php` — sukses, validasi, rate limit, honeypot.
- `tests/Feature/Admin/ContactMessagesTest.php` — role matrix + tandai dibaca.
- `tests/Feature/Security/ImageReferenceTest.php` — semua `/images/...` di Vue ada di `public/images`.

### Vitest

- `Checkout/Payment.test.ts` — tanpa jargon, cabang COD/online, hitungan item.
- `DashboardStats.test.ts` — 3 kartu, grid (tanpa carousel), label aksesibel.
- `AdminOrderStatusTabs.test.ts` — 9 tab, `role=tab`, scroll container.
- `AdminOrderTable.test.ts` — `data-label` lengkap, tanpa emoji, status Indonesia.
- `useNotificationPolling.test.ts` — tidak memanggil endpoint saat guest.
- `copy-guard.test.ts` — memindai page/komponen untuk jargon & emoji terlarang.

### E2E

- `e2e/admin-mobile.spec.ts` — drawer → pesanan → card mode → keluar.
- Perluasan `journeys.spec.ts` — kontak terkirim → muncul di admin.
- `e2e/accessibility.spec.ts` — tambah `/about`, `/contact`, `/checkout/payment/{id}`.

## 7. Gate verifikasi

```bash
vendor/bin/pint --test
npm run format:check
npm run typecheck
php artisan test
npm run test:unit
npm run test:coverage
python3 scripts/coverage_gate.py
vendor/bin/infection --threads=max --min-msi=98
npm run build
npm run test:e2e
/home/z-code/.agents/skills/impeccable/scripts/impeccable detect resources/js --json
```

Gate tambahan manual: axe 0 serius/kritis, screenshot desktop+mobile diperiksa,
tidak ada `http://127.0.0.1:8000` baru, tidak ada hex mentah di komponen yang
disentuh, tidak ada emoji.

## 8. Risiko dan mitigasi

| Risiko | Mitigasi |
|---|---|
| Sweep warna merusak kontras | jalankan axe setelah sweep; simpan status semantik |
| Sweep netral `slate→gray` mengubah nuansa | sudah diuji build; review visual screenshot |
| Translasi besar mengubah makna | glosarium + `copy-guard` + review per area |
| Endpoint kontak disalahgunakan | throttle 5/jam, honeypot, validasi, log tidak menyimpan isi pesan |
| Perubahan shell memutus E2E admin | perbarui selektor + tambah `admin-mobile.spec.ts` |
| Chunk build membengkak (serif font) | satu keluarga, satu weight, `display=swap` |

## 9. Status eksekusi

Branch: `polish/ui-shell-design-system` (dibuat dari `develop` `7370aae`).

**PR 1 selesai diverifikasi (2026-12-16):** sidebar/header/footer/layout admin,
dashboard customer (stats+hero+RecentOrders), tabel & tab pesanan, halaman
daftar pesanan, dashboard admin beserta 5 komponen, laporan penjualan + index
laporan, tabel pelanggan, `lib/order-status.ts` (kelas status + helper
pembayaran), `lib/design-tokens.ts`, sweep `slate→gray` (68 berkas), label
`Tutup` pada `ui/sheet`, sweep radius/warna/emoji/glass, `--font-serif` untuk
heading marketing, aset `/images/*` + placeholder, `AboutController` (statistik
dari DB), Snap dari config `midtrans` (sandbox/production), guard polling
notifikasi (`useNotificationPolling`), dan penggantian seluruh `alert()` selain
Contact (endpoint kontak = PR 2).

Gate terukur: Pint ✅ · Prettier ✅ · typecheck 0 error ✅ · PHPUnit 276 passed ✅ ·
Vitest 145 passed ✅ · coverage frontend ✅ · coverage PHP semua floor ✅ ·
Infection MSI 100% ✅ · build ✅ · E2E `admin-mobile` ✅ · screenshot desktop+
mobile permukaan kunci diperiksa manual ✅.

Catatan insiden: newline `AppServiceProvider.php` sempat hilang total pada
sesi audit (seluruh file satu baris; komentar `//` menelan registrasi event +
observer) — terdeteksi dari 11 kegagalan test domain dan dipulihkan dari
`develop`. `ImageReferenceTest` kini menjaga regresi sejenis untuk aset publik.

**PR 2 selesai dikerjakan (2026-12-16):** sapuan bahasa Indonesia menyeluruh
(termasuk dialog Swal, notifikasi in-app/FCM, dan email verifikasi), halaman
pembayaran tanpa jargon teknis (uji komponen `Checkout/Payment` + copy-guard),
endpoint kontak nyata (`contact_messages`, throttle 5/jam, honeypot, email
admin terkantre antrean) dengan inbox super_admin, FAQ JSON-LD dari sumber
yang sama dengan tampilan, serta legal/FAQ/About/Contact berbahasa Indonesia.
Gate PR 2: pint/prettier/typecheck bersih, PHPUnit & Vitest hijau, coverage
tetap di atas floor, Infection MSI tetap 100%, build + E2E hijau, axe 0
serious/critical pada halaman yang disentuh.
