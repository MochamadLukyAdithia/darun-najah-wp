<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Article;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'writer' => fake()->name(),
            'publisher' => fake()->company(),
            'published_date' => fake()->date(),
            'article' => 'https://example.com/articles/' . $this->faker->uuid() . '.pdf',
        ];
    }
}
