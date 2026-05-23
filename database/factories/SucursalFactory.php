<?php

namespace Database\Factories;

use App\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sucursal>
 */
class SucursalFactory extends Factory
{
    protected $model = Sucursal::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->city().' Sucursal',
            'direccion' => fake()->address(),
            'telefono' => fake()->phoneNumber(),
            'is_active' => true,
        ];
    }
}
