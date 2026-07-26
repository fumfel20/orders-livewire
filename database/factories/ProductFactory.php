<?php

namespace Database\Factories;

use App\Models\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'product_code' => 'PROD-' . rand(1000, 9999) . '-' . strtoupper(\Illuminate\Support\Str::random(3)),
            'product_description' => 'Sample Product ' . \Illuminate\Support\Str::random(8),
            'length' => rand(10, 500),
            'width' => rand(10, 500),
            'height' => rand(10, 500),
            'price' => rand(100, 100000),
            'product_type_id' => ProductType::inRandomOrder()->first()?->id ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
