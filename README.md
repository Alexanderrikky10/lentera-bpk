# LENTERA

**Lensa Tren dan Analisis Pemberitaan** — aplikasi arsip, analisis, tren, dan clustering pemberitaan untuk **BPK RI Perwakilan Provinsi Kalimantan Barat**. Dibangun dengan Laravel 13, Tailwind CSS 4, Alpine.js, dan Chart.js.

| Dokumen | Isi |
| --- | --- |
| `README.md` | Cara memasang, menjalankan, dan merawat aplikasi |
| `PRD.md` | Spesifikasi produk, aturan data, panduan desain, dan tahapan |
| `PROGRESS.md` | Status pekerjaan, keputusan yang disepakati, bukti test, dan catatan risiko |
| `AGENTS.md` / `CLAUDE.md` | Panduan bawaan untuk agen pengkode (Laravel Boost tidak dipasang sesuai keputusan proyek) |

## Fitur Utama

- **Monitoring Berita** — arsip pemberitaan dengan pencarian, filter tanggal/media/kategori/isu, tambah/ubah/hapus (soft delete) + pemulihan, deduplikasi URL (SHA-256), dan ekspor CSV yang aman dari formula injection.
- **Dashboard** — KPI, grafik tren 12 bulan, grafik kategori, top 5 isu & media, serta 10 berita terbaru; semua angka mengikuti filter.
- **Analisis** — peringkat isu, kategori, dan media pada periode terpilih; klik baris membuka arsip terfilter beserta periode.
- **Trend Berita** — granularitas harian/mingguan/bulanan, pembanding periode sebelumnya, dan 5 isu dengan kenaikan terbesar.
- **Clustering** — TF-IDF + cosine similarity + agglomerative average linkage (PHP murni, tanpa Python/API eksternal), label 3 kata, hasil terakhir disimpan.
- **Kelola Kategori & Pengguna** — kategori untuk Superuser/Admin, akun hanya untuk Superuser.
- **Halaman publik & mode pemantau** — beranda, arsip, analisis, trend, dan clustering read-only tanpa login.

## Peran & Hak Akses

| Peran | Login | Hak akses |
| --- | --- | --- |
| **Superuser** | Ya | Semua hak Admin + kelola akun (`/users`) + hapus permanen berita yang sudah di-soft delete |
| **Admin** | Ya | Dashboard, Monitoring Berita (CRUD, pulihkan, ekspor CSV), Analisis, Trend, Clustering, kelola kategori |
| **Pemantau** | Tidak | Halaman publik read-only: beranda, arsip, analisis, trend, clustering. Tanpa aksi tulis/ekspor dan tanpa berita terhapus |

- Login **satu halaman** memakai **username** (bukan email), dibatasi **5 percobaan per menit** per username + IP.
- Tidak ada registrasi mandiri; akun dibuat lewat seeder atau halaman **Pengguna** oleh Superuser.
- Otorisasi diperiksa di server (middleware peran + FormRequest), bukan sekadar menyembunyikan tombol.

## Teknologi

| Lapisan | Versi / Catatan |
| --- | --- |
| PHP | 8.3.8 (minimal `^8.3`) |
| Laravel | 13.45.0 |
| Basis data | MySQL 8.0.30 (Laragon); test memakai SQLite in-memory |
| Frontend | Blade, Vite 8, Tailwind CSS 4, Alpine.js 3.15, Chart.js 4.5 |
| Test | Pest 4 — **164 test / 800 asersi** (per 12 September 2026) |
| Zona waktu / locale | `Asia/Pontianak` / `id` |

## Prasyarat

