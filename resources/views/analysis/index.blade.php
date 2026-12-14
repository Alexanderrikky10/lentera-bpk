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
        $percent = fn (float $value) => number_format($value, 1, ',', '').'%';
        $issueChartColors = ['#004AAD', '#FDB715', '#7FA6D9', '#FFD873', '#2F8F5B', '#E06542', '#9BB7D4', '#C9CDD4', '#F2A65A', '#A6B8A2'];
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
            <x-card title="Peringkat Isu" description="Distribusi berita per isu pada periode ini">
                @if ($issueStats->isEmpty())
                    <x-empty-state
                        title="Belum ada isu"
                        description="Berita pada periode ini belum memiliki isu/kasus terkait."
                    />
                @else
                    <div class="relative mx-auto h-40 w-40">
                        <canvas id="issue-chart"></canvas>
                    </div>

                    <ol class="mt-4 space-y-1">
                        @foreach ($issueStats as $index => $row)
                            <li>
                                <a
                                    href="{{ route($newsIndexRoute, array_merge($linkParams, ['issue_id' => $row->group_id])) }}"
                                    class="flex items-center justify-between gap-3 rounded-lg px-2 py-1.5 text-[13px] hover:bg-black/[0.03]"
                                >
                                    <span class="flex min-w-0 items-center gap-2">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $issueChartColors[$index] ?? '#C9CDD4' }}"></span>
                                        <span class="truncate font-medium text-ink">{{ $row->name }}</span>
                                    </span>
                                    <span class="shrink-0 text-muted-soft">
                                        {{ $format((int) $row->total) }} · {{ $percent($row->percentage) }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </x-card>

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var canvas = document.getElementById('issue-chart');

            if (!canvas || !window.Chart) {
                return;
            }

            new window.Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: @json($issueStats->pluck('name')),
                    datasets: [{
                        data: @json($issueStats->pluck('total')),
                        backgroundColor: @json($issueChartColors),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</x-layouts.app>
