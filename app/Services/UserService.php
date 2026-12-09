<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserService
{
    /**
     * Jumlah baris per halaman pada daftar pengguna.
     */
    public const PER_PAGE = 20;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return User::query()
            ->withCount(['news' => fn ($query) => $query->withTrashed()])
            ->when(filled($filters['q'] ?? null), function ($query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';

                $query->where(function ($inner) use ($term): void {
                    $inner->where('name', 'like', $term)
                        ->orWhere('username', 'like', $term)
                        ->orWhere('email', 'like', $term);
                });
            })
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        return User::create([
            'name' => trim((string) $data['name']),
            'username' => Str::lower(trim((string) $data['username'])),
            'email' => Str::lower(trim((string) $data['email'])),
            'password' => (string) $data['password'],
            'role' => Role::from((string) $data['role']),
            'is_active' => true,
        ]);
    }

    /**
     * Ubah akun. Kata sandi hanya diganti bila diisi.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, User $actor, array $data): User
    {
        $role = Role::from((string) $data['role']);

        if ($user->is($actor) && $role !== $user->role) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat mengubah peran akun yang sedang Anda gunakan.',
            ]);
        }

        if ($role !== Role::Superuser && $this->isLastSuperuser($user)) {
            throw ValidationException::withMessages([
                'user' => 'Akun Superuser terakhir tidak dapat diturunkan menjadi Admin.',
            ]);
        }

        if ($role !== Role::Superuser && $this->isLastActiveSuperuser($user)) {
            throw ValidationException::withMessages([
                'user' => 'Superuser aktif terakhir tidak dapat diturunkan menjadi Admin.',
            ]);
        }

        $attributes = [
            'name' => trim((string) $data['name']),
            'username' => Str::lower(trim((string) $data['username'])),
            'email' => Str::lower(trim((string) $data['email'])),
            'role' => $role,
        ];

        if (filled($data['password'] ?? null)) {
            $attributes['password'] = (string) $data['password'];
        }

        $user->update($attributes);

        return $user;
    }

    /**
     * Hapus akun. Ditolak bila akun masih terhubung dengan data arsip/clustering.
     */
    public function delete(User $user, User $actor): void
    {
        if ($user->is($actor)) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.',
            ]);
        }

        $archived = $user->news()->withTrashed()->count();

        if ($archived > 0) {
            throw ValidationException::withMessages([
                'user' => "Akun \"{$user->name}\" sudah mengarsipkan {$archived} berita sehingga tidak bisa dihapus.",
            ]);
        }

        if ($user->clusterRuns()->exists()) {
            throw ValidationException::withMessages([
                'user' => "Akun \"{$user->name}\" tercatat sebagai pembuat hasil clustering terakhir sehingga tidak bisa dihapus.",
            ]);
        }

        if ($this->isLastSuperuser($user)) {
            throw ValidationException::withMessages([
                'user' => 'Akun Superuser terakhir tidak bisa dihapus.',
            ]);
        }

        if ($this->isLastActiveSuperuser($user)) {
            throw ValidationException::withMessages([
                'user' => 'Akun Superuser aktif terakhir tidak bisa dihapus.',
            ]);
        }

        $user->delete();
    }

    /**
     * Aktifkan atau nonaktifkan akun.
     */
    public function setActive(User $user, User $actor, bool $active): User
    {
        if ($user->is($actor)) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat mengubah status akun yang sedang Anda gunakan.',
            ]);
        }

        if (! $active && $this->isLastActiveSuperuser($user)) {
            throw ValidationException::withMessages([
                'user' => 'Akun Superuser aktif terakhir tidak bisa dinonaktifkan.',
            ]);
        }

        $user->update(['is_active' => $active]);

        return $user;
    }

    /**
     * Apakah akun ini satu-satunya Superuser yang tersisa?
     */
    protected function isLastSuperuser(User $user): bool
    {
        return $user->role === Role::Superuser
            && User::where('role', Role::Superuser->value)->count() <= 1;
    }

    /**
     * Apakah akun aktif ini satu-satunya Superuser aktif?
     */
    protected function isLastActiveSuperuser(User $user): bool
    {
        return $user->is_active
            && $user->role === Role::Superuser
            && User::where('role', Role::Superuser->value)->where('is_active', true)->count() <= 1;
    }
}
