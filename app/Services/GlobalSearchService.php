<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Issue;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class GlobalSearchService
{
    private const PER_GROUP = 5;

    /**
     * Cari data lintas modul. Pengguna hanya disertakan untuk Superuser.
     *
     * @return array{term: string, total: int, groups: array<int, array<string, mixed>>}
     */
    public function search(string $term, bool $includeUsers = false): array
    {
        $term = trim($term);
        $like = '%'.$term.'%';
        $groups = [];

        $groups[] = $this->group(
            'news',
            'Berita',
            News::query()->where(function (Builder $query) use ($like): void {
                $query->where('title', 'like', $like)
                    ->orWhere('summary', 'like', $like);
            }),
            fn (Builder $query): Builder => $query
                ->with(['media', 'category', 'issue'])
                ->orderByDesc('published_at')
                ->orderByDesc('id'),
            route('news.index', ['q' => $term]),
        );

        $groups[] = $this->group(
            'category',
            'Kategori Berita',
            Category::query()->where('name', 'like', $like),
            fn (Builder $query): Builder => $query->orderBy('name'),
            route('categories.index', ['q' => $term]),
        );

        $groups[] = $this->group(
            'media',
            'Media',
            Media::query()->where('name', 'like', $like),
            fn (Builder $query): Builder => $query->orderBy('name'),
        );

        $groups[] = $this->group(
            'issue',
            'Isu',
            Issue::query()->where('name', 'like', $like),
            fn (Builder $query): Builder => $query->orderBy('name'),
        );

        $groups[] = $this->group(
            'lensa_folder',
            'Folder Lensa',
            LensaFolder::query()->where(function (Builder $query) use ($like): void {
                $query->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like);
            }),
            fn (Builder $query): Builder => $query
                ->withCount('documents')
                ->orderByDesc('year')
                ->orderByDesc('month'),
            route('lensa.index'),
        );

        $groups[] = $this->group(
            'lensa_document',
            'Dokumentasi Lensa',
            LensaDocument::query()->where(function (Builder $query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like);
            }),
            fn (Builder $query): Builder => $query
                ->with(['category', 'folder'])
                ->orderByDesc('activity_date')
                ->orderByDesc('id'),
        );

        if ($includeUsers) {
            $groups[] = $this->group(
                'user',
                'Pengguna',
                User::query()->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)
                        ->orWhere('username', 'like', $like)
                        ->orWhere('email', 'like', $like);
                }),
                fn (Builder $query): Builder => $query->orderBy('name'),
                route('users.index', ['q' => $term]),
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
     * @param  Closure(Builder): Builder  $decorate
     * @return array<string, mixed>
     */
    private function group(
        string $key,
        string $label,
        Builder $query,
        Closure $decorate,
        ?string $viewAll = null,
    ): array {
        $total = (clone $query)->count();

        /** @var Collection<int, mixed> $items */
        $items = $total > 0
            ? $decorate(clone $query)->limit(self::PER_GROUP)->get()
            : new Collection;

        return [
            'key' => $key,
            'label' => $label,
            'total' => $total,
            'items' => $items,
            'view_all' => $viewAll,
        ];
    }
}
