<?php

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use Database\Seeders\LocalSampleSeeder;

it('creates three local sample news items owned by the admin account', function () {
    $this->seed();
    $this->seed(LocalSampleSeeder::class);

    $admin = User::where('username', env('ADMIN_USERNAME', 'admin'))->firstOrFail();

    expect(News::count())->toBe(3)
        ->and(News::where('created_by', $admin->id)->count())->toBe(3)
        ->and(News::pluck('title')->all())->toContain('BPK Temukan Ketidakpatuhan Pengelolaan Dana Desa di Kubu Raya')
        ->and(Media::count())->toBe(3)
        ->and(Issue::count())->toBe(3)
        ->and(Category::count())->toBe(8);
});

it('does not create sample data in the production environment', function () {
    $this->seed();
    $this->app->detectEnvironment(fn () => 'production');

    $this->artisan('db:seed', [
        '--class' => LocalSampleSeeder::class,
        '--force' => true,
    ])->assertSuccessful();

    expect(News::withTrashed()->count())->toBe(0)
        ->and(Media::count())->toBe(0)
        ->and(Issue::count())->toBe(0)
        ->and(User::count())->toBe(2);
});

it('can be run repeatedly without duplicating sample news', function () {
    $this->seed();
    $this->seed(LocalSampleSeeder::class);
    $this->seed(LocalSampleSeeder::class);

    expect(News::withTrashed()->count())->toBe(3)
        ->and(Media::count())->toBe(3)
        ->and(Issue::count())->toBe(3);
});

it('is not called by the default database seeder', function () {
    $this->seed();

    expect(News::withTrashed()->count())->toBe(0)
        ->and(Media::count())->toBe(0)
        ->and(Issue::count())->toBe(0)
        ->and(User::count())->toBe(2)
        ->and(Category::count())->toBe(8);
});

it('skips sample data when no account exists yet', function () {
    $this->seed(LocalSampleSeeder::class);

    expect(News::withTrashed()->count())->toBe(0)
        ->and(Category::count())->toBe(0);
});
