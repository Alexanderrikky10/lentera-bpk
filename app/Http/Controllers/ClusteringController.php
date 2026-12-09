<?php

namespace App\Http\Controllers;

use App\Http\Requests\Clustering\ClusteringRequest;
use App\Services\ClusteringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClusteringController extends Controller
{
    public function __construct(private readonly ClusteringService $clustering) {}

    /**
     * Tampilkan form + hasil clustering terakhir (admin) atau hasil saja (pemantau).
     */
    public function index(ClusteringRequest $request): View
    {
        return view('clustering.index', [
            'monitor' => (bool) $request->route('monitor', false),
            'filters' => $request->filters(),
            'threshold' => $request->threshold(),
            'run' => $this->clustering->latestRun(),
        ]);
    }

    /**
     * Jalankan clustering untuk periode & ambang yang dipilih.
     */
    public function store(ClusteringRequest $request): RedirectResponse
    {
        $filters = $request->filters();
        $threshold = $request->threshold();

        $run = $this->clustering->run($filters, $threshold, (int) $request->user()->id);

        $clusterCount = $run->clusters
            ->where('label', '!=', ClusteringService::UNCLUSTERED_LABEL)
            ->count();

        $newsCount = $run->clusters
            ->flatMap(fn ($cluster) => $cluster->news->pluck('id'))
            ->unique()
            ->count();

        return redirect()
            ->route('clustering.index', [
                'date_from' => $filters['date_from'],
                'date_to' => $filters['date_to'],
                'threshold' => $threshold,
            ])
            ->with('status', "Clustering selesai: {$clusterCount} cluster dari {$newsCount} berita.");
    }
}