- PHP **8.3+** dengan ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`).
- Composer 2.
- Node.js 20+ dan npm.
- MySQL 8 (Laragon di Windows) atau MySQL/MariaDB lain yang kompatibel.

Periksa cepat:

```powershell
php -v
composer -V
node -v
npm -v
```

---

## Instalasi Lokal (Windows + Laragon)

### 1. Jalankan MySQL

Di Laragon, klik **Start All** (MySQL 8.0.30). Bila MySQL dijalankan manual dari terminal:

```powershell
Start-Process 'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqld.exe' `
  -ArgumentList '--defaults-file=C:\laragon\bin\mysql\mysql-8.0.30-winx64\my.ini' `
  -WindowStyle Hidden
```

Buat database (sekali saja):

```powershell
mysql -u root -e "CREATE DATABASE IF NOT EXISTS lentera CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 2. Siapkan aplikasi

```powershell
composer install
copy .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env` (default Laragon `root` tanpa password):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lentera
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi + akun awal + kategori (2 akun, 5 kategori):

```powershell
php artisan migrate --seed --force
```

### 3. Build aset & jalankan

```powershell
npm install
npm run build
php artisan serve
```

Buka **http://localhost:8000**.

Untuk pengembangan dengan hot reload, jalankan dua terminal:

```powershell
php artisan serve   # terminal 1
npm run dev         # terminal 2
```

Alternatif satu perintah (server + Vite + queue listener): `composer run dev`.

> Catatan font: saat `npm run dev`, font Instrument Sans dari Vite dev server tidak dimuat (keterbatasan plugin), sehingga browser memakai font sistem. Jalankan `npm run build` untuk tipografi yang sama dengan produksi.

## Konfigurasi `.env` Penting

| Variabel | Nilai untuk proyek ini | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `LENTERA` | Nama aplikasi |
| `APP_ENV` | `local` (dev) / `production` (server) | Menentukan perilaku aplikasi |
| `APP_DEBUG` | `true` (dev) / **`false` (produksi)** | Jangan pernah `true` di produksi |
| `APP_URL` | `http://localhost:8000` | Harus sesuai URL sebenarnya |
| `APP_TIMEZONE` | `Asia/Pontianak` | Zona waktu tampilan & tanggal |
| `APP_LOCALE` | `id` | Bahasa antarmuka |
| `DB_*` | `mysql` / `lentera` | Koneksi basis data |
| `SESSION_DRIVER` | `database` | Sesi disimpan di tabel `sessions` |
| `CACHE_STORE` | `database` | Cache berbasis tabel `cache` |
| `SUPERUSER_*` / `ADMIN_*` | lihat tabel akun | Dipakai `UserSeeder` saat pertama kali |

Setelah mengubah `.env` pada server yang memakai cache konfigurasi, jalankan:

```powershell
php artisan config:clear
php artisan optimize
```

## Akun Awal (Seeder)

`php artisan migrate --seed --force` membuat akun berikut (nilai bisa diubah lewat `.env` sebelum seed):

| Peran | Username | Email | Kata sandi awal |
| --- | --- | --- | --- |
| Superuser | `superuser` | `superuser@lentera.test` | `password` |
| Admin | `admin` | `admin@lentera.test` | `password` |

- Login memakai **username**; email hanya data akun dan tidak bisa dipakai untuk masuk.
- **Ganti kata sandi default** sebelum aplikasi dipakai produksi (menu **Pengguna** → Ubah, atau ubah `SUPERUSER_PASSWORD`/`ADMIN_PASSWORD` **sebelum** seed pertama).
- `UserSeeder` memakai `firstOrCreate`, sehingga menjalankan ulang seeder tidak menimpa akun yang sudah ada.

## Data Contoh (Hanya Lokal)

`DatabaseSeeder` hanya membuat akun awal + kategori. Data contoh 3 berita terpisah:

```powershell
php artisan db:seed --class=LocalSampleSeeder --force
```

- **Tidak berjalan di produksi**: bila `APP_ENV=production`, seeder berhenti dengan pesan dan tidak membuat data.
- **Idempoten**: URL yang sudah ada dilewati, jadi aman dijalankan berulang.
- Membersihkan seluruh data (akun + kategori dibuat ulang): `php artisan migrate:fresh --seed` — **menghapus semua data**, hanya untuk lokal.

