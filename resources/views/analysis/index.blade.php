@php
    $monitor = $monitor ?? false;
@endphp

<x-layouts.app
    :monitor="$monitor"
    :title="$monitor ? 'Analisis Pemberitaan' : 'Analisis'"
    :subtitle="$monitor
        ? 'Isu, kategori, dan media yang paling banyak diberitakan — hanya baca'
        : 'Isu, kategori, dan media yang paling banyak diberitakan'"
>
    @php
        $format = fn (int $value) => number_format($value, 0, ',', '.');
        $periodFrom = \Illuminate\Support\Carbon::parse($filters['date_from'])->translatedFormat('d M Y');
        $periodTo = \Illuminate\Support\Carbon::parse($filters['date_to'])->translatedFormat('d M Y');
        $linkParams = ['date_from' => $filters['date_from'], 'date_to' => $filters['date_to']];
        $analysisUrl = $monitor ? route('pemantau.analysis') : route('analysis.index');
        $newsIndexRoute = $monitor ? 'pemantau.news.index' : 'news.index';
    @endphp

    <x-card class="mb-4">
        <form method="GET" action="{{ $analysisUrl }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div>
                <label for="date_from" class="label">Dari tanggal</label>
                <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] }}" class="field">
            </div>

            <div>
                <label for="date_to" class="label">Sampai tanggal</label>
                <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] }}" class="field">
            </div>

            <div class="flex items-end gap-2 xl:col-span-2">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ $analysisUrl }}" class="btn-secondary">Tahun berjalan</a>
            </div>
        </form>

        @if ($errors->any())
            <p class="mt-3 text-[12px] text-accent">{{ $errors->first() }}</p>
        @endif

        <p class="mt-3 text-[12px] text-muted-soft">
            Periode <span class="font-semibold text-ink">{{ $periodFrom }} – {{ $periodTo }}</span>
            · <span class="font-semibold text-ink">{{ $format($total) }}</span> berita
        </p>
    </x-card>

    @if ($total === 0)
        <x-card>
            <x-empty-state
                title="Belum ada berita pada periode ini"
                description="Ubah rentang tanggal, atau tambahkan berita pada menu Monitoring Berita."
            />
        </x-card>
    @else
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
            <x-ranking-list
                title="Peringkat Isu"
                :rows="$issueStats"
                param="issue_id"
                :extra="$linkParams"
                :route-name="$newsIndexRoute"
                empty-title="Belum ada isu"
                empty-description="Berita pada periode ini belum memiliki isu/kasus terkait."
            />

            <x-ranking-list
                title="Peringkat Kategori"
                :rows="$categoryStats"
                param="category_id"
                :extra="$linkParams"
                :route-name="$newsIndexRoute"
                empty-title="Belum ada kategori"
                empty-description="Kategori terisi saat berita ditambahkan."
            />

            <x-ranking-list
                title="Peringkat Media"
                :rows="$mediaStats"
                param="media_id"
                :extra="$linkParams"
                :route-name="$newsIndexRoute"
                empty-title="Belum ada media"
                empty-description="Media terisi otomatis saat berita ditambahkan."
            />
        </div>

        @if ($newsWithoutIssue > 0)
            <p class="mt-3 flex flex-wrap items-center gap-2 text-[12px] text-muted-soft">
                <x-badge tone="gold">{{ $format($newsWithoutIssue) }} berita</x-badge>
                tidak memiliki isu/kasus, sehingga tidak masuk peringkat isu (tetap dihitung pada kategori dan media).
            </p>
        @endif
    @endif
</x-layouts.app>
