<?php

use App\Models\News;
use App\Models\User;

it('requires authentication for the trash page', function () {
    $this->get('/news/trash')->assertRedirect('/login');
});

it('lists only soft deleted news and shows role-appropriate actions', function () {
    $admin = User::factory()->create();
    $deleted = News::factory()->create(['title' => 'Berita Di Tempat Sampah']);
    $deleted->delete();
    News::factory()->create(['title' => 'Berita Masih Aktif']);

    $this->actingAs($admin)
        ->get('/news/trash')
        ->assertOk()
        ->assertSee('Berita Terhapus')
        ->assertSee('Berita Di Tempat Sampah')
        ->assertDontSee('Berita Masih Aktif')
        ->assertSee('Pulihkan')
        ->assertDontSee('Hapus permanen');

    $this->actingAs(User::factory()->superuser()->create())
        ->get('/news/trash')
        ->assertOk()
        ->assertSee('Berita Di Tempat Sampah')
        ->assertSee('Hapus permanen');
});

it('searches trashed news by title or summary', function () {
    $admin = User::factory()->create();

    $match = News::factory()->create([
        'title' => 'Dana Desa Kubu Raya',
        'summary' => 'Ringkasan pengelolaan dana desa.',
    ]);
    $match->delete();

    $other = News::factory()->create(['title' => 'Infrastruktur Perbatasan']);
    $other->delete();

    $this->actingAs($admin)
        ->get('/news/trash?q=Dana Desa')
        ->assertOk()
        ->assertSee('Dana Desa Kubu Raya')
        ->assertDontSee('Infrastruktur Perbatasan');
});

it('restores a trashed news item from the trash page', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create(['title' => 'Berita Akan Dipulihkan']);
    $news->delete();

    $this->actingAs($admin)
        ->post(route('news.restore', $news))
        ->assertRedirect(route('news.show', $news))
        ->assertSessionHas('status');

    expect($news->fresh()->trashed())->toBeFalse();

    $this->actingAs($admin)
        ->get('/news/trash')
        ->assertDontSee('Berita Akan Dipulihkan');
});

it('lets a superuser permanently delete a trashed news item', function () {
    $superuser = User::factory()->superuser()->create();
    $news = News::factory()->create(['title' => 'Berita Hapus Permanen']);
    $news->delete();

    $this->actingAs($superuser)
        ->delete(route('news.force-destroy', $news))
        ->assertRedirect(route('news.trash'))
        ->assertSessionHas('status', 'Berita dihapus permanen.');

    expect(News::withTrashed()->find($news->id))->toBeNull();
});

it('forbids admins from permanently deleting trashed news', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create();
    $news->delete();

    $this->actingAs($admin)
        ->delete(route('news.force-destroy', $news))
        ->assertForbidden();

    expect(News::withTrashed()->find($news->id))->not->toBeNull();
});

it('shows an empty state when nothing is in the trash', function () {
    $this->actingAs(User::factory()->create())
        ->get('/news/trash')
        ->assertOk()
        ->assertSee('Tidak ada berita terhapus');
});
