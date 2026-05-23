<?php

namespace App\Http\Requests;

use App\Enums\InvoiceType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterPurchaseInvoiceRequest extends FormRequest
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
            'invoice_type' => ['required', Rule::enum(InvoiceType::class)],
            'invoice_number' => ['required', 'string', 'max:32'],
        ];
    }
}
