<?php

namespace Database\Factories;

use App\Models\Cobranza;
use App\Models\Customer;
use App\Models\MedioDePago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cobranza>
 */
class CobranzaFactory extends Factory
{
    protected $model = Cobranza::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'medio_pago_id' => MedioDePago::factory(),
            'monto' => fake()->randomFloat(2, 100, 10000),
            'fecha' => fake()->dateThisYear(),
            'notas' => null,
        ];
    }
}
