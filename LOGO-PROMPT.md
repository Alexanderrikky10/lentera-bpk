# Prompt Logo & Ikon LENTERA — v3 (Siluet Lentera Original)

> **Fungsi berkas:** brief + prompt siap tempel untuk logo/ikon LENTERA. **v3 menggantikan v2** (mark 4 kotak) karena pemilik proyek memutuskan arah **siluet lentera**.
> **Status:** v3 · 12 Oktober 2026 · **sudah dieksekusi** (aset di `public/icons/`, mark UI diganti).
> **Acuan:** `PRD.md` §Panduan Desain · `PROGRESS.md` §Logo & Ikon Aplikasi · `resources/css/app.css` (`@theme`).

---

## Ringkasan

- Ikon aplikasi sebelumnya **belum pernah dirancang**: `public/favicon.ico` adalah file **0 byte** bawaan Laravel (diganti 12 Okt 2026).
- v2 memakai mark **4 kotak 2×2**. v3 menggantinya dengan **siluet lentera** yang memuat 4 jendela cahaya — tetap mempertahankan filosofi 4 pilar, tetapi bentuknya kini benar-benar "lentera".
- **Referensi eksternal (mis. aset stock/PNGTREE) TIDAK dipakai dan TIDAK dijiplak.** Yang boleh diambil hanya *ide umum* "lentera"; ekspresi visual (proporsi, detail, gaya) dibuat sendiri dari geometri di §3. Menjiplak lalu "mengubah sedikit" tetap berisiko hak cipta karena merupakan karya turunan.
- Prompt §6–§8 sudah lengkap; geometri §3 adalah angka final yang juga dipakai di kode.

---

## 1. Kondisi saat ini

| Objek | Keadaan | Catatan |
| --- | --- | --- |
| `public/favicon.ico` | 1.892 byte, 3 ukuran (16/32/48) | Menggantikan file 0 byte bawaan framework |
| `public/icons/*.png` | 512, 192, maskable 512, apple-touch 180, favicon 16/32/48 | Dirender via PHP GD (supersampling 4×) |
| `public/icons/*.svg` | `icon.svg`, `maskable.svg`, `logo-lentera.svg` | Sumber vektor, koordinat bulat |
| Mark di UI | inline SVG lentera di 4 tempat | sidebar, login, header pemantau, hero beranda |
| `manifest.webmanifest` / `sw.js` / `/offline` | belum ada | Tahap 11 PWA masih ⏳ |

**Mark UI (inline SVG, `viewBox="96 40 320 460"`):** 4 tempat memakai geometri yang sama, warna putih + 1 jendela gold; latar chip `bg-brand`.

---

## 2. Filosofi logo — wajib terbaca dari bentuk

| # | Filosofi | Wujud visual | Konsekuensi teknis |
| --- | --- | --- | --- |
| 1 | **Lentera = penerang.** Berita berserak diibaratkan ruang gelap; LENTERA menerangi sehingga tren dan isu terlihat jelas. | Siluet lentera utuh (cincin, tudung, badan, alas) dengan jendela terang di atas biru pekat. | Latar `#004AAD` penuh; jendela putih harus kontras 8,1:1; **tanpa** glow/gradient — terang dicapai lewat kontras. |
| 2 | **Empat jendela = empat pilar fungsi:** Arsip · Analisis · Tren · Clustering. | 4 jendela **sama besar**, grid 2×2 rapi di dalam badan lentera. | Ukuran jendela identik (84×84), jarak seragam 56 px, tanpa ada yang digeser/diputar. |
| 3 | **Cincin gantung = lentera siap diangkat & dipakai.** Bukan hiasan: lentera hanya berfungsi bila digantung/dibawa. | Cincin di puncak, menyatu dengan tudung. | Cincin luar r 44, lubang r 24 (dilubangi dengan mask, bukan warna latar). |
| 4 | **Bingkai tebal + mullion = jendela empat panel**, simbol transparansi & akuntabilitas. | Bingkai badan 32 px; celah antar jendela 56 px membentuk salib. | Jendela tidak menempel ke bingkai (margin 4–8 px); salib celah bertemu di tengah. |
| 5 | **Kuning = sorotan temuan penting** (di UI kuning hanya untuk highlight/status). | **Satu** jendela gold (kiri-atas), tiga putih. | Maksimal 1 jendela gold; gold **tidak** dipakai di atas latar putih (1,8:1). |
| 6 | **Sudut membulat = satu keluarga dengan kartu UI.** | Bingkai, tudung, alas, dan jendela ber-radius halus. | Radius: badan 44, tudung/alas 12, jendela 14 — konsisten saat diskalakan. |
| 7 | **Harus terbaca 16 px.** Detail boleh disederhanakan, siluet tidak boleh hilang. | Favicon memakai versi sederhana: cincin dipertebal + **satu** jendela gold besar. | Bingkai favicon 40 px (1,25 px di 16 px); celah tidak boleh < 1 px. |

