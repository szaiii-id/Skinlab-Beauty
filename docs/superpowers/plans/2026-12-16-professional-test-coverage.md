# Professional Test Coverage Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mengubah klaim cakupan test dari naratif menjadi terukur dan dapat diaudit: coverage baseline + ratchet gate di CI (PHP & frontend), matriks ketertelusuran fitur × role × jalur, penutupan sel kosong berisiko, dan mutation testing pada modul uang.

**Architecture:** Empat bundel berurutan, masing-masing satu PR ke `develop`: (1) infrastruktur pengukuran PHP (PCOV di CI + script gate berbasis clover + artefak), (2) coverage frontend (@vitest/coverage-v8) + dokumen matriks ketertelusuran, (3) test penutup gap berisiko yang diidentifikasi matriks (Exports, CartService, Membership/FCM, composable tersisa, journey negatif), (4) Infection mutation testing terbatas `app/Services/Orders` + `app/Services/Rewards`.

**Tech Stack:** PHPUnit 11.5 (pcov driver, clover report), Python `scripts/coverage_gate.py` (stdlib saja), GitHub Actions `setup-php` coverage pcov, Vitest v8 coverage, Infection (mutation).

**Spec:** `docs/refactor/04-testing-piramida.md` (piramida & journey kritis) + keputusan pengguna 2026-12-16 menyetujui pendekatan profesional berbasis risiko (bukan kejar 100%).

## Global Constraints

- Suite PHP berjalan di MySQL schema `testing` (Sail lokal, service CI) — queries memakai SQL MySQL-only.
- Ratchet coverage hanya boleh naik; floor awal = baseline terukur dikurangi ±1 poin (toleransi variasi driver), bukan angka politis.
- E2E dilarang `waitForTimeout` (kecuali sampling di dalam `expect.poll`); semua assertion web-first.
- Gate CI read-only: `vendor/bin/pint --test`, Prettier check, ESLint check, `vue-tsc` harus tetap 0 error.
- Jangan pernah menghapus/rename `storage/`; `Dokumentasi Aplikasi.pdf` tetap untracked (`git add -A -- ':!Dokumentasi Aplikasi.pdf'`).
- Test baru mengikuti pola yang ada (domain test di `tests/Feature/Domain`, composable test di samping sumber, journey di `e2e/`); assertion pada perilaku nyata, bukan mock internal.

## Baseline Terukur (2026-12-16, PCOV, 227 test, line coverage)

| Area                 | Lines                                                                                                  | %        |
| -------------------- | ------------------------------------------------------------------------------------------------------ | -------- |
| TOTAL `app/`         | 2543/5069                                                                                              | 50.17    |
| `app/Services`       | 1256/1605                                                                                              | 78.26    |
| `app/Http`           | 733/2365                                                                                               | 30.99    |
| `app/Exports`        | 2/133                                                                                                  | **1.50** |
| `app/Models`         | 107/278                                                                                                | 38.49    |
| `app/Notifications`  | 73/234                                                                                                 | 31.20    |
| `app/Observers`      | 20/20                                                                                                  | 100      |
| `app/Repositories`   | 107/119                                                                                                | 89.92    |
| Terendah di Services | FcmService 6.12%, CartService 27.94%, MembershipService 42.31, RewardService 63.83, OrderService 90.79 |          |

PCOV tidak menyediakan branch coverage (conditionals kosong di clover); branch sensitivity modul kritis ditangani mutation testing (Task 6), bukan branch %.

## Review Focus

