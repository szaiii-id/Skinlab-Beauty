# DESIGN.md — Visual Clinical Clean

Status: **aktif di seluruh aplikasi** (batch polish `polish/ui-shell-design-system` menyapu token, shell admin, tabel, dan warna dekoratif). Token brand/surface/ink/line, radius kartu, dan shadow token aktif di `resources/css/app.css` dan dipakai permukaan toko maupun admin. Tabel admin menjadi kartu ringkas di mobile via `.responsive-table` + `data-label` (bukan scroll horizontal). Komponen baru dan yang disentuh wajib memakai token, jangan menambah hex baru. Rencana & audit: `docs/refactor/09-audit-ui-ux.md`, `10-perbaikan-ui-ux.md`, `11-panduan-bahasa-ui.md`.

Dokumen ini adalah kontrak desain agar redesign tidak mulai dari selera bebas.

## Arah

Clinical clean: permukaan putih bersih, rose sebagai warna brand yang konsisten di storefront dan admin, netral hangat tipis, tipografi tegas, ruang napas lega, bayangan sangat tipis. Hijau hanya untuk status semantik sukses. Kesan yang dikejar: "klinik skincare yang rapi dan dapat dipercaya", kontras dengan marketplace ramai dan template AI pastel/gradien.

Mode permukaan (skill impeccable): katalog & halaman produk = *Persuade* (foto produk asli mendominasi, CTA jelas); checkout, orders, dashboard, admin = *Operate* (scanability, konsistensi, hierarki tabel/form di atas dekorasi).

## Token target (diimplementasikan di `app.css` @theme)

Nilai di bawah adalah titik awal brief; implementasi PR 4 wajib lolos kontras WCAG 2.2 AA sebelum merge (teks normal ≥4.5:1, teks besar ≥3:1, target sentuh ≥44px).

| Token | Nilai awal | Pemakaian |
|---|---|---|
| `--color-brand-600` | rose dalam `#E11D48` | CTA utama, link aktif, indikator terpilih |
| `--color-brand-700` | `#BE123C` | Hover/pressed CTA |
| `--color-brand-50` | `#FFF1F2` | Latar seksi lembut, chip terpilih |
| `--color-surface` | `#FFFFFF` | Kartu, panel |
| `--color-surface-warm` | `#FAF9F6` | Latar halaman |
| `--color-ink` | `#1C2420` | Teks utama |
| `--color-ink-soft` | `#5B6660` | Teks sekunder (wajib lolos 4.5:1 di atas surface) |
| `--color-line` | `#E3E8E3` | Border tipis |
| Semantik status | `emerald-*` sukses · `amber-*` menunggu/peringatan · `red-*` gagal/danger (selalu + ikon + label) | Status order/payment/retur (tidak pernah warna sendirian). Warna dekoratif di luar brand + semantik dilarang (`violet/purple/indigo/blue/sky/cyan/teal/orange`) |
| `--font-display` | Instrument Sans | Judul aplikasi (admin & customer) |
| `--font-serif` | Instrument Serif | Hanya heading marketing: Home, About, FAQ, legal |
| `--font-sans` | Instrument Sans (existing) | Body/UI |
| `--radius-*` | 0.5rem dasar existing, kartu 0.75rem | Konsisten, tidak campur rounded ekstrem |
| Shadow | Satu shadow tipis + satu menengah | Hilangkan `shadow-2xl` dekoratif |

Dark mode: turunkan dari token yang sama (`@custom-variant dark` sudah ada), bukan hex terpisah per komponen.

## Komponen & pola

- Pakai `components/ui/*` shadcn-vue yang sudah ada (Button, Card, Badge, Input, Sidebar, Sheet, dsb.) — jangan buat komponen duplikat bergaya lain.
- `<Icon>` (`lucide-vue-next`) adalah satu-satunya jalur ikon. Status: ikon + label + token warna.
- Kartu produk: foto asli `storage` mendominasi (aspect-ratio konsisten), nama maksimal 2 baris, brand kecil di atas nama, harga + harga coret bila promo, tombol tambah jelas. Tidak ada gradien overlay di atas foto.
- Tabel admin desktop → kartu ringkas di mobile (summary + expand), bukan scroll horizontal.
- Form: label selalu tampil (bukan placeholder-only), error per-field dari katalog `lang/id/errors.php`, fokus terlihat.

