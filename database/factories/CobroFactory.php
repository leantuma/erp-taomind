<?php

namespace Database\Factories;

use App\Models\Cobro;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cobro>
 */
class CobroFactory extends Factory
{
    protected $model = Cobro::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'customer_id' => Customer::factory(),
            'medio_pago_id' => MedioDePago::factory(),
            'monto' => fake()->randomFloat(2, 100, 10000),
            'fecha' => fake()->dateThisYear(),
            'notas' => null,
        ];
    }
}
