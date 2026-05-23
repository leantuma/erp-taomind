<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CobranzaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'medio_pago_id' => $this->medio_pago_id,
            'monto' => $this->monto,
            'fecha' => $this->fecha,
            'notas' => $this->notas,
            'pedidos' => $this->whenLoaded('pedidos', fn () => $this->pedidos->map(fn ($p) => [
                'order_id' => $p->id,
                'monto_imputado' => $p->pivot->monto_imputado,
            ])),
            'created_at' => $this->created_at,
        ];
    }
}
