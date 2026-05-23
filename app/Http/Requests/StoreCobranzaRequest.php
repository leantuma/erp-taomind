<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCobranzaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'medio_pago_id' => ['required', 'exists:medios_de_pago,id'],
            'fecha' => ['required', 'date'],
            'notas' => ['nullable', 'string'],
            'imputaciones' => ['required', 'array', 'min:1'],
            'imputaciones.*.order_id' => ['required', 'exists:orders,id'],
            'imputaciones.*.monto' => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
