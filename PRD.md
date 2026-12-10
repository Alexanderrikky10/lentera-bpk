# LENTERA — Panduan Pengembang

Aplikasi Laravel untuk arsip, analisis, tren, dan clustering pemberitaan milik BPK RI Perwakilan Provinsi Kalimantan Barat (Lensa Tren dan Analisis Pemberitaan).

> **ATURAN UNTUK CLINE:** Kalau ada permintaan yang ambigu, **tanyakan dulu sebelum eksekusi.** Kerjakan per tahap; setelah satu tahap selesai, jalankan test, laporkan, lalu **berhenti dan tunggu persetujuan.** Jangan menambah fitur atau package di luar berkas ini tanpa bertanya.
> **Status pekerjaan** (apa yang sudah selesai, keputusan yang disepakati, dan bukti test) dicatat di `PROGRESS.md`. Baca berkas itu sebelum mulai; perbarui setelah satu tahap selesai.

---

## Tumpukan Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Framework | Laravel ^13, PHP ^8.3 |
| Basis data / cache / sesi | MySQL, driver `database`, tanpa Redis |
| Frontend | Blade, Vite ^8, Tailwind ^4, Alpine ^3.15, Chart.js ^4.5 |
| Animasi & motion | **GSAP ^3**, **Motion** (paket npm `motion`), **Lenis ^1** — *rencana, dipasang & dipakai pada Tahap 6 (halaman depan publik & mode pemantau), bukan panel admin* |
| Clustering | PHP murni (TF-IDF), tanpa Python dan tanpa API eksternal |
| Test | Pest |
| Lokal | Laragon |

Arsitektur: `Controller → Service → Model`, validasi lewat Form Request. Teks antarmuka berbahasa Indonesia, nama kode dan tabel berbahasa Inggris.

**Di luar cakupan v1:** RSS/scraping otomatis, analisis sentimen, laporan AI, email terjadwal, SSO, registrasi mandiri (akun hanya dibuat lewat seeder/kelola Superuser).

---

## Peran, Pengguna, dan Menu

Tiga peran: **Superuser**, **Admin**, dan **Pemantau**.

| Peran | Login | Hak akses |
| --- | --- | --- |
| **Superuser** | Ya | Semua hak Admin, ditambah **kelola akun** (tambah, ubah, nonaktifkan akun superuser/admin) dan **hapus permanen** berita yang sudah di-soft delete. |
| **Admin** | Ya | Dashboard, Monitoring Berita (tambah, detail, ubah, hapus = soft delete, pulihkan), ekspor CSV, Analisis, Trend Berita, Clustering, serta **kelola kategori berita**. |
| **Pemantau** | **Tidak** | Hanya melihat dari luar (read-only): beranda pemantau, arsip berita, Analisis, Trend Berita, dan hasil Clustering terakhir. Tanpa aksi tulis, tanpa ekspor, tanpa berita terhapus. |

- **Satu halaman login** untuk Superuser dan Admin (`GET /login`), dibatasi 5 percobaan per menit. Tanpa registrasi.
- Seeder membuat **satu akun superuser** dan **satu akun admin**.
- Sidebar Superuser dan Admin sama; Superuser mendapat menu tambahan **Pengguna**.
  *(Asumsi: hanya kelola akun yang membedakan Superuser dari Admin — mohon dikonfirmasi bila ada hak lain yang diinginkan.)*

Sidebar Superuser/Admin: **Dashboard · Monitoring Berita · Analisis · Trend Berita · Clustering · Lensa**, lalu seksi **Pengaturan**: **Kategori** (Superuser & Admin) dan **Pengguna** (khusus Superuser).
Navigasi Pemantau (tanpa login): **Beranda · Berita · Analisis · Trend · Clustering · Lensa**.

---

## Model Data

