<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Supplier>
 */
class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company().' Supplies',
            'phone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'cuit' => fake()->numerify('##-########-#'),
            'payment_terms_days' => fake()->randomElement([7, 15, 30]),
            'balance' => 0,
            'is_active' => true,
            'notes' => null,
        ];
    }
}
