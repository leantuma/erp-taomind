<?php

namespace App\Http\Requests;

use App\Enums\WithholdingType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaxWithholdingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(WithholdingType::class)],
            'province' => ['nullable', 'string', 'max:64'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'base_amount' => ['nullable', 'numeric', 'min:0'],
            'withholding_date' => ['required', 'date'],
            'certificate_number' => ['nullable', 'string', 'max:64'],
            'direction' => ['required', Rule::in(['received', 'applied'])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
