# PR 3–4 — Frontend Modular, Ikon, Anti AI-Slop, dan Desain Clinical Clean

Stack frontend: **Vue 3.5 + Inertia 2 + Tailwind CSS 4 + shadcn-vue** (`resources/js/components/ui/`). Bukan Svelte — semua pola `.svelte` dibaca sebagai `.vue`, dan `.svelte.ts` sebagai `composables/*.ts`.

## A. Kondisi saat audit

| Masalah | Bukti |
|---|---|
| Halaman raksasa | `Admin/Orders/Index.vue` 1.060 baris; `Admin/Orders/Show.vue` 738; `Admin/Customers/Index.vue` 660; `Reports/Index.vue` 555; `Orders/Index.vue` 459; `RoutineFormModal.vue` 452; `Catalog/Show.vue` 442 |
| 67 komponen flat di satu folder | `resources/js/components/*` campur layout, modal, kartu, chart, form |
| Dead code | `pages/Welcome.vue` 842 baris = halaman starter Laravel (`Let's get started`, bg `#FDFDFC`, 120 hex) — tidak dirutekan dari `routes/web.php` |
| Emoji di UI & log | Total 44 file terdeteksi. Contoh: `Admin/Customers/Index.vue` (`👑 😴 🌱 🚫 ⚠️`), `Orders/Index.vue` (`✓ ✕`), `composables/useAddress.js` (`🟡🟢🔴` di console.log), seeders (`ReviewSeeder` dll.) |
| Hex hardcoded | 47 file Vue; terberat `Welcome.vue` (120), `Admin/Orders/Index.vue` & `Show.vue` (48+48). Arbitrary Tailwind `[#...]` tersebar (`StaffIdCard`, `Wishlist`, `Cart`, ...) |
| Duplikasi util | Formatter Rupiah (`Intl.NumberFormat`/`toLocaleString`) diduplikasi di **22 file**; label/warna status order diduplikasi per halaman (`pickup_scheduled` muncul 7× di `Admin/Orders/Index.vue`, 5× di `Show.vue`) |
| Tema tanpa identitas | `resources/css/app.css` masih default shadcn grayscale (`--primary: hsl(0 0% 9%)`, font Instrument Sans) — belum ada token brand |
| Efek generik | `gradient`, `backdrop-blur`, `shadow-2xl`, `animate-bounce` terkonsentrasi di halaman admin order, `StaffIdCard`, `MemberCardModal` — pola "AI slop" yang harus dibuang |
| Copy generik | `About.vue` memuat frasa marketing generik (elevate/unlock/seamless/dsb.) — satu-satunya file yang kena pola kata AI; tetap diaudit manual |

## B. PR 3 — Modularisasi & pembersihan (tanpa mengubah wajah)

Prinsip: perilaku identik, struktur berubah. Verifikasi dengan component test + screenshot sebelum/sesudah.

1. **Util terpusat** (dibuat dulu, dipakai bertahap):
   - `resources/js/lib/format.ts` — `formatRupiah`, `formatNumber`, `formatDate`, `formatRelativeTime`. Ganti 22 duplikasi. Unit test wajib (lihat `04-testing-piramida.md`).
   - `resources/js/lib/order-status.ts` — satu peta `OrderStatus → {label, tone, icon}`. Frontend tidak lagi meramal string status sendiri; label tone memakai token warna (bukan emoji).
   - `resources/js/lib/return-status.ts`, `lib/payment-status.ts` bila pola sama terbukti.
2. **Pecah halaman >600 baris** menjadi komponen per domain + composable untuk state:
   - Admin Orders: `components/admin/orders/OrderFilterBar.vue`, `OrderTable.vue`, `OrderBulkActions.vue`, `OrderStatusTimeline.vue` (tracking palsu di controller juga kandidat pindah ke service — lihat PR 2).
   - Admin Customers: pindahkan filter segment (`sleeping_beauty`, `loyal_queen`, ...) ke `lib/customer-segments.ts`.
   - `RoutineFormModal.vue` → composable `useRoutineForm`.
   Target: tidak ada halaman >400 baris setelah PR 3 (file hasil pecahan kecil).
