<?php

namespace App\Services;

use App\Models\News;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class NewsStatsService
{
    /**
     * Total berita, berita bulan ini, jumlah media, dan jumlah isu sesuai filter.
     *
     * @param  array<string, mixed>  $filters
     * @return array{total: int, this_month: int, media: int, issues: int}
     */
    public function summary(array $filters = []): array
    {
        $base = $this->baseQuery($filters);

        return [
            'total' => (clone $base)->count(),
            'this_month' => (clone $base)
                ->whereBetween('news.published_at', [
                    now()->startOfMonth()->toDateString(),
                    now()->endOfMonth()->toDateString(),
                ])
                ->count(),
            'media' => (clone $base)->distinct()->count('news.media_id'),
            'issues' => (clone $base)->whereNotNull('news.issue_id')->distinct()->count('news.issue_id'),
        ];
    }

    /**
     * Jumlah berita per bulan untuk N bulan terakhir (termasuk bulan berjalan).
     *
     * Memakai substr() pada kolom DATE agar portabel di MySQL maupun SQLite.
     *
     * @param  array<string, mixed>  $filters
     * @return array{labels: array<int, string>, totals: array<int, int>}
     */
    public function monthlySeries(array $filters = [], int $months = 12): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $end = now()->endOfMonth();

        $rows = $this->baseQuery($filters)
            ->whereBetween('news.published_at', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('substr(news.published_at, 1, 7) as month_key, count(*) as total')
            ->groupByRaw('substr(news.published_at, 1, 7)')
            ->pluck('total', 'month_key');

        $labels = [];
        $totals = [];

        for ($index = 0; $index < $months; $index++) {
            $cursor = $start->copy()->addMonths($index);

            $labels[] = $cursor->translatedFormat('M Y');
            $totals[] = (int) ($rows[$cursor->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'totals' => $totals];
    }

    /**
     * Kategori paling banyak diberitakan.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, \stdClass>
     */
    public function topCategories(array $filters = [], int $limit = 6): Collection
    {
        return $this->topBy('categories', 'news.category_id', $filters, $limit);
    }

    /**
     * Isu paling banyak diberitakan.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, \stdClass>
     */
    public function topIssues(array $filters = [], int $limit = 5): Collection
    {
        return $this->topBy('issues', 'news.issue_id', $filters, $limit);
    }

    /**
     * Media paling banyak memberitakan.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, \stdClass>
     */
    public function topMedia(array $filters = [], int $limit = 5): Collection
    {
        return $this->topBy('media', 'news.media_id', $filters, $limit);
    }

    /**
     * Berita terbaru sesuai filter.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, News>
     */
    public function latestNews(array $filters = [], int $limit = 10): Collection
    {
        return $this->baseQuery($filters)
            ->with(['media', 'category'])
            ->orderByDesc('news.published_at')
            ->orderByDesc('news.id')
            ->limit($limit)
            ->get();
    }

    /**
     * Persentase bulat satu desimal dari keseluruhan.
     */
    public function percentage(int $part, int $whole): float
    {
        return $whole > 0 ? round($part / $whole * 100, 1) : 0.0;
    }

    /**
     * Query dasar: berita aktif + filter dashboard.
     *
     * whereNull('news.deleted_at') ditulis eksplisit karena query memakai join manual.
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<News>
     */
    protected function baseQuery(array $filters): Builder
    {
        return News::query()
            ->whereNull('news.deleted_at')
            ->when(filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('news.published_at', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('news.published_at', '<=', $filters['date_to']))
            ->when(filled($filters['media_id'] ?? null), fn (Builder $query) => $query->where('news.media_id', $filters['media_id']))
            ->when(filled($filters['category_id'] ?? null), fn (Builder $query) => $query->where('news.category_id', $filters['category_id']))
            ->when(filled($filters['issue_id'] ?? null), fn (Builder $query) => $query->where('news.issue_id', $filters['issue_id']));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, \stdClass>
     */
    protected function topBy(string $table, string $foreignKey, array $filters, int $limit): Collection
    {
        return $this->baseQuery($filters)
            ->join($table, $table.'.id', '=', $foreignKey)
            ->selectRaw($table.'.id as group_id, '.$table.'.name as name, count(*) as total')
            ->whereNotNull($foreignKey)
            ->groupBy($table.'.id', $table.'.name')
            ->orderByDesc('total')
            ->orderBy($table.'.name')
            ->limit($limit)
            ->get();
    }

    /**
     * Rangkaian tren berita: bucket periode terpilih + periode sebelumnya yang sama panjang.
     *
     * @param  array<string, mixed>  $filters  tanpa date_from/date_to (periode diatur parameter)
     * @return array{labels: array<int, string>, current: array<int, int>, previous: array<int, int>, from: string, to: string, previous_from: string, previous_to: string, current_total: int, previous_total: int}
     */
    public function trend(array $filters, string $granularity, string $from, string $to): array
    {
        $start = CarbonImmutable::parse($from)->startOfDay();
        $end = CarbonImmutable::parse($to)->startOfDay();
        $days = (int) $start->diffInDays($end) + 1;

        $previousEnd = $start->subDay();
        $previousStart = $previousEnd->subDays($days - 1);

        $current = $this->bucketize($this->dailyCounts($filters, $start, $end), $granularity, $start, $end);
        $previous = $this->bucketize($this->dailyCounts($filters, $previousStart, $previousEnd), $granularity, $previousStart, $previousEnd);

        $previousTotals = $previous['totals'];
        $difference = count($current['totals']) - count($previousTotals);

        if ($difference > 0) {
            $previousTotals = array_merge(array_fill(0, $difference, 0), $previousTotals);
        } elseif ($difference < 0) {
            $previousTotals = array_slice($previousTotals, $difference);
        }

        return [
            'labels' => $current['labels'],
            'current' => $current['totals'],
            'previous' => $previousTotals,
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'previous_from' => $previousStart->toDateString(),
            'previous_to' => $previousEnd->toDateString(),
            'current_total' => array_sum($current['totals']),
            'previous_total' => array_sum($previousTotals),
        ];
    }

    /**
     * Lima kategori dengan kenaikan terbesar dibanding periode sebelumnya.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, object>
     */
    public function categoryGrowth(array $filters, string $from, string $to, int $limit = 5): Collection
    {
        return $this->growthBy('categories', 'news.category_id', $filters, $from, $to, $limit);
    }

    /**
     * Jumlah berita per kategori (kolom hasil: group_id, name, total) — dikunci per id kategori.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, object>
     */
    public function categoryCounts(array $filters = []): Collection
    {
        return $this->groupCounts('categories', 'news.category_id', $filters);
    }

    /**
     * Peringkat kenaikan per dimensi (tabel + foreign key) antara periode terpilih
     * dan periode sebelumnya yang sama panjang.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, object>
     */
    protected function growthBy(string $table, string $foreignKey, array $filters, string $from, string $to, int $limit): Collection
    {
        $start = CarbonImmutable::parse($from)->startOfDay();
        $end = CarbonImmutable::parse($to)->startOfDay();
        $days = (int) $start->diffInDays($end) + 1;

        $previousEnd = $start->subDay();
        $previousStart = $previousEnd->subDays($days - 1);

        $current = $this->groupCounts($table, $foreignKey, array_merge($filters, [
            'date_from' => $start->toDateString(),
            'date_to' => $end->toDateString(),
        ]));

        $previous = $this->groupCounts($table, $foreignKey, array_merge($filters, [
            'date_from' => $previousStart->toDateString(),
            'date_to' => $previousEnd->toDateString(),
        ]));

        return $current
            ->map(function (object $row) use ($previous): object {
                $before = (int) ($previous[$row->group_id]->total ?? 0);

                $row->previous = $before;
                $row->delta = (int) $row->total - $before;
                $row->percentage = $before > 0
                    ? round(((int) $row->total - $before) / $before * 100, 1)
                    : null;

                return $row;
            })
            ->sortByDesc('delta')
            ->take($limit)
            ->values();
    }

    /**
     * Jumlah berita per nilai dimensi (kolom hasil: group_id, name, total) — dikunci per id.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, object>
     */
    protected function groupCounts(string $table, string $foreignKey, array $filters): Collection
    {
        return $this->baseQuery($filters)
            ->join($table, $table.'.id', '=', $foreignKey)
            ->selectRaw($table.'.id as group_id, '.$table.'.name as name, count(*) as total')
            ->groupBy($table.'.id', $table.'.name')
            ->get()
            ->keyBy('group_id');
    }

    /**
     * Jumlah berita per tanggal (portabel MySQL & SQLite).
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, int>
     */
    protected function dailyCounts(array $filters, CarbonImmutable $from, CarbonImmutable $to): array
    {
        return $this->baseQuery($filters)
            ->whereDate('news.published_at', '>=', $from->toDateString())
            ->whereDate('news.published_at', '<=', $to->toDateString())
            ->selectRaw('news.published_at as bucket_day, count(*) as total')
            ->groupBy('news.published_at')
            ->get()
            ->mapWithKeys(fn (News $row) => [
                substr((string) $row->getAttribute('bucket_day'), 0, 10) => (int) $row->getAttribute('total'),
            ])
            ->all();
    }

    /**
     * Kelompokkan hitungan harian menjadi bucket hari/minggu/bulan; periode kosong = 0.
     *
     * @param  array<string, int>  $daily
     * @return array{labels: array<int, string>, totals: array<int, int>}
     */
    protected function bucketize(array $daily, string $granularity, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $labels = [];
        $totals = [];

        if ($granularity === 'day') {
            for ($cursor = $from->startOfDay(); $cursor <= $to; $cursor = $cursor->addDay()) {
                $labels[] = $cursor->translatedFormat('d M');
                $totals[] = $daily[$cursor->toDateString()] ?? 0;
            }

            return ['labels' => $labels, 'totals' => $totals];
        }

        if ($granularity === 'week') {
            for ($cursor = $from->startOfWeek(CarbonInterface::MONDAY); $cursor <= $to; $cursor = $cursor->addWeek()) {
                $labels[] = 'Mgg '.$cursor->translatedFormat('d M');
                $totals[] = $this->sumDays($daily, $cursor->startOfDay(), $cursor->endOfWeek(CarbonInterface::SUNDAY));
            }

            return ['labels' => $labels, 'totals' => $totals];
        }

        for ($cursor = $from->startOfMonth(); $cursor <= $to; $cursor = $cursor->addMonth()) {
            $labels[] = $cursor->translatedFormat('M Y');
            $totals[] = $this->sumDays($daily, $cursor->startOfDay(), $cursor->endOfMonth());
        }

        return ['labels' => $labels, 'totals' => $totals];
    }

    /**
     * @param  array<string, int>  $daily
     */
    protected function sumDays(array $daily, CarbonImmutable $from, CarbonImmutable $to): int
    {
        $sum = 0;

        for ($day = $from; $day <= $to; $day = $day->addDay()) {
            $sum += $daily[$day->toDateString()] ?? 0;
        }

        return $sum;
    }
}
