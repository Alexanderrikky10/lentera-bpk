# LENTERA — Daftar Pekerjaan (Progress Log)

> **Cara pakai:** berkas ini adalah **satu-satunya daftar status pekerjaan**. Spesifikasi produk tetap di `PRD.md`.
> Setiap satu tahap selesai: (1) centang checklist, (2) perbarui tabel **Ringkasan Tahap**, (3) tambah baris di **Riwayat**, (4) tempel hasil test terakhir.
> Jangan mencentang item tanpa bukti.

**Terakhir diperbarui:** 12 Oktober 2026 (Tahap 11 — PWA)
**Test terakhir:** `272 passed (1310 assertions)` — `vendor\bin\pest`
**Smoke test terakhir:** PWA live (`php artisan serve`): `/manifest.webmanifest` 200 `application/manifest+json` 1.530 B · `/sw.js` 200 `application/javascript` 6.854 B · `/offline` 200 · beranda/login/pemantau memuat manifest + `theme-color` + tombol instal · CSP `worker-src`/`manifest-src` — 8/8 · **Verifikasi browser Chrome headless (1440×900)** di `http://127.0.0.1:8000`: beranda, login, pemantau, dan offline **ter-render penuh** (body `#04357f`, Instrument Sans, 0 resource diblokir, 0 error CSP) — 4/4 + 1 sesuai desain (tombol instal tampil karena browser mendukung `beforeinstallprompt`)
**Status:** seluruh tahap PRD 0–7 + penyempurnaan 8a–8c + hardening 9a–9c + LENSA (admin + **pemantau**) + revisi kategori + pencarian global + logo & ikon aplikasi + halaman error kustom + kelola kategori Lensa + **PWA (Tahap 11)** selesai
**Rencana berikutnya:** tidak ada tahap tersisa di PRD/PROGRESS — hanya ide opsional di §Pengembangan Lanjutan (butuh persetujuan)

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
| 10 | **LENSA — Galeri dokumentasi** (upload foto/video per bulan, folder, kategori kegiatan) | ✅ **Selesai** | 32 test baru + smoke 14/14 |
| — | **Logo & ikon aplikasi** — siluet lentera original (4 jendela, 1 gold), favicon/PWA icons, mark UI | ✅ **Selesai** | 7 PNG + ICO via GD + smoke 6/6 |
| — | **Halaman error kustom** — 403 · 404 · 419 · 429 · 500 · 503 | ✅ **Selesai** | 6 test baru + smoke 404 7/7 |
| — | **LENSA — kategori kegiatan** — halaman kelola (cari/ubah/hapus) + tambah kategori via AJAX tanpa reload | ✅ **Selesai** | 9 test baru + smoke AJAX 6/6 |
| — | **LENSA untuk Pemantau** — galeri publik read-only (bulan, folder, berkas) | ✅ **Selesai** | 6 test baru + smoke publik 6/6 |
| — | **Pencarian global — “Lihat semua”** — halaman hasil per tipe + paginasi untuk media, isu, dan Lensa | ✅ **Selesai** | 6 test baru + smoke 4/4 |
| 11 | **PWA (Progressive Web App)** — installable, offline shell, cache aman | ✅ **Selesai** | 7 test baru + smoke live 8/8 — lihat §Tahap 11 — PWA |

Legenda: ✅ selesai · 🟡 sebagian · ⏳ belum

---

## Tahap 10 — LENSA (Galeri Dokumentasi) ✅

> **Status:** ✅ selesai (10a–10d). Eksekusi memakai asumsi yang disetujui: satu file per entri, hanya Admin & Superuser, penyimpanan privat, folder tidak bisa dihapus bila masih berisi dokumentasi, dan menu **Lensa** di bawah Clustering.

### Tujuan

Menu baru **Lensa** untuk **Admin & Superuser**: menyimpan dokumentasi kegiatan berupa **foto atau video**, dikelompokkan per **folder**, **bulan**, dan **tahun**. Setiap dokumentasi memiliki nama kegiatan, kategori kegiatan (bisa ditambah), tanggal, deskripsi, dan satu berkas unggahan.

### Alur halaman

1. **`GET /lensa?year=YYYY`** — dropdown **tahun** di bagian atas; di bawahnya **12 kartu bulan** (Januari–Desember) yang menampilkan jumlah folder/dokumentasi. Tahun default = tahun berjalan.
2. Klik bulan → **`GET /lensa/{year}/{month}`** — daftar **folder** pada bulan tersebut (judul, deskripsi, jumlah dokumentasi, pembuat, terakhir diubah) + tombol **Buat Folder**.
3. Buat folder → form **judul + deskripsi**; tahun/bulan mengikuti halaman bulan yang aktif.
4. Klik folder → **`GET /lensa/folders/{folder}`** — daftar dokumentasi + tombol **Tambah Dokumentasi**.
5. Form dokumentasi: **nama kegiatan, kategori kegiatan (pilih atau tambah baru), tanggal, deskripsi, unggah satu file foto ATAU video** + pratinjau.
6. Setiap dokumentasi menampilkan thumbnail foto / pemutar video, nama kegiatan, kategori, tanggal, deskripsi, dan aksi ubah/hapus.

### Data yang diusulkan

| Tabel | Kolom |
| --- | --- |
| `lensa_categories` | `id`, `name` (unik, maks 100), timestamps |
| `lensa_folders` | `id`, `year`, `month`, `title` (150), `description` (text, nullable), `created_by` → `users`, timestamps; unik (`year`, `month`, `title`); index (`year`, `month`) |
| `lensa_documents` | `id`, `lensa_folder_id` (cascade), `lensa_category_id` (restrict), `name` (200), `activity_date` (date), `description` (text, nullable), `media_type` (`image`/`video`), `file_path`, `file_name`, `mime_type`, `file_size`, `created_by` → `users`, timestamps; index `activity_date` |

### Hak akses (usulan)

| Aksi | Superuser | Admin | Pemantau |
| --- | :---: | :---: | :---: |
| Lihat Lensa, bulan, folder, dokumentasi | ✅ | ✅ | ❌ *(asumsi)* |
| Buat folder + unggah dokumentasi | ✅ | ✅ | ❌ |
| Ubah/hapus folder & dokumentasi | ✅ | ✅ *(asumsi)* | ❌ |
| Tambah kategori kegiatan | ✅ | ✅ | ❌ |

- Semua rute di balik `auth` + `role:superuser,admin`; otorisasi tetap diperiksa di server.
- Menu **Lensa** ditempatkan di sidebar seksi **MENU**, setelah Clustering.
- Tidak masuk layout pemantau/publik sampai disetujui.

### Upload & penyimpanan (usulan)

- **Satu unggahan = satu file** (foto **atau** video); untuk beberapa file, tambah entri dokumentasi lagi. *(perlu konfirmasi)*
- Foto: `jpg`, `jpeg`, `png`, `webp` — usulan maks **10 MB**.
- Video: `mp4`, `webm` — usulan maks **50 MB**.
- Validasi MIME + ekstensi di server; nama file diacak (`Str::uuid()`), nama asli disimpan untuk unduhan; `media_type` ditentukan server (bukan dari input).
- Simpan di disk **privat** (`storage/app/private/lensa/{year}/{month}/{folder}/`) dan tampilkan lewat route ber-auth — bukan URL publik. Video disajikan dengan dukungan *range* agar bisa di-seek. *(perlu keputusan: privat vs publik)*
- Hapus dokumentasi/folder ikut menghapus file terkait.
- Catat di README: `upload_max_filesize`/`post_max_size` PHP harus ≥ 50 MB untuk video (default PHP 2 MB).

### Rute usulan

```text
GET    /lensa?year=YYYY                          lensa.index
GET    /lensa/{year}/{month}                     lensa.month
GET    /lensa/{year}/{month}/folders/create      lensa.folders.create
POST   /lensa/{year}/{month}/folders             lensa.folders.store
GET    /lensa/folders/{folder}                   lensa.folders.show
GET    /lensa/folders/{folder}/edit              lensa.folders.edit
PUT    /lensa/folders/{folder}                   lensa.folders.update
DELETE /lensa/folders/{folder}                   lensa.folders.destroy
POST   /lensa/folders/{folder}/documents         lensa.documents.store
GET    /lensa/documents/{document}/edit          lensa.documents.edit
PUT    /lensa/documents/{document}               lensa.documents.update
DELETE /lensa/documents/{document}               lensa.documents.destroy
GET    /lensa/documents/{document}/file          lensa.documents.file
POST   /lensa/categories                         lensa.categories.store
```

### Validasi usulan

