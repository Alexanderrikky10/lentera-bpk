<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\News;
use App\Models\User;

it('defaults to monthly granularity and the current year period', function () {
    $admin = User::factory()->create();

    News::factory()->create(['published_at' => now()->startOfYear()->addDays(5)->toDateString()]);

    $response = $this->actingAs($admin)->get('/trends');

    $response->assertOk();

    $trend = $response->viewData('trend');

    expect($response->viewData('granularity'))->toBe('month')
        ->and($trend['from'])->toBe(now()->startOfYear()->toDateString())
        ->and($trend['to'])->toBe(now()->toDateString())
        ->and($trend['current_total'])->toBe(1)
        ->and($trend['labels'])->toHaveCount(now()->month)
        ->and($trend['labels'][0])->toBe(now()->startOfYear()->translatedFormat('M Y'))
        ->and($trend['labels'][count($trend['labels']) - 1])->toBe(now()->translatedFormat('M Y'));
});

it('compares with the previous period of the same length', function () {
    $admin = User::factory()->create();

    News::factory()->count(2)->create(['published_at' => '2026-03-10']);
    News::factory()->create(['published_at' => '2026-02-10']);

    $response = $this->actingAs($admin)->get('/trends?date_from=2026-03-01&date_to=2026-03-31');

    $trend = $response->viewData('trend');

    expect($trend['current_total'])->toBe(2)
        ->and($trend['previous_total'])->toBe(1)
        ->and($trend['previous_from'])->toBe('2026-01-29')
        ->and($trend['previous_to'])->toBe('2026-02-28')
        ->and($response->viewData('change'))->toBe(100.0);
});

it('returns a null change when the previous period is empty', function () {
    $admin = User::factory()->create();

    News::factory()->create(['published_at' => '2026-03-10']);

    $response = $this->actingAs($admin)->get('/trends?date_from=2026-03-01&date_to=2026-03-31');

    expect($response->viewData('change'))->toBeNull();

    $response->assertSee('baru');
});

it('supports daily and weekly granularity', function () {
    $admin = User::factory()->create();

    News::factory()->count(2)->create(['published_at' => '2026-03-10']);

    $daily = $this->actingAs($admin)->get('/trends?granularity=day&date_from=2026-03-08&date_to=2026-03-12');
    $weekly = $this->actingAs($admin)->get('/trends?granularity=week&date_from=2026-03-01&date_to=2026-03-31');

    $dailyTrend = $daily->viewData('trend');
    $weeklyTrend = $weekly->viewData('trend');

    expect($dailyTrend['labels'])->toHaveCount(5)
        ->and($dailyTrend['labels'][2])->toBe('10 Mar')
        ->and($dailyTrend['current'][2])->toBe(2)
        ->and(array_sum($dailyTrend['current']))->toBe(2)
        ->and($weeklyTrend['current_total'])->toBe(2)
        ->and($weeklyTrend['labels'][0])->toStartWith('Mgg ');
});

it('filters the trend by category and issue', function () {
    $admin = User::factory()->create();

    $category = Category::factory()->create();
    $issue = Issue::factory()->create();

    News::factory()->create([
        'category_id' => $category->id,
        'issue_id' => $issue->id,
        'published_at' => '2026-03-10',
    ]);
    News::factory()->create(['published_at' => '2026-03-11']);

    $byCategory = $this->actingAs($admin)->get('/trends?date_from=2026-03-01&date_to=2026-03-31&category_id='.$category->id);
    $byIssue = $this->actingAs($admin)->get('/trends?date_from=2026-03-01&date_to=2026-03-31&issue_id='.$issue->id);

    expect($byCategory->viewData('trend')['current_total'])->toBe(1)
        ->and($byIssue->viewData('trend')['current_total'])->toBe(1);
});

it('ranks the five categories with the biggest growth', function () {
    $admin = User::factory()->create();

    $rising = Category::factory()->create(['name' => 'Pemeriksaan Keuangan']);
    $steady = Category::factory()->create(['name' => 'Kelembagaan']);
    $fresh = Category::factory()->create(['name' => 'Baru Muncul']);

    News::factory()->count(3)->create(['category_id' => $rising->id, 'published_at' => '2026-03-10']);
    News::factory()->create(['category_id' => $rising->id, 'published_at' => '2026-02-10']);
    News::factory()->count(2)->create(['category_id' => $steady->id, 'published_at' => '2026-03-11']);
    News::factory()->count(2)->create(['category_id' => $steady->id, 'published_at' => '2026-02-11']);
    News::factory()->create(['category_id' => $fresh->id, 'published_at' => '2026-03-20']);

    $response = $this->actingAs($admin)
        ->get('/trends?date_from=2026-03-01&date_to=2026-03-31');

    $growth = $response->viewData('categoryGrowth');

    $response->assertSee('5 Kategori dengan Kenaikan Terbesar')
        ->assertDontSee('5 Isu dengan Kenaikan Terbesar');

    expect($growth)->toHaveCount(3)
        ->and($growth->first()->name)->toBe('Pemeriksaan Keuangan')
        ->and((int) $growth->first()->total)->toBe(3)
        ->and((int) $growth->first()->previous)->toBe(1)
        ->and((int) $growth->first()->delta)->toBe(2)
        ->and($growth->first()->percentage)->toBe(200.0)
        ->and($growth->firstWhere('name', 'Baru Muncul')->percentage)->toBeNull()
        ->and($growth->last()->name)->toBe('Kelembagaan')
        ->and($growth->last()->percentage)->toBe(0.0);
});

it('renders zero for an empty period', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->get('/trends?date_from=2030-01-01&date_to=2030-01-31');
    $trend = $response->viewData('trend');

    expect($trend['current_total'])->toBe(0)
        ->and($trend['previous_total'])->toBe(0)
        ->and(array_sum($trend['current']))->toBe(0)
        ->and($response->viewData('peak'))->toBeNull();

    $response->assertSee('nilai 0')
        ->assertSee('Belum ada kategori pada periode ini');
});

it('ignores soft deleted news in the trend', function () {
    $admin = User::factory()->create();

    News::factory()->create(['published_at' => '2026-03-10']);
    News::factory()->create(['published_at' => '2026-03-11'])->delete();

    expect($this->actingAs($admin)
        ->get('/trends?date_from=2026-03-01&date_to=2026-03-31')
        ->viewData('trend')['current_total'])->toBe(1);
});

it('rejects an invalid granularity', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->from('/trends')
        ->get('/trends?granularity=year')
        ->assertRedirect('/trends')
        ->assertSessionHasErrors('granularity');
});

it('requires authentication for the trend page', function () {
    $this->get('/trends')->assertRedirect('/login');
});
