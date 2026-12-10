<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lensa\LensaCategoryRequest;
use App\Services\LensaService;
use Illuminate\Http\RedirectResponse;

class LensaCategoryController extends Controller
{
    public function __construct(private readonly LensaService $lensaService) {}

    /**
     * Tambah kategori kegiatan langsung dari form dokumentasi.
     */
    public function store(LensaCategoryRequest $request): RedirectResponse
    {
        $category = $this->lensaService->addCategory((string) $request->validated()['category_name']);

        return back()->with([
            'status' => "Kategori \"{$category->name}\" berhasil ditambahkan.",
            'lensa_category_id' => $category->id,
        ]);
    }
}
