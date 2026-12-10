<?php

namespace App\Http\Controllers;

use App\Services\GlobalSearchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalSearchController extends Controller
{
    public function __construct(private readonly GlobalSearchService $searchService) {}

    /**
     * Hasil pencarian global: ringkasan per grup atau daftar lengkap satu tipe.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);

        $term = trim((string) ($validated['q'] ?? ''));
        $type = $request->query('type');
        $type = is_string($type) && $type !== '' ? $type : null;

        if ($type !== null && ! array_key_exists($type, GlobalSearchService::TYPES)) {
            abort(404);
        }

        $includeUsers = (bool) $request->user()?->isSuperuser();

        if ($type === 'user' && ! $includeUsers) {
            abort(403);
        }

        if ($term === '' && $type !== null) {
            return redirect()->route('search.index');
        }

        return view('search.index', [
            'q' => $term,
            'type' => $type,
            'typeLabel' => $type !== null ? GlobalSearchService::TYPES[$type] : null,
            'results' => $term === '' ? null : $this->searchService->search($term, $includeUsers),
            'items' => $type !== null ? $this->searchService->paginate($term, $type) : null,
        ]);
    }
}
