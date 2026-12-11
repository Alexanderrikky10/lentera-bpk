# Deploy LENTERA ke Railway

Panduan lengkap memindahkan LENTERA (Laravel 13 + MySQL) ke **Railway**, termasuk
environment `dev`. Seluruh konfigurasi server sudah disiapkan di repositori:

| Berkas | Fungsi |
| --- | --- |
| `Dockerfile` | Image produksi: build Vite (Node 22) lalu PHP 8.3 + Apache dengan document root `public/`. |
| `docker/entrypoint.sh` | Menyesuaikan port Railway, menunggu database, migrasi, seeder, `artisan optimize`, lalu start Apache. |
| `docker/apache-vhost.conf` | Virtual host Apache (`AllowOverride All`, tolak berkas `.env`). |
| `docker/php.ini` | Batas unggah 64 MB (video Lensa), OPcache, timezone. |
| `railway.json` | Builder `DOCKERFILE` + healthcheck `/up`. |
| `.env.railway.example` | Daftar variabel lingkungan lengkap (contoh). |
| `.dockerignore` | Mencegah `.env`, `vendor/`, `node_modules/`, dan isi `storage/` lokal masuk image. |
| `bootstrap/app.php` | `trustProxies(at: '*')` agar HTTPS Railway dikenali Laravel. |

Arsitektur di Railway:

```text
Project: LENTERA
└─ Environment: dev
   ├─ Service "LENTERA"  (repo GitHub, Dockerfile, domain publik)
   │  └─ Volume: /var/www/html/storage/app/private   <- berkas Lensa
   └─ Service "MySQL"    (database, private networking)
```

---

## 1) Push kode ke GitHub

Railway melakukan build dari repositori, jadi pastikan seluruh berkas baru ikut
ter-commit:

```powershell
git add Dockerfile railway.json .dockerignore .env.railway.example DEPLOY-RAILWAY.md
git add docker bootstrap/app.php .gitattributes
git commit -m "chore: konfigurasi deploy Railway (Dockerfile, entrypoint, env)"
git push origin main
```

> [!IMPORTANT]
> **Jangan** commit `.env`. Berkas itu sudah di-ignore dan tidak dipakai di
> Railway (variabel diisi lewat dashboard Railway).

---

## 2) Siapkan environment `dev` di Railway

