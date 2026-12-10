<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Issue;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

class GlobalSearchService
{
    private const PER_GROUP = 5;

    /**
     * Tipe hasil pencarian: kunci query `type` => label tampilan.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'news' => 'Berita',
        'category' => 'Kategori Berita',
        'media' => 'Media',
        'issue' => 'Isu',
        'lensa_folder' => 'Folder Lensa',
        'lensa_document' => 'Dokumentasi Lensa',
        'user' => 'Pengguna',
    ];

    /**
     * Ringkasan hasil lintas modul (maksimal 5 item per grup).
     *
     * @return array{term: string, total: int, groups: array<int, array<string, mixed>>}
     */
    public function search(string $term, bool $includeUsers = false): array
    {
        $term = trim($term);
        $like = '%'.$term.'%';
        $groups = [];

        foreach (self::TYPES as $type => $label) {
            if ($type === 'user' && ! $includeUsers) {
                continue;
            }

            $groups[] = $this->group(
                $type,
                $label,
                $this->decorate($type, $this->query($type, $like)),
                $this->viewAllUrl($type, $term),
            );
        }

        $groups = array_values(array_filter($groups, fn (array $group): bool => $group['total'] > 0));

        return [
            'term' => $term,
            'total' => array_sum(array_column($groups, 'total')),
            'groups' => $groups,
        ];
    }

    /**
     * Hasil lengkap satu tipe (20 per halaman).
     */
    public function paginate(string $term, string $type): LengthAwarePaginator
    {
        $term = trim($term);

        return $this->decorate($type, $this->query($type, '%'.$term.'%'))
            ->paginate(20)
            ->withQueryString();
    }

    public function label(string $type): string
    {
        return self::TYPES[$type] ?? 'Hasil';
    }

    /**
     * URL "Lihat semua": berita, kategori, dan pengguna memakai halaman
     * administrasinya; media, isu, dan Lensa memakai halaman hasil terpaginasikan.
     */
    private function viewAllUrl(string $type, string $term): string
    {
        return match ($type) {
            'news' => route('news.index', ['q' => $term]),
            'category' => route('categories.index', ['q' => $term]),
            'user' => route('users.index', ['q' => $term]),
            default => route('search.index', ['q' => $term, 'type' => $type]),
        };
    }

    private function query(string $type, string $like): Builder
    {
        return match ($type) {
            'news' => News::query()->where(function (Builder $query) use ($like): void {
                $query->where('title', 'like', $like)
                    ->orWhere('summary', 'like', $like);
            }),
            'category' => Category::query()->where('name', 'like', $like),
            'media' => Media::query()->where('name', 'like', $like),
            'issue' => Issue::query()->where('name', 'like', $like),
            'lensa_folder' => LensaFolder::query()->where(function (Builder $query) use ($like): void {
                $query->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like);
            }),
            'lensa_document' => LensaDocument::query()->where(function (Builder $query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like);
            }),
            'user' => User::query()->where(function (Builder $query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('username', 'like', $like)
                    ->orWhere('email', 'like', $like);
            }),
            default => throw new InvalidArgumentException("Tipe pencarian tidak dikenal: {$type}"),
        };
    }

    private function decorate(string $type, Builder $query): Builder
    {
        return match ($type) {
            'news' => $query
                ->with(['media', 'category', 'issue'])
                ->orderByDesc('published_at')
                ->orderByDesc('id'),
            'category', 'media', 'issue' => $query->orderBy('name'),
            'lensa_folder' => $query
                ->withCount('documents')
                ->orderByDesc('year')
                ->orderByDesc('month'),
            'lensa_document' => $query
                ->with(['category', 'folder'])
                ->orderByDesc('activity_date')
                ->orderByDesc('id'),
            'user' => $query->orderBy('name'),
            default => throw new InvalidArgumentException("Tipe pencarian tidak dikenal: {$type}"),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function group(string $key, string $label, Builder $query, ?string $viewAll = null): array
    {
        $total = (clone $query)->count();

        return [
            'key' => $key,
            'label' => $label,
            'total' => $total,
            'items' => $total > 0
                ? (clone $query)->limit(self::PER_GROUP)->get()
                : new Collection,
            'view_all' => $viewAll,
        ];
    }
}
