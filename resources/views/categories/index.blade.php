<x-layouts.app title="Kategori Berita" subtitle="Kategori dipakai sebagai pilihan pada form Monitoring Berita">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <form method="GET" action="{{ route('categories.index') }}" class="flex items-center gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari kategori…" class="field mt-0 w-56">
            <button type="submit" class="btn-secondary">Cari</button>
        </form>

        <a href="{{ route('categories.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Kategori
        </a>
    </div>

    @if ($errors->has('category'))
        <div class="mb-4 rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[13px] font-medium text-accent">
            {{ $errors->first('category') }}
        </div>
    @endif

    <x-card>
        @if ($categories->isEmpty())
            <x-empty-state
                title="Belum ada kategori"
                description="Tambahkan kategori agar bisa dipilih saat menambah berita."
            />
        @else
            <p class="mb-2 text-[12px] text-muted-soft">
                Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
            </p>

            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">Nama Kategori</th>
                            <th class="table-head px-4 pb-3">Dipakai</th>
                            <th class="table-head px-4 pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell">
                                    <span class="font-semibold text-ink">{{ $category->name }}</span>
                                </td>
                                <td class="table-cell">
                                    <x-badge :tone="$category->news_count > 0 ? 'brand' : 'neutral'">
                                        {{ $category->news_count }} berita
                                    </x-badge>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('categories.edit', $category) }}" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                            Ubah
                                        </a>
                                        <x-confirm-delete
                                            :action="route('categories.destroy', $category)"
                                            title="Hapus kategori ini?"
                                            message="Kategori hanya bisa dihapus bila belum dipakai berita."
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
</x-layouts.app>
