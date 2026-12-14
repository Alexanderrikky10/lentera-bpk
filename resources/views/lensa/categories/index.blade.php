<x-layouts.app title="Kategori Kegiatan" subtitle="Kelola kategori dokumentasi Lensa">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <form method="GET" action="{{ route('lensa.categories.index') }}" class="flex items-center gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari kategori…" class="field mt-0 w-64">
            <button type="submit" class="btn-secondary">Cari</button>
        </form>

        <a href="{{ route('lensa.index') }}" class="btn-secondary">Kembali ke Lensa</a>
    </div>

    @if ($errors->hasAny(['category', 'category_name']))
        <div class="mb-4 rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[13px] font-medium text-accent">
            {{ $errors->first('category') ?: $errors->first('category_name') }}
        </div>
    @endif

    <x-card>
        @if ($categories->isEmpty())
            <x-empty-state
                title="Belum ada kategori yang cocok"
                description="Tambahkan kategori dari form dokumentasi, atau ubah kata pencarian Anda."
            />
        @else
            <p class="mb-2 text-[12px] text-muted-soft">
                Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
            </p>

            <p class="mb-3 rounded-xl border border-brand/15 bg-brand/[0.04] px-4 py-3 text-[12.5px] text-muted">
                Kolom nama kategori bertanda <span class="font-semibold text-accent" aria-hidden="true">*</span> wajib diisi,
                maksimal 100 karakter. Tekan <span class="font-semibold text-ink">Simpan</span> untuk memperbarui nama kategori.
            </p>

            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">
                                Nama kategori <span class="text-accent" aria-hidden="true">*</span>
                            </th>
                            <th class="table-head px-4 pb-3">Dipakai</th>
                            <th class="table-head px-4 pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell">
                                    <form
                                        method="POST"
                                        action="{{ route('lensa.categories.update', $category) }}"
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="text"
                                            name="category_name"
                                            value="{{ $category->name }}"
                                            maxlength="100"
                                            required
                                            aria-label="Nama kategori {{ $category->name }}"
                                            title="Wajib diisi, maksimal 100 karakter"
                                            class="field mt-0 w-64"
                                        >
                                        <button type="submit" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="table-cell">
                                    <x-badge :tone="$category->documents_count > 0 ? 'gold' : 'neutral'">
                                        {{ $category->documents_count }} dokumentasi
                                    </x-badge>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center justify-end">
                                        <x-confirm-delete
                                            :action="route('lensa.categories.destroy', $category)"
                                            title="Hapus kategori ini?"
                                            message="Kategori hanya bisa dihapus bila tidak dipakai dokumentasi."
                                        />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        @endif
    </x-card>

    <p class="mt-4 text-[12px] text-muted-soft">
        Kategori baru juga bisa ditambahkan langsung dari form dokumentasi tanpa memuat ulang halaman.
    </p>
</x-layouts.app>
