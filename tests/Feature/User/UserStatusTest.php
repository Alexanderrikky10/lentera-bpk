<?php

use App\Models\User;
use App\Services\UserService;
use Illuminate\Validation\ValidationException;

it('creates accounts as active by default', function () {
    expect(User::factory()->create()->is_active)->toBeTrue()
        ->and(User::factory()->inactive()->create()->is_active)->toBeFalse();
});

it('lets a superuser deactivate and reactivate an admin account', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    $this->actingAs($superuser)
        ->patch(route('users.status', $admin), ['is_active' => 0])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status', 'Akun berhasil dinonaktifkan.');

    expect($admin->fresh()->is_active)->toBeFalse();

    $this->actingAs($superuser)
        ->patch(route('users.status', $admin), ['is_active' => 1])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status', 'Akun berhasil diaktifkan.');

    expect($admin->fresh()->is_active)->toBeTrue();
});

it('refuses to change the status of the account currently in use', function () {
    $superuser = User::factory()->superuser()->create();

    $this->actingAs($superuser)
        ->from('/users')
        ->patch(route('users.status', $superuser), ['is_active' => 0])
        ->assertRedirect('/users')
        ->assertSessionHasErrors('user');

    expect($superuser->fresh()->is_active)->toBeTrue();
});

it('refuses to deactivate the last active superuser', function () {
    $superuser = User::factory()->superuser()->create();
    $actor = User::factory()->create();

    expect(fn () => app(UserService::class)->setActive($superuser, $actor, false))
        ->toThrow(ValidationException::class);

    expect($superuser->fresh()->is_active)->toBeTrue();
});

it('blocks a deactivated account from logging in', function () {
    $user = User::factory()->inactive()->create(['password' => 'rahasia-123']);

    $this->from('/login')
        ->post('/login', [
            'username' => $user->username,
            'password' => 'rahasia-123',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('username');

    expect(session('errors')->first('username'))->toContain('dinonaktifkan');

    $this->assertGuest();
});

it('revokes the session of an account that was deactivated', function () {
    $user = User::factory()->inactive()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect('/login');

    $this->assertGuest();
});

it('keeps active accounts signed in', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertOk();
});

it('shows the account status and toggle actions on the account list', function () {
    $superuser = User::factory()->superuser()->create();
    User::factory()->create(['name' => 'Admin Aktif', 'username' => 'admin.aktif']);
    User::factory()->inactive()->create(['name' => 'Admin Nonaktif', 'username' => 'admin.nonaktif']);

    $this->actingAs($superuser)
        ->get('/users')
        ->assertOk()
        ->assertSee('Aktif')
        ->assertSee('Nonaktif')
        ->assertSee('Nonaktifkan')
        ->assertSee('Aktifkan');
});

it('forbids admins from changing account status', function () {
    $admin = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('users.status', $other), ['is_active' => 0])
        ->assertForbidden();

    expect($other->fresh()->is_active)->toBeTrue();
});

it('requires authentication to change account status', function () {
    $other = User::factory()->create();

    $this->patch(route('users.status', $other), ['is_active' => 0])
        ->assertRedirect('/login');
});

it('validates the status payload', function (array $payload) {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    $this->actingAs($superuser)
        ->patch(route('users.status', $admin), $payload)
        ->assertSessionHasErrors('is_active');

    expect($admin->fresh()->is_active)->toBeTrue();
})->with([
    'kosong' => [[]],
    'bukan boolean' => [['is_active' => 'mungkin']],
]);
