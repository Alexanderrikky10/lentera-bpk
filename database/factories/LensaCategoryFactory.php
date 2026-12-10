<?php

namespace Database\Factories;

use App\Models\LensaCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LensaCategory>
 */
class LensaCategoryFactory extends Factory
{
    protected $model = LensaCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => Str::title(fake()->unique()->words(2, true)),
        ];
    }
}
