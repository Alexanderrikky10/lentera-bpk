<?php

use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Payload dokumentasi tanpa berkas.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function lensaDocumentPayload(LensaCategory $category, array $overrides = []): array
{
    return array_merge([
        'name' => 'Rapat Koordinasi Pemeriksaan',
        'lensa_category_id' => $category->id,
        'activity_date' => now()->toDateString(),
        'description' => 'Dokumentasi rapat koordinasi.',
    ], $overrides);
}

it('uploads a photo documentation with its private file', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create(['year' => 2026, 'month' => 5]);
    $category = LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);

    $this->actingAs($admin)
        ->post(
            route('lensa.documents.store', $folder),
            lensaDocumentPayload($category, ['file' => lensaImage()]),
        )
        ->assertRedirect(route('lensa.folders.show', $folder))
        ->assertSessionHas('status');

    $document = LensaDocument::query()->firstOrFail();

    expect($document->name)->toBe('Rapat Koordinasi Pemeriksaan')
        ->and($document->media_type)->toBe('image')
        ->and($document->mime_type)->toBe('image/jpeg')
        ->and($document->file_name)->toBe('kegiatan.jpg')
        ->and($document->file_size)->toBeGreaterThan(0)
        ->and($document->created_by)->toBe($admin->id)
        ->and($document->file_path)->toStartWith('lensa/2026/5/'.$folder->id.'/');

    Storage::disk('local')->assertExists($document->file_path);

    $this->actingAs($admin)
        ->get(route('lensa.documents.file', $document))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');
});

it('accepts an mp4 video upload', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)
        ->post(
            route('lensa.documents.store', $folder),
            lensaDocumentPayload($category, ['file' => lensaVideo()]),
        )
        ->assertRedirect(route('lensa.folders.show', $folder));

    $document = LensaDocument::query()->firstOrFail();

    expect($document->media_type)->toBe('video')
        ->and($document->mime_type)->toBe('video/mp4')
        ->and($document->file_path)->toEndWith('.mp4');

    Storage::disk('local')->assertExists($document->file_path);
});

it('serves private files only to authenticated users', function () {
    Storage::fake('local');

    $document = LensaDocument::factory()->create();
    Storage::disk('local')->put($document->file_path, 'isi berkas');

    $this->get(route('lensa.documents.file', $document))->assertRedirect('/login');

    $this->actingAs(User::factory()->create())
        ->get(route('lensa.documents.file', $document))
        ->assertOk();
});

it('returns 404 when the file is missing from storage', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $document = LensaDocument::factory()->create();

    $this->actingAs($admin)
        ->get(route('lensa.documents.file', $document))
        ->assertNotFound();
});

it('validates the documentation form fields', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();

    $this->actingAs($admin)
        ->post(route('lensa.documents.store', $folder), [])
        ->assertSessionHasErrors(['name', 'lensa_category_id', 'activity_date', 'file']);

    expect(LensaDocument::count())->toBe(0);
});

it('rejects a disallowed file type', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)
        ->post(route('lensa.documents.store', $folder), lensaDocumentPayload($category, [
            'file' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))
        ->assertSessionHasErrors('file');

    expect(LensaDocument::count())->toBe(0);
});

it('rejects a photo larger than 10 MB', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)
        ->post(route('lensa.documents.store', $folder), lensaDocumentPayload($category, [
            'file' => lensaImage('besar.jpg')->size(11000),
        ]))
        ->assertSessionHasErrors('file');

    expect(LensaDocument::count())->toBe(0);
});

it('rejects an invalid category and a future activity date', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)
        ->post(route('lensa.documents.store', $folder), lensaDocumentPayload($category, [
            'lensa_category_id' => 999999,
            'file' => lensaImage(),
        ]))
        ->assertSessionHasErrors('lensa_category_id');

    $this->actingAs($admin)
        ->post(route('lensa.documents.store', $folder), lensaDocumentPayload($category, [
            'activity_date' => now()->addDay()->toDateString(),
            'file' => lensaImage(),
        ]))
        ->assertSessionHasErrors('activity_date');

    expect(LensaDocument::count())->toBe(0);
});

