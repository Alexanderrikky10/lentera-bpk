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

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[12.5px] font-medium text-accent">
            Ada isian yang belum sesuai. Periksa kembali pesan pada kolom bertanda
            <span aria-hidden="true">*</span> di bawah ini.
        </div>
    @endif

    <p class="rounded-xl border border-brand/15 bg-brand/[0.04] px-4 py-3 text-[12.5px] text-muted">
        Kolom bertanda <span class="font-semibold text-accent" aria-hidden="true">*</span> wajib diisi.
        Ikuti keterangan di bawah setiap kolom, lalu tekan
        <span class="font-semibold text-ink">{{ $submitLabel }}</span>.
    </p>

    <div>
        <label for="title" class="label">
            Judul folder <span class="text-accent" aria-hidden="true">*</span>
        </label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="150"
            required
            autofocus
            value="{{ old('title', $folder?->title) }}"
            placeholder="Contoh: Pemeriksaan Laporan Keuangan Tahun 2026"
            aria-describedby="title-hint"
            class="field"
        >
        <p id="title-hint" class="mt-1 text-[11.5px] text-muted-soft">
            Wajib diisi. Tulis judul folder sesuai kegiatan, maksimal 150 karakter, dan tidak sama dengan folder lain pada bulan ini.
        </p>
        @error('title')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="label">
            Deskripsi folder <span class="font-normal text-muted-soft">(opsional)</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="2000"
            placeholder="Ringkasan isi dokumentasi folder ini…"
            aria-describedby="description-hint"
            class="field"
        >{{ old('description', $folder?->description) }}</textarea>
        <p id="description-hint" class="mt-1 text-[11.5px] text-muted-soft">
            Tidak wajib diisi. Ringkasan isi dokumentasi folder ini, maksimal 2000 karakter.
        </p>
        @error('description')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ $cancelUrl }}" class="btn-secondary">Batal</a>
    </div>
</form>