| Field | Aturan |
| --- | --- |
| Folder: judul | wajib, maks 150 karakter, unik per tahun+bulan |
| Folder: deskripsi | opsional, maks 2000 karakter |
| Dokumentasi: nama kegiatan | wajib, maks 200 karakter |
| Kategori kegiatan | wajib dipilih; bisa tambah baru (nama unik, maks 100) |
| Tanggal kegiatan | wajib, format tanggal, tidak melebihi hari ini |
| Deskripsi | opsional, maks 5000 karakter |
| File | wajib; foto `jpg/jpeg/png/webp` maks 10 MB **atau** video `mp4/webm` maks 50 MB |

### Rencana pengerjaan bertahap

| Tahap | Isi |
| --- | --- |
| **10a** | Migrasi + model/relasi + kategori + factory + test akses dasar |
| **10b** | Halaman Lensa: dropdown tahun, 12 kartu bulan + hitungan, daftar folder per bulan, buat/ubah folder |
| **10c** | Halaman folder + upload dokumentasi foto/video, tambah kategori inline, pratinjau/stream file |
| **10d** | Edit/hapus + pembersihan file, otorisasi, test lengkap, README/PROGRESS |

### Asumsi yang dipakai saat eksekusi

1. Satu entri dokumentasi = **satu file** (foto **atau** video).
2. Lensa hanya untuk **Admin & Superuser**; Pemantau tidak melihat.
3. Admin & Superuser sama-sama boleh ubah/hapus; folder yang masih berisi dokumentasi **tidak bisa dihapus** (harus dikosongkan dulu).
4. Folder **tidak** bisa dipindah tahun/bulan; periode mengikuti saat dibuat.
5. Tahun dropdown = **2000 sampai tahun berjalan** + tahun folder yang sudah ada, urut menurun.
6. Folder & dokumentasi dapat diubah/dihapus.
7. File disimpan **privat**; tidak ada URL publik permanen.
8. Kategori kegiatan yang masih dipakai tidak bisa dihapus (belum ada UI hapus kategori; kategori hanya ditambah dari form).

### Keputusan yang dipakai (dapat diubah menyusul)

- Satu file per entri; banyak foto/video per kegiatan belum didukung.
- Hanya Admin & Superuser; Pemantau/publik belum bisa melihat Lensa.
- Admin & Superuser boleh ubah/hapus; folder berisi dokumentasi ditolak dihapus.
- Batas ukuran: foto 10 MB; video 50 MB; format JPG/PNG/WebP + MP4/WebM.
- Folder tidak bisa dipindah periode; pencarian dokumentasi belum ada.
- Menu bernama **Lensa** dan berada di bawah Clustering.

### Implementasi (10a–10d)

- [x] 3 migrasi: `lensa_categories`, `lensa_folders`, `lensa_documents` (unique judul per periode, cascade folder, restrict kategori)
- [x] Model + relasi + factory: `LensaCategory`, `LensaFolder` (bulan Indonesia), `LensaDocument` (`media_type`, ukuran terbaca)
- [x] `LensaService`: ringkasan 12 bulan, tahun tersedia, CRUD folder + penjagaan, kategori, upload/update/hapus file privat
- [x] Halaman `/lensa` (dropdown tahun + 12 kartu), halaman bulan, buat/ubah folder, halaman folder + upload
- [x] Upload satu file foto/video; MIME divalidasi server; ukuran 10/50 MB; nama file UUID; `application/mp4` dinormalisasi ke `video/mp4`
- [x] Berkas disimpan di disk **local/privat** dan disajikan lewat `lensa.documents.file` (auth + role) dengan dukungan **Range** untuk video
- [x] Kategori kegiatan bisa dipilih atau ditambah dari modal; kategori baru terpilih otomatis (form perlu diisi ulang)
- [x] Menu **Lensa** di sidebar desktop & mobile, di bawah Clustering
- [x] Sidebar admin menampilkan **“Masuk sebagai {nama} · {peran}”** di bawah brand LENTERA (desktop)
- [x] Test: `LensaFolderTest` 19 + `LensaDocumentTest` 14
- [x] README diperbarui (fitur, rute, batas upload, troubleshooting)

### Berkas

| Area | Berkas |
| --- | --- |
| Migrasi | `2026_09_12_000003..000005_create_lensa_*` |
| Model | `app/Models/{LensaCategory,LensaFolder,LensaDocument}.php` |
| Service | `app/Services/LensaService.php` |
| Request | `app/Http/Requests/Lensa/{LensaFolderRequest,LensaDocumentRequest,LensaCategoryRequest}.php` |
| Controller | `LensaController`, `LensaFolderController`, `LensaDocumentController`, `LensaCategoryController` |
| View | `resources/views/lensa/{index,month}.blade.php`, `folders/{create,edit,show}.blade.php`, `documents/edit.blade.php`, `components/lensa-{folder,document}-form.blade.php` |
| Rute/Layout | `routes/web.php`, `components/layouts/app.blade.php` |
| Test | `tests/Feature/Lensa/{LensaFolderTest,LensaDocumentTest}.php`, helper upload di `tests/Pest.php` |

### Bukti

- `vendor\bin\pint` → PASS; `vendor\bin\pest` → **221 passed (1080 assertions)**; `npm run build` → CSS 58.88 kB
- Smoke HTTP (14/14): login · `/lensa` 12 bulan · halaman Mei · buat folder · buat kategori · upload foto 32×32 · berkas privat 200 `image/jpeg` · halaman folder menampilkan data · hapus dokumentasi + file · hapus folder · data uji bersih (`0|0|0`)
- Catatan: `post_max_size`/`upload_max_filesize` PHP harus ≥ 50 MB untuk video (default 2 MB) — sudah ditulis di README.

### Batasan v1 (dapat ditingkatkan)

- Satu file per entri; belum multi-file/galeri.
- ~~Belum ada tampilan Lensa untuk Pemantau/publik~~ → **selesai 12 Okt 2026** (§LENSA — Tampilan Pemantau).
- Belum ada pencarian/filter dokumentasi atau pindah folder antar periode.
- ~~Belum ada halaman kelola kategori~~ → **selesai 12 Okt 2026** (§LENSA — Kategori Kegiatan).
- ~~Menambah kategori dari modal memuat ulang halaman~~ → **selesai 12 Okt 2026** (AJAX, form tidak hilang).
- Tidak ada transcoding/thumbnail video, watermark, atau EXIF.


---

## Logo & Ikon Aplikasi ✅

**Latar belakang:** ikon aplikasi belum pernah dirancang — `public/favicon.ico` masih **0 byte** (placeholder bawaan Laravel). Percobaan pertama (v2, mark 4 kotak 2×2) sudah dipasang, lalu **diganti atas permintaan pemilik proyek** dengan **siluet lentera original** (v3). Referensi stock (PNGTree) **tidak dipakai, tidak diunduh, dan tidak dijiplak**; bentuk dibangun sendiri dari geometri `LOGO-PROMPT.md` §3.

- [x] Glyph lentera 512 px: cincin **r 44 / lubang 24** (pusat 256,92), tudung **144×40**, badan **304×296** dengan bingkai **32**, alas **208×32**, **empat jendela 84×84** jarak **56**
- [x] Lubang cincin & badan memakai `<mask>` sehingga benar di latar apa pun (bukan ditimpa warna latar)
- [x] Warna: siluet putih di atas `#004AAD`; **1 jendela gold `#FDB715`** (kiri-atas) + 3 putih
- [x] Maskable 512: glyph skala **0,72** (`translate(71.7 61.6)`) → sudut terjauh **194 px** < lingkaran aman 204,8 px
- [x] `apple-touch-icon` 180: latar **putih**, siluet biru **solid** dengan empat jendela putih (tanpa gold, sesuai aturan kontras)
- [x] Favicon 16/32/48 **versi sederhana**: cincin r 42/lubang 20, bingkai 40, **satu** jendela gold 136×156; `favicon.ico` multi-ukuran
- [x] SVG sumber: `icons/icon.svg`, `icons/maskable.svg`, `icons/logo-lentera.svg` (biru di latar putih)
- [x] `<link rel="icon">` (ico + 32 + 16) dan `apple-touch-icon` di 4 layout: `app`, `guest`, `monitor`, `landing`
- [x] Mark UI jadi **inline SVG lentera** (`viewBox="96 40 320 460"`, mask unik per berkas) di sidebar, login, header pemantau, dan hero beranda; chip `bg-brand`
- [x] Render PNG/ICO memakai **PHP GD** supersampling 4× — tanpa dependency baru, tanpa AI gambar, tanpa file raster di luar `public/`

**Berkas**

