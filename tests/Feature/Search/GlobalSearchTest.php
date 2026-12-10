<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('requires authentication for global search', function () {
    $this->get('/search?q=apa')->assertRedirect('/login');
});

it('shows the global search form in the admin topbar', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Cari berita, kategori, isu, lensa…')
        ->assertSee(route('search.index'), false);
});

it('searches news, categories, media, issues, and lensa data for admins', function () {
    $admin = User::factory()->create(['name' => 'Admin Pencarian']);
    $media = Media::factory()->create(['name' => 'Media Global']);
    $category = Category::factory()->create(['name' => 'Kategori Global']);
    $issue = Issue::factory()->create(['name' => 'Isu Global']);

    $news = News::factory()->create([
        'title' => 'Berita Global',
        'summary' => 'Ringkasan berita global.',
        'media_id' => $media->id,
        'category_id' => $category->id,
        'issue_id' => $issue->id,
    ]);

    News::factory()->create(['title' => 'Berita Global Terhapus'])->delete();

    $lensaCategory = LensaCategory::factory()->create(['name' => 'Kategori Lensa Global']);
    $folder = LensaFolder::factory()->create([
        'title' => 'Folder Global',
        'description' => 'Deskripsi global.',
        'year' => 2026,
        'month' => 5,
    ]);
    LensaDocument::factory()->create([
        'lensa_folder_id' => $folder->id,
        'lensa_category_id' => $lensaCategory->id,
        'name' => 'Dokumentasi Global',
        'description' => 'Dokumen global.',
    ]);

    User::factory()->create([
        'name' => 'Pengguna Global',
        'username' => 'pengguna.global',
        'email' => 'pengguna.global@lentera.test',
    ]);

    $this->actingAs($admin)
        ->get('/search?q=Global')
        ->assertOk()
        ->assertSee('Berita Global')
        ->assertSee('Kategori Global')
        ->assertSee('Media Global')
        ->assertSee('Isu Global')
        ->assertSee('Folder Global')
        ->assertSee('Dokumentasi Global')
        ->assertSee(route('news.show', $news), false)
        ->assertSee(route('lensa.folders.show', $folder), false)
        ->assertDontSee('Berita Global Terhapus')
        ->assertDontSee('Pengguna Global')
        ->assertDontSee('pengguna.global@lentera.test');
});

it('matches news by summary as well as title', function () {
    $admin = User::factory()->create();
    $news = News::factory()->create([
        'title' => 'Judul Berita Biasa',
        'summary' => 'Ringkasan memuat kata kunci khusus.',
    ]);

    $this->actingAs($admin)
        ->get('/search?q=khusus')
        ->assertOk()
        ->assertSee('Judul Berita Biasa')
        ->assertSee(route('news.show', $news), false);
});

it('includes account results for superusers only', function () {
    $superuser = User::factory()->superuser()->create(['name' => 'Superuser Pencarian']);
    $target = User::factory()->create([
        'name' => 'Akun Global',
        'username' => 'akun.global',
        'email' => 'akun.global@lentera.test',
    ]);

    $this->actingAs($superuser)
        ->get('/search?q=Akun Global')
        ->assertOk()
        ->assertSee('Akun Global')
        ->assertSee('akun.global')
        ->assertSee('akun.global@lentera.test')
        ->assertSee(route('users.edit', $target), false);

    $this->actingAs(User::factory()->create())
        ->get('/search?q=Akun Global')
        ->assertOk()
        ->assertDontSee('akun.global@lentera.test');
});

it('shows a prompt before searching and an empty state when nothing matches', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/search')
        ->assertOk()
        ->assertSee('Mulai pencarian');

    $this->actingAs($admin)
        ->get('/search?q=tidak-ada-hasil-xyz')
        ->assertOk()
        ->assertSee('Tidak ada hasil');
});
