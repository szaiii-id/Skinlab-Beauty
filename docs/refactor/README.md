# Rencana Refactor Skinlab Beauty

Dokumen ini adalah peta kerja refactor profesional aplikasi Skinlab Beauty.
Setiap keputusan yang sudah disepakati dicatat di sini supaya sesi berikutnya
(agent atau manusia) bisa melanjutkan tanpa menebak ulang konteksnya.

## Keputusan yang sudah disepakati

| Keputusan | Pilihan |
|---|---|
| Urutan mulai | Fondasi + bug kritis dulu (PR 1 & 2), baru modularisasi, desain, hardening |
| Arah visual | **Clinical clean**: putih bersih, rose sebagai satu-satunya warna brand, tipografi tegas, kesan dermatologis |
| Strategi branch | Buat `main` (rilis) + `develop` (integrasi), PR antar-branch |
| Kedalaman security | Perbaiki temuan kritis (High/Medium) + test regresi. Bukan full audit 6 fase |
| Testing | Piramida 4 tingkat: unit, component, integration, E2E (+ WCAG/OWASP/a11y) |
| Error handling | Manusiawi untuk user, detail hanya di log, tidak ada kebocoran exception |
| Infrastruktur dev | Docker only (Sail): MySQL 8, Redis, Mailpit, queue, scheduler. Elastic dicabut |
| GitHub | MCP GitHub resmi, issue/PR/review terstruktur (lihat `07-github-workflow.md`) |

## Status dokumen

| Dokumen | Isi | Status |
|---|---|---|
| `01-fondasi-docker.md` | Docker Sail, hapus Elastic, CI sehat | Rencana PR 1 |
| `02-backend-modular-security.md` | Enum status, Policy, FormRequest, fix IDOR + temuan lain | Rencana PR 2 |
| `03-frontend-modular-desain.md` | Modular frontend, emoji→ikon, anti AI-slop, redesign clinical clean, responsif | Rencana PR 3–4 |
| `04-testing-piramida.md` | Unit/component/integration/E2E, pemetaan ke proyek Vue+Laravel, WCAG/OWASP | Rencana lintas PR |
| `05-error-handling.md` | Pesan manusiawi, katalog `lang/id/errors.php`, anti-leak, 16 titik bocor | Rencana PR 2 + 5 |
| `06-pemulihan-database.md` | Konteks kehilangan DB lama, hasil pemulihan, yang hilang permanen | Fakta (sudah terjadi) |
| `07-github-workflow.md` | MCP GitHub, branch `main`/`develop`, issue/PR/review, templates | Rencana PR 1 |
| `08-matrik-cakupan-test.md` | Ketertelusuran fitur/role/jalur ke test nyata, baseline coverage | Fakta + aturan pemeliharaan |
| `09-audit-ui-ux.md` | Audit UI/UX berbasis bukti (74 pemindaian, axe, detektor, 536 screenshot), 10 keluhan + 8 blocker | Fakta (2026-12-16) |
| `10-perbaikan-ui-ux.md` | Sistem desain, workstream A–G, PR 1–2, kriteria penerimaan, gate verifikasi | Rencana eksekusi |
| `11-panduan-bahasa-ui.md` | Nada, glosarium, jargon terlarang, pemetaan status, pola pesan | Aturan wajib |
| `../ARCHITECTURE.md` | Alur aplikasi saat ini (user, admin, eksternal) + blocker | Fakta (kondisi sekarang) |
| `../../PRODUCT.md` | Konteks produk untuk pekerjaan desain | Fakta + target desain |
| `../../DESIGN.md` | Brief visual clinical clean (target, belum diterapkan) | Target PR 4 |
| `../../AGENTS.md` | Instruksi ringkas untuk agent sesi berikutnya | Fakta (sudah ditulis) |

## Roadmap 6 PR

Urutan penting: fondasi dan keamanan dulu, baru struktur, baru wajah.

1. **PR 1 — Fondasi**: Docker-only dev, cabut Elasticsearch, CI yang benar-benar jalan, `vue-tsc` + PHPStan di CI, `main`/`develop`, MCP GitHub.
2. **PR 2 — Backend modular + security kritis**: enum status, FormRequest, Policy, service extraction, fix IDOR #1–#3, test integration.
3. **PR 3 — Frontend modular**: pecah halaman raksasa, `lib/format.ts`, `lib/order-status.ts`, hapus dead code, emoji→Lucide, hapus AI-slop & hex hardcoded.
4. **PR 4 — Desain clinical clean**: token di `app.css`, redesign permukaan utama, responsif desktop/mobile, audit WCAG 2.2 AA.
5. **PR 5 — Hardening**: rotasi password, CSP/header, rate-limit endpoint publik, validasi upload, katalog error lengkap.
6. **PR 6 — Kualitas & performa**: `strict_types`, PHPStan level naik, index DB, N+1, E2E penuh. Performance/load test di staging, terpisah dari piramida (lihat `04-testing-piramida.md`).

Setiap PR: satu branch `refactor/<area>`, satu issue, checklist di template PR, CI hijau, review, lalu merge. Satu PR tidak mencampur refactor struktur dengan redesign visual.

## Guardrails

- `storage/` **tidak pernah dihapus/ditulis ulang** — satu-satunya salinan gambar asli. Baca `06-pemulihan-database.md` sebelum menyentuh data.
- Dump `database/exports/*.sql` adalah baseline pemulihan; jangan timpa, buat file baru per export.
- Jangan commit `.env`, token, atau `Dokumentasi Aplikasi.pdf` sebelum dicek isinya.
- Setiap perbaikan bug wajib disertai test regresi di tingkat yang tepat (lihat `04-testing-piramida.md`).
- Verifikasi tiap fase: test hijau → `npm run build` → screenshot desktop+mobile → baru lanjut.

## Kondisi awal (baseline audit)

- Branch aktif `Szaiii`, HEAD `9c64653`. Worktree dirty karena pekerjaan pemulihan (`RecoveredProductSeeder`, `database/exports/`, `database/recovery/`).
- Frontend: 237 file Vue, 26.589 baris, 67 komponen flat. Halaman terberat `Admin/Orders/Index.vue` (1.060 baris).
- Backend: 142 file PHP, 0 `strict_types`, 13 file test, 33 test gagal karena Elastic mati.
- Database aktif adalah hasil pemulihan: 100 produk placeholder, 0 user/order/banner/review. Detail di `06-pemulihan-database.md`.