| Area | Berkas |
| --- | --- |
| Aset | `public/icons/{icon-512,icon-192,maskable-512,apple-touch-icon,favicon-16,favicon-32,favicon-48}.png`, `public/icons/{icon,maskable,logo-lentera}.svg`, `public/favicon.ico` |
| Layout | `resources/views/components/layouts/{app,guest,monitor}.blade.php`, `resources/views/landing.blade.php`, `resources/views/auth/login.blade.php` |
| Brief | `LOGO-PROMPT.md` (v3: filosofi lentera, geometri, prompt A/B/C, catatan keaslian, QA) |

**Bukti**

- `npm run build` → CSS `app-CQOOSCtN.css` **59,87 kB**
- `vendor\bin\pest` → **227 passed (1111 assertions)**
- Smoke HTTP (6/6): `/`, `/login`, `/pemantau/berita` → **200**, masing-masing memuat **1 mark lentera** (`lentera-mark-*`) + `#FDB715`, **0** sisa mark lama (`grid-cols-2 gap-[3px]`)
- Aset: `/favicon.ico` **200** (1.892 byte, 3 ukuran), `/icons/favicon-32.png` **629 B**, `/icons/icon-512.png` **7.574 B**, `/icons/maskable-512.png` **6.241 B**; 3 SVG lolos parse XML; maskable diperbaiki agar glyph tepat di tengah (offset diterapkan setelah skala)
- Pemeriksaan piksel `icon-512.png`: `(256,54)` putih (cincin), `(256,92)` `#004AAD` (**lubang cincin**), `(256,180)` putih (tudung), `(256,300)` `#004AAD` (celah), `(186,242)` `#FDB715` (jendela TL), `(326,242)` putih (jendela TR)
- Pemeriksaan visual PNG 512 & 32 px: siluet lentera (cincin–tudung–badan–alas) dan 4 jendela terbaca; favicon 32 px tetap terbaca dengan cincin dipertebal

**PWA (Tahap 11, 12 Okt 2026):** `manifest.webmanifest`, service worker, meta `theme-color`, halaman `/offline`, dan tombol **Instal Aplikasi** sudah tersedia — lihat §Tahap 11 — PWA.

---

## Halaman Error Kustom ✅

**Latar belakang:** `resources/views/errors/` belum ada sehingga seluruh kesalahan menampilkan halaman default Laravel — tanpa identitas LENTERA dan tanpa jalan kembali yang jelas.

- [x] Layout khusus `x-layouts.error`: kanvas `bg-canvas`, kartu `rounded-2xl border-line bg-white`, mark lentera, chip kode gold, judul + pesan Bahasa Indonesia, dua tombol aksi, footer instansi
- [x] Enam halaman: **403** akses ditolak · **404** halaman tidak ditemukan · **419** sesi berakhir · **429** terlalu banyak permintaan · **500** kesalahan server · **503** layanan tidak tersedia
- [x] Semua halaman error memakai `noindex` + ikon favicon; hanya memuat `app.css` (tanpa JS) agar tetap tampil bila skrip gagal
- [x] **500 tidak membocorkan** pesan exception/stack trace (diuji dengan `APP_DEBUG=false`)
- [x] **429** tampil saat route di-throttle (mis. `POST /clustering`)
- [x] Test baru `ErrorPagesTest` (6 test): 404, 403, 419, 429, 500, 503

**Berkas**

| Area | Berkas |
| --- | --- |
| Layout | `resources/views/components/layouts/error.blade.php` |
| Halaman | `resources/views/errors/{403,404,419,429,500,503}.blade.php` |
| Test | `tests/Feature/ErrorPagesTest.php` |

**Bukti**

- `vendor\bin\pint` → PASS (119 berkas); `vendor\bin\pest` → **233 passed (1132 assertions)**
- `npm run build` → CSS `app-Dl1cQKTQ.css` **59,04 kB**
- Smoke HTTP 404: `curl /halaman-tidak-ada` → **404** dan memuat "Halaman tidak ditemukan", `404`, `LENTERA`, "Ke beranda", "Masuk", `noindex`, `bg-canvas` — **7/7**

**Catatan teknis**

- 419 tidak dapat dipicu lewat HTTP test karena CSRF dinonaktifkan saat testing; halaman diuji dengan merender view.
- Login yang melewati batas tetap menampilkan pesan validasi "Terlalu banyak percobaan masuk" (bukan HTTP 429); halaman 429 dipakai oleh route ber-`throttle` seperti clustering.

---

## LENSA — Kategori Kegiatan ✅

**Latar belakang:** kategori kegiatan hanya bisa **ditambah** dari modal pada form dokumentasi, dan penambahannya memuat ulang halaman sehingga seluruh isian form dokumentasi (termasuk berkas yang sudah dipilih) hilang. Belum ada halaman untuk mencari, mengubah, atau menghapus kategori.

- [x] **Tambah kategori tanpa reload:** modal mengirim `fetch` JSON + `X-CSRF-TOKEN`; kategori baru langsung masuk ke `<select>` dan terpilih, isian form lain tetap utuh
- [x] Fallback non-JS tetap ada: form tetap bisa disubmit biasa → redirect + preselect (perilaku lama dipertahankan dan diuji)
- [x] Validasi server tetap sama; kegagalan AJAX ditampilkan di modal (422 memakai pesan validasi Laravel)
- [x] **Halaman `/lensa/categories`:** daftar 20/halaman urut nama, pencarian `q`, kolom **Dipakai** (`withCount('documents')`)
- [x] **Ubah nama** per baris (spasi dirapikan, unik dengan mengabaikan dirinya sendiri)
- [x] **Hapus** dengan konfirmasi modal; ditolak bila kategori masih dipakai dokumentasi (pesan berisi jumlah)
- [x] Tautan **Kategori Kegiatan** dari halaman utama Lensa
- [x] Akses `role:superuser,admin`; guest diarahkan ke login

**Berkas**

| Area | Berkas |
| --- | --- |
| Controller | `app/Http/Controllers/LensaCategoryController.php` (`index`, `store` JSON, `update`, `destroy`) |
| Service | `app/Services/LensaService.php` (`paginateCategories`, `updateCategory`, `deleteCategory`) |
| Validasi | `app/Http/Requests/Lensa/LensaCategoryRequest.php` (unik abaikan diri sendiri) |
| View | `resources/views/lensa/categories/index.blade.php`, `components/lensa-document-form.blade.php`, `lensa/index.blade.php` |
| Rute | `routes/web.php` (`lensa.categories.index/update/destroy`) |
| Test | `tests/Feature/Lensa/LensaCategoryTest.php` (9 test) |

**Bukti**

- `vendor\bin\pint` → PASS (120 berkas); `vendor\bin\pest` → **242 passed (1167 assertions)**
- `npm run build` → CSS `app-BHdd50l8.css` **57,97 kB** (gzip 10,07 kB)
- Smoke HTTP (6/6): login → `/lensa/categories` **200** dan memuat "Kategori Kegiatan"/"Nama kategori"/"Simpan"/"Cari"; halaman folder memuat `categorySelect`, `addCategory`, `storeUrl`, `X-CSRF-TOKEN`; `POST` JSON kategori → **201** `{"id":4,"name":"Uji Halaman",…}`; `DELETE` → **302**; data uji tersisa **0**

**Catatan build:** baris `@source '../../storage/framework/views/*.php'` di `resources/css/app.css` dihapus. Baris itu membuat Tailwind memindai **view terkompilasi lama** sehingga CSS membengkak (74,68 kB) setelah pemakaian dev; dengan dihapus, build stabil di **57,97 kB** tanpa kehilangan kelas (pagination vendor tetap punya `@source` sendiri).

---

## LENSA — Tampilan Pemantau (Read-only) ✅

**Latar belakang:** LENSA sebelumnya hanya untuk Admin & Superuser. Pemantau (tanpa login) kini dapat melihat galeri dokumentasi — tanpa aksi tulis dan tanpa data internal.

- [x] Rute publik: `/pemantau/lensa` (dropdown tahun + 12 kartu bulan), `/pemantau/lensa/{year}/{month}` (folder), `/pemantau/lensa/folders/{folder}` (galeri dokumentasi)
- [x] Menu **Lensa** di layout pemantau, aktif untuk `pemantau.lensa.*`
- [x] Berkas disajikan lewat rute publik `/pemantau/lensa/documents/{document}/file` (dukungan Range tetap ada); rute berkas admin tetap di balik `auth` + `role`
- [x] Read-only: tidak ada "Buat Folder", "Tambah Dokumentasi", "Ubah", "Hapus", atau tautan "Kategori Kegiatan"
- [x] Tanpa data internal: nama pembuat folder/dokumentasi tidak ditampilkan
- [x] Halaman admin tidak berubah (`monitor=false`), regresi ditutup test LENSA yang sudah ada
- [x] Test baru `LensaMonitorTest` (6 test)

**Berkas**

