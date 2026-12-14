<div align="center">

# LENTERA

**Lensa Tren dan Analisis Pemberitaan**

Arsip, analisis, tren, dan clustering pemberitaan<br>
**BPK RI Perwakilan Provinsi Kalimantan Barat**

[![Laravel](https://img.shields.io/badge/Laravel-13.45-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Pest](https://img.shields.io/badge/Tests-254_passed-2E7D32?style=flat-square)](https://pestphp.com)
[![Status](https://img.shields.io/badge/Status-Selesai-004AAD?style=flat-square)](PROGRESS.md)

[Spesifikasi Produk](PRD.md) · [Status Pekerjaan](PROGRESS.md) · [Panduan Pengembangan](AGENTS.md)

</div>

> [!NOTE]
> Aplikasi internal untuk memantau pemberitaan BPK RI Perwakilan Provinsi Kalimantan Barat. Login memakai **username** (bukan email) dan tidak ada registrasi mandiri — akun dibuat oleh Superuser.

## Daftar Isi

- [Sorotan](#sorotan)
- [Peran dan Akses](#peran-dan-akses)
- [Mulai Cepat](#mulai-cepat)
- [Perintah Harian](#perintah-harian)
- [Teknologi](#teknologi)
- [Keamanan](#keamanan)
- [PWA (Instal & Offline)](#pwa-instal--offline)
- [Checklist Produksi](#checklist-produksi)
- [Dokumentasi](#dokumentasi)

## Sorotan

| | Fitur | Ringkasan |
| :---: | --- | --- |
| 📰 | **Monitoring Berita** | CRUD arsip, filter tanggal/media/kategori/isu, soft delete + halaman **Berita Terhapus**, deduplikasi URL (SHA-256), dan unduh dokumen Word (`.docx`) berformat kertas A4. |
| 📊 | **Dashboard** | KPI, tren 12 bulan, distribusi kategori, top 5 isu & media, serta 10 berita terbaru — semuanya mengikuti filter. |
| 🏆 | **Analisis** | Peringkat isu, kategori, dan media beserta persentase; klik baris membuka arsip terfilter. |
| 📈 | **Trend Berita** | Harian/mingguan/bulanan, pembanding periode sebelumnya, dan 5 isu dengan kenaikan terbesar. |
| 🧠 | **Clustering** | TF-IDF + cosine similarity + agglomerative average linkage; label 3 kata; maksimal 500 berita; hasil terakhir disimpan. |
| 🗂️ | **Lensa** | Galeri dokumentasi per tahun/bulan (dropdown tahun **2000–sekarang**): 12 kartu bulan, folder + deskripsi, unggah foto/video, kategori kegiatan (tambah via AJAX + **halaman kelola kategori**), serta **tampilan pemantau read-only**; berkas disimpan privat. |
| 🌐 | **Publik & Pemantau** | Beranda dengan 5 berita terbaru serta arsip, analisis, trend, dan clustering **read-only tanpa login**. |
| 👥 | **Akun & Peran** | Superuser mengelola akun, menonaktifkan akun (login & sesi langsung dicabut), serta menghapus permanen berita. |
| 🔎 | **Pencarian global** | Topbar mencari berita, kategori, media, isu, folder/dokumentasi Lensa, dan akun (khusus Superuser), dengan **“Lihat semua” + halaman hasil terpaginasikan** per jenis. |
| 🔐 | **Keamanan** | CSRF, rate limit login, otorisasi peran, escape Blade, header keamanan + CSP, throttle clustering, serta **halaman error kustom** 403/404/419/429/500/503 yang tidak membocorkan detail internal. |
| 📲 | **PWA** | Dapat **dipasang** di Android/desktop/iOS, halaman publik & pemantau tetap terbaca saat **offline**, area admin selalu network-only, dan pembaruan service worker memberi notifikasi muat ulang. |

## Peran dan Akses

| Peran | Login | Hak akses |
| :--- | :---: | --- |
| 🟦 **Superuser** | ✅ | Semua hak Admin + kelola akun (`/users`, termasuk aktif/nonaktif) + hapus permanen berita yang sudah di-soft delete |
| 🟨 **Admin** | ✅ | Dashboard, Monitoring Berita, Analisis, Trend Berita, Clustering, **Lensa**, dan kelola kategori |
| ⚪ **Pemantau** | — | Halaman publik read-only: beranda, arsip berita, analisis, trend, clustering, dan **Lensa** (galeri dokumentasi) |

Login memakai satu halaman (`/login`) dengan **username**, dibatasi **5 percobaan per menit** per username + IP. Otorisasi diperiksa di server (middleware peran + FormRequest), bukan sekadar menyembunyikan tombol.

## Mulai Cepat

### Prasyarat

- PHP **8.3+** dengan ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`)
- Composer **2**
- Node.js **20+** dan npm
- MySQL **8** (Laragon di Windows) atau MySQL/MariaDB kompatibel

Pastikan semuanya tersedia:

```powershell
php -v
composer -V
node -v
npm -v
```

### 1) Siapkan database

Di Laragon klik **Start All**. Jika MySQL dijalankan manual:

```powershell
Start-Process 'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqld.exe' `
  -ArgumentList '--defaults-file=C:\laragon\bin\mysql\mysql-8.0.30-winx64\my.ini' `
  -WindowStyle Hidden
```

Buat database (sekali saja; gunakan terminal Laragon atau path penuh `mysql.exe`):

```sql
CREATE DATABASE lentera CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2) Pasang aplikasi

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed --force
```

> **Linux/macOS:** ganti `copy` dengan `cp` dan gunakan `./vendor/bin/...` untuk perintah vendor.

### 3) Build aset & jalankan

```powershell
npm install
npm run build
php artisan serve
```

Buka **http://localhost:8000**.

> [!TIP]
> Untuk pengembangan dengan hot reload, jalankan `php artisan serve` dan `npm run dev` di dua terminal — atau satu perintah `composer run dev`. Server dev Vite selalu berjalan di **`http://127.0.0.1:5173`** (bukan `[::1]`) agar aset dev tidak diblokir CSP.

<details>
<summary><strong>⚙️ Konfigurasi <code>.env</code> penting</strong></summary>

| Variabel | Nilai | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `LENTERA` | Nama aplikasi |
| `APP_ENV` | `local` / `production` | Lingkungan aplikasi |
| `APP_DEBUG` | `true` (dev) / **`false` (produksi)** | Jangan pernah `true` di produksi |
| `APP_URL` | `http://localhost:8000` | Sesuaikan dengan URL sebenarnya |
| `APP_TIMEZONE` | `Asia/Pontianak` | Zona waktu tampilan & tanggal |
| `APP_LOCALE` | `id` | Bahasa antarmuka |
| `DB_CONNECTION` / `DB_DATABASE` | `mysql` / `lentera` | Koneksi basis data |
| `SESSION_DRIVER` | `database` | Sesi disimpan di tabel `sessions` |
| `CACHE_STORE` | `database` | Cache berbasis tabel `cache` |
| `SUPERUSER_*` / `ADMIN_*` | lihat tabel akun | Dipakai `UserSeeder` saat pertama kali |

Setelah mengubah `.env` pada server yang memakai cache konfigurasi:

```powershell
php artisan config:clear
php artisan optimize
```

</details>

<details>
<summary><strong>👤 Akun awal & data contoh</strong></summary>

`php artisan migrate --seed --force` membuat akun berikut (nilai bisa diubah lewat `.env` sebelum seed):

| Peran | Username | Email | Kata sandi awal |
| --- | --- | --- | --- |
| Superuser | `superuser` | `superuser@lentera.test` | `password` |
| Admin | `admin` | `admin@lentera.test` | `password` |

> [!WARNING]
> Ganti kata sandi default sebelum produksi — melalui menu **Pengguna → Ubah**, atau ubah `SUPERUSER_PASSWORD`/`ADMIN_PASSWORD` **sebelum** seed pertama. `UserSeeder` memakai `firstOrCreate` sehingga seed ulang tidak menimpa akun yang ada.

**Data contoh (hanya lokal):**

```powershell
php artisan db:seed --class=LocalSampleSeeder --force
```

- Tidak dipanggil `DatabaseSeeder`; hanya berjalan manual.
- Otomatis dilewati bila `APP_ENV=production`.
- **Idempoten** — URL yang sudah ada tidak diduplikasi.
- `php artisan migrate:fresh --seed` menghapus seluruh data dan membuat ulang akun + kategori.

</details>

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

## Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Backend | PHP 8.3.8 · Laravel 13.45.0 |
| Basis data | MySQL 8.0.30 (Laragon); test memakai SQLite in-memory |
| Frontend | Blade · Vite 8 · Tailwind CSS 4 · Alpine.js 3.15 · Chart.js 4.5 |
| Animasi publik | GSAP 3.15 · Motion 15 · Lenis 1.3 (hanya beranda, login, pemantau) |
| PWA | Manifest + service worker vanilla (`public/manifest.webmanifest`, `public/sw.js`, `resources/js/pwa.js`) |
| Test | Pest 4 — **272 test / 1310 asersi** |
| Zona waktu / locale | `Asia/Pontianak` / `id` |
| Pola arsitektur | Controller → Service → Model; semua agregasi lewat `NewsStatsService` |

Aset dibuat dengan `npm run build` (font Instrument Sans di-self-host di `resources/fonts`). Halaman publik memakai `resources/js/public-motion.js`; panel admin memakai `resources/js/app.js` saja. Semua layout juga memuat `resources/js/pwa.js` (registrasi service worker, prompt instal, banner offline).

## Keamanan

- **Login** dibatasi 5 percobaan/menit; pesan gagal tidak membedakan username salah atau sandi salah.
- **Akun nonaktif** tidak bisa login dan sesi yang sedang berjalan langsung dicabut pada request berikutnya.
- **CSRF** aktif di semua form tulis; output Blade di-escape; URL berita hanya `http`/`https`.
- **Otorisasi** diperiksa di server (middleware peran + FormRequest); Admin tidak bisa membuka area Superuser.
- **Unduh Word (`.docx`)** dibangun sebagai OOXML tanpa pustaka tambahan; seluruh teks di-escape (`&`, `<`, `>`, kutip) sehingga tidak bisa disisipi markup.
- **Hapus permanen** hanya untuk berita yang sudah di-soft delete dan hanya Superuser.
- **Header keamanan** global: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, CSP, dan HSTS saat HTTPS.
- **Throttle clustering** 5 percobaan/menit untuk mencegah beban CPU berulang.

> [!NOTE]
> CSP masih mengizinkan `'unsafe-inline'`/`'unsafe-eval'` karena Alpine.js dan konfigurasi Chart.js ditulis inline. Peningkatan opsional: CSP berbasis nonce.

- **PWA tidak menyimpan data privat**: service worker hanya meng-cache aset statis dan halaman **publik/pemantau read-only**. Navigasi admin, unduh Word, pencarian, dan berkas Lensa privat selalu langsung ke jaringan (bila offline dialihkan ke `/offline`).
- **CSP** memuat `worker-src 'self'` dan `manifest-src 'self'` sehingga service worker hanya boleh dari origin aplikasi.
- **Origin Vite dev** (`npm run dev`) dibaca dari `public/hot` lewat `App\Support\ViteDevServer`, tetapi **host IPv6 diabaikan** karena Chromium menganggap `http://[::1]:5173` sumber CSP **tidak valid** (satu token tidak valid membuat seluruh `style-src`/`script-src` ditolak). Server dev karena itu dikunci ke **`127.0.0.1:5173`** (`strictPort`) di `vite.config.js`; di produksi origin dev tidak pernah ditambahkan.

## PWA (Instal & Offline)

LENTERA adalah **Progressive Web App**: bisa dipasang seperti aplikasi dan halaman publiknya tetap terbaca saat koneksi terputus. Manifest & service worker ditulis vanilla — **tanpa package tambahan**.

| Bagian | Keterangan |
| --- | --- |
| Manifest | `/manifest.webmanifest` — `start_url` `/`, `display` standalone, `theme_color` `#004AAD`, ikon 192/512 + maskable |
| Service worker | `/sw.js` (scope `/`), versi cache `lentera-v1-*` |
| Offline | `/offline` — halaman fallback bergaya LENTERA, di-precache saat install |
| Banner & update | Banner “Anda sedang offline” + notifikasi “Versi baru LENTERA tersedia” (tombol **Muat ulang**) |

**Cara memasang**

1. Buka beranda `/` atau `/login` lewat **HTTPS** (atau `http://localhost`).
2. Klik tombol **Instal Aplikasi** yang muncul otomatis (Chrome/Edge/Android).
3. iOS/Safari: menu **Share → Add to Home Screen** (tombol install tidak tersedia di Safari).

**Perilaku saat offline**

| Area | Perilaku |
| --- | --- |
| Beranda `/`, mode pemantau `/pemantau/*` | **Network-first** — data terbaru diutamakan; bila offline memakai salinan terakhir (maks 30 halaman) atau halaman `/offline` |
| Aset `/build/*`, ikon, font | **Cache-first** — cepat dan hemat kuota |
| Admin (`/dashboard`, `/news`, `/users`, `/lensa`, `/search`, …), ekspor, berkas privat | **Network-only** — tidak pernah disimpan di perangkat |
| Request non-GET, lintas origin, `range`/`Authorization` | **Bypass** langsung ke jaringan |

**Memperbarui versi setelah deploy**

Service worker baru terpasang otomatis, lalu notifikasi “Versi baru LENTERA tersedia” muncul — klik **Muat ulang**. Jika perlu memaksa: DevTools → **Application → Service Workers → Update**, atau **Application → Storage → Clear site data**.

**Menguji manual**

1. `npm run build` lalu buka aplikasi lewat HTTPS/localhost.
2. DevTools → **Application** → cek **Manifest** (tanpa error, ikon tampil) dan **Service Workers** (`/sw.js` berstatus *activated*).
3. Mode **Offline** di tab **Network**, lalu buka `/`, `/pemantau/berita` (tetap tampil) dan `/dashboard` (dialihkan ke `/offline`).
4. Pastikan **Cache Storage** hanya berisi `lentera-v1-shell`, `lentera-v1-assets`, dan `lentera-v1-pages` — tidak ada HTML admin.

## Checklist Produksi

- [ ] `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`
- [ ] HTTPS aktif + `SESSION_SECURE_COOKIE=true`
- [ ] Ganti `SUPERUSER_PASSWORD` dan `ADMIN_PASSWORD` **sebelum** seed pertama, atau lewat menu **Pengguna**
- [ ] `php artisan migrate --force`
- [ ] `npm ci` lalu `npm run build`; arahkan document root web server ke folder `public/`
- [ ] `php artisan optimize`
- [ ] Jangan jalankan `LocalSampleSeeder` (otomatis diblokir di production)
- [ ] Backup rutin database `lentera` dan folder `storage/`
- [ ] Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis web server
- [ ] `upload_max_filesize` dan `post_max_size` PHP ≥ **50M** (untuk video Lensa)
- [ ] HSTS aktif otomatis saat request HTTPS
- [ ] **PWA aktif** — buka DevTools → Application: `/manifest.webmanifest` terbaca, `/sw.js` berstatus *activated* (butuh HTTPS)
- [ ] **Deploy Railway** — ikuti [`DEPLOY-RAILWAY.md`](DEPLOY-RAILWAY.md) (Dockerfile, variabel, volume `/var/www/html/storage/app/private`, healthcheck `/up`)

> [!IMPORTANT]
> Jangan commit `.env` atau kredensial. File `.env`, `vendor/`, `node_modules/`, dan `public/build` sudah di-ignore.

<details>
<summary><strong>🩺 Troubleshooting</strong></summary>

| Gejala | Penyebab & solusi |
| --- | --- |
| `SQLSTATE[HY000] [2002]` / koneksi ditolak | MySQL belum berjalan — **Start All** di Laragon atau jalankan `mysqld.exe` manual |
| `Vite manifest not found` | Aset belum dibuild — `npm run build` (atau jalankan `npm run dev`) |
| Aset/CSS hilang setelah `npm run dev` dihentikan | File `public/hot` masih ada — hapus file tersebut atau jalankan `npm run build` |
| Halaman tampil tanpa CSS saat `npm run dev` | Periksa `public/hot` — isinya harus `http://127.0.0.1:5173`. Bila berisi `http://[::1]:5173` (IPv6), browser memblokir CSS/JS karena literal IPv6 tidak valid di CSP: jalankan ulang `npm run dev` (Vite dikunci ke `127.0.0.1:5173`), lalu **muat ulang** halaman (Ctrl+F5) |
| Perubahan `.env` tidak terbaca | Cache konfigurasi — `php artisan config:clear` |
| Login gagal padahal akun ada | Login memakai **username**, bukan email; pastikan akun berstatus **Aktif** |
| Data contoh tidak muncul | Jalankan `php artisan db:seed --class=LocalSampleSeeder --force`; pastikan `APP_ENV` bukan `production` |
| Upload foto/video Lensa gagal / 413 | Perbesar `upload_max_filesize` dan `post_max_size` (≥ 50 MB) di php.ini, lalu restart web server/PHP |
| Test gagal karena config cache | `composer test` sudah menjalankan `config:clear`; manual: `php artisan config:clear` |
| Manifest/service worker PWA 404 | Jalankan `npm run build`; pastikan `public/manifest.webmanifest` dan `public/sw.js` ada, serta web server meneruskan request ke `public/` |
| Tombol **Instal Aplikasi** tidak muncul | Butuh **HTTPS/localhost** + browser Chromium; Safari memakai **Share → Add to Home Screen**; tombol hanya tampil setelah event `beforeinstallprompt` |
| Offline/instal tidak berfungsi di `http://lentera.test` | Service worker wajib *secure context* — pakai HTTPS atau `http://localhost` |
| Versi lama masih tampil setelah deploy | Klik **Muat ulang** pada notifikasi pembaruan, atau DevTools → Application → **Clear site data** |

</details>

<details>
<summary><strong>🗂️ Struktur proyek</strong></summary>

```text
app/
├─ Http/
│  ├─ Controllers/      # Dashboard, News, Analysis, Trend, Clustering,
│  │                    # Category, User, Landing, Auth, Pwa
│  ├─ Middleware/       # Role, status akun aktif, header keamanan
│  └─ Requests/         # Validasi form & filter
├─ Models/              # User, News, Media, Category, Issue, ClusterRun, Cluster,
│                       # ClusterNews, LensaCategory, LensaFolder, LensaDocument
├─ Services/            # NewsService, NewsStatsService, ClusteringService,
│                       # CategoryService, UserService, LensaService
├─ Support/             # IndonesianStopwords (clustering)
└─ Enums/Role.php       # superuser | admin

database/
├─ migrations/          # skema + users.username + users.is_active
├─ seeders/             # DatabaseSeeder (akun+kategori), LocalSampleSeeder
└─ factories/

resources/
├─ css/app.css          # Tailwind 4 + token warna + font self-host + Lenis
├─ fonts/               # Instrument Sans (400/500/600/700)
├─ js/app.js            # Alpine + Chart.js (admin)
├─ js/public-motion.js  # GSAP + Motion + Lenis (publik)
├─ js/pwa.js            # Service worker, prompt instal, banner offline
└─ views/               # Blade admin, pemantau, auth, landing, lensa

tests/Feature/          # Auth, News, Category, Dashboard, Analysis, Trend,
                        # Clustering, Lensa, PublicMonitor, User, Seeders,
                        # Security, Pwa

public/manifest.webmanifest  # Manifest PWA (start_url /, ikon 192/512/maskable)
public/sw.js                 # Service worker vanilla (cache shell & halaman publik)
public/icons/           # Ikon LENTERA: SVG sumber + PNG 512/192/180/16/32/48
public/favicon.ico      # multi-ukuran 16/32/48 (bukan placeholder bawaan)
```

</details>

## Dokumentasi

| Berkas | Isi |
| --- | --- |
| [`PRD.md`](PRD.md) | Spesifikasi produk, aturan data, panduan desain, dan tahapan |
| [`DEPLOY-RAILWAY.md`](DEPLOY-RAILWAY.md) | Panduan deploy ke Railway: Dockerfile, variabel lingkungan, volume, healthcheck, troubleshooting |
| [`PROGRESS.md`](PROGRESS.md) | Status pekerjaan, keputusan, bukti test, dan catatan risiko |
| [`LOGO-PROMPT.md`](LOGO-PROMPT.md) | Brief & prompt logo/ikon: filosofi lentera, geometri final 512 px, catatan keaslian (tanpa jiplakan), dan varian PWA |
| [`AGENTS.md`](AGENTS.md) / [`CLAUDE.md`](CLAUDE.md) | Panduan pengembangan (Laravel Boost tidak dipasang sesuai keputusan proyek) |

**Status:** seluruh tahap PRD **0–7** selesai, ditambah penyempurnaan **8a–8c** (berita terbaru, halaman berita terhapus, status akun), hardening **9a–9c** (header keamanan, throttle clustering, self-host font, GSAP/Motion/Lenis), fitur **LENSA** (galeri dokumentasi foto/video per bulan, dropdown tahun 2000–sekarang, **kelola kategori kegiatan**, **tampilan pemantau read-only**), **revisi kategori berita** (8 kategori baru), **pencarian global** (ringkasan + **halaman lengkap terpaginasikan**), **logo & ikon aplikasi** (siluet lentera original — tanpa aset stock — menggantikan placeholder bawaan framework), **halaman error kustom** (403/404/419/429/500/503), dan **PWA Tahap 11** (installable, halaman publik/pemantau terbaca offline, area admin network-only, notifikasi pembaruan). Test terakhir **272 passed (1310 assertions)** — lihat [`PROGRESS.md`](PROGRESS.md).

---

<div align="center">
<sub>Dibuat untuk <strong>BPK RI Perwakilan Provinsi Kalimantan Barat</strong> · LENTERA</sub>
</div>

