---
name: Refactor
about: Perbaikan struktur/kualitas tanpa mengubah perilaku (atau dengan perubahan perilaku eksplisit)
title: "refactor: "
labels: refactor
---

## Masalah sekarang

<!-- Bukti konkret: file, jumlah, perilaku. Contoh: halaman 1.060 baris, duplikasi, status string tersebar. -->

## Lingkup

-

## Di luar lingkup

<!-- Agar PR tetap kecil dan bisa di-review. -->

## Kriteria selesai

- [ ] Perilaku keluar identik (atau perbedaan perilaku ditulis eksplisit di sini)
- [ ] Test menyertai: unit / component / integration / E2E (sebutkan)
- [ ] `vendor/bin/pint --test`, `npm run format:check`, `php artisan test`, `npm run build` hijau
- [ ] Tidak ada emoji UI baru, hex hardcoded baru, atau `getMessage()` ke user
- [ ] Screenshot sebelum/sesudah untuk perubahan UI (desktop + mobile)

## Rencana induk

`docs/refactor/README.md` — PR ke-berapa:
