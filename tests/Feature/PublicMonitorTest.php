<?php

use App\Models\Issue;
use App\Models\News;
use App\Models\User;

it('shows public totals on the landing page and ignores deleted news', function () {
    $author = User::factory()->create();

    News::factory()->count(3)->create(['created_by' => $author->id]);
    News::factory()->create(['created_by' => $author->id])->delete();

    $this->get('/')
        ->assertOk()
        ->assertViewHas('summary', fn (array $summary) => $summary['total'] === 3);
});

it('shows the five latest active news on the landing page', function () {
    foreach (range(1, 6) as $index) {
        News::factory()->create([
            'title' => 'Berita Terbaru '.$index,
            'published_at' => now()->subDays($index)->toDateString(),
        ]);
    }

    News::factory()->create(['title' => 'Berita Terhapus Landing'])->delete();

    $latest = News::query()->orderByDesc('published_at')->orderByDesc('id')->firstOrFail();

    $this->get('/')
        ->assertOk()
        ->assertSee('Berita Terbaru')
        ->assertSee('Berita Terbaru 1')
        ->assertSee('Berita Terbaru 5')
        ->assertDontSee('Berita Terbaru 6')
        ->assertDontSee('Berita Terhapus Landing')
        ->assertSee(route('pemantau.news.show', $latest), false);
});

it('opens the read-only monitor dashboard without login', function () {
    News::factory()->create();

    $this->get('/pemantau')
        ->assertOk()
        ->assertSee('Pemantauan Pemberitaan')
        ->assertSee('Mode pemantau publik')
        ->assertSee('Total Berita')
        ->assertSee('Top 5 Isu')
        ->assertSee('Top 5 Media')
        ->assertDontSee('Top 5 Kategori')
        ->assertDontSee('/news/create', false)
        ->assertDontSee('/news/export', false)
        ->assertDontSee('/dashboard', false);
});

it('lists the public archive without edit, export, and create actions', function () {
    $visible = News::factory()->create(['title' => 'Berita Publik Terlihat']);
    $hidden = News::factory()->create(['title' => 'Berita Terhapus Tersembunyi']);
    $hidden->delete();

    $this->get('/pemantau/berita')
        ->assertOk()
        ->assertSee('Arsip Pemberitaan')
        ->assertSee('Berita Publik Terlihat')
        ->assertDontSee('Berita Terhapus Tersembunyi')
        ->assertSee('/pemantau/berita/'.$visible->id, false)
        ->assertDontSee('/news/create', false)
        ->assertDontSee('/news/'.$visible->id.'/edit', false)
        ->assertDontSee('/news/export', false)
        ->assertDontSee('Tambah Berita')
        ->assertDontSee('Unduh Word')
        ->assertDontSee('Aksi');
});

it('shows a public news detail without internal management data', function () {
    $news = News::factory()->create([
        'title' => 'Judul Detail Pemantauan',
        'summary' => 'Ringkasan detail untuk pemantau publik.',
    ]);

    $this->get('/pemantau/berita/'.$news->id)
        ->assertOk()
        ->assertSee('Judul Detail Pemantauan')
        ->assertSee('Ringkasan detail untuk pemantau publik.')
        ->assertSee('Baca berita asli')
        ->assertDontSee('Diarsipkan oleh')
        ->assertDontSee('Terakhir diperbarui')
        ->assertDontSee('/news/'.$news->id.'/edit', false)
        ->assertDontSee('/news/'.$news->id, false)
        ->assertDontSee('Hapus');
});

it('opens public analysis and trend pages without login', function () {
    $issue = Issue::factory()->create(['name' => 'Dana Desa']);
    News::factory()->create([
        'issue_id' => $issue->id,
        'published_at' => now()->toDateString(),
    ]);

    $this->get('/pemantau/analisis')
        ->assertOk()
        ->assertSee('Analisis Pemberitaan')
        ->assertSee('Peringkat Isu')
        ->assertSee('Dana Desa')
        ->assertSee('/pemantau/berita', false)
        ->assertDontSee('/news?', false);

    $this->get('/pemantau/trend')
        ->assertOk()
        ->assertSee('Trend Pemberitaan')
        ->assertSee('Grafik Trend')
        ->assertSee('/pemantau/trend', false)
        ->assertDontSee('/trends', false);
});

it('keeps every write action closed to guests', function () {
    $news = News::factory()->create();

    $this->get('/news/create')->assertRedirect('/login');
    $this->get('/news/export')->assertRedirect('/login');
    $this->post('/news', newsPayload())->assertRedirect('/login');
    $this->put('/news/'.$news->id, newsPayload())->assertRedirect('/login');
    $this->delete('/news/'.$news->id)->assertRedirect('/login');
});

it('shows a dashboard shortcut to signed in users on the public pages', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/pemantau')
        ->assertOk()
        ->assertSee('/dashboard', false)
        ->assertDontSee('/login', false);

    $this->actingAs($admin)
        ->get('/')
        ->assertOk()
        ->assertSee('Buka Dashboard');
});
