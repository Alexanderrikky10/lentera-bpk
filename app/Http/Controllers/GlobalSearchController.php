<?php

namespace App\Http\Controllers;

use App\Services\GlobalSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalSearchController extends Controller
{
    public function __construct(private readonly GlobalSearchService $searchService) {}

    /**
     * Halaman hasil pencarian global (berita, kategori, media, isu, Lensa, pengguna).
     */
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);

        $term = trim((string) ($validated['q'] ?? ''));
        $includeUsers = (bool) $request->user()?->isSuperuser();

        return view('search.index', [
            'q' => $term,
            'results' => $term === ''
                ? null
                : $this->searchService->search($term, $includeUsers),
        ]);
    }
}