**Narasi tiga kalimat:**

> *Lentera kecil yang menyala di ruang gelap: berita yang berserak dikumpulkan lalu diterangi. Empat jendelanya adalah empat pilar kerja — arsip, analisis, tren, dan clustering — sama besar dan setara. Satu jendela berwarna kuning menandai temuan yang paling penting untuk disorot.*

---

## 3. Geometri final (angka wajib, dipakai di SVG & renderer)

Kanvas **512 × 512**, semua koordinat bilangan bulat, tanpa stroke (bentuk dibuat dari isian + lubang mask).

### 3a. Glyph utama (ikon aplikasi, 512/192, apple-touch, maskable)

| Bagian | Nilai | Catatan |
| --- | --- | --- |
| Cincin | pusat (256, 92), luar **r 44**, lubang **r 24** | Lubang dibuat dengan `<mask>`, bukan lingkaran biru |
| Tudung | x 184, y 124, **144 × 40**, radius 12 | Menutup bagian bawah cincin |
| Badan (luar) | x 104, y 164, **304 × 296**, radius 44 | Bingkai tebal |
| Badan (dalam / lubang) | x 136, y 196, **240 × 232**, radius 24 | Bingkai efektif 32 px |
| Alas | x 152, y 460, **208 × 32**, radius 12 | Kaki lentera |
| Jendela | 4 × **84 × 84**, radius 14 | Posisi x 144 / 284, y 200 / 340 |
| Jarak antar jendela | **56** horizontal & vertikal | Margin 8 (kiri/kanan) dan 4 (atas/bawah) ke bingkai |
| Batas glyph | x 104–408 (304), y 48–492 (444) | Berat visual agak ke bawah; cincin menyeimbangkan |

Warna: cincin/tudung/badan/alas **putih `#FFFFFF`**; jendela kiri-atas **`#FDB715`**, tiga lainnya putih; lubang memperlihatkan latar (biru `#004AAD` pada ikon).

### 3b. Maskable 512

Glyph diperkecil **0,72** lalu digeser `translate(71.7 61.6)`; latar biru penuh sampai tepi.

- Batas glyph setelah skala: x 146,6–365,4 · y 96,2–415,9.
- Sudut terjauh dari (256, 256) = √(109,4² + 159,9²) ≈ **194 px** < lingkaran aman **204,8 px** ✔

### 3c. Favicon 16/32/48 (versi sederhana)

| Bagian | Nilai |
| --- | --- |
| Cincin | pusat (256, 96), luar r 42, lubang r 20 (lebih tebal agar tidak hilang) |
| Tudung | x 180, y 128, 152 × 40, radius 12 |
| Badan luar | x 96, y 168, 320 × 288, radius 44 |
| Badan dalam | x 136, y 208, 240 × 208, radius 24 → bingkai 40 px |
| Alas | x 152, y 456, 208 × 32, radius 12 |
| Jendela | **satu** kotak 136 × 156, radius 24, x 188, y 232, warna gold |

Alasan: 4 jendela 84 px menyusut menjadi 2,6 px pada 16 px dan mullion 56 px menjadi 1,75 px — terlalu rawan menyatu. Satu jendela gold memberi kesan "nyala" yang tetap terbaca.

