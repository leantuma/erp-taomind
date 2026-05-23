<?php

namespace App\Services;

use App\Events\FacturaEmitida;
use App\Models\Factura;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class EmitirFacturaService
{
    /**
     * @param  array{customer_id: int, tipo: string, monto: string, fecha_emision: string, notas?: string|null}  $data
     */
    public function execute(array $data, ?Order $pedido = null): Factura
    {
        return DB::transaction(function () use ($data, $pedido): Factura {
            $factura = Factura::create([
                'order_id' => $pedido?->id,
                'customer_id' => $data['customer_id'],
                'tipo' => $data['tipo'],
                'monto' => $data['monto'],
                'fecha_emision' => $data['fecha_emision'],
                'numero_afip' => 'CAE-TEST-'.time().'-'.random_int(1000, 9999),
                'cae' => 'MOCK-CAE-'.random_int(10000000, 99999999),
            ]);

            FacturaEmitida::dispatch($factura);

            return $factura;
        });
    }
}
