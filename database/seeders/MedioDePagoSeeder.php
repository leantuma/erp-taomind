<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedioDePagoSeeder extends Seeder
{
    public function run(): void
    {
        $medios = [
            'Efectivo',
            'Transferencia Bancaria',
            'Tarjeta de Débito',
            'Tarjeta de Crédito',
            'Billetera Virtual',
            'Cheque',
        ];

        foreach ($medios as $nombre) {
            DB::table('medios_de_pago')->insertOrIgnore([
                'nombre' => $nombre,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
