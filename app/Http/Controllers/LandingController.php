<?php

namespace App\Http\Controllers;

use App\Services\NewsStatsService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(private readonly NewsStatsService $newsStats)
    {
    }

    /**
     * Beranda publik: ringkasan angka arsip + pintu masuk pemantauan dan login.
     *
     * Hanya menampilkan agregat publik (tanpa data internal seperti akun admin).
     */
    public function __invoke(): View
    {
        return view('landing', [
            'summary' => $this->newsStats->summary(),
            'latest' => $this->newsStats->latestNews([], 3),
        ]);
    }
}
