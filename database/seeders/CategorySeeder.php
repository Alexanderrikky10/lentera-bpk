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
            'Pemeriksaan Keuangan',
            'Pemeriksaan Kinerja',
            'PDTT',
            'Kelembagaan',
            'Lainnya',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
