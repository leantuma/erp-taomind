<?php

namespace Database\Factories;

use App\Models\MedioDePago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedioDePago>
 */
class MedioDePagoFactory extends Factory
{
    protected $model = MedioDePago::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Efectivo', 'Transferencia Bancaria', 'Tarjeta de Débito', 'Tarjeta de Crédito', 'Billetera Virtual', 'Cheque']),
            'is_active' => true,
        ];
    }
}
