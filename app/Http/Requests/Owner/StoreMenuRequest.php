<?php

namespace App\Http\Requests\Owner;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:category,id'],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in([Menu::STATUS_TERSEDIA, Menu::STATUS_HABIS])],
            'badge' => ['nullable', 'string', 'max:50'],
            'is_best_seller' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat (Rupiah).',
            'photo.image' => 'File foto harus berupa gambar (JPG, PNG, WebP).',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

