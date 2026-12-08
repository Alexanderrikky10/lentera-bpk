# LENTERA — Daftar Pekerjaan (Progress Log)

> **Cara pakai:** berkas ini adalah **satu-satunya daftar status pekerjaan**. Spesifikasi produk tetap di `PRD.md`.
> Setiap satu tahap selesai: (1) centang checklist, (2) perbarui tabel **Ringkasan Tahap**, (3) tambah baris di **Riwayat**, (4) tempel hasil test terakhir.
> Jangan mencentang item tanpa bukti.

**Terakhir diperbarui:** 12 Agustus 2026 (Trend Berita)
**Test terakhir:** `101 passed (358 assertions)` — `vendor\bin\pest`
**Verifikasi visual terakhir:** 5/5 passed — granularitas Harian/Mingguan/Bulanan berfungsi, grafik 2 seri (biru `#004AAD` + kuning `#FDB715` putus-putus) ter-render, tabel rincian dengan badge “baru”, top 5 isu kenaikan, periode kosong tampil 0
**Tahap aktif berikutnya:** Tahap 3 — Dashboard dan Analisis

---

## Ringkasan Tahap

| # | Tahap (PRD) | Status | Bukti singkat |
| --- | --- | --- | --- |
| 0.5 | **Refresh desain** mengikuti referensi Prodex Admin Dashboard | ✅ **Selesai** | 7 pemeriksaan visual passed + 4 screenshot di `docs/screenshots/` |
| 1 | Setup, migrasi, model, seeder (superuser + admin), login tunggal + rate limit, middleware peran, layout & sidebar | ✅ **Selesai** | 27 test (saat itu) + smoke test peran (Superuser 200 / Admin 403) |
| 2 | Monitoring Berita: CRUD, filter, ekspor, feature test | ✅ **Selesai** | 63 test (216 asersi) + smoke test 6 langkah |
| 2.5 | **Kategori Berita (CRUD)** + palet **biru `#004AAD`** & **kuning `#FDB715`** | ✅ **Selesai** | 74 test (252 asersi) + 6/6 verifikasi visual |
| 3a | **Dashboard**: filter (tanggal/media/kategori/isu), metrik, grafik tren 12 bulan + **grafik kategori**, top 5 isu & media, 10 berita terbaru (`NewsStatsService`) | ✅ **Selesai** | 83 test (289 asersi) + 5/5 verifikasi visual |
| 3b | **Analisis**: peringkat isu/kategori/media + persentase + klik ke arsip terfilter (periode ikut terbawa) | ✅ **Selesai** | 91 test (313 asersi) + 4/4 verifikasi visual |
| 4 | **Trend Berita**: granularitas hari/minggu/bulan, pembanding periode sebelumnya, 5 isu kenaikan, periode kosong = 0 | ✅ **Selesai** | 101 test (358 asersi) + 5/5 verifikasi visual |
| 5 | Clustering (`ClusteringService`) | ⏳ Belum | — |
| 6 | Halaman depan publik + mode pemantau (tanpa login) | ⏳ Belum | — |
| 7 | Data contoh, cek keamanan, README | ⏳ Belum | — |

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

| Peran | Email | Password |
| --- | --- | --- |
| Superuser | `superuser@lentera.test` | `password` |
| Admin | `admin@lentera.test` | `password` |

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

**Sumber acuan:** Dribbble "Prodex: Admin Dashboard Design" (Barly Design). Gambar disimpan lokal: `docs/reference/prodex-1.jpg`, `docs/reference/prodex-2.jpg`.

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

**Penyesuaian full-bleed (revisi pemilik proyek):** gap kiri/kanan/atas/bawah pada referensi ternyata hanya bingkai screenshot, bukan bagian desain. Panel admin diubah menjadi **full screen**: `.shell` = `flex min-h-screen w-full bg-white` (padding luar, `rounded-[26px]`, border, dan `max-w` dihapus), body tanpa padding, sidebar `lg:sticky lg:top-0 lg:h-screen`, topbar `sticky top-0 z-10 bg-white`. Halaman non-panel (login, nanti halaman depan & pemantau) tetap memakai kanvas `#EBEBEE` dengan kartu berbingkai.

**Bukti**
- `npm run build` → CSS `app-_6B_AbCV.css` 55.35 kB
- `vendor\bin\pest` → **63 passed (216 assertions)** (tidak ada test yang rusak akibat refactor)
- Verifikasi browser headless (Chrome 158): run 1 = 7/7 passed (login, login-submit, dashboard, monitoring berita, detail berita, pengguna, nav mobile); run 2 (setelah full-bleed) = 5/5 passed — shell di `x:0,y:0, 1440×900`, `border-radius: 0`, `border: 0`, body padding 0, sidebar `0,0 256×900` + pembatas 1px, header `position: sticky; top: 0`, mobile 390 tanpa overflow horizontal (tabel scroll di dalam kontainernya).
- Screenshot terbaru: `docs/screenshots/01-login.png`, `02-dashboard.png`, `03-monitoring-berita.png`, `05-mobile-berita.png`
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
- Screenshot: `docs/screenshots/07-kategori.png`, `06-sidebar.png`, `02-dashboard.png`, `03-monitoring-berita.png`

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
- Screenshot: `docs/screenshots/02-dashboard.png`, `08-dashboard-grafik.png`, `09-dashboard-filter.png`, `10-dashboard-daftar.png`, `11-dashboard-kosong.png`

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
- Screenshot: `docs/screenshots/12-analisis.png`, `13-analisis-klik-arsip.png`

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
- Screenshot: `docs/screenshots/14-trend-berita.png`, `15-trend-grafik.png`, `16-trend-mingguan.png`, `17-trend-tabel-isu.png`, `18-trend-kosong.png`

