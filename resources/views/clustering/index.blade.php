@php
    $monitor = $monitor ?? false;
    $run = $run ?? null;
    $newsRoute = $monitor ? 'pemantau.news.show' : 'news.show';
    $matchedClusters = collect();
    $unclustered = null;
    $totalNews = 0;

    if ($run) {
        $matchedClusters = $run->clusters
            ->reject(fn ($cluster) => $cluster->label === \App\Services\ClusteringService::UNCLUSTERED_LABEL)
            ->filter(fn ($cluster) => $cluster->news->isNotEmpty())
            ->sortByDesc(fn ($cluster) => $cluster->news->count())
            ->values();

        $unclustered = $run->clusters->firstWhere('label', \App\Services\ClusteringService::UNCLUSTERED_LABEL);

        $totalNews = $run->clusters
            ->flatMap(fn ($cluster) => $cluster->news->pluck('id'))
            ->unique()
            ->count();
    }
@endphp

<x-layouts.app
    :monitor="$monitor"
    :title="$monitor ? 'Clustering Pemberitaan' : 'Clustering'"
    :subtitle="$monitor
        ? 'Kelompok berita setopik dari hasil proses terakhir — hanya baca'
        : 'Pengelompokan berita setopik dengan TF-IDF, cosine similarity, dan average linkage'"
>
    @unless ($monitor)
        <x-card class="mb-4">
            <form method="POST" action="{{ route('clustering.run') }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-5">
                @csrf

                <div>
                    <label for="date_from" class="label">Dari tanggal</label>
                    <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] }}" class="field">
                </div>

                <div>
                    <label for="date_to" class="label">Sampai tanggal</label>
                    <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] }}" class="field">
                </div>

                <div>
                    <label for="threshold" class="label">Ambang similarity</label>
                    <input
                        id="threshold"
                        name="threshold"
                        type="number"
                        min="{{ \App\Services\ClusteringService::MIN_THRESHOLD }}"
                        max="{{ \App\Services\ClusteringService::MAX_THRESHOLD }}"
                        step="0.01"
                        value="{{ number_format($threshold, 2, '.', '') }}"
                        class="field"
                    >
                </div>

                <div class="flex items-end gap-2 md:col-span-2">
                    <button type="submit" class="btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" />
                        </svg>
                        Jalankan Clustering
                    </button>
                    <a href="{{ route('clustering.index') }}" class="btn-secondary">Tahun berjalan</a>
                </div>
            </form>

            @if ($errors->any())
                <p class="mt-3 text-[12px] text-accent">{{ $errors->first() }}</p>
            @endif

            <p class="mt-3 text-[12px] leading-relaxed text-muted-soft">
                Maksimal {{ \App\Services\ClusteringService::MAX_NEWS }} berita terbaru pada periode diproses.
                Ambang default {{ number_format(\App\Services\ClusteringService::DEFAULT_THRESHOLD, 2, ',', '') }}
                (rentang {{ number_format(\App\Services\ClusteringService::MIN_THRESHOLD, 2, ',', '') }}–{{ number_format(\App\Services\ClusteringService::MAX_THRESHOLD, 2, ',', '') }});
                makin tinggi ambang, cluster makin ketat.
            </p>
        </x-card>
    @endunless

    @if (! $run)
        <x-card>
            <x-empty-state
                title="Belum ada hasil clustering"
                :description="$monitor
                    ? 'Hasil akan tampil setelah admin menjalankan proses clustering.'
                    : 'Pilih periode dan ambang similarity, lalu jalankan clustering.'"
            />
        </x-card>
    @else
        <x-card class="mb-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.22em] text-brand/70">Hasil terakhir</p>
                    <h2 class="mt-1 text-lg font-bold tracking-tight text-ink">
                        {{ $run->date_from?->translatedFormat('d M Y') }} – {{ $run->date_to?->translatedFormat('d M Y') }}
                    </h2>
                    <p class="mt-1 text-[12.5px] text-muted">
                        Ambang similarity <span class="font-semibold text-ink">{{ number_format((float) $run->threshold, 2, ',', '') }}</span>
                        · {{ number_format($totalNews, 0, ',', '.') }} berita
                        · {{ $matchedClusters->count() }} cluster
                    </p>

                    @unless ($monitor)
                        <p class="mt-1 text-[11.5px] text-muted-soft">
                            Dijalankan oleh {{ $run->creator?->name ?? '—' }} pada {{ $run->created_at?->translatedFormat('d M Y H:i') }}
                        </p>
                    @endunless
                </div>

                <div class="flex flex-wrap gap-2">
                    <x-badge tone="brand">{{ $matchedClusters->count() }} cluster</x-badge>

                    @if ($unclustered && $unclustered->news->isNotEmpty())
                        <x-badge tone="gold">{{ $unclustered->news->count() }} tidak terkelompok</x-badge>
                    @endif
                </div>
            </div>
        </x-card>


        @if ($totalNews === 0)
            <x-card>
                <x-empty-state
                    title="Belum ada berita pada periode ini"
                    description="Tidak ada berita yang diproses pada rentang tanggal tersebut."
                />
            </x-card>
        @else
            @if ($matchedClusters->isEmpty())
                <div class="mb-4 flex items-start gap-2 rounded-xl border border-gold/40 bg-gold/15 px-3.5 py-2.5 text-[12px] leading-relaxed text-[#7a5a00]">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <p>Tidak ada pasangan berita yang memenuhi ambang similarity ini. Semua berita masuk kelompok “Tidak terkelompok”.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                    @foreach ($matchedClusters as $cluster)
                        <x-card>
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.2em] text-muted-soft">Cluster {{ $loop->iteration }}</p>
                                    <h3 class="mt-0.5 text-[15px] font-bold text-ink">{{ $cluster->label }}</h3>
                                </div>
                                <x-badge tone="brand">{{ $cluster->news->count() }} berita</x-badge>
                            </div>

                            <ul class="mt-3 divide-y divide-line">
                                @foreach ($cluster->news as $item)
                                    <li class="py-2.5">
                                        <a href="{{ route($newsRoute, $item) }}" class="text-[13.5px] font-semibold text-ink hover:text-brand">
                                            {{ \Illuminate\Support\Str::limit($item->title, 92) }}
                                        </a>
                                        <p class="mt-0.5 text-[11.5px] text-muted-soft">
                                            {{ $item->media?->name }} · {{ $item->published_at?->format('d/m/Y') }}
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                        </x-card>
                    @endforeach
                </div>
            @endif

            @if ($unclustered && $unclustered->news->isNotEmpty())
                <x-card class="mt-4" title="Tidak terkelompok" description="Berita tanpa pasangan pada ambang similarity ini">
                    <ul class="divide-y divide-line">
                        @foreach ($unclustered->news as $item)
                            <li class="py-2.5">
                                <a href="{{ route($newsRoute, $item) }}" class="text-[13.5px] font-semibold text-ink hover:text-brand">
                                    {{ \Illuminate\Support\Str::limit($item->title, 110) }}
                                </a>
                                <p class="mt-0.5 text-[11.5px] text-muted-soft">
                                    {{ $item->media?->name }} · {{ $item->category?->name }} · {{ $item->published_at?->format('d/m/Y') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endif
        @endif
    @endif
</x-layouts.app>