| Area | Berkas |
| --- | --- |
| Controller | `LensaController` (`index`, `month` + flag `monitor`), `LensaFolderController@show` |
| Rute | `routes/web.php` (grup `pemantau.*`: `lensa.index`, `lensa.month`, `lensa.folders.show`, `lensa.documents.file`) |
| View | `resources/views/lensa/{index,month}.blade.php`, `lensa/folders/show.blade.php`, `components/layouts/monitor.blade.php` |
| Test | `tests/Feature/Lensa/LensaMonitorTest.php` |

**Bukti**

- `vendor\bin\pint` → PASS (121 berkas); `vendor\bin\pest` → **248 passed (1196 assertions)**
- `npm run build` → CSS `app-BHdd50l8.css` **57,97 kB**
- Smoke publik **tanpa login** (6/6): `/pemantau/lensa?year=2026` **200**, `/pemantau/lensa/2026/10` **200**, `/pemantau/lensa/folders/5` **200** dan memuat "Foto Uji Monitor" — "Tambah Dokumentasi"/"Ubah Folder"/"Hapus" **false**; berkas `/pemantau/lensa/documents/3/file` **200 `image/png`** (2.827 byte); data uji dibersihkan (`cleaned`)

**Catatan:** berkas kini dapat diakses publik (sesuai sifat mode pemantau). Halaman publik hanya menampilkan dokumentasi yang memang ada di folder; tidak ada data pengguna, ekspor, atau tautan ke area admin.

---

## Pencarian Global — “Lihat Semua” & Paginasi ✅

**Latar belakang:** halaman `/search` hanya menampilkan 5 hasil per grup, dan tautan “Lihat semua” baru tersedia untuk berita, kategori, dan pengguna. Media, isu, folder Lensa, dan dokumentasi Lensa tidak punya daftar lengkap.

- [x] **Semua grup** kini punya tautan “Lihat semua”
- [x] Halaman hasil per tipe: `/search?q=…&type=media|issue|lensa_folder|lensa_document` — 20 baris/halaman; paginasi membawa `q` & `type` (`withQueryString`)
- [x] Berita, kategori, dan pengguna tetap memakai halaman administrasinya (sudah terpaginasikan dan punya filter)
- [x] Tipe akun (`user`) hanya untuk Superuser: Admin mendapat **403** (halaman error kustom) dan tautannya tidak pernah tampil
- [x] Tipe tidak dikenal → **404**; kata kunci kosong dengan `type` → redirect ke `/search`
- [x] Komponen `x-search-result-item` dipakai bersama oleh ringkasan dan halaman lengkap (satu sumber markup)
- [x] Test baru `SearchPaginationTest` (6 test)

**Berkas**

| Area | Berkas |
| --- | --- |
| Service | `app/Services/GlobalSearchService.php` (`TYPES`, `query()`, `decorate()`, `paginate()`, `label()`, `viewAllUrl()`) |
| Controller | `app/Http/Controllers/GlobalSearchController.php` (validasi `type`, guard 403/404, redirect) |
| View | `resources/views/search/index.blade.php`, `resources/views/components/search-result-item.blade.php` |
| Test | `tests/Feature/Search/SearchPaginationTest.php` |

**Bukti**

- `vendor\bin\pint` → PASS (122 berkas); `vendor\bin\pest` → **254 passed (1225 assertions)**
- `npm run build` → CSS `app-BHdd50l8.css` **57,97 kB**
- Smoke HTTP (4/4): `/search?q=a` **200** memuat “Lihat semua hasil”; `/search?q=a&type=media` **200** memuat “Semua hasil”; `/search?q=a&type=user` **200** (Superuser); `/search?q=a&type=ngawur` **404** dengan halaman error kustom
- Test paginasi: 25 media → halaman 1 berisi **20** baris, halaman 2 berisi **5** baris, urutan nama konsisten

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
- [x] Seeder: **1 superuser + 1 admin** + 8 kategori awal (idempoten, `firstOrCreate`)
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

- [x] Beranda publik `GET /` (`LandingController` + `landing.blade.php`): latar biru bergradasi + lingkaran kuning, kartu kaca, angka publik (berita/media/isu), tombol **Pemantauan** dan **Masuk sebagai Admin atau Superuser**, tautan Monitoring/Analisis/Saluran Pemantauan. Blok “Backend belum terhubung” dihapus.
- [x] Login didesain ulang mengikuti beranda: judul **“Masuk sebagai Admin atau Superuser”**, kartu putih, toggle kata sandi (Alpine), tautan kembali ke beranda dan mode pemantau.
- [x] Login memakai **username** (kolom `users.username`, unik, dicocokkan case-insensitive dan tanpa spasi tepi). Email tetap tersimpan sebagai data akun tetapi tidak bisa dipakai untuk masuk.
- [x] Mode pemantau publik tanpa login: `/pemantau`, `/pemantau/berita`, `/pemantau/berita/{news}`, `/pemantau/analisis`, `/pemantau/trend`. Memakai ulang controller + view admin lewat prop `monitor` dan route default `monitor=true`, dengan layout publik `x-layouts.monitor`.
- [x] Read-only: tanpa tambah/ubah/hapus/ekspor; berita terhapus tidak tampil; detail tidak menampilkan “Diarsipkan oleh”/“Terakhir diperbarui”; tautan peringkat diarahkan ke `/pemantau/berita` (bukan `/news`).
- [x] Semua aksi tulis tetap di balik middleware `auth` + `role` (diuji dari sisi guest).
- [x] Animasi ringan CSS (reveal/float/pulse) dan menghormati `prefers-reduced-motion`. **GSAP/Motion/Lenis tidak dipasang** saat itu (tanpa dependency baru) — ✅ **disetujui & dipasang pada Tahap 9c** (§Animasi GSAP/Motion/Lenis).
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

## Revisi — Daftar Kategori Berita Baru ✅

**Permintaan pemilik proyek:** kategori pada halaman data berita diganti menjadi:

`Pemeriksaan` · `Kegiatan BPK` · `Hasil Pemeriksaan` · `Pengelolaan Keuangan Daerah` · `Kelembagaan dan Edukasi Publik` · `Sumber Berita` · `Pengaduan Masyarakat` · `Sosial Media`

- [x] `CategorySeeder` memakai 8 kategori baru (idempoten); **“Semua Kategori”** tetap opsi default filter, bukan data kategori.
- [x] Migrasi data `2026_09_12_000006_replace_news_categories`: membuat kategori baru, memindahkan berita lama ke kategori pengganti, lalu menghapus 5 kategori seed lama.
- [x] Pemetaan: Pemeriksaan Keuangan/Pemeriksaan Kinerja → **Pemeriksaan**; PDTT → **Hasil Pemeriksaan**; Kelembagaan → **Kelembagaan dan Edukasi Publik**; Lainnya → **Kegiatan BPK**.
- [x] Label default filter menjadi **“Semua Kategori”** di Monitoring Berita, Dashboard, dan Trend.
- [x] Test filter halaman berita memastikan 8 opsi tampil; Foundation/LocalSampleSeeder memakai hitungan 8 kategori.
- [x] DB dev diverifikasi: 8 kategori baru, 3 berita lama pindah ke “Pemeriksaan”, tidak ada data hilang.

**Bukti:** Pint PASS; **221 passed (1080 assertions)**; `npm run build` sukses; migrasi dev `DONE`.

**Catatan:** migrasi hanya mengganti 5 nama kategori seed lama; kategori kustom lain (bila ada) tidak dihapus. Rollback migrasi data tidak otomatis.

---

## Fitur Pencarian Global ✅

- [x] Form pencarian pada topbar admin/Superuser mengarah ke **`/search`** (placeholder “Cari berita, kategori, isu, lensa…”).
- [x] `GlobalSearchService` mencari: berita (judul/ringkasan), kategori berita, media, isu, folder Lensa (judul/deskripsi), dokumentasi Lensa (nama/deskripsi), dan pengguna (nama/username/email — **hanya Superuser**).
- [x] Hasil dikelompokkan (maksimal 5 per grup) dengan total hasil, tautan detail/filter, dan tautan **“Lihat semua”** untuk **semua grup** (berita/kategori/pengguna ke halaman administrasinya; media, isu, dan Lensa ke halaman hasil terpaginasikan `?type=…`).
- [x] Berita terhapus tidak muncul; hasil akun tidak pernah tampil untuk Admin.
- [x] Query kosong menampilkan panduan; tidak ada hasil menampilkan empty state.

**Berkas:** `app/Services/GlobalSearchService.php`, `app/Http/Controllers/GlobalSearchController.php`, `resources/views/search/index.blade.php`, `routes/web.php`, `components/layouts/app.blade.php`, `tests/Feature/Search/GlobalSearchTest.php`

**Bukti:** `vendor\bin\pest` → **227 passed (1111 assertions)**; Pint PASS; `npm run build` sukses.

