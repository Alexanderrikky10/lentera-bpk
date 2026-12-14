<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use App\Models\User;

it('shows the dashboard totals from archived news only', function () {
    $admin = User::factory()->create();

    News::factory()->count(3)->create([
        'published_at' => now()->toDateString(),
        'issue_id' => Issue::factory(),
    ]);
    News::factory()->create([
        'published_at' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
        'issue_id' => Issue::factory(),
    ]);
    News::factory()->create(['issue_id' => null, 'published_at' => now()->toDateString()]);
    News::factory()->create([
        'published_at' => now()->toDateString(),
        'issue_id' => Issue::factory(),
    ])->delete();

    $response = $this->actingAs($admin)->get('/dashboard');

    $response->assertOk();

    expect($response->viewData('summary'))
        ->toMatchArray(['total' => 5, 'this_month' => 4, 'media' => 5, 'issues' => 4]);
});

it('filters dashboard metrics by date range, media, category, and issue', function () {
    $admin = User::factory()->create();
    $media = Media::factory()->create();
    $category = Category::factory()->create();
    $issue = Issue::factory()->create();

    News::factory()->create([
        'media_id' => $media->id,
        'category_id' => $category->id,
        'issue_id' => $issue->id,
        'published_at' => '2026-03-10',
    ]);
    News::factory()->create(['published_at' => '2026-05-20']);

    $total = fn (string $query) => $this->actingAs($admin)
        ->get('/dashboard?'.$query)
        ->viewData('summary')['total'];

    expect($total('media_id='.$media->id))->toBe(1)
        ->and($total('category_id='.$category->id))->toBe(1)
        ->and($total('issue_id='.$issue->id))->toBe(1)
        ->and($total('date_from=2026-05-01&date_to=2026-05-31'))->toBe(1)
        ->and($total('date_from=2026-01-01&date_to=2026-12-31'))->toBe(2);
});

it('builds a twelve month series ending with the current month', function () {
    $admin = User::factory()->create();

    News::factory()->count(2)->create(['published_at' => now()->startOfMonth()->toDateString()]);
    News::factory()->create(['published_at' => now()->subMonths(2)->startOfMonth()->toDateString()]);

    $monthly = $this->actingAs($admin)->get('/dashboard')->viewData('monthly');

    expect($monthly['labels'])->toHaveCount(12)
        ->and($monthly['totals'])->toHaveCount(12)
        ->and($monthly['labels'][11])->toBe(now()->translatedFormat('M Y'))
        ->and($monthly['totals'][11])->toBe(2)
        ->and($monthly['totals'][9])->toBe(1)
        ->and(array_sum($monthly['totals']))->toBe(3);
});

it('aggregates the news distribution per category with percentages', function () {
    $admin = User::factory()->create();

    $big = Category::factory()->create(['name' => 'Pemeriksaan Keuangan']);
    $small = Category::factory()->create(['name' => 'Kelembagaan']);

    News::factory()->count(3)->create(['category_id' => $big->id]);
    News::factory()->create(['category_id' => $small->id]);

    $categories = $this->actingAs($admin)->get('/dashboard')->viewData('categoryStats');

    expect($categories)->toHaveCount(2)
        ->and($categories[0]->name)->toBe('Pemeriksaan Keuangan')
        ->and((int) $categories[0]->total)->toBe(3)
        ->and($categories[0]->percentage)->toBe(75.0)
        ->and($categories[1]->percentage)->toBe(25.0);
});

it('lists the top five categories beside the top five media', function () {
    $admin = User::factory()->create();

    foreach (range(1, 6) as $index) {
        $category = Category::factory()->create(['name' => 'Kategori '.$index]);
        News::factory()->count(7 - $index)->create(['category_id' => $category->id]);
    }

    $media = Media::factory()->create(['name' => 'Pontianak Post']);
    News::factory()->create(['media_id' => $media->id]);

    $response = $this->actingAs($admin)->get('/dashboard');

    $response->assertOk()
        ->assertSeeInOrder(['Top 5 Kategori', 'Kategori 1', 'Kategori 2', 'Kategori 3', 'Kategori 4', 'Kategori 5'])
        ->assertSee('Top 5 Media')
        ->assertDontSee('Top 5 Isu');

    expect($response->viewData('categoryStats')->take(5))->toHaveCount(5);
});

it('lists the top issues and media', function () {
    $admin = User::factory()->create();

    $issue = Issue::factory()->create(['name' => 'Dana Desa']);
    $media = Media::factory()->create(['name' => 'Pontianak Post']);

    News::factory()->count(2)->create(['issue_id' => $issue->id, 'media_id' => $media->id]);
    News::factory()->create();

    $response = $this->actingAs($admin)->get('/dashboard');

    expect($response->viewData('issueStats')->first()->name)->toBe('Dana Desa')
        ->and($response->viewData('mediaStats')->first()->name)->toBe('Pontianak Post');
});

it('lists the ten latest news respecting the filters', function () {
    $admin = User::factory()->create();
    $media = Media::factory()->create();

    News::factory()->count(12)->create(['media_id' => $media->id]);
    News::factory()->create(['published_at' => '2020-01-01']);

    $latest = $this->actingAs($admin)->get('/dashboard?media_id='.$media->id)->viewData('latest');

    expect($latest)->toHaveCount(10);
});

it('renders the category chart container when data exists', function () {
    $admin = User::factory()->create();
    News::factory()->create();

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Grafik Kategori Berita')
        ->assertSee('category-chart')
        ->assertSee('trend-chart');
});

it('shows empty states when there is no news', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Belum ada data berita')
        ->assertSee('Belum ada data kategori');
});

it('requires authentication for the dashboard', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});
