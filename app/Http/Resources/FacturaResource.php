<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FacturaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'customer_id' => $this->customer_id,
            'tipo' => $this->tipo,
            'monto' => $this->monto,
            'numero_afip' => $this->numero_afip,
            'cae' => $this->cae,
            'fecha_emision' => $this->fecha_emision,
            'created_at' => $this->created_at,
        ];
    }
}
