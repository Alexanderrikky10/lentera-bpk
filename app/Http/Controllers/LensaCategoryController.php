<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lensa\LensaCategoryRequest;
use App\Models\LensaCategory;
use App\Services\LensaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LensaCategoryController extends Controller
{
    public function __construct(private readonly LensaService $lensaService) {}

    /**
     * Halaman kelola kategori kegiatan.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return view('lensa.categories.index', [
            'categories' => $this->lensaService->paginateCategories($q),
            'q' => $q,
        ]);
    }

    /**
     * Tambah kategori dari form dokumentasi (AJAX) atau fallback non-JS.
     */
    public function store(LensaCategoryRequest $request): JsonResponse|RedirectResponse
    {
        $category = $this->lensaService->addCategory((string) $request->validated()['category_name']);
        $message = "Kategori \"{$category->name}\" berhasil ditambahkan.";

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $category->id,
                'name' => $category->name,
                'message' => $message,
            ], 201);
        }

        return back()->with([
            'status' => $message,
            'lensa_category_id' => $category->id,
        ]);
    }

    public function update(LensaCategoryRequest $request, LensaCategory $category): RedirectResponse
    {
        $this->lensaService->updateCategory($category, (string) $request->validated()['category_name']);

        return back()->with('status', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function destroy(LensaCategory $category): RedirectResponse
    {
        try {
            $this->lensaService->deleteCategory($category);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        return back()->with('status', "Kategori \"{$category->name}\" berhasil dihapus.");
    }
}
