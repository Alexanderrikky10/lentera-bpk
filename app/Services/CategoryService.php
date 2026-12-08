<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    /**
     * Jumlah baris per halaman pada daftar kategori.
     */
    public const PER_PAGE = 20;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return Category::query()
            ->withCount('news')
            ->when(filled($filters['q'] ?? null), fn ($query) => $query->where('name', 'like', '%'.trim((string) $filters['q']).'%'))
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    /**
     * @return Collection<int, Category>
     */
    public function all(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function create(string $name): Category
    {
        return Category::create(['name' => $name]);
    }

    public function update(Category $category, string $name): Category
    {
        $category->update(['name' => $name]);

        return $category;
    }

    /**
     * Hapus kategori. Ditolak bila masih dipakai berita (termasuk yang terhapus).
     */
    public function delete(Category $category): void
    {
        $used = $category->news()->withTrashed()->count();

        if ($used > 0) {
            throw ValidationException::withMessages([
                'category' => "Kategori \"{$category->name}\" masih dipakai {$used} berita sehingga tidak bisa dihapus.",
            ]);
        }

        $category->delete();
    }
}
