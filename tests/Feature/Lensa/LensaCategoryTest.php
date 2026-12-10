<?php

use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\User;

it('redirects guests from the category management page', function () {
    $this->get(route('lensa.categories.index'))->assertRedirect('/login');
});

it('lists categories with usage counts for admin and superuser', function () {
    $admin = User::factory()->create();
    $superuser = User::factory()->superuser()->create();
    $used = LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);
    LensaCategory::factory()->create(['name' => 'Sosialisasi']);
    LensaDocument::factory()->count(2)->create(['lensa_category_id' => $used->id]);

    $this->actingAs($admin)
        ->get(route('lensa.categories.index'))
        ->assertOk()
        ->assertSee('Kategori Kegiatan')
        ->assertSee('Rapat Koordinasi')
        ->assertSee('Sosialisasi')
        ->assertSee('2 dokumentasi')
        ->assertSee('0 dokumentasi');

    $this->actingAs($superuser)
        ->get(route('lensa.categories.index'))
        ->assertOk();
});

it('filters categories by name', function () {
    $admin = User::factory()->create();
    LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);
    LensaCategory::factory()->create(['name' => 'Sosialisasi']);

    $this->actingAs($admin)
        ->get(route('lensa.categories.index', ['q' => 'Rapat']))
        ->assertOk()
        ->assertSee('Rapat Koordinasi')
        ->assertDontSee('Sosialisasi');
});

it('renames a category and normalizes spaces', function () {
    $admin = User::factory()->create();
    $category = LensaCategory::factory()->create(['name' => 'Rapat']);

    $this->actingAs($admin)
        ->put(route('lensa.categories.update', $category), ['category_name' => '  Rapat   Koordinasi '])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($category->fresh()->name)->toBe('Rapat Koordinasi');
});

it('keeps its own name when renaming and rejects duplicates', function () {
    $admin = User::factory()->create();
    $category = LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);
    $other = LensaCategory::factory()->create(['name' => 'Sosialisasi']);

    $this->actingAs($admin)
        ->put(route('lensa.categories.update', $category), ['category_name' => 'Rapat Koordinasi'])
        ->assertSessionHasNoErrors();

    $this->actingAs($admin)
        ->put(route('lensa.categories.update', $category), ['category_name' => 'Sosialisasi'])
        ->assertSessionHasErrors('category_name');

    expect($category->fresh()->name)->toBe('Rapat Koordinasi')
        ->and($other->fresh()->name)->toBe('Sosialisasi');
});

it('deletes an unused category', function () {
    $admin = User::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)
        ->delete(route('lensa.categories.destroy', $category))
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(LensaCategory::find($category->id))->toBeNull();
});

it('refuses to delete a category that is still used', function () {
    $admin = User::factory()->create();
    $category = LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);
    LensaDocument::factory()->create(['lensa_category_id' => $category->id]);

    $this->actingAs($admin)
        ->delete(route('lensa.categories.destroy', $category))
        ->assertSessionHasErrors('category');

    expect(LensaCategory::find($category->id))->not->toBeNull();
});

it('creates a category through an ajax request without reloading', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->postJson(route('lensa.categories.store'), ['category_name' => '  Rapat   Koordinasi '])
        ->assertCreated()
        ->assertJsonPath('name', 'Rapat Koordinasi')
        ->assertJsonStructure(['id', 'name', 'message']);

    expect(LensaCategory::query()->where('name', 'Rapat Koordinasi')->exists())->toBeTrue();
});

it('returns a json validation error when the category already exists', function () {
    $admin = User::factory()->create();
    LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);

    $this->actingAs($admin)
        ->postJson(route('lensa.categories.store'), ['category_name' => 'Rapat Koordinasi'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('category_name');
});