- `app/Exports` 1.5%: endpoint download laporan mungkin menghasilkan file rusak tanpa ada test yang mengeksekusi kelas export — file yang diunduh pengguna harus terverifikasi strukturnya.
- `CartService` 27.94%: jalur tepi sesi cart (produk terhapus dari katalog, varian berubah stok/habis) adalah tempat checkout gagal secara membingungkan di produksi.
- Ratchet bisa diakali dengan menghapus test lemah: gate coverage saja tidak cukup; PR yang menurunkan jumlah test harus terlihat di review (matrix doc + diff test count).
- Branch coverage tidak tersedia dari PCOV: regresi cabang (mis. `>=` vs `>` pada stok) hanya tertangkap mutation testing — karena itu Task 6 dibatasi pada modul uang, bukan seluruh aplikasi.
- FcmService & client eksternal lain harus selalu `Http::fake()`; test tidak boleh menembak jaringan nyata.

---

### Task 1: Script coverage gate berbasis clover

**Files:**

- Create: `scripts/coverage_gate.py`
- Test: perintah lokal terhadap `build/coverage.clover` hasil aktual + fixture clover kecil

**Interfaces:**

- Consumes: file clover PHPUnit (`--coverage-clover`), atribut `statements/coveredstatements` per `<file><metrics>`.
- Produces: `python3 scripts/coverage_gate.py <path-clover>` mencetak tabel per direktori `app/*` + exit 0/1 berdasarkan floors: TOTAL 49.0, `app/Services` 77.0, `app/Http` 30.0 (turunkan dari baseline di atas, ratchet naik seiring waktu). Dipakai Task 2 (CI) apa adanya.

- [ ] **Step 1: Tulis script** — parse clover dengan `xml.etree`, agregasi per direktori pertama di bawah `app/`, hardcode dict `FLOORS` di kepala file dengan komentar baseline + tanggal.
- [ ] **Step 2: Verifikasi lulus pada clover nyata**

Run: `python3 scripts/coverage_gate.py build/coverage.clover`
Expected: exit 0; tabel cocok baseline (TOTAL 50.17, Services 78.26, Http 30.99).

- [ ] **Step 3: Verifikasi gagal pada clover yang didoktor** — salin clover, nolkan sebagian `coveredstatements` di satu file Services, jalankan script.
      Expected: exit 1 dan pesan menyebut direktori yang jatuh di bawah floor. Buang file doktor setelahnya.
- [ ] **Step 4: Commit** — `ci(test): script coverage gate dengan floor ratchet dari baseline terukur` (file script saja; `build/` masuk gitignore di Task 2).

### Task 2: Wiring CI — PCOV + clover + gate + artefak

**Files:**

- Modify: `.github/workflows/tests.yml` (extensions tambah `pcov`, `coverage: pcov`, step run + gate + upload-artifact)
- Modify: `.gitignore` (tambah `build/` bila belum ada)

**Interfaces:**

- Consumes: `scripts/coverage_gate.py` (Task 1), flag `--coverage-clover=build/coverage.clover`.
- Produces: setiap run workflow `tests` gagal bila coverage turun di bawah floor; `coverage.clover` tersedia sebagai artefak 14 hari.

- [ ] **Step 1: Verifikasi artisan meneruskan flag coverage secara lokal**

Run: `vendor/bin/sail artisan test --filter=test_creates_order_and_deducts_stock --coverage-clover=build/coverage.clover`
Expected: test lulus dan file clover terbentuk. Bila artisan tidak meneruskan flag, workflow memakai `php vendor/bin/phpunit --coverage-clover=build/coverage.clover` langsung.

- [ ] **Step 2: Edit workflow** — pada step PHP: `extensions: ..., pcov`, `coverage: pcov`; step run memakai flag clover; step baru `Coverage gate` menjalankan script; step `Upload coverage` (`actions/upload-artifact@v4`, `if: always()`, path `build/coverage.clover`, retention 14).
- [ ] **Step 3: Verifikasi lokal ekuivalen CI** — jalankan phpunit dengan clover di Sail lalu script gate.
      Expected: keduanya hijau (sudah dibuktikan Task 1 untuk script; di sini membuktikan perintah run-nya).
