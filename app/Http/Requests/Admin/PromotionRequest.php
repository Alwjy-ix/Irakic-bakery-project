<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PromotionRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'period' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul promosi wajib diisi.',
            'description.required' => 'Deskripsi promosi wajib diisi.',
            'image.image' => 'File promosi harus berupa gambar.',
            'image.mimes' => 'Format gambar promosi harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar promosi maksimal 5 MB.',
        ];
    }
}
