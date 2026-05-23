<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Factura;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Factura>
 */
class FacturaFactory extends Factory
{
    protected $model = Factura::class;

    public function definition(): array
    {
        return [
            'order_id' => null,
            'customer_id' => Customer::factory(),
            'tipo' => fake()->randomElement(['A', 'B', 'C']),
            'monto' => fake()->randomFloat(2, 100, 10000),
            'numero_afip' => null,
            'cae' => null,
            'fecha_emision' => fake()->dateThisYear(),
        ];
    }

    public function paraPedido(Order $order): static
    {
        return $this->state([
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
        ]);
    }
}
