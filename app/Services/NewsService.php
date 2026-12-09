<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsService
{
    /**
     * Jumlah baris per halaman pada Monitoring Berita.
     */
    public const PER_PAGE = 20;

    /**
     * Query dasar arsip berita beserta seluruh filter Monitoring Berita.
     *
     * Dipakai oleh tabel arsip dan ekspor CSV supaya isinya selalu sama.
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<News>
     */
    public function filteredQuery(array $filters = []): Builder
    {
        return News::query()
            ->with(['media', 'category', 'issue'])
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';

                $query->where(function (Builder $inner) use ($term): void {
                    $inner->where('title', 'like', $term)
                        ->orWhere('summary', 'like', $term);
                });
            })
            ->when(filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('published_at', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('published_at', '<=', $filters['date_to']))
            ->when(filled($filters['media_id'] ?? null), fn (Builder $query) => $query->where('media_id', $filters['media_id']))
            ->when(filled($filters['category_id'] ?? null), fn (Builder $query) => $query->where('category_id', $filters['category_id']))
            ->when(filled($filters['issue_id'] ?? null), fn (Builder $query) => $query->where('issue_id', $filters['issue_id']))
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->filteredQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    /**
     * Query berita yang sudah di-soft delete (halaman Berita Terhapus).
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<News>
     */
    public function trashedQuery(array $filters = []): Builder
    {
        return News::onlyTrashed()
            ->with(['media', 'category', 'issue'])
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';

                $query->where(function (Builder $inner) use ($term): void {
                    $inner->where('title', 'like', $term)
                        ->orWhere('summary', 'like', $term);
                });
            })
            ->orderByDesc('deleted_at')
            ->orderByDesc('id');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function trashedPaginate(array $filters = []): LengthAwarePaginator
    {
        return $this->trashedQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    /**
     * Simpan berita baru. Media dan isu memakai firstOrCreate setelah spasi dirapikan.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, int $userId): News
    {
        return DB::transaction(function () use ($data, $userId): News {
            $media = Media::firstOrCreate(['name' => $this->cleanName((string) $data['media_name'])]);
            $issue = $this->resolveIssue($data['issue_name'] ?? null);

            return News::create([
                'title' => trim((string) $data['title']),
                'media_id' => $media->id,
                'category_id' => (int) $data['category_id'],
                'issue_id' => $issue?->id,
                'published_at' => $data['published_at'],
                'url' => trim((string) $data['url']),
                'url_hash' => $this->hashUrl((string) $data['url']),
                'summary' => trim((string) $data['summary']),
                'created_by' => $userId,
            ]);
        });
    }

    /**
     * Perbarui berita.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(News $news, array $data): News
    {
        return DB::transaction(function () use ($news, $data): News {
            $media = Media::firstOrCreate(['name' => $this->cleanName((string) $data['media_name'])]);
            $issue = $this->resolveIssue($data['issue_name'] ?? null);

            $news->fill([
                'title' => trim((string) $data['title']),
                'media_id' => $media->id,
                'category_id' => (int) $data['category_id'],
                'issue_id' => $issue?->id,
                'published_at' => $data['published_at'],
                'url' => trim((string) $data['url']),
                'url_hash' => $this->hashUrl((string) $data['url']),
                'summary' => trim((string) $data['summary']),
            ])->save();

            return $news;
        });
    }

    public function delete(News $news): void
    {
        $news->delete();
    }

    public function restore(News $news): void
    {
        $news->restore();
    }

    public function forceDelete(News $news): void
    {
        $news->forceDelete();
    }

    /**
     * Cari berita (termasuk yang terhapus) berdasarkan hash URL.
     */
    public function findByUrl(string $url, ?int $exceptNewsId = null): ?News
    {
        return News::withTrashed()
            ->where('url_hash', $this->hashUrl($url))
            ->when($exceptNewsId !== null, fn (Builder $query) => $query->whereKeyNot($exceptNewsId))
            ->first();
    }

    /**
     * Normalisasi URL sebelum di-hash: buang spasi tepi dan trailing slash,
     * huruf kecil untuk skema dan host, path dan query dibiarkan apa adanya.
     */
    public function normalizeUrl(string $url): string
    {
        $url = trim($url);
        $parts = parse_url($url);

        if ($parts === false || ! isset($parts['host'])) {
            return $url;
        }

        $scheme = Str::lower($parts['scheme'] ?? 'https');
        $host = Str::lower($parts['host']);
        $path = rtrim($parts['path'] ?? '', '/');
        $query = isset($parts['query']) ? '?'.$parts['query'] : '';

        return "{$scheme}://{$host}{$path}{$query}";
    }

    public function hashUrl(string $url): string
    {
        return hash('sha256', $this->normalizeUrl($url));
    }

    /**
     * Rapikan spasi berlebih pada nama media/isu.
     */
    public function cleanName(string $name): string
    {
        $cleaned = preg_replace('/\s+/u', ' ', trim($name));

        return $cleaned ?? trim($name);
    }

    /**
     * Pilihan untuk form dan filter.
     *
     * @return array<string, mixed>
     */
    public function options(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'mediaList' => Media::orderBy('name')->get(),
            'issueList' => Issue::orderBy('name')->get(),
            'mediaSuggestions' => Media::orderBy('name')->pluck('name'),
            'issueSuggestions' => Issue::orderBy('name')->pluck('name'),
        ];
    }

    /**
     * Baris CSV sesuai filter, sudah aman dari formula injection.
     *
     * @param  array<string, mixed>  $filters
     * @return \Generator<int, array<int, string>>
     */
    public function exportRows(array $filters = []): \Generator
    {
        foreach ($this->filteredQuery($filters)->cursor() as $news) {
            yield [
                $this->csvCell($news->title),
                $this->csvCell($news->media?->name),
                $this->csvCell($news->category?->name),
                $this->csvCell($news->issue?->name ?? ''),
                $this->csvCell($news->published_at?->format('Y-m-d') ?? ''),
                $this->csvCell($news->url),
                $this->csvCell($news->summary),
            ];
        }
    }

    /**
     * Cegah formula injection saat berkas dibuka di aplikasi lembar sebar.
     */
    public function csvCell(?string $value): string
    {
        $value = (string) $value;

        if ($value === '') {
            return '';
        }

        if (in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }

    protected function resolveIssue(mixed $issueName): ?Issue
    {
        if (! filled($issueName)) {
            return null;
        }

        return Issue::firstOrCreate(['name' => $this->cleanName((string) $issueName)]);
    }
}