---

## Tahap Berikutnya (belum dikerjakan)

### Tahap 5 — Clustering ⏳
- [ ] `app/Services/ClusteringService.php` + daftar **stopword Indonesia**
- [ ] Teks = judul + ringkasan + isu → lowercase, buang tanda baca & stopword; **TF-IDF**, **cosine similarity**, **agglomerative average linkage**
- [ ] Ambang default **0,30** (rentang 0,10–0,80), maksimal **500 berita**, label = 3 kata berbobot tertinggi
- [ ] Berita tanpa pasangan → **"Tidak terkelompok"**; simpan run terakhir (`cluster_runs`/`clusters`/`cluster_news`)
- [ ] **Unit test** untuk logika clustering + halaman hasil

### Tahap 6 — Halaman Depan Publik & Mode Pemantau ⏳
- [ ] **Pasang & pakai GSAP, Motion, dan Lenis** (animasi reveal/hover/transisi + smooth scroll) **hanya** di halaman publik & pemantau; hormati `prefers-reduced-motion`; panel admin tetap minim animasi
- [ ] `GET /` halaman depan menarik: hero + angka publik + 5 berita terbaru + tombol **Masuk** & **Masuk ke Pemantau**
- [ ] `/pemantau`, `/pemantau/news`, `/pemantau/analysis`, `/pemantau/trends`, `/pemantau/clustering` — **read-only tanpa login**, tanpa ekspor, tanpa berita terhapus, layout header publik
- [ ] Test: pemantau terbuka tanpa login, aksi tulis tetap tertutup, tidak membocorkan data internal

### Tahap 7 — Data Contoh, Keamanan, README ⏳
- [ ] Data contoh khusus lokal (seeder terpisah, tidak jalan di produksi)
- [ ] **CRUD akun** di `/users` (khusus Superuser) menggantikan placeholder
- [ ] Cek keamanan: otorisasi tiap rute, mass assignment, XSS Blade, CSV injection (sudah ada test), rate limit
- [ ] `README.md` berbahasa Indonesia: instalasi, perintah harian, akun seed, catatan MySQL Laragon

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
| 9 | Pembeda Superuser vs Admin | Kelola akun + hapus permanen berita (masih **asumsi**, menunggu konfirmasi) |
| 10 | Saran otomatis media/isu | `<datalist>` bawaan browser, tanpa JS/package baru |
| 11 | Referensi desain | **Prodex Admin Dashboard** (Dribbble); token `canvas #EBEBEE`, `ink #151515`, `brand #3D48E8`, `accent #E06542`, `line #ECECF0` |
| 12 | Elemen referensi yang tidak dipakai | bell notifikasi, toggle dark mode, kartu promo "Upgrade", grup avatar +2, hint ⌘K, dropdown workspace (bukan fitur PRD) |
| 13 | Data contoh lokal | `LocalSampleSeeder` (3 berita) untuk verifikasi tampilan; **tidak** dipanggil `DatabaseSeeder`, jalankan manual |
| 14 | Kelola kategori | **Superuser & Admin**; hapus ditolak bila kategori masih dipakai berita (termasuk berita terhapus) |
| 15 | Warna korporat | **Biru `#004AAD` = primary** (tombol, link, nav aktif, logo); **Kuning `#FDB715` = highlight/status** (penanda nav aktif, badge kategori, chip KPI, seri chart kedua); merah `#E06542` khusus hapus |
| 16 | Filter dashboard | Parameter `date_from`, `date_to`, `media_id`, `category_id`, `issue_id` (memakai ulang `NewsFilterRequest`), disimpan di query string |
| 17 | Grafik dashboard | Tren 12 bulan = line biru; kategori = doughnut biru/kuning dengan legenda jumlah + persentase berkoma |
| 18 | Query bulanan portabel | `substr(news.published_at, 1, 7)` + `groupByRaw` (jalan di MySQL & SQLite) |
| 19 | Bucket trend | Hitung per tanggal (`whereDate` + group by tanggal), lalu kelompokkan ke minggu (mulai Senin)/bulan di PHP; kunci tanggal dinormalisasi `substr(...,0,10)` karena SQLite menyimpan datetime |
| 20 | Animasi (permintaan pemilik proyek) | **GSAP** + **Motion** (npm `motion`) + **Lenis**; dipakai **hanya** di halaman depan publik & mode pemantau (Tahap 6), panel admin tetap minim animasi, wajib hormati `prefers-reduced-motion` |

---

## Inventaris Test (101 test / 358 asersi)

