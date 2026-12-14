@props(['action', 'method' => 'POST', 'category' => null, 'submitLabel' => 'Simpan'])

<form method="POST" action="{{ $action }}" class="max-w-lg space-y-4">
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
        Ikuti keterangan di bawah kolom, lalu tekan
        <span class="font-semibold text-ink">{{ $submitLabel }}</span>.
    </p>

    <div>
        <label for="name" class="label">
            Nama kategori <span class="text-accent" aria-hidden="true">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            required
            autofocus
            value="{{ old('name', $category?->name) }}"
            placeholder="Contoh: Pemeriksaan Keuangan"
            aria-describedby="name-hint"
            class="field"
        >
        <p id="name-hint" class="mt-1 text-[11.5px] text-muted-soft">
            Wajib diisi. Tulis nama kategori yang jelas dan tidak sama dengan kategori lain, maksimal 100 karakter.
        </p>
        @error('name')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2">
        <button type="submit" class="btn-primary">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('categories.index') }}" class="btn-secondary">
            Batal
        </a>
    </div>
</form>
