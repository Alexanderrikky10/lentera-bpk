<?php

use App\Enums\Role;
use App\Models\ClusterRun;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Payload form Tambah/Ubah Pengguna yang valid.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function accountPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Siti Aminah',
        'username' => 'siti.aminah',
        'email' => 'siti@lentera.test',
        'role' => 'admin',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ], $overrides);
}

it('lists accounts with username, email, and role', function () {
    $superuser = User::factory()->superuser()->create(['name' => 'Super User', 'username' => 'superuser']);
    User::factory()->create(['name' => 'Admin Satu', 'username' => 'admin1', 'email' => 'admin1@lentera.test']);

    $this->actingAs($superuser)
        ->get('/users')
        ->assertOk()
        ->assertSee('Super User')
        ->assertSee('superuser')
        ->assertSee('Admin Satu')
        ->assertSee('admin1@lentera.test')
        ->assertSee('Superuser')
        ->assertSee('Admin');
});

it('searches accounts by name, username, or email', function (string $term) {
    $superuser = User::factory()->superuser()->create(['name' => 'Super User', 'username' => 'superuser', 'email' => 'superuser@lentera.test']);
    User::factory()->create(['name' => 'Budi Santoso', 'username' => 'budi', 'email' => 'budi@lentera.test']);
    User::factory()->create(['name' => 'Sari Dewi', 'username' => 'sari', 'email' => 'sari@lentera.test']);

    $this->actingAs($superuser)
        ->get('/users?q='.$term)
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertDontSee('Sari Dewi');
})->with(['budi', 'budi@lentera.test']);

it('renders the create and edit forms', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create(['name' => 'Admin Satu', 'username' => 'admin1']);

    $this->actingAs($superuser)
        ->get('/users/create')
        ->assertOk()
        ->assertSee('Tambah Pengguna')
        ->assertSee('Nama pengguna')
        ->assertSee('Ulangi kata sandi');

    $this->actingAs($superuser)
        ->get(route('users.edit', $admin))
        ->assertOk()
        ->assertSee('Ubah Pengguna')
        ->assertSee('admin1')
        ->assertSee('Kosongkan bila tidak ingin mengubah kata sandi.');
});

it('lets a superuser create an account with normalized identity fields', function () {
    $superuser = User::factory()->superuser()->create();

    $this->actingAs($superuser)
        ->post('/users', accountPayload([
            'name' => '  Siti Aminah ',
            'username' => '  Siti.A  ',
            'email' => 'Siti@Lentera.test',
        ]))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status', 'Akun berhasil ditambahkan.');

    $created = User::where('username', 'siti.a')->firstOrFail();

    expect($created->name)->toBe('Siti Aminah')
        ->and($created->email)->toBe('siti@lentera.test')
        ->and($created->role)->toBe(Role::Admin)
        ->and($created->password)->not->toBe('rahasia123')
        ->and(Hash::check('rahasia123', $created->password))->toBeTrue();
});

it('rejects a duplicate username or email', function (string $field) {
    $superuser = User::factory()->superuser()->create();
    User::factory()->create(['username' => 'dipakai', 'email' => 'dipakai@lentera.test']);

    $payload = accountPayload([
        'username' => $field === 'username' ? 'dipakai' : 'baru',
        'email' => $field === 'email' ? 'dipakai@lentera.test' : 'baru@lentera.test',
    ]);

    $this->actingAs($superuser)
        ->post('/users', $payload)
        ->assertSessionHasErrors($field);
})->with(['username', 'email']);

it('validates the account input', function (array $overrides, string $field) {
    $superuser = User::factory()->superuser()->create();

    $this->actingAs($superuser)
        ->post('/users', accountPayload($overrides))
        ->assertSessionHasErrors($field);
})->with([
    'nama kosong' => [['name' => ''], 'name'],
    'username kosong' => [['username' => ''], 'username'],
    'username terlalu pendek' => [['username' => 'ab'], 'username'],
    'username berisi spasi' => [['username' => 'dua kata'], 'username'],
    'email tidak valid' => [['email' => 'bukan-email'], 'email'],
    'peran tidak dikenal' => [['role' => 'pemantau'], 'role'],
    'kata sandi terlalu pendek' => [['password' => 'pendek', 'password_confirmation' => 'pendek'], 'password'],
    'konfirmasi kata sandi tidak cocok' => [['password_confirmation' => 'beda12345'], 'password'],
]);

it('updates an account without touching the password when it is left empty', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create(['username' => 'admin1', 'email' => 'admin1@lentera.test']);
    $oldHash = $admin->password;

    $this->actingAs($superuser)
        ->put(route('users.update', $admin), accountPayload([
            'name' => 'Admin Baru',
            'username' => 'admin.baru',
            'email' => 'admin.baru@lentera.test',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ]))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status', 'Akun berhasil diperbarui.');

    $admin->refresh();

    expect($admin->name)->toBe('Admin Baru')
        ->and($admin->username)->toBe('admin.baru')
        ->and($admin->email)->toBe('admin.baru@lentera.test')
        ->and($admin->password)->toBe($oldHash);
});

