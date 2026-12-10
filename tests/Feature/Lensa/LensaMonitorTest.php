<?php

use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('shows the lensa gallery to the public without write actions', function () {
    $admin = User::factory()->create(['name' => 'Admin Rahasia']);
    $folder = LensaFolder::factory()->create([
        'year' => 2026,
        'month' => 5,
        'title' => 'Rapat Koordinasi',
        'created_by' => $admin->id,
    ]);
    $category = LensaCategory::factory()->create(['name' => 'Rapat']);

    LensaDocument::factory()->create([
        'lensa_folder_id' => $folder->id,
        'lensa_category_id' => $category->id,
        'name' => 'Foto Rapat',
        'created_by' => $admin->id,
    ]);

    $this->get(route('pemantau.lensa.index', ['year' => 2026]))
        ->assertOk()
        ->assertSee('Lensa')
        ->assertSee('Mei')
        ->assertDontSee('Kategori Kegiatan')
        ->assertDontSee('Admin Rahasia');

    $this->get(route('pemantau.lensa.month', ['year' => 2026, 'month' => 5]))
        ->assertOk()
        ->assertSee('Rapat Koordinasi')
        ->assertDontSee('Buat Folder')
        ->assertDontSee('Admin Rahasia');

    $this->get(route('pemantau.lensa.folders.show', $folder))
        ->assertOk()
        ->assertSee('Foto Rapat')
        ->assertSee('Rapat')
        ->assertDontSee('Tambah Dokumentasi')
        ->assertDontSee('Ubah Folder')
        ->assertDontSee('Ubah')
        ->assertDontSee('Hapus')
        ->assertDontSee('Admin Rahasia');
});

it('shows an empty state for periods without folders', function () {
    $this->get(route('pemantau.lensa.month', ['year' => 2026, 'month' => 3]))
        ->assertOk()
        ->assertSee('Belum ada folder')
        ->assertSee('dipublikasikan');
});

it('adds the lensa menu to the monitor layout', function () {
    $this->get(route('pemantau.index'))
        ->assertOk()
        ->assertSee('Lensa')
        ->assertSee(route('pemantau.lensa.index'), false);
});

it('serves documentation files through the public monitor route', function () {
    Storage::fake('local');

    $document = LensaDocument::factory()->create([
        'file_path' => 'lensa/2026/5/1/uji.jpg',
        'mime_type' => 'image/jpeg',
    ]);

    Storage::disk('local')->put($document->file_path, 'fake-image-bytes');

    $this->get(route('pemantau.lensa.documents.file', $document))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');
});

it('returns not found for a missing public documentation file', function () {
    Storage::fake('local');

    $document = LensaDocument::factory()->create([
        'file_path' => 'lensa/2026/5/1/hilang.jpg',
        'mime_type' => 'image/jpeg',
    ]);

    $this->get(route('pemantau.lensa.documents.file', $document))
        ->assertNotFound();
});

it('keeps the admin file route behind authentication', function () {
    Storage::fake('local');

    $document = LensaDocument::factory()->create(['file_path' => 'lensa/2026/5/1/uji.jpg']);

    Storage::disk('local')->put($document->file_path, 'fake-image-bytes');

    $this->get(route('lensa.documents.file', $document))->assertRedirect('/login');
});