- [ ] **Step 4: Commit + push PR** — `ci(test): ukur coverage PHP di CI dengan ratchet gate` (script + workflow + gitignore dalam satu PR bersama Task 1 bila berdekatan).

### Task 3: Coverage frontend terukur

**Files:**

- Modify: `package.json` (devDependency `@vitest/coverage-v8` versi selaras Vitest terpasang), config Vitest terkait (provider v8, reporter `text` + `json-summary`, include `resources/js/lib` + `resources/js/composables`)
- Modify: `.github/workflows/lint.yml` (jalankan `vitest run --coverage` pada step unit test bila struktur workflow memungkinkan tanpa memperlambat berlebihan; artefak `coverage-summary.json`)

**Interfaces:**

- Consumes: suite Vitest yang ada (71 test).
- Produces: angka baseline coverage frontend yang dilaporkan di CI; floor diputuskan dari angka itu (Step 2), bukan ditebak.

- [ ] **Step 1: Pasang `@vitest/coverage-v8`** (`npm i -D @vitest/coverage-v8`), jalankan `npx vitest run --coverage` lokal, catat % untuk `lib/` dan `composables/`.
- [ ] **Step 2: Tetapkan floor** = baseline Step 1 dikurangi ±2 poin, tulis di config workflow/env dengan komentar tanggal baseline. Bila coverage run memperlambat CI lebih dari ±2×, batasi include ke `lib` + `composables` saja (bukan seluruh `resources/js`).
- [ ] **Step 3: Verifikasi** — `npm run test:unit` tetap hijau dengan flag coverage; `npm run typecheck` tetap 0.
- [ ] **Step 4: Commit** — `ci(test): coverage frontend Vitest dengan floor dari baseline`.

### Task 4: Matriks ketertelusuran fitur × role × jalur

**Files:**

- Create: `docs/refactor/08-matrik-cakupan-test.md`

**Interfaces:**

- Consumes: inventaris test aktual (hasil `grep -rn "public function test" tests`, file `e2e/*.spec.ts`, file `*.test.ts`), baseline coverage Task 1/3.
- Produces: tabel per area (Auth & OTP, Catalog & harga/promo, Cart & Wishlist, Checkout & payment & stok, Rewards, Skin & Routine, Customers/Addresses, Admin orders, Admin katalog/stok, Marketing/banners, Reports/Exports, Frontend logic, E2E journeys) × role (guest/customer/super_admin/warehouse/marketing bila relevan) × jalur (happy/negatif/edge), kolom status: ter-cover (dengan referensi file test), parsial, belum. Sel "belum" menjadi daftar kerja Task 5.

- [ ] **Step 1: Inventaris** — daftar semua method test PHP + judul test frontend/E2E ke file kerja sementara.
- [ ] **Step 2: Tulis matriks** — hanya klaim yang bisa ditunjuk ke file test; area tanpa test ditulis "belum" apa adanya (termasuk Exports 1.5% dan branch coverage PCOV).
- [ ] **Step 3: Review fokus diri** — cocokkan tiap baris matriks dengan Review Focus di atas; kegagalan input yang belum punya sel (OTP salah, 2FA) wajib muncul sebagai "belum".
- [ ] **Step 4: Commit** — `docs(test): matriks ketertelusuran fitur x role x jalur dengan baseline coverage`.

### Task 5: Tutup sel kosong berisiko (TDD per kelompok)

**Files (indikator, diperinci saat eksekusi dari matriks Task 4):**

- Test: `tests/Feature/Domain/ReportExportTest.php` (perluas: eksekusi kelas `app/Exports/*` nyata, assert struktur output)
- Test: `tests/Feature/Domain/CartServiceTest.php` (perluas cabang tepi hasil temuan Task 4)
- Test: `tests/Feature/Domain/CatalogServicesTest.php`/file baru untuk MembershipService & FcmService (`Http::fake`)
- Test: `resources/js/composables/useProductForm.test.ts`, `useAddressForm.test.ts`, `useRegions.test.ts` (yang terbukti berlogika padat; composable tipis dilewat dengan catatan di matriks)
- Test: `e2e/journeys.spec.ts` (journey negatif kode OTP salah; 2FA hanya bila probing Task 4 menunjukkan jalan yang realistis, selain itu dicatat parsial)

