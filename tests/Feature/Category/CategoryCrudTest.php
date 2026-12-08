<?php

use App\Models\Category;
use App\Models\News;
use App\Models\User;

it('lists categories with the number of news using them', function () {
    $admin = User::factory()->create();

    $used = Category::factory()->create(['name' => 'Pemeriksaan Keuangan']);
    Category::factory()->create(['name' => 'Kelembagaan']);
    News::factory()->count(2)->create(['category_id' => $used->id]);

    $this->actingAs($admin)
        ->get('/categories')
        ->assertOk()
        ->assertSee('Pemeriksaan Keuangan')
        ->assertSee('Kelembagaan')
        ->assertSee('2 berita');
});

it('lets an admin create a category with trimmed spacing', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/categories', ['name' => '  Pemeriksaan   Kinerja  '])
        ->assertRedirect(route('categories.index'));

    expect(Category::where('name', 'Pemeriksaan Kinerja')->exists())->toBeTrue();
});

it('rejects a duplicate category name', function () {
    $admin = User::factory()->create();
    Category::factory()->create(['name' => 'PDTT']);

    $this->actingAs($admin)
        ->from('/categories/create')
        ->post('/categories', ['name' => 'PDTT'])
        ->assertRedirect('/categories/create')
        ->assertSessionHasErrors('name');

    expect(Category::where('name', 'PDTT')->count())->toBe(1);
});

it('validates the category name', function (array $payload, string $field) {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post('/categories', $payload)
        ->assertSessionHasErrors($field);
})->with([
    'nama kosong' => [['name' => ''], 'name'],
    'nama terlalu panjang' => [['name' => str_repeat('a', 101)], 'name'],
]);

it('lets an admin rename a category', function () {
    $admin = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Lainnya']);

    $this->actingAs($admin)
        ->put(route('categories.update', $category), ['name' => 'Lain-lain'])
        ->assertRedirect(route('categories.index'));

    expect($category->fresh()->name)->toBe('Lain-lain');
});

it('deletes a category that is not used by any news', function () {
    $admin = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)
        ->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));

    expect(Category::find($category->id))->toBeNull();
});

it('refuses to delete a category that is still used', function () {
    $admin = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Pemeriksaan Keuangan']);
    News::factory()->create(['category_id' => $category->id]);

    $this->actingAs($admin)
        ->from('/categories')
        ->delete(route('categories.destroy', $category))
        ->assertRedirect('/categories')
        ->assertSessionHasErrors('category');

    expect(session('errors')->first('category'))->toContain('masih dipakai')
        ->and(Category::find($category->id))->not->toBeNull();
});

it('lets both roles reach the category page', function () {
    $this->actingAs(User::factory()->create())->get('/categories')->assertOk();
    $this->actingAs(User::factory()->superuser()->create())->get('/categories')->assertOk();
});

it('shows the category menu in the sidebar for every admin', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Kategori');
});

it('requires authentication for category pages', function () {
    $this->get('/categories')->assertRedirect('/login');
    $this->post('/categories', ['name' => 'Uji'])->assertRedirect('/login');
});