---

## Tahap 11 — PWA (Progressive Web App) ✅

> **Status:** ✅ selesai (11a–11c) 12 Oktober 2026. **Asumsi yang dipakai (disetujui pemilik proyek):** `start_url` = beranda publik `/`, halaman pemantau **bisa dibuka offline**, tombol **Instal Aplikasi** di **beranda + login**. Tanpa package tambahan — manifest & service worker ditulis vanilla.

### Implementasi

- [x] **11a — Manifest & meta:** `public/manifest.webmanifest` (name, `short_name`, `start_url` `/`, `scope` `/`, `display` standalone, `theme_color` `#004AAD`, `background_color` `#FFFFFF`, ikon 192/512 + maskable + SVG, 2 *shortcut* ke pemantau/arsip)
- [x] **11a — Meta bersama:** komponen `x-pwa-head` (manifest, `theme-color`, `application-name`, `mobile-web-app-capable`, `apple-mobile-web-app-*`) dipasang di **4 layout** (app, guest, monitor, landing)
- [x] **11a — Halaman offline:** `GET /offline` (`offline`) + `resources/views/offline.blade.php` bergaya LENTERA (mark lentera, chip **Offline**, dua tombol, `noindex`, hanya `app.css` agar tetap tampil)
- [x] **11a — Penyajian berkas:** `PwaController` (`manifest`, `serviceWorker`, `offline`) memastikan `application/manifest+json`, `text/javascript`, `Cache-Control` benar, dan `Service-Worker-Allowed: /`; berkas tetap ada di `public/` sehingga web server dapat melayaninya langsung
- [x] **11b — Service worker:** `public/sw.js` — precache shell + CSS/JS halaman offline, cache-first aset, network-first halaman publik, network-only navigasi admin dengan fallback `/offline`, bypass non-GET/lintas origin/`range`/`Authorization`, pembersihan cache versi lama, pesan `SKIP_WAITING` & `CLEAR_CACHES`
- [x] **11b — Runtime & update:** `resources/js/pwa.js` (registrasi SW hanya pada secure context, notifikasi **“Versi baru LENTERA tersedia”** + tombol *Muat ulang*/*Nanti*, banner offline otomatis, redirect dari `/offline` saat koneksi kembali)
- [x] **11c — Tombol instal:** komponen `x-pwa-install` (tersembunyi sampai `beforeinstallprompt`, disembunyikan saat sudah standalone/terpasang) di **beranda** dan **login**
- [x] **11c — CSP:** `worker-src 'self'` + `manifest-src 'self'` di `AddSecurityHeaders`
- [x] **11c — Web server:** `public/.htaccess` menambah MIME `.webmanifest` + `Cache-Control` manifest/servis worker
- [x] **Test:** `tests/Feature/Pwa/PwaTest.php` — 7 test

### Strategi cache yang dipakai

| Area | Strategi | Catatan |
| --- | --- | --- |
| `/build/*`, `/icons/*`, `/fonts/*`, `/favicon.ico` | **Cache-first** | Aset immutable/hash Vite |
| `/offline` | **Precache** saat install | Termasuk CSS/JS yang dirujuk halaman offline |
| `/`, `/pemantau`, `/pemantau/*` | **Network-first** + simpan salinan (maks 30 halaman) | Data publik tetap segar, tetap terbaca saat offline |
| Navigasi admin/privat (`/dashboard`, `/news*`, `/users*`, `/lensa*`, `/search*`, …) | **Network-only**, fallback `/offline` | HTML admin **tidak pernah** disimpan |
| XHR/ekspor/berkas Lensa privat, non-GET, lintas origin, `range`, `Authorization` | **Bypass** | Tidak ada kebocoran atau aksi tak terduga |

### Berkas

| Area | Berkas |
| --- | --- |
| Manifest & SW | `public/manifest.webmanifest`, `public/sw.js`, `public/.htaccess` |
| Runtime | `resources/js/pwa.js` (+ input `vite.config.js`) |
| Controller & rute | `app/Http/Controllers/PwaController.php`, `routes/web.php` (`pwa.manifest`, `pwa.service-worker`, `offline`) |
| Komponen | `resources/views/components/{pwa-head,pwa-status,pwa-install}.blade.php` |
| Halaman | `resources/views/offline.blade.php` |
| Layout | `components/layouts/{app,guest,monitor}.blade.php`, `landing.blade.php`, `auth/login.blade.php` |
| Keamanan | `app/Http/Middleware/AddSecurityHeaders.php` |
| Test | `tests/Feature/Pwa/PwaTest.php` |

### Bukti

- `vendor\bin\pint` → PASS (126 berkas) · `vendor\bin\pest` → **272 passed (1310 assertions)** · `npm run build` → `pwa-BPWH865V.js` 1,84 kB, CSS 59,62 kB
- Smoke live (`php artisan serve`): `/manifest.webmanifest` 200 + `application/manifest+json` (1.530 B) · `/sw.js` 200 + `application/javascript` (6.854 B) · `/offline` 200 (mark lentera, `noindex`, manifest) · `/`, `/login`, `/pemantau/berita` memuat `<link rel="manifest">`, `theme-color`, tombol instal, bundle `pwa-*` · CSP memuat `worker-src 'self'` & `manifest-src 'self'` — **8/8**
- **Perbaikan tampilan tanpa CSS (mode `npm run dev`):** `public/hot` sempat berisi `http://[::1]:5173`; Chromium menolak literal IPv6 sebagai **sumber CSP tidak valid**, sehingga stylesheet + 4 skrip dev diblokir (halaman menjadi teks polos). Tindakan: (1) `vite.config.js` mengunci `server.host = 127.0.0.1`, `port 5173`, `strictPort`; (2) `ViteDevServer` mengabaikan host IPv6 agar CSP tidak pernah memuat token tidak valid; (3) `public/hot` basi dihapus sehingga aset build dipakai; (4) `img-src`/`font-src` juga mengizinkan origin dev. Verifikasi Chrome headless: `app-CoYN432N.css` 200 `text/css`, 0 resource `blockedReason=csp`, 0 error console — beranda, login, pemantau, offline tampil penuh gaya.
- Feature test menutup: halaman offline, isi & ikon manifest (berkas benar-benar ada), header & isi service worker, meta di 4 layout, tombol instal, directive CSP

### Batasan v1

- Service worker hanya aktif pada **HTTPS** atau `localhost` (bukan `http://lentera.test`); tanpa itu aplikasi tetap berjalan normal, hanya fitur offline/instal yang tidak tersedia.
- Belum ada push notification, background sync, atau penulisan/unggah saat offline.
- Halaman pemantau yang di-cache berisi data **publik read-only**; area admin tidak pernah di-cache.
- QA installability/offline di browser (Lighthouse, DevTools → Application) masih manual — belum ada Playwright/Dusk.

---

## Rencana Fitur — PWA (Progressive Web App) ✅ (arsip rencana)

> **Status:** ✅ **sudah dieksekusi** sebagai **Tahap 11** (11a–11c) 12 Oktober 2026 — lihat §Tahap 11 — PWA. Bagian ini dipertahankan sebagai catatan rencana & keputusan awal.
> **Brief logo (pengganti ikon bawaan):** [`LOGO-PROMPT.md`](LOGO-PROMPT.md) v2 — mencatat bahwa `public/favicon.ico` masih **0 byte (bawaan framework)**, memuat filosofi 7 poin, geometri final 512 px, dan prompt siap pakai untuk mark, maskable, favicon, serta monokrom.
> **Status aset ikon:** ✅ **sudah dieksekusi** 12 Oktober 2026 — `public/icons/*` + `public/favicon.ico` tersedia dan sudah dipasang di 4 layout. Bentuk mark: **siluet lentera original** (v3) dengan 4 jendela, 1 gold. `manifest.webmanifest`, service worker, dan halaman `/offline` juga sudah selesai (Tahap 11).

### Tujuan

Menjadikan LENTERA dapat **dipasang (installable)** di Android/desktop/iOS dan tetap bisa dibuka saat koneksi terputus untuk **shell aplikasi + halaman publik read-only**. Panel admin tetap mengutamakan keamanan: halaman berisi data privat **tidak** disimpan di cache.

### Ruang lingkup v1

- `manifest.webmanifest`: nama, `short_name`, ikon 192/512 + maskable, `display: standalone`, `theme_color` **#004AAD**, `background_color` **#FFFFFF**, `start_url`.
- Service worker **vanilla** (tanpa package baru) di root scope `/sw.js`.
- Cache aset statis (CSS/JS/font/ikon) dan **offline fallback**.
- Halaman publik (`/`, `/pemantau/*`) memakai **network-first + fallback cache** agar data terbaru diutamakan; admin **network-only**.
- Banner “Anda sedang offline” + halaman `/offline` bergaya LENTERA.
- Tombol **Instal Aplikasi** (Alpine + `beforeinstallprompt`) di beranda/login, muncul hanya bila browser mendukung.
- Update flow: versi cache baru → notifikasi “Versi baru tersedia, muat ulang”.
- Meta tag iOS (`apple-mobile-web-app-*`) + `theme-color`.

### Strategi cache (usulan)

| Area | Strategi | Alasan |
| --- | --- | --- |
| `/build/*`, font, ikon | **Cache-first**, versi berbasis hash | Aset immutable, mempercepat muat |
| `/offline` | **Precache** saat install | Fallback wajib tersedia |
| `/` dan `/pemantau/*` | **Network-first**, fallback cache + banner offline | Data publik tetap segar; tetap bisa dibaca saat offline |
| `/login`, `/logout`, `/dashboard`, `/news*`, `/categories*`, `/users*`, `/search*`, `/lensa*`, `/clustering*` | **Network-only** (tanpa cache) | Data privat/aksi tulis tidak boleh tersimpan di perangkat |
| `/lensa/documents/*/file`, `/news/export` | **Network-only** | Berkas privat/unduhan tidak di-cache |
| Request non-GET, non-same-origin, ber-`Authorization` | **Bypass** | Hindari kebocoran/aksi tak terduga |

- Cache diberi prefix versi (`lentera-v1-*`); cache lama dihapus saat `activate`.
- `skipWaiting` + `clients.claim` untuk pembaruan; halaman menampilkan tombol reload.
- Logout tidak perlu menghapus cache privat karena halaman privat **tidak pernah** di-cache; tetap sediakan pesan `CLEAR_CACHES` untuk berjaga-jaga.

### Keamanan & privasi

- **Jangan cache HTML admin**, email pengguna, berkas Lensa privat, atau respons ekspor.
- Service worker hanya menangani **GET same-origin**; request tulis langsung ke jaringan.
- CSP diperbarui: `worker-src 'self'` dan `manifest-src 'self'`; tidak ada worker dari origin lain.
- HTTPS wajib di produksi (service worker butuh secure context); `localhost` tetap dianggap aman untuk dev.
- Cache publik hanya berisi halaman read-only; tombol aksi tidak tersedia di halaman pemantau.

### Aset & berkas usulan

| Area | Berkas |
| --- | --- |
| Manifest | `public/manifest.webmanifest` |
| Service worker | `public/sw.js` |
| Ikon | `public/icons/icon-192.png`, `icon-512.png`, `maskable-512.png`, `apple-touch-icon.png` (dibuat dari mark 4 titik LENTERA) |
| Offline | `resources/views/offline.blade.php` + rute `GET /offline` |
| Registrasi/UX | `resources/js/pwa.js` (register SW, update toast, install prompt, deteksi online/offline) |
| Layout | `components/layouts/{app,guest,monitor}.blade.php`, `landing.blade.php` (manifest, theme-color, apple meta, `@vite` pwa) |
| CSP | `app/Http/Middleware/AddSecurityHeaders.php` (`worker-src`, `manifest-src`) |
| Test | `tests/Feature/Pwa/PwaTest.php` |
| Dokumentasi | `README.md`, `PROGRESS.md` (PRD setelah disetujui) |

### Rute usulan

```text
GET /offline                     halaman fallback offline (publik)
GET /manifest.webmanifest        manifest PWA (static file di public/)
GET /sw.js                       service worker (static file di public/, scope root)
```

### Rencana pengerjaan bertahap

| Tahap | Isi |
| --- | --- |
| **11a** | Manifest + ikon + meta tag + halaman `/offline` + test |
| **11b** | Service worker (cache aset, network-first publik, bypass privat), registrasi, update toast |
| **11c** | Install prompt, banner offline, CSP `worker-src`/`manifest-src`, QA Lighthouse/manual, README/PROGRESS |

### Test & QA usulan

- Feature test: `/offline` 200; `manifest.webmanifest` 200 + `application/manifest+json`; `sw.js` 200 + `application/javascript` + `Cache-Control: no-cache`; layout publik/admin memuat `<link rel="manifest">` dan `theme-color`; CSP memuat `worker-src`.
- Pemeriksaan service worker butuh browser: Lighthouse (PWA/installable), DevTools → Application → Service Workers/Cache Storage, uji offline dengan Network throttling.
- Tidak ada akses Chrome otomatis di lingkungan saat ini → QA browser dilakukan manual, atau menyusul Playwright/Dusk.

### Asumsi sementara

1. `start_url` = `/` (beranda publik) agar aman untuk semua peran; admin masuk lewat tombol login.
2. Hanya halaman **publik/pemantau read-only** yang tersedia offline; admin selalu butuh jaringan.
3. Ikon PWA memakai **siluet lentera** (v3: cincin, tudung, badan, alas, 4 jendela, 1 jendela gold) dengan latar `#004AAD`; asetnya sudah tersedia di `public/icons/`.
4. Tidak menggunakan package PWA tambahan (manifest & service worker vanilla).
5. Tidak ada push notification/background sync pada v1.

### Pertanyaan untuk pemilik proyek ✅ (sudah dijawab 12 Okt 2026)

1. `start_url` PWA → ✅ **beranda publik `/`** (admin masuk lewat tombol login).
2. Halaman **pemantau** offline → ✅ **ya**, data terakhir boleh dibaca (network-first + simpan salinan).
3. Tombol **Instal Aplikasi** → ✅ **beranda + login** (tidak di panel admin).
4. Push notification → ✅ **belum** untuk v1, dicatat sebagai ide opsional.
5. ~~Setuju ikon PNG dibuat dari mark LENTERA (4 titik) dengan latar biru `#004AAD` + aksen kuning `#FDB715`?~~ ✅ **Sudah diputuskan & dieksekusi:** siluet lentera original (v3) — lihat §Logo & Ikon Aplikasi.
6. Cache **berita publik** saat offline → ✅ **ya**, halaman publik & pemantau memakai network-first dengan salinan terakhir.

### Definition of Done (usulan)

> ✅ **Semua kriteria di bawah sudah terpenuhi** pada Tahap 11 (12 Okt 2026) — lihat §Tahap 11 — PWA untuk bukti test/smoke.

- Aplikasi lolos **installability** (manifest + ikon + service worker + HTTPS/localhost).
- Saat offline: aset shell dimuat, halaman publik terakhir dapat dibuka (bila disetujui), dan halaman admin menampilkan fallback `/offline` tanpa membocorkan data.
- Cache Storage **tidak** berisi halaman admin, respons ekspor, atau berkas Lensa privat.
- Banner offline muncul/hilang otomatis; update service worker memberi notifikasi muat ulang.
- Test feature PWA lulus, Pint/Pest/build/smoke standar tetap lulus, README/PROGRESS diperbarui.

### Di luar cakupan v1

- Push notification, background sync, offline write/upload.
- Install pada iOS dengan prompt kustom (Safari memakai “Add to Home Screen” manual).
- Cache data admin/privat atau pencarian offline.
- PWA untuk halaman login (login tetap online).

---

## Pengembangan Lanjutan (opsional)

Semua item gap awal sudah selesai (termasuk **PWA Tahap 11**). Ide opsional berikutnya (belum diminta):

- Uji browser end-to-end (Playwright/Dusk) — butuh dependency baru; juga untuk QA installability/offline PWA.
- CSP berbasis nonce untuk menghapus `'unsafe-inline'`/`'unsafe-eval'` (perlu refactor skrip inline & build Alpine).
- Reset kata sandi mandiri — di luar cakupan PRD v1.
- **PWA lanjutan:** push notification (berita baru/tindak lanjut), background sync, halaman offline kustom per modul.
- **LENSA lanjutan:** multi-file/galeri per kegiatan, pencarian/pindah folder antar periode, thumbnail video otomatis.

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
| 23 | Keamanan | Hapus permanen hanya untuk berita ter-soft delete; FormRequest tulis memeriksa peran; CSRF & escape Blade default Laravel; header keamanan (`AddSecurityHeaders`) + throttle clustering **sudah dipasang** pada Tahap 9a; CSP ditambah `worker-src`/`manifest-src` pada Tahap 11 |
| 24 | Dokumentasi | `README.md` berbahasa Indonesia sebagai panduan operasional; spesifikasi di `PRD.md`; status pekerjaan di `PROGRESS.md` |
| 25 | Berita terhapus | Halaman `/news/trash` (Superuser & Admin): 20 baris/halaman + pencarian, tombol **Pulihkan**, dan **Hapus permanen** khusus Superuser (kembali ke halaman trash setelahnya) |
| 26 | Beranda publik | Cuplikan **5 berita terbaru** dari `NewsStatsService::latestNews([], 5)`; berita terhapus tidak ditampilkan |
| 27 | Status akun | `users.is_active` default aktif; toggle di `/users` lewat `PATCH /users/{id}/status` khusus Superuser; login & sesi akun nonaktif langsung dicabut |
| 28 | Header keamanan | `AddSecurityHeaders` global: nosniff, XFO DENY, Referrer-Policy, Permissions-Policy, COOP, HSTS saat HTTPS, CSP (unsafe-inline/eval untuk Alpine & Chart inline); origin Vite dev hanya di `local`, **dibaca dari `public/hot`** (`ViteDevServer`) pada `style`/`script`/`font`/`img`/`connect`/`worker`, dan **host IPv6 diabaikan** (literal `[::1]` bukan sumber CSP valid) — Vite dikunci ke `127.0.0.1:5173` |
| 29 | Throttle clustering | `POST /clustering` maksimal **5 percobaan/menit** per akun+IP |
| 30 | Font & motion | Instrument Sans self-host di `resources/fonts`; `public-motion.js` (GSAP/Motion/Lenis) hanya di layout publik/guest/pemantau |
| 31 | LENSA — struktur | Tabel `lensa_categories`, `lensa_folders` (judul unik per tahun+bulan), `lensa_documents`; **satu file per entri** |
| 32 | LENSA — akses | Superuser & Admin untuk tulis; **Pemantau/publik** mendapat tampilan read-only (Tahap lanjutan 12 Okt 2026) |
| 33 | LENSA — berkas | Disk privat `local`, nama UUID, MIME divalidasi server, foto ≤10 MB / video ≤50 MB, route file ber-auth + Range |
| 34 | LENSA — hapus | Folder hanya bisa dihapus bila kosong; hapus dokumentasi ikut menghapus berkas |
| 35 | LENSA — kategori | Ditambah dari modal form dokumentasi (AJAX, tanpa reload) + **halaman kelola kategori** `/lensa/categories` (cari/ubah/hapus, hapus ditolak bila terpakai) |
| 36 | Kategori berita | Daftar baru: Pemeriksaan, Kegiatan BPK, Hasil Pemeriksaan, Pengelolaan Keuangan Daerah, Kelembagaan dan Edukasi Publik, Sumber Berita, Pengaduan Masyarakat, Sosial Media; migrasi memetakan 5 kategori lama; “Semua Kategori” hanya opsi filter |
| 37 | Pencarian global | `/search` di topbar admin/Superuser; berita/kategori/media/isu/folder & dokumentasi Lensa; akun hanya untuk Superuser; maks 5 hasil per grup + “Lihat semua” ke halaman lengkap terpaginasikan |
| 38 | PWA (Tahap 11) | Manifest + service worker **vanilla** (tanpa package); `start_url` `/`; publik/pemantau **network-first** sehingga tetap terbaca offline, admin **network-only** + fallback `/offline`; tombol instal di beranda & login; service worker hanya aktif di HTTPS/localhost; tanpa push notification/background sync; cache diberi prefix versi `lentera-v1-*` |

---

## Inventaris Test (272 test / 1310 asersi)

| Berkas | Jumlah | Cakupan |
| --- | --- | --- |
| `tests/Feature/Auth/AuthenticationTest.php` | 16 | Guest ditolak, layar login, login username admin/superuser (case-insensitive), email ditolak, kredensial salah, wajib isi, throttle 5×, logout, beranda publik di `/` |
| `tests/Feature/Auth/RoleAccessTest.php` | 6 | Superuser buka `/users` 200, Admin 403, guest redirect, menu hanya Superuser, **keterangan akun login di bawah brand sidebar**, cast enum |
| `tests/Feature/FoundationTest.php` | 3 | TZ + locale, seeder 1 superuser + 1 admin + 8 kategori baru, idempoten |
| `tests/Feature/NewsModelTest.php` | 5 | Relasi berita, soft delete, `url_hash` unik, isu nullable, pivot clustering |
| `tests/Feature/News/NewsCrudTest.php` | 27 | CRUD, media/isu dipakai ulang, 13 kasus validasi, URL ganda, tawaran restore, force delete, guard guest |
| `tests/Feature/News/NewsIndexTest.php` | 7 | Urutan & 20/halaman, cari judul+ringkasan, filter, paginasi bawa filter, sembunyikan terhapus, empty state, **opsi 8 kategori baru + “Semua Kategori”** |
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
| `tests/Feature/Lensa/LensaFolderTest.php` | 19 | Guard guest, akses dua peran + menu, rentang tahun 2000–sekarang, ringkasan 12 bulan, tahun default/validasi, isolasi folder per bulan, CRUD folder, judul unik per periode, penjagaan hapus folder berisi dokumentasi, tambah kategori + preselect, duplikat kategori, validasi folder |
| `tests/Feature/Lensa/LensaDocumentTest.php` | 14 | Upload foto & video MP4, berkas privat hanya untuk user login, 404 berkas hilang, validasi field/tipe/ukuran/tanggal/kategori, update tanpa ganti file, ganti file + hapus lama, hapus dokumentasi + file, tampilan folder, Range video |
| `tests/Feature/Search/GlobalSearchTest.php` | 6 | Guard guest, form topbar, pencarian berita/kategori/media/isu/Lensa untuk Admin tanpa akun, pencarian ringkasan, akun hanya Superuser, prompt kosong & empty state |
| `tests/Feature/ErrorPagesTest.php` | 6 | 404 URL tak dikenal, 403 peran tidak berhak, 419 render view, 429 dari throttle route, 500 tanpa membocorkan pesan exception, 503 layanan tidak tersedia |
| `tests/Feature/Lensa/LensaCategoryTest.php` | 9 | Guard guest, daftar + jumlah pemakaian (admin & superuser), pencarian, ubah nama + normalisasi spasi, unik abaikan diri sendiri, hapus kategori tak terpakai, hapus ditolak bila terpakai, tambah via AJAX 201, error validasi JSON 422 |
| `tests/Feature/Lensa/LensaMonitorTest.php` | 6 | Galeri publik tanpa aksi tulis & tanpa nama pengarsip, empty state periode kosong, menu Lensa di layout pemantau, berkas publik 200, berkas hilang 404, rute berkas admin tetap butuh login |
| `tests/Feature/Search/SearchPaginationTest.php` | 6 | Tautan “Lihat semua” semua grup, paginasi media 20/halaman (25 data), tipe akun hanya Superuser (403 untuk Admin), tipe tidak dikenal 404, kata kunci kosong redirect, empty state per tipe |
| `tests/Feature/Pwa/PwaTest.php` | 7 | Halaman `/offline` + `noindex`, manifest (`short_name`, `start_url`, `scope`, `display`, warna, ikon 192/512/maskable + berkas ada), `/sw.js` header & isi (versi cache, offline, pemantau, build, `SKIP_WAITING`, `CLEAR_CACHES`, bypass `range`, normalisasi URL aset), manifest + `theme-color` + banner di 3 layout publik, layout admin, tombol instal beranda & login, CSP `worker-src`/`manifest-src` |
| `tests/Feature/Security/ViteDevServerTest.php` | 11 | Normalisasi URL Vite (`127.0.0.1`, `localhost`, https, spasi/slash, invalid, kosong), **IPv6 literal ditolak** (loopback & wildcard), origin dari berkas `hot` + padanan `ws://`, IPv6 dari `hot` tidak pernah masuk CSP, fallback origin default saat `hot` tidak ada |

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
| 12 Sep 2026 | **Tahap 10:** fitur **LENSA** — galeri dokumentasi per tahun/bulan, folder, kategori kegiatan, upload foto/video privat, file ber-auth + Range | **221 test lulus (1080 assertions)**, build sukses, smoke HTTP 14/14 |
| 12 Sep 2026 | Revisi UI: keterangan **“Masuk sebagai {nama} · {peran}”** di bawah brand LENTERA pada sidebar admin/Superuser | Test sidebar lulus, build sukses |
| 12 Sep 2026 | **Revisi kategori berita:** 8 kategori baru, migrasi pemetaan berita lama, label default “Semua Kategori” | **221 test lulus (1080 assertions)**, build sukses |
| 12 Sep 2026 | **Pencarian global:** topbar `/search` untuk berita, kategori, media, isu, Lensa, dan akun (Superuser) | **227 test lulus (1111 assertions)**, build sukses |
| 12 Okt 2026 | **Logo & ikon aplikasi:** arah diubah ke **siluet lentera original** (cincin, tudung, badan, alas, 4 jendela, 1 gold) — referensi stock tidak dipakai; 7 PNG + `favicon.ico` dirender via PHP GD, mark UI jadi inline SVG lentera, `<link rel="icon">` di 4 layout | **227 test lulus (1111 assertions)**, build CSS 59,87 kB, smoke ikon 6/6 |
| 12 Okt 2026 | **Halaman error kustom:** layout `x-layouts.error` + 403/404/419/429/500/503, `noindex`, 500 tanpa membocorkan pesan exception | **233 test lulus (1132 assertions)**, build CSS 59,04 kB, smoke 404 7/7 |
| 12 Okt 2026 | **LENSA — kategori kegiatan:** halaman kelola (cari/ubah/hapus) + tambah kategori via AJAX tanpa reload, guard hapus kategori terpakai, build CSS stabil 57,97 kB | **242 test lulus (1167 assertions)**, smoke AJAX 6/6 |
| 12 Okt 2026 | **LENSA untuk Pemantau:** galeri publik read-only (bulan, folder, berkas dengan Range), menu pemantau, tanpa aksi tulis & tanpa nama pengarsip | **248 test lulus (1196 assertions)**, smoke publik 6/6 |
| 12 Okt 2026 | **Pencarian global — lihat semua:** halaman hasil per tipe `?type=` untuk media/isu/Lensa dengan paginasi 20/halaman, tipe akun hanya Superuser, komponen hasil bersama | **254 test lulus (1225 assertions)**, smoke 4/4 |
| 12 Okt 2026 | **Tahap 11 — PWA:** manifest + ikon, meta & `theme-color` di 4 layout, halaman `/offline`, service worker vanilla (precache shell, cache-first aset, network-first publik, network-only admin + fallback offline), update toast, banner offline, tombol **Instal Aplikasi** di beranda & login, CSP `worker-src`/`manifest-src`, `.htaccess` MIME/cache | **261 test lulus (1293 assertions)**, `pwa-*.js` 1,84 kB, smoke live 8/8 |
| 12 Okt 2026 | **Perbaikan tampilan tanpa CSS saat `npm run dev`:** `public/hot` berisi `http://[::1]:5173`; Chromium menolak literal IPv6 sebagai sumber CSP sehingga stylesheet + 4 skrip dev diblokir. Vite dikunci ke `127.0.0.1:5173` (`strictPort`), `ViteDevServer` mengabaikan host IPv6, `public/hot` basi dihapus agar aset build dipakai, `img-src`/`font-src` ikut mengizinkan origin dev | **272 test lulus (1310 assertions)**, verifikasi Chrome headless 4/4 halaman ter-render penuh, 0 error CSP |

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
17. `vite.config.js` tidak lagi memakai plugin font Bunny; font Instrument Sans di-self-host di `resources/fonts`. Entry `public-motion` dan `pwa` ditambahkan ke `input` Vite; `public-motion.js` hanya direferensikan layout publik, sedangkan `pwa.js` dimuat di **semua** layout.
18. **Login memakai `users.username`** (unik, huruf kecil, dicocokkan case-insensitive setelah `trim`). Email tetap ada di tabel untuk data akun, tetapi tidak boleh dipakai untuk autentikasi; jangan mengembalikan input email ke form login. Akun lama di-backfill otomatis oleh migrasi `2026_09_12_000001_add_username_to_users_table`.
19. **PWA (Tahap 11):** manifest & service worker **vanilla** di `public/`, dirujuk rute cadangan `PwaController`. Saat menambah halaman publik baru, pastikan path-nya masuk `isPublicPage()` di `sw.js` bila ingin terbaca offline; halaman privat **jangan** pernah ditambahkan ke daftar cache. Naikkan `VERSION` di `sw.js` saat strategi cache berubah agar cache lama dibersihkan.
20. **Service worker hanya aktif di HTTPS/localhost.** `http://lentera.test` (Laragon tanpa TLS) tetap berjalan normal, tetapi fitur instal/offline tidak tersedia — gunakan HTTPS atau `php artisan serve` (`http://localhost:8000`) saat menguji PWA.
21. Halaman `/offline` hanya memuat `app.css` (tanpa JS) dan **wajib tetap dapat dirender tanpa database**; jangan menambahkan query ke view tersebut karena halaman ini di-precache dan ditampilkan saat offline.
22. **`npm run dev` vs `npm run build`:** server dev Vite **dikunci ke `127.0.0.1:5173`** (`strictPort`) karena Chromium menganggap literal IPv6 (`http://[::1]:5173`) sebagai sumber CSP **tidak valid** — satu token tidak valid membuat seluruh `style-src`/`script-src` ditolak dan halaman tampil tanpa CSS. CSP membaca origin dari `public/hot` (`App\Support\ViteDevServer`) tetapi **mengabaikan host IPv6**. Bila tampilan tiba-tiba tanpa CSS: pastikan `public/hot` berisi `http://127.0.0.1:5173`; bila dev tidak dipakai, hapus `public/hot` lalu jalankan `npm run build`.
19. **Clustering** hanya menyimpan hasil terakhir: proses baru menghapus `cluster_runs` lama (cascade ke `clusters` dan `cluster_news`). Berita terhapus tidak diproses dan otomatis tidak tampil di relasi cluster. Ambang di-clamp ke 0,10–0,80 dan maksimal 500 berita terbaru per proses. Stopword ada di `app/Support/IndonesianStopwords.php`; jangan memindahkan logika agregasi ke view.
20. **Kelola akun (Tahap 7a)** memakai `UserService`: username/email selalu disimpan huruf kecil tanpa spasi tepi; sandi di-hash oleh cast `hashed`; hapus akun ditolak bila akun sedang dipakai login, sudah mengarsipkan berita (termasuk terhapus), menjadi pembuat hasil clustering terakhir, atau Superuser terakhir. **Nonaktifkan akun** sudah tersedia sejak Tahap 8c (`users.is_active` + middleware `EnsureUserIsActive`).
21. **Keamanan (Tahap 7c + 9a):** jangan memakai `{!! !!}` untuk data pengguna; semua input masuk lewat `validated()`. `DELETE /news/{id}/force` hanya untuk berita yang sudah di-soft delete (404 bila masih aktif). FormRequest tulis memeriksa peran sebagai lapisan kedua. Header keamanan (CSP/XFO/Referrer/Permissions/COOP) ditambahkan global, `POST /clustering` dibatasi 5×/menit. CSP masih memakai `'unsafe-inline'`/`'unsafe-eval'` karena Alpine & skrip Chart inline; nonce-based CSP dicatat sebagai ide opsional.
22. **`README.md` adalah panduan operasional** (instalasi, perintah, akun seed, data contoh, produksi, troubleshooting). Setiap menambah/mengubah perintah, variabel `.env`, rute, atau akun seed: perbarui `README.md` bersama `PROGRESS.md`.
23. **Halaman Berita Terhapus (`/news/trash`)** menampilkan `onlyTrashed` 20 baris/halaman + pencarian. Admin dapat memulihkan; tombol **Hapus permanen** hanya dirender untuk Superuser (server tetap memeriksa `role:superuser`). Setelah hapus permanen, pengguna dikembalikan ke halaman trash; restore tetap menuju detail berita. Beranda publik menampilkan **5 berita terbaru** lewat `NewsStatsService::latestNews([], 5)`, tanpa berita terhapus.
24. **Status akun (Tahap 8c):** `users.is_active` default `true`; middleware `EnsureUserIsActive` (grup `web`) mencabut sesi akun nonaktif pada request berikutnya. Login akun nonaktif ditolak dengan pesan di `/login`, dan Superuser tidak bisa menonaktifkan akun sendiri atau Superuser aktif terakhir. Toggle hanya lewat `PATCH /users/{id}/status` (Superuser); Admin mendapat 403.
25. **Motion publik (Tahap 9c):** gunakan atribut `data-motion-hero` + `data-motion-item` (GSAP `from`), `data-motion-reveal` (Motion `inView`), dan Lenis untuk smooth scroll. Jangan menambahkan animasi pada tabel/grafik data dan jangan memuat `public-motion.js` di layout admin.
26. **`public/hot` basi:** bila setelah `npm run dev` dihentikan tampilan kehilangan CSS/JS, hapus `public/hot` atau jalankan `npm run build`. File ini tidak masuk git (di-ignore).
27. **LENSA (Tahap 10):** berkas dokumentasi disimpan di disk **privat** (`storage/app/private/lensa/{tahun}/{bulan}/{folder}`) dan disajikan lewat route ber-auth dengan dukungan Range. Satu file per entri; foto ≤10 MB, video ≤50 MB; `application/mp4` dinormalisasi ke `video/mp4`. Folder berisi dokumentasi tidak bisa dihapus. Kategori ditambah dari modal (halaman dimuat ulang). Pastikan `upload_max_filesize` dan `post_max_size` PHP ≥ 50 MB untuk video.
