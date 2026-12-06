<?php

namespace Database\Factories;

use App\Models\Product;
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
        return [
            'name' => fake()->words(2, true),
            'stock' => fake()->numberBetween(0, 100),
            'price' => fake()->numberBetween(1000, 100000),
            'image_path' => 'products/example.jpg',
        ];
    }
}
