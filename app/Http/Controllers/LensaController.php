<?php

namespace App\Http\Controllers;

use App\Models\LensaFolder;
use App\Services\LensaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LensaController extends Controller
{
    public function __construct(private readonly LensaService $lensaService) {}

    /**
     * Halaman Lensa: dropdown tahun + 12 kartu bulan.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $year = (int) ($validated['year'] ?? now()->year);

        return view('lensa.index', [
            'monitor' => (bool) $request->route('monitor', false),
            'year' => $year,
            'years' => $this->lensaService->availableYears(),
            'months' => $this->lensaService->monthOverview($year),
        ]);
    }

    /**
     * Daftar folder pada satu bulan.
     */
    public function month(Request $request, int $year, int $month): View
    {
        $this->lensaService->guardPeriod($year, $month);

        return view('lensa.month', [
            'monitor' => (bool) $request->route('monitor', false),
            'year' => $year,
            'month' => $month,
            'monthLabel' => LensaFolder::MONTHS[$month],
            'folders' => $this->lensaService->foldersForPeriod($year, $month),
            'previous' => $month === 1
                ? ['year' => $year - 1, 'month' => 12]
                : ['year' => $year, 'month' => $month - 1],
            'next' => $month === 12
                ? ['year' => $year + 1, 'month' => 1]
                : ['year' => $year, 'month' => $month + 1],
        ]);
    }
}
