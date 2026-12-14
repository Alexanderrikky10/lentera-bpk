<?php

use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('downloads a word document matched by the active filter', function () {
    $admin = User::factory()->create();

    $mediaA = Media::factory()->create(['name' => 'Media A']);
    $mediaB = Media::factory()->create(['name' => 'Media B']);

    News::factory()->create([
        'media_id' => $mediaA->id,
        'title' => 'Berita Media A',
        'summary' => 'Ringkasan berita media A.',
        'published_at' => '2026-02-01',
    ]);

    News::factory()->create([
        'media_id' => $mediaB->id,
        'title' => 'Berita Media B',
        'published_at' => '2026-02-02',
    ]);

    $response = $this->actingAs($admin)->get('/news/export?media_id='.$mediaA->id);

    $response->assertOk()
        ->assertDownload()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    expect($response->headers->get('content-disposition'))->toContain('.docx');

    $document = docxEntry($response->getContent());

    expect($document)->toContain('Berita Media A')
        ->toContain('Ringkasan berita media A.')
        ->toContain('Media A')
        ->toContain('Judul dan Tautan')
        ->not->toContain('Berita Media B');
});

it('formats the word document for a4 paper', function () {
    $admin = User::factory()->create();

    News::factory()->create(['title' => 'Berita A4', 'url' => 'https://example.test/berita/a4']);

    $response = $this->actingAs($admin)->get('/news/export');

    $document = docxEntry($response->getContent());
    $footer = docxEntry($response->getContent(), 'word/footer1.xml');

    expect($document)
        ->toContain('<w:pgSz w:w="11906" w:h="16838"/>')
        ->toContain('<w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134"')
        ->toContain('<w:tblW w:w="9638" w:type="dxa"/>')
        ->toContain('<w:tblHeader/>')
        ->toContain('<w:gridSpan w:val="6"/>')
        ->and($footer)->toContain('NUMPAGES');

    expect(@simplexml_load_string($document))->not->toBeFalse()
        ->and(@simplexml_load_string($footer))->not->toBeFalse();
});

it('writes an empty state when no news matches the filter', function () {
    $admin = User::factory()->create();

    $document = docxEntry($this->actingAs($admin)->get('/news/export')->getContent());

    expect($document)->toContain('Belum ada berita yang sesuai filter.');
});

it('never exports soft deleted news', function () {
    $admin = User::factory()->create();

    News::factory()->create(['title' => 'Berita Aktif']);
    News::factory()->create(['title' => 'Berita Terhapus'])->delete();

    $document = docxEntry($this->actingAs($admin)->get('/news/export')->getContent());

    expect($document)->toContain('Berita Aktif')
        ->not->toContain('Berita Terhapus');
});
