<?php

use App\Models\Category;
use App\Models\User;

it('uses the Pontianak timezone and Indonesian locale', function () {
    expect(config('app.timezone'))->toBe('Asia/Pontianak')
        ->and(config('app.locale'))->toBe('id');
});

it('seeds the single admin account and the default categories', function () {
    $this->seed();

    expect(User::count())->toBe(1)
        ->and(User::first()->email)->toBe(env('ADMIN_EMAIL', 'admin@lentera.test'))
        ->and(Category::count())->toBe(5)
        ->and(Category::pluck('name')->all())->toContain('Pemeriksaan Keuangan', 'PDTT', 'Lainnya');
});

it('keeps seeding idempotent', function () {
    $this->seed();
    $this->seed();

    expect(User::count())->toBe(1)
        ->and(Category::count())->toBe(5);
});
