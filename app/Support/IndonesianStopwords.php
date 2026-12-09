<?php

namespace App\Support;

/**
 * Daftar stopword Bahasa Indonesia untuk praproses clustering.
 *
 * Sengaja hanya memuat kata fungsi umum; kata domain berita (mis. dana,
 * desa, korupsi, pemeriksaan) tidak dimasukkan agar tetap menjadi kata kunci.
 */
final class IndonesianStopwords
{
    /**
     * @var array<int, string>
     */
    private const WORDS = [
        'ada', 'adalah', 'adanya', 'adapun', 'agak', 'agar', 'akan', 'akhir', 'akhirnya', 'aku',
        'alias', 'antara', 'antaranya', 'apa', 'apabila', 'apakah', 'apapun', 'asal', 'atas', 'atau',
        'ataukah', 'awal', 'bagaimana', 'bagaimanapun', 'bagi', 'bahkan', 'bahwa', 'baik', 'bakal', 'banyak',
        'baru', 'bawah', 'beberapa', 'begini', 'begitu', 'belum', 'benar', 'berapa', 'berbagai', 'berikut',
        'bersama', 'bila', 'bilamana', 'bisa', 'boleh', 'buah', 'bukan', 'bukanlah', 'buku', 'bumi',
        'cara', 'cukup', 'dahulu', 'dalam', 'dan', 'dapat', 'dari', 'daripada', 'dasar', 'datang',
        'dekat', 'demi', 'demikian', 'demikianlah', 'dengan', 'depan', 'di', 'dia', 'diantara', 'diantaranya',
        'dikatakan', 'dilakukan', 'dimana', 'dinamakan', 'diri', 'dirinya', 'disini', 'disitu', 'dll', 'dsb',
        'dst', 'dulu', 'hal', 'hampir', 'hanya', 'hanyalah', 'harus', 'haruslah', 'hasil', 'hingga',
        'hubungan', 'ia', 'ialah', 'ini', 'itu', 'jadi', 'jangan', 'jauh', 'jelas', 'jika',
        'jikalau', 'juga', 'justru', 'kala', 'kalau', 'kami', 'kapan', 'karena', 'karenanya', 'ke',
        'kecil', 'kedua', 'keadaan', 'kegiatan', 'kelompok', 'kemudian', 'kenapa', 'kepada', 'keterangan', 'kini',
        'kita', 'ku', 'lagi', 'lain', 'lainnya', 'lalu', 'lama', 'lantas', 'lebih', 'maka',
        'makin', 'malam', 'mana', 'manakala', 'manapun', 'masa', 'masih', 'masing', 'mau', 'maupun',
        'melalui', 'melakukan', 'melihat', 'memang', 'membuat', 'menjadi', 'mengapa', 'mengenai', 'menurut', 'merupakan',
        'meski', 'meskipun', 'mungkin', 'nah', 'namun', 'nanti', 'nyaris', 'oleh', 'orang', 'pada',
        'padahal', 'para', 'per', 'percuma', 'perlu', 'pernah', 'pun', 'rupanya', 'saat', 'saatnya',
        'saja', 'saling', 'sama', 'sambil', 'sampai', 'sana', 'sangat', 'satu', 'saya', 'se',
        'sebab', 'sebagai', 'sebagaimana', 'sebagainya', 'sebaliknya', 'sebelum', 'sebelumnya', 'sebuah', 'secara', 'sedang',
        'sedangkan', 'sedikit', 'segera', 'sejak', 'sekali', 'sekarang', 'sekitarnya', 'selain', 'selalu', 'selama',
        'seluruh', 'semacam', 'semakin', 'semua', 'semuanya', 'sendiri', 'seolah', 'seperti', 'sepertinya', 'sering',
        'serta', 'seseorang', 'sesuatu', 'setelah', 'setiap', 'setidaknya', 'sini', 'situ', 'suatu', 'sudah',
        'supaya', 'tadi', 'tahu', 'tahun', 'tak', 'tapi', 'telah', 'tentang', 'tentu', 'terdapat',
        'terhadap', 'termasuk', 'tersebut', 'terus', 'terutama', 'tetapi', 'tiap', 'tidak', 'tidaklah', 'toh',
        'tunjuk', 'untuk', 'usah', 'waktu', 'walaupun', 'yaitu', 'yakni', 'yang',
    ];

    /**
     * @var array<string, true>|null
     */
    private static ?array $lookup = null;

    /**
     * @return array<int, string>
     */
    public static function words(): array
    {
        return self::WORDS;
    }

    public static function isStopword(string $word): bool
    {
        if (self::$lookup === null) {
            self::$lookup = array_fill_keys(self::WORDS, true);
        }

        return isset(self::$lookup[$word]);
    }
}
