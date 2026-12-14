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
    $hintClass = 'mt-1 text-[11.5px] text-muted-soft';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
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

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="title" class="{{ $labelClass }}">
                Judul berita <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <input
                id="title"
                name="title"
                type="text"
                maxlength="255"
                required
                placeholder="Contoh: BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa"
                aria-describedby="title-hint"
                value="{{ old('title', $news?->title) }}"
                class="{{ $inputClass }}"
            >
            <p id="title-hint" class="{{ $hintClass }}">
                Wajib diisi. Tulis judul sesuai berita aslinya, maksimal 255 karakter.
            </p>
            @error('title')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="media_name" class="{{ $labelClass }}">
                Nama media <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <input
                id="media_name"
                name="media_name"
                type="text"
                maxlength="100"
                required
                autocomplete="off"
                list="media-suggestions"
                placeholder="Contoh: Pontianak Post"
                aria-describedby="media-name-hint"
                value="{{ old('media_name', $news?->media?->name) }}"
                class="{{ $inputClass }}"
            >
            <datalist id="media-suggestions">
                @foreach ($mediaSuggestions as $name)
                    <option value="{{ $name }}"></option>
                @endforeach
            </datalist>
            <p id="media-name-hint" class="{{ $hintClass }}">
                Wajib diisi. Mulai mengetik untuk memilih media yang sudah ada, atau tulis nama media baru, maksimal 100 karakter.
            </p>
            @error('media_name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="published_at" class="{{ $labelClass }}">
                Tanggal publikasi <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <input
                id="published_at"
                name="published_at"
                type="date"
                required
                max="{{ now()->toDateString() }}"
                aria-describedby="published-at-hint"
                value="{{ old('published_at', $news?->published_at?->format('Y-m-d')) }}"
                class="{{ $inputClass }}"
            >
            <p id="published-at-hint" class="{{ $hintClass }}">
                Wajib diisi. Pilih tanggal berita diterbitkan, tidak boleh melebihi hari ini.
            </p>
            @error('published_at')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="url" class="{{ $labelClass }}">
                URL berita <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <input
                id="url"
                name="url"
                type="url"
                maxlength="2048"
                required
                placeholder="https://contoh.co.id/berita"
                aria-describedby="url-hint"
                value="{{ old('url', $news?->url) }}"
                class="{{ $inputClass }}"
            >
            <p id="url-hint" class="{{ $hintClass }}">
                Wajib diisi. Tempel tautan lengkap berita yang diawali
                <span class="font-medium text-muted">https://</span> atau
                <span class="font-medium text-muted">http://</span>, maksimal 2048 karakter.
                URL yang sudah ada di arsip tidak bisa disimpan dua kali.
            </p>
            @error('url')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="{{ $labelClass }}">
                Kategori berita <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <select
                id="category_id"
                name="category_id"
                required
                aria-describedby="category-id-hint"
                class="{{ $inputClass }}"
            >
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $news?->category_id) === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <p id="category-id-hint" class="{{ $hintClass }}">
                Wajib dipilih. Pilih satu kategori yang paling sesuai dengan isi berita.
            </p>
            @if (count($categories) === 0)
                <p class="mt-1 text-[11.5px] text-accent">
                    Belum ada kategori. Tambahkan kategori dulu lewat menu Kategori sebelum menyimpan berita.
                </p>
            @endif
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
                placeholder="Contoh: Dana Desa"
                aria-describedby="issue-name-hint"
                value="{{ old('issue_name', $news?->issue?->name) }}"
                class="{{ $inputClass }}"
            >
            <datalist id="issue-suggestions">
                @foreach ($issueSuggestions as $name)
                    <option value="{{ $name }}"></option>
                @endforeach
            </datalist>
            <p id="issue-name-hint" class="{{ $hintClass }}">
                Tidak wajib diisi. Mulai mengetik untuk memilih isu yang sudah ada, atau tulis isu/kasus baru, maksimal 150 karakter.
            </p>
            @error('issue_name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="summary" class="{{ $labelClass }}">
                Ringkasan berita <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <textarea
                id="summary"
                name="summary"
                rows="6"
                maxlength="5000"
                required
                placeholder="Tulis ringkasan isi berita di sini…"
                aria-describedby="summary-hint"
                class="{{ $inputClass }}"
            >{{ old('summary', $news?->summary) }}</textarea>
            <p id="summary-hint" class="{{ $hintClass }}">
                Wajib diisi. Ringkas inti berita dalam beberapa kalimat, maksimal 5000 karakter.
            </p>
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
