# LENTERA — Panduan Pengembang

Aplikasi Laravel untuk arsip, analisis, tren, dan clustering pemberitaan milik BPK RI Perwakilan Provinsi Kalimantan Barat (Lensa Tren dan Analisis Pemberitaan).

> **ATURAN UNTUK CLINE:** Kalau ada permintaan yang ambigu, **tanyakan dulu sebelum eksekusi.** Kerjakan per tahap; setelah satu tahap selesai, jalankan test, laporkan, lalu **berhenti dan tunggu persetujuan.** Jangan menambah fitur atau package di luar berkas ini tanpa bertanya.

---

## Tumpukan Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Framework | Laravel ^13, PHP ^8.3 |
| Basis data / cache / sesi | MySQL, driver `database`, tanpa Redis |
| Frontend | Blade, Vite ^8, Tailwind ^4, Alpine ^3.15, Chart.js ^4.5 |
| Clustering | PHP murni (TF-IDF), tanpa Python dan tanpa API eksternal |
| Test | Pest |
| Lokal | Laragon |

Arsitektur: `Controller → Service → Model`, validasi lewat Form Request. Teks antarmuka berbahasa Indonesia, nama kode dan tabel berbahasa Inggris.

**Di luar cakupan v1:** RSS/scraping otomatis, analisis sentimen, laporan AI, email terjadwal, SSO, halaman publik.

---

## Pengguna dan Menu

Satu peran: **Admin**, dibuat lewat seeder. Tanpa registrasi. Login dibatasi 5 percobaan per menit.

Sidebar: **Dashboard · Monitoring Berita · Analisis · Trend Berita · Clustering**

---

## Model Data

| Tabel | Kolom |
| --- | --- |
| `users` | name, email, password |
| `media` | name (unik) |
| `categories` | name (unik) |
| `issues` | name (unik) |
| `news` | title, media_id, category_id, issue_id (nullable), published_at (date), url (text), url_hash (char 64, unik), summary, created_by, deleted_at |
| `cluster_runs` | date_from, date_to, threshold, created_by |
| `clusters` | cluster_run_id, label |
| `cluster_news` | cluster_id, news_id |

Semua tabel utama memakai `id` dan timestamps. Index pada `news.published_at` dan seluruh foreign key.

---

## Aturan Data yang Tidak Boleh Dilanggar

- **Deduplikasi** memakai SHA256 dari URL (`url_hash`). Kalau URL cocok dengan berita terhapus, tawarkan pemulihan.
- **Media dan isu** dibuat lewat `firstOrCreate` setelah spasi dirapikan.
- **`NewsStatsService` adalah sumber tunggal agregasi** untuk Dashboard, Analisis, Trend, dan ekspor. Jangan menulis query agregat di tempat lain.
- **Join manual tidak terkena global scope SoftDeletes.** Tulis `whereNull('news.deleted_at')` secara eksplisit.
- **Persentase perubahan bernilai `null`** kalau periode sebelumnya nol; tampilkan "baru".
- Persentase ditampilkan dengan koma desimal. Zona waktu `Asia/Pontianak`.

---

## Fitur

### Dashboard
Total berita, berita bulan ini, jumlah media, jumlah isu; grafik 12 bulan; top 5 isu dan media; 10 berita terbaru.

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

Kategori awal (contoh): Pemeriksaan Keuangan, Pemeriksaan Kinerja, PDTT, Kelembagaan, Lainnya.

### Analisis
Apa yang paling banyak diberitakan pada periode terpilih (default tahun berjalan): peringkat isu, kategori, media beserta jumlah dan persentase. Klik baris membuka arsip terfilter.

### Trend Berita
Jumlah berita per hari/minggu/bulan, filter kategori dan isu, perbandingan dengan periode sebelumnya yang sama panjang, 5 isu dengan kenaikan terbesar. Periode kosong tampil 0.

### Clustering
- Teks: judul + ringkasan + isu. Huruf kecil, buang tanda baca dan stopword Indonesia.
- TF-IDF, cosine similarity, agglomerative average linkage.
- Admin memilih periode dan ambang (default 0,30; rentang 0,10–0,80). Maksimal 500 berita.
- Label cluster dari 3 kata berbobot tertinggi; berita tanpa pasangan masuk "Tidak terkelompok".
- Simpan hasil proses terakhir. Logika di `ClusteringService` dengan unit test.

---

## Panduan Desain Frontend

**Dense/utilitarian modern**: padat data, bersih, profesional.

- **Sidebar** `w-64` fixed, `bg-white border-r border-gray-100`; logo `h-16 p-5`; profil di bawah dengan `border-t`.
- **Nav item:** `flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium text-gray-600`; aktif `bg-blue-50 text-blue-700`. Ikon `w-4 h-4` stroke.
- **Konten:** `bg-gray-50 min-h-screen p-6`.
- **Card:** `bg-white rounded-xl shadow-sm border border-gray-100 p-5`.
- **Judul halaman:** `text-xl font-semibold text-gray-900`; angka metrik `text-3xl font-bold tracking-tight`.
- **Tombol utama:** `bg-blue-600 hover:bg-blue-700 text-white`; bahaya `bg-red-600`.
- **Tabel:** `w-full text-sm`; thead `text-xs font-semibold uppercase text-gray-500 bg-gray-50`; cell `px-4 py-3`.
- **Chart tren:** line, `fill: true`, `tension: 0.4`, `pointRadius: 0`, tinggi `h-64`.
- Setiap tabel dan grafik punya empty state. Setiap grafik punya label atau legenda.

**DILARANG:** gradient halaman, `shadow-xl`/`shadow-2xl`, `rounded-full` pada card atau tombol besar, ikon navigasi filled, aksen berbeda tiap halaman.

---

## Rute Utama

```
GET  /login · POST /login · POST /logout
GET  /dashboard
GET|POST|PUT|DELETE /news ...     resource arsip berita
POST /news/{id}/restore
GET  /news/export                 daftarkan SEBELUM /news/{news}
GET  /analysis
GET  /trends
GET  /clustering · POST /clustering
```

Semua rute selain login wajib `auth`.

---

## Tahap Pengerjaan

1. Setup, migrasi, model, seeder, login, layout dan sidebar.
2. Monitoring Berita: CRUD, filter, ekspor, feature test.
3. Dashboard dan Analisis.
4. Trend Berita.
5. Clustering.
6. Data contoh (khusus lokal), cek keamanan, README.

**Selesai** jika: halaman internal tertutup tanpa login, URL ganda ditolak dengan pesan jelas, angka antarhalaman cocok dengan arsip, berita terhapus tidak terhitung, berita setopik pada data uji masuk satu cluster, dan semua test lulus.