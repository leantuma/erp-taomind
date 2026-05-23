<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CobroResource extends JsonResource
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
            'medio_pago_id' => $this->medio_pago_id,
            'monto' => $this->monto,
            'fecha' => $this->fecha,
            'notas' => $this->notas,
            'created_at' => $this->created_at,
        ];
    }
}
