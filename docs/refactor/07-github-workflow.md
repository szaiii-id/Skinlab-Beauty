# Workflow GitHub: MCP, Branch, Issue, PR, Review

Repo: `szaiii-id/Skinlab-Beauty` (remote SSH `git@github.com:szaiii-id/Skinlab-Beauty.git`, autentikasi SSH terverifikasi: `Hi szaiii-id!`). Branch default saat ini **`Szaiii`** (HEAD `9c64653`); CI lama hanya trigger `develop`/`main` sehingga tidak pernah jalan di branch default.

## A. MCP GitHub resmi (OpenCode)

Token pemilik proyek tersedia di `/home/z-code/.secrets/github-pat-skinlab` (permission `600`, 93 byte — format fine-grained PAT). **Token tidak pernah ditulis ke config**, hanya dibaca saat server MCP start lalu diteruskan sebagai env ke container.

Konfigurasi untuk `/home/z-code/.config/opencode/opencode.jsonc` (di dalam `mcp`, pola sama dengan server lain yang sudah ada) — diverifikasi dari dokumentasi resmi `github/github-mcp-server`:

```jsonc
"github": {
  "type": "local",
  "command": ["sh", "-c",
    "export GITHUB_PERSONAL_ACCESS_TOKEN=\"$(cat /home/z-code/.secrets/github-pat-skinlab)\"; exec docker run -i --rm -e GITHUB_PERSONAL_ACCESS_TOKEN -e GITHUB_TOOLSETS=repos,issues,pull_requests,actions ghcr.io/github/github-mcp-server"
  ],
  "disabled": false
}
```

Catatan:

- `-e GITHUB_PERSONAL_ACCESS_TOKEN` tanpa nilai = meneruskan env dari proses shell (pola dokumen resmi `claude mcp add ... -- docker run -e GITHUB_PERSONAL_ACCESS_TOKEN`). Jangan hardcode token di JSON.
- Toolset dipilih sempit (`repos,issues,pull_requests,actions`) — tambah `code_security` hanya bila perlu. Alternatif remote hosted: `https://api.githubcopilot.com/mcp/` dengan header `Authorization: Bearer <token>` (tidak dipakai di sini agar token tidak perlu dikirim ke layanan remote untuk pekerjaan lokal).
- Scope token yang dibutuhkan (fine-grained PAT khusus repo ini, prinsip least-privilege): **Contents: RW** (branch/commit review), **Issues: RW**, **Pull requests: RW**, **Actions: RO**, **Metadata: RO**. Tanpa scope `Workflows` kecuali akan mengubah workflow file lewat MCP (perubahan workflow dikerjakan lewat git normal).
- Jika token invalid/expired: periksa file masih ada & permission `600`, token belum dicabut di GitHub Settings → Developer settings → Fine-grained tokens. Jangan membuat token baru tanpa persetujuan pemilik.
- `gh` CLI **tidak terpasang** di mesin ini (`gh not found`). Operasi GitHub dilakukan lewat MCP + `git` SSH. Memasang `gh` adalah opsional, bukan prasyarat.

## B. Struktur branch: `main` + `develop`

Keputusan pemilik: buat `main` (rilis, selalu bisa deploy) dan `develop` (integrasi harian).

1. Dari `Szaiii` yang terbukti jalan: buat `main`, lalu `develop` dari `main`.
2. Semua pekerjaan refactor: branch pendek `refactor/<area>` atau `fix/<area>` dari `develop` → PR ke `develop`.
3. Rilis: PR `develop` → `main` (merge commit, bukan squash buta agar jejak fase terbaca).
4. Setelah `main` ada: ubah branch default repo ke `main` di Settings GitHub, baru `Szaiii` boleh diarsipkan/dihapus setelah PR migrasi merge. Jangan hapus `Szaiii` sebelum `develop` terbukti hijau.
5. CI dipicu push/PR ke `develop` dan `main` saja (lihat `01-fondasi-docker.md`).

## C. Issue

Satu issue per PR refactor (6 issue roadmap) + issue terpisah per temuan security di `02-backend-modular-security.md` (IDOR tracking, endpoint publik, shared props admin, trustProxies, password default). Label usulan: `refactor`, `security`, `frontend`, `backend`, `testing`, `design`, `docker`, `good first issue` seperlunya.

Template sudah dibuat di repo:

- `.github/ISSUE_TEMPLATE/bug_report.md`
- `.github/ISSUE_TEMPLATE/feature_request.md`
- `.github/ISSUE_TEMPLATE/refactor.md`
- `.github/PULL_REQUEST_TEMPLATE.md`

Isi wajib issue refactor: masalah sekarang (dengan bukti file/angka), lingkup, di luar lingkup, kriteria selesai, test yang menyertai.

## D. Pull Request & review

- Judul conventional: `refactor(order): enum status + policy`, `fix(security): IDOR tracking`, `feat(design): token clinical clean`.
- Body PR memakai template: ringkasan, issue terkait (`Closes #n`), screenshot desktop+mobile untuk perubahan UI, daftar check (test, build, format:check, pint --test, tidak ada emoji/hex baru, tidak ada `getMessage()` ke user).
- Review: jalankan skill `requesting-code-review` pada diff sebelum minta review; komentar review tindak lanjuti lewat MCP (toolset `pull_requests`) — balas tiap thread, jangan resolve sebelum perubahan diverifikasi.
- Branch protection (diatur pemilik repo di Settings setelah `main`/`develop` ada): wajib PR, wajib status check hijau (CI PR 1), wajib 1 approval, larang force-push & delete branch yang dilindungi. CODEOWNERS ditambahkan bila repo multi-kontributor.

## E. Urutan eksekusi di GitHub

1. MCP aktif & terbukti bisa membaca repo (`get_file_contents`/list issues kosong sebagai smoke test baca).
2. Buat branch `main` + `develop`; PR pertama (`develop` → `main` jika perlu menyamakan) kecil dan hanya isi struktur branch + workflow CI yang diperbaiki.
3. Buat 6 issue roadmap + issue security; tautkan silang ke dokumen di `docs/refactor/`.
4. PR 1 fondasi dikerjakan di `refactor/fondasi-docker` menuju `develop`.
