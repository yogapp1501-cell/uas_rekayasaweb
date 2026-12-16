# PerpusKu — Sistem Perpustakaan Digital

Aplikasi UAS Rekayasa Web Universitas Pamulang untuk pengelolaan katalog, anggota, peminjaman, pengembalian, denda, dan REST API perpustakaan.

## Identitas dan teknologi

- **Nama project:** `uas_rekayasaweb_251011700610`
- **Framework:** Laravel 12, PHP 8.2+
- **Database:** MySQL/MariaDB (SQLite tersedia untuk test)
- **UI:** Blade, CSS responsif, JavaScript Fetch API, Vite
- **API:** JSON REST `/api/v1`, autentikasi token Laravel Sanctum

## Fitur

- Login, registrasi anggota, logout, hashing password, throttle login, dan pembatasan role `admin`/`anggota`.
- Dashboard terpisah; dashboard mengambil buku terbaru dari API menggunakan Fetch API dengan status loading/error.
- CRUD buku dan kategori lengkap (pencarian, pagination, detail, validasi Form Request).
- Upload sampul JPG/PNG maksimum 2 MB melalui `Storage`; file diganti/dihapus saat data terkait berubah/dihapus.
- Data anggota dan penerbit, riwayat peminjaman/pengembalian, serta daftar denda.
- Maksimum tiga judul aktif per anggota, stok dikunci dan diubah dalam transaksi, masa pinjam 7 hari, denda Rp1.000/hari.
- API buku dengan filter/pagination, operasi admin yang dilindungi token, endpoint token dan peminjaman; JSON konsisten `success`, `message`, `data`.
- Seeder dengan satu akun admin dan sepuluh anggota, buku, kategori, serta penerbit.

## Struktur database

| Tabel | Ringkasan |
|---|---|
| `users` | Kredensial, role, dan token Sanctum |
| `anggota` | Profil anggota yang terhubung opsional ke user |
| `kategori` | Kategori unik untuk koleksi |
| `penerbit` | Data penerbit |
| `buku` | ISBN, metadata, stok, sampul; FK kategori dan penerbit |
| `peminjaman` | Header transaksi, pemilik, dan status |
| `detail_peminjaman` | Buku per pinjaman, jatuh tempo, tanggal kembali, dan denda |

ERD dapat dilihat pada [`docs/erd.svg`](docs/erd.svg). Foreign key menjaga riwayat; kategori/penerbit/buku yang masih direferensikan tidak dapat dihapus. Relasi katalog dan riwayat dimuat dengan eager loading.

## Instalasi lokal

Persyaratan: PHP 8.2+, Composer, Node.js 18+/npm, dan MySQL/MariaDB. Dari root project:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `uas_rekayasaweb_251011700610`, lalu atur `.env`:

```dotenv
APP_NAME="PerpusKu - Sistem Perpustakaan Digital"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uas_rekayasaweb_251011700610
DB_USERNAME=root
DB_PASSWORD=
FILESYSTEM_DISK=public
```

Jalankan migration, data awal, link file publik, dan frontend:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk SQLite, ubah `DB_CONNECTION=sqlite` dan gunakan `DB_DATABASE=database/database.sqlite`; pastikan file tersedia.

### Akun seeder

| Role | Email | Password |
|---|---|---|
| Admin / pustakawan | `admin@perpusku.test` | `password` |
| Anggota | `anggota1@perpusku.test` | `password` |

Ganti password contoh sebelum deployment atau penggunaan nyata. Akun-akun seeder hanya untuk lokal/demo.

## Penggunaan API

Base URL lokal: `http://127.0.0.1:8000/api/v1`.

1. `POST /auth/token` — body JSON `{ "email": "...", "password": "...", "device_name": "Postman" }`, menghasilkan personal access token.
2. `GET /buku?q=laravel&kategori_id=1&per_page=10` dan `GET /buku/{id}` — daftar/detail.
3. `POST /buku`, `PUT /buku/{id}`, `PATCH /buku/{id}`, `DELETE /buku/{id}` — admin dengan bearer token.
4. `POST /peminjaman` — anggota dengan bearer token dan JSON `{ "buku_id": 1 }`; ikut menerapkan batas pinjaman/stok.
5. `GET /peminjaman` dan `DELETE /auth/token` — riwayat terotorisasi dan pencabutan token.

Respons sukses berbentuk `{"success":true,"message":"...","data":...}`; validasi menggunakan status `422`, tanpa token `401`, role salah `403`, dan resource tidak ditemukan `404`. Impor koleksi [`docs/PerpusKu.postman_collection.json`](docs/PerpusKu.postman_collection.json) ke Postman. Variabel `base_url`, `token`, `book_id`, `category_id`, dan kredensial dapat disetel di collection/environment.

## Automated test

```bash
php artisan test
```

Test memakai `RefreshDatabase` dan mencakup login/redirect role, larangan lintas-role, create/detail buku serta sampul, format API dan penolakan akses API, batas tiga pinjaman, stok habis, pengembalian, dan penghitungan denda.

## Debugging dan keputusan perbaikan

| Gejala yang diperiksa | Akar masalah | Perbaikan |
|---|---|---|
| Risiko role atau data akun diubah melalui input massal | Form/model menerima atribut sensitif tanpa whitelist | `User::$fillable` membatasi field; registrasi menetapkan role anggota di server. |
| Katalog/riwayat berpotensi membuat query berulang | Relasi ditampilkan per baris | `with()`/`withCount()` dipakai pada daftar buku, pinjaman, anggota, penerbit, kategori; dashboard agregasi denda memakai `SUM`. |
| Dua pinjaman bersamaan dapat melewati batas/menyebabkan stok negatif | Pemeriksaan stok dan update terpisah | Transaksi mengunci baris anggota dan buku (`lockForUpdate`), mencatat detail dan mengurangi stok atomik. Pengembalian juga transactional. |
| Halaman tambah tidak terbuka pada URL `/buku/create` | Route detail berparameter dapat menangkap segmen `create` | Route resource didaftarkan sebelum route detail dinamis. |
| Composer discovery sempat gagal ketika API ditambahkan | `bootstrap/app.php` mereferensikan `routes/api.php` sebelum file tersedia | File routing API dibuat dan discovery dijalankan kembali setelahnya. |

Validasi file, FK restrict, role middleware, dan respons error API diuji untuk menghindari error 500 dan error database yang tidak ditangani.

## Deployment simulasi (VPS/hosting)

1. Arahkan domain ke document root `public/`; jangan expose root project atau `.env`.
2. Pasang PHP 8.2+ beserta `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl`, `bcmath`, `intl`, dan Composer; siapkan database MySQL.
3. Isi `.env` produksi dengan `APP_ENV=production`, `APP_DEBUG=false`, HTTPS `APP_URL`, kredensial DB yang aman, `SESSION_SECURE_COOKIE=true`, serta key baru.
4. Deploy source dan jalankan:

   ```bash
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. Berikan write permission hanya pada `storage/` dan `bootstrap/cache/`; aktifkan HTTPS, backup DB/file upload, dan rotasi log.
6. Jangan seed demo user di production. Buat akun administrator melalui prosedur deployment aman; pastikan backup dan restore diuji.

Perintah `php artisan serve` ditujukan untuk lokal/simulasi, bukan server production. Untuk VPS gunakan Nginx/Apache + PHP-FPM.

## Git

Repository disiapkan dengan commit terpisah untuk schema/auth, fitur katalog/peminjaman, API, dokumentasi/test, dan konfigurasi final. Periksa riwayat dengan `git log --oneline`.