it('updates documentation without replacing the existing file', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)->post(
        route('lensa.documents.store', $folder),
        lensaDocumentPayload($category, ['file' => lensaImage()]),
    )->assertRedirect();

    $document = LensaDocument::query()->firstOrFail();
    $oldPath = $document->file_path;

    $this->actingAs($admin)
        ->put(route('lensa.documents.update', $document), lensaDocumentPayload($category, [
            'name' => 'Nama Kegiatan Diperbarui',
            'description' => null,
        ]))
        ->assertRedirect(route('lensa.folders.show', $folder));

    $document->refresh();

    expect($document->name)->toBe('Nama Kegiatan Diperbarui')
        ->and($document->description)->toBeNull()
        ->and($document->file_path)->toBe($oldPath);

    Storage::disk('local')->assertExists($oldPath);
});

it('replaces the file when a new upload is provided', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)->post(
        route('lensa.documents.store', $folder),
        lensaDocumentPayload($category, ['file' => lensaImage()]),
    )->assertRedirect();

    $document = LensaDocument::query()->firstOrFail();
    $oldPath = $document->file_path;

    $this->actingAs($admin)
        ->put(route('lensa.documents.update', $document), lensaDocumentPayload($category, [
            'file' => lensaImage('foto-baru.jpg'),
        ]))
        ->assertRedirect(route('lensa.folders.show', $folder));

    $document->refresh();

    expect($document->file_path)->not->toBe($oldPath)
        ->and($document->file_name)->toBe('foto-baru.jpg');

    Storage::disk('local')->assertMissing($oldPath);
    Storage::disk('local')->assertExists($document->file_path);
});

it('deletes a documentation row together with its file', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)->post(
        route('lensa.documents.store', $folder),
        lensaDocumentPayload($category, ['file' => lensaImage()]),
    )->assertRedirect();

    $document = LensaDocument::query()->firstOrFail();
    $path = $document->file_path;

    $this->actingAs($admin)
        ->delete(route('lensa.documents.destroy', $document))
        ->assertRedirect(route('lensa.folders.show', $folder))
        ->assertSessionHas('status');

    expect(LensaDocument::find($document->id))->toBeNull();
    Storage::disk('local')->assertMissing($path);
});

it('shows documentation on the folder page with edit and delete actions', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create(['year' => 2026, 'month' => 5, 'title' => 'Folder Dokumentasi']);
    $category = LensaCategory::factory()->create(['name' => 'Rapat Koordinasi']);
    $document = LensaDocument::factory()->create([
        'lensa_folder_id' => $folder->id,
        'lensa_category_id' => $category->id,
        'name' => 'Dokumentasi Foto Rapat',
        'activity_date' => '2026-05-10',
    ]);
    Storage::disk('local')->put($document->file_path, 'isi');

    $this->actingAs($admin)
        ->get(route('lensa.folders.show', $folder))
        ->assertOk()
        ->assertSee('Folder Dokumentasi')
        ->assertSee('Dokumentasi Foto Rapat')
        ->assertSee('Rapat Koordinasi')
        ->assertSee('10/05/2026')
        ->assertSee('Tambah Dokumentasi')
        ->assertSee(route('lensa.documents.file', $document), false)
        ->assertSee(route('lensa.documents.edit', $document), false);
});

it('supports range requests for video seeking', function () {
    Storage::fake('local');

    $admin = User::factory()->create();
    $folder = LensaFolder::factory()->create();
    $category = LensaCategory::factory()->create();

    $this->actingAs($admin)->post(
        route('lensa.documents.store', $folder),
        lensaDocumentPayload($category, ['file' => lensaVideo()]),
    )->assertRedirect();

    $document = LensaDocument::query()->firstOrFail();

    $response = $this->actingAs($admin)
        ->withHeader('Range', 'bytes=0-3')
        ->get(route('lensa.documents.file', $document));

    $response->assertStatus(206);
    expect((string) $response->headers->get('Content-Range'))->toContain('bytes 0-3/');
});

it('requires authentication for documentation actions', function () {
    $document = LensaDocument::factory()->create();

    $this->post(route('lensa.documents.store', $document->folder))->assertRedirect('/login');
    $this->put(route('lensa.documents.update', $document))->assertRedirect('/login');
    $this->delete(route('lensa.documents.destroy', $document))->assertRedirect('/login');
});
