<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'content' => fake()->paragraph(4),
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'is_published' => true,
            'published_at' => now(),
        ];
    }
}
