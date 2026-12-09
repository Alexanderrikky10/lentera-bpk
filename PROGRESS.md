# LENTERA — Daftar Pekerjaan (Progress Log)

> **Cara pakai:** berkas ini adalah **satu-satunya daftar status pekerjaan**. Spesifikasi produk tetap di `PRD.md`.
> Setiap satu tahap selesai: (1) centang checklist, (2) perbarui tabel **Ringkasan Tahap**, (3) tambah baris di **Riwayat**, (4) tempel hasil test terakhir.
> Jangan mencentang item tanpa bukti.

**Terakhir diperbarui:** 12 September 2026 (Tahap 9a–9c — Header Keamanan, Font, Motion)
**Test terakhir:** `186 passed (899 assertions)` — `vendor\bin\pest`
**Smoke test terakhir:** header keamanan, font self-host, dan `public-motion` (hanya halaman publik) — 9/9 pemeriksaan
**Status:** seluruh tahap PRD 0–7 + penyempurnaan 8a–8c + hardening 9a–9c selesai

---

## Ringkasan Tahap

| # | Tahap (PRD) | Status | Bukti singkat |
| --- | --- | --- | --- |
| 0.5 | **Refresh desain** mengikuti referensi Prodex Admin Dashboard | ✅ **Selesai** | 7 pemeriksaan visual passed |
| 1 | Setup, migrasi, model, seeder (superuser + admin), login tunggal + rate limit, middleware peran, layout & sidebar | ✅ **Selesai** | 27 test (saat itu) + smoke test peran (Superuser 200 / Admin 403) |
| 2 | Monitoring Berita: CRUD, filter, ekspor, feature test | ✅ **Selesai** | 63 test (216 asersi) + smoke test 6 langkah |
| 2.5 | **Kategori Berita (CRUD)** + palet **biru `#004AAD`** & **kuning `#FDB715`** | ✅ **Selesai** | 74 test (252 asersi) + 6/6 verifikasi visual |
| 3a | **Dashboard**: filter (tanggal/media/kategori/isu), metrik, grafik tren 12 bulan + **grafik kategori**, top 5 isu & media, 10 berita terbaru (`NewsStatsService`) | ✅ **Selesai** | 83 test (289 asersi) + 5/5 verifikasi visual |
| 3b | **Analisis**: peringkat isu/kategori/media + persentase + klik ke arsip terfilter (periode ikut terbawa) | ✅ **Selesai** | 91 test (313 asersi) + 4/4 verifikasi visual |
| 4 | **Trend Berita**: granularitas hari/minggu/bulan, pembanding periode sebelumnya, 5 isu kenaikan, periode kosong = 0 | ✅ **Selesai** | 101 test (358 asersi) + 5/5 verifikasi visual |
| 5 | Clustering (`ClusteringService`) | ✅ **Selesai** | 122 test (480 asersi) + smoke test HTTP |
| 6 | Halaman depan publik + mode pemantau (tanpa login) | ✅ **Selesai** | 7/7 verifikasi browser + login username (110 test saat itu) |
| 7a | **Kelola akun pengguna** (`/users`, khusus Superuser): daftar/cari, tambah, ubah, hapus dengan penjagaan | ✅ **Selesai** | 26 test baru + smoke HTTP 11/11 |
| 7b | **Data contoh khusus lokal:** seeder terpisah, pengaman `production`, idempoten | ✅ **Selesai** | 5 test baru + smoke seeder dev |
| 7c | **Cek keamanan:** matrix otorisasi, mass assignment, XSS, CSRF, sesi, CSV injection, data internal + hardening | ✅ **Selesai** | 11 test keamanan + smoke HTTP |
| 7d | **README** bahasa Indonesia: instalasi, konfigurasi, akun, data contoh, perintah, produksi, troubleshooting | ✅ **Selesai** | `README.md` ditulis ulang + `composer test` diverifikasi |
| 7 | **Tahap 7 (7a–7d)** | ✅ **Selesai** | 164 test (800 asersi) + audit keamanan + README |
| 8a | **5 berita terbaru di beranda publik** (`NewsStatsService::latestNews`) | ✅ **Selesai** | 1 test baru + smoke landing |
| 8b | **Halaman Berita Terhapus**: daftar `onlyTrashed`, cari, pulihkan, hapus permanen (Superuser) | ✅ **Selesai** | 7 test baru + smoke alur penuh |
| 8c | **Nonaktifkan akun**: `users.is_active`, toggle di `/users`, login ditolak, sesi dicabut | ✅ **Selesai** | 12 test baru + smoke 11/11 |
| 9a | **Header keamanan + throttle clustering** | ✅ **Selesai** | 2 test baru + smoke header |
| 9b | **Self-host font Instrument Sans** | ✅ **Selesai** | 4 `@font-face` di build |
| 9c | **GSAP + Motion + Lenis** (halaman publik saja) | ✅ **Selesai** | bundle `public-motion` + smoke |

Legenda: ✅ selesai · 🟡 sebagian · ⏳ belum

---

## Lingkungan & Perintah Harian

| Hal | Nilai |
| --- | --- |
| Framework / PHP | Laravel 13.45.0 / PHP 8.3.8 |
| Basis data | MySQL 8.0.30 (Laragon), database `lentera`, utf8mb4_unicode_ci |
| Driver `.env` | `DB_CONNECTION=mysql`, `CACHE_STORE=database`, `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database` |
| Database test | SQLite in-memory (`phpunit.xml`) → query wajib portabel MySQL/SQLite |
| Zona waktu / locale | `Asia/Pontianak` / `id` |
| Asset | `npm run build` untuk browser; test memakai `withoutVite()` |

```powershell
# MySQL Laragon tidak berjalan sebagai service, jalankan manual bila perlu
Start-Process 'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqld.exe' -ArgumentList '--defaults-file=C:\laragon\bin\mysql\mysql-8.0.30-winx64\my.ini' -WindowStyle Hidden

php artisan migrate --seed --force   # migrasi + akun awal + kategori
vendor\bin\pest                      # seluruh test (Pest 4)
vendor\bin\pint                      # rapikan format kode
npm run build                        # asset untuk browser
php artisan serve                    # jalankan aplikasi
```

**Akun seed** (bisa diubah di `.env` → `SUPERUSER_*`, `ADMIN_*`)

| Peran | Username | Email | Password |
| --- | --- | --- | --- |
| Superuser | `superuser` | `superuser@lentera.test` | `password` |
| Admin | `admin` | `admin@lentera.test` | `password` |

---

## Tahap 0 — Prasyarat & Fondasi Proyek ✅

