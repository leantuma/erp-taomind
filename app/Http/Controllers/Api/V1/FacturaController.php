<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFacturaRequest;
use App\Http\Resources\FacturaResource;
use App\Models\Order;
use App\Services\EmitirFacturaService;

class FacturaController extends Controller
{
    public function __construct(private readonly EmitirFacturaService $emitirFacturaService) {}

    public function store(StoreFacturaRequest $request, Order $pedido): FacturaResource
    {
        $data = $request->validated();

        $factura = $this->emitirFacturaService->execute([
            'customer_id' => $pedido->customer_id,
            'tipo' => $data['tipo'],
            'monto' => (string) $data['monto'],
            'fecha_emision' => $data['fecha_emision'],
        ], $pedido);

        return new FacturaResource($factura);
    }
}
