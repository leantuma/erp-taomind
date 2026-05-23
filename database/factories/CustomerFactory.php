<?php

namespace Database\Factories;

use App\Enums\CustomerType;
use App\Models\Customer;
use App\Models\PriceList;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->optional()->companyEmail(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'zone' => fake()->optional()->word(),
            'cuit' => fake()->optional()->numerify('##-########-#'),
            'type' => fake()->randomElement([CustomerType::Retail, CustomerType::Wholesale]),
            'price_list_id' => PriceList::factory(),
            'balance' => 0,
            'is_active' => true,
        ];
    }
}
