<?php

namespace App\Http\Controllers;

use App\Http\Requests\News\NewsFilterRequest;
use App\Services\NewsService;
use App\Services\NewsStatsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly NewsStatsService $newsStats,
        private readonly NewsService $newsService,
    ) {}

    /**
     * Dashboard: metrik, grafik, dan daftar ringkas sesuai filter.
     */
    public function __invoke(NewsFilterRequest $request): View
    {
        $monitor = (bool) $request->route('monitor', false);
        $filters = $request->filters();
        $summary = $this->newsStats->summary($filters);
        $total = (int) $summary['total'];

        $withPercentage = fn (iterable $rows) => collect($rows)->map(function ($row) use ($total): object {
            $row->percentage = $this->newsStats->percentage((int) $row->total, $total);

            return $row;
        });

        return view('dashboard', array_merge($this->newsService->options(), [
            'monitor' => $monitor,
            'filters' => $filters,
            'summary' => $summary,
            'monthly' => $this->newsStats->monthlySeries($filters),
            'categoryStats' => $withPercentage($this->newsStats->topCategories($filters, 6)),
            'issueStats' => $withPercentage($this->newsStats->topIssues($filters, 5)),
            'mediaStats' => $withPercentage($this->newsStats->topMedia($filters, 5)),
            'latest' => $this->newsStats->latestNews($filters, 10),
        ]));
    }
}
