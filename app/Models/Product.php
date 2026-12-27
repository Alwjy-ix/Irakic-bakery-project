<?php

namespace App\Models;

use App\Support\CloudinaryImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public const AVAILABILITY_AVAILABLE = 'available';
    public const AVAILABILITY_UNAVAILABLE = 'unavailable';

    protected $fillable = [
        'category_id',
        'name',
        'image',
        'description',
        'price',
        'shopee_url',
        'publication_status',
        'availability_status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class)->orderBy('price');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('publication_status', self::STATUS_ACTIVE);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->active()->where('is_featured', true);
    }

    public function isActive(): bool
    {
        return $this->publication_status === self::STATUS_ACTIVE;
    }

    public function isAvailable(): bool
    {
        return $this->availability_status === self::AVAILABILITY_AVAILABLE;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && CloudinaryImage::isCloudinary($this->image)) {
            return CloudinaryImage::url($this->image) ?? asset('images/product-placeholder.svg');
        }

        if ($this->image && filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/'.$this->image);
        }

        return asset('images/product-placeholder.svg');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }

    public function getDisplayPriceAttribute(): string
    {
        if ($this->relationLoaded('variations') && $this->variations->isNotEmpty()) {
            $min = (float) $this->variations->min('price');
            $max = (float) $this->variations->max('price');

            if ($min !== $max) {
                return 'Rp '.number_format($min, 0, ',', '.').' – Rp '.number_format($max, 0, ',', '.');
            }

            return 'Rp '.number_format($min, 0, ',', '.');
        }

        return $this->formatted_price;
    }
}
