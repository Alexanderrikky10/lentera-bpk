<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('lets an admin archive a news item', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/news', newsPayload())
        ->assertRedirect(route('news.index'));

    $news = News::firstOrFail();

    expect($news->title)->toBe('BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa')
        ->and($news->media->name)->toBe('Pontianak Post')
        ->and($news->issue->name)->toBe('Dana Desa')
        ->and($news->created_by)->toBe($admin->id)
        ->and($news->url_hash)->toBe(hash('sha256', 'https://example.test/berita/dana-desa'));
});

it('reuses media and issue after trimming extra spaces', function () {
    $admin = User::factory()->create();
    $category = Category::factory()->create();
    $media = Media::create(['name' => 'Pontianak Post']);
    $issue = Issue::create(['name' => 'Dana Desa']);

    $this->actingAs($admin)
        ->post('/news', newsPayload([
            'category_id' => $category->id,
            'media_name' => '  Pontianak   Post  ',
            'issue_name' => ' Dana   Desa ',
            'url' => 'https://example.test/berita/kedua',
        ]))
        ->assertRedirect(route('news.index'));

    $news = News::firstOrFail();

    expect(Media::count())->toBe(1)
        ->and(Issue::count())->toBe(1)
        ->and($news->media_id)->toBe($media->id)
        ->and($news->issue_id)->toBe($issue->id);
});

it('lets an admin update a news item', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create(['issue_id' => null]);

    $this->actingAs($admin)
        ->put(route('news.update', $news), newsPayload([
            'title' => 'Judul Berita Diperbarui',
            'url' => $news->url,
            'published_at' => '2026-01-05',
        ]))
        ->assertRedirect(route('news.show', $news));

    $news->refresh();

    expect($news->title)->toBe('Judul Berita Diperbarui')
        ->and($news->published_at->toDateString())->toBe('2026-01-05')
        ->and($news->issue->name)->toBe('Dana Desa');
});

it('sets the issue to null when it is left empty', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create(['issue_id' => Issue::factory()->create()->id]);

    $this->actingAs($admin)
        ->put(route('news.update', $news), newsPayload([
            'url' => $news->url,
            'issue_name' => '',
        ]))
        ->assertRedirect(route('news.show', $news));

    expect($news->fresh()->issue_id)->toBeNull();
});

it('soft deletes a news item', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create();

    $this->actingAs($admin)
        ->delete(route('news.destroy', $news))
        ->assertRedirect(route('news.index'));

    expect(News::count())->toBe(0)
        ->and(News::withTrashed()->count())->toBe(1);
});

it('restores a trashed news item', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create();
    $news->delete();

    $this->actingAs($admin)
        ->post(route('news.restore', $news->id))
        ->assertRedirect(route('news.show', $news));

    expect($news->fresh()->trashed())->toBeFalse();
});

it('only lets a superuser delete permanently', function () {
    $news = News::factory()->create();
    $news->delete();

    $this->actingAs(User::factory()->create())
        ->delete(route('news.force-destroy', $news->id))
        ->assertForbidden();

    expect(News::withTrashed()->count())->toBe(1);

    $this->actingAs(User::factory()->superuser()->create())
        ->delete(route('news.force-destroy', $news->id))
        ->assertRedirect(route('news.trash'));

    expect(News::withTrashed()->count())->toBe(0);
});

it('requires authentication for archive actions', function (string $method, string $uri) {
    $this->{$method}($uri)->assertRedirect('/login');
})->with([
    'tabel arsip' => ['get', '/news'],
    'form tambah' => ['get', '/news/create'],
    'simpan' => ['post', '/news'],
    'ekspor' => ['get', '/news/export'],
]);

it('validates the archive form', function (array $payload, string $field) {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/news', newsPayload($payload))
        ->assertSessionHasErrors($field);

    expect(News::count())->toBe(0);
})->with([
    'judul kosong' => [['title' => ''], 'title'],
    'judul terlalu panjang' => [['title' => str_repeat('a', 256)], 'title'],
    'media kosong' => [['media_name' => ''], 'media_name'],
    'media terlalu panjang' => [['media_name' => str_repeat('a', 101)], 'media_name'],
    'tanggal kosong' => [['published_at' => ''], 'published_at'],
    'tanggal melebihi hari ini' => [['published_at' => now()->addDays(2)->toDateString()], 'published_at'],
    'url kosong' => [['url' => ''], 'url'],
    'url bukan http' => [['url' => 'ftp://example.test/berita'], 'url'],
    'url terlalu panjang' => [['url' => 'https://example.test/'.str_repeat('a', 2050)], 'url'],
    'kategori tidak ada' => [['category_id' => 99999], 'category_id'],
    'ringkasan kosong' => [['summary' => ''], 'summary'],
    'ringkasan terlalu panjang' => [['summary' => str_repeat('a', 5001)], 'summary'],
    'isu terlalu panjang' => [['issue_name' => str_repeat('a', 151)], 'issue_name'],
]);

it('rejects a duplicate url with a clear message', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post('/news', newsPayload());

    $this->actingAs($admin)
        ->from(route('news.create'))
        ->post('/news', newsPayload([
            'title' => 'Berita Lain',
            'url' => 'https://EXAMPLE.test/berita/dana-desa/',
        ]))
        ->assertRedirect(route('news.create'))
        ->assertSessionHasErrors([
            'url' => 'URL berita sudah terdaftar pada arsip: "BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa".',
        ]);

    expect(News::count())->toBe(1);
});

it('offers a restore when the duplicate url belongs to a trashed news', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create([
        'url' => 'https://example.test/berita/terhapus',
        'url_hash' => hash('sha256', 'https://example.test/berita/terhapus'),
    ]);
    $news->delete();

    $response = $this->actingAs($admin)
        ->from(route('news.create'))
        ->post('/news', newsPayload(['url' => 'https://example.test/berita/terhapus']));

    $response->assertRedirect(route('news.create'))
        ->assertSessionHas('restorable_news_id', $news->id)
        ->assertSessionHasErrors('url');

    expect(session('errors')->first('url'))->toContain('berita terhapus')
        ->and(News::withTrashed()->count())->toBe(1);
});

it('shows the news detail page', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create(['title' => 'Judul Detail Berita']);

    $this->actingAs($admin)
        ->get(route('news.show', $news))
        ->assertOk()
        ->assertSee('Judul Detail Berita')
        ->assertSee($news->url);
});

it('shows a fill-in reminder for every field on the archive form', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('news.create'))
        ->assertOk()
        ->assertSee('Kolom bertanda')
        ->assertSee('Wajib diisi. Tulis judul sesuai berita aslinya, maksimal 255 karakter.')
        ->assertSee('Wajib diisi. Mulai mengetik untuk memilih media yang sudah ada')
        ->assertSee('Wajib diisi. Pilih tanggal berita diterbitkan, tidak boleh melebihi hari ini.')
        ->assertSee('Wajib diisi. Tempel tautan lengkap berita')
        ->assertSee('Wajib dipilih. Pilih satu kategori yang paling sesuai dengan isi berita.')
        ->assertSee('Tidak wajib diisi. Mulai mengetik untuk memilih isu yang sudah ada')
        ->assertSee('Wajib diisi. Ringkas inti berita dalam beberapa kalimat, maksimal 5000 karakter.');
});
