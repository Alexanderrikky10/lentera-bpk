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
        ->assertSee('Masuk')
        ->assertSee('Username');
});

it('shows a fill-in reminder for every field on the login form', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Kolom bertanda')
        ->assertSee('Wajib diisi. Tulis username akun yang diberikan Superuser (bukan email), maksimal 50 karakter.')
        ->assertSee('Wajib diisi. Tulis kata sandi akun Anda; klik ikon mata untuk melihat isinya.');
});

it('renders the public landing page at the root path', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('LENTERA')
        ->assertSee('Lensa Tren dan Analisis Pemberitaan')
        ->assertSee('BPK RI Perwakilan Provinsi Kalimantan Barat')
        ->assertSee('Masuk sebagai Admin atau Superuser')
        ->assertDontSee('Backend belum terhubung');
});

it('authenticates an admin with a valid username', function () {
    $user = User::factory()->create(['password' => 'rahasia-123']);

    $response = $this->post('/login', [
        'username' => $user->username,
        'password' => 'rahasia-123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('matches the username case-insensitively and trims spaces', function () {
    $user = User::factory()->create(['password' => 'rahasia-123']);

    $this->post('/login', [
        'username' => '  '.strtoupper($user->username).'  ',
        'password' => 'rahasia-123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create();

    $this->from('/login')
        ->post('/login', [
            'username' => $user->username,
            'password' => 'kata-sandi-salah',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

it('does not authenticate with an email address', function () {
    $user = User::factory()->create(['password' => 'rahasia-123']);

    $this->from('/login')
        ->post('/login', [
            'username' => $user->email,
            'password' => 'rahasia-123',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

it('requires a username and a password', function () {
    $this->from('/login')
        ->post('/login', [])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['username', 'password']);
});

it('throttles login after five failed attempts per minute', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->from('/login')
            ->post('/login', ['username' => $user->username, 'password' => 'salah'])
            ->assertSessionHasErrors('username');
    }

    $this->from('/login')
        ->post('/login', ['username' => $user->username, 'password' => 'salah'])
        ->assertSessionHasErrors('username');

    expect(session('errors')->first('username'))
        ->toContain('Terlalu banyak percobaan masuk');

    $this->assertGuest();
});

it('authenticates a superuser with valid credentials', function () {
    $superuser = User::factory()->superuser()->create(['password' => 'rahasia-123']);

    $this->post('/login', [
        'username' => $superuser->username,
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
