<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductVariationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama variasi wajib diisi.',
            'name.max' => 'Nama variasi maksimal 120 karakter.',
            'price.required' => 'Harga variasi wajib diisi.',
            'price.numeric' => 'Harga variasi harus berupa angka.',
            'price.min' => 'Harga variasi tidak boleh negatif.',
        ];
    }
}
