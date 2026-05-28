<?php

namespace Database\Factories;

use App\Models\Category;
use Database\Seeders\Support\VietnameseCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $base = fake()->randomElement(VietnameseCatalog::categoryNames());

        return [
            'name' => $base.' — '.fake()->unique()->bothify('??###'),
            'description' => fake()->optional(0.85)->realText(80),
        ];
    }
}