3. **Kelompokkan komponen** per domain tanpa memindah massal sekaligus:
   `components/ui/` (tetap, shadcn), `components/layout/`, `components/catalog/`, `components/cart/`, `components/orders/`, `components/admin/`, `components/modals/`. Pindah folder = satu commit per grup agar review mudah. Update alias `@/` sesuai.
4. **Emoji → ikon, tanpa pengecualian di UI:**
   - Standar ikon proyek adalah `lucide-vue-next` (sudah terpasang) lewat `components/Icon.vue`.
   - Pemetaan awal: `👑`→`Crown`, `😴`→`Moon`/`BedDouble`, `🌱`→`Sprout`, `🚫`→`Ban`, `⚠️`→`TriangleAlert`, `✓`→`Check`, `✕`→`X`, status log debug → hapus `console.log` beremoji (log produksi tanpa payload sensitif, lihat `05-error-handling.md`).
   - Seeders: event/segment label disimpan sebagai teks biasa (`sleeping_beauty`, dll.), emoji hanya bila benar-benar data tampilan lama — default hapus.
   - Aturan permanen: **tidak ada emoji di UI, atribut, atau log.** CI: grep pola emoji di `resources/js` harus kosong (kecuali file yang di-allowlist eksplisit dengan alasan).
5. **Hapus dead code**: `Welcome.vue`, `PlaceholderPattern.vue` (cek pemakaian dulu), quote `Inspiring` di `HandleInertiaRequests`, komponen tak terpakai (verifikasi dengan grep import sebelum hapus).
6. **AI-slop dibuang**: gradien multi-warna dekoratif, glassmorphism (`backdrop-blur` di atas kartu), bayangan raksasa, animasi mantul tanpa makna, copy marketing kosong ("elevate your skincare journey"-style) ditulis ulang menjadi copy produk konkret (fitur, angka, cara pakai). `About.vue` counter animasi dipertahankan hanya bila datanya benar (saat ini target hardcoded 150 produk/10.000 customer — ganti data nyata atau hapus klaim).
7. **Hex → token**: tidak ada warna hex/arbitrary `[#...]` baru di komponen. Warna lama dipetakan ke token di PR 4; selama PR 3 cukup token existing (`bg-background`, `text-muted-foreground`, dsb.).

## C. PR 4 — Redesign clinical clean (desktop + mobile)

Brief lengkap ada di `../../DESIGN.md`. Ringkasannya:

- **Arah**: clinical clean — putih bersih, sage/putih kehijauan, aksen hijau lembut, tipografi tegas, kesan dermatologis terpercaya. Bukan pastel generik, bukan gradien ungu-biru khas template AI.
- **Token** di `resources/css/app.css` (`@theme` Tailwind 4): `--color-brand-*`, `--color-surface-*`, font display/sans, radius, shadow tipis. Dark mode dari token yang sama, bukan hex terpisah per komponen.
- **Permukaan prioritas** (mode *Operate* dari skill impeccable — scanability & konsistensi di atas ekspresi): Home, Catalog/Index, Catalog/Show, Cart, Checkout, Orders, Dashboard user, semua Admin (sidebar, tabel, form, laporan).
- **Responsif nyata**:
  - Tabel admin → kartu bertumpuk di mobile (bukan horizontal-scroll paksa), target sentuh ≥44px.
  - Bottom nav mobile (`MobileBottomNav.vue`) konsisten dengan navbar desktop; tidak ada dua sistem navigasi yang bertabrakan.
  - Grid katalog: 2 kolom mobile → 3–4 desktop; detail produk gallery + sticky buy-box desktop, sticky CTA bawah di mobile.
  - Sidebar admin collapse di tablet/mobile (shadcn `sidebar` sudah tersedia).