it('updates the password when a new one is filled', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    $this->actingAs($superuser)
        ->put(route('users.update', $admin), accountPayload([
            'username' => $admin->username,
            'email' => $admin->email,
            'password' => 'sandi.baru123',
            'password_confirmation' => 'sandi.baru123',
        ]))
        ->assertRedirect(route('users.index'));

    expect(Hash::check('sandi.baru123', $admin->fresh()->password))->toBeTrue();
});

it('ignores the account itself when checking unique username and email', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create(['username' => 'admin1', 'email' => 'admin1@lentera.test']);

    $this->actingAs($superuser)
        ->put(route('users.update', $admin), accountPayload([
            'name' => 'Admin Diperbarui',
            'username' => 'admin1',
            'email' => 'admin1@lentera.test',
            'password' => null,
            'password_confirmation' => null,
        ]))
        ->assertRedirect(route('users.index'))
        ->assertSessionHasNoErrors();

    expect($admin->fresh()->name)->toBe('Admin Diperbarui');
});

it('forbids a superuser from changing the role of their own account', function () {
    $superuser = User::factory()->superuser()->create(['username' => 'superuser']);

    $this->actingAs($superuser)
        ->from(route('users.edit', $superuser))
        ->put(route('users.update', $superuser), accountPayload([
            'username' => 'superuser',
            'email' => $superuser->email,
            'role' => 'admin',
        ]))
        ->assertRedirect(route('users.edit', $superuser))
        ->assertSessionHasErrors('user');

    expect($superuser->fresh()->role)->toBe(Role::Superuser);
});

it('counts archived news including deleted ones on the account list', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create(['name' => 'Admin Arsip', 'username' => 'admin.arsip']);

    News::factory()->create(['created_by' => $admin->id])->delete();

    $this->actingAs($superuser)
        ->get('/users?q=admin.arsip')
        ->assertOk()
        ->assertSee('1 berita');
});

it('deletes an account that has no archived data', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    $this->actingAs($superuser)
        ->delete(route('users.destroy', $admin))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('status', 'Akun berhasil dihapus.');

    expect(User::find($admin->id))->toBeNull();
});

it('refuses to delete the account currently in use', function () {
    $superuser = User::factory()->superuser()->create();

    $this->actingAs($superuser)
        ->from('/users')
        ->delete(route('users.destroy', $superuser))
        ->assertRedirect('/users')
        ->assertSessionHasErrors('user');

    expect(User::find($superuser->id))->not->toBeNull();
});

it('refuses to delete an account that archived news, including deleted news', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    News::factory()->create(['created_by' => $admin->id])->delete();

    $this->actingAs($superuser)
        ->from('/users')
        ->delete(route('users.destroy', $admin))
        ->assertRedirect('/users')
        ->assertSessionHasErrors('user');

    expect(session('errors')->first('user'))->toContain('sudah mengarsipkan')
        ->and(User::find($admin->id))->not->toBeNull();
});

it('refuses to delete an account that created the last clustering result', function () {
    $superuser = User::factory()->superuser()->create();
    $admin = User::factory()->create();

    ClusterRun::create([
        'date_from' => now()->subWeek()->toDateString(),
        'date_to' => now()->toDateString(),
        'threshold' => 0.3,
        'created_by' => $admin->id,
    ]);

    $this->actingAs($superuser)
        ->from('/users')
        ->delete(route('users.destroy', $admin))
        ->assertRedirect('/users')
        ->assertSessionHasErrors('user');

    expect(session('errors')->first('user'))->toContain('clustering')
        ->and(User::find($admin->id))->not->toBeNull();
});

it('forbids admins from every user management action', function () {
    $admin = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($admin)->get('/users')->assertForbidden();
    $this->actingAs($admin)->get('/users/create')->assertForbidden();
    $this->actingAs($admin)->post('/users', accountPayload())->assertForbidden();
    $this->actingAs($admin)->get(route('users.edit', $other))->assertForbidden();
    $this->actingAs($admin)->put(route('users.update', $other), accountPayload())->assertForbidden();
    $this->actingAs($admin)->delete(route('users.destroy', $other))->assertForbidden();
});

it('requires authentication for user management pages', function () {
    $this->get('/users')->assertRedirect('/login');
    $this->get('/users/create')->assertRedirect('/login');
    $this->post('/users', accountPayload())->assertRedirect('/login');
    $this->delete('/users/1')->assertRedirect('/login');
});
