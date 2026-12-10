<?php

use App\Models\Issue;
use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\Media;
use App\Models\User;

it('links every result group to its full result page', function () {
    $admin = User::factory()->create();
    $media = Media::factory()->create(['name' => 'Media Global']);
    $issue = Issue::factory()->create(['name' => 'Isu Global']);
    $folder = LensaFolder::factory()->create(['title' => 'Folder Global', 'year' => 2026, 'month' => 5]);
    $category = LensaCategory::factory()->create();
    LensaDocument::factory()->create([
        'lensa_folder_id' => $folder->id,
        'lensa_category_id' => $category->id,
        'name' => 'Dokumentasi Global',
    ]);

    $this->actingAs($admin)
        ->get(route('search.index', ['q' => 'Global']))
        ->assertOk()
        ->assertSee(e(route('search.index', ['q' => 'Global', 'type' => 'media'])), false)
        ->assertSee(e(route('search.index', ['q' => 'Global', 'type' => 'issue'])), false)
        ->assertSee(e(route('search.index', ['q' => 'Global', 'type' => 'lensa_folder'])), false)
        ->assertSee(e(route('search.index', ['q' => 'Global', 'type' => 'lensa_document'])), false)
        ->assertSee('Lihat semua hasil media');
});

it('paginates media results twenty per page', function () {
    $admin = User::factory()->create();

    foreach (range(1, 25) as $index) {
        Media::factory()->create(['name' => sprintf('Media Global %02d', $index)]);
    }

    $firstPage = $this->actingAs($admin)
        ->get(route('search.index', ['q' => 'Media Global', 'type' => 'media']))
        ->assertOk()
        ->assertSee('Media Global 01')
        ->assertSee('Media Global 20')
        ->assertDontSee('Media Global 21')
        ->assertSee('Semua hasil');

    expect(substr_count($firstPage->getContent(), 'Lihat berita dari media ini'))->toBe(20);

    $secondPage = $this->actingAs($admin)
        ->get(route('search.index', ['q' => 'Media Global', 'type' => 'media', 'page' => 2]))
        ->assertOk()
        ->assertSee('Media Global 25')
        ->assertDontSee('Media Global 01');

    expect(substr_count($secondPage->getContent(), 'Lihat berita dari media ini'))->toBe(5);
});

it('restricts the account result page to superusers', function () {
    $target = User::factory()->create([
        'name' => 'Akun Global',
        'username' => 'akun.global',
        'email' => 'akun.global@lentera.test',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('search.index', ['q' => 'Global', 'type' => 'user']))
        ->assertForbidden()
        ->assertSee('Akses ditolak');

    $this->actingAs(User::factory()->superuser()->create())
        ->get(route('search.index', ['q' => 'Global', 'type' => 'user']))
        ->assertOk()
        ->assertSee('Akun Global')
        ->assertSee('akun.global@lentera.test')
        ->assertSee(route('users.edit', $target), false);
});

it('rejects an unknown result type', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('search.index', ['q' => 'Global', 'type' => 'ngawur']))
        ->assertNotFound()
        ->assertSee('Halaman tidak ditemukan');
});

it('redirects to the search page when the term is empty but a type is given', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('search.index', ['type' => 'media']))
        ->assertRedirect(route('search.index'));
});

it('shows an empty state when a result type has no match', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('search.index', ['q' => 'tidak-ada-hasil-xyz', 'type' => 'media']))
        ->assertOk()
        ->assertSee('Tidak ada hasil')
        ->assertSee('Semua hasil');
});