## Perintah Harian

| Kebutuhan | Perintah |
| --- | --- |
| Menjalankan aplikasi | `php artisan serve` |
| Hot reload aset | `npm run dev` |
| Build aset produksi | `npm run build` |
| Semua test | `vendor\bin\pest` atau `composer test` |
| Satu folder/berkas test | `vendor\bin\pest tests/Feature/Security` |
| Merapikan format kode | `vendor\bin\pint` |
| Daftar rute + middleware | `php artisan route:list -v` |
| Migrasi baru | `php artisan migrate` |
| Seeder akun + kategori | `php artisan db:seed --force` |
| Seeder data contoh | `php artisan db:seed --class=LocalSampleSeeder --force` |
| Bersihkan cache config/route/view | `php artisan optimize:clear` |
| Cache produksi | `php artisan optimize` |
| Konsol interaktif | `php artisan tinker` |

## Testing & Kualitas Kode

- Pest 4 dengan database **SQLite in-memory** (`phpunit.xml`), sehingga test tidak menyentuh MySQL dan tidak membutuhkan manifest Vite (`Tests\TestCase::withoutVite()`).
- Query wajib portabel MySQL/SQLite — jangan memakai fungsi SQL khusus salah satu database.
- Status terakhir (12 September 2026): **164 test / 800 asersi lulus**, Pint PASS.
- Cakupan: autentikasi & peran, CRUD berita/kategori/pengguna, filter & agregasi, trend, clustering, halaman publik/pemantau, seeder, dan audit keamanan.

```powershell
vendor\bin\pint
vendor\bin\pest
```

## Struktur Direktori Penting

```text
app/
├─ Http/
│  ├─ Controllers/        # Dashboard, News, Analysis, Trend, Clustering, Category, User, Landing, Auth
│  ├─ Middleware/         # EnsureUserHasRole (alias "role")
│  └─ Requests/           # Validasi form & filter (News, Category, User, Clustering, Trend, Auth)
├─ Models/                # User, News, Media, Category, Issue, ClusterRun, Cluster, ClusterNews
├─ Services/              # NewsService, NewsStatsService, ClusteringService, CategoryService, UserService
├─ Support/               # IndonesianStopwords (clustering)
└─ Enums/Role.php         # superuser | admin
database/
├─ migrations/            # skema + users.username
├─ seeders/               # DatabaseSeeder (akun+kategori), LocalSampleSeeder (contoh lokal)
└─ factories/
resources/views/          # Blade: admin, pemantau (layouts.monitor), auth, landing
tests/Feature/            # Pest: Auth, News, Category, Dashboard, Analysis, Trend, Clustering, PublicMonitor, User, Seeders, Security
```

---

## Rute Penting

| Rute | Akses | Keterangan |
| --- | --- | --- |
| `GET /` | Publik | Beranda + ringkasan angka arsip |
| `GET /pemantau` · `/pemantau/berita` · `/pemantau/analisis` · `/pemantau/trend` · `/pemantau/clustering` | Publik | Mode pemantau read-only |
| `GET/POST /login` · `POST /logout` | Publik / login | Login username + rate limit |
| `GET /dashboard` | Superuser, Admin | Dashboard + filter |
| `/news` (resource) · `GET /news/export` · `POST /news/{id}/restore` | Superuser, Admin | Monitoring Berita |
| `DELETE /news/{id}/force` | **Superuser** | Hapus permanen (hanya berita yang sudah di-soft delete) |
| `GET /analysis` · `GET /trends` | Superuser, Admin | Analisis & Trend |
| `GET/POST /clustering` | Superuser, Admin | Lihat & jalankan clustering |
| `/categories` (resource) | Superuser, Admin | Kelola kategori |
| `/users` (resource) | **Superuser** | Kelola akun |

Rute internal selalu memakai middleware `auth`; aksi tulis memakai `role:superuser,admin`, sedangkan area Pengguna dan hapus permanen memakai `role:superuser`.

