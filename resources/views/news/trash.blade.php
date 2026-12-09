<x-layouts.app title="Berita Terhapus" subtitle="Pulihkan berita ke arsip atau hapus permanen (khusus Superuser)">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <form method="GET" action="{{ route('news.trash') }}" class="flex items-center gap-2">
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul atau ringkasan…" class="field mt-0 w-64">
            <button type="submit" class="btn-secondary">Cari</button>
        </form>

        <a href="{{ route('news.index') }}" class="btn-secondary">Kembali ke Arsip</a>
    </div>

    <x-card>
        @if ($news->isEmpty())
            <x-empty-state
                title="Tidak ada berita terhapus"
                description="Berita yang dihapus dari arsip akan muncul di sini untuk dipulihkan."
            />
        @else
            <p class="mb-2 text-[12px] text-muted-soft">
                Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }} dari {{ $news->total() }} berita terhapus
            </p>

            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">Judul</th>
                            <th class="table-head px-4 pb-3">Media</th>
                            <th class="table-head px-4 pb-3">Kategori</th>
                            <th class="table-head px-4 pb-3">Dihapus</th>
                            <th class="table-head px-4 pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($news as $item)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell">
                                    <p class="font-semibold text-ink">{{ \Illuminate\Support\Str::limit($item->title, 80) }}</p>
                                    <p class="text-[12px] text-muted-soft">Publikasi {{ $item->published_at?->format('d/m/Y') }}</p>
                                </td>
                                <td class="table-cell text-muted">{{ $item->media?->name }}</td>
                                <td class="table-cell">
                                    <x-badge tone="gold">{{ $item->category?->name }}</x-badge>
                                </td>
                                <td class="table-cell whitespace-nowrap text-muted">{{ $item->deleted_at?->format('d/m/Y H:i') }}</td>
                                <td class="table-cell">
                                    <div class="flex flex-wrap items-center justify-end gap-3">
                                        <form method="POST" action="{{ route('news.restore', $item) }}">
                                            @csrf
                                            <button type="submit" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                                Pulihkan
                                            </button>
                                        </form>

                                        @if (auth()->user()?->isSuperuser())
                                            <x-confirm-delete
                                                :action="route('news.force-destroy', $item)"
                                                label="Hapus permanen"
                                                title="Hapus permanen berita ini?"
                                                message="Berita akan hilang selamanya dan tidak bisa dipulihkan."
                                            />
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $news->links() }}
            </div>
        @endif
    </x-card>
</x-layouts.app>
