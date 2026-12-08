<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Category;
use App\Models\User;
use App\Services\NewsService;
use Illuminate\Database\Seeder;

/**
 * Seeder sementara untuk verifikasi tampilan (dihapus setelah screenshot).
 */
class LocalSampleSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(NewsService::class);
        $admin = User::where('role', Role::Admin->value)->firstOrFail();
        $category = Category::firstOrFail();

        $rows = [
            [
                'title' => 'BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa di Kubu Raya',
                'media' => 'Pontianak Post',
                'published_at' => '2026-08-11',
                'url' => 'https://contoh.test/berita/dana-desa-kubu-raya',
                'summary' => 'Hasil pemeriksaan BPK RI Perwakilan Kalimantan Barat menemukan ketidakpatuhan pengelolaan dana desa pada tiga desa di Kabupaten Kubu Raya.',
                'issue' => 'Dana Desa',
            ],
            [
                'title' => 'Pemprov Kalbar Tindak Lanjuti Rekomendasi Pemeriksaan Kinerja',
                'media' => 'Kalimantan Post',
                'published_at' => '2026-08-07',
                'url' => 'https://contoh.test/berita/tindak-lanjut-rekomendasi',
                'summary' => 'Pemerintah Provinsi Kalimantan Barat menyampaikan progres tindak lanjut atas rekomendasi pemeriksaan kinerja tahun sebelumnya.',
                'issue' => 'Tindak Lanjut Rekomendasi',
            ],
            [
                'title' => 'BPK Kawal Akuntabilitas Program Pembangunan Infrastruktur Perbatasan',
                'media' => 'Antara Kalbar',
                'published_at' => '2026-08-02',
                'url' => 'https://contoh.test/berita/infrastruktur-perbatasan',
                'summary' => 'Pemeriksaan terpadu difokuskan pada pembangunan infrastruktur kawasan perbatasan untuk memastikan nilai manfaat bagi masyarakat.',
                'issue' => 'Infrastruktur Perbatasan',
            ],
        ];

        foreach ($rows as $row) {
            $service->create([
                'title' => $row['title'],
                'media_name' => $row['media'],
                'category_id' => $category->id,
                'issue_name' => $row['issue'],
                'published_at' => $row['published_at'],
                'url' => $row['url'],
                'summary' => $row['summary'],
            ], (int) $admin->id);
        }
    }
}
