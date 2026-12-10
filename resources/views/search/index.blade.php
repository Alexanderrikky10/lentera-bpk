<x-layouts.app
    title="Pencarian"
    :subtitle="$type !== null
        ? 'Hasil '.strtolower($typeLabel).' untuk “'.$q.'”'
        : ($q !== '' ? 'Hasil untuk “'.$q.'”' : 'Cari di seluruh arsip dan dokumentasi')"
>
    @if ($type !== null)
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <p class="text-[12.5px] text-muted-soft">
                <span class="font-semibold text-ink">{{ number_format($items->total(), 0, ',', '.') }}</span>
                hasil {{ strtolower($typeLabel) }} untuk
                “<span class="font-semibold text-ink">{{ $q }}</span>”
            </p>

            <a href="{{ route('search.index', ['q' => $q]) }}" class="btn-secondary">← Semua hasil</a>
        </div>

        <x-card>
            @if ($items->isEmpty())
                <x-empty-state
                    title="Tidak ada hasil"
                    :description="'Tidak ditemukan '.strtolower($typeLabel).' yang cocok dengan “'.$q.'”.'"
                />
            @else
                <ul class="divide-y divide-line">
                    @foreach ($items as $item)
                        <li class="py-3 first:pt-0 last:pb-0">
                            <x-search-result-item :type="$type" :item="$item" />
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4">
                    {{ $items->links() }}
                </div>
            @endif
        </x-card>
    @elseif ($q === '')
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
                                <x-search-result-item :type="$group['key']" :item="$item" />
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
