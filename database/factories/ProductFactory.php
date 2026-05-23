<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name.'-'.fake()->unique()->numerify('####')),
            'sku' => 'SKU-'.fake()->unique()->numerify('######'),
            'description' => fake()->optional()->sentence(),
            'purchase_price' => fake()->randomFloat(2, 1, 500),
            'sale_price' => fake()->randomFloat(2, 2, 800),
            'stock' => fake()->randomFloat(4, 0, 1000),
            'min_stock' => fake()->randomFloat(4, 0, 50),
            'unit' => 'unit',
            'is_active' => true,
        ];
    }
}
