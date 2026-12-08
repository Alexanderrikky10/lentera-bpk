@props(['action', 'method' => 'POST', 'category' => null, 'submitLabel' => 'Simpan'])

<form method="POST" action="{{ $action }}" class="max-w-lg space-y-4">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="label">Nama kategori</label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            required
            autofocus
            value="{{ old('name', $category?->name) }}"
            placeholder="Contoh: Pemeriksaan Keuangan"
            class="field"
        >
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
