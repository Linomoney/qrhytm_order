<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCashierOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:80'],
            'table_id' => ['required', 'exists:table,id'],
            'payment_method' => ['required', Rule::in(['tunai', 'qris', 'transfer_bank', 'e-wallet'])],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menu,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'table_id.required' => 'Nomor meja wajib dipilih.',
            'table_id.exists' => 'Meja yang dipilih tidak valid.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'items.required' => 'Pilih minimal 1 menu untuk membuat pesanan.',
            'items.min' => 'Pilih minimal 1 menu untuk membuat pesanan.',
        ];
    }
}