### 3d. Varian & aturan turunan

| Varian | Latar | Glyph | Jendela |
| --- | --- | --- | --- |
| Ikon aplikasi | `#004AAD` | putih | 1 gold + 3 putih |
| Maskable | `#004AAD` penuh | putih, skala 0,72 | 1 gold + 3 putih |
| Apple touch 180 | `#FFFFFF` | biru **solid** | putih (tanpa gold) |
| `logo-lentera.svg` | transparan (untuk kertas putih) | biru | semua biru |
| Monokrom | transparan | putih atau `#151515` | satu warna |

- Tanpa gradient, bayangan, bevel, glow, tekstur, atau emas metalik.
- Tanpa huruf/angka di dalam ikon; wordmark hanya untuk dokumen/login.
- Lubang (cincin & badan) memakai `<mask>`; jangan menimpa dengan lingkaran berwarna latar agar tetap benar di latar apa pun.

---

## 4. Palet & kontras

| Token | Hex | Pemakaian |
| --- | --- | --- |
| Brand | `#004AAD` | Latar ikon; glyph versi latar putih |
| Brand dark | `#04357F` | Latar hero/beranda & splash |
| Gold | `#FDB715` | Satu jendela sorotan |
| White | `#FFFFFF` | Siluet lentera |
| Ink | `#151515` | Monokrom cetak |

| Kombinasi | Rasio | Keputusan |
| --- | --- | --- |
| Putih / `#004AAD` | **8,1 : 1** | ✅ aman semua ukuran |
| Gold / `#004AAD` | **4,6 : 1** | ✅ aksen |
| Putih / gold | 1,8 : 1 | ❌ jangan untuk teks/garis |
| Gold / putih | 1,8 : 1 | ❌ jangan — versi latar putih tanpa gold |
| Ink / putih | ≈ 18 : 1 | ✅ monokrom cetak |

---

## 5. Keluaran (deliverable) — sudah tersedia di repo

| Berkas | Ukuran | Isi |
| --- | --- | --- |
| `public/icons/icon-512.png` | 512 | sudah ada |
| `public/icons/icon-192.png` | 192 | sudah ada |
| `public/icons/maskable-512.png` | 512 | sudah ada |
| `public/icons/apple-touch-icon.png` | 180 | sudah ada |
| `public/icons/favicon-16.png` · `-32.png` · `-48.png` | 16/32/48 | sudah ada (versi sederhana) |
| `public/favicon.ico` | 16/32/48 | sudah ada |
| `public/icons/icon.svg` · `maskable.svg` · `logo-lentera.svg` | vektor | sudah ada |

Bila perlu varian tambahan (lockup wordmark, monokrom cetak), gunakan prompt §6/§8 dengan geometri §3.

---

## 6. PROMPT A — Bahasa Indonesia (ChatGPT / Gemini / Claude / Ideogram)

