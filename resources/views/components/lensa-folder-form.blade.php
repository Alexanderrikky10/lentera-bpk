@props(['action', 'method' => 'POST', 'folder' => null, 'year' => null, 'month' => null, 'monthLabel' => null, 'submitLabel' => 'Simpan Folder'])

@php
    $isEdit = $folder !== null;
    $cancelUrl = $isEdit
        ? route('lensa.folders.show', $folder)
        : route('lensa.month', ['year' => $year, 'month' => $month]);
@endphp

<form method="POST" action="{{ $action }}" class="max-w-xl space-y-4">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="title" class="label">Judul folder</label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="150"
            required
            autofocus
            value="{{ old('title', $folder?->title) }}"
            placeholder="Contoh: Pemeriksaan Laporan Keuangan Tahun 2026"
            class="field"
        >
        @error('title')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="label">Deskripsi folder</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="2000"
            placeholder="Ringkasan isi dokumentasi folder ini…"
            class="field"
        >{{ old('description', $folder?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ $cancelUrl }}" class="btn-secondary">Batal</a>
    </div>
</form>
