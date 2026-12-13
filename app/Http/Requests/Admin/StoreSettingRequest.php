<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('whatsapp')) {
            $normalized = preg_replace('/[\s\-\(\)]+/', '', (string) $this->input('whatsapp'));
            $this->merge(['whatsapp' => $normalized]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'store_name' => ['required', 'string', 'max:120'],
            'headline' => ['required', 'string', 'max:200'],
            'slogan' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'history' => ['nullable', 'string', 'max:3000'],
            'advantages' => ['nullable', 'string', 'max:2000'],
            'product_summary' => ['nullable', 'string', 'max:2000'],
            'whatsapp' => ['required', 'string', 'regex:/^(\+?62|0)[0-9]{8,14}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'google_maps_url' => ['nullable', 'url', 'max:1000'],
            'operational_hours' => ['required', 'string', 'max:150'],
            'tiktok_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'shopee_store_url' => ['required', 'url', 'max:500'],
            'logo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_banner' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'store_name.required' => 'Nama toko wajib diisi.',
            'headline.required' => 'Headline utama wajib diisi.',
            'slogan.required' => 'Slogan toko wajib diisi.',
            'description.required' => 'Deskripsi toko wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan awalan 08 atau +62).',
            'address.required' => 'Alamat toko wajib diisi.',
            'google_maps_url.url' => 'URL Google Maps harus berupa tautan yang valid.',
            'operational_hours.required' => 'Jam operasional wajib diisi.',
            'tiktok_url.url' => 'URL TikTok harus berupa tautan yang valid.',
            'instagram_url.url' => 'URL Instagram harus berupa tautan yang valid.',
            'facebook_url.url' => 'URL Facebook harus berupa tautan yang valid.',
            'shopee_store_url.required' => 'Tautan toko Shopee wajib diisi.',
            'shopee_store_url.url' => 'Tautan toko Shopee harus berupa URL yang valid.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 5 MB.',
            'hero_banner.image' => 'Hero banner harus berupa file gambar.',
            'hero_banner.mimes' => 'Format hero banner harus JPG, JPEG, PNG, atau WebP.',
            'hero_banner.max' => 'Ukuran hero banner maksimal 5 MB.',
        ];
    }
}
