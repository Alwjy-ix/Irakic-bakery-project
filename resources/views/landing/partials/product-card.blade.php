@php
    $variationsPayload = $product->variations->map(fn ($v) => [
        'id' => $v->id,
        'name' => $v->name,
        'price' => (float) $v->price,
        'formatted_price' => $v->formatted_price,
    ])->values();

    $modalPayload = [
        'id' => $product->id,
        'name' => $product->name,
        'category' => $product->category?->name ?? 'Produk',
        'description' => $product->description,
        'image_url' => $product->image_url,
        'formatted_price' => $product->formatted_price,
        'display_price' => $product->display_price,
        'is_available' => $product->isAvailable(),
        'shopee_url' => $product->shopee_url,
        'variations' => $variationsPayload,
    ];
@endphp

<article
    class="irakic-card h-100 d-flex flex-column overflow-hidden"
    data-product="{{ json_encode($modalPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}"
>
    <div class="product-card-img-wrap">
        <button type="button" class="product-card-image-trigger js-open-product-modal" aria-label="Lihat detail {{ $product->name }}">
            <img src="{{ $product->image_url }}" alt="" loading="lazy">
        </button>
        @if(! $product->isAvailable() || (! empty($showFeaturedBadge) && $product->is_featured))
            <div class="position-absolute top-0 start-0 p-2 product-card-badge">
                @if(! $product->isAvailable())
                    <span class="badge bg-secondary rounded-pill px-2 py-1 shadow-sm">Tidak Tersedia</span>
                @else
                    <span class="badge badge-featured rounded-pill px-2 py-1 shadow-sm">
                        Unggulan
                    </span>
                @endif
            </div>
        @endif
    </div>

    <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
        @if($product->category)
            <span class="product-card-category mb-1">{{ $product->category->name }}</span>
        @endif
        <h3 class="h5 fw-bold mb-1 text-dark">
            <button type="button" class="product-card-name-trigger js-open-product-modal">
                {{ $product->name }}
            </button>
        </h3>
        <span class="product-card-price mb-2">{{ $product->display_price }}</span>
        <p class="text-muted small mb-3 flex-grow-1">
            {{ \Illuminate\Support\Str::limit($product->description, 90) }}
        </p>

        @if($product->variations->isNotEmpty())
            <div class="small text-muted mb-2">
                <i class="bi bi-tags me-1 text-primary"></i>{{ $product->variations->count() }} pilihan variasi
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top">
            <button
                type="button"
                class="btn btn-maroon btn-sm rounded-pill px-3 py-2 js-open-product-modal"
                data-product="{{ json_encode($modalPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}"
            >
                <i class="bi bi-eye me-1"></i>Lihat Detail
            </button>
        </div>
    </div>
</article>
