<?php

namespace Database\Factories;

use App\Models\SalesRoute;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SalesRoute>
 */
class SalesRouteFactory extends Factory
{
    protected $model = SalesRoute::class;

    public function definition(): array
    {
        return [
            'seller_id' => Seller::factory(),
            'name' => 'Route '.fake()->dayOfWeek(),
            'day_of_week' => fake()->numberBetween(0, 6),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
