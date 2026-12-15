# PR 1 — Fondasi: Docker-Only, Cabut Elastic, CI Sehat

Tujuan: satu perintah menjalankan aplikasi, tanpa Elasticsearch, CI benar-benar jalan.

## A. Docker (Sail)

Sail sudah ada di `require-dev` (`laravel/sail ^1.41`), belum ada `compose.yaml` di repo.

Urutan eksekusi:

1. `php artisan sail:install --with=mysql,redis,mailpit` → menerbitkan `compose.yaml` dan menulis variabel Docker ke `.env`. (Terverifikasi dari dokumentasi Sail: perintah ini mem-publish compose dan memperbarui `.env`.)
2. Tambah service dari image app yang sama:
   - `queue`: `php artisan queue:work` — notifikasi `ShouldQueue` dan job `ProcessOrder` butuh worker.
   - `scheduler`: loop `php artisan schedule:run` — pengingat rutinitas jalan tiap menit (`routes/console.php:57`), pruning notifikasi harian.
3. **Redis dipertahankan.** Observer memakai `Cache::tags()` yang hanya didukung Redis/Memcached; cache database tidak mendukung tags. Bedanya sekarang Redis jalan di container, bukan bergantung layanan host.
4. **Hindari bentrok port.** Container lama `smartpass_mysql` memakai host `3306` dan menampung DB hasil pemulihan (`skinlab_beauty`, user `skinlab`). Set `FORWARD_DB_PORT=3307`, verifikasi container baru, baru container lama boleh dimatikan. Jangan hapus volume lama sebelum dump terverifikasi di container baru.
5. `public/storage` saat ini direktori kosong (bukan symlink): hapus dulu, lalu `sail artisan storage:link`, kalau tidak gambar produk 404.
6. Frontend di dalam container: `sail npm run dev` / `sail npm run build` (Node ikut di image Sail). Host hanya butuh Docker.
7. ID presiden: MySQL 8 dipilih karena dump pemulihan berasal dari MySQL 8.0.46; import ke MariaDB berisiko beda dialect dump.

Variabel `.env` untuk Docker:

```dotenv
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=skinlab_beauty
REDIS_HOST=redis
MAIL_HOST=mailpit
MAIL_PORT=1025
FORWARD_DB_PORT=3307
APP_PORT=8000
```

Pengisian data awal: impor `database/exports/skinlab_beauty-recovered-*.sql` (jangan timpa file dump lama), atau `migrate` + seeder `AdminSeeder`, `RecoveredProductSeeder`, region Laravolt. Jangan jalankan `DatabaseSeeder` membabi-buta: `UserSeeder` membuat **50.000 user dummy**.

## B. Cabut Elasticsearch (tanpa mengganti dengan yang lain dulu)

Fakta pemakaian saat audit:

- Model `Searchable`: `Product`, `Brand`, `Category`, `Order`, `User` (masing-masing punya `toSearchableArray()`; Order/User juga `searchableAs()`).
- `::search()` hanya di 3 method admin: `ProductService::searchForAdmin`, `BrandService::searchForAdmin`, `CategoryService::searchForAdmin`.
- Workaround sync tersebar: `ProductVariant::...->searchable()` bulk di `StockOpnameController:170`, `$user->searchable()` di `CreateNewUser:33`, `withoutSyncingToSearch` di `OrderController:128` dan `AdminReturnController:93`, blok `disableSearchSyncing` di `RecoveredProductSeeder`.
- Pencarian publik/instant search **sudah** query DB (`ProductRepository::searchProducts`, `getInstantSearchResult` dengan `LIKE`). Jadi user tidak berubah perilaku; hanya admin yang berubah dari fuzzy Elastic menjadi substring LIKE.

Langkah:

1. Ganti 3 `searchForAdmin()` dengan query Eloquent: `where('name','like',"%{$q}%")` + relasi yang sama (`with(['category','brand'])->withCount('variants')` untuk produk, `withCount('products')` untuk brand), tetap `latest()->paginate()`.
2. Hapus trait `Searchable`, import, `toSearchableArray()`, `searchableAs()` dari 5 model.
3. Hapus semua pemanggilan `searchable()` / `withoutSyncingToSearch()` / `disableSearchSyncing()` di controller, action, seeder.
4. Hapus `config/elastic.scout_driver.php`, `config/elastic.client.php`, `config/scout.php`; hapus `SCOUT_DRIVER` dari `.env`/`.env.example`.
5. `composer remove babenkoivan/elastic-scout-driver babenkoivan/elastic-migrations elasticsearch/elasticsearch laravel/scout` (Scout dicabut karena tidak ada lagi model yang memakainya).
6. Verifikasi: `grep -ri "elastic\|Searchable\|::search(\|searchable()" app config database routes` harus kosong di luar `database/exports/` dan `bootstrap/cache/`.

Trade-off yang diterima: hilang toleransi typo & ranking relevansi Elastic. Untuk katalog ±100 produk tidak terasa. Jalur upgrade nanti: service Meilisearch ringan di Docker + Scout lagi, bila katalog membesar.

Alternatif yang **ditolak**: cukup `SCOUT_DRIVER=collection`. Scout tetap menyinkronkan semua model di memori dan semantik wildcard-nya (`"*{$q}*"`) berubah; lebih rapuh daripada query DB langsung.

## C. CI yang benar-benar menegakkan kualitas

Kondisi sekarang: workflow hanya trigger `develop`/`main` padahal HEAD `Szaiii`; lint workflow menjalankan Pint/Prettier mode tulis (tidak pernah gagal soal style) dan punya `contents: write`.

Target CI (push/PR ke `develop` dan `main`):

1. `composer install` + `npm ci`
2. `vendor/bin/pint --test`
3. `npm run format:check`
4. `npm run lint` — **tanpa** `--fix` di CI (tambah script `lint:check` atau panggil `eslint .` langsung)
5. Typecheck: `vue-tsc --noEmit` (dep baru), PHPStan (dep baru `larastan`, mulai level 2 lalu naik)
6. `npm run build`
7. `php artisan test` — setelah Elastic dicabut, 33 kegagalan lingkungan seharusnya hilang; yang tersisa adalah kegagalan nyata
8. `composer audit` + `npm audit` (mode report dulu, lalu fail-on-high)
9. E2E Playwright di job terpisah (lihat `04-testing-piramida.md`)

Hapus permission `contents: write` dari workflow lint untuk PR dari fork/branch fitur.

## D. Kriteria selesai PR 1

- [ ] `sail up -d` dari checkout bersih, `/up` sehat, home tampil, gambar produk tampil.
- [ ] Login admin berhasil; pencarian admin "azarine" mengembalikan hasil; simpan produk tidak error.
- [ ] `grep` elastic bersih; `php artisan test` tanpa kegagalan bertema Elastic.
- [ ] CI jalan di PR contoh dan menampilkan status check.
- [ ] Container `smartpass_mysql` lama belum dihapus sampai dump terverifikasi di MySQL Sail.