| Berkas | Jumlah | Cakupan |
| --- | --- | --- |
| `tests/Feature/Auth/AuthenticationTest.php` | 14 | Guest ditolak, layar login, login admin/superuser, kredensial salah, wajib isi, throttle 5×, logout, `/` redirect |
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
| 12 Agu 2026 | **Refresh desain** mengikuti referensi Prodex: token warna, floating shell, sidebar 2 seksi + pill instansi, topbar baru, komponen `stat-card`/`badge`, refactor seluruh halaman & form | 63 test lulus, CSS 55.95 kB, **7/7 verifikasi visual** lolos, 4 screenshot |
| 12 Agu 2026 | Panel admin dibuat **full screen tanpa gap** (shell `min-h-screen w-full`, sidebar `h-screen` sticky, topbar sticky) | 5/5 verifikasi visual lolos (shell 0,0 1440×900, radius 0) |
| 12 Agu 2026 | **Sidebar dibuat lebih bold** (menu 600, aktif 700) + weight 700 Instrument Sans di `vite.config.js`; perbaiki test flaky "tanggal melebihi hari ini" (pakai `addDays(2)` karena dijalankan lewat tengah malam) | 63 test lulus |
| 12 Agu 2026 | **Tahap 2.5:** CRUD Kategori Berita (menu Pengaturan, penjagaan hapus) + palet baru biru `#004AAD` / kuning `#FDB715` | **74 test lulus**, 6/6 verifikasi visual |
| 12 Agu 2026 | **Tahap 3a:** `NewsStatsService` + dashboard (filter, 4 KPI, grafik tren 12 bulan, **grafik kategori**, top 5 isu/media, 10 terbaru) | **83 test lulus**, 5/5 verifikasi visual |
| 12 Agu 2026 | **Tahap 3b:** halaman Analisis (peringkat isu/kategori/media 10 teratas, persentase berkoma, klik → arsip terfilter + periode, catatan berita tanpa isu) | **91 test lulus**, 4/4 verifikasi visual |
| 12 Agu 2026 | **Tahap 4:** Trend Berita (granularitas hari/minggu/bulan, pembanding periode sebelumnya, grafik 2 seri biru/kuning, tabel rincian + badge “baru”, top 5 isu kenaikan) | **101 test lulus**, 5/5 verifikasi visual |

---

## Catatan Penting / Risiko

1. **MySQL Laragon dijalankan manual** (bukan service) — nyalakan sebelum `php artisan` apa pun yang menyentuh DB.
2. `GET /` masih redirect ke `/dashboard` sampai Tahap 6; test `it redirects the root path to the dashboard` harus diperbarui saat itu.
3. Halaman placeholder: `dashboard`, `analysis`, `trends`, `clustering`, `users`.
4. Chart.js sudah dimuat (`window.Chart`) tetapi belum dipakai grafik mana pun.
5. `NewsStatsService` belum ada → **jangan** menulis query agregat baru di luar service itu ketika Tahap 3 dimulai.
6. Sebelum menutup satu tahap, wajib: `vendor\bin\pint` → `vendor\bin\pest` → `npm run build` (bila view/CSS berubah) → smoke test → perbarui berkas ini.
7. **Aset desain:** `docs/reference/` (gambar acuan Prodex) dan `docs/screenshots/` (hasil implementasi). Perbarui screenshot setiap ada perubahan tampilan besar.
8. **Data contoh lokal:** 3 berita + media/isu contoh ada di database dev (hasil `LocalSampleSeeder`). Seeder ini **tidak** dipanggil `DatabaseSeeder`; jalankan manual `php artisan db:seed --class=LocalSampleSeeder`. Membersihkan seluruh data: `php artisan migrate:fresh --seed`.
9. Komponen desain baru dipakai ulang di tahap berikutnya: `x-stat-card` (KPI), `x-badge` (status/kategori), kelas `.field` / `.btn-primary` / `.table-head`.
10. **Font di mode dev:** CSS dari Vite dev server **tidak memuat `@font-face`** Instrument Sans (keterbatasan plugin fonts), sehingga browser memakai font sistem saat `npm run dev`; pada `npm run build` font Instrument Sans lengkap (400/500/600/700) dimuat dari `public/build/assets/fonts-*.css`. Bila ingin tipografi dev = produksi, perlu self-host font (belum dikerjakan, menunggu persetujuan).
11. Test tanggal memakai `now()->addDays(2)` untuk kasus "melebihi hari ini" agar tidak flaky saat test dijalankan lewat tengah malam.
12. Token `brand-soft` **dihapus**, diganti `gold` (`#FDB715`). Jangan memakai `brand-soft` lagi di view baru.
13. Halaman Kategori menampilkan error `category` di atas tabel (bukan di dalam form) karena penolakan hapus terjadi di level daftar.
14. **GSAP, Motion, dan Lenis BELUM terpasang** (keputusan pemilik proyek: dicatat dulu, dipasang pada Tahap 6). Jangan `import`/menambah dependency ini sebelum Tahap 6 dimulai dan disetujui.
15. Kelola kategori & hapus permanen berita hanya untuk peran berhak; cek ulang middleware saat menambah rute baru.
