<?php

namespace App\Http\Controllers;

use App\Http\Requests\News\NewsFilterRequest;
use App\Services\NewsStatsService;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function __construct(private readonly NewsStatsService $newsStats) {}

    /**
     * Analisis: peringkat isu, kategori, dan media pada periode terpilih.
     *
     * Default periode = awal tahun berjalan sampai hari ini.
     */
    public function __invoke(NewsFilterRequest $request): View
    {
        $monitor = (bool) $request->route('monitor', false);
        $filters = $request->filters();
        $filters['date_from'] ??= now()->startOfYear()->toDateString();
        $filters['date_to'] ??= now()->toDateString();

        $total = (int) $this->newsStats->summary($filters)['total'];

        $withPercentage = fn (iterable $rows): Collection => collect($rows)
            ->map(function (object $row) use ($total): object {
                $row->percentage = $this->newsStats->percentage((int) $row->total, $total);

                return $row;
            });

        $issueStats = $withPercentage($this->newsStats->topIssues($filters, 10));

        return view('analysis.index', [
            'monitor' => $monitor,
            'filters' => $filters,
            'total' => $total,
            'issueStats' => $issueStats,
            'categoryStats' => $withPercentage($this->newsStats->topCategories($filters, 10)),
            'mediaStats' => $withPercentage($this->newsStats->topMedia($filters, 10)),
            'newsWithoutIssue' => max(0, $total - (int) $issueStats->sum('total')),
        ]);
    }
}
