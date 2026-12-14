@php
    $monitor = $monitor ?? false;
@endphp

<x-layouts.app
    :monitor="$monitor"
    :title="$monitor ? 'Arsip Pemberitaan' : 'Monitoring Berita'"
    :subtitle="$monitor
        ? 'Arsip pemberitaan publik BPK RI Perwakilan Provinsi Kalimantan Barat'
        : 'Arsip pemberitaan BPK RI Perwakilan Provinsi Kalimantan Barat'"
>
    @php
        $indexUrl = $monitor ? route('pemantau.news.index') : route('news.index');
        $showRoute = $monitor ? 'pemantau.news.show' : 'news.show';
    @endphp

    @unless ($monitor)
        <div class="mb-4 flex flex-wrap items-center justify-end gap-2">
            <a href="{{ route('news.trash') }}" class="btn-secondary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                Berita Terhapus
            </a>
            <a
                href="{{ route('news.export', request()->query()) }}"
                class="btn-secondary"
                title="Unduh arsip berita sebagai dokumen Word ukuran A4"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Unduh Word
            </a>
            <a href="{{ route('news.create') }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Berita
            </a>
        </div>
    @endunless

    <x-card class="mb-4">
        <form method="GET" action="{{ $indexUrl }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-6">
            <div class="xl:col-span-2">
                <label for="q" class="label">Cari</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Judul atau ringkasan" class="field">
            </div>

            <div>
                <label for="date_from" class="label">Dari tanggal</label>
                <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="field">
            </div>

            <div>
                <label for="date_to" class="label">Sampai tanggal</label>
                <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="field">
            </div>

            <div>
                <label for="media_id" class="label">Media</label>
                <select id="media_id" name="media_id" class="field">
                    <option value="">Semua media</option>
                    @foreach ($mediaList as $media)
                        <option value="{{ $media->id }}" @selected((string) ($filters['media_id'] ?? '') === (string) $media->id)>
                            {{ $media->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category_id" class="label">Kategori</label>
                <select id="category_id" name="category_id" class="field">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="issue_id" class="label">Isu</label>
                <select id="issue_id" name="issue_id" class="field">
                    <option value="">Semua isu</option>
                    @foreach ($issueList as $issue)
                        <option value="{{ $issue->id }}" @selected((string) ($filters['issue_id'] ?? '') === (string) $issue->id)>
                            {{ $issue->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2 md:col-span-2 xl:col-span-5">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ $indexUrl }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </x-card>

    <x-card>
        @if ($news->isEmpty())
            <x-empty-state
                title="Belum ada berita"
                :description="$monitor
                    ? 'Belum ada berita publik yang sesuai filter.'
                    : 'Tambahkan berita baru atau ubah filter pencarian.'"
            />
        @else
            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                <p class="text-[12px] text-muted-soft">
                    Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }} dari {{ $news->total() }} berita
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">Tanggal</th>
                            <th class="table-head px-4 pb-3">Judul</th>
                            <th class="table-head px-4 pb-3">Media</th>
                            <th class="table-head px-4 pb-3">Kategori</th>
                            <th class="table-head px-4 pb-3">Isu</th>
                            @unless ($monitor)
                                <th class="table-head px-4 pb-3 text-right">Aksi</th>
                            @endunless
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($news as $item)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell whitespace-nowrap text-muted">
                                    {{ $item->published_at->format('d/m/Y') }}
                                </td>
                                <td class="table-cell">
                                    <a href="{{ route($showRoute, $item) }}" class="font-semibold text-ink hover:text-brand">
                                        {{ \Illuminate\Support\Str::limit($item->title, 80) }}
                                    </a>
                                </td>
                                <td class="table-cell text-muted">{{ $item->media?->name }}</td>
                                <td class="table-cell">
                                    <x-badge tone="gold">{{ $item->category?->name }}</x-badge>
                                </td>
                                <td class="table-cell">
                                    @if ($item->issue)
                                        <x-badge>{{ $item->issue->name }}</x-badge>
                                    @else
                                        <span class="text-muted-soft">—</span>
                                    @endif
                                </td>
                                @unless ($monitor)
                                    <td class="table-cell">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('news.edit', $item) }}" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                                Ubah
                                            </a>
                                            <x-confirm-delete :action="route('news.destroy', $item)" />
                                        </div>
                                    </td>
                                @endunless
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
