@props([
    'action',
    'method' => 'POST',
    'folder',
    'document' => null,
    'categories',
    'submitLabel' => 'Simpan Dokumentasi',
    'open' => false,
    'showTrigger' => true,
])

@php
    $isEdit = $document !== null;
    $hasFormErrors = $errors->hasAny(['name', 'lensa_category_id', 'activity_date', 'description', 'file', 'category_name']);
    $initialOpen = $open || $hasFormErrors ? 'true' : 'false';
    $selectedCategory = old('lensa_category_id', session('lensa_category_id', $document?->lensa_category_id));
@endphp

<div
    x-data="{
        open: {{ $initialOpen }},
        categoryOpen: {{ $errors->has('category_name') ? 'true' : 'false' }},
        categoryName: '{{ old('category_name') }}',
        categoryError: null,
        categorySaving: false,
        storeUrl: '{{ route('lensa.categories.store') }}',
        token: '{{ csrf_token() }}',
        preview: null,
        previewType: null,
        chooseFile(event) {
            const file = event.target.files[0] ?? null;
            if (this.preview) URL.revokeObjectURL(this.preview);
            this.preview = file ? URL.createObjectURL(file) : null;
            this.previewType = file ? (file.type.startsWith('video/') ? 'video' : 'image') : null;
        },
        async addCategory() {
            this.categorySaving = true;
            this.categoryError = null;

            try {
                const response = await fetch(this.storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.token,
                    },
                    body: JSON.stringify({ category_name: this.categoryName }),
                });

                const data = await response.json().catch(() => ({}));

                if (! response.ok) {
                    this.categoryError = (data.errors && data.errors.category_name && data.errors.category_name[0])
                        || data.message
                        || 'Kategori gagal disimpan. Coba lagi.';
                    return;
                }

                const select = this.$refs.categorySelect;
                select.add(new Option(data.name, data.id, true, true));
                select.value = String(data.id);
                this.categoryName = '';
                this.categoryOpen = false;
            } catch (error) {
                this.categoryError = 'Kategori gagal disimpan. Periksa koneksi lalu coba lagi.';
            } finally {
                this.categorySaving = false;
            }
        }
    }"