## Catatan Produksi

Checklist sebelum aplikasi dipakai:

1. **`.env` produksi**
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-anda`
   - `LOG_LEVEL=warning` (opsional)
   - Kredensial database produksi
2. **HTTPS & cookie**: aktifkan HTTPS, lalu set `SESSION_SECURE_COOKIE=true`. `SESSION_HTTP_ONLY` default `true`, `SESSION_SAME_SITE` default `lax`.
3. **Akun awal**: ubah `SUPERUSER_PASSWORD` dan `ADMIN_PASSWORD` **sebelum** seed pertama, atau ganti kata sandi lewat menu **Pengguna** setelah login.
4. **Migrasi**: `php artisan migrate --force` (tanpa `--seed` bila akun sudah ada).
5. **Aset**: `npm ci` lalu `npm run build` di server; arahkan document root web server ke folder `public/`.
6. **Optimasi**: `php artisan optimize` (config/route/view cache). Setelah mengubah `.env`, jalankan `php artisan config:clear` lalu `php artisan optimize`.
7. **Data contoh**: **jangan** jalankan `LocalSampleSeeder`; seeder sudah menolak berjalan saat `APP_ENV=production`.
8. **Backup**: jadwalkan dump database `lentera` dan folder `storage/` secara rutin.
9. **Hak akses file**: `storage/` dan `bootstrap/cache/` harus dapat ditulis proses web server.

Catatan keamanan (hasil audit Tahap 7c):

- Login dibatasi 5 percobaan/menit; pesan gagal tidak membedakan username salah atau sandi salah.
- CSRF aktif di semua form tulis; output Blade di-escape; ekspor CSV aman dari formula injection.
- Hapus permanen hanya untuk berita yang sudah di-soft delete dan hanya Superuser.
- Rekomendasi lanjutan yang **belum** dipasang: header CSP/`X-Frame-Options`/`Referrer-Policy` dan throttle `POST /clustering`.

## Troubleshooting

| Gejala | Penyebab & solusi |
| --- | --- |
| `SQLSTATE[HY000] [2002]` / koneksi ditolak | MySQL belum berjalan — Start All di Laragon atau jalankan `mysqld.exe` manual (lihat langkah 1) |
| `Vite manifest not found` | Aset belum dibuild — `npm run build` (atau jalankan `npm run dev`) |
| Perubahan `.env` tidak terbaca | Cache konfigurasi — `php artisan config:clear` |
| Login gagal padahal akun ada | Login memakai **username**, bukan email |
| Font berbeda saat `npm run dev` | Keterbatasan Vite dev server — gunakan `npm run build` untuk tipografi produksi |
| Test gagal karena config cache | `composer test` sudah menjalankan `config:clear`; manual: `php artisan config:clear` |
| Data contoh tidak muncul | Jalankan `php artisan db:seed --class=LocalSampleSeeder --force` dan pastikan `APP_ENV` bukan `production` |

## Catatan Pengembangan

- Alur arsitektur: **Controller → Service → Model**, validasi lewat Form Request; teks antarmuka berbahasa Indonesia, nama kode/tabel berbahasa Inggris.
- Semua agregasi statistik wajib lewat `NewsStatsService` — jangan menulis query agregat baru di controller/view.
- Laravel Boost sengaja **tidak** dipasang sesuai keputusan proyek (tanpa package tambahan di luar PRD), sehingga `AGENTS.md`/`CLAUDE.md` masih berisi panduan bawaan.
- Sebelum menutup satu tahap: `vendor\bin\pint` → `vendor\bin\pest` → `npm run build` (bila view/CSS berubah) → smoke test → perbarui `PROGRESS.md`.
- Referensi desain, aturan data, dan daftar fitur lengkap ada di `PRD.md`.

---

Aplikasi internal **BPK RI Perwakilan Provinsi Kalimantan Barat**.
