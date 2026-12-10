<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ganti kategori berita lama dengan daftar kategori baru.
     *
     * Berita (termasuk yang ter-soft delete) dipindahkan ke kategori pengganti
     * agar foreign key aman, lalu kategori lama dihapus. Bila tabel kategori
     * masih kosong (instalasi baru), migrasi tidak melakukan apa pun dan
     * CategorySeeder yang mengisi daftar baru.
     */
    public function up(): void
    {
        if (! DB::table('categories')->exists()) {
            return;
        }

        $newCategories = [
            'Pemeriksaan',
            'Kegiatan BPK',
            'Hasil Pemeriksaan',
            'Pengelolaan Keuangan Daerah',
            'Kelembagaan dan Edukasi Publik',
            'Sumber Berita',
            'Pengaduan Masyarakat',
            'Sosial Media',
        ];

        $ids = [];

        foreach ($newCategories as $name) {
            $id = DB::table('categories')->where('name', $name)->value('id');

            if ($id === null) {
                $id = DB::table('categories')->insertGetId([
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $ids[$name] = (int) $id;
        }

        $mapping = [
            'Pemeriksaan Keuangan' => 'Pemeriksaan',
            'Pemeriksaan Kinerja' => 'Pemeriksaan',
            'PDTT' => 'Hasil Pemeriksaan',
            'Kelembagaan' => 'Kelembagaan dan Edukasi Publik',
            'Lainnya' => 'Kegiatan BPK',
        ];

        foreach ($mapping as $oldName => $newName) {
            $oldId = DB::table('categories')->where('name', $oldName)->value('id');

            if ($oldId === null) {
                continue;
            }

            DB::table('news')
                ->where('category_id', $oldId)
                ->update([
                    'category_id' => $ids[$newName],
                    'updated_at' => now(),
                ]);

            DB::table('categories')->where('id', $oldId)->delete();
        }
    }

    /**
     * Migrasi data tidak dibalik otomatis.
     */
    public function down(): void
    {
        //
    }
};
