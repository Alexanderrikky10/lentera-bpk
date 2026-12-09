<?php

namespace App\Services;

use App\Models\ClusterRun;
use App\Models\News;
use App\Support\IndonesianStopwords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClusteringService
{
    public const DEFAULT_THRESHOLD = 0.30;

    public const MIN_THRESHOLD = 0.10;

    public const MAX_THRESHOLD = 0.80;

    public const MAX_NEWS = 500;

    public const UNCLUSTERED_LABEL = 'Tidak terkelompok';

    /**
     * Jalankan clustering untuk periode terpilih lalu simpan hasil terakhir.
     *
     * @param  array<string, mixed>  $filters
     */
    public function run(array $filters, float $threshold, int $userId, int $limit = self::MAX_NEWS): ClusterRun
    {
        $threshold = $this->normalizeThreshold($threshold);
        $limit = max(1, min($limit, self::MAX_NEWS));

        $news = $this->fetchNews($filters, $limit);
        $analysis = $this->analyze($news, $threshold);

        return $this->persist($filters, $threshold, $userId, $news, $analysis);
    }

    /**
     * Hasil proses terakhir (beserta relasi untuk halaman admin/pemantau).
     */
    public function latestRun(): ?ClusterRun
    {
        return ClusterRun::query()
            ->with(['creator', 'clusters.news.media', 'clusters.news.category'])
            ->latest('id')
            ->first();
    }

    /**
     * Praproses teks: lowercase, buang URL/tanda baca, tokenisasi, buang stopword.
     *
     * @return array<int, string>
     */
    public function preprocess(?string $text): array
    {
        $text = Str::lower((string) $text);
        $text = (string) preg_replace('/https?:\/\/\S+/u', ' ', $text);
        $text = (string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);

        $tokens = preg_split('/\s+/u', trim($text)) ?: [];

        return array_values(array_filter($tokens, function (string $token): bool {
            return mb_strlen($token) >= 3
                && ! ctype_digit($token)
                && ! IndonesianStopwords::isStopword($token);
        }));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, News>
     */
    protected function fetchNews(array $filters, int $limit): Collection
    {
        return News::query()
            ->with(['media', 'category', 'issue'])
            ->when(filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('published_at', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('published_at', '<=', $filters['date_to']))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Hitung vektor TF-IDF, cosine similarity, lalu agglomerative average linkage.
     *
     * @param  Collection<int, News>  $news
     * @return array{clusters: array<int, array{label: string, indices: array<int, int>}>, unclustered: array<int, int>, scanned: int}
     */
    protected function analyze(Collection $news, float $threshold): array
    {
        $documents = $this->buildDocuments($news);
        $count = count($documents);

        if ($count === 0) {
            return ['clusters' => [], 'unclustered' => [], 'scanned' => 0];
        }

        $similarities = $this->similarityMatrix($documents);
        $members = [];
        $sizes = [];

        for ($index = 0; $index < $count; $index++) {
            $members[$index] = [$index];
            $sizes[$index] = 1;
        }

        while (true) {
            [$left, $right, $best] = $this->bestPair($members, $similarities);

            if ($left === null || $best + 1e-12 < $threshold) {
                break;
            }

            $this->mergeClusters($left, $right, $members, $sizes, $similarities);
        }

        return $this->groupMembers($members, $documents, $count);
    }

    /**
     * @param  Collection<int, News>  $news
     * @return array<int, array{weights: array<string, float>, news: News}>
     */
    protected function buildDocuments(Collection $news): array
    {
        $prepared = [];
        $documentFrequency = [];

        foreach ($news->values() as $index => $item) {
            $text = trim(implode(' ', array_filter([
                (string) $item->title,
                (string) $item->summary,
                (string) $item->issue?->name,
            ])));

            $tokens = $this->preprocess($text);
            $counts = array_count_values($tokens);
            $total = array_sum($counts);

            if ($total === 0) {
                $prepared[$index] = ['tf' => [], 'news' => $item];

                continue;
            }

            $tf = [];

            foreach ($counts as $term => $amount) {
                $tf[$term] = $amount / $total;
                $documentFrequency[$term] = ($documentFrequency[$term] ?? 0) + 1;
            }

            $prepared[$index] = ['tf' => $tf, 'news' => $item];
        }

        $documents = [];
        $totalDocuments = count($prepared);

        foreach ($prepared as $index => $document) {
            $weights = [];

            foreach ($document['tf'] as $term => $value) {
                $inverse = log(($totalDocuments + 1) / (($documentFrequency[$term] ?? 0) + 1)) + 1;
                $weights[$term] = $value * $inverse;
            }

            $norm = sqrt(array_sum(array_map(fn (float $weight): float => $weight * $weight, $weights)));

            if ($norm > 0) {
                foreach ($weights as $term => $weight) {
                    $weights[$term] = $weight / $norm;
                }
            }

            $documents[$index] = ['weights' => $weights, 'news' => $document['news']];
        }

        return $documents;
    }

    /**
     * @param  array<int, array{weights: array<string, float>, news: News}>  $documents
     * @return array<int, array<int, float>>
     */
    protected function similarityMatrix(array $documents): array
    {
        $count = count($documents);
        $matrix = [];

        for ($index = 0; $index < $count; $index++) {
            $matrix[$index] = [];
        }

        for ($left = 0; $left < $count; $left++) {
            for ($right = $left + 1; $right < $count; $right++) {
                $score = $this->cosine($documents[$left]['weights'], $documents[$right]['weights']);
                $matrix[$left][$right] = $score;
                $matrix[$right][$left] = $score;
            }
        }

        return $matrix;
    }

    /**
     * Cosine similarity dua vektor TF-IDF yang sudah dinormalisasi L2.
     *
     * @param  array<string, float>  $left
     * @param  array<string, float>  $right
     */
    protected function cosine(array $left, array $right): float
    {
        if ($left === [] || $right === []) {
            return 0.0;
        }

        if (count($left) > count($right)) {
            [$left, $right] = [$right, $left];
        }

        $dot = 0.0;

        foreach ($left as $term => $weight) {
            if (isset($right[$term])) {
                $dot += $weight * $right[$term];
            }
        }

        return $dot;
    }

    /**
     * Pasangan cluster aktif dengan average linkage tertinggi.
     *
     * @param  array<int, array<int, int>>  $members
     * @param  array<int, array<int, float>>  $similarities
     * @return array{0: int|null, 1: int|null, 2: float}
     */
    protected function bestPair(array $members, array $similarities): array
    {
        $left = null;
        $right = null;
        $best = -1.0;

        foreach ($members as $first => $_) {
            foreach ($similarities[$first] as $second => $score) {
                if ($second <= $first || ! isset($members[$second])) {
                    continue;
                }

                if ($score > $best + 1e-12) {
                    $left = $first;
                    $right = $second;
                    $best = $score;
                }
            }
        }

        return [$left, $right, $best];
    }

    /**
     * Gabungkan dua cluster dan perbarui average linkage (Lance-Williams).
     *
     * @param  array<int, array<int, int>>  $members
     * @param  array<int, int>  $sizes
     * @param  array<int, array<int, float>>  $similarities
     */
    protected function mergeClusters(int $left, int $right, array &$members, array &$sizes, array &$similarities): void
    {
        $leftSize = $sizes[$left];
        $rightSize = $sizes[$right];
        $total = $leftSize + $rightSize;

        $members[$left] = array_merge($members[$left], $members[$right]);
        $sizes[$left] = $total;

        foreach (array_keys($members) as $other) {
            if ($other === $left || $other === $right) {
                continue;
            }

            $score = ($leftSize * ($similarities[$left][$other] ?? 0.0)
                + $rightSize * ($similarities[$right][$other] ?? 0.0)) / $total;

            $similarities[$left][$other] = $score;
            $similarities[$other][$left] = $score;
        }

        unset($members[$right], $sizes[$right], $similarities[$right]);

        foreach (array_keys($similarities) as $other) {
            unset($similarities[$other][$right]);
        }
    }

    /**
     * @param  array<int, array<int, int>>  $members
     * @param  array<int, array{weights: array<string, float>, news: News}>  $documents
     * @return array{clusters: array<int, array{label: string, indices: array<int, int>}>, unclustered: array<int, int>, scanned: int}
     */
    protected function groupMembers(array $members, array $documents, int $scanned): array
    {
        $clusters = [];
        $unclustered = [];

        foreach ($members as $indices) {
            if (count($indices) < 2) {
                $unclustered = array_merge($unclustered, $indices);

                continue;
            }

            $indices = array_values($indices);
            sort($indices);

            $clusters[] = [
                'label' => $this->labelFor($indices, $documents),
                'indices' => $indices,
            ];
        }

        sort($unclustered);

        usort($clusters, fn (array $left, array $right): int => (count($right['indices']) <=> count($left['indices']))
            ?: strcmp($left['label'], $right['label']));

        return ['clusters' => $clusters, 'unclustered' => $unclustered, 'scanned' => $scanned];
    }

    /**
     * Label cluster = tiga kata dengan bobot TF-IDF tertinggi.
     *
     * @param  array<int, int>  $indices
     * @param  array<int, array{weights: array<string, float>, news: News}>  $documents
     */
    protected function labelFor(array $indices, array $documents): string
    {
        $scores = [];

        foreach ($indices as $index) {
            foreach ($documents[$index]['weights'] as $term => $weight) {
                $scores[$term] = ($scores[$term] ?? 0.0) + $weight;
            }
        }

        arsort($scores);

        $terms = array_slice(array_keys($scores), 0, 3);

        return $terms === [] ? self::UNCLUSTERED_LABEL : Str::title(implode(' ', $terms));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  Collection<int, News>  $news
     * @param  array{clusters: array<int, array{label: string, indices: array<int, int>}>, unclustered: array<int, int>, scanned: int}  $analysis
     */
    protected function persist(array $filters, float $threshold, int $userId, Collection $news, array $analysis): ClusterRun
    {
        return DB::transaction(function () use ($filters, $threshold, $userId, $news, $analysis): ClusterRun {
            // Hanya hasil proses terakhir yang disimpan.
            ClusterRun::query()->delete();

            $run = ClusterRun::create([
                'date_from' => $filters['date_from'] ?? now()->startOfYear()->toDateString(),
                'date_to' => $filters['date_to'] ?? now()->toDateString(),
                'threshold' => $threshold,
                'created_by' => $userId,
            ]);

            $items = $news->values();

            foreach ($analysis['clusters'] as $group) {
                $cluster = $run->clusters()->create(['label' => $group['label']]);
                $cluster->news()->attach($this->newsIds($items, $group['indices']));
            }

            if ($analysis['unclustered'] !== []) {
                $cluster = $run->clusters()->create(['label' => self::UNCLUSTERED_LABEL]);
                $cluster->news()->attach($this->newsIds($items, $analysis['unclustered']));
            }

            return $run->load(['clusters.news.media', 'clusters.news.category']);
        });
    }

    /**
     * @param  Collection<int, News>  $news
     * @param  array<int, int>  $indices
     * @return array<int, int>
     */
    protected function newsIds(Collection $news, array $indices): array
    {
        return array_values(array_filter(array_map(
            fn (int $index): ?int => $news->get($index)?->id,
            $indices,
        )));
    }

    protected function normalizeThreshold(float $threshold): float
    {
        return round(max(self::MIN_THRESHOLD, min(self::MAX_THRESHOLD, $threshold)), 2);
    }
}
