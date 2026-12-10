<?php

namespace Database\Factories;

use App\Models\LensaFolder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LensaFolder>
 */
class LensaFolderFactory extends Factory
{
    protected $model = LensaFolder::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'year' => (int) now()->year,
            'month' => (int) now()->month,
            'title' => Str::title(fake()->unique()->words(3, true)),
            'description' => fake()->sentence(12),
            'created_by' => User::factory(),
        ];
    }
}