>
    @if ($showTrigger)
        <button type="button" x-on:click="open = ! open" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Dokumentasi
        </button>
    @endif

    <div x-show="open" class="{{ $showTrigger ? 'mt-4' : '' }}">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="max-w-2xl space-y-4">
            @csrf

            @if ($method !== 'POST')
                @method($method)
            @endif

            @if ($errors->hasAny(['name', 'lensa_category_id', 'activity_date', 'description', 'file']))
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
                <label for="name" class="label">
                    Nama kegiatan <span class="text-accent" aria-hidden="true">*</span>
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="200"
                    required
                    value="{{ old('name', $document?->name) }}"
                    placeholder="Contoh: Rapat Koordinasi Pemeriksaan"
                    aria-describedby="name-hint"
                    class="field"
                >
                <p id="name-hint" class="mt-1 text-[11.5px] text-muted-soft">
                    Wajib diisi. Tulis nama kegiatan sesuai dokumentasi, maksimal 200 karakter.
                </p>
                @error('name')
                    <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="lensa_category_id" class="label">
                        Kategori kegiatan <span class="text-accent" aria-hidden="true">*</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <select id="lensa_category_id" name="lensa_category_id" x-ref="categorySelect" class="field mt-1" required aria-describedby="lensa-category-id-hint">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <button
                            type="button"
                            x-on:click="categoryOpen = true; categoryError = null"
                            class="mt-1 shrink-0 rounded-xl border border-black/10 px-3 py-2.5 text-[12px] font-medium text-brand hover:bg-brand/[0.04]"
                        >
                            Tambah
                        </button>
                    </div>
                    <p id="lensa-category-id-hint" class="mt-1 text-[11.5px] text-muted-soft">
                        Wajib dipilih. Pilih kategori kegiatan; klik tombol Tambah bila kategori belum tersedia.
                    </p>
                    @if (count($categories) === 0)
                        <p class="mt-1 text-[11.5px] text-accent">
                            Belum ada kategori. Klik tombol Tambah untuk membuat kategori baru.
                        </p>
                    @endif
                    @error('lensa_category_id')
                        <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="activity_date" class="label">
                        Tanggal kegiatan <span class="text-accent" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="activity_date"
                        name="activity_date"
                        type="date"
                        required
                        max="{{ now()->toDateString() }}"
                        aria-describedby="activity-date-hint"
                        value="{{ old('activity_date', $document?->activity_date?->format('Y-m-d') ?? now()->toDateString()) }}"
                        class="field"
                    >
                    <p id="activity-date-hint" class="mt-1 text-[11.5px] text-muted-soft">
                        Wajib diisi. Pilih tanggal kegiatan, tidak boleh melebihi hari ini.
                    </p>
                    @error('activity_date')
                        <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="label">
                    Deskripsi <span class="font-normal text-muted-soft">(opsional)</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="5000"
                    placeholder="Keterangan singkat dokumentasi…"
                    aria-describedby="description-hint"
                    class="field"
                >{{ old('description', $document?->description) }}</textarea>
                <p id="description-hint" class="mt-1 text-[11.5px] text-muted-soft">
                    Tidak wajib diisi. Keterangan singkat dokumentasi, maksimal 5000 karakter.
                </p>
                @error('description')
                    <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="file" class="label">
                    Berkas dokumentasi @unless ($isEdit)<span class="text-accent" aria-hidden="true">*</span>@endunless
                    @if ($isEdit)
                        <span class="font-normal text-muted-soft">(kosongkan bila tidak diganti)</span>
                    @endif
                </label>
                <input
                    id="file"
                    name="file"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,video/mp4,video/webm"
                    @required(! $isEdit)
                    x-on:change="chooseFile($event)"
                    aria-describedby="file-hint"
                    class="mt-1 block w-full rounded-xl border border-black/10 bg-white px-3.5 py-2.5 text-sm text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-brand/10 file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-brand"
                >
                <p id="file-hint" class="mt-1 text-[11.5px] text-muted-soft">
                    @if ($isEdit)
                        Kosongkan bila tidak diganti. Foto JPG/PNG/WebP maks 10 MB, atau video MP4/WebM maks 50 MB.
                    @else
                        Wajib dipilih. Foto JPG/PNG/WebP maks 10 MB, atau video MP4/WebM maks 50 MB.
                    @endif
                </p>
                @error('file')
                    <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                @enderror

                <div x-show="preview" x-cloak class="mt-3 overflow-hidden rounded-xl border border-line">
                    <img x-show="previewType === 'image'" :src="preview" alt="Pratinjau foto" class="max-h-64 w-full object-contain">
                    <video x-show="previewType === 'video'" :src="preview" controls class="max-h-64 w-full bg-black"></video>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary">{{ $submitLabel }}</button>

                @if ($showTrigger)
                    <button type="button" x-on:click="open = false" class="btn-secondary">Batal</button>
                @else
                    <a href="{{ route('lensa.folders.show', $folder) }}" class="btn-secondary">Batal</a>
                @endif
            </div>
        </form>
    </div>

    <div x-show="categoryOpen" x-cloak class="fixed inset-0 z-40 flex items-center justify-center bg-ink/40 px-4">
        <div class="w-full max-w-sm rounded-2xl border border-line bg-white p-5">
            <h3 class="text-[14.5px] font-semibold text-ink">Tambah kategori kegiatan</h3>
            <p class="mt-1 text-[12.5px] text-muted">
                Kategori baru langsung ditambahkan dan dipilih pada form, tanpa memuat ulang halaman.
            </p>

            <form
                method="POST"
                action="{{ route('lensa.categories.store') }}"
                x-on:submit.prevent="addCategory"
                class="mt-4 space-y-3"
            >
                @csrf

                <div>
                    <label for="category_name" class="label">
                        Nama kategori <span class="text-accent" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="category_name"
                        name="category_name"
                        type="text"
                        maxlength="100"
                        required
                        x-model="categoryName"
                        placeholder="Contoh: Rapat Koordinasi"
                        aria-describedby="category-name-hint"
                        class="field"
                    >
                    <p id="category-name-hint" class="mt-1 text-[11.5px] text-muted-soft">
                        Wajib diisi. Tulis nama kategori baru, maksimal 100 karakter.
                    </p>
                    @error('category_name')
                        <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                    <p x-show="categoryError" x-cloak x-text="categoryError" class="mt-1 text-[12px] text-accent"></p>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" x-on:click="categoryOpen = false" class="btn-secondary">Batal</button>
                    <button
                        type="submit"
                        class="btn-primary disabled:cursor-not-allowed disabled:opacity-60"
                        x-bind:disabled="categorySaving"
                        x-text="categorySaving ? 'Menyimpan…' : 'Simpan Kategori'"
                    >
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
