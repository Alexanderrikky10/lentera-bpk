<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin awal (satu-satunya peran di aplikasi ini).
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => (string) env('ADMIN_EMAIL', 'admin@lentera.test')],
            [
                'name' => (string) env('ADMIN_NAME', 'Administrator'),
                'password' => (string) env('ADMIN_PASSWORD', 'password'),
            ],
        );
    }
}
