<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = strtoupper(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => 'VD-' . strtoupper(Str::random(6)),
            'subtitle' => 'Heavyweight Architectural Silhouette',
            'description' => fake()->paragraph(3),
            'details' => "100% Organic Heavyweight Cotton\nGarment-dyed vintage finish\nMade in small batches",
            'price' => fake()->randomFloat(2, 55, 340),
            'compare_at_price' => null,
            'collection_name' => 'AUTUMN / WINTER ARCHIVE',
            'is_new_arrival' => fake()->boolean(40),
            'is_best_seller' => fake()->boolean(30),
            'is_limited_edition' => fake()->boolean(20),
            'is_featured' => true,
            'is_active' => true,
            'popularity_score' => fake()->numberBetween(10, 500),
        ];
    }
}