```text
Peran: desainer identitas visual untuk aplikasi pemerintahan. Aplikasi "LENTERA" (Lensa Tren dan Analisis Pemberitaan, BPK RI Perwakilan Provinsi Kalimantan Barat) sebelumnya memakai ikon bawaan framework (favicon kosong). Kini ikonnya harus berupa SILUET LENTERA ORIGINAL, bukan salinan aset stock mana pun.

PENTING — KEASLIAN
Jangan menjiplak, menelusuri, atau "mengubah sedikit" logo lentera dari internet/stock (mis. PNGTree, Freepik, Shutterstock). Ide "lentera" adalah gagasan umum dan boleh dipakai; ekspresi visual (proporsi, detail, gaya) harus dibuat sendiri dari geometri di bawah. Hasil harus original.

FILOSOFI YANG WAJIB TERBACA
1. Lentera = penerang: berita yang berserak diibaratkan ruang gelap; aplikasi menerangi sehingga tren dan isu terlihat jelas. Karena itu latar biru pekat, siluet terang, tanpa efek glow.
2. Empat jendela sama besar = empat pilar fungsi: Arsip, Analisis, Tren, Clustering — setara, tanpa dominan.
3. Cincin di puncak = lentera siap diangkat/digantung dan dipakai; bukan hiasan.
4. Bingkai tebal dan celah antar jendela = jendela empat panel: transparansi dan akuntabilitas.
5. Satu jendela kuning #FDB715 = sorotan atas temuan penting; tiga jendela lain putih.
6. Sudut membulat halus = satu keluarga dengan kartu antarmuka aplikasi.
7. Harus tetap terbaca pada 16 piksel.

GEOMETRI WAJIB (kanvas 512x512, koordinat bulat, tanpa stroke)
- Cincin: pusat (256,92), radius luar 44, lubang radius 24 (lubang transparan).
- Tudung: x 184, y 124, 144x40, radius 12.
- Badan luar: x 104, y 164, 304x296, radius 44.
- Badan dalam (lubang): x 136, y 196, 240x232, radius 24 (bingkai 32 px).
- Alas: x 152, y 460, 208x32, radius 12.
- Empat jendela 84x84 radius 14 pada (144,200), (284,200), (144,340), (284,340).
- Jendela kiri-atas #FDB715; tiga lainnya #FFFFFF. Siluet putih #FFFFFF di atas biru #004AAD.
- Lubang cincin dan badan harus benar-benar transparan (mask), bukan ditimpa warna latar.

VARIAN
- Maskable 512: latar biru penuh sampai tepi; glyph diperkecil 72% dan di tengah; semua elemen di dalam lingkaran aman 80%.
- Apple touch 180: latar putih, siluet biru #004AAD **solid** dengan empat jendela putih (tanpa kuning).
- Favicon 16/32/48: versi sederhana — cincin lebih tebal (r 42/lubang 20), bingkai 40 px, dan HANYA SATU jendela kuning besar (136x156) agar tidak menyatu saat diperkecil.
- Monokrom: satu warna putih (splash biru) atau #151515 (cetak).

GAYA & LARANGAN
Flat vector, geometris, minimalis, institusional. Hanya warna #004AAD, #04357F, #FDB715, #FFFFFF, #151515. Tanpa gradient, bayangan, 3D, glow, tekstur, kaca, emas metalik. Tanpa teks/huruf di dalam ikon. Tanpa lambang Garuda/logo BPK. Tanpa api, lilin, sinar, atau ornamen dekoratif di luar siluet.

KELUARAN
1. Tulis 3 kalimat konsep lebih dulu.
2. Tampilkan mark 1024 px, 192 px, dan 16 px di atas putih dan biru.
3. Versi maskable dengan panduan lingkaran aman 80%.
4. Versi favicon sederhana (satu jendela).
5. Daftar hex dan aturan: clear space minimal = tinggi tudung, ukuran minimum 16 px, kuning tidak dipakai di atas putih.
```

---

## 7. PROMPT B — English (Midjourney / DALL·E / Firefly / Ideogram / Leonardo)

```text
Flat vector app icon for "LENTERA", a news monitoring and analytics app for a government audit institution. Original design — do not copy or trace any stock lantern logo. Concept: a hanging lantern of light: a thick white ring handle on top, a small white cap, a white rounded-square lantern body with a thick frame, a white base bar, and four equal light panes inside in a 2x2 grid; three panes pure white, one pane (top-left) warm gold #FDB715 as the single highlight of a key finding. Geometry: canvas 512, ring centre (256,92) r44 with r24 hole, cap 144x40, body 304x296 with 32px frame, panes 84x84 with 56px gaps, base 208x32. Solid deep blue #004AAD background, edge to edge. Minimal, confident, institutional, flat, crisp integer edges. No text, no letters, no gradient, no shadow, no 3D, no bevel, no glow, no gloss, no metal, no texture, no flame, no candle, no sun rays, no ornament, no photography, no mockup, no device frame, no Garuda emblem. Vector logo, app store icon style.
```

**Midjourney:** `--ar 1:1 --style raw --stylize 50 --no text, letters, gradient, shadow, 3d, gloss, metal, flame, mockup, photo`

**Negative prompt (Firefly/Leonardo/SD):**