| Tabel | Kolom |
| --- | --- |
| `users` | name, username, email, password, role (`superuser` / `admin`) |
| `media` | name (unik) |
| `categories` | name (unik) |
| `issues` | name (unik) |
| `news` | title, media_id, category_id, issue_id (nullable), published_at (date), url (text), url_hash (char 64, unik), summary, created_by, deleted_at |
| `cluster_runs` | date_from, date_to, threshold, created_by |
| `clusters` | cluster_run_id, label |
| `cluster_news` | cluster_id, news_id |
| `lensa_categories` | name (unik) — kategori kegiatan |
| `lensa_folders` | year, month, title, description (nullable), created_by; unik (year, month, title) |
| `lensa_documents` | lensa_folder_id, lensa_category_id, name, activity_date, description (nullable), media_type (`image`/`video`), file_path, file_name, mime_type, file_size, created_by |

Semua tabel utama memakai `id` dan timestamps. Index pada `news.published_at` dan seluruh foreign key.

---

## Aturan Data yang Tidak Boleh Dilanggar

- **Deduplikasi** memakai SHA256 dari URL (`url_hash`). Kalau URL cocok dengan berita terhapus, tawarkan pemulihan.
- **Media dan isu** dibuat lewat `firstOrCreate` setelah spasi dirapikan.
- **`NewsStatsService` adalah sumber tunggal agregasi** untuk Dashboard, Analisis, Trend, dan ekspor. Jangan menulis query agregat di tempat lain.
- **Join manual tidak terkena global scope SoftDeletes.** Tulis `whereNull('news.deleted_at')` secara eksplisit.
- **Persentase perubahan bernilai `null`** kalau periode sebelumnya nol; tampilkan "baru".
- Persentase ditampilkan dengan koma desimal. Zona waktu `Asia/Pontianak`.
- **Halaman publik dan mode pemantau tidak boleh membocorkan data internal:** berita terhapus, email pengguna, dan tautan area internal tidak pernah tampil. Ekspor CSV hanya untuk Superuser/Admin.
- **Otorisasi diperiksa di server** (middleware peran + otorisasi controller), bukan sekadar menyembunyikan tombol.

---

## Fitur

### Halaman Depan (Publik) — `GET /`
Halaman menarik sebelum login, hanya berisi data non-sensitif:
- Hero: nama **LENTERA**, subjudul "Lensa Tren dan Analisis Pemberitaan", identitas BPK RI Perwakilan Provinsi Kalimantan Barat, satu kalimat penjelas fungsi aplikasi.
- **Dua aksi:** tombol **Masuk** → `/login` (Superuser & Admin) dan tombol **Masuk ke Pemantau** → `/pemantau`.
- Cuplikan angka publik (total berita, jumlah media, jumlah isu) dan 5 berita terbaru, semuanya lewat `NewsStatsService`.
- Ringkas dan profesional; tanpa gradient, tanpa `shadow-xl`, satu aksen biru.

### Mode Pemantau (Publik, Tanpa Login) — `/pemantau`
- Beranda pemantau: metrik ringkas, grafik 12 bulan, top 5 isu dan media, 10 berita terbaru.
- Arsip berita read-only: tabel 20 baris per halaman, pencarian dan filter sama seperti Monitoring Berita, **tanpa** tombol tambah/ubah/hapus dan **tanpa** ekspor.
- Analisis, Trend Berita, dan hasil Clustering terakhir dapat dilihat tanpa login.
- Tidak menampilkan berita terhapus, email pengguna, atau tautan ke area internal.

### Dashboard
- **Filter di query string:** rentang tanggal (`date_from`, `date_to`), media, kategori, isu + tombol Terapkan/Reset; badge kuning "N filter aktif" saat filter dipakai. Semua angka & grafik mengikuti filter.
- Metrik: total berita, berita bulan ini, jumlah media (unik), jumlah isu (unik).
- **Grafik tren 12 bulan** (line, biru) dan **grafik kategori berita** (doughnut + legenda berisi jumlah & persentase berkoma) — keduanya `brand` + `gold`.
- **Top 5 isu** dan **top 5 media** dengan bar proporsi, jumlah, dan persentase.
- **10 berita terbaru** dalam tabel (tanggal, judul, media, kategori).
- Semua perhitungan lewat `NewsStatsService` (sumber tunggal agregasi); berita terhapus tidak dihitung; setiap kotak punya empty state.

