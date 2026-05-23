<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCobranzaRequest;
use App\Http\Resources\CobranzaResource;
use App\Models\Customer;
use App\Services\RegistrarCobranzaService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CobranzaController extends Controller
{
    public function __construct(private readonly RegistrarCobranzaService $registrarCobranzaService) {}

    public function store(StoreCobranzaRequest $request): CobranzaResource
    {
        $data = $request->validated();

        $imputaciones = array_map(
            fn (array $imp) => ['order_id' => $imp['order_id'], 'monto' => (string) $imp['monto']],
            $data['imputaciones']
        );

        $cobranza = $this->registrarCobranzaService->execute(
            $data['customer_id'],
            (string) $data['monto'],
            $data['medio_pago_id'],
            $data['fecha'],
            $imputaciones,
            $data['notas'] ?? null,
        );

        return new CobranzaResource($cobranza->load('pedidos'));
    }

    public function cuentaCorriente(Customer $cliente): AnonymousResourceCollection
    {
        $movimientos = $cliente->accountMovements()->latest()->paginate(50);

        return \App\Http\Resources\CustomerAccountMovementResource::collection($movimientos)
            ->additional(['meta' => ['saldo_actual' => (string) $cliente->balance]]);
    }
}