```text
text, letters, typography, watermark, gradient, mesh gradient, drop shadow, 3d render, bevel, emboss, glossy, glass, metallic gold, brass, copper, lens flare, bokeh, photograph, mockup, device frame, hand, flame, candle, light bulb, sun rays, ornament, filigree, arabesque, garuda, coat of arms, stock logo copy, more than four panes, uneven panes, tiny elements, thin lines, noise, texture, busy background, tilted, rotated
```

---

## 8. PROMPT C — AI pembuat SVG/kode (ChatGPT Canvas, v0, Copilot, Claude)

```text
Buat SVG final ikon aplikasi "LENTERA" berupa siluet lentera original. Jangan menyalin bentuk dari aset stock mana pun.

ATURAN TEKNIS
- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" role="img" aria-label="LENTERA"> tanpa width/height.
- Latar: <rect width="512" height="512" fill="#004AAD"/>.
- Lubang dibuat dengan <mask>, bukan menimpa warna latar:
  <mask id="holes"><rect width="512" height="512" fill="#fff"/>
    <circle cx="256" cy="92" r="24" fill="#000"/>
    <rect x="136" y="196" width="240" height="232" rx="24" fill="#000"/>
  </mask>
- Siluet putih dengan mask tersebut:
  <circle cx="256" cy="92" r="44"/>
  <rect x="184" y="124" width="144" height="40" rx="12"/>
  <rect x="104" y="164" width="304" height="296" rx="44"/>
  <rect x="152" y="460" width="208" height="32" rx="12"/>
- Empat jendela 84x84 rx 14:
  (144,200) #FDB715; (284,200) (144,340) (284,340) #FFFFFF.
- Tanpa <text>, gradient, filter, opacity, stroke; semua koordinat bilangan bulat.

VARIAN
1. Maskable: bungkus glyph dengan <g transform="translate(71.7 61.6) scale(0.72)">, latar biru penuh.
2. Favicon 16/32/48: cincin (256,96) r42 lubang r20; tudung 180,128,152x40 rx12; badan luar 96,168,320x288 rx44; badan dalam 136,208,240x208 rx24; alas 152,456,208x32 rx12; SATU jendela 188,232,136x156 rx24 warna #FDB715.
3. Latar putih: siluet #004AAD solid, keempat jendela #FFFFFF, tanpa gold.
4. Monokrom: satu warna #FFFFFF (splash biru) dan satu warna #151515 (cetak).

SETELAH ITU
1. Jelaskan maksimal 5 baris alasan proporsi (bingkai 32 px agar terbaca di 16 px; jendela 84 + celah 56 = salib di tengah).
2. Hitung kontras putih/#004AAD, gold/#004AAD, putih/gold.
3. Sebutkan bahwa gold tidak dipakai di atas putih.
```

**Contoh hasil (pembanding):**

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" role="img" aria-label="LENTERA">
  <rect width="512" height="512" fill="#004AAD"/>
  <defs>
    <mask id="holes">
      <rect width="512" height="512" fill="#fff"/>
      <circle cx="256" cy="92" r="24" fill="#000"/>
      <rect x="136" y="196" width="240" height="232" rx="24" fill="#000"/>
    </mask>
  </defs>
  <g fill="#FFFFFF" mask="url(#holes)">
    <circle cx="256" cy="92" r="44"/>
    <rect x="184" y="124" width="144" height="40" rx="12"/>
    <rect x="104" y="164" width="304" height="296" rx="44"/>
    <rect x="152" y="460" width="208" height="32" rx="12"/>
  </g>
  <rect x="144" y="200" width="84" height="84" rx="14" fill="#FDB715"/>
  <rect x="284" y="200" width="84" height="84" rx="14" fill="#FFFFFF"/>
  <rect x="144" y="340" width="84" height="84" rx="14" fill="#FFFFFF"/>
  <rect x="284" y="340" width="84" height="84" rx="14" fill="#FFFFFF"/>
