<?php

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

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
