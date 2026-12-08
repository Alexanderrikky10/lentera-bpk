<?php

use App\Models\Category;
use App\Models\ClusterRun;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

function makeNews(User $user, string $url = 'https://example.com/berita-1'): News
{
    $media = Media::firstOrCreate(['name' => 'Pontianak Post']);
    $category = Category::firstOrCreate(['name' => 'Pemeriksaan Keuangan']);
    $issue = Issue::firstOrCreate(['name' => 'Dana Desa']);

    return News::create([
        'title' => 'BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa',
        'media_id' => $media->id,
        'category_id' => $category->id,
        'issue_id' => $issue->id,
        'published_at' => '2026-08-01',
        'url' => $url,
        'url_hash' => hash('sha256', $url),
        'summary' => 'Ringkasan berita untuk pengujian.',
        'created_by' => $user->id,
    ]);
}

it('relates news to media, category, issue, and creator', function () {
    $user = User::factory()->create();

    $news = makeNews($user);

    expect($news->media->name)->toBe('Pontianak Post')
        ->and($news->category->name)->toBe('Pemeriksaan Keuangan')
        ->and($news->issue->name)->toBe('Dana Desa')
        ->and($news->creator->is($user))->toBeTrue()
        ->and($news->published_at->toDateString())->toBe('2026-08-01');
});

it('soft deletes news and hides it from default queries', function () {
    $user = User::factory()->create();
    $news = makeNews($user);

    $news->delete();

    expect(News::count())->toBe(0)
        ->and(News::withTrashed()->count())->toBe(1)
        ->and(News::withTrashed()->first()->deleted_at)->not->toBeNull();
});

it('enforces a unique url hash', function () {
    $user = User::factory()->create();
    makeNews($user);

    expect(fn () => makeNews($user))->toThrow(UniqueConstraintViolationException::class);
});

it('allows news without an issue', function () {
    $user = User::factory()->create();
    $news = makeNews($user);

    $news->update(['issue_id' => null]);

    expect($news->fresh()->issue)->toBeNull();
});

it('links news to a cluster run through the pivot table', function () {
    $user = User::factory()->create();
    $news = makeNews($user);

    $run = ClusterRun::create([
        'date_from' => '2026-08-01',
        'date_to' => '2026-08-31',
        'threshold' => 0.30,
        'created_by' => $user->id,
    ]);

    $cluster = $run->clusters()->create(['label' => 'dana desa pengelolaan']);

    $cluster->news()->attach($news->id);

    expect($run->clusters()->count())->toBe(1)
        ->and($cluster->news()->first()->is($news))->toBeTrue()
        ->and($news->fresh()->clusters->first()->label)->toBe('dana desa pengelolaan')
        ->and($run->threshold)->toBe('0.30');
});
