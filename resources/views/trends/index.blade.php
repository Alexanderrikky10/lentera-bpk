@php
    $monitor = $monitor ?? false;
@endphp

<x-layouts.app
    :monitor="$monitor"
    :title="$monitor ? 'Trend Pemberitaan' : 'Trend Berita'"
    :subtitle="$monitor
        ? 'Jumlah berita per periode dan pembandingnya — hanya baca'
        : 'Jumlah berita per periode dan perbandingan dengan periode sebelumnya'"
>
    @php
        $format = fn (int $value) => number_format($value, 0, ',', '.');
        $signed = fn (float $value) => ($value > 0 ? '+' : '').number_format($value, 1, ',', '').'%';
        $granularityLabel = ['day' => 'Harian', 'week' => 'Mingguan', 'month' => 'Bulanan'];
        $query = request()->query();
        $trendRoute = $monitor ? 'pemantau.trend' : 'trends.index';
        $trendUrl = route($trendRoute);
    @endphp

    <x-card class="mb-4">
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <span class="text-[12px] font-semibold uppercase tracking-wide text-muted-soft">Granularitas</span>

            <div class="inline-flex rounded-xl border border-black/10 p-1">
                @foreach ($granularityLabel as $value => $label)
                    <a
                        href="{{ route($trendRoute, array_merge($query, ['granularity' => $value])) }}"
                        class="rounded-lg px-3 py-1.5 text-[12.5px] font-semibold {{ $granularity === $value ? 'bg-brand text-white' : 'text-muted hover:bg-black/[0.03]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <form method="GET" action="{{ $trendUrl }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-6">
            <input type="hidden" name="granularity" value="{{ $granularity }}">

            <div class="xl:col-span-2">
                <label for="date_from" class="label">Dari tanggal</label>
                <input id="date_from" name="date_from" type="date" value="{{ $from }}" class="field">
            </div>

            <div class="xl:col-span-2">
                <label for="date_to" class="label">Sampai tanggal</label>
                <input id="date_to" name="date_to" type="date" value="{{ $to }}" class="field">
            </div>

            <div>
                <label for="category_id" class="label">Kategori</label>
                <select id="category_id" name="category_id" class="field">
                    <option value="">Semua kategori</option>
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

            <div class="flex items-end gap-2 md:col-span-2 xl:col-span-6">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ $trendUrl }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        <p class="mt-3 text-[12px] text-muted-soft">
            Periode <span class="font-semibold text-ink">{{ \Illuminate\Support\Carbon::parse($trend['from'])->translatedFormat('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($trend['to'])->translatedFormat('d M Y') }}</span>
            · pembanding <span class="font-semibold text-ink">{{ \Illuminate\Support\Carbon::parse($trend['previous_from'])->translatedFormat('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($trend['previous_to'])->translatedFormat('d M Y') }}</span>
        </p>
    </x-card>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Berita Periode Ini" :value="$format($trend['current_total'])" tone="brand" :hint="$granularityLabel[$granularity]" />
        <x-stat-card label="Periode Sebelumnya" :value="$format($trend['previous_total'])" tone="gold" hint="sama panjang" />
        <x-stat-card
            label="Perubahan"
            :value="$change === null ? 'baru' : $signed((float) $change)"
            tone="mint"
            hint="dibanding periode sebelumnya"
        />
        <x-stat-card
            label="Puncak"
            :value="$peak === null ? '0' : $format($peak['total'])"
            tone="peach"
            :hint="$peak['label'] ?? 'belum ada data'"
        />
    </div>

    <x-card class="mt-4" title="Grafik Trend" description="Periode ini dibanding periode sebelumnya">
        <div class="mb-3 flex flex-wrap items-center gap-4 text-[12px] text-muted">
            <span class="flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-brand"></span>
                Periode ini ({{ $format($trend['current_total']) }} berita)
            </span>
            <span class="flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-gold"></span>
                Periode sebelumnya ({{ $format($trend['previous_total']) }} berita)
            </span>
        </div>

        <div class="relative h-64">
            <canvas id="trend-chart"></canvas>
        </div>

        @if ($trend['current_total'] === 0 && $trend['previous_total'] === 0)
            <p class="mt-2 text-[12px] text-muted-soft">
                Kedua periode belum memiliki berita — grafik ditampilkan dengan nilai 0.
            </p>
        @endif
    </x-card>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var canvas = document.getElementById('trend-chart');

            if (!canvas || !window.Chart) {
                return;
            }

            new window.Chart(canvas, {
                type: 'line',
                data: {
                    labels: @json($trend['labels']),
                    datasets: [
                        {
                            label: 'Periode ini',
                            data: @json($trend['current']),
                            borderColor: '#004AAD',
                            backgroundColor: 'rgba(0, 74, 173, 0.12)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            borderWidth: 2
                        },
                        {
                            label: 'Periode sebelumnya',
                            data: @json($trend['previous']),
                            borderColor: '#FDB715',
                            backgroundColor: 'rgba(253, 183, 21, 0.12)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            borderWidth: 2,
                            borderDash: [6, 4]
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>

    <x-card class="mt-4" title="Rincian per {{ $granularityLabel[$granularity] }}" description="Jumlah berita tiap periode dan pembandingnya">
        <div class="overflow-x-auto">
            <table class="w-full text-[13.5px]">
                <thead>
                    <tr class="border-b border-line">
                        <th class="table-head px-4 pb-3">Periode</th>
                        <th class="table-head px-4 pb-3 text-right">Jumlah</th>
                        <th class="table-head px-4 pb-3 text-right">Sebelumnya</th>
                        <th class="table-head px-4 pb-3 text-right">Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($trend['labels'] as $index => $label)
                        @php
                            $value = (int) $trend['current'][$index];
                            $before = (int) $trend['previous'][$index];
                        @endphp

                        <tr class="hover:bg-black/[0.015]">
                            <td class="table-cell font-medium text-ink">{{ $label }}</td>
                            <td class="table-cell text-right text-ink">{{ $format($value) }}</td>
                            <td class="table-cell text-right text-muted">{{ $format($before) }}</td>
                            <td class="table-cell text-right">
                                @if ($before === 0 && $value > 0)
                                    <x-badge tone="gold">baru</x-badge>
                                @elseif ($before === 0)
                                    <span class="text-muted-soft">—</span>
                                @else
                                    <span class="font-medium {{ $value >= $before ? 'text-[#2f8f5b]' : 'text-accent' }}">
                                        {{ $signed(round(($value - $before) / $before * 100, 1)) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-line">
                        <td class="table-cell text-[12px] font-semibold uppercase tracking-wide text-muted-soft">Total</td>
                        <td class="table-cell text-right font-bold text-ink">{{ $format($trend['current_total']) }}</td>
                        <td class="table-cell text-right font-semibold text-muted">{{ $format($trend['previous_total']) }}</td>
                        <td class="table-cell text-right">
                            @if ($change === null)
                                <x-badge tone="gold">baru</x-badge>
                            @else
                                <span class="font-semibold {{ $change >= 0 ? 'text-[#2f8f5b]' : 'text-accent' }}">{{ $signed((float) $change) }}</span>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>

    <x-card class="mt-4" title="5 Isu dengan Kenaikan Terbesar" description="Periode ini dibanding periode sebelumnya">
        @if ($issueGrowth->isEmpty())
            <x-empty-state
                title="Belum ada isu pada periode ini"
                description="Tambahkan isu/kasus terkait pada berita agar peringkat kenaikan tampil."
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">Isu</th>
                            <th class="table-head px-4 pb-3 text-right">Periode ini</th>
                            <th class="table-head px-4 pb-3 text-right">Sebelumnya</th>
                            <th class="table-head px-4 pb-3 text-right">Kenaikan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($issueGrowth as $row)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell font-medium text-ink">{{ $row->name }}</td>
                                <td class="table-cell text-right text-ink">{{ $format((int) $row->total) }}</td>
                                <td class="table-cell text-right text-muted">{{ $format((int) $row->previous) }}</td>
                                <td class="table-cell text-right">
                                    <span class="inline-flex items-center gap-2">
                                        @if ($row->percentage === null)
                                            <x-badge tone="gold">baru</x-badge>
                                            <span class="text-[11.5px] text-muted-soft">(+{{ $format((int) $row->delta) }})</span>
                                        @else
                                            <span class="font-medium {{ $row->delta >= 0 ? 'text-[#2f8f5b]' : 'text-accent' }}">
                                                {{ $signed((float) $row->percentage) }}
                                            </span>
                                            <span class="text-[11.5px] text-muted-soft">
                                                ({{ $row->delta > 0 ? '+' : '' }}{{ $format((int) $row->delta) }})
                                            </span>
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-layouts.app>
