<?php

use App\Models\User;

it('redirects guests to the login page', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('protects every internal page from guests', function (string $uri) {
    $this->get($uri)->assertRedirect('/login');
})->with(['/dashboard', '/news', '/analysis', '/trends', '/clustering']);

it('renders the login screen', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('LENTERA')
        ->assertSee('Masuk');
});

it('redirects the root path to the dashboard', function () {
    $this->get('/')->assertRedirect('/dashboard');
});

it('authenticates an admin with valid credentials', function () {
    $user = User::factory()->create(['password' => 'rahasia-123']);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'rahasia-123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create();

    $this->from('/login')
        ->post('/login', [
            'email' => $user->email,
            'password' => 'kata-sandi-salah',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('requires an email and a password', function () {
    $this->from('/login')
        ->post('/login', [])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['email', 'password']);
});

it('throttles login after five failed attempts per minute', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    $this->from('/login')
        ->post('/login', ['email' => $user->email, 'password' => 'salah'])
        ->assertSessionHasErrors('email');

    expect(session('errors')->first('email'))
        ->toContain('Terlalu banyak percobaan masuk');

    $this->assertGuest();
});

it('authenticates a superuser with valid credentials', function () {
    $superuser = User::factory()->superuser()->create(['password' => 'rahasia-123']);

    $this->post('/login', [
        'email' => $superuser->email,
        'password' => 'rahasia-123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($superuser);
});

it('logs out the admin', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
