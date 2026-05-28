<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\Support\VietnameseCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->numberBetween(29, 899) * 1000;
        $onSale = fake()->boolean(22);

        return [
            'category_id' => Category::factory(),
            'name' => VietnameseCatalog::randomProductName(),
            'description' => fake()->boolean(92) ? VietnameseCatalog::randomDescription() : null,
            'price' => $price,
            'compare_at_price' => $onSale ? (int) round($price * fake()->randomFloat(2, 1.12, 1.35)) : null,
            'quantity' => fake()->numberBetween(0, 200),
            'image' => null,
            'badge_label' => fake()->optional(0.35)->randomElement(VietnameseCatalog::badgeLabels()),
            'rating_average' => fake()->randomFloat(1, 3.8, 5.0),
            'reviews_count' => fake()->numberBetween(12, 420),
            'highlights' => [
                'Chất liệu bền, phù hợp dùng hằng ngày',
                'Bao bì nguyên seal, dễ bảo quản',
                'Đổi trả trong 7 ngày nếu lỗi nhà sản xuất',
            ],
            'gallery' => [],
            'status' => true,
        ];
    }
}