**Interfaces:**

- Consumes: matriks Task 4 (daftar sel kosong priortas).
- Produces: coverage direktori terkait naik terukur (Exports, Services) dan sel matriks berubah status — matriks diperbarui di PR yang sama.

- [ ] **Step 1 (per kelompok): tulis test mengikuti perilaku yang diharapkan, jalankan, pastikan gagal untuk alasan yang benar** bila menemukan bug; bila perilaku sudah benar, test mengunci perilaku itu (RED hanya untuk bug — untuk kode benar, verifikasi dengan mutasi pikiran: "perubahan apa yang membuat test ini gagal?" harus bisa dijawab satu kalimat).
- [ ] **Step 2: Jalankan suite terkait hijau**, lalu suite penuh PHP (227+) dan Vitest/E2E bila disentuh.
- [ ] **Step 3: Ukur ulang coverage** direktori terkait; naikkan floor di `scripts/coverage_gate.py` bila melewati baseline lama.
- [ ] **Step 4: Commit per kelompok** (`test(<area>): ...`), PR bundel "tutup gap dari matriks".

### Task 6: Mutation testing pada Orders + Rewards

**Files:**

- Create: `infection.json5` (atau `.dist`, mengikuti versi terpasang) — `source.directories: ["app/Services/Orders", "app/Services/Rewards"]`, logs text ke `build/infection.log`, `minMsi`/`minCoveredMsi` diisi dari baseline Step 2
- Modify: `composer.json`/`composer.lock` (`infection/infection` dev), `.github/workflows/tests.yml` (job/step terpisah, awalnya report-only sebagai artefak `if: always()`)

**Interfaces:**

- Consumes: driver coverage pcov (Infection memakai coverage hasil phpunit; reuse `build/coverage.clover` bila didukung versi terpasang, selain itu Infection menghitung sendiri).
- Produces: skor MSI baseline Orders/Rewards; mutant yang selamat pada metode kritis (deduksi/pengembalian stok, perhitungan total, poin) diperbaiki dengan assertion yang lebih kuat (TDD: tambah assertion → mutant terdeteksi → hijau lagi).

- [ ] **Step 1: Pasang dan konfigurasi** (`composer require --dev infection/infection`), scope hanya dua direktori di atas.
- [ ] **Step 2: Run baseline lokal** — `vendor/bin/sail php vendor/bin/infection --threads=2` (sesuaikan CPU container), catat MSI + daftar mutant selamat per file. Run bisa lama; persingkat dengan `--filter` per file bila perlu untuk baseline per file.
- [ ] **Step 3: Perbaiki mutant selamat pada metode uang** dengan assertion baru (bukan mengubah kode produksi kecuali mutation mengungkap bug nyata — bila bug, tulis test regresi dulu mengikuti TDD).
- [ ] **Step 4: Tetapkan `minMsi`** = baseline pasca-perbaikan dikurangi ±2 poin; CI menjalankan infection sebagai artefak (gate diaktifkan pada PR berikutnya setelah stabil — dicatat di matriks).
- [ ] **Step 5: Commit** — `test(mutation): Infection pada Orders+Rewards dengan MSI baseline`.

## Execution Handoff

Pengguna telah menyetujui pendekatan ini ("ya lakukan") sehingga eksekusi berjalan native di sesi ini tanpa menunggu review tambahan; plan disimpan di `docs/superpowers/plans/2026-12-16-professional-test-coverage.md`, implementasi per task dengan commit dan PR bundel ke `develop` (Task 1-2 satu PR, Task 3-4 satu PR, Task 5 satu PR, Task 6 satu PR).