### Monitoring Berita
- Tabel 20 baris per halaman, terbaru di atas; cari judul/ringkasan; filter tanggal, media, kategori, isu (di query string).
- Tambah, detail, ubah, hapus (soft delete dengan konfirmasi).
- Ekspor CSV sesuai filter, aman dari formula injection.

| Field | Validasi |
| --- | --- |
| Judul berita | wajib, maks 255 |
| Nama media | wajib, maks 100, saran otomatis |
| Tanggal publikasi | wajib, tidak melebihi hari ini |
| URL berita | wajib, http/https, maks 2048, unik |
| Kategori berita | wajib, pilihan |
| Ringkasan berita | wajib, maks 5000 |
| Isu/kasus terkait | opsional, maks 150, saran otomatis |

Kategori awal: Pemeriksaan, Kegiatan BPK, Hasil Pemeriksaan, Pengelolaan Keuangan Daerah, Kelembagaan dan Edukasi Publik, Sumber Berita, Pengaduan Masyarakat, Sosial Media. Opsi **Semua Kategori** pada filter bukan kategori tersimpan.

### Kategori Berita
Kelola daftar kategori yang dipakai pada form Monitoring Berita (Superuser & Admin):
- Daftar 20 baris per halaman, urut nama, dengan pencarian nama dan kolom **jumlah berita** yang memakai kategori tersebut.
- Tambah, ubah, hapus. Nama **wajib, unik, maksimal 100 karakter**, spasi berlebih dirapikan.
- Kategori yang **masih dipakai berita** (termasuk berita terhapus) **tidak bisa dihapus**; tampilkan pesan jelas berisi jumlah berita pemakai.
- Hapus memakai konfirmasi modal; perubahan menampilkan notifikasi sukses.

### Analisis
Apa yang paling banyak diberitakan pada periode terpilih: peringkat **isu, kategori, media** beserta jumlah dan persentase.
- **Filter periode** di query string (`date_from`, `date_to`) dengan default **1 Januari tahun berjalan – hari ini**; tombol **Terapkan** dan **Tahun berjalan** untuk kembali ke default.
- Tiga kartu peringkat (masing-masing **10 teratas**): nomor peringkat, nama, jumlah, persentase berkoma terhadap total berita periode, dan bar proporsi biru.
- **Klik baris** membuka arsip terfilter: `/news?issue_id=…` / `category_id=…` / `media_id=…` **beserta parameter periode** sehingga isinya konsisten.
- Berita tanpa isu tidak masuk peringkat isu; jumlahnya ditampilkan sebagai catatan (badge kuning) dan tetap dihitung pada kategori & media.
- Ringkasan periode ("Periode … · N berita") ditampilkan di atas; semua angka berasal dari `NewsStatsService`; berita terhapus tidak dihitung; periode kosong menampilkan empty state.

### Trend Berita
- **Granularitas** Harian / Mingguan / Bulanan (default **Bulanan**) lewat segmented control di query string `granularity`; filter **kategori** dan **isu**; periode `date_from`/`date_to` dengan default **1 Januari tahun berjalan – hari ini** dan tombol Reset.
- **Pembanding periode sebelumnya yang sama panjang** dihitung otomatis (ditampilkan di bawah filter: “Periode … · pembanding …”).
- 4 metrik: berita periode ini, berita periode sebelumnya, **perubahan** (persentase berkoma bertanda; `null` → badge **“baru”**), dan **puncak** (bucket dengan berita terbanyak).
- **Grafik line dua seri**: biru `#004AAD` (periode ini) dan kuning `#FDB715` putus-putus (periode sebelumnya), `fill: true`, `tension: 0.4`, `pointRadius: 0`, tinggi `h-64`, dengan legenda berisi jumlah.
- **Tabel rincian** per bucket: Periode · Jumlah · Sebelumnya · Perubahan (badge “baru” bila pembanding 0) + baris **Total**.
- **5 isu dengan kenaikan terbesar**: jumlah periode ini, sebelumnya, kenaikan (persentase berkoma atau “baru”) diurutkan menurun.
- **Periode kosong tampil 0** (grafik & tabel bernilai 0 dengan catatan), empty state pada kartu isu; semua angka dari `NewsStatsService`.

