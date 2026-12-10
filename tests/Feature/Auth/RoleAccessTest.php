<?php

use App\Enums\Role;
use App\Models\User;

it('lets a superuser open the user management area', function () {
    $superuser = User::factory()->superuser()->create();

    $this->actingAs($superuser)
        ->get('/users')
        ->assertOk()
        ->assertSee('Pengguna');
});

it('forbids an admin from opening the user management area', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/users')
        ->assertForbidden();
});

it('redirects guests from the user management area to the login page', function () {
    $this->get('/users')->assertRedirect('/login');
});

it('shows the user management menu only to superusers', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    $this->actingAs($superuser)->get('/dashboard')->assertSee('Pengguna');
    $this->actingAs($admin)->get('/dashboard')->assertDontSee('Pengguna');
});

it('shows the signed in account under the sidebar brand', function () {
    $admin = User::factory()->create(['name' => 'Admin Sidebar', 'username' => 'admin.sidebar']);

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Masuk sebagai')
        ->assertSee('Admin Sidebar')
        ->assertSee('Admin');
});

it('casts the role to the Role enum', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    expect($superuser->role)->toBe(Role::Superuser)
        ->and($admin->role)->toBe(Role::Admin)
        ->and($superuser->isSuperuser())->toBeTrue()
        ->and($admin->isAdmin())->toBeTrue()
        ->and($admin->isSuperuser())->toBeFalse();
});
