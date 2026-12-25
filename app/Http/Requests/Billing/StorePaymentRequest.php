<?php

namespace App\Http\Requests\Billing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('processPayment', \App\Models\Invoice::class);
    }

    public function rules(): array
    {
        $invoice = $this->route('invoice');

        return [
            // Jumlah pembayaran tidak boleh melebihi total tagihan (Bagian 35).
            'amount' => ['required', 'numeric', 'min:1', 'max:'.max(1, $invoice->remainingBalance())],
            'method' => ['required', Rule::in(['cash', 'transfer', 'debit', 'qris', 'insurance'])],
            'reference_number' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.max' => 'Jumlah pembayaran tidak boleh melebihi sisa tagihan.',
        ];
    }
}