1. Buka [railway.app](https://railway.app) → pilih project LENTERA Anda.
2. Klik pemilih environment di kiri atas → **New Environment** → beri nama `dev`
   (pilih *Duplicate* dari `production` bila ingin menyalin variabel, atau
   *Empty* bila ingin bersih).
3. Pastikan environment yang aktif sekarang adalah **dev**. Semua service dan
   variabel di bawah ini dibuat **di dalam environment tersebut**.

---

## 3) Tambahkan database MySQL

1. Di canvas environment `dev`: **+ New** → **Database** → **MySQL**.
2. Biarkan nama service **`MySQL`** (nama ini dipakai referensi variabel).
   Jika Anda mengganti nama, sesuaikan `${{MySQL.*}}` pada langkah 5.
3. Tidak perlu membuat database/tabel manual — migrasi dijalankan otomatis
   saat container start.

Service MySQL Railway menyediakan variabel berikut (dipakai aplikasi):

```
MYSQLHOST, MYSQLPORT, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE, MYSQL_URL
```

---

## 4) Tambahkan service aplikasi

1. **+ New** → **GitHub Repo** → pilih repositori LENTERA.
2. Railway mendeteksi `Dockerfile` dan menampilkan
   `Using detected Dockerfile!` di log build.
3. Buka **Settings** service:
   - **Source** → branch `main` (atau branch deploy Anda).
   - **Build** → builder `Dockerfile` (otomatis dari `railway.json`).
   - **Deploy** → healthcheck path `/up` (otomatis dari `railway.json`).
4. **Jangan deploy dulu** tanpa variabel — lanjut ke langkah 5.

## 5) Isi variabel lingkungan (Raw Editor)

Buka service aplikasi → tab **Variables** → **Raw Editor** → tempel blok berikut
(tanpa komentar agar tidak ditolak parser Railway), lalu **Deploy**:

```dotenv
APP_NAME=LENTERA
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_HASIL_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://ganti-dengan-domain-anda.up.railway.app
APP_TIMEZONE=Asia/Pontianak
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12
LOG_CHANNEL=stderr
LOG_LEVEL=info
LOG_STDERR_FORMATTER=\Monolog\Formatter\JsonFormatter
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
QUEUE_CONNECTION=sync
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@lentera.test
MAIL_FROM_NAME="LENTERA"
SUPERUSER_NAME=Superuser
SUPERUSER_USERNAME=superuser
SUPERUSER_EMAIL=superuser@lentera.test
SUPERUSER_PASSWORD=GantiSandiSuperuser2026!
ADMIN_NAME=Administrator
ADMIN_USERNAME=admin
ADMIN_EMAIL=admin@lentera.test
ADMIN_PASSWORD=GantiSandiAdmin2026!
RUN_SEEDER=true
PORT=8080
```

Sesuaikan sebelum menekan Deploy:

| Variabel | Wajib diubah | Keterangan |
| --- | --- | --- |
| `APP_KEY` | ✅ | Jalankan `php artisan key:generate --show` di lokal lalu tempel hasilnya. |
| `APP_URL` | ✅ | Domain Railway Anda (langkah 6). Sementara boleh diisi domain sementara. |
| `SUPERUSER_PASSWORD` / `ADMIN_PASSWORD` | ✅ | Ganti sebelum seeder pertama berjalan. |
| `DB_*` | ⚠️ | Biarkan referensi `${{MySQL.*}}`; ubah hanya bila nama service MySQL bukan `MySQL`. |
| `PORT` | ❌ | `8080` agar Apache punya port tetap; Railway juga boleh memberi `PORT` sendiri. |
| `RUN_SEEDER` | ❌ | Set `false` setelah deploy pertama sukses. |

> [!TIP]
> Alternatif database: satu variabel saja, yaitu `DB_URL=${{MySQL.MYSQL_URL}}`
> (Laravel membaca `DB_URL` pada `config/database.php`). Referensi per-variabel
> di atas lebih mudah dilacak bila ada masalah koneksi.

---

## 6) Generate domain publik

1. Service aplikasi → **Settings** → **Networking** → **Generate Domain**.
2. Jika diminta target port, isi **8080** (sesuai `PORT`).
3. Salin domain, mis. `https://lentera-dev.up.railway.app`, lalu perbarui
   variabel `APP_URL` dan deploy ulang.
4. Buka domain tersebut — halaman beranda LENTERA harus muncul.

Railway otomatis menyediakan HTTPS (Let's Encrypt). `SESSION_SECURE_COOKIE=true`
dan HSTS aktif karena `trustProxies` membuat Laravel mengenali
`X-Forwarded-Proto: https`.

---

## 7) Pasang Volume untuk berkas Lensa

Berkas dokumentasi Lensa disimpan di disk **privat**
(`storage/app/private`, lihat `LensaService::DISK`). Tanpa volume, berkas hilang
setiap redeploy karena filesystem container bersifat sementara.

1. Service aplikasi → **Settings** → **Volumes** → **Add Volume** (atau klik
   kanan service → **Attach Volume**).
2. **Mount path**: `/var/www/html/storage/app/private`
3. Ukuran: sesuaikan paket (Hobby default 5 GB) — foto/video Lensa cepat besar,
   pantau pemakaian.
4. Redeploy service agar volume ter-mount. Bukti di log:
   `[entrypoint] LENTERA mulai pada port ...` tanpa error permission.

> [!NOTE]
> - Satu service hanya boleh punya **satu** volume.
> - Service dengan volume tidak mendukung replica/horizontal scaling; saat
>   redeploy ada downtime singkat (Railway menghentikan deployment lama lebih
>   dulu). Untuk aplikasi internal ini normal.
> - Image berjalan sebagai `root`, jadi tidak perlu `RAILWAY_RUN_UID`.

---

## 8) Deploy pertama & verifikasi

Saat container start, `docker/entrypoint.sh` menjalankan berurutan:

1. Menyesuaikan port Apache dengan `PORT`.
2. Menyiapkan direktori `storage/` + permission.
3. `php artisan migrate --force` (retry hingga 12× jika MySQL belum siap).
4. `php artisan db:seed --force` bila `RUN_SEEDER=true`.
5. `php artisan optimize` (config, event, route, view cache).
6. `apache2-foreground`.

Checklist setelah deploy:

- [ ] Log menampilkan `[entrypoint] LENTERA mulai pada port 8080` dan
      `INFO  Nothing to migrate` / daftar migrasi.
- [ ] Healthcheck hijau (`/up` → HTTP 200) di tab **Deployments**.
- [ ] Beranda `https://<domain>/` tampil dengan CSS (aset `public/build` dari image).
- [ ] `/login` bisa dibuka → masuk dengan `superuser` / `SUPERUSER_PASSWORD`.
- [ ] **Pengguna** → ubah kata sandi Superuser & Admin.
- [ ] **Lensa** → buat folder, unggah foto (uji juga video ± 30–50 MB).
- [ ] Set `RUN_SEEDER=false` → redeploy (seeder tidak lagi dijalankan).
- [ ] Cek `/manifest.webmanifest` dan `/sw.js` (PWA butuh HTTPS — sudah terpenuhi).
- [ ] Logout/login ulang untuk memastikan sesi database bekerja (`sessions`).

## 9) Deploy berikutnya

- Push ke branch yang terhubung → Railway build & deploy otomatis.
- Migrasi baru dijalankan otomatis oleh entrypoint.
- Perubahan variabel di dashboard otomatis memicu redeploy (cache `config`
  dibuat ulang saat start, jadi tidak ada nilai basi).

Perintah manual saat debug:

```powershell
railway link                 # hubungkan folder lokal ke project/environment dev
railway run php artisan about
railway run php artisan migrate:status
railway run php artisan route:list
railway logs
railway ssh                  # masuk ke container
railway variables            # lihat variabel environment aktif
```

---

## 10) Alternatif: deploy lewat Railway CLI

```powershell
npm i -g @railway/cli
railway login
railway init                 # atau: railway link (project sudah ada)
railway up                   # build & deploy dari folder lokal
railway domain               # buat domain publik
```

Set variabel dari CLI:

```powershell
railway variables --set "APP_ENV=production" --set "APP_DEBUG=false"
railway variables --set "APP_KEY=base64:...."
```

> [!TIP]
> Referensi `${{MySQL.MYSQLHOST}}` di PowerShell harus di-escape dengan backtick
> (`` `$ ``) agar tidak dianggap skrip. Cara paling aman: tempel referensi lewat
> dashboard Raw Editor.

---

## 11) Catatan operasional

| Topik | Status di konfigurasi ini |
| --- | --- |
| **Queue** | Tidak ada job yang di-dispatch (`QUEUE_CONNECTION=sync`), jadi worker tidak diperlukan. Bila nanti memakai queue: buat service kedua dari repo yang sama dengan start command `php artisan queue:work --tries=3 --timeout=120` dan `QUEUE_CONNECTION=database`. |
| **Scheduler** | Belum ada tugas terjadwal (`routes/console.php` hanya contoh). Bila ditambah, buat service cron dengan command `php artisan schedule:work` atau `php artisan schedule:run` + cron schedule Railway `* * * * *`. |
| **Log** | `LOG_CHANNEL=stderr` → tampil di Railway Logs; tidak menulis `storage/logs`. |
| **Unggah video** | `upload_max_filesize=64M`, `post_max_size=72M`. Naikkan di `docker/php.ini` bila perlu (Railway menutup request tanpa data > 5 menit). |
| **Berkas Lensa** | Volume `/var/www/html/storage/app/private` (langkah 7). Backup volume lewat fitur Backups Railway. |
| **Database** | MySQL Railway. Aktifkan **Backups** / **Point-in-time recovery** untuk data produksi. |
| **Replica** | Tetap **1 replica** karena memakai volume. |
| **Konfigurasi sebagai kode** | `railway.json` masih didukung (ditandai *deprecated*, berlaku sampai 2027). Bila pindah ke Infrastructure as Code, pengaturan builder + healthcheck bisa diset manual di Settings. |

---

## 12) Troubleshooting

| Gejala | Penyebab & solusi |
| --- | --- |
| Build gagal `composer install` | Pastikan `composer.lock` ter-commit dan PHP 8.3 tersedia (sudah di image). Cek baris pertama error di log build. |
| `[entrypoint] APP_KEY kosong` | Isi `APP_KEY` di Variables (hasil `php artisan key:generate --show`). |
| `[entrypoint] Migrasi gagal setelah 12 percobaan` | Referensi `${{MySQL.*}}` salah / service MySQL ada di environment lain / nama service bukan `MySQL`. Cek `railway variables`. |
| `Application failed to respond` / 502 | Port tidak cocok. Lihat log `[entrypoint] LENTERA mulai pada port X`, lalu set **Settings → Networking → Target Port** = `X` (idealnya `8080`). Pastikan `PORT=8080` terpasang. |
| Halaman tanpa CSS / `Vite manifest not found` | Build aset gagal di tahap 1. Cek log `npm run build`; aset disalin dari stage `assets` ke `public/build`. |
| 419 Page Expired setiap submit | `APP_URL` belum sesuai domain (cookie domain). Samakan `APP_URL` dengan domain aktif; `SESSION_DOMAIN` jangan diisi. |
| Redirect loop / tetap http | Pastikan `bootstrap/app.php` memuat `trustProxies(at: '*')` (sudah ditambahkan) dan container memakai image terbaru. |
| Unggah Lensa hilang setelah redeploy | Volume belum terpasang atau mount path salah. Harus tepat `/var/www/html/storage/app/private`. |
| Unggah foto/video gagal 413/500 | Perbesar `upload_max_filesize`/`post_max_size` di `docker/php.ini`, lalu redeploy. |
| `SQLSTATE[HY000] [2002]` | MySQL belum siap saat boot; entrypoint sudah retry 12×. Bila tetap gagal, cek status service MySQL. |
| PWA tidak bisa dipasang | Butuh HTTPS + domain publik; gunakan domain `*.up.railway.app` atau custom domain. |
| Halaman terasa sangat lambat | Cek **region** app & MySQL (harus sama, idealnya Singapore), pastikan image terbaru (gzip + cache `/build/`) sudah ter-deploy, dan ukur TTFB `/up` vs `/` — lihat §14 Performa. |

---

## 13) Verifikasi lokal sebelum push

```powershell
php -l bootstrap/app.php
php artisan route:cache; php artisan config:cache; php artisan view:cache; php artisan optimize:clear
npm run build
vendor\bin\pest
```

Build image bisa diuji di mesin yang memiliki Docker:

```powershell
docker build -t lentera:railway .
docker run --rm -p 8080:8080 `
  -e APP_KEY="base64:..." `
  -e APP_URL="http://localhost:8080" `
  -e DB_CONNECTION=mysql -e DB_HOST=host.docker.internal -e DB_PORT=3306 `
  -e DB_DATABASE=lentera -e DB_USERNAME=root -e DB_PASSWORD= `
  -e RUN_SEEDER=true -e SESSION_SECURE_COOKIE=false lentera:railway
```

> [!NOTE]
> Di lingkungan lokal (Windows/Laragon) aplikasi tetap berjalan seperti biasa
> dengan `php artisan serve`; konfigurasi Railway hanya aktif di dalam image.

---

## 14) Performa: kenapa hasil deploy terasa lambat

Periksa berurutan; penyebab paling sering ada di nomor 1–3.

| # | Penyebab | Cara memastikan | Perbaikan |
| --- | --- | --- | --- |
| 1 | **Region service bukan Asia (Singapore)** | Settings → **Region** pada service app **dan** MySQL. Default Railway sering `us-west2` / `us-east4` → RTT dari Pontianak ±180–250 ms per request | Pindahkan **keduanya** ke region yang sama, idealnya **Asia Southeast (Singapore)**. App dan MySQL **wajib satu region**; kalau beda, setiap query menambah ±150–250 ms (beranda = 5–6 query → >1 detik) |
| 2 | **Tanpa kompresi & tanpa cache aset** (sudah diperbaiki 12 Nov 2026) | Lihat header respons: `curl -I -H "Accept-Encoding: gzip" https://DOMAIN/build/assets/app-*.js` harus `content-encoding: gzip` + `cache-control: public, max-age=31536000, immutable` | Image baru sudah mengaktifkan `mod_deflate` + cache immutable `/build/`. Tanpa itu: 247 KB JS + 172 KB JS + 60 KB CSS dikirim apa adanya (±480 KB) dan divalidasi ulang setiap navigasi |
| 3 | **Sesi & cache di database** | `SESSION_DRIVER=database`, `CACHE_STORE=database` → 2–4 query tambahan per request | Aman bila app & MySQL satu region. Mitigasi cepat: `CACHE_STORE=file` dan `SESSION_DRIVER=file` (konsekuensi: semua pengguna logout saat redeploy) |
| 4 | **Build/deploy lama 5–10 menit** (bukan aplikasi lambat) | Durasi di tab **Deployments** / log build | Build selalu mengompilasi ekstensi PHP + `npm ci` + `composer install`. Opsi: pindah ke builder **Railpack** (Railway mendeteksi Laravel → php-fpm + Caddy, tanpa kompilasi ekstensi) |
| 5 | **Container start lambat** | Log `[entrypoint] LENTERA mulai pada port ...` muncul jauh setelah container start | `chown -R storage` pada volume berisi ribuan berkas Lensa. Kurangi jumlah berkas per folder / naikkan CPU |
| 6 | **Kuota/trial Railway habis** | Banner pemakaian di dashboard Railway | Tambah kredit / upgrade plan; service bisa dibatasi atau di-pause |

**Mengukur dengan angka** (PowerShell, ganti `DOMAIN`):

```powershell
curl.exe -s -o NUL -w "dns=%{time_namelookup} connect=%{time_connect} tls=%{time_appconnect} ttfb=%{time_starttransfer} total=%{time_total}\n" https://DOMAIN.up.railway.app/up
curl.exe -s -o NUL -w "ttfb=%{time_starttransfer} total=%{time_total}\n" https://DOMAIN.up.railway.app/
curl.exe -s -o NUL -H "Accept-Encoding: gzip" -w "ttfb=%{time_starttransfer} size=%{size_download}\n" "https://DOMAIN.up.railway.app/build/assets/<nama-file>.js"
```

Interpretasi:

- `/up` **juga** lambat (>500 ms) → masalah jaringan/region, bukan query.
- `/up` cepat tapi `/` lambat → query DB (region DB, cache/sesi, atau agregasi dashboard).
- `size_download` tidak mengecil saat `Accept-Encoding: gzip` → modul deflate belum aktif (pastikan deployment terbaru sudah terpakai).
- Halaman login (tanpa query agregasi) cepat tetapi dashboard lambat → wajar: dashboard menjalankan 8+ query agregasi; bila data sudah besar, tambahkan index/`CACHE_STORE` yang lebih cepat.

**Catatan optimasi lanjutan (opsional):** Chart.js (±200 KB) saat ini dimuat di semua halaman admin lewat `app.js`; memuatnya hanya di halaman ber-grafik (dynamic import) akan memangkas JS awal secara signifikan.



