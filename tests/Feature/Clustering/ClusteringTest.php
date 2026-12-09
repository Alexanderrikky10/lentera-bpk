<?php

use App\Models\Cluster;
use App\Models\ClusterRun;
use App\Models\News;
use App\Models\User;
use App\Services\ClusteringService;
use Illuminate\Support\Facades\DB;

function makeClusterNews(string $title, string $summary, string $publishedAt = '2026-08-10'): News
{
    return News::factory()->create([
        'title' => $title,
        'summary' => $summary,
        'published_at' => $publishedAt,
    ]);
}

/**
 * @return array{date_from: string, date_to: string}
 */
function clusterPeriod(): array
{
    return [
        'date_from' => now()->startOfYear()->toDateString(),
        'date_to' => now()->toDateString(),
    ];
}

it('removes stopwords, punctuation, and urls during preprocessing', function () {
    $tokens = app(ClusteringService::class)->preprocess(
        'DAN, dana DESA di Kubu Raya! https://contoh.test/berita/dana-desa'
    );

    expect($tokens)->toContain('dana')
        ->and($tokens)->toContain('desa')
        ->and($tokens)->toContain('kubu')
        ->and($tokens)->toContain('raya')
        ->and($tokens)->not->toContain('dan')
        ->and($tokens)->not->toContain('di')
        ->and($tokens)->not->toContain('contoh');
});

it('clusters similar news and separates unrelated news', function () {
    $admin = User::factory()->create();

    $first = makeClusterNews(
        'Korupsi dana desa di Kubu Raya',
        'Penyimpangan dana desa ditemukan di Kubu Raya.',
    );
    $second = makeClusterNews(
        'Penyimpangan dana desa Kubu Raya',
        'Korupsi dana desa di Kubu Raya terbongkar.',
    );
    $third = makeClusterNews(
        'Pembangunan infrastruktur jalan perbatasan',
        'Jalan perbatasan dibangun pemerintah provinsi.',
    );

    $run = app(ClusteringService::class)->run(clusterPeriod(), 0.30, $admin->id);

    $matched = $run->clusters->where('label', '!=', ClusteringService::UNCLUSTERED_LABEL);

    expect($matched)->toHaveCount(1)
        ->and($matched->first()->news->pluck('id')->sort()->values()->all())->toBe([$first->id, $second->id])
        ->and($run->clusters->firstWhere('label', ClusteringService::UNCLUSTERED_LABEL)?->news->pluck('id')->all())->toBe([$third->id]);
});

it('respects the similarity threshold', function () {
    $admin = User::factory()->create();

    makeClusterNews('Korupsi dana desa', 'Korupsi dana desa.');
    makeClusterNews('Penyimpangan dana desa', 'Penyimpangan dana desa.');

    $strict = app(ClusteringService::class)->run(clusterPeriod(), 0.80, $admin->id);

    expect($strict->clusters->where('label', '!=', ClusteringService::UNCLUSTERED_LABEL))->toHaveCount(0);

    $loose = app(ClusteringService::class)->run(clusterPeriod(), 0.30, $admin->id);

    expect($loose->clusters->where('label', '!=', ClusteringService::UNCLUSTERED_LABEL))->toHaveCount(1);
});

it('labels a cluster with at most three keywords', function () {
    $admin = User::factory()->create();

    makeClusterNews('Korupsi dana desa Kubu Raya', 'Dana desa diselewengkan.');
    makeClusterNews('Penyimpangan dana desa Kubu Raya', 'Dana desa diselewengkan.');

    $run = app(ClusteringService::class)->run(clusterPeriod(), 0.30, $admin->id);
    $label = $run->clusters->firstWhere('label', '!=', ClusteringService::UNCLUSTERED_LABEL)?->label;

    expect($label)->not->toBeNull()
        ->and(explode(' ', (string) $label))->toHaveCount(3)
        ->and(strtolower((string) $label))->not->toContain(' dan ');
});

it('keeps only the latest run and replaces previous results', function () {
    $admin = User::factory()->create();
    $service = app(ClusteringService::class);

    makeClusterNews('Korupsi dana desa Kubu Raya', 'Dana desa diselewengkan.');

    $first = $service->run(clusterPeriod(), 0.30, $admin->id);
    $second = $service->run(clusterPeriod(), 0.30, $admin->id);

    expect(ClusterRun::count())->toBe(1)
        ->and(ClusterRun::first()?->id)->toBe($second->id)
        ->and(ClusterRun::first()?->id)->not->toBe($first->id)
        ->and(Cluster::where('cluster_run_id', $first->id)->count())->toBe(0);
});

