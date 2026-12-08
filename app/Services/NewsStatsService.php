<?php

namespace App\Services;

use App\Models\News;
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
}
