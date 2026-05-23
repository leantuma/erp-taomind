<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status->value,
            'total' => $this->total,
            'saldo' => $this->saldo,
            'customer_id' => $this->customer_id,
            'seller_id' => $this->seller_id,
            'sucursal_id' => $this->sucursal_id,
            'customer' => $this->whenLoaded('customer', fn () => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
            ]),
            'items' => PedidoItemResource::collection($this->whenLoaded('items')),
            'cobros' => CobroResource::collection($this->whenLoaded('cobros')),
            'facturas' => FacturaResource::collection($this->whenLoaded('facturas')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
