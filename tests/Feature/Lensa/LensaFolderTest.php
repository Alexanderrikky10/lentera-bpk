<?php

use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\User;

it('requires authentication for every lensa page', function (string $method, string $uri) {
    $this->{$method}($uri)->assertRedirect('/login');
})->with([
    'index' => ['get', '/lensa'],
    'bulan' => ['get', '/lensa/2026/5'],
    'buat folder' => ['get', '/lensa/2026/5/folders/create'],
    'simpan folder' => ['post', '/lensa/2026/5/folders'],
    'tambah kategori' => ['post', '/lensa/categories'],
]);

it('opens the lensa area for admins and superusers', function () {
    foreach ([User::factory()->create(), User::factory()->superuser()->create()] as $user) {
        $this->actingAs($user)
            ->get('/lensa')
            ->assertOk()
            ->assertSee('Lensa')
            ->assertSee('Januari')
            ->assertSee('Desember');
    }
});

it('shows the lensa menu in the sidebar for admins and superusers', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertSee('Lensa');

    $this->actingAs(User::factory()->superuser()->create())
        ->get('/dashboard')
        ->assertSee('Lensa');
});

it('shows twelve months with folder and document totals for the selected year', function () {
    $admin = User::factory()->create();

    LensaFolder::factory()->create(['year' => 2026, 'month' => 3]);
    $march = LensaFolder::factory()->create(['year' => 2026, 'month' => 3]);
    LensaDocument::factory()->count(3)->create(['lensa_folder_id' => $march->id]);
    LensaFolder::factory()->create(['year' => 2025, 'month' => 12]);

    $response = $this->actingAs($admin)
        ->get('/lensa?year=2026')
        ->assertOk()
        ->assertSee('2026')
        ->assertSee('Maret');

    $months = collect($response->viewData('months'));

    expect($response->viewData('year'))->toBe(2026)
        ->and($months)->toHaveCount(12)
        ->and($months->firstWhere('month', 3)['folders'])->toBe(2)
        ->and($months->firstWhere('month', 3)['documents'])->toBe(3)
        ->and($months->firstWhere('month', 12)['folders'])->toBe(0)
        ->and($response->viewData('years'))->toContain(2025, 2026);
});

it('defaults to the current year and rejects an invalid year', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->get('/lensa')->assertOk();
    expect($response->viewData('year'))->toBe((int) now()->year);

    $this->actingAs($admin)->get('/lensa?year=1999')->assertSessionHasErrors('year');
});

it('lists only folders from the selected month and rejects invalid periods', function () {
    $admin = User::factory()->create();
    LensaFolder::factory()->create(['year' => 2026, 'month' => 5, 'title' => 'Folder Mei']);
    LensaFolder::factory()->create(['year' => 2026, 'month' => 6, 'title' => 'Folder Juni']);

    $this->actingAs($admin)
        ->get('/lensa/2026/5')
        ->assertOk()
        ->assertSee('Folder Mei')
        ->assertDontSee('Folder Juni')
        ->assertSee('Buat Folder');

    $this->actingAs($admin)->get('/lensa/2026/13')->assertNotFound();
    $this->actingAs($admin)->get('/lensa/1999/1')->assertNotFound();
});

it('creates updates and deletes an empty folder', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/lensa/2026/5/folders', [
            'title' => '  Rapat   Koordinasi  ',
            'description' => 'Deskripsi folder.',
        ])
        ->assertRedirect();

    $folder = LensaFolder::query()->firstOrFail();

    expect($folder->title)->toBe('Rapat Koordinasi')
        ->and($folder->description)->toBe('Deskripsi folder.')
        ->and($folder->year)->toBe(2026)
        ->and($folder->month)->toBe(5)
        ->and($folder->created_by)->toBe($admin->id);

    $this->actingAs($admin)
        ->put(route('lensa.folders.update', $folder), [
            'title' => 'Rapat Koordinasi Baru',
            'description' => null,
        ])
        ->assertRedirect(route('lensa.folders.show', $folder));

    expect($folder->fresh()->title)->toBe('Rapat Koordinasi Baru')
        ->and($folder->fresh()->description)->toBeNull();

    $this->actingAs($admin)
        ->delete(route('lensa.folders.destroy', $folder))
        ->assertRedirect(route('lensa.month', ['year' => 2026, 'month' => 5]));

    expect(LensaFolder::find($folder->id))->toBeNull();
});

it('offers years from 2000 through the current year', function () {
    $admin = User::factory()->create();
    $currentYear = (int) now()->year;

    $response = $this->actingAs($admin)->get('/lensa')->assertOk();
    $years = $response->viewData('years');

    expect($years)->toContain(2000)
        ->and($years)->toContain($currentYear)
        ->and(min($years))->toBe(2000)
        ->and($years)->toBe(range($currentYear, 2000));
});

it('rejects a duplicate folder title in the same period', function () {
    $admin = User::factory()->create();
    LensaFolder::factory()->create(['year' => 2026, 'month' => 5, 'title' => 'Folder Sama']);

    $this->actingAs($admin)
        ->from('/lensa/2026/5/folders/create')
        ->post('/lensa/2026/5/folders', ['title' => 'Folder Sama'])
        ->assertRedirect('/lensa/2026/5/folders/create')
        ->assertSessionHasErrors('title');

    expect(LensaFolder::where('title', 'Folder Sama')->count())->toBe(1);
});

it('refuses to delete a folder that still contains documents', function () {
    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create(['year' => 2026, 'month' => 5]);
    LensaDocument::factory()->create(['lensa_folder_id' => $folder->id]);

    $this->actingAs($admin)
        ->from(route('lensa.folders.show', $folder))
        ->delete(route('lensa.folders.destroy', $folder))
        ->assertRedirect(route('lensa.folders.show', $folder))
        ->assertSessionHasErrors('folder');

    expect(session('errors')->first('folder'))->toContain('masih berisi')
        ->and(LensaFolder::find($folder->id))->not->toBeNull();
});

it('adds a category activity and preselects it in the form', function () {
    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();

    $this->actingAs($admin)
        ->from(route('lensa.folders.show', $folder))
        ->post(route('lensa.categories.store'), ['category_name' => '  Rapat   Koordinasi '])
        ->assertRedirect(route('lensa.folders.show', $folder))
        ->assertSessionHas('status')
        ->assertSessionHas('lensa_category_id');

    $category = LensaCategory::query()->firstOrFail();

    expect($category->name)->toBe('Rapat Koordinasi')
        ->and(session('lensa_category_id'))->toBe($category->id);
});

it('rejects duplicate activity categories', function () {
    $admin = User::factory()->create();
    LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);

    $this->actingAs($admin)
        ->post(route('lensa.categories.store'), ['category_name' => 'Rapat Koordinasi'])
        ->assertSessionHasErrors('category_name');

    expect(LensaCategory::count())->toBe(1);
});

it('validates a folder title and description', function (array $payload, string $field) {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/lensa/2026/5/folders', $payload)
        ->assertSessionHasErrors($field);
})->with([
    'judul kosong' => [['title' => ''], 'title'],
    'judul terlalu panjang' => [['title' => str_repeat('a', 151)], 'title'],
    'deskripsi terlalu panjang' => [['title' => 'Folder', 'description' => str_repeat('a', 2001)], 'description'],
]);
