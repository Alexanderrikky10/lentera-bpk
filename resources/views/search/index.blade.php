<x-layouts.app
    title="Pencarian"
    :subtitle="$q !== '' ? 'Hasil untuk “'.$q.'”' : 'Cari di seluruh arsip dan dokumentasi'"
>
    @if ($q === '')
        <x-card>
            <x-empty-state
                title="Mulai pencarian"
                description="Ketik kata kunci pada kolom pencarian di atas untuk mencari berita, kategori, media, isu, dokumentasi Lensa, dan akun."
            />
        </x-card>
    @elseif ($results === null || $results['total'] === 0)
        <x-card>
            <x-empty-state
                title="Tidak ada hasil"
                :description="'Tidak ditemukan data yang cocok dengan “'.$q.'”. Coba kata kunci lain.'"
            />
        </x-card>
    @else
        <p class="mb-4 text-[12.5px] text-muted-soft">
            Ditemukan <span class="font-semibold text-ink">{{ number_format($results['total'], 0, ',', '.') }}</span>
            hasil untuk “<span class="font-semibold text-ink">{{ $q }}</span>”.
        </p>

        <div class="space-y-4">
            @foreach ($results['groups'] as $group)
                <x-card :title="$group['label']" :description="$group['total'].' hasil'">
                    <ul class="divide-y divide-line">
                        @foreach ($group['items'] as $item)
                            <li class="py-3 first:pt-0 last:pb-0">
                                @switch($group['key'])
                                    @case('news')
                                        <a href="{{ route('news.show', $item) }}" class="font-semibold text-ink hover:text-brand">
                                            {{ $item->title }}
                                        </a>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">
                                            {{ $item->published_at?->format('d/m/Y') }}
                                            · {{ $item->media?->name }}
                                            · {{ $item->category?->name }}
                                        </p>
                                        @break

                                    @case('category')
                                        <a href="{{ route('news.index', ['category_id' => $item->id]) }}" class="font-semibold text-ink hover:text-brand">
                                            {{ $item->name }}
                                        </a>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">Lihat berita dengan kategori ini</p>
                                        @break

                                    @case('media')
                                        <a href="{{ route('news.index', ['media_id' => $item->id]) }}" class="font-semibold text-ink hover:text-brand">
                                            {{ $item->name }}
                                        </a>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">Lihat berita dari media ini</p>
                                        @break

                                    @case('issue')
                                        <a href="{{ route('news.index', ['issue_id' => $item->id]) }}" class="font-semibold text-ink hover:text-brand">
                                            {{ $item->name }}
                                        </a>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">Lihat berita dengan isu ini</p>
                                        @break

                                    @case('lensa_folder')
                                        <a href="{{ route('lensa.folders.show', $item) }}" class="font-semibold text-ink hover:text-brand">
                                            {{ $item->title }}
                                        </a>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">
                                            {{ $item->periodLabel() }} · {{ $item->documents_count }} dokumentasi
                                        </p>
                                        @break

                                    @case('lensa_document')
                                        <a href="{{ route('lensa.documents.edit', $item) }}" class="font-semibold text-ink hover:text-brand">
                                            {{ $item->name }}
                                        </a>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">
                                            {{ $item->category?->name }} · {{ $item->folder?->title }}
                                            · {{ $item->activity_date?->format('d/m/Y') }}
                                        </p>
                                        @break

                                    @case('user')
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('users.edit', $item) }}" class="font-semibold text-ink hover:text-brand">
                                                {{ $item->name }}
                                            </a>
                                            <x-badge :tone="$item->isSuperuser() ? 'brand' : 'neutral'">{{ $item->role->label() }}</x-badge>
                                            <x-badge :tone="$item->is_active ? 'mint' : 'peach'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                                        </div>
                                        <p class="mt-1 text-[11.5px] text-muted-soft">{{ $item->username }} · {{ $item->email }}</p>
                                        @break
                                @endswitch
                            </li>
                        @endforeach
                    </ul>

                    @if ($group['view_all'])
                        <a href="{{ $group['view_all'] }}" class="mt-3 inline-flex text-[12.5px] font-medium text-brand hover:text-brand/80">
                            Lihat semua hasil {{ strtolower($group['label']) }} →
                        </a>
                    @endif
                </x-card>
            @endforeach
        </div>
    @endif
</x-layouts.app>
