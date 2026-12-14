@php
    $monitor = $monitor ?? false;
@endphp

<x-layouts.app
    :monitor="$monitor"
    :title="$monitor ? 'Pemantauan Pemberitaan' : 'Dashboard'"
    :subtitle="$monitor
        ? 'Ringkasan pemberitaan untuk publik — hanya baca, tanpa ubah data'
        : 'Ringkasan pemberitaan BPK RI Perwakilan Provinsi Kalimantan Barat'"
>
    @php
        $activeFilters = collect($filters)->except('q')->filter()->count();
        $format = fn (int $value) => number_format($value, 0, ',', '.');
        $percent = fn (float $value) => number_format($value, 1, ',', '').'%';
        $chartColors = ['#004AAD', '#FDB715', '#7FA6D9', '#FFD873', '#2F8F5B', '#C9CDD4'];
        $dashboardUrl = $monitor ? route('pemantau.index') : route('dashboard');
        $newsShowRoute = $monitor ? 'pemantau.news.show' : 'news.show';

        // Admin/Superuser melihat Top 5 Kategori; halaman pemantau publik tetap Top 5 Isu.
        $featuredRanking = $monitor
            ? [
                'title' => 'Top 5 Isu',
                'description' => 'Isu paling banyak diberitakan',
                'rows' => $issueStats,
                'emptyTitle' => 'Belum ada isu',
                'emptyDescription' => 'Isu terisi saat berita ditambahkan dengan isu/kasus terkait.',
            ]
            : [
                'title' => 'Top 5 Kategori',
                'description' => 'Kategori paling banyak diberitakan',
                'rows' => $categoryStats->take(5),
                'emptyTitle' => 'Belum ada kategori',
                'emptyDescription' => 'Kategori terisi saat berita ditambahkan.',
            ];
    @endphp

    <x-card class="mb-4">
        <form method="GET" action="{{ $dashboardUrl }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-6">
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

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ $dashboardUrl }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        @if ($activeFilters > 0)
            <p class="mt-3 flex items-center gap-2 text-[12px] text-muted-soft">
                <x-badge tone="gold">{{ $activeFilters }} filter aktif</x-badge>
                Angka di bawah mengikuti filter yang dipilih.
            </p>
        @endif
    </x-card>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Berita" :value="$format($summary['total'])" tone="brand" hint="sesuai filter">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Berita Bulan Ini" :value="$format($summary['this_month'])" tone="gold" :hint="now()->translatedFormat('F Y')">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Jumlah Media" :value="$format($summary['media'])" tone="mint" hint="media unik">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Jumlah Isu" :value="$format($summary['issues'])" tone="peach" hint="isu unik">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <x-card class="xl:col-span-2" title="Tren 12 Bulan" description="Jumlah berita per bulan sesuai filter">
            @if ($summary['total'] === 0)
                <x-empty-state
                    title="Belum ada data berita"
                    description="Grafik tampil setelah berita ditambahkan atau filter diubah."
                />
            @else
                <div class="relative h-64">
                    <canvas id="trend-chart"></canvas>
                </div>
            @endif
        </x-card>

        <x-card title="Grafik Kategori Berita" description="Distribusi berita per kategori">
            @if ($categoryStats->isEmpty())
                <x-empty-state
                    title="Belum ada data kategori"
                    description="Distribusi kategori tampil setelah berita ditambahkan."
                />
            @else
                <div class="relative mx-auto h-40 w-40">
                    <canvas id="category-chart"></canvas>
                </div>

                <ul class="mt-4 space-y-2.5">
                    @foreach ($categoryStats as $index => $row)
                        <li class="flex items-center justify-between gap-3 text-[13px]">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $chartColors[$index] ?? '#C9CDD4' }}"></span>
                                <span class="truncate font-medium text-ink">{{ $row->name }}</span>
                            </span>
                            <span class="shrink-0 text-muted-soft">
                                {{ $format((int) $row->total) }} · {{ $percent($row->percentage) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.Chart) {
                return;
            }

            var trendCanvas = document.getElementById('trend-chart');

            if (trendCanvas) {
                new window.Chart(trendCanvas, {
                    type: 'line',
                    data: {
                        labels: @json($monthly['labels']),
                        datasets: [{
                            label: 'Jumlah berita',
                            data: @json($monthly['totals']),
                            borderColor: '#004AAD',
                            backgroundColor: 'rgba(0, 74, 173, 0.12)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            var categoryCanvas = document.getElementById('category-chart');

            if (categoryCanvas) {
                new window.Chart(categoryCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($categoryStats->pluck('name')),
                        datasets: [{
                            data: @json($categoryStats->pluck('total')),
                            backgroundColor: @json($chartColors),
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
            }
        });
    </script>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-2">
        <x-card :title="$featuredRanking['title']" :description="$featuredRanking['description']">
            @if ($featuredRanking['rows']->isEmpty())
                <x-empty-state
                    :title="$featuredRanking['emptyTitle']"
                    :description="$featuredRanking['emptyDescription']"
                />
            @else
                <ol class="space-y-3">
                    @foreach ($featuredRanking['rows'] as $index => $row)
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-black/[0.04] text-[11px] font-bold text-muted">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-semibold text-ink">{{ $row->name }}</p>
                                <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-black/[0.05]">
                                    <div class="h-full rounded-full bg-brand" style="width: {{ max(4, $row->percentage) }}%"></div>
                                </div>
                            </div>
                            <span class="shrink-0 text-[12px] text-muted-soft">
                                {{ $format((int) $row->total) }} · {{ $percent($row->percentage) }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </x-card>

        <x-card title="Top 5 Media" description="Media paling banyak memberitakan">
            @if ($mediaStats->isEmpty())
                <x-empty-state
                    title="Belum ada media"
                    description="Media terisi otomatis saat berita ditambahkan."
                />
            @else
                <ol class="space-y-3">
                    @foreach ($mediaStats as $index => $row)
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-black/[0.04] text-[11px] font-bold text-muted">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-semibold text-ink">{{ $row->name }}</p>
                                <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-black/[0.05]">
                                    <div class="h-full rounded-full bg-gold" style="width: {{ max(4, $row->percentage) }}%"></div>
                                </div>
                            </div>
                            <span class="shrink-0 text-[12px] text-muted-soft">
                                {{ $format((int) $row->total) }} · {{ $percent($row->percentage) }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </x-card>
    </div>

    <x-card class="mt-4" title="10 Berita Terbaru" description="Sesuai filter aktif">
        @if ($latest->isEmpty())
            <x-empty-state
                title="Belum ada berita"
                :description="$monitor
                    ? 'Belum ada berita publik yang dapat ditampilkan.'
                    : 'Tambahkan berita pada menu Monitoring Berita.'"
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">Tanggal</th>
                            <th class="table-head px-4 pb-3">Judul</th>
                            <th class="table-head px-4 pb-3">Media</th>
                            <th class="table-head px-4 pb-3">Kategori</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($latest as $item)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell whitespace-nowrap text-muted">
                                    {{ $item->published_at->format('d/m/Y') }}
                                </td>
                                <td class="table-cell">
                                    <a href="{{ route($newsShowRoute, $item) }}" class="font-semibold text-ink hover:text-brand">
                                        {{ \Illuminate\Support\Str::limit($item->title, 90) }}
                                    </a>
                                </td>
                                <td class="table-cell text-muted">{{ $item->media?->name }}</td>
                                <td class="table-cell">
                                    <x-badge tone="gold">{{ $item->category?->name }}</x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-layouts.app>
