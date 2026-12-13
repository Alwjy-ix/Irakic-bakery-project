<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('variations') && is_array($this->variations)) {
            $filtered = collect($this->variations)
                ->filter(fn ($item) => is_array($item) && (filled($item['name'] ?? null) || filled($item['price'] ?? null)))
                ->values()
                ->all();

            $this->merge(['variations' => $filtered]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isCreating = $this->isMethod('POST');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'shopee_url' => ['required', 'url', 'max:500'],
            'publication_status' => ['required', Rule::in([Product::STATUS_ACTIVE, Product::STATUS_INACTIVE])],
            'availability_status' => ['required', Rule::in([Product::AVAILABILITY_AVAILABLE, Product::AVAILABILITY_UNAVAILABLE])],
            'is_featured' => ['nullable', 'boolean'],
            'image' => [
                $isCreating ? 'required' : 'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'variations' => ['nullable', 'array'],
            'variations.*.name' => ['required_with:variations', 'string', 'max:120'],
            'variations.*.price' => ['required_with:variations', 'numeric', 'min:0', 'max:999999999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'description.max' => 'Deskripsi produk maksimal 2000 karakter.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga produk harus berupa angka.',
            'price.min' => 'Harga produk tidak boleh negatif.',
            'shopee_url.required' => 'URL Shopee produk wajib diisi.',
            'shopee_url.url' => 'URL Shopee harus berupa tautan yang valid (contoh: https://shopee.co.id/...).',
            'image.required' => 'Foto utama produk wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'variations.*.name.required_with' => 'Nama variasi wajib diisi.',
            'variations.*.price.required_with' => 'Harga variasi wajib diisi.',
            'variations.*.price.numeric' => 'Harga variasi harus berupa angka.',
            'variations.*.price.min' => 'Harga variasi tidak boleh negatif.',
        ];
    }
}