</svg>
```

---

## 9. Integrasi ke repositori (sudah dilakukan)

| Area | Berkas |
| --- | --- |
| Aset | `public/icons/*.png` + `*.svg`, `public/favicon.ico` |
| Layout | `resources/views/components/layouts/{app,guest,monitor}.blade.php`, `resources/views/landing.blade.php` |
| Mark UI | `resources/views/components/layouts/app.blade.php` (sidebar), `auth/login.blade.php`, `layouts/monitor.blade.php`, `landing.blade.php` |
| PWA (belum) | `manifest.webmanifest`, `sw.js`, `/offline`, `theme-color` |

**Aturan integrasi:** mark UI memakai inline SVG dengan `viewBox="96 40 320 460"` (crop rapat glyph) + `<mask>` unik per berkas; jangan memakai `<img>` ikon biru di dalam chip biru.

---

## 10. Checklist QA

- [x] Terbaca pada 16 px (favicon versi sederhana) dan 32 px.
- [x] Siluet lentera utuh: cincin, tudung, badan, alas, empat jendela.
- [x] Empat jendela sama besar; salib celah bertemu di tengah.
- [x] Hanya satu jendela gold; tidak ada gold pada versi latar putih.
- [x] Lubang cincin & badan transparan (mask), bukan warna latar.
- [x] Semua elemen maskable di dalam lingkaran aman 80% (194 px < 204,8 px).
- [x] Tanpa gradient, bayangan, bevel, glow, tekstur, metal.
- [x] Tanpa huruf/angka di dalam ikon.
- [x] Warna hanya brand/gold/putih/ink.
- [ ] **Bukan jiplakan aset stock** — bentuk dibuat dari geometri §3, bukan hasil menelusuri referensi. *(cek terakhir oleh pemilik proyek)*

---

## 11. Prompt revisi (tempel satu per satu)

| Masalah | Prompt perbaikan |
| --- | --- |
| Cincin hilang di 16 px | `Pertebal cincin: radius luar 42, lubang 20 pada canvas 512, dan gunakan versi satu jendela untuk 16/32 px.` |
| Jendela menyatu di kecil | `Kurangi jumlah jendela menjadi satu jendela besar 136x156 di favicon; jangan mengecilkan empat jendela.` |
| Terlihat seperti stoples/toples | `Perjelas ciri lentera: pertahankan cincin gantung di atas, tambah tinggi badan relatif terhadap lebar (304x296), dan pertahankan alas sebagai kaki.` |
| Terlalu banyak gold | `Gunakan gold hanya pada satu jendela kiri-atas; tiga lainnya putih penuh.` |
| Maskable terpotong | `Perkecil glyph ke 72% di tengah (translate 71.7,61.6 scale 0.72) dan pastikan seluruh elemen di dalam lingkaran radius 204,8.` |
| Hasil menyerupai logo stock | `Bentuk harus dibuat ulang dari geometri: cincin r44/lubang 24, tudung 144x40, badan 304x296 bingkai 32, empat jendela 84 dengan celah 56. Hapus detail dekoratif apa pun.` |
| Perlu versi cetak | `Buat monokrom satu warna #151515 di atas putih, tanpa gold, tanpa opacity.` |

---

## 12. Keputusan & catatan hukum

| # | Topik | Keputusan |
| --- | --- | --- |
| 1 | Bentuk mark | **Siluet lentera original** (bukan 4 kotak lagi) |
| 2 | Jendela | 4 jendela sama besar; 1 gold kiri-atas |
| 3 | Favicon kecil | Versi sederhana: cincin dipertebal + 1 jendela gold |
| 4 | Referensi eksternal | **Tidak dipakai/dijiplak**; hanya ide "lentera" yang dipakai |
| 5 | Latar ikon | `#004AAD` (theme_color), `background_color` `#FFFFFF` saat manifest dibuat |
| 6 | PWA | Manifest/service worker tetap menunggu Tahap 11; ikonnya sudah siap |

> **Catatan hukum (bukan nasihat hukum):** desain ini dibuat dari nol memakai geometri di §3, tanpa mengunduh atau menjiplak aset stock. Ide "lentera" bersifat umum; yang dilindungi adalah ekspresi visualnya. Tetap disarankan mencatat riwayat pembuatan (berkas ini + commit) sebagai bukti orisinalitas.
