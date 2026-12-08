@props([
    'action',
    'method' => 'POST',
    'news' => null,
    'categories' => [],
    'mediaSuggestions' => [],
    'issueSuggestions' => [],
    'submitLabel' => 'Simpan',
])

@php
    $inputClass = 'field';
    $labelClass = 'label';
    $errorClass = 'mt-1 text-[12px] text-accent';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="title" class="{{ $labelClass }}">Judul berita</label>
            <input
                id="title"
                name="title"
                type="text"
                maxlength="255"
                required
                value="{{ old('title', $news?->title) }}"
                class="{{ $inputClass }}"
            >
            @error('title')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="media_name" class="{{ $labelClass }}">Nama media</label>
            <input
                id="media_name"
                name="media_name"
                type="text"
                maxlength="100"
                required
                autocomplete="off"
                list="media-suggestions"
                value="{{ old('media_name', $news?->media?->name) }}"
                class="{{ $inputClass }}"
            >
            <datalist id="media-suggestions">
                @foreach ($mediaSuggestions as $name)
                    <option value="{{ $name }}"></option>
                @endforeach
            </datalist>
            @error('media_name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="published_at" class="{{ $labelClass }}">Tanggal publikasi</label>
            <input
                id="published_at"
                name="published_at"
                type="date"
                required
                value="{{ old('published_at', $news?->published_at?->format('Y-m-d')) }}"
                class="{{ $inputClass }}"
            >
            @error('published_at')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="url" class="{{ $labelClass }}">URL berita</label>
            <input
                id="url"
                name="url"
                type="url"
                maxlength="2048"
                required
                placeholder="https://contoh.co.id/berita"
                value="{{ old('url', $news?->url) }}"
                class="{{ $inputClass }}"
            >
            @error('url')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="{{ $labelClass }}">Kategori berita</label>
            <select id="category_id" name="category_id" required class="{{ $inputClass }}">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $news?->category_id) === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="issue_name" class="{{ $labelClass }}">
                Isu/kasus terkait <span class="font-normal text-muted-soft">(opsional)</span>
            </label>
            <input
                id="issue_name"
                name="issue_name"
                type="text"
                maxlength="150"
                autocomplete="off"
                list="issue-suggestions"
                value="{{ old('issue_name', $news?->issue?->name) }}"
                class="{{ $inputClass }}"
            >
            <datalist id="issue-suggestions">
                @foreach ($issueSuggestions as $name)
                    <option value="{{ $name }}"></option>
                @endforeach
            </datalist>
            @error('issue_name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="summary" class="{{ $labelClass }}">Ringkasan berita</label>
            <textarea id="summary" name="summary" rows="6" maxlength="5000" required class="{{ $inputClass }}">{{ old('summary', $news?->summary) }}</textarea>
            @error('summary')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-2">
        <button type="submit" class="btn-primary">
            {{ $submitLabel }}
        </button>
        <a
            href="{{ $news ? route('news.show', $news) : route('news.index') }}"
            class="btn-secondary"
        >
            Batal
        </a>
    </div>
</form>
