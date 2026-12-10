<?php

namespace Database\Factories;

use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LensaDocument>
 */
class LensaDocumentFactory extends Factory
{
    protected $model = LensaDocument::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lensa_folder_id' => LensaFolder::factory(),
            'lensa_category_id' => LensaCategory::factory(),
            'name' => Str::title(fake()->words(3, true)),
            'activity_date' => now()->toDateString(),
            'description' => fake()->sentence(10),
            'media_type' => 'image',
            'file_path' => 'lensa/dummy/'.fake()->uuid().'.jpg',
            'file_name' => 'dokumentasi.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 204800,
            'created_by' => User::factory(),
        ];
    }

    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'media_type' => 'video',
            'file_path' => 'lensa/dummy/'.fake()->uuid().'.mp4',
            'file_name' => 'dokumentasi.mp4',
            'mime_type' => 'video/mp4',
            'file_size' => 5242880,
        ]);
    }
}
