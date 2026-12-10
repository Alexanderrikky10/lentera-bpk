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
        ->and(User::where('username', env('SUPERUSER_USERNAME', 'superuser'))->first()?->isSuperuser())->toBeTrue()
        ->and(User::where('username', env('ADMIN_USERNAME', 'admin'))->first()?->isAdmin())->toBeTrue()
        ->and(Category::count())->toBe(8)
        ->and(Category::pluck('name')->all())->toContain(
            'Pemeriksaan',
            'Kegiatan BPK',
            'Hasil Pemeriksaan',
            'Pengelolaan Keuangan Daerah',
            'Kelembagaan dan Edukasi Publik',
            'Sumber Berita',
            'Pengaduan Masyarakat',
            'Sosial Media',
        );
});

it('keeps seeding idempotent', function () {
    $this->seed();
    $this->seed();

    expect(User::count())->toBe(2)
        ->and(Category::count())->toBe(8);
});