- **Ikon & status**: semua status (order, payment, return, ban) = ikon Lucide + label teks + token warna. Warna tidak pernah sendirian (selalu ada label/ikon) — syarat WCAG.
- **Verifikasi visual**: Playwright MCP screenshot 360px / 768px / 1440px untuk setiap permukaan PR 4; bandingkan sebelum/sesudah; audit kontras WCAG 2.2 AA (teks normal ≥4.5:1, besar ≥3:1) dan keyboard path (detail di `05-error-handling.md` bagian a11y, dan `04-testing-piramida.md`).

### Standar layout & persepsi visual (skill `impeccable` — perintah `layout`)

Redesign frontend wajib mengikuti skill `impeccable` perintah `layout` (spacing, rhythm, visual hierarchy), bukan sekadar rapi di breakpoint. Kriteria lengkap ada di `../../DESIGN.md` bagian "Komposisi, Tata Letak, dan Persepsi Visual Manusia". Ringkasan yang mengikat PR 4:

- **Urutan baca mata**: tentukan titik masuk dan jalur baca/tugas utama tiap halaman (pola F untuk konten teks, pola Z untuk hero). Satu fokus utama per viewport; judul/foto/CTA memimpin jalur itu.
- **Squint test**: screenshot dikecilkan/dikaburkan harus tetap memperlihatkan elemen utama, sekunder, dan kelompok besar secara berurutan.
- **Grouping sebelum kotak**: proximity Gestalt didahulukan; border/kartu hanya untuk batas/status. Pisahkan kelompok dengan whitespace lapang, rapatkan di dalam kelompok (ritme ketat vs lapang, skala spacing basis 4px terdokumentasi — tidak ada nilai arbitrary tanpa alasan).
- **Skala ukuran**: tipografi bertingkat (12/14/16/20/24/32/40), ikon 16/20/24, target sentuh ≥44px, panjang baris teks ±45–75 karakter.
- **Anti-lonjong (perhatian khusus)**: gambar produk `aspect-ratio` tetap (target 4:5, `object-cover`) agar kartu sama tinggi dan tidak satu foto menghabiskan layar mobile; nama produk pulihan yang panjang dipotong 2 baris; hero tidak menghabiskan hampir seluruh viewport; halaman panjang dipecah per section/progressive disclosure; di tablet–desktop checkout/order memakai dua kolom (konten + ringkasan sticky) bukan satu kolom lonjong; di ultra-lebar konten ditahan `max-width` ±1280–1440px dan ditengahkan.
- **Kepadatan per tugas**: katalog ringan untuk scan, checkout satu langkah per layar, admin padat terkendali untuk tugas berulang. Aksi utama mobile di thumb zone bawah dengan safe-area; sticky CTA tidak menutupi >±25% viewport pendek.
- **Urutan konsisten**: urutan DOM = urutan fokus keyboard = urutan visual di semua breakpoint, termasuk keadaan collapse/reorder.
- **Uji ekstrem**: nama produk terpanjang, stok habis, review panjang, empty state, keyboard mobile terbuka, zoom 200%, phone landscape — struktur tidak boleh tumpang tindih.
- **Proses verifikasi**: (1) layout assessment per permukaan dengan bukti screenshot (reading order, grouping, rhythm, structure, density, adaptation, extremes), (2) mechanical scan `impeccable detect --json --scope layout <target>`, (3) screenshot Playwright 360/768/1440px + ultra-lebar + landscape. Scan bersih ≠ hierarki terbukti; keduanya dilaporkan.

## D. Larangan permanen (ditulis di DESIGN.md, dijaga review)

1. Tidak ada emoji di UI/log.
2. Tidak ada hex/arbitrary color di komponen; semua lewat token.
3. Tidak ada gradien dekoratif, glass card, atau animasi tanpa fungsi.
4. Tidak ada copy marketing kosong; setiap klaim harus bisa ditunjuk ke fitur/data.
5. Tidak ada formatter/status-map yang diduplikasi per halaman.
