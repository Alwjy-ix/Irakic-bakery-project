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

<article class="irakic-card h-100 d-flex flex-column overflow-hidden">
    <div class="product-card-img-wrap">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        <div class="position-absolute top-0 start-0 p-2 d-flex flex-wrap gap-1">
            @if(! empty($showFeaturedBadge) && $product->is_featured)
                <span class="badge badge-featured rounded-pill px-2 py-1 shadow-sm">
                    <i class="bi bi-star-fill me-1"></i>Unggulan
                </span>
            @endif
            @if($product->category)
                <span class="badge bg-white text-dark rounded-pill px-2 py-1 shadow-sm">
                    {{ $product->category->name }}
                </span>
            @endif
        </div>
        <div class="position-absolute bottom-0 end-0 p-2">
            @if($product->isAvailable())
                <span class="badge bg-success rounded-pill px-2 py-1 shadow-sm">Tersedia</span>
            @else
                <span class="badge bg-secondary rounded-pill px-2 py-1 shadow-sm">Tidak Tersedia</span>
            @endif
        </div>
    </div>

    <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
        <h3 class="h5 fw-bold mb-1 text-dark">{{ $product->name }}</h3>
        <p class="text-muted small mb-3 flex-grow-1">
            {{ \Illuminate\Support\Str::limit($product->description, 90) }}
        </p>

        @if($product->variations->isNotEmpty())
            <div class="small text-muted mb-2">
                <i class="bi bi-tags me-1 text-primary"></i>{{ $product->variations->count() }} pilihan variasi
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
            <div>
                <span class="d-block small text-muted lh-1">Harga</span>
                <span class="fw-bold text-primary fs-6">{{ $product->display_price }}</span>
            </div>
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
