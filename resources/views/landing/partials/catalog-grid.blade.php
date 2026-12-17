@if($products->isEmpty())
    <div class="text-center py-5 px-3 bg-white rounded-4 border">
        <i class="bi bi-search display-5 text-muted d-block mb-3"></i>
        <h3 class="h5 fw-bold mb-2">Produk Tidak Ditemukan</h3>
        <p class="text-muted mb-3">
            Belum ada produk aktif yang sesuai dengan kata kunci atau kategori yang dipilih.
        </p>
        <a href="{{ route('home') }}#katalog" class="btn btn-outline-primary rounded-pill px-4 js-reset-catalog">
            Tampilkan Semua Produk
        </a>
    </div>
@else
    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-12 col-sm-6 col-lg-4">
                @include('landing.partials.product-card', ['product' => $product, 'showFeaturedBadge' => true])
            </div>
        @endforeach
    </div>

    @if($products->hasPages())
        <div class="mt-4 d-flex justify-content-center js-catalog-pagination">
            {{ $products->fragment('katalog')->links('vendor.pagination.irakic') }}
        </div>
    @endif
@endif
