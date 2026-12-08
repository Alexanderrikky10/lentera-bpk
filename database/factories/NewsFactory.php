<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $url = 'https://example.test/berita/'.fake()->unique()->slug(3);

        return [
            'title' => fake()->sentence(8),
            'media_id' => Media::factory(),
            'category_id' => Category::factory(),
            'issue_id' => null,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'url' => $url,
            'url_hash' => hash('sha256', $url),
            'summary' => fake()->paragraph(3),
            'created_by' => User::factory(),
        ];
    }
}
