<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Buat akun superuser dan admin awal.
     */
    public function run(): void
    {
        $accounts = [
            [
                'role' => Role::Superuser,
                'name' => (string) env('SUPERUSER_NAME', 'Superuser'),
                'username' => strtolower((string) env('SUPERUSER_USERNAME', 'superuser')),
                'email' => (string) env('SUPERUSER_EMAIL', 'superuser@lentera.test'),
                'password' => (string) env('SUPERUSER_PASSWORD', 'password'),
            ],
            [
                'role' => Role::Admin,
                'name' => (string) env('ADMIN_NAME', 'Administrator'),
                'username' => strtolower((string) env('ADMIN_USERNAME', 'admin')),
                'email' => (string) env('ADMIN_EMAIL', 'admin@lentera.test'),
                'password' => (string) env('ADMIN_PASSWORD', 'password'),
            ],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                ],
            );
        }
    }
}
