<?php

use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('exports the rows matched by the active filter', function () {
    $admin = User::factory()->create();

    $mediaA = Media::factory()->create(['name' => 'Media A']);
    $mediaB = Media::factory()->create(['name' => 'Media B']);

    News::factory()->create([
        'media_id' => $mediaA->id,
        'title' => 'Berita Media A',
        'published_at' => '2026-02-01',
    ]);

    News::factory()->create([
        'media_id' => $mediaB->id,
        'title' => 'Berita Media B',
        'published_at' => '2026-02-02',
    ]);

    $response = $this->actingAs($admin)->get('/news/export?media_id='.$mediaA->id);

    $response->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $csv = $response->streamedContent();

    expect($csv)->toContain('Judul,Media,Kategori,Isu,"Tanggal Publikasi",URL,Ringkasan')
        ->and($csv)->toContain('Berita Media A')
        ->and($csv)->not->toContain('Berita Media B');
});

it('neutralises spreadsheet formulas in the export', function () {
    $admin = User::factory()->create();

    News::factory()->create([
        'title' => '=HYPERLINK("https://evil.test")',
        'summary' => '+1+1',
        'published_at' => '2026-02-01',
    ]);

    $csv = $this->actingAs($admin)->get('/news/export')->streamedContent();

    expect($csv)->toContain("'=HYPERLINK")
        ->and($csv)->toContain("'+1+1");
});

it('never exports soft deleted news', function () {
    $admin = User::factory()->create();

    News::factory()->create(['title' => 'Berita Aktif']);
    News::factory()->create(['title' => 'Berita Terhapus'])->delete();

    $csv = $this->actingAs($admin)->get('/news/export')->streamedContent();

    expect($csv)->toContain('Berita Aktif')
        ->and($csv)->not->toContain('Berita Terhapus');
});
