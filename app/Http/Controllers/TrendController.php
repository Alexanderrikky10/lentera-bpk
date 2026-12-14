<?php

namespace App\Http\Controllers;

use App\Http\Requests\Trend\TrendFilterRequest;
use App\Services\NewsService;
use App\Services\NewsStatsService;
use Illuminate\View\View;

class TrendController extends Controller
{
    public function __construct(
        private readonly NewsStatsService $newsStats,
        private readonly NewsService $newsService,
    ) {}

    /**
     * Trend Berita: jumlah berita per hari/minggu/bulan + pembanding periode sebelumnya.
     */
    public function __invoke(TrendFilterRequest $request): View
    {
        $monitor = (bool) $request->route('monitor', false);
        $granularity = $request->granularity();
        $from = $request->fromDate();
        $to = $request->toDate();
        $filters = $request->dimensionFilters();

        $trend = $this->newsStats->trend($filters, $granularity, $from, $to);

        $change = $trend['previous_total'] > 0
            ? round(($trend['current_total'] - $trend['previous_total']) / $trend['previous_total'] * 100, 1)
            : null;

        $peak = null;

        if ($trend['current'] !== [] && max($trend['current']) > 0) {
            $peakIndex = (int) array_search(max($trend['current']), $trend['current'], true);
            $peak = ['label' => $trend['labels'][$peakIndex], 'total' => $trend['current'][$peakIndex]];
        }

        return view('trends.index', array_merge($this->newsService->options(), [
            'monitor' => $monitor,
            'granularity' => $granularity,
            'from' => $from,
            'to' => $to,
            'filters' => $filters,
            'trend' => $trend,
            'change' => $change,
            'peak' => $peak,
            'categoryGrowth' => $this->newsStats->categoryGrowth($filters, $from, $to, 5),
        ]));
    }
}