## Responsif

| Rentang | Katalog | Detail produk | Admin |
|---|---|---|---|
| ≤480px (mobile) | 2 kolom, bottom nav | Gallery stack, CTA beli sticky bawah ≥52px | Kartu list, filter sheet, target 44px |
| 481–1023px | 3 kolom | 2 kolom (gallery + ringkasan) | Sidebar collapse ke sheet |
| ≥1024px | 4 kolom | Gallery kiri + buy-box sticky kanan | Sidebar penuh, tabel penuh |

Verifikasi tiap permukaan PR 4: screenshot Playwright MCP 360 / 768 / 1440px + keyboard path + axe (lihat `docs/refactor/04-testing-piramida.md`).

## Komposisi, Tata Letak, dan Persepsi Visual Manusia

Responsive bukan hanya mengecilkan tampilan, melainkan **menyusun ulang prioritas** di tiap ukuran layar agar mata dan jempol bekerja sekecil mungkin. Standar ini memakai playbook skill `impeccable` perintah `layout` (spacing, rhythm, visual hierarchy). Berlaku untuk semua redesign PR 4.

### Cara mata membaca halaman

- Mata mulai dari titik masuk (kiri atas untuk bahasa Indonesia/LTR), lalu menyapu seperti pola **F** pada halaman berisi teks dan pola **Z** pada hero yang jarang. Elemen terpenting diletakkan pada jalur sapuan alami itu, bukan di kanan bawah yang selalu terlewat.
- **Satu fokus utama per viewport/per section.** Judul, foto produk, atau CTA utama yang memimpin harus terbaca dalam tes squint (screenshot dikecilkan/dikaburkan: elemen utama, sekunder, dan kelompok besar tetap bisa diurutkan). Bila tidak terbaca, perbaiki hierarki dengan ukuran/bobot/kontras/posisi — bukan dengan menambah dekorasi.
- Hierarki mengikuti **prioritas produk**, bukan default framework. Di kartu produk: foto dan nama memimpin, harga mendukung, tombol jelas; harga tidak boleh lebih dominan daripada produknya sendiri tanpa alasan promo.

### Grouping, ritme, dan ukuran (size system)

- **Gestalt proximity dulu, kotak belakangan:** yang berhubungan didekatkan, kelompok berbeda dipisahkan oleh whitespace yang jelas. Border/kartu hanya dipakai bila batas atau status memang perlu ditegaskan. Kontainer tidak boleh menjadi tambalan untuk grouping yang lemah.
- **Ritme dari kontras:** jarak ketat (di dalam satu kelompok, mis. 4–8px) vs jarak lapang (antar kelompok, mis. 24–48px). Jangan satu nilai spacing berulang di mana-mana sampai semua terlihat berbobot sama.
- **Skala spacing terdokumentasi berbasis 4px:** 4, 8, 12, 16, 24, 32, 48, 64 — nilai bebas (arbitrary) hanya bila ada alasan yang ditulis di PR. Semantik penamaan mengikuti peran (mis. `space-section`, bukan sekadar angka).
- **Skala tipografi bertingkat**, bukan naik turun bebas: caption 12, small 14, body 16, heading 20/24/32, display 40 (rasio bertingkat, line-height longgar untuk body). Ukuran ikon konsisten (16/20/24), area sentuh tetap ≥44px walau glyph-nya kecil.
- **Panjang baris teks** dibatasi ±45–75 karakter; di desktop lebar konten dibatasi `max-width` dan ditengahkan agar mata tidak berjalan terlalu jauh dalam satu baris.

### Anti-lonjong: tinggi viewport dan scroll

