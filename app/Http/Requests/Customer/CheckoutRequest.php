<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:80'],
            'payment_method' => ['required', Rule::in(['qris', 'transfer_bank', 'e-wallet', 'tunai'])],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Masukkan nama kamu agar staf mudah memanggil pesanan.',
        ];
    }
}

