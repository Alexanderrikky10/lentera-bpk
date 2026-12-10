<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Kategori berita awal.
     */
    public function run(): void
    {
        $categories = [
            'Pemeriksaan',
            'Kegiatan BPK',
            'Hasil Pemeriksaan',
            'Pengelolaan Keuangan Daerah',
            'Kelembagaan dan Edukasi Publik',
            'Sumber Berita',
            'Pengaduan Masyarakat',
            'Sosial Media',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
