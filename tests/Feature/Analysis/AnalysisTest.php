<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('defaults to the current year period', function () {
    $admin = User::factory()->create();

    News::factory()->create(['published_at' => now()->startOfYear()->addDays(2)->toDateString()]);
    News::factory()->create(['published_at' => now()->subYearNoOverflow()->endOfYear()->toDateString()]);

    $response = $this->actingAs($admin)->get('/analysis');

    $response->assertOk();

    expect($response->viewData('total'))->toBe(1)
        ->and($response->viewData('filters')['date_from'])->toBe(now()->startOfYear()->toDateString())
        ->and($response->viewData('filters')['date_to'])->toBe(now()->toDateString());
});

it('ranks categories, issues, and media with counts and percentages', function () {
    $admin = User::factory()->create();

    $mainCategory = Category::factory()->create(['name' => 'Pemeriksaan Keuangan']);
    $otherCategory = Category::factory()->create(['name' => 'Kelembagaan']);
    $issue = Issue::factory()->create(['name' => 'Dana Desa']);
    $media = Media::factory()->create(['name' => 'Pontianak Post']);

    News::factory()->count(3)->create([
        'category_id' => $mainCategory->id,
        'issue_id' => $issue->id,
        'media_id' => $media->id,
        'published_at' => now()->toDateString(),
    ]);
    News::factory()->create([
        'category_id' => $otherCategory->id,
        'issue_id' => null,
        'published_at' => now()->toDateString(),
    ]);

    $response = $this->actingAs($admin)->get('/analysis');
    $categories = $response->viewData('categoryStats');

    expect($response->viewData('total'))->toBe(4)
        ->and($categories[0]->name)->toBe('Pemeriksaan Keuangan')
        ->and((int) $categories[0]->total)->toBe(3)
        ->and($categories[0]->percentage)->toBe(75.0)
        ->and((int) $categories[1]->total)->toBe(1)
        ->and($categories[1]->percentage)->toBe(25.0)
        ->and($response->viewData('issueStats')[0]->name)->toBe('Dana Desa')
        ->and($response->viewData('mediaStats')[0]->name)->toBe('Pontianak Post')
        ->and($response->viewData('newsWithoutIssue'))->toBe(1);
});

it('renders the issue ranking as a doughnut chart', function () {
    $admin = User::factory()->create();
    $issue = Issue::factory()->create(['name' => 'Dana Desa']);

    News::factory()->create([
        'issue_id' => $issue->id,
        'published_at' => now()->toDateString(),
    ]);

    $this->actingAs($admin)
        ->get('/analysis')
        ->assertOk()
        ->assertSee('Peringkat Isu')
        ->assertSee('issue-chart')
        ->assertSee('Dana Desa')
        ->assertDontSee('Belum ada isu');
});

it('links every ranking row to the filtered archive', function () {
    $admin = User::factory()->create();
    $issue = Issue::factory()->create(['name' => 'Dana Desa']);

    News::factory()->create([
        'issue_id' => $issue->id,
        'published_at' => now()->toDateString(),
    ]);

    $response = $this->actingAs($admin)->get('/analysis');

    $expected = route('news.index', [
        'date_from' => now()->startOfYear()->toDateString(),
        'date_to' => now()->toDateString(),
        'issue_id' => $issue->id,
    ]);

    $response->assertSee($expected);
});

it('respects an explicit period', function () {
    $admin = User::factory()->create();

    News::factory()->create(['published_at' => '2026-03-10']);
    News::factory()->create(['published_at' => '2026-07-10']);

    $response = $this->actingAs($admin)->get('/analysis?date_from=2026-03-01&date_to=2026-03-31');

    expect($response->viewData('total'))->toBe(1);
});

it('shows an empty state when the period has no news', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/analysis?date_from=2030-01-01&date_to=2030-01-31')
        ->assertOk()
        ->assertSee('Belum ada berita pada periode ini');
});

it('rejects a reversed period', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->from('/analysis')
        ->get('/analysis?date_from=2026-05-01&date_to=2026-04-01')
        ->assertRedirect('/analysis')
        ->assertSessionHasErrors('date_to');
});

it('ignores soft deleted news', function () {
    $admin = User::factory()->create();

    News::factory()->create(['published_at' => now()->toDateString()]);
    News::factory()->create(['published_at' => now()->toDateString()])->delete();

    expect($this->actingAs($admin)->get('/analysis')->viewData('total'))->toBe(1);
});

it('requires authentication for the analysis page', function () {
    $this->get('/analysis')->assertRedirect('/login');
});