- [x] PHP 8.3.8 & Composer 2.9.8 tersedia; Laravel 13.45.0 terpasang
- [x] `pestphp/pest ^4.7` + `pestphp/pest-plugin-laravel ^4.1` (**bukan v5** — v5 butuh PHP ^8.4)
- [x] `alpinejs ^3.15` + `chart.js ^4.5`; `resources/js/app.js` → `window.Alpine`, `window.Chart`
- [x] Laravel Boost **tidak** dipasang (keputusan pemilik proyek, menghormati aturan PRD)
- [x] Database `lentera` dibuat; MySQL dijalankan manual dari Laragon
- [x] `config/app.php`, `.env`, `.env.example`: `APP_NAME=LENTERA`, `APP_TIMEZONE=Asia/Pontianak`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`
- [x] `tests/TestCase.php`: `withoutVite()` agar test tidak butuh manifest Vite
- [x] `resources/css/app.css`: aturan `[x-cloak]` untuk modal Alpine
- [x] `public/build` hasil `npm run build` (Tailwind 4 + Alpine + Chart.js)
- [x] Halaman bawaan dihapus: `welcome.blade.php`, `tests/*/ExampleTest.php`

---

## Tahap 0.5 — Refresh Desain (Referensi Prodex Admin Dashboard) ✅

**Sumber acuan:** Dribbble "Prodex: Admin Dashboard Design" (Barly Design). Referensi cukup dicatat di PRD; tidak ada gambar acuan yang disimpan di repositori.

**Token baru** (`resources/css/app.css`, Tailwind `@theme`)

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| `canvas` | `#EBEBEE` | latar halaman |
| `ink` | `#151515` | teks utama, tombol gelap, pill instansi |
| `muted` | `#5B5A59` | teks sekunder |
| `muted-soft` | `#788B88` | teks tersier, header tabel |
| `brand` | `#3D48E8` | aksen utama (tombol, link, nav mark) |
| `brand-soft` | `#9AA2DF` | aksen lembut (badge, ikon) |
| `accent` | `#E06542` | bahaya/hapus |
| `line` | `#ECECF0` | garis pemisah |

**Kelas bantu** (Tailwind 4 `@layer components`): `.shell`, `.field`, `.label`, `.btn-primary`, `.btn-secondary`, `.btn-dark`, `.btn-danger`, `.table-head`, `.table-cell`.

**Berkas yang di-refactor**

| Area | Berkas |
| --- | --- |
| Style | `resources/css/app.css` |
| Layout | `components/layouts/app.blade.php` (**shell full-bleed tanpa gap**, sidebar sticky `h-screen` 2 seksi, pill gelap instansi, topbar sticky judul+subjudul+pencarian+chip pengguna, nav horizontal < lg), `components/layouts/guest.blade.php` |
| Komponen | `components/nav-link.blade.php` (aktif abu-abu, bukan biru), `card.blade.php` (+ slot icon/actions), **baru** `stat-card.blade.php`, **baru** `badge.blade.php`, `empty-state.blade.php`, `confirm-delete.blade.php` |
| Halaman | `auth/login.blade.php`, `dashboard.blade.php` (4 KPI + 2 card chart placeholder), `news/{index,create,edit,show}.blade.php`, `analysis/trends/clustering/users/index.blade.php` |
| Form | `components/news-form.blade.php` memakai `.field`/`.label`/`.btn-primary` |
| Font | `vite.config.js` — Instrument Sans **400/500/600/700** (700 diperlukan untuk item menu aktif) |

**Elemen referensi yang sengaja TIDAK ditiru** (bukan fitur LENTERA, tidak ada di PRD): bell notifikasi, toggle dark mode, kartu promo "Upgrade", grup avatar +2, hint ⌘K, dropdown workspace. Pencarian topbar dibuat **fungsional** (submit ke filter `/news?q=`).

**Penyesuaian full-bleed (revisi pemilik proyek):** gap kiri/kanan/atas/bawah pada referensi ternyata hanya bingkai gambar, bukan bagian desain. Panel admin diubah menjadi **full screen**: `.shell` = `flex min-h-screen w-full bg-white` (padding luar, `rounded-[26px]`, border, dan `max-w` dihapus), body tanpa padding, sidebar `lg:sticky lg:top-0 lg:h-screen`, topbar `sticky top-0 z-10 bg-white`. Halaman non-panel (login, nanti halaman depan & pemantau) tetap memakai kanvas `#EBEBEE` dengan kartu berbingkai.

**Bukti**
- `npm run build` → CSS `app-_6B_AbCV.css` 55.35 kB
- `vendor\bin\pest` → **63 passed (216 assertions)** (tidak ada test yang rusak akibat refactor)
- Verifikasi browser headless (Chrome 158): run 1 = 7/7 passed (login, login-submit, dashboard, monitoring berita, detail berita, pengguna, nav mobile); run 2 (setelah full-bleed) = 5/5 passed — shell di `x:0,y:0, 1440×900`, `border-radius: 0`, `border: 0`, body padding 0, sidebar `0,0 256×900` + pembatas 1px, header `position: sticky; top: 0`, mobile 390 tanpa overflow horizontal (tabel scroll di dalam kontainernya).
- Verifikasi visual: login, dashboard, arsip berita, sidebar, dan tampilan mobile sesuai acuan.
- **Sidebar lebih bold (revisi pemilik proyek):** semua item menu `font-semibold` (600), item aktif `font-bold` (700) + latar `black/[0.05]` + teks `ink`; diverifikasi di browser (computed weight 600/700) dan weight 700 tersedia di build (`instrument-sans-700-normal`)

---

## Tahap 1 — Fondasi Aplikasi & 3 Peran ✅

**Kebutuhan PRD yang sudah terpenuhi**

- [x] Tiga peran: **Superuser**, **Admin**, **Pemantau** (Pemantau tanpa login — halaman publiknya menyusul di Tahap 6)
- [x] Kolom `users.role` enum `superuser|admin` (migrasi `2026_08_12_000008_add_role_to_users_table`)
- [x] Cast enum (`App\Enums\Role`) + helper `isSuperuser()` / `isAdmin()` + relasi `User::news()`
- [x] Seeder: **1 superuser + 1 admin** + 5 kategori awal (idempoten, `firstOrCreate`)
- [x] Login **satu halaman** untuk Superuser & Admin, **rate limit 5 percobaan/menit** per email+IP, pesan Indonesia
- [x] Logout + invalidasi sesi; tanpa registrasi; `/` sementara redirect ke `/dashboard`
- [x] Middleware alias `role` (`EnsureUserHasRole`) → peran tak berhak ditolak **403**
- [x] Sidebar 5 menu + menu **Pengguna** hanya untuk Superuser + badge label peran
- [x] Semua rute internal di balik middleware `auth`
- [x] 7 migrasi tabel PRD: `media`, `categories`, `issues`, `news` (url_hash unik, index `published_at`, softDeletes), `cluster_runs`, `clusters`, `cluster_news`
- [x] Model + relasi: `Media`, `Category`, `Issue`, `News` (SoftDeletes), `ClusterRun`, `Cluster`, `ClusterNews` — semuanya `HasFactory`

**Berkas kunci**

| Area | Berkas |
| --- | --- |
| Config | `config/app.php`, `.env`, `.env.example` |
| Enum | `app/Enums/Role.php` |
| Model | `app/Models/{User,Media,Category,Issue,News,ClusterRun,Cluster,ClusterNews}.php` |
| Middleware | `app/Http/Middleware/EnsureUserHasRole.php`, `bootstrap/app.php` |
| Auth | `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Controllers/Auth/AuthenticatedSessionController.php`, `resources/views/auth/login.blade.php` |
| Migrasi | `database/migrations/2026_08_12_000001..000008` |
| Seeder | `database/seeders/{UserSeeder,CategorySeeder,DatabaseSeeder}.php` |
| Layout/komponen | `resources/views/components/layouts/{app,guest}.blade.php`, `components/{nav-link,card,empty-state}.blade.php` |
| Rute | `routes/web.php` |

**Bukti**
- Test saat itu: 27 passed (93 assertions) — termasuk login sukses/gagal, throttle 5×, cast enum, menu Pengguna hanya untuk Superuser, admin 403 di `/users`.
- Smoke test nyata: `SUPERUSER GET /users = 200`, `ADMIN GET /users = 403`, menu Pengguna tidak tampil untuk Admin.

**Catatan**
- Halaman `/dashboard`, `/analysis`, `/trends`, `/clustering`, `/users` masih **placeholder** (diisi pada tahapnya masing-masing).
- `GET /` masih redirect ke `/dashboard`; akan menjadi halaman depan publik di **Tahap 6**.

---

## Tahap 2 — Monitoring Berita ✅

**Kebutuhan PRD yang sudah terpenuhi**

- [x] Tabel arsip **20 baris/halaman**, urut terbaru (`published_at desc, id desc`), paginasi membawa query string
- [x] Cari **judul + ringkasan**; filter **tanggal (dari/sampai), media, kategori, isu** — semuanya di query string
- [x] Tambah, detail, ubah, hapus (**soft delete dengan konfirmasi modal**)
- [x] Ekspor **CSV sesuai filter**, aman dari **formula injection** (`=`, `+`, `-`, `@`, TAB, CR diberi awalan `'`)
- [x] Validasi sesuai tabel PRD (judul 255 · media 100 · tanggal ≤ hari ini · URL http/https 2048 · kategori exists · ringkasan 5000 · isu 150)
- [x] **Deduplikasi SHA256 URL** (`url_hash`): URL ganda ditolak dengan pesan jelas
- [x] Bila URL cocok dengan berita **terhapus** → tawarkan **pemulihan** (`restorable_news_id` + tombol "Pulihkan berita terhapus")
- [x] **Media & isu `firstOrCreate`** setelah spasi dirapikan
- [x] Saran otomatis nama media & isu (`<datalist>`, tanpa package tambahan)
- [x] Hapus permanen (`DELETE /news/{id}/force`) **hanya Superuser**
- [x] Rute `GET /news/export` didaftarkan **sebelum** `/news/{news}`
- [x] Berita terhapus tidak pernah tampil di tabel maupun ekspor
- [x] Empty state pada tabel arsip

**Berkas kunci**

| Area | Berkas |
| --- | --- |
| Service | `app/Services/NewsService.php` (filter tunggal `filteredQuery()` dipakai tabel + ekspor, CRUD, dedup, restore, CSV) |
| Form Request | `app/Http/Requests/News/{StoreNewsRequest,UpdateNewsRequest,NewsFilterRequest}.php` |
| Controller | `app/Http/Controllers/NewsController.php` |
| View | `resources/views/news/{index,create,edit,show}.blade.php`, `components/{news-form,confirm-delete}.blade.php` |
| Factory | `database/factories/{MediaFactory,CategoryFactory,IssueFactory,NewsFactory}.php` |
| Rute | `routes/web.php` (`news.export`, `news.restore`, `news.force-destroy`, `Route::resource('/news')`) |
| Test | `tests/Feature/News/{NewsCrudTest,NewsIndexTest,NewsExportTest}.php`, helper `newsPayload()` di `tests/Pest.php` |

**Bukti**
- `vendor\bin\pest` → **63 passed (216 assertions)**
- `php artisan route:list` → 19 rute, `news/export` berada di atas `news/{news}`
- Smoke test nyata (port 8125): `GET /news` 200 + empty state · `GET /news/create` 200 · `POST /news` judul muncul · `GET /news/export` 200 `text/csv; charset=UTF-8` + judul ada · `GET /news/{id}` 200 · `GET /news/{id}/edit` 200 form terisi
- Data uji smoke dihapus lagi → DB dev: `news 0 · media 0 · issues 0 · categories 5 · users 2`

**Catatan**
- `NewsStatsService` (sumber tunggal **agregasi**) belum ada → Tahap 3. Ekspor saat ini bersifat baris (bukan agregat) dan memakai query filter yang sama dengan tabel.
- Normalisasi URL: `trim` + lowercase skema/host + buang trailing slash; path & query dipertahankan.
- Halaman `/users` masih placeholder; CRUD akun masuk Tahap 7.

---

## Tahap 2.5 — Kategori Berita & Palet Warna ✅

**Permintaan pemilik proyek:** kelola kategori berita di panel admin + warna primary **biru `#004AAD`** dan **kuning `#FDB715`** (kuning untuk highlight/status).

**Kategori Berita (CRUD, Superuser & Admin)**
- [x] Menu **Kategori** di seksi PENGATURAN (desktop + nav mobile), aktif ditandai garis kuning
- [x] Daftar 20 baris/halaman urut nama + pencarian `q` + kolom **Dipakai** (`withCount('news')`)
- [x] Tambah, ubah, hapus (konfirmasi modal) dengan notifikasi sukses
- [x] Validasi: nama wajib, unik (mengabaikan dirinya saat ubah), maks 100, spasi dirapikan
- [x] **Penjagaan hapus**: kategori yang masih dipakai berita (termasuk berita terhapus) ditolak dengan pesan `Kategori "..." masih dipakai N berita sehingga tidak bisa dihapus.`
- [x] Rute `Route::resource('/categories')->except(['show'])` dengan `role:superuser,admin`

**Palet warna**
- [x] `--color-brand: #004aad` (menggantikan indigo `#3D48E8`), `--color-gold: #fdb715` (menggantikan `brand-soft`), `accent #e06542` tetap untuk hapus
- [x] Nav aktif: `bg-brand/[0.08] font-bold text-brand` + penanda kiri `w-[3px] bg-gold`
- [x] Badge: kategori = `gold`, isu = `neutral`; chip ikon KPI dashboard = biru + **kuning** + mint + peach
- [x] Seri chart kedua ditetapkan kuning (dipakai pada Tahap 4)

**Berkas**

| Area | Berkas |
| --- | --- |
| Controller | `app/Http/Controllers/CategoryController.php` |
| Service | `app/Services/CategoryService.php` (paginate, all, create, update, delete + penjagaan) |
| Validasi | `app/Http/Requests/Category/CategoryRequest.php` |
| View | `resources/views/categories/{index,create,edit}.blade.php`, `components/category-form.blade.php` |
| Rute/UI | `routes/web.php`, `components/layouts/app.blade.php` (menu Kategori), `components/nav-link.blade.php`, `badge.blade.php`, `stat-card.blade.php`, `resources/css/app.css` |
| Test | `tests/Feature/Category/CategoryCrudTest.php` (11 test) |

**Bukti**
- `vendor\bin\pest` → **74 passed (252 assertions)**
- `npm run build` → `app-QoIwTZUk.css` 55.88 kB (13 kemunculan `#004aad`/`#fdb715`, **0** `#3D48E8`)
- Verifikasi browser (6/6 passed): nav aktif `rgb(0,74,173)` + penanda `rgb(253,183,21)`; tombol primer `rgb(0,74,173)`; badge kategori `rgb(254,237,196)`; halaman `/categories` menampilkan 5 kategori seed + kolom Dipakai; tambah "Uji Verifikasi" sukses (6 baris); hapus kategori terpakai **ditolak**, hapus kategori tak terpakai sukses (kembali 5 baris, data uji dibersihkan)
- Verifikasi visual: daftar kategori, sidebar, dashboard, dan arsip berita tampil sesuai rancangan.

---

## Tahap 3a — Dashboard (Filter + Grafik Kategori) ✅

**Permintaan pemilik proyek:** tambahkan filter di dashboard dan grafik kategori berita.

- [x] `app/Services/NewsStatsService.php` — **sumber tunggal agregasi**: `summary()`, `monthlySeries()`, `topCategories()`, `topIssues()`, `topMedia()`, `latestNews()`, `percentage()`; `whereNull('news.deleted_at')` eksplisit karena memakai join manual
- [x] Query bulanan **portabel** MySQL/SQLite: `substr(news.published_at, 1, 7)` + `groupByRaw`
- [x] Filter dashboard di query string: `date_from`, `date_to`, `media_id`, `category_id`, `issue_id` (memakai ulang `NewsFilterRequest`), tombol Terapkan/Reset, badge kuning **"N filter aktif"**
- [x] 4 KPI bernilai nyata (total, bulan ini, media unik, isu unik) dengan format ribuan titik
- [x] **Grafik tren 12 bulan** (Chart.js line, `#004AAD`, area transparan, `tension 0.4`, `pointRadius 0`, `h-64`)
- [x] **Grafik kategori berita** (Chart.js doughnut, palet biru/kuning + legenda jumlah & persentase berkoma)
- [x] Top 5 isu (bar biru) & top 5 media (bar kuning) + jumlah & persentase
- [x] 10 berita terbaru (tabel dengan badge kategori kuning)
- [x] Empty state di setiap kotak saat filter tidak menghasilkan data
- [x] Rute dashboard memakai `DashboardController` (invokable) menggantikan `Route::view`

**Berkas**

| Area | Berkas |
| --- | --- |
| Service | `app/Services/NewsStatsService.php` |
| Controller | `app/Http/Controllers/DashboardController.php` |
| View | `resources/views/dashboard.blade.php` (filter, KPI, 2 grafik, top 5, tabel, script Chart.js) |
| Rute | `routes/web.php` (`Route::get('/dashboard', DashboardController::class)`) |
| Test | `tests/Feature/Dashboard/DashboardStatsTest.php` (9 test) |

**Bukti**
- `vendor\bin\pest` → **83 passed (289 assertions)**; Pint PASS
- `npm run build` → sukses
- Verifikasi browser (5/5 passed): filter card 5 field; KPI 3/0/3/3 sesuai data contoh; `Chart.getChart('#trend-chart')` → line, 12 label, data `[0,0,0,0,0,0,0,3,0,0,0,0]`; `#category-chart` → doughnut, `['Pemeriksaan Keuangan']` `[3]`, legenda **“3 · 100,0%”**; filter Media=Pontianak Post → **1 filter aktif**, total 3→1, grafik ikut turun; rentang 2030 → KPI 0 + semua empty state
- Verifikasi visual: filter dashboard, KPI, kedua grafik, top 5, dan daftar 10 berita terbaru tampil sesuai data.

---

## Tahap 3b — Analisis ✅

- [x] `AnalysisController` (invokable) + `resources/views/analysis/index.blade.php` + komponen baru `x-ranking-list`
- [x] Filter periode di query string (`date_from`, `date_to`), **default 1 Jan tahun berjalan – hari ini**, tombol Terapkan & **Tahun berjalan**
- [x] Tiga kartu peringkat **10 teratas**: isu, kategori, media — nomor peringkat, jumlah, persentase berkoma, bar proporsi biru
- [x] **Klik baris → arsip terfilter** (`issue_id` / `category_id` / `media_id`) **+ parameter periode** ikut terbawa
- [x] Catatan kuning untuk berita **tanpa isu** (tidak masuk peringkat isu, tetap dihitung di kategori & media)
- [x] Ringkasan “Periode … · N berita”, semua angka dari `NewsStatsService`, empty state saat periode kosong, validasi `date_to >= date_from`

**Bukti**
- `vendor\bin\pest` → **91 passed (313 assertions)**; Pint PASS; `npm run build` sukses
- Verifikasi browser (4/4 passed): input tanggal `2026-01-01` / `2026-12-09`, baris “Periode 01 Jan 2026 – 09 Des 2026 · 3 berita”; Kategori `Pemeriksaan Keuangan 3 · 100,0%`, 3 isu & 3 media masing-masing `1 · 33,3%` (bar `rgb(0,74,173)`); klik baris Isu “Dana Desa” → `/news?date_from=2026-01-01&date_to=2026-12-09&issue_id=2` menampilkan **1 berita** dengan filter Isu terpilih; periode 2030 → “Belum ada berita pada periode ini”
- Verifikasi visual: peringkat isu/kategori/media dan tautan arsip terfilter berjalan sesuai periode.

---

## Tahap 4 — Trend Berita ✅

- [x] `TrendController` (invokable) + `TrendFilterRequest` + `resources/views/trends/index.blade.php`
- [x] **Granularitas** Harian/Mingguan/Bulanan (default bulan), segmented control di query string `granularity`
- [x] Filter **kategori** & **isu**, periode `date_from`/`date_to` (default 1 Jan tahun berjalan – hari ini), tombol Terapkan/Reset
- [x] **Pembanding periode sebelumnya sama panjang** otomatis + ditampilkan di bawah filter
- [x] 4 KPI: periode ini · periode sebelumnya · perubahan (persentase berkoma bertanda / **“baru”** bila pembanding 0) · puncak
- [x] Grafik **line 2 seri**: biru `#004AAD` (sekarang) + kuning `#FDB715` putus-putus (sebelumnya), legenda berisi jumlah
- [x] **Tabel rincian** per bucket + baris Total; badge “baru” saat pembanding 0
- [x] **5 isu kenaikan terbesar** (jumlah, sebelumnya, kenaikan persentase/“baru”)
- [x] **Periode kosong tampil 0**, empty state kartu isu; semua angka dari `NewsStatsService`

**Catatan teknis penting**
- Bucket harian dibuat **portabel**: hitung per tanggal via `whereDate` + `groupBy(news.published_at)`, lalu kelompokkan ke minggu/bulan di PHP (`CarbonImmutable`, minggu mulai Senin).
- Ditemukan bug lintas-DB saat pengembangan: SQLite menyimpan `published_at` sebagai `"YYYY-MM-DD 00:00:00"` sehingga kunci bucket harus dinormalisasi `substr(...,0,10)` dan batas rentang memakai `whereDate` (bukan `whereBetween`). Sudah diperbaiki & ditutup test.
- `Carbon\CarbonImmutable` (bukan `Illuminate\Support\CarbonImmutable` yang tidak ada di Laravel 13).

**Bukti**
- `vendor\bin\pest` → **101 passed (358 assertions)**; Pint PASS; `npm run build` sukses
- Verifikasi browser (5/5 passed): default **Bulanan** aktif `rgb(0,74,173)`, periode `01 Jan 2026 – 09 Des 2026`, pembanding `23 Jan 2025 – 31 Des 2025`; KPI `3 / 0 / baru / 3 (Agt 2026)`; `Chart.getChart('#trend-chart')` → line, 12 label, dataset **“Periode ini” #004AAD** `[0,0,0,0,0,0,0,3,0,0,0,0]` + **“Periode sebelumnya” #FDB715 dash[6,4]** semua 0, kanvas ter-paint (23.378 px biru, 224 px kuning); Harian → 343 label/baris, Mingguan → 50 label (`Mgg 29 Des`, `Mgg 05 Jan`, …); tabel rincian 12 baris + badge “baru” + baris TOTAL; kartu isu 3 baris dengan badge “baru”; filter kategori lain (Kelembagaan) → 0; periode 2030 → KPI 0 + catatan “nilai 0” + “Belum ada isu pada periode ini”
- Verifikasi visual: granularitas, grafik dua seri, tabel rincian, dan kartu kenaikan isu tampil sesuai data.

---

## Tahap 5 — Clustering ✅

- [x] `app/Support/IndonesianStopwords.php` — daftar stopword Bahasa Indonesia; hanya kata fungsi umum, kata domain berita (dana, desa, korupsi, pemeriksaan, dll.) tetap dipertahankan.
- [x] `app/Services/ClusteringService.php` — praproses (lowercase, buang URL/tanda baca, token minimal 3 huruf, buang stopword), **TF-IDF**, **cosine similarity**, **agglomerative average linkage** dengan pembaruan Lance-Williams.
- [x] Ambang default **0,30** (rentang 0,10–0,80), maksimal **500 berita terbaru** pada periode; berita terhapus tidak diproses.
- [x] Label cluster = **3 kata** dengan bobot TF-IDF tertinggi; berita tanpa pasangan masuk **“Tidak terkelompok”**.
- [x] Simpan hasil terakhir ke `cluster_runs` / `clusters` / `cluster_news`; hasil proses sebelumnya diganti agar yang ditampilkan selalu yang terakhir.
- [x] `ClusteringRequest` + `ClusteringController` + halaman `/clustering`: form periode & ambang, ringkasan hasil, daftar cluster, dan tautan ke detail berita.
- [x] Halaman publik read-only `/pemantau/clustering` + menu Clustering di layout pemantau; tanpa form/aksi tulis dan tanpa nama pengarsip.
- [x] 12 test baru `tests/Feature/Clustering/ClusteringTest.php`; total **122 test / 480 asersi**.

**Berkas**

| Area | Berkas |
| --- | --- |
| Stopword | `app/Support/IndonesianStopwords.php` |
| Service | `app/Services/ClusteringService.php` |
| Request/Controller | `app/Http/Requests/Clustering/ClusteringRequest.php`, `app/Http/Controllers/ClusteringController.php` |
| View | `resources/views/clustering/index.blade.php`, `resources/views/components/layouts/monitor.blade.php` |
| Rute | `routes/web.php` (`GET|POST /clustering`, `GET /pemantau/clustering`) |
| Test | `tests/Feature/Clustering/ClusteringTest.php` |

**Bukti**
- `vendor\bin\pest` → **122 passed (480 assertions)**; Pint PASS; `npm run build` sukses.
- Smoke test HTTP: `/pemantau/clustering` → 200, menampilkan “Clustering Pemberitaan” dan “Hasil terakhir”, tanpa form “Jalankan Clustering”; `/clustering` untuk guest tetap diarahkan ke login.

---

## Tahap 6 — Halaman Depan Publik & Mode Pemantau ✅
## Tahap 6 — Halaman Depan Publik & Mode Pemantau ✅

- [x] Beranda publik `GET /` (`LandingController` + `landing.blade.php`): latar biru bergradasi + lingkaran kuning, kartu kaca, angka publik (berita/media/isu), tombol **Pemantauan** dan **Masuk sebagai Admin atau Superuser**, tautan Monitoring/Analisis/Saluran Pemantauan. Blok “Backend belum terhubung” dihapus.
- [x] Login didesain ulang mengikuti beranda: judul **“Masuk sebagai Admin atau Superuser”**, kartu putih, toggle kata sandi (Alpine), tautan kembali ke beranda dan mode pemantau.
- [x] Login memakai **username** (kolom `users.username`, unik, dicocokkan case-insensitive dan tanpa spasi tepi). Email tetap tersimpan sebagai data akun tetapi tidak bisa dipakai untuk masuk.
- [x] Mode pemantau publik tanpa login: `/pemantau`, `/pemantau/berita`, `/pemantau/berita/{news}`, `/pemantau/analisis`, `/pemantau/trend`. Memakai ulang controller + view admin lewat prop `monitor` dan route default `monitor=true`, dengan layout publik `x-layouts.monitor`.
- [x] Read-only: tanpa tambah/ubah/hapus/ekspor; berita terhapus tidak tampil; detail tidak menampilkan “Diarsipkan oleh”/“Terakhir diperbarui”; tautan peringkat diarahkan ke `/pemantau/berita` (bukan `/news`).
- [x] Semua aksi tulis tetap di balik middleware `auth` + `role` (diuji dari sisi guest).
- [x] Animasi ringan CSS (reveal/float/pulse) dan menghormati `prefers-reduced-motion`. **GSAP/Motion/Lenis tidak dipasang** (tanpa dependency baru, menunggu persetujuan).
- [x] `optimizedFallbacks: false` pada font Bunny agar `npm run build` tetap jalan tanpa paket opsional `fontaine`.
- [x] 7 test baru `tests/Feature/PublicMonitorTest.php`; total **110 test / 428 asersi**.

**Berkas**

| Area | Berkas |
| --- | --- |
| Controller | `LandingController`; flag `monitor` di `DashboardController`, `NewsController`, `AnalysisController`, `TrendController` |
| Rute | `routes/web.php` (`landing` + grup `pemantau.*` dengan `defaults('monitor', true)`) |
| View | `landing.blade.php`, `auth/login.blade.php`, `components/layouts/{guest,monitor,app}.blade.php`, `dashboard/analysis/trends/news` (mode monitor) |
| CSS | `resources/css/app.css` (`.landing-bg`, `.landing-grid`, animasi reveal/float) |
| Test | `tests/Feature/PublicMonitorTest.php`, `AuthenticationTest` (test root diganti) |

**Bukti**
- `vendor\bin\pest` → **110 passed (428 assertions)**; Pint PASS; `npm run build` sukses (CSS 55.10 kB).
- Verifikasi browser 7/7 lolos (desktop 1440×900 + mobile 390×844): beranda tanpa “Backend belum terhubung”; tombol Pemantauan membuka `/pemantau` tanpa login; halaman pemantau tanpa kontrol tulis; detail tanpa data internal; analisis/trend publik; mobile tanpa overflow horizontal.
- Verifikasi visual: beranda, login username, dan seluruh halaman pemantau tampil sesuai rancangan di desktop maupun mobile.

---

## Tahap 7a — Kelola Akun Pengguna ✅

**Kebutuhan PRD yang sudah terpenuhi**

- [x] Menu **Pengguna** di seksi PENGATURAN (desktop + nav mobile) hanya untuk Superuser; rute `/users` memakai middleware `role:superuser`
- [x] Daftar **20 baris/halaman** urut nama + pencarian `q` (nama, username, email) + kolom **Berita Diarsipkan** (`withCount` termasuk berita terhapus)
- [x] Tambah akun: `name`, `username` (unik), `email` (unik), `role` (`superuser`/`admin`), kata sandi + konfirmasi
- [x] Ubah akun: kata sandi **opsional** (kosong = tidak diubah), username/email unik mengabaikan akun sendiri
- [x] Hapus akun dengan konfirmasi modal + notifikasi sukses
- [x] **Penjagaan hapus**: akun yang sedang dipakai login, sudah mengarsipkan berita (termasuk berita terhapus), pembuat hasil clustering terakhir, atau Superuser terakhir → ditolak dengan pesan jelas
- [x] **Penjagaan ubah**: peran akun sendiri tidak bisa diturunkan; Superuser terakhir tidak bisa dijadikan Admin
- [x] Username & email dinormalisasi **huruf kecil tanpa spasi tepi**; kata sandi di-hash oleh cast `hashed`; minimal 8 karakter + konfirmasi
- [x] Otorisasi diperiksa di server (middleware + `UserRequest::authorize()`), bukan hanya menyembunyikan tombol

**Berkas**

| Area | Berkas |
| --- | --- |
| Service | `app/Services/UserService.php` (`paginate`, `create`, `update`, `delete`, penjagaan) |
| Validasi | `app/Http/Requests/User/UserRequest.php` (normalisasi, rules, pesan Indonesia) |
| Controller | `app/Http/Controllers/UserController.php` |
| View | `resources/views/users/{index,create,edit}.blade.php`, `components/user-form.blade.php` |
| Model/Rute | `app/Models/User.php` (+ relasi `clusterRuns()`), `routes/web.php` (`Route::resource('/users')->except(['show'])`) |
| Test | `tests/Feature/User/UserManagementTest.php` (26 test) |

**Bukti**

- `vendor\bin\pint` → PASS; `vendor\bin\pest` → **148 passed (585 assertions)**; `npm run build` → sukses (`app-CVmhDMDO.css` 55.22 kB)
- `php artisan route:list --name=users` → 6 rute (`index`, `store`, `create`, `update`, `destroy`, `edit`) semuanya di balik `role:superuser`
- Smoke test HTTP nyata (MySQL `lentera`, server port 8130): login superuser → `/dashboard` · `/users` 200 + tombol Tambah · tambah akun uji sukses · cari akun sukses · form ubah 200 + petunjuk sandi · ubah tanpa sandi sukses (nama berubah) · hapus akun sukses · akun uji hilang · login admin → `/dashboard` 200 · **admin `/users` 403** · data dev kembali 2 akun (data uji dibersihkan)

**Catatan**

- PRD menyebut “nonaktifkan akun”, tetapi tabel `users` tidak punya kolom status. Untuk sementara **penonaktifan digantikan hapus dengan penjagaan**; bila pemilik proyek ingin status aktif/nonaktif, perlu kolom baru + pengecekan saat login.
- `LocalSampleSeeder` **tidak** dipanggil `DatabaseSeeder`; pengaman lingkungan produksi & idempotensi dikerjakan Tahap 7b.

---

## Tahap 7b — Data Contoh Khusus Lokal ✅

**Kebutuhan PRD yang sudah terpenuhi**

- [x] `LocalSampleSeeder` tetap **terpisah** dan **tidak** dipanggil `DatabaseSeeder` (diuji: seeder bawaan hanya membuat 2 akun + 5 kategori, 0 berita)
- [x] **Tidak berjalan di produksi**: `app()->environment(LocalSampleSeeder::BLOCKED_ENVIRONMENTS)` → seeder berhenti dengan pesan jelas (diuji + smoke `APP_ENV=production`)
- [x] **Idempoten**: URL yang sudah ada dilewati (`NewsService::findByUrl()`), dijalankan berulang tidak menggandakan berita/media/isu
- [x] Akun pembuat: admin, fallback Superuser; bila belum ada akun sama sekali seeder berhenti dengan pesan “jalankan UserSeeder dulu”
- [x] Kategori fallback dibuat bila `CategorySeeder` belum dijalankan; data contoh tetap lewat `NewsService` (media/isu `firstOrCreate`, hash URL)
- [x] Ringkasan hasil di konsol: `X berita contoh dibuat, Y dilewati karena URL sudah ada`

**Berkas**

| Area | Berkas |
| --- | --- |
| Seeder | `database/seeders/LocalSampleSeeder.php` (`BLOCKED_ENVIRONMENTS`, fallback akun/kategori, idempotensi) |
| Test | `tests/Feature/Seeders/LocalSampleSeederTest.php` (5 test) |

**Bukti**

- `vendor\bin\pint` → PASS; `vendor\bin\pest` → **153 passed (606 assertions)**
- Test baru: data contoh dibuat (3 berita, 3 media, 3 isu, pemilik admin) · produksi tidak membuat apa pun · dijalankan 2× tetap 3 berita · `DatabaseSeeder` tidak memanggil seeder contoh · tanpa akun seeder berhenti tanpa efek samping
- Smoke MySQL `lentera`: `php artisan db:seed --class=LocalSampleSeeder --force` → **0 dibuat, 3 dilewati**; dengan `APP_ENV=production` → **“data contoh tidak dibuat pada lingkungan production”**; hitungan akhir tetap `news=3 media=3 issues=3 users=2`

**Catatan**

- Data contoh hanya untuk tampilan lokal; database produksi tetap bersih dan siap diisi data nyata.
- Menjalankan `DatabaseSeeder` di produksi tetap aman (hanya akun awal + kategori), karena seeder contoh tidak ikut dipanggil.

---

## Tahap 7c — Cek Keamanan ✅

**Hasil audit**

| Area | Temuan | Bukti |
| --- | --- | --- |
| Otorisasi rute | 37 rute: seluruh rute internal di balik `auth` + `role`; `/` dan `/pemantau/*` publik sesuai PRD | `php artisan route:list -v` + test matrix |
| Mass assignment | Controller memakai `validated()`; service menyusun atribut eksplisit sehingga `created_by`, `url_hash`, `id` over-post diabaikan | Test over-posting |
| XSS | Tidak ada `{!! !!}` di seluruh view; output Blade di-escape default; `@json` memakai `JSON_HEX_TAG/APOS/AMP/QUOT` | Test payload `<script>` di judul, ringkasan, kategori, nama akun |
| SQL injection | `selectRaw`/`groupByRaw` hanya berisi string statis; filter memakai binding + `Rule::exists` | Audit manual |
| CSV injection | `csvCell()` memberi awalan `'` untuk `= + - @ TAB CR` | Test `=`, `+`, `-`, `@` |
| CSRF | Semua form tulis punya `@csrf`; POST tanpa token dijawab **419** | Smoke HTTP nyata |
| Sesi | `session()->regenerate()` setelah login, `invalidate()` + `regenerateToken()` saat logout, cookie `HttpOnly` | Smoke HTTP + code review |
| Login | Rate limit 5 percobaan/menit per username+IP, pesan seragam, email tidak bisa dipakai login | Test existing |
| Data internal | Pemantau tanpa email, “Diarsipkan oleh”, tautan internal, dan kontrol tulis; berita terhapus 404 | Test halaman publik |
| Sandi | Hash tidak pernah dirender; validasi minimal 8 karakter + konfirmasi | Test + code review |

**Hardening yang dikerjakan**

- [x] `StoreNewsRequest::authorize()` dan `CategoryRequest::authorize()` memeriksa peran Superuser/Admin sebagai lapisan kedua di samping middleware
- [x] `DELETE /news/{id}/force` menolak berita yang belum di-soft delete (`404`), sesuai PRD “hapus permanen berita yang sudah di-soft delete”
- [x] Test keamanan baru `tests/Feature/Security/SecurityAuditTest.php` (11 test / 194 asersi)

**Berkas**

| Area | Berkas |
| --- | --- |
| Test | `tests/Feature/Security/SecurityAuditTest.php` |
| Hardening | `app/Http/Requests/News/StoreNewsRequest.php`, `app/Http/Requests/Category/CategoryRequest.php`, `app/Http/Controllers/NewsController.php` |

**Bukti**

- `vendor\bin\pint` → PASS; `vendor\bin\pest` → **164 passed (800 assertions)**
- Smoke HTTP nyata (MySQL `lentera`, port 8130): cookie sesi `HttpOnly` = true · `POST /login` tanpa token = **419** · login superuser 200 → dashboard · admin `GET /users` **403** · admin `POST /users` **403** · guest `POST /users` diarahkan ke `/login` · `/pemantau/berita` 200 tanpa “Ekspor CSV”/“Tambah Berita”/tautan internal + badge “Baca saja”

**Rekomendasi (belum dikerjakan, perlu persetujuan)**

- Header keamanan (CSP, `X-Frame-Options`, `Referrer-Policy`) — di luar PRD, belum dipasang.
- Throttle `POST /clustering` untuk mencegah penyalahgunaan CPU oleh akun login.
- Produksi: `APP_DEBUG=false`, HTTPS + cookie `Secure`, dan `APP_URL` benar (sudah ditulis di `README.md`).

---

## Tahap 7d — README ✅

- [x] `README.md` ditulis ulang dalam **bahasa Indonesia**: ringkasan aplikasi, fitur, peran, teknologi, dan prasyarat
- [x] Instalasi lokal Windows + Laragon: menjalankan MySQL (Start All / `mysqld.exe` manual), membuat database `lentera`, `composer install`, menyalin `.env`, `key:generate`, `migrate --seed`, `npm install`/`npm run build`, `artisan serve`
- [x] Konfigurasi `.env` penting (`APP_*`, `DB_*`, session/cache, kredensial seeder) + perintah setelah mengubah `.env`
- [x] Akun seed + peringatan mengganti kata sandi default dan sifat `firstOrCreate`
- [x] Data contoh lokal: perintah, pengaman produksi, idempotensi, peringatan `migrate:fresh`
- [x] Perintah harian: `serve`, `dev`/`build`, `pest`, `pint`, `route:list`, `migrate`, `db:seed`, `optimize`, `tinker`
- [x] Testing: SQLite in-memory, portabilitas query, status **164 test / 800 asersi**
- [x] Struktur direktori, tabel rute + hak akses, checklist produksi (debug mati, HTTPS/Secure cookie, backup, document root), catatan keamanan, troubleshooting, catatan pengembangan
- [x] Perintah yang didokumentasikan diverifikasi: `vendor\bin\pest` → 164 passed (800 assertions) · `composer test` → sama · `vendor\bin\pint` → PASS

**Berkas:** `README.md`

---

## Tahap 8a — Berita Terbaru di Beranda Publik ✅

**Kebutuhan PRD:** halaman depan publik menampilkan cuplikan **5 berita terbaru** selain angka arsip.

- [x] `LandingController` mengirim `latest` dari `NewsStatsService::latestNews([], 5)` (berita terhapus otomatis tidak ikut)
- [x] Kartu **“Berita Terbaru”** di bawah tombol aksi beranda: tanggal, judul (maks 2 baris), media · kategori, tautan ke detail publik `/pemantau/berita/{id}`, dan tautan “Lihat arsip”
- [x] Tetap memakai gaya beranda yang ada (kaca transparan, aksen kuning) dan tetap responsif
- [x] Test baru: hanya 5 berita terbaru yang tampil, berita ke-6 tidak tampil, berita terhapus tidak tampil, tautan detail publik benar

**Berkas:** `app/Http/Controllers/LandingController.php`, `resources/views/landing.blade.php`, `tests/Feature/PublicMonitorTest.php`

---

## Tahap 8b — Halaman Berita Terhapus ✅

**Kebutuhan PRD:** Superuser dapat memulihkan dan **menghapus permanen** berita yang sudah di-soft delete, sedangkan Admin dapat memulihkan.

- [x] Rute **`GET /news/trash`** (`news.trash`, `role:superuser,admin`) didaftarkan **sebelum** `Route::resource('/news')` agar tidak tertangkap `/news/{news}`
- [x] `NewsService::trashedQuery()` + `trashedPaginate()`: hanya `onlyTrashed`, pencarian judul/ringkasan (`q`), urut `deleted_at` terbaru, **20 baris/halaman** + paginasi membawa query string
- [x] Halaman **Berita Terhapus**: kolom judul + tanggal publikasi, media, kategori, waktu dihapus; tombol **Pulihkan** untuk Superuser & Admin
- [x] Tombol **Hapus permanen** (modal konfirmasi) **hanya dirender untuk Superuser**; server tetap memeriksa `role:superuser`
- [x] Setelah hapus permanen, pengguna dikembalikan ke halaman Berita Terhapus dengan notifikasi; restore tetap menuju detail berita
- [x] Tautan **“Berita Terhapus”** ditambahkan pada toolbar Monitoring Berita (bukan di mode pemantau)
- [x] Empty state, pencarian, dan paginasi tersedia

**Berkas**

| Area | Berkas |
| --- | --- |
| Controller | `app/Http/Controllers/NewsController.php` (`trash()`, redirect `forceDestroy()`) |
| Service | `app/Services/NewsService.php` (`trashedQuery`, `trashedPaginate`) |
| View | `resources/views/news/trash.blade.php`, `resources/views/news/index.blade.php` |
| Rute | `routes/web.php` (`news.trash`) |
| Test | `tests/Feature/News/NewsTrashTest.php` (7 test), `NewsCrudTest`, `SecurityAuditTest`, `NewsIndexTest` diperbarui |

**Bukti**

- `vendor\bin\pest` → **172 passed (834 assertions)**; Pint PASS; `npm run build` sukses (CSS 56.07 kB)
- `php artisan route:list --name=news` → `news/trash` berada **di atas** `news/{news}`
- Smoke HTTP nyata (MySQL, 9/9): beranda menampilkan “Berita Terbaru” + 3 tautan (maks 5) · tambah berita uji · soft delete · **trash Superuser** menampilkan tombol Hapus permanen, **trash Admin** tidak · pulihkan → detail · hapus lagi → **hapus permanen** sukses · item hilang dari trash · data dev kembali `news=3 media=3 issues=3 users=2`

**Catatan**

- Menghapus permanen hanya bisa untuk berita yang sudah di-soft delete (404 bila masih aktif) — sesuai PRD & hardening Tahap 7c.
- Media/isu yang dibuat saat berita uji tetap ada (perilaku normal `firstOrCreate`); smoke memakai nama media/isu yang sudah ada agar data dev tidak berubah.

---

## Tahap 8c — Nonaktifkan Akun ✅

**Kebutuhan PRD:** Superuser dapat “tambah, ubah, **nonaktifkan** akun Superuser/Admin”.

- [x] Migrasi `users.is_active` (boolean, default `true`) + cast + state factory `inactive()`
- [x] Halaman **Pengguna** menampilkan badge **Aktif/Nonaktif** dan tombol **Nonaktifkan/Aktifkan** (hanya untuk akun lain; akun sendiri menampilkan “Akun Anda”)
- [x] Rute **`PATCH /users/{user}/status`** (`users.status`, `role:superuser`) + `UserStatusRequest` (validasi boolean, otorisasi Superuser)
- [x] Penjagaan: tidak bisa mengubah status akun sendiri; Superuser aktif terakhir tidak bisa dinonaktifkan/diturunkan/dihapus
- [x] Login akun nonaktif ditolak dengan pesan jelas; akun aktif tetap bisa masuk
- [x] Middleware **`EnsureUserIsActive`** dipasang pada grup `web`: sesi akun yang dinonaktifkan langsung dicabut pada request berikutnya (termasuk cookie “remember me”), lalu diarahkan ke `/login`
- [x] Akun baru selalu dibuat aktif

**Berkas**

| Area | Berkas |
| --- | --- |
| Migrasi/Model | `2026_09_12_000002_add_is_active_to_users_table.php`, `app/Models/User.php` |
| Middleware | `app/Http/Middleware/EnsureUserIsActive.php`, `bootstrap/app.php` |
| Login | `app/Http/Requests/Auth/LoginRequest.php` |
| Service/Validasi | `app/Services/UserService.php` (`setActive`, penjagaan), `app/Http/Requests/User/UserStatusRequest.php` |
| Controller/Rute | `app/Http/Controllers/UserController.php` (`updateStatus`), `routes/web.php` |
| View | `resources/views/users/index.blade.php` |
| Test | `tests/Feature/User/UserStatusTest.php` (12 test) |

**Bukti**

- `vendor\bin\pest` → **184 passed (876 assertions)**; Pint PASS; `npm run build` sukses (CSS 56.26 kB)
- `php artisan migrate --force` → kolom `is_active` ditambahkan pada DB dev
- Smoke HTTP nyata (11/11): tambah akun uji · badge Aktif + tombol Nonaktifkan · nonaktifkan sukses · badge Nonaktif + tombol Aktifkan · **login akun nonaktif ditolak** dengan pesan di `/login` · dashboard ditolak · aktifkan kembali → login sukses · nonaktifkan saat sesi berjalan → **sesi dicabut** ke `/login` · akun uji dihapus · data dev kembali `users=2, nonaktif=0`
- Perbaikan saat smoke: semula pesan login nonaktif hilang karena sesi di-`invalidate()` sebelum error di-flash; diperbaiki dengan `session()->regenerate()` + `regenerateToken()` agar URL sebelumnya tetap tersimpan.

**Catatan**

- Status hanya dapat diubah Superuser; Admin tidak melihat tombol dan tetap mendapat **403** bila memanggil rute langsung.
- Menonaktifkan akun tidak menghapus data arsip; akun bisa diaktifkan kembali.

---

## Tahap 9a — Header Keamanan & Throttle Clustering ✅

- [x] Middleware global `AddSecurityHeaders`: `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Cross-Origin-Opener-Policy: same-origin`
- [x] `Strict-Transport-Security` hanya dikirim pada request HTTPS
- [x] CSP: `default-src 'self'`, `base-uri 'self'`, `object-src 'none'`, `frame-ancestors 'none'`, `form-action 'self'`, font/img self+data; `'unsafe-inline'`/`'unsafe-eval'` untuk Alpine & skrip Chart inline; origin Vite dev hanya di `local`
- [x] `POST /clustering` dibatasi **5 percobaan/menit** per akun+IP (`throttle:5,1`) untuk mencegah beban CPU berulang

**Berkas:** `app/Http/Middleware/AddSecurityHeaders.php`, `bootstrap/app.php`, `routes/web.php`, `tests/Feature/Security/SecurityAuditTest.php`, `tests/Feature/Clustering/ClusteringTest.php`

**Bukti:** `vendor\bin\pest` → **186 passed (899 assertions)**; smoke HTTP: `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy`, CSP lengkap pada `/`; test ke-6 `POST /clustering` → **429**

---

## Tahap 9b — Self-Host Font Instrument Sans ✅

- [x] 4 file `woff2` (400/500/600/700) disalin ke `resources/fonts/`
- [x] `@font-face` ditulis di `resources/css/app.css` dengan `font-display: swap`
- [x] Plugin font Bunny dihapus dari `vite.config.js`; tipografi dev = produksi
- [x] Build menyalin font ke `public/build/assets` dan mencatatnya di manifest

**Bukti:** `npm run build` → 4 `@font-face`, 4 file `instrument-sans-*.woff2` (16.8–17.4 kB); smoke: CSS ber-hash dimuat pada beranda

---

## Tahap 9c — GSAP + Motion + Lenis ✅

- [x] Dependency: `gsap ^3.15.1`, `motion ^15.0.2`, `lenis ^1.3.30`
- [x] `resources/js/public-motion.js`: **Lenis** smooth scroll, **GSAP** timeline hero, **Motion** `inView` untuk reveal seksi
- [x] Skrip hanya dimuat di layout **beranda, login (guest), dan pemantau**; panel admin tidak memuatnya
- [x] Semua animasi + smooth scroll **dimatikan** bila `prefers-reduced-motion: reduce`; konten tetap terlihat tanpa JS
- [x] Animasi CSS `.reveal` diganti atribut `data-motion-hero` / `data-motion-item` / `data-motion-reveal`; tabel & grafik data tidak dianimasikan
- [x] Aturan CSS Lenis + `will-change` ditambahkan; `@vite` layout publik menyertakan entry `public-motion`

**Berkas:** `resources/js/public-motion.js`, `vite.config.js`, `resources/css/app.css`, `resources/views/{landing,auth/login,components/layouts/{guest,monitor}}.blade.php`, `package.json`

**Bukti:** `npm run build` → `public-motion-Cf33obYK.js` 171.94 kB (gzip 62.60 kB), `app.js` tetap 247.61 kB; smoke: `public-motion` dimuat di `/`, `/login`, `/pemantau/berita`, **tidak** di `/dashboard`

**Catatan**

- Animasi JS tidak diverifikasi lewat browser otomatis (Chrome tidak tersedia di lingkungan ini); verifikasi dilakukan lewat build, HTML, dan aturan reduced-motion. Disarankan cek visual manual sekali.
- File `public/hot` basi dari `npm run dev` membuat semua aset memakai URL dev; hapus file itu (atau jalankan `npm run dev`) sebelum memakai build. Sudah ditambahkan ke troubleshooting README.

---

## Pengembangan Lanjutan (opsional)

Semua item gap awal sudah selesai. Ide opsional berikutnya (belum diminta):

- Uji browser end-to-end (Playwright/Dusk) — butuh dependency baru.
- CSP berbasis nonce untuk menghapus `'unsafe-inline'`/`'unsafe-eval'` (perlu refactor skrip inline & build Alpine).
- Reset kata sandi mandiri — di luar cakupan PRD v1.

---

## Keputusan yang Sudah Disepakati

| # | Topik | Keputusan |
| --- | --- | --- |
| 1 | Laravel Boost | **Tidak dipasang** (aturan PRD: tanpa package tambahan) |
| 2 | Database test | SQLite in-memory; query wajib portabel |
| 3 | Clustering >500 berita | Ambil 500 terbaru berdasarkan `published_at` (dikerjakan Tahap 5) |
| 4 | Normalisasi URL | `trim` + lowercase skema/host + buang trailing slash; path & query tetap |
| 5 | Alur restore | Validasi gagal + kartu "Pulihkan berita terhapus" di halaman Tambah |
| 6 | Kolom CSV | Judul, Media, Kategori, Isu, Tanggal Publikasi, URL, Ringkasan; delimiter koma; sel berbahaya diberi `'` |
| 7 | Trend | Default granularitas **bulan**, rentang `date_from`/`date_to` (default 1 Jan tahun berjalan – hari ini), segmented control harian/mingguan/bulanan, pembanding otomatis |
| 8 | Analisis | Default periode **1 Jan tahun berjalan – hari ini**, peringkat **10 teratas** per isu/kategori/media, klik baris → `/news` terfilter **+ periode** ikut terbawa |
| 9 | Pembeda Superuser vs Admin | **Kelola akun** (`/users`, CRUD khusus Superuser, dikerjakan Tahap 7a) + hapus permanen berita |
| 10 | Saran otomatis media/isu | `<datalist>` bawaan browser, tanpa JS/package baru |
| 11 | Referensi desain | **Prodex Admin Dashboard** (Dribbble); token `canvas #EBEBEE`, `ink #151515`, `brand #3D48E8`, `accent #E06542`, `line #ECECF0` |
| 12 | Elemen referensi yang tidak dipakai | bell notifikasi, toggle dark mode, kartu promo "Upgrade", grup avatar +2, hint ⌘K, dropdown workspace (bukan fitur PRD) |
| 13 | Data contoh lokal | `LocalSampleSeeder` (3 berita) untuk verifikasi tampilan; **tidak** dipanggil `DatabaseSeeder`, **diblokir di `production`**, dan **idempoten** (URL yang sudah ada dilewati); jalankan manual |
| 14 | Kelola kategori | **Superuser & Admin**; hapus ditolak bila kategori masih dipakai berita (termasuk berita terhapus) |
| 15 | Warna korporat | **Biru `#004AAD` = primary** (tombol, link, nav aktif, logo); **Kuning `#FDB715` = highlight/status** (penanda nav aktif, badge kategori, chip KPI, seri chart kedua); merah `#E06542` khusus hapus |
| 16 | Filter dashboard | Parameter `date_from`, `date_to`, `media_id`, `category_id`, `issue_id` (memakai ulang `NewsFilterRequest`), disimpan di query string |
| 17 | Grafik dashboard | Tren 12 bulan = line biru; kategori = doughnut biru/kuning dengan legenda jumlah + persentase berkoma |
| 18 | Query bulanan portabel | `substr(news.published_at, 1, 7)` + `groupByRaw` (jalan di MySQL & SQLite) |
| 19 | Bucket trend | Hitung per tanggal (`whereDate` + group by tanggal), lalu kelompokkan ke minggu (mulai Senin)/bulan di PHP; kunci tanggal dinormalisasi `substr(...,0,10)` karena SQLite menyimpan datetime |
| 20 | Animasi (permintaan pemilik proyek) | **GSAP ^3.15 + Motion ^15 + Lenis ^1.3** terpasang (Tahap 9c); hanya dimuat di beranda, login, dan pemantau; panel admin tanpa bundle motion; `prefers-reduced-motion` mematikan animasi & smooth scroll |
| 21 | Clustering | Stopword Indonesia di `app/Support/IndonesianStopwords.php`; TF-IDF + cosine similarity + agglomerative average linkage; ambang default 0,30 (0,10–0,80); maks 500 berita terbaru; label 3 kata; simpan hanya hasil terakhir; “Tidak terkelompok” disimpan sebagai cluster khusus |
| 22 | Kelola akun | CRUD `/users` khusus Superuser; username & email huruf kecil; sandi minimal 8 karakter + konfirmasi; hapus ditolak bila akun dipakai login / punya berita / pembuat clustering terakhir / Superuser terakhir |
| 23 | Keamanan | Hapus permanen hanya untuk berita ter-soft delete; FormRequest tulis memeriksa peran; CSRF & escape Blade default Laravel; rekomendasi header keamanan + throttle clustering menunggu persetujuan |
| 24 | Dokumentasi | `README.md` berbahasa Indonesia sebagai panduan operasional; spesifikasi di `PRD.md`; status pekerjaan di `PROGRESS.md` |
| 25 | Berita terhapus | Halaman `/news/trash` (Superuser & Admin): 20 baris/halaman + pencarian, tombol **Pulihkan**, dan **Hapus permanen** khusus Superuser (kembali ke halaman trash setelahnya) |
| 26 | Beranda publik | Cuplikan **5 berita terbaru** dari `NewsStatsService::latestNews([], 5)`; berita terhapus tidak ditampilkan |
| 27 | Status akun | `users.is_active` default aktif; toggle di `/users` lewat `PATCH /users/{id}/status` khusus Superuser; login & sesi akun nonaktif langsung dicabut |
| 28 | Header keamanan | `AddSecurityHeaders` global: nosniff, XFO DENY, Referrer-Policy, Permissions-Policy, COOP, HSTS saat HTTPS, CSP (unsafe-inline/eval untuk Alpine & Chart inline); origin Vite dev hanya di `local` |
| 29 | Throttle clustering | `POST /clustering` maksimal **5 percobaan/menit** per akun+IP |
| 30 | Font & motion | Instrument Sans self-host di `resources/fonts`; `public-motion.js` (GSAP/Motion/Lenis) hanya di layout publik/guest/pemantau |

---

## Inventaris Test (186 test / 899 asersi)

| Berkas | Jumlah | Cakupan |
| --- | --- | --- |
| `tests/Feature/Auth/AuthenticationTest.php` | 16 | Guest ditolak, layar login, login username admin/superuser (case-insensitive), email ditolak, kredensial salah, wajib isi, throttle 5×, logout, beranda publik di `/` |
| `tests/Feature/Auth/RoleAccessTest.php` | 5 | Superuser buka `/users` 200, Admin 403, guest redirect, menu hanya Superuser, cast enum |
| `tests/Feature/FoundationTest.php` | 3 | TZ + locale, seeder 1 superuser + 1 admin + 5 kategori, idempoten |
| `tests/Feature/NewsModelTest.php` | 5 | Relasi berita, soft delete, `url_hash` unik, isu nullable, pivot clustering |
| `tests/Feature/News/NewsCrudTest.php` | 27 | CRUD, media/isu dipakai ulang, 13 kasus validasi, URL ganda, tawaran restore, force delete, guard guest |
| `tests/Feature/News/NewsIndexTest.php` | 6 | Urutan & 20/halaman, cari judul+ringkasan, filter, paginasi bawa filter, sembunyikan terhapus, empty state |
| `tests/Feature/News/NewsExportTest.php` | 3 | Ekspor sesuai filter + header CSV, formula injection, tanpa berita terhapus |
| `tests/Feature/Category/CategoryCrudTest.php` | 11 | Daftar + jumlah pemakai, tambah (spasi dirapikan), nama duplikat, validasi, ubah, hapus, **hapus ditolak bila terpakai**, akses dua peran, menu sidebar, guard guest |
| `tests/Feature/Dashboard/DashboardStatsTest.php` | 9 | Metrik hanya berita aktif, filter tanggal/media/kategori/isu, seri 12 bulan, distribusi kategori + persentase, top isu/media, 10 terbaru, kanvas grafik, empty state, guard guest |
| `tests/Feature/Analysis/AnalysisTest.php` | 8 | Default periode tahun berjalan, peringkat + persentase, tautan arsip terfilter, periode eksplisit, periode kosong, periode terbalik ditolak, berita terhapus diabaikan, guard guest |
| `tests/Feature/Trend/TrendTest.php` | 10 | Default bulan + tahun berjalan, pembanding sama panjang, perubahan `null` → “baru”, granularitas hari/minggu, filter kategori & isu, top 5 kenaikan isu, periode kosong = 0, soft delete diabaikan, granularitas invalid ditolak, guard guest |
| `tests/Feature/Clustering/ClusteringTest.php` | 13 | Stopword/punctuation/URL, cluster berita setopik vs tidak, ambang similarity, label maks 3 kata, hanya hasil terakhir, limit 500 (diuji kecil), soft delete diabaikan, jalankan dari halaman admin, validasi periode/ambang, guard guest, halaman publik read-only, empty state, **throttle 5×/menit** |
| `tests/Feature/PublicMonitorTest.php` | 8 | Beranda publik + angka tanpa berita terhapus, **5 berita terbaru di beranda**, pemantau tanpa login, arsip read-only, detail tanpa data internal, analisis/trend publik, aksi tulis tertutup, pintasan dashboard untuk user login |
| `tests/Feature/News/NewsTrashTest.php` | 7 | Guard guest, daftar hanya berita terhapus + tombol sesuai peran, pencarian, pulihkan, hapus permanen Superuser, admin 403, empty state |
| `tests/Feature/User/UserManagementTest.php` | 26 | Daftar + cari akun, jumlah berita termasuk terhapus, form tambah/ubah, tambah (normalisasi username/email + hash sandi), validasi 8 kasus, duplikat username/email, ubah tanpa/ganti sandi, unik abaikan diri sendiri, larangan ubah peran sendiri, hapus, penjagaan hapus (diri sendiri/berita/clustering), admin 403, guest redirect |
| `tests/Feature/User/UserStatusTest.php` | 12 | Akun aktif default, nonaktifkan/aktifkan, larangan mengubah status sendiri, penjagaan Superuser aktif terakhir, login akun nonaktif ditolak, sesi dicabut, badge & tombol status, admin 403, guest redirect, validasi payload |
| `tests/Feature/Seeders/LocalSampleSeederTest.php` | 5 | 3 berita contoh milik admin + media/isu, tidak berjalan di `production`, idempoten saat dijalankan 2×, tidak dipanggil `DatabaseSeeder`, berhenti aman tanpa akun |
| `tests/Feature/Security/SecurityAuditTest.php` | 12 | Matrix otorisasi guest/admin/superuser, aksi tulis guest tertutup tanpa perubahan data, pemantau read-only tanpa data internal, XSS ter-escape (judul/ringkasan/kategori/nama akun), hash sandi tidak dirender, over-posting diabaikan, URL non-http ditolak, CSV injection, hapus permanen hanya berita ter-soft delete, **header keamanan + CSP** |

---

## Riwayat

| Tanggal | Kegiatan | Hasil |
| --- | --- | --- |
| 12 Agu 2026 | PRD dipelajari, lingkungan diperiksa (MySQL mati, Pest/Alpine/Chart.js belum ada) | Rencana disepakati |
| 12 Agu 2026 | `PRD.md` diperbarui: 3 peran, halaman depan publik, mode pemantau, rute & desain baru, tahapan menjadi 7 | PRD versi baru |
| 12 Agu 2026 | Tahap 0–1: paket, config, 8 migrasi, model, seeder, login + throttle, layout & sidebar | 27 test lulus |
| 12 Agu 2026 | Revisi Tahap 1 untuk 3 peran (`users.role`, `UserSeeder`, middleware `role`, menu Pengguna) | 27 test lulus, Admin 403 di `/users` |
| 12 Agu 2026 | Tahap 2: Monitoring Berita (service, form request, CRUD, filter, ekspor CSV, dedup/restore, factory) | **63 test lulus**, smoke test 6 langkah lolos |
| 12 Agu 2026 | Dibuat `PROGRESS.md` (berkas ini) sebagai daftar status tunggal | — |
| 12 Agu 2026 | **Refresh desain** mengikuti referensi Prodex: token warna, floating shell, sidebar 2 seksi + pill instansi, topbar baru, komponen `stat-card`/`badge`, refactor seluruh halaman & form | 63 test lulus, CSS 55.95 kB, **7/7 verifikasi visual** lolos |
| 12 Agu 2026 | Panel admin dibuat **full screen tanpa gap** (shell `min-h-screen w-full`, sidebar `h-screen` sticky, topbar sticky) | 5/5 verifikasi visual lolos (shell 0,0 1440×900, radius 0) |
| 12 Agu 2026 | **Sidebar dibuat lebih bold** (menu 600, aktif 700) + weight 700 Instrument Sans di `vite.config.js`; perbaiki test flaky "tanggal melebihi hari ini" (pakai `addDays(2)` karena dijalankan lewat tengah malam) | 63 test lulus |
| 12 Agu 2026 | **Tahap 2.5:** CRUD Kategori Berita (menu Pengaturan, penjagaan hapus) + palet baru biru `#004AAD` / kuning `#FDB715` | **74 test lulus**, 6/6 verifikasi visual |
| 12 Agu 2026 | **Tahap 3a:** `NewsStatsService` + dashboard (filter, 4 KPI, grafik tren 12 bulan, **grafik kategori**, top 5 isu/media, 10 terbaru) | **83 test lulus**, 5/5 verifikasi visual |
| 12 Agu 2026 | **Tahap 3b:** halaman Analisis (peringkat isu/kategori/media 10 teratas, persentase berkoma, klik → arsip terfilter + periode, catatan berita tanpa isu) | **91 test lulus**, 4/4 verifikasi visual |
| 12 Agu 2026 | **Tahap 4:** Trend Berita (granularitas hari/minggu/bulan, pembanding periode sebelumnya, grafik 2 seri biru/kuning, tabel rincian + badge “baru”, top 5 isu kenaikan) | **101 test lulus**, 5/5 verifikasi visual |
| 12 Sep 2026 | **Tahap 6:** beranda publik (`/`) sesuai referensi + login “Masuk sebagai Admin atau Superuser” + mode pemantau read-only (`/pemantau`, `/pemantau/berita`, `/pemantau/berita/{id}`, `/pemantau/analisis`, `/pemantau/trend`); animasi CSS tanpa dependency baru | **108 test lulus**, 7/7 verifikasi browser desktop + mobile |
| 12 Sep 2026 | **Login memakai username**: migrasi `users.username` (unik) + backfill akun lama dari email, `LoginRequest` mencocokkan username case-insensitive, form login tanpa email, seeder/factory/test diperbarui | **110 test lulus** |
| 12 Sep 2026 | **Tahap 5:** Clustering (stopword Indonesia, TF-IDF + cosine similarity + agglomerative average linkage, ambang 0,10–0,80, maks 500 berita, label 3 kata, “Tidak terkelompok”, simpan hasil terakhir, halaman admin & pemantau read-only) | **122 test lulus**, smoke test HTTP |
| 12 Sep 2026 | **Tahap 7a:** Kelola Akun Pengguna di `/users` (khusus Superuser) — daftar/cari, tambah, ubah (sandi opsional), hapus, penjagaan peran/relasi data, normalisasi username & email | **148 test lulus (585 asersi)**, smoke HTTP 11/11, build sukses |
| 12 Sep 2026 | **Tahap 7b:** Data contoh lokal — pengaman `production`, idempotensi berbasis URL, fallback akun/kategori, ringkasan hasil di konsol | **153 test lulus (606 asersi)**, smoke seeder dev: 0 dibuat/3 dilewati, produksi dilewati |
| 12 Sep 2026 | **Tahap 7c:** audit keamanan (otorisasi, mass assignment, XSS, SQL, CSRF, sesi, CSV injection, data internal) + hardening FormRequest & hapus permanen | **164 test lulus (800 asersi)**, smoke keamanan HTTP 8/8 |
| 12 Sep 2026 | **Tahap 7d:** `README.md` bahasa Indonesia — instalasi Laragon, konfigurasi `.env`, akun seed, data contoh, perintah harian, testing, rute, checklist produksi, troubleshooting | Perintah dokumentasi diverifikasi (`pest`, `composer test`, `pint`) |
| 12 Sep 2026 | **Tahap 8a–8b:** 5 berita terbaru di beranda publik + halaman **Berita Terhapus** (`/news/trash`) dengan pulihkan & hapus permanen sesuai peran | **172 test lulus (834 asersi)**, build sukses, smoke HTTP 9/9 |
| 12 Sep 2026 | **Tahap 8c:** nonaktifkan akun (`users.is_active`, toggle di `/users`, login ditolak, middleware `EnsureUserIsActive` mencabut sesi) | **184 test lulus (876 asersi)**, smoke HTTP 11/11 |
| 12 Sep 2026 | **Tahap 9a–9c:** header keamanan + throttle clustering, self-host font, dan GSAP/Motion/Lenis khusus halaman publik | **186 test lulus (899 assertions)**, build sukses, smoke header/font/motion |

---

## Catatan Penting / Risiko

1. **MySQL Laragon dijalankan manual** (bukan service) — nyalakan sebelum `php artisan` apa pun yang menyentuh DB.
2. `GET /` sekarang beranda publik (`LandingController`), bukan redirect. Test root ada di `AuthenticationTest` dan `PublicMonitorTest`.
3. Tidak ada halaman placeholder yang tersisa: dashboard, analysis, trends, monitoring, kategori, clustering, dan pengguna sudah berisi.
4. Chart.js dipakai di dashboard, trend, dan mode pemantau.
5. **Semua agregasi wajib lewat `NewsStatsService`** — jangan menulis query agregat baru langsung di controller/view.
6. Sebelum menutup satu tahap, wajib: `vendor\bin\pint` → `vendor\bin\pest` → `npm run build` (bila view/CSS berubah) → smoke test → perbarui berkas ini.
7. **Referensi desain hanya di `PRD.md`.** Tidak ada aset gambar atau folder evidence di repositori. Verifikasi tampilan cukup lewat test otomatis dan pengecekan browser langsung; **jangan membuat atau menyimpan aset gambar/evidence baru**.
8. **Data contoh lokal:** 3 berita + media/isu contoh ada di database dev (hasil `LocalSampleSeeder`). Seeder ini **tidak** dipanggil `DatabaseSeeder`, **tidak berjalan bila `APP_ENV=production`**, dan **idempoten** (URL yang sudah ada dilewati). Jalankan manual `php artisan db:seed --class=LocalSampleSeeder`. Membersihkan seluruh data: `php artisan migrate:fresh --seed`.
9. Komponen desain baru dipakai ulang di tahap berikutnya: `x-stat-card` (KPI), `x-badge` (status/kategori), kelas `.field` / `.btn-primary` / `.table-head`.
10. **Font self-host:** Instrument Sans (400/500/600/700) dimuat dari `resources/fonts` melalui `@font-face` di `app.css`, sehingga mode dev dan hasil build memakai tipografi yang sama. Jangan menambah font eksternal tanpa memperbarui `font-src` pada CSP.
11. Test tanggal memakai `now()->addDays(2)` untuk kasus "melebihi hari ini" agar tidak flaky saat test dijalankan lewat tengah malam.
12. Token `brand-soft` **dihapus**, diganti `gold` (`#FDB715`). Jangan memakai `brand-soft` lagi di view baru.
13. Halaman Kategori menampilkan error `category` di atas tabel (bukan di dalam form) karena penolakan hapus terjadi di level daftar.
14. **GSAP, Motion, dan Lenis terpasang** (`gsap ^3.15.1`, `motion ^15.0.2`, `lenis ^1.3.30`). `public-motion.js` hanya dimuat di layout beranda, login, dan pemantau; jangan mengimpor di `app.js` agar panel admin tetap ringan. Semua animasi/smooth scroll wajib dimatikan saat `prefers-reduced-motion: reduce`.
15. Kelola kategori & hapus permanen berita hanya untuk peran berhak; cek ulang middleware saat menambah rute baru.
16. **Mode pemantau** memakai ulang controller + view admin dengan prop `monitor` dan route default `monitor=true`. Saat menambah halaman admin baru, jangan menautkannya ke area publik tanpa prop tersebut. View read-only tidak boleh memuat tombol tambah/ubah/hapus/ekspor dan tidak menampilkan data internal (mis. nama pengarsip).
17. `vite.config.js` tidak lagi memakai plugin font Bunny; font Instrument Sans di-self-host di `resources/fonts`. Entry `public-motion` ditambahkan ke `input` Vite dan hanya direferensikan layout publik.
18. **Login memakai `users.username`** (unik, huruf kecil, dicocokkan case-insensitive setelah `trim`). Email tetap ada di tabel untuk data akun, tetapi tidak boleh dipakai untuk autentikasi; jangan mengembalikan input email ke form login. Akun lama di-backfill otomatis oleh migrasi `2026_09_12_000001_add_username_to_users_table`.
19. **Clustering** hanya menyimpan hasil terakhir: proses baru menghapus `cluster_runs` lama (cascade ke `clusters` dan `cluster_news`). Berita terhapus tidak diproses dan otomatis tidak tampil di relasi cluster. Ambang di-clamp ke 0,10–0,80 dan maksimal 500 berita terbaru per proses. Stopword ada di `app/Support/IndonesianStopwords.php`; jangan memindahkan logika agregasi ke view.
20. **Kelola akun (Tahap 7a)** memakai `UserService`: username/email selalu disimpan huruf kecil tanpa spasi tepi; sandi di-hash oleh cast `hashed`; hapus akun ditolak bila akun sedang dipakai login, sudah mengarsipkan berita (termasuk terhapus), menjadi pembuat hasil clustering terakhir, atau Superuser terakhir. **Nonaktifkan akun** sudah tersedia sejak Tahap 8c (`users.is_active` + middleware `EnsureUserIsActive`).
21. **Keamanan (Tahap 7c + 9a):** jangan memakai `{!! !!}` untuk data pengguna; semua input masuk lewat `validated()`. `DELETE /news/{id}/force` hanya untuk berita yang sudah di-soft delete (404 bila masih aktif). FormRequest tulis memeriksa peran sebagai lapisan kedua. Header keamanan (CSP/XFO/Referrer/Permissions/COOP) ditambahkan global, `POST /clustering` dibatasi 5×/menit. CSP masih memakai `'unsafe-inline'`/`'unsafe-eval'` karena Alpine & skrip Chart inline; nonce-based CSP dicatat sebagai ide opsional.
22. **`README.md` adalah panduan operasional** (instalasi, perintah, akun seed, data contoh, produksi, troubleshooting). Setiap menambah/mengubah perintah, variabel `.env`, rute, atau akun seed: perbarui `README.md` bersama `PROGRESS.md`.
23. **Halaman Berita Terhapus (`/news/trash`)** menampilkan `onlyTrashed` 20 baris/halaman + pencarian. Admin dapat memulihkan; tombol **Hapus permanen** hanya dirender untuk Superuser (server tetap memeriksa `role:superuser`). Setelah hapus permanen, pengguna dikembalikan ke halaman trash; restore tetap menuju detail berita. Beranda publik menampilkan **5 berita terbaru** lewat `NewsStatsService::latestNews([], 5)`, tanpa berita terhapus.
24. **Status akun (Tahap 8c):** `users.is_active` default `true`; middleware `EnsureUserIsActive` (grup `web`) mencabut sesi akun nonaktif pada request berikutnya. Login akun nonaktif ditolak dengan pesan di `/login`, dan Superuser tidak bisa menonaktifkan akun sendiri atau Superuser aktif terakhir. Toggle hanya lewat `PATCH /users/{id}/status` (Superuser); Admin mendapat 403.
25. **Motion publik (Tahap 9c):** gunakan atribut `data-motion-hero` + `data-motion-item` (GSAP `from`), `data-motion-reveal` (Motion `inView`), dan Lenis untuk smooth scroll. Jangan menambahkan animasi pada tabel/grafik data dan jangan memuat `public-motion.js` di layout admin.
26. **`public/hot` basi:** bila setelah `npm run dev` dihentikan tampilan kehilangan CSS/JS, hapus `public/hot` atau jalankan `npm run build`. File ini tidak masuk git (di-ignore).