### Clustering
- Teks: judul + ringkasan + isu. Huruf kecil, buang tanda baca dan stopword Indonesia.
- TF-IDF, cosine similarity, agglomerative average linkage.
- Admin memilih periode dan ambang (default 0,30; rentang 0,10–0,80). Maksimal 500 berita.
- Label cluster dari 3 kata berbobot tertinggi; berita tanpa pasangan masuk "Tidak terkelompok".
- Simpan hasil proses terakhir. Logika di `ClusteringService` dengan unit test.

### Lensa — Galeri Dokumentasi *(tambahan setelah v1, disetujui pemilik proyek)*
- Menu **Lensa** (Superuser & Admin) di bawah Clustering. Halaman `/lensa?year=YYYY` menampilkan dropdown tahun + **12 kartu bulan** berisi jumlah folder/dokumentasi.
- Klik bulan → daftar folder pada bulan tersebut; folder memiliki **judul** dan **deskripsi**.
- Di dalam folder, tombol **Tambah Dokumentasi** membuka form: nama kegiatan, kategori kegiatan (bisa dipilih atau ditambah), tanggal, deskripsi, dan **satu berkas foto ATAU video**.
- Foto: JPG/PNG/WebP maks 10 MB. Video: MP4/WebM maks 50 MB. Berkas disimpan **privat** dan disajikan lewat route ber-auth.
- Folder hanya bisa dihapus bila belum berisi dokumentasi; hapus dokumentasi ikut menghapus berkas.
- Tampilan Lensa untuk Pemantau/publik tersedia **read-only**: `/pemantau/lensa` (dropdown tahun + 12 kartu bulan), `/pemantau/lensa/{year}/{month}` (folder), dan `/pemantau/lensa/folders/{folder}` (galeri) — tanpa aksi tulis dan tanpa nama pengarsip.

### Pencarian Global *(tambahan setelah v1)*
- Form pencarian di topbar panel admin/Superuser mengarah ke `/search?q=...`.
- Mencari **berita** (judul/ringkasan), **kategori berita**, **media**, **isu**, **folder Lensa** (judul/deskripsi), **dokumentasi Lensa** (nama/deskripsi), dan **akun** (nama/username/email — hanya Superuser).
- Hasil dikelompokkan per jenis, maksimal 5 item per grup, dengan total dan tautan detail/filter.

---

## Panduan Desain Frontend

**Dense/utilitarian modern**, mengikuti referensi visual **Prodex Admin Dashboard**. Referensi desain cukup didokumentasikan di PRD ini; tidak ada berkas gambar atau folder evidence yang disimpan di repositori.

**Token warna (Tailwind `@theme`, `resources/css/app.css`):** `canvas #EBEBEE` · `ink #151515` · `muted #5B5A59` · `muted-soft #788B88` · **`brand #004AAD` (biru = warna primary)** · **`gold #FDB715` (kuning = highlight/status)** · `accent #E06542` (bahaya/hapus) · `line #ECECF0`.

**Pemakaian kuning `#FDB715`:** garis penanda item nav aktif, badge status (mis. kategori), salah satu chip ikon KPI, dan seri kedua pada grafik. **Tombol utama tetap biru.**