Masalah "lonjong" yang harus dicegah: halaman/kartu terlalu tinggi dan sempit sehingga pengguna mobile harus scroll panjang sebelum melihat nama, harga, atau CTA.

- Gambar produk memakai `aspect-ratio` tetap (target 4:5 potret skincare) + `object-cover`, sehingga semua kartu sama tinggi dan tidak ada foto yang mendominasi satu layar penuh.
- Kartu katalog mobile (2 kolom) harus memperlihatkan foto (terpotong wajar sebagai pratinjau) **dan** nama + harga + affordance tombol dalam satu pandang wajar; nama produk pulihan yang sangat panjang dipotong 2 baris dengan ellipsis, bukan memanjangkan kartu sebaris.
- Hero/gallery tidak boleh menghabiskan hampir seluruh viewport; informasi kunci berikutnya (nama/harga/CTA) harus mulai terlihat dengan sedikit scroll, dan di detail produk CTA sticky mobile tidak menutupi >±25% tinggi viewport yang pendek (landscape).
- Halaman panjang dipecah menjadi section berkelompok dengan ringkasan/progressive disclosure. Di tablet/desktop, struktur dua kolom (konten + ringkasan sticky) lebih dipilih daripada satu kolom lonjong tak berujung untuk checkout/order.
- Di layar ultra-lebar, konten ditahan pada lebar maksimum (±1280–1440px) dan ditengahkan; tidak direntangkan tepi-ke-tepi.
- Uji ekstrem wajib: nama produk terpanjang, varian habis, review panjang, keranjang kosong, keyboard mobile terbuka, zoom 200%, dan phone landscape. Struktur tidak boleh tumpang tindih atau kehilangan urutan fokus.

### Kepadatan, thumb zone, dan urutan fokus

- Kepadatan mengikuti frekuensi tugas: katalog = scan ringan; checkout = satu langkah per layar dengan sedikit distraksi; admin = padat tapi hanya untuk tugas berulang, tetap dengan grouping yang jelas.
- Di mobile, aksi utama diletakkan di jangkauan jempol (bawah layar, sticky CTA dengan safe-area). Tombol tutup dan aksi destruktif mudah dijangkau tanpa harus precise-touch.
- Urutan DOM, urutan fokus keyboard, dan urutan visual harus sama. Fitur yang collapse/reorder di breakpoint tidak boleh membingungkan screen reader atau keyboard.
- Koreksi optik (alignment visual) hanya dilakukan setelah melihat hasil render, bukan dari angka saja.

### Cara verifikasi layout (wajib di PR 4)

1. **Layout assessment** per permukaan: jawab dengan bukti screenshot/source — reading order (squint test), grouping, rhythm, structure vs tugas, density, adaptation (sempit–lebar–zoom), extremes.
2. **Mechanical scan**: `impeccable detect --json --scope layout <target>` — scan bersih tidak membuktikan hierarki baik, hasil scan tetap dilaporkan.
3. Screenshot 360px (mobile kecil), 768px (tablet), 1440px (desktop), plus satu ultra-lebar dan satu phone landscape; bandingkan kepadatan, fokus utama, dan apakah halaman terasa lonjong.
4. Lulus hanya bila jalur baca/tugas utama jelas di semua ukuran, konten terkait mengelompok alami, dan konten panjang/zoom tidak merusak struktur.

## Larangan (AI-slop & kebersihan)

1. Tidak ada emoji di UI, label, atau log — ganti Lucide atau hapus.
2. Tidak ada hex/arbitrary color (`bg-[#...]`) di komponen; semua warna lewat token.
3. Tidak ada gradien dekoratif multi-warna, glassmorphism, `animate-bounce`, atau shadow raksasa tanpa fungsi.
4. Tidak ada copy marketing kosong; setiap klaim menunjuk fitur/data nyata (lihat `PRODUCT.md`).
5. Tidak ada formatter/label status yang diduplikasi per halaman — pakai `lib/format.ts` & `lib/order-status.ts`.
