<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

it('renders the 404 page for an unknown url', function () {
    $this->get('/halaman-yang-tidak-ada')
        ->assertNotFound()
        ->assertSee('Halaman tidak ditemukan')
        ->assertSee('404')
        ->assertSee('Ke beranda');
});

it('renders the 403 page when the role is not allowed', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/users')
        ->assertForbidden()
        ->assertSee('Akses ditolak')
        ->assertSee('403');
});

it('renders the 419 page when the security token expired', function () {
    $html = view('errors.419')->render();

    expect($html)
        ->toContain('Sesi Anda berakhir')
        ->toContain('419')
        ->toContain('LENTERA');
});

it('renders the 429 page when a route is rate limited', function () {
    Route::middleware(['web', 'throttle:1,1'])->get('/uji-429', fn () => response('ok'));

    $this->get('/uji-429')->assertOk();

    $this->get('/uji-429')
        ->assertStatus(429)
        ->assertSee('Terlalu banyak permintaan')
        ->assertSee('429');
});

it('renders the 500 page without exposing the exception message', function () {
    config(['app.debug' => false]);

    Route::middleware('web')->get('/uji-500', function () {
        throw new RuntimeException('pesan-rahasia-server');
    });

    $this->get('/uji-500')
        ->assertStatus(500)
        ->assertSee('Terjadi kesalahan pada server')
        ->assertSee('500')
        ->assertDontSee('pesan-rahasia-server');
});

it('renders the 503 page when the service is unavailable', function () {
    Route::middleware('web')->get('/uji-503', fn () => abort(503));

    $this->get('/uji-503')
        ->assertStatus(503)
        ->assertSee('Layanan sedang tidak tersedia')
        ->assertSee('Coba lagi');
});
