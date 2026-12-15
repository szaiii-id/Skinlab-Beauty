## Ringkasan

<!-- Apa yang berubah dan kenapa, dalam bahasa sederhana. -->

Closes #

## Jenis perubahan

- [ ] fix (bug/security)
- [ ] refactor (struktur, tanpa ubah perilaku)
- [ ] feat (fitur baru)
- [ ] design (visual/responsif)

## Screenshot (wajib untuk perubahan UI)

| Desktop | Mobile |
|---|---|
| | |

## Checklist

- [ ] Test ditulis/diperbarui dan hijau (`php artisan test`, unit/component/E2E bila relevan)
- [ ] `vendor/bin/pint --test` dan `npm run format:check` lolos
- [ ] `npm run build` sukses
- [ ] Tidak ada emoji di UI/log, tidak ada hex hardcoded baru (pakai token)
- [ ] Tidak ada `$e->getMessage()` / detail exception yang dikirim ke user
- [ ] Tidak ada secret/token/data produksi yang ter-commit
- [ ] Dokumen terkait diperbarui (`docs/refactor/`, `AGENTS.md`) bila perilaku/struktur berubah

## Catatan review

<!-- Risiko, bagian yang sengaja belum dikerjakan, dan pertanyaan untuk reviewer. -->
