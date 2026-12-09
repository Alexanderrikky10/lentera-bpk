<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Category;
use App\Models\User;
use App\Services\NewsService;
use Illuminate\Database\Seeder;

/**
 * Seeder contoh data lokal.
 *
 * Tidak dipanggil DatabaseSeeder, tidak berjalan pada lingkungan production,
 * dan aman dijalankan berulang (URL yang sudah ada dilewati).
 */
class LocalSampleSeeder extends Seeder
{
    /**
     * Lingkungan yang tidak boleh menerima data contoh.
     *
     * @var array<int, string>
     */
    public const BLOCKED_ENVIRONMENTS = ['production'];

    public function run(): void
    {
        if (app()->environment(self::BLOCKED_ENVIRONMENTS)) {
            $this->command?->warn('LocalSampleSeeder dilewati: data contoh tidak dibuat pada lingkungan production.');

            return;
        }

        $admin = User::where('role', Role::Admin->value)->first()
            ?? User::where('role', Role::Superuser->value)->first();

        if ($admin === null) {
            $this->command?->warn('LocalSampleSeeder dilewati: jalankan UserSeeder dulu karena butuh akun admin atau superuser.');

            return;
        }

        $category = Category::first() ?? Category::create(['name' => 'Pemeriksaan Keuangan']);
        $service = app(NewsService::class);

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

        $created = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            if ($service->findByUrl($row['url']) !== null) {
                $skipped++;

                continue;
            }

            $service->create([
                'title' => $row['title'],
                'media_name' => $row['media'],
                'category_id' => $category->id,
                'issue_name' => $row['issue'],
                'published_at' => $row['published_at'],
                'url' => $row['url'],
                'summary' => $row['summary'],
            ], (int) $admin->id);

            $created++;
        }

        $this->command?->info("LocalSampleSeeder: {$created} berita contoh dibuat, {$skipped} dilewati karena URL sudah ada.");
    }
}