it('limits the number of analyzed news', function () {
    $admin = User::factory()->create();

    $newest = makeClusterNews('Dana desa Kubu Raya', 'Dana desa diperiksa.', now()->toDateString());
    makeClusterNews('Dana desa Kubu Raya', 'Dana desa diperiksa.', now()->subDay()->toDateString());
    $oldest = makeClusterNews('Dana desa Kubu Raya', 'Dana desa diperiksa.', now()->subDays(2)->toDateString());

    $run = app(ClusteringService::class)->run(clusterPeriod(), 0.30, $admin->id, 2);
    $ids = DB::table('cluster_news')
        ->whereIn('cluster_id', $run->clusters->pluck('id'))
        ->pluck('news_id')
        ->unique()
        ->values()
        ->all();

    expect($ids)->toHaveCount(2)
        ->and($ids)->not->toContain($oldest->id)
        ->and($ids)->toContain($newest->id);
});

it('ignores soft deleted news', function () {
    $admin = User::factory()->create();

    $active = makeClusterNews('Dana desa Kubu Raya', 'Dana desa diperiksa.');
    $deleted = makeClusterNews('Dana desa Kubu Raya', 'Dana desa diperiksa.');
    $deleted->delete();

    $run = app(ClusteringService::class)->run(clusterPeriod(), 0.30, $admin->id);
    $ids = DB::table('cluster_news')
        ->whereIn('cluster_id', $run->clusters->pluck('id'))
        ->pluck('news_id')
        ->all();

    expect($ids)->toContain($active->id)
        ->and($ids)->not->toContain($deleted->id);
});

it('runs clustering from the admin page and shows the latest result', function () {
    $admin = User::factory()->create();
    makeClusterNews('Korupsi dana desa Kubu Raya', 'Dana desa diselewengkan.');
    makeClusterNews('Penyimpangan dana desa Kubu Raya', 'Dana desa diselewengkan.');

    $period = clusterPeriod();

    $this->actingAs($admin)
        ->post('/clustering', $period + ['threshold' => 0.30])
        ->assertRedirect(route('clustering.index', $period + ['threshold' => 0.30]));

    $run = ClusterRun::with('clusters')->firstOrFail();
    $label = $run->clusters->firstWhere('label', '!=', ClusteringService::UNCLUSTERED_LABEL)?->label;

    $this->actingAs($admin)
        ->get('/clustering')
        ->assertOk()
        ->assertSee('Clustering')
        ->assertSee('Hasil terakhir')
        ->assertSee($label ?? '', false)
        ->assertSee('Jalankan Clustering');
});

it('validates the clustering period and threshold', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->from('/clustering')
        ->post('/clustering', ['threshold' => 0.95])
        ->assertRedirect('/clustering')
        ->assertSessionHasErrors('threshold');

    $this->actingAs($admin)
        ->from('/clustering')
        ->post('/clustering', ['date_from' => '2026-05-01', 'date_to' => '2026-04-01'])
        ->assertRedirect('/clustering')
        ->assertSessionHasErrors('date_to');
});

it('requires authentication for the admin clustering page', function () {
    $this->get('/clustering')->assertRedirect('/login');
    $this->post('/clustering')->assertRedirect('/login');
});

it('shows the latest clustering result publicly without write controls', function () {
    $admin = User::factory()->create();
    makeClusterNews('Korupsi dana desa Kubu Raya', 'Dana desa diselewengkan.');
    makeClusterNews('Penyimpangan dana desa Kubu Raya', 'Dana desa diselewengkan.');

    $run = app(ClusteringService::class)->run(clusterPeriod(), 0.30, $admin->id);
    $label = $run->clusters->firstWhere('label', '!=', ClusteringService::UNCLUSTERED_LABEL)?->label;

    $this->get('/pemantau/clustering')
        ->assertOk()
        ->assertSee('Clustering Pemberitaan')
        ->assertSee($label ?? '', false)
        ->assertSee(route('pemantau.clustering'), false)
        ->assertDontSee('Jalankan Clustering')
        ->assertDontSee(route('clustering.run'), false)
        ->assertDontSee('Dijalankan oleh');
});

it('shows an empty state publicly when no run exists', function () {
    $this->get('/pemantau/clustering')
        ->assertOk()
        ->assertSee('Belum ada hasil clustering');
});

it('throttles clustering runs to prevent repeated heavy jobs', function () {
    $admin = User::factory()->create();
    $period = clusterPeriod();

    foreach (range(1, 5) as $attempt) {
        $this->actingAs($admin)
            ->post('/clustering', $period)
            ->assertRedirect();
    }

    $this->actingAs($admin)
        ->post('/clustering', $period)
        ->assertStatus(429);

    expect(ClusterRun::count())->toBe(1);
});
