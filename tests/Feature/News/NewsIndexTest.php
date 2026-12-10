<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('lists the newest news first, twenty per page', function () {
    $admin = User::factory()->create();

    foreach (range(1, 25) as $day) {
        News::factory()->create([
            'title' => sprintf('Berita %02d', $day),
            'published_at' => now()->subDays($day)->toDateString(),
        ]);
    }

    $response = $this->actingAs($admin)->get('/news');

    $response->assertOk()
        ->assertSee('Berita 01')
        ->assertDontSee('Berita 21');

    $news = $response->viewData('news');

    expect($news->total())->toBe(25)
        ->and($news->count())->toBe(20)
        ->and($news->first()->title)->toBe('Berita 01');
});

it('searches title and summary', function () {
    $admin = User::factory()->create();

    News::factory()->create(['title' => 'Pemeriksaan Dana Desa', 'summary' => 'Ringkasan satu.']);
    News::factory()->create(['title' => 'Berita Lain', 'summary' => 'Pembahasan dana desa di Pontianak.']);
    News::factory()->create(['title' => 'Tidak Berkaitan', 'summary' => 'Isi lain.']);

    $response = $this->actingAs($admin)->get('/news?q=dana+desa');

    expect($response->viewData('news')->total())->toBe(2);
});

it('filters by media, category, issue, and date range', function () {
    $admin = User::factory()->create();

    $mediaA = Media::factory()->create(['name' => 'Media A']);
    $mediaB = Media::factory()->create(['name' => 'Media B']);
    $categoryA = Category::factory()->create(['name' => 'Kategori A']);
    $categoryB = Category::factory()->create(['name' => 'Kategori B']);
    $issueA = Issue::factory()->create(['name' => 'Isu A']);

    News::factory()->create([
        'media_id' => $mediaA->id,
        'category_id' => $categoryA->id,
        'issue_id' => $issueA->id,
        'published_at' => '2026-03-10',
    ]);

    News::factory()->create([
        'media_id' => $mediaB->id,
        'category_id' => $categoryB->id,
        'issue_id' => null,
        'published_at' => '2026-05-20',
    ]);

    $total = fn (string $query) => $this->actingAs($admin)
        ->get('/news?'.$query)
        ->viewData('news')
        ->total();

    expect($total('media_id='.$mediaA->id))->toBe(1)
        ->and($total('category_id='.$categoryB->id))->toBe(1)
        ->and($total('issue_id='.$issueA->id))->toBe(1)
        ->and($total('date_from=2026-05-01&date_to=2026-05-31'))->toBe(1)
        ->and($total('date_from=2026-01-01&date_to=2026-12-31'))->toBe(2);
});

it('keeps the filters in the pagination links', function () {
    $admin = User::factory()->create();
    $media = Media::factory()->create();

    News::factory()->count(25)->create(['media_id' => $media->id]);

    $response = $this->actingAs($admin)->get('/news?media_id='.$media->id);

    expect($response->viewData('news')->url(2))->toContain('media_id='.$media->id);
});

it('hides soft deleted news from the archive', function () {
    $admin = User::factory()->create();

    News::factory()->create(['title' => 'Berita Aktif']);
    $trashed = News::factory()->create(['title' => 'Berita Sampah Tersembunyi']);
    $trashed->delete();

    $response = $this->actingAs($admin)->get('/news');

    $response->assertSee('Berita Aktif')->assertDontSee('Berita Sampah Tersembunyi');

    expect($response->viewData('news')->total())->toBe(1);
});

it('shows an empty state when there is no news', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/news')
        ->assertOk()
        ->assertSee('Belum ada berita');
});

it('shows the new category options in the news archive filter', function () {
    $admin = User::factory()->create();
    $this->seed();

    $this->actingAs($admin)
        ->get('/news')
        ->assertOk()
        ->assertSee('Semua Kategori')
        ->assertSee('Pemeriksaan')
        ->assertSee('Kegiatan BPK')
        ->assertSee('Hasil Pemeriksaan')
        ->assertSee('Pengelolaan Keuangan Daerah')
        ->assertSee('Kelembagaan dan Edukasi Publik')
        ->assertSee('Sumber Berita')
        ->assertSee('Pengaduan Masyarakat')
        ->assertSee('Sosial Media');
});
