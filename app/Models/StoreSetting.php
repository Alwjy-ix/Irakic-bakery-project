<?php

namespace App\Models;

use App\Support\CloudinaryImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'logo',
        'headline',
        'slogan',
        'description',
        'history',
        'advantages',
        'product_summary',
        'whatsapp',
        'address',
        'google_maps_url',
        'operational_hours',
        'tiktok_url',
        'instagram_url',
        'facebook_url',
        'shopee_store_url',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'store_name' => 'Irakic Bakery',
            'headline' => 'Roti Berkualitas Setiap Hari',
            'slogan' => 'Pilihan Lezat untuk Keluarga — Bakery, Pempek & Coffee',
            'description' => 'Toko Roti Irakic menyajikan roti segar, pempek khas Palembang, dan kopi nikmat untuk keluarga setiap hari.',
            'history' => 'Berawal dari usaha keluarga di Palembang, Irakic Bakery hadir dengan komitmen menghadirkan roti lembut berbahan pilihan yang selalu fresh.',
            'advantages' => "Bahan Berkualitas\nRasa Istimewa\nSelalu Fresh\nPilihan Keluarga",
            'product_summary' => 'Tersedia aneka roti tawar, roti manis isi, kue pilihan, pempek Palembang, serta sajian kopi nikmat.',
            'whatsapp' => '083802765390',
            'address' => 'Jl. Jenderal Ahmad Yani Lorong Amilin No. 200, RT 4 RW 2, Tangga Takat, Palembang',
            'google_maps_url' => 'https://maps.google.com/?q=Jl.+Ahmad+Yani+Lorong+Amilin+No.+200+Palembang',
            'operational_hours' => 'Buka Setiap Hari, 07.00 - 21.00 WIB',
            'tiktok_url' => 'https://www.tiktok.com/@irakic_bakery',
            'shopee_store_url' => 'https://shopee.co.id/irakicpempekdankuepalembang',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo && CloudinaryImage::isCloudinary($this->logo)) {
            return CloudinaryImage::url($this->logo);
        }

        if ($this->logo && filter_var($this->logo, FILTER_VALIDATE_URL)) {
            return $this->logo;
        }

        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return asset('storage/'.$this->logo);
        }

        return null;
    }

    public function getWhatsappLinkAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62') && $digits !== '') {
            $digits = '62'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * @return list<string>
     */
    public function getAdvantageListAttribute(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->advantages) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }
}
