<?php

use App\Enums\Role;
use App\Models\Category;
use App\Models\User;

it('uses the Pontianak timezone and Indonesian locale', function () {
    expect(config('app.timezone'))->toBe('Asia/Pontianak')
        ->and(config('app.locale'))->toBe('id');
});

it('seeds one superuser and one admin account plus the default categories', function () {
    $this->seed();

    expect(User::count())->toBe(2)
        ->and(User::where('role', Role::Superuser->value)->count())->toBe(1)
        ->and(User::where('role', Role::Admin->value)->count())->toBe(1)
        ->and(User::where('email', env('SUPERUSER_EMAIL', 'superuser@lentera.test'))->first()?->isSuperuser())->toBeTrue()
        ->and(User::where('email', env('ADMIN_EMAIL', 'admin@lentera.test'))->first()?->isAdmin())->toBeTrue()
        ->and(Category::count())->toBe(5)
        ->and(Category::pluck('name')->all())->toContain('Pemeriksaan Keuangan', 'PDTT', 'Lainnya');
});

it('keeps seeding idempotent', function () {
    $this->seed();
    $this->seed();

    expect(User::count())->toBe(2)
        ->and(Category::count())->toBe(5);
});