- **Kanvas & shell (panel admin):** panel admin **full screen tanpa gap** — `.shell` = `flex min-h-screen w-full bg-white` (tanpa padding luar, tanpa `rounded`, tanpa batas `max-width`); body tanpa padding; sidebar `lg:sticky lg:top-0 lg:h-screen` dengan `border-r border-line`; topbar `sticky top-0 z-10 bg-white` + `border-b border-line`. Kelas `bg-canvas` (#EBEBEE) hanya dipakai halaman **di luar** panel admin (login, halaman depan publik, mode pemantau).
- **Sidebar:** `w-64`, `border-r border-line`, `px-4 py-5`; mark logo **lentera** (inline SVG 4 jendela, 1 jendela gold) dalam chip `h-9 w-9 rounded-[10px] bg-brand`; **pill gelap** identitas instansi (`rounded-xl bg-ink text-white`); label seksi `text-[11px] font-semibold uppercase tracking-widest text-muted-soft` (MENU / PENGATURAN); kartu profil di bawah `rounded-xl border border-line`.
- **Nav item:** `flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px]`; **aktif** `bg-brand/[0.08] font-bold text-brand` + garis penanda kiri `h-5 w-[3px] rounded-full bg-gold`; tidak aktif `font-semibold text-muted hover:bg-black/[0.03] hover:text-ink`. Ikon `h-4 w-4` stroke. Di bawah `lg` sidebar diganti baris nav horizontal.
- **Topbar:** `border-b border-line px-5 py-5 sm:px-7`; judul `text-xl font-bold tracking-tight text-ink` + subjudul `text-[13px] text-muted-soft`; kanan: field pencarian arsip (`rounded-xl border-black/10`) dan chip pengguna (avatar inisial `rounded-full bg-brand/10 text-brand` + nama + badge peran).
- **Card:** `rounded-2xl border border-line bg-white p-5`; judul `text-[14.5px] font-semibold text-ink`.
- **KPI (`x-stat-card`):** ikon lingkaran pastel 44px (`bg-brand/10` biru, `bg-gold/25` kuning, mint `#DDF3E6`, peach `#FDE6DD`), label `text-[13px] text-muted`, angka `text-2xl font-bold tracking-tight`.
- **Tombol:** primer `bg-brand rounded-xl text-sm font-semibold text-white`; sekunder putih `border border-black/10`; gelap `bg-ink`; bahaya `bg-accent`.
- **Input:** `rounded-xl border border-black/10 px-3.5 py-2.5 text-sm`, fokus `border-brand ring-2 ring-brand/15` (kelas bantu `.field` / `.label`).
- **Tabel:** `w-full text-[13.5px]`; header `.table-head` (uppercase 11px `text-muted-soft`) dengan `border-b border-line`; sel `px-4 py-3.5`; pemisah baris `divide-y divide-line`; **tanpa border vertikal**; kategori/isu memakai `x-badge` (pill kecil `rounded-lg` 11px) — kategori `gold`, isu `neutral`.
- **Chart tren:** line, `fill: true`, `tension: 0.4`, `pointRadius: 0`, tinggi `h-64`; seri pertama `brand` (biru) dan seri kedua `gold` (kuning), area transparan.
- **Empty state:** ikon lingkaran `bg-black/[0.04]`, judul `text-[14px] font-semibold`, deskripsi `text-[12.5px] text-muted-soft`.
- **Login:** kartu `rounded-2xl border-line` di tengah kanvas + mark logo LENTERA dan tombol selebar kartu.
- **Halaman depan publik:** hero `rounded-2xl border-line bg-white p-10`; judul `text-3xl font-bold tracking-tight text-ink`; maksimal **dua** tombol aksi (Masuk `bg-brand`, Pemantau `border border-black/10`).
- **Layout pemantau:** header publik `h-16 px-6 bg-white border-b border-line` (bukan sidebar), tautan "Masuk" di kanan menuju `/login`, konten `bg-canvas` dengan card yang sama.
- Setiap tabel dan grafik punya empty state. Setiap grafik punya label atau legenda.
- **Animasi (GSAP / Motion / Lenis) — hanya untuk halaman publik & mode pemantau:** reveal saat scroll, hover halus, transisi antar seksi, dan smooth scroll (Lenis). Panel admin tetap **minim animasi** (hanya transisi hover/modal).
- Durasi animasi 150–400 ms dengan easing halus; **jangan** menganimasikan tabel/grafik data, jangan menunda interaksi, dan **wajib mematikan** animasi + smooth scroll bila `prefers-reduced-motion: reduce`.

**DILARANG:** gradient halaman, `shadow-xl`/`shadow-2xl`, `rounded-full` pada card atau tombol besar (khusus ikon/chip/pill kecil boleh), ikon navigasi filled, aksen berbeda tiap halaman.

---

## Rute Utama

```
GET  /                                halaman depan publik
GET  /pemantau                        beranda pemantau (tanpa login)
GET  /pemantau/news                   arsip berita read-only
GET  /pemantau/analysis
GET  /pemantau/trends
GET  /pemantau/clustering
GET  /pemantau/lensa                    galeri dokumentasi publik (12 bulan)
GET  /pemantau/lensa/{year}/{month}     folder pada bulan
GET  /pemantau/lensa/folders/{folder}   galeri dokumentasi folder
GET  /pemantau/lensa/documents/{document}/file   berkas dokumentasi publik (Range)
GET  /login · POST /login · POST /logout    satu halaman login untuk Superuser & Admin
GET  /dashboard
GET|POST|PUT|DELETE /news ...     resource arsip berita
POST /news/{id}/restore
DELETE /news/{id}/force           hapus permanen (khusus Superuser)
GET  /news/export                 daftarkan SEBELUM /news/{news}
GET  /analysis
GET  /trends
GET  /clustering · POST /clustering
GET  /search?q=...                pencarian global (Admin & Superuser)
GET  /lensa?year=YYYY             galeri dokumentasi: tahun + 12 bulan
GET  /lensa/{year}/{month}        daftar folder pada bulan
GET|POST /lensa/{year}/{month}/folders ...  buat folder
GET|PUT|DELETE /lensa/folders/{folder} ...  detail/ubah/hapus folder
GET|POST /lensa/folders/{folder}/documents  upload dokumentasi
GET|PUT|DELETE /lensa/documents/{document} ...  ubah/hapus dokumentasi
GET  /lensa/documents/{document}/file       berkas privat (auth + Range)
POST /lensa/categories            tambah kategori kegiatan
GET|POST|PUT|DELETE /categories ...  kelola kategori berita (Superuser & Admin)
GET|POST|PUT /users ...           kelola akun, khusus Superuser
```

Rute internal wajib `auth`; rute `/` dan `/pemantau/*` **tanpa** `auth`. Aksi tulis memakai middleware peran (`role:superuser,admin`), area Pengguna dan hapus permanen memakai `role:superuser`.

---

## Tahap Pengerjaan

1. Setup, migrasi, model, seeder (akun superuser + admin), login tunggal + rate limit, middleware peran, layout dan sidebar.
2. Monitoring Berita: CRUD, filter, ekspor, feature test.
3. Dashboard dan Analisis.
4. Trend Berita.
5. Clustering.
6. Halaman depan publik dan mode pemantau (read-only tanpa login) — memakai **GSAP + Motion + Lenis** untuk animasi & smooth scroll, dengan penghormatan `prefers-reduced-motion`.
7. Data contoh (khusus lokal), cek keamanan, README.

> Catatan: **Kategori Berita (CRUD)** dan **refresh desain + palet warna biru/kuning** ditambahkan atas permintaan pemilik proyek setelah Tahap 2, di luar urutan tahap di atas.

**Selesai** jika: halaman internal tertutup tanpa login, halaman depan dan mode pemantau terbuka tanpa login tetapi tanpa aksi tulis/ekspor dan tanpa berita terhapus, Admin tidak bisa membuka area Superuser, URL ganda ditolak dengan pesan jelas, angka antarhalaman cocok dengan arsip, berita terhapus tidak terhitung, berita setopik pada data uji masuk satu cluster, dan semua test lulus.