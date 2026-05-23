<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DespacharPedidoRequest extends FormRequest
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
            'cobros' => ['sometimes', 'array'],
            'cobros.*.monto' => ['required_with:cobros', 'numeric', 'min:0.01'],
            'cobros.*.medio_pago_id' => ['required_with:cobros', 'exists:medios_de_pago,id'],
            'cobros.*.fecha' => ['required_with:cobros', 'date'],
            'cobros.*.notas' => ['nullable', 'string'],
        ];
    }
}
