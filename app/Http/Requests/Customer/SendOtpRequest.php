<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class SendOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $digits = preg_replace('/\D/', '', (string) $value);
                    if (str_starts_with($digits, '62')) {
                        $digits = substr($digits, 2);
                    } elseif (str_starts_with($digits, '0')) {
                        $digits = substr($digits, 1);
                    }

                    if (strlen($digits) < 9 || strlen($digits) > 13) {
                        $fail('Nomor telepon minimal 9 digit dan maksimal 13 digit.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Nomor telepon wajib diisi.',
        ];
    }
}

