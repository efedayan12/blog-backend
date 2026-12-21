<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => rtrim(fake()->sentence(6), '.'),
            'content' => fake()->paragraphs(5, true),
            'is_active' => fake()->boolean(80),
            'created_at' => fake()->dateTimeBetween('-6 months'),
        ];
    }
}
