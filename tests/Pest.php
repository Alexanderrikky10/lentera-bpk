<?php

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/**
 * Berkas foto palsu untuk test unggahan Lensa.
 */
function lensaImage(string $name = 'kegiatan.jpg'): UploadedFile
{
    return UploadedFile::fake()->image($name, 800, 600);
}

/**
 * Berkas video MP4 minimal (header ftyp) agar MIME terbaca video/mp4.
 */
function lensaVideo(string $name = 'kegiatan.mp4'): UploadedFile
{
    return UploadedFile::fake()->createWithContent(
        $name,
        hex2bin('00000018667479706d703432000000006d70343269736f6d'),
    );
}

/**
 * Payload form Tambah/Ubah Berita yang valid.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function newsPayload(array $overrides = []): array
{
    $payload = array_merge([
        'title' => 'BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa',
        'media_name' => 'Pontianak Post',
        'published_at' => now()->subDay()->toDateString(),
        'url' => 'https://example.test/berita/dana-desa',
        'category_id' => null,
        'summary' => 'Ringkasan berita untuk pengujian otomatis.',
        'issue_name' => 'Dana Desa',
    ], $overrides);

    if (blank($payload['category_id'])) {
        $payload['category_id'] = Category::factory()->create()->id;
    }

    return $payload;
}
