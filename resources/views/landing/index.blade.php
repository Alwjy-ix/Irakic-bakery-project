@extends('layouts.app')

@section('content')
    {{-- 1. NAVBAR --}}
    <nav id="mainNavbar" class="navbar navbar-expand-lg irakic-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand irakic-brand d-flex align-items-center gap-2 fw-bold text-primary" href="#beranda">
                @if($store->logo_url)
                    <img src="{{ $store->logo_url }}" alt="Logo {{ $store->store_name }}" width="52" height="52" class="irakic-brand-logo">
                @else
                    <span class="badge bg-primary rounded-3 p-2"><i class="bi bi-shop fs-5"></i></span>
                @endif
                <span class="font-display fs-4 text-primary">{{ $store->store_name }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item"><a class="nav-link irakic-nav-link" href="#profil">Profil</a></li>
                    @if($featuredProducts->isNotEmpty())
                        <li class="nav-item"><a class="nav-link irakic-nav-link" href="#unggulan">Unggulan</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link irakic-nav-link" href="#katalog">Katalog</a></li>
                    @if($promotions->isNotEmpty())
                        <li class="nav-item"><a class="nav-link irakic-nav-link" href="#promosi">Promosi</a></li>
                    @endif
                    @if($testimonials->isNotEmpty())
                        <li class="nav-item"><a class="nav-link irakic-nav-link" href="#testimoni">Testimoni</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link irakic-nav-link" href="#kontak">Kontak</a></li>
                </ul>

                <div class="d-flex flex-wrap gap-2">
                    <a href="#katalog" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2 fw-semibold">
                        <i class="bi bi-grid me-1"></i>Katalog
                    </a>
                    <a href="{{ $store->shopee_store_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-shopee btn-sm rounded-pill px-3 py-2">
                        <i class="bi bi-bag-heart-fill me-1"></i>Shopee
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- 2. HERO PRODUK --}}
    <header id="beranda" class="irakic-hero">
        <div class="container">
            <div class="row align-items-stretch g-0">
                <div class="col-lg-6 irakic-hero-copy d-flex flex-column justify-content-center">
                    <p class="irakic-hero-kicker mb-3">Toko Roti Lokal <span>/</span> Palembang</p>
                    <h1 class="display-3 fw-bold mb-3">{{ $store->headline }}</h1>
                    <p class="lead mb-4 fs-5">{{ $store->slogan }}</p>

                    <div class="d-flex flex-column flex-sm-row align-items-stretch gap-3">
                        <a href="#katalog" class="btn btn-maroon btn-lg rounded-pill px-4">
                            <i class="bi bi-basket2-fill me-2"></i>Lihat Katalog
                        </a>
                        <a href="{{ $store->shopee_store_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-lg rounded-pill px-4">
                            <i class="bi bi-bag-check-fill me-2"></i>Beli di Shopee
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="irakic-hero-banner-frame">
                        <img src="{{ asset('storage/products/sample-roti-tawar.jpg') }}" alt="Roti tawar Irakic Bakery">
                    </div>
                </div>
            </div>
        </div>
        <div class="irakic-hero-facts" aria-label="Kategori dan jam operasional">
            <div>01 <span>Roti &amp; Kue</span></div>
            <div>02 <span>Pempek Palembang</span></div>
            <div>03 <span>Kopi &amp; Minuman</span></div>
            <div><span>{{ $store->operational_hours }}</span></div>
        </div>
    </header>

    {{-- 3. PROFIL TOKO --}}
    <section id="profil" class="section-ivory section-profile py-5">
        <div class="container py-lg-4">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-6">
                    <span class="section-kicker">Profil Toko</span>
                    <h2 class="section-title section-title-profile">Mengenal {{ $store->store_name }}</h2>
                    <p class="profile-description fs-5 text-dark mb-4">{{ $store->description }}</p>

                    @if($store->history)
                        <div class="profile-story mb-3">
                            <h3 class="h6 fw-bold text-primary mb-2">Cerita Berdirinya Irakic</h3>
                            <p class="text-muted mb-0">{{ $store->history }}</p>
                        </div>
                    @endif

                    @if($store->product_summary)
                        <div class="profile-product-summary">
                            <h3 class="h6 fw-bold text-primary mb-2">Produk yang Kami Sajikan</h3>
                            <p class="text-dark mb-0">{{ $store->product_summary }}</p>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm">
                        <h3 class="h4 fw-bold text-primary mb-4">Keunggulan Produk Irakic</h3>
                        <div class="row g-3">
                            @forelse($store->advantage_list as $advantage)
                                @php
                                    $parts = explode('—', $advantage, 2);
                                    $advTitle = trim($parts[0]);
                                    $advDesc = isset($parts[1]) ? trim($parts[1]) : null;
                                @endphp
                                <div class="col-12 col-sm-6">
                                    <div class="advantage-item p-3 h-100">
                                        <h4 class="h6 fw-bold mb-1">{{ $advTitle }}</h4>
                                        @if($advDesc)
                                            <p class="small text-muted mb-0">{{ $advDesc }}</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-muted">Bahan berkualitas, rasa istimewa, selalu fresh, dan pilihan keluarga.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. PRODUK UNGGULAN --}}
    @if($featuredProducts->isNotEmpty())
        <section id="unggulan" class="section-cream section-featured py-5">
            <div class="container py-lg-4">
                <div class="featured-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                    <div>
                        <span class="section-kicker">Pilihan Favorit</span>
                        <h2 class="section-title section-title-featured mb-0">Produk Unggulan</h2>
                    </div>
                    <a href="#katalog" class="btn btn-outline-primary rounded-pill px-4">
                        Lihat Semua Katalog
                    </a>
                </div>

                <div class="row g-4">
                    @foreach($featuredProducts as $featured)
                        <div class="col-12 col-sm-6 col-lg-4">
                            @include('landing.partials.product-card', ['product' => $featured, 'showFeaturedBadge' => true])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. KATALOG PRODUK --}}
    <section id="katalog" class="section-ivory section-catalog py-5">
        <div class="container py-lg-4">
            <div class="catalog-heading mb-4">
                <div>
                    <span class="section-kicker">Katalog Resmi</span>
                    <h2 class="section-title section-title-catalog mb-0">Katalog Produk Irakic</h2>
                </div>
                <p class="section-copy mb-0">
                    Cari produk favorit Anda, pilih kategori, dan klik detail untuk melihat pilihan variasi serta tautan pembelian Shopee.
                </p>
            </div>

            {{-- Filter & Search Bar --}}
            <form id="catalogFilterForm" action="{{ route('home') }}#katalog" method="GET" class="catalog-filter-panel card rounded-4 p-3 p-md-4 mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="catalogSearch" class="form-label small fw-semibold text-muted">Cari Nama Produk</label>
                        <input
                            type="search"
                            class="form-control"
                            id="catalogSearch"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Contoh: Roti Tawar, Pempek, Kopi..."
                        >
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="catalogCategory" class="form-label small fw-semibold text-muted">Kategori</label>
                        <select class="form-select" id="catalogCategory" name="category">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="catalogSort" class="form-label small fw-semibold text-muted">Urutkan Harga</label>
                        <select class="form-select" id="catalogSort" name="sort">
                            <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Termurah ke Termahal</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Termahal ke Termurah</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-2 d-grid">
                        <button type="submit" class="btn btn-maroon">Terapkan Filter</button>
                    </div>
                </div>
            </form>

            <div id="catalogGridContainer">
                @include('landing.partials.catalog-grid', ['products' => $products])
            </div>
        </div>
    </section>

    {{-- 6. PROMOSI --}}
    @if($promotions->isNotEmpty())
        <section id="promosi" class="section-cream section-promotions py-5">
            <div class="container py-lg-4">
                <div class="promotions-heading row align-items-end g-3 mb-4">
                    <div class="col-lg-7">
                        <span class="section-kicker">Penawaran Spesial</span>
                        <h2 class="section-title section-title-promotions mb-0">Promosi Irakic Bakery</h2>
                    </div>
                    <div class="col-lg-5">
                        <p class="section-copy mb-0">Dapatkan penawaran menarik langsung di toko maupun melalui Shopee kami.</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                    @foreach($promotions as $promo)
                        <div class="col-12 col-md-6">
                            <div class="irakic-card h-100 overflow-hidden d-flex flex-column">
                                @if($promo->image_url)
                                    <div style="aspect-ratio: 16 / 9; overflow: hidden; background: #f4ece0;">
                                        <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                    </div>
                                @endif
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    @if($promo->period)
                                        <span class="promotion-period align-self-start mb-2">
                                            {{ $promo->period }}
                                        </span>
                                    @endif
                                    <h3 class="h4 fw-bold text-primary mb-2">{{ $promo->title }}</h3>
                                    <p class="text-muted mb-0 flex-grow-1">{{ $promo->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bulk-purchase-strip" aria-labelledby="bulk-purchase-title">
        <div class="container">
            <div class="bulk-purchase-content">
                <div class="bulk-purchase-copy">
                    <h2 id="bulk-purchase-title">Pembelian Jumlah Besar</h2>
                    <p>Untuk pembelian dalam jumlah besar, seperti reseller, distributor, atau kebutuhan acara, silakan hubungi kami melalui WhatsApp.</p>
                </div>
                <a
                    href="{{ rtrim($store->whatsapp_link, '/') }}?text={{ rawurlencode('Halo Irakic Bakery, saya ingin bertanya tentang pembelian dalam jumlah besar.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn bulk-purchase-button"
                >
                    Chat via WhatsApp ↗
                </a>
            </div>
        </div>
    </section>

    {{-- 7. TESTIMONI PELANGGAN --}}
    @if($testimonials->isNotEmpty())
        <section id="testimoni" class="section-ivory section-testimonials py-5">
            <div class="container py-lg-4">
                <div class="testimonials-heading row align-items-end g-3 mb-4">
                    <div class="col-lg-7">
                        <span class="section-kicker">Kata Pelanggan</span>
                        <h2 class="section-title section-title-testimonials mb-0">Testimoni Pelanggan</h2>
                    </div>
                    <div class="col-lg-5">
                        <p class="section-copy mb-0">Pengalaman keluarga Palembang bersama produk {{ $store->store_name }}.</p>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($testimonials as $testimonial)
                        <div class="col-12 col-md-4">
                            <div class="testimonial-card h-100 p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="testimonial-quote mb-4">"{{ $testimonial->content }}"</p>
                                </div>
                                <div class="testimonial-author pt-3 d-flex align-items-center gap-2">
                                    <span class="testimonial-initial" aria-hidden="true">
                                        {{ strtoupper(mb_substr($testimonial->customer_name, 0, 1)) }}
                                    </span>
                                    <span class="fw-bold small text-primary">{{ $testimonial->customer_name }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. KONTAK DAN LOKASI --}}
    <section id="kontak" class="section-cream section-contact py-5">
        <div class="container py-lg-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6">
                    <div class="contact-info-card h-100">
                        <span class="section-kicker">Kontak & Lokasi</span>
                        <h2 class="section-title section-title-contact mb-4">Kunjungi & Hubungi Kami</h2>

                        <ul class="contact-details list-unstyled mb-4">
                            <li class="contact-detail">
                                <div>
                                    <strong class="d-block">Alamat Toko</strong>
                                    <span class="text-muted">{{ $store->address }}</span>
                                </div>
                            </li>
                            <li class="contact-detail">
                                <div>
                                    <strong class="d-block">Jam Operasional</strong>
                                    <span class="text-muted">{{ $store->operational_hours }}</span>
                                </div>
                            </li>
                            <li class="contact-detail">
                                <div>
                                    <strong class="d-block">WhatsApp</strong>
                                    <span class="text-muted">{{ $store->whatsapp }}</span>
                                </div>
                            </li>
                        </ul>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $store->whatsapp_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-success rounded-pill px-4">
                                Chat WhatsApp
                            </a>
                            <a href="{{ $store->shopee_store_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-shopee rounded-pill px-4">
                                Toko Shopee
                            </a>
                            @if($store->tiktok_url)
                                <a href="{{ $store->tiktok_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark rounded-pill px-4">
                                    TikTok
                                </a>
                            @endif
                            @if($store->instagram_url)
                                <a href="{{ $store->instagram_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary rounded-pill px-4">
                                    Instagram
                                </a>
                            @endif
                            @if($store->facebook_url)
                                <a href="{{ $store->facebook_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary rounded-pill px-4">
                                    Facebook
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="contact-map-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="contact-map-kicker">Lokasi Google Maps</span>
                            <h3 class="h3 fw-bold text-white mb-3">Temukan Kami di Palembang</h3>
                            <p class="text-white mb-4">
                                {{ $store->address }}. Klik tombol di bawah ini untuk membuka rute langsung menuju Toko Roti Irakic di Google Maps.
                            </p>
                        </div>

                        <div class="contact-map-summary p-4 rounded-4">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <div class="fw-bold">{{ $store->store_name }}</div>
                                    <div class="small text-white">{{ $store->operational_hours }}</div>
                                </div>
                                @if($store->google_maps_url)
                                    <a href="{{ $store->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold rounded-pill px-4">
                                        Buka Google Maps
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. FOOTER --}}
    <footer class="py-4 text-white" style="background-color: #2B181A;">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <strong class="font-display fs-5 text-warning">{{ $store->store_name }}</strong>
                    </div>
                    <p class="small text-white-50 mb-0">{{ $store->address }}</p>
                </div>
                <div class="col-md-6 text-md-end small text-white-50">
                    <span>&copy; {{ date('Y') }} {{ $store->store_name }}. Hak cipta dilindungi.</span>
                    <span class="mx-2">•</span>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="link-warning text-decoration-none">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="link-light text-decoration-none opacity-75">Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    {{-- TOMBOL TAMBAHAN (WhatsApp + Back to Top) --}}
    <div class="floating-actions">
        <a href="{{ $store->whatsapp_link }}" target="_blank" rel="noopener noreferrer" class="floating-btn bg-success text-white" title="Chat WhatsApp Irakic Bakery" aria-label="Chat WhatsApp">
            <i class="bi bi-whatsapp fs-4"></i>
        </a>
        <button type="button" id="backToTopBtn" class="floating-btn btn btn-maroon border-0" title="Kembali ke Atas" aria-label="Back to Top">
            <i class="bi bi-arrow-up fs-5"></i>
        </button>
    </div>

    {{-- MODAL DETAIL PRODUK (Bootstrap 5 Modal) --}}
    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <span class="badge rounded-pill text-dark px-3 py-2" style="background-color: var(--irakic-gold-soft);" id="productModalCategory">Kategori</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-start">
                        <div class="col-md-5">
                            <div class="rounded-4 overflow-hidden border bg-light" style="aspect-ratio: 4 / 3;">
                                <img id="productModalImage" src="" alt="" class="w-100 h-100 object-fit-cover">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="mb-2" id="productModalAvailability"></div>
                            <h3 class="h4 fw-bold text-primary mb-2" id="productModalTitle">Nama Produk</h3>
                            <p class="text-muted mb-3" id="productModalDescription"></p>

                            <div class="p-3 rounded-3 mb-3" style="background-color: var(--irakic-ivory); border: 1px solid var(--irakic-border);">
                                <span class="small text-muted d-block">Harga</span>
                                <span class="fs-4 fw-bold text-primary" id="productModalPrice">Rp 0</span>
                            </div>

                            <div id="productModalVariationsSection" class="mb-4 d-none">
                                <div class="small fw-bold text-uppercase text-muted mb-2">Pilihan Variasi</div>
                                <div class="d-flex flex-wrap gap-2" id="productModalVariationsList"></div>
                            </div>

                            <div class="d-grid gap-2">
                                <a id="productModalShopeeBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-shopee btn-lg rounded-pill">
                                    <i class="bi bi-bag-check-fill me-2"></i>Beli di Shopee
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('mainNavbar');
    const backToTopBtn = document.getElementById('backToTopBtn');

    const handleScroll = () => {
        const y = window.scrollY;
        navbar?.classList.toggle('scrolled', y > 24);
        backToTopBtn?.classList.toggle('visible', y > 320);
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    backToTopBtn?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Modal Detail Produk
    const modalEl = document.getElementById('productDetailModal');
    const modal = modalEl ? new window.bootstrap.Modal(modalEl) : null;

    const openProductModal = (product) => {
        if (!modal || !product) return;

        document.getElementById('productModalCategory').textContent = product.category || 'Produk';
        document.getElementById('productModalTitle').textContent = product.name;
        document.getElementById('productModalDescription').textContent = product.description;

        const img = document.getElementById('productModalImage');
        img.src = product.image_url;
        img.alt = product.name;

        const availEl = document.getElementById('productModalAvailability');
        availEl.innerHTML = product.is_available
            ? '<span class="badge bg-success rounded-pill px-3 py-1"><i class="bi bi-check-circle me-1"></i>Tersedia</span>'
            : '<span class="badge bg-secondary rounded-pill px-3 py-1"><i class="bi bi-x-circle me-1"></i>Tidak Tersedia</span>';

        const priceEl = document.getElementById('productModalPrice');
        priceEl.textContent = product.formatted_price;

        const shopeeBtn = document.getElementById('productModalShopeeBtn');
        shopeeBtn.href = product.shopee_url || '#';
        if (product.is_available) {
            shopeeBtn.classList.remove('disabled');
            shopeeBtn.innerHTML = '<i class="bi bi-bag-check-fill me-2"></i>Beli di Shopee';
        } else {
            shopeeBtn.innerHTML = '<i class="bi bi-bag-x me-2"></i>Lihat di Shopee (Saat Ini Tidak Tersedia)';
        }

        const varSection = document.getElementById('productModalVariationsSection');
        const varList = document.getElementById('productModalVariationsList');
        varList.innerHTML = '';

        if (Array.isArray(product.variations) && product.variations.length > 0) {
            varSection.classList.remove('d-none');

            product.variations.forEach((variation, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'variation-pill' + (index === 0 ? ' active' : '');
                btn.innerHTML = `<div class="fw-semibold small">${escapeHtml(variation.name)}</div><div class="small text-primary fw-bold">${escapeHtml(variation.formatted_price)}</div>`;
                btn.addEventListener('click', () => {
                    varList.querySelectorAll('.variation-pill').forEach((el) => el.classList.remove('active'));
                    btn.classList.add('active');
                    priceEl.textContent = variation.formatted_price;
                });
                varList.appendChild(btn);
            });

            priceEl.textContent = product.variations[0].formatted_price;
        } else {
            varSection.classList.add('d-none');
        }

        modal.show();
    };

    const escapeHtml = (value) => {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('.js-open-product-modal');
        if (!trigger) return;

        try {
            const payload = JSON.parse(trigger.dataset.product || trigger.closest('.irakic-card')?.dataset.product || '{}');
            openProductModal(payload);
        } catch (err) {
            console.error('Gagal membaca detail produk:', err);
        }
    });

    // Progressive AJAX filtering & pagination for Katalog Produk
    const filterForm = document.getElementById('catalogFilterForm');
    const gridContainer = document.getElementById('catalogGridContainer');
    const searchInput = document.getElementById('catalogSearch');
    const categorySelect = document.getElementById('catalogCategory');
    const sortSelect = document.getElementById('catalogSort');
    let searchTimer = null;

    const loadCatalog = async (url) => {
        if (!gridContainer) return;
        gridContainer.style.opacity = '0.55';
        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (response.ok) {
                gridContainer.innerHTML = await response.text();
                window.history.replaceState({}, '', url);
            }
        } finally {
            gridContainer.style.opacity = '1';
        }
    };

    const submitFilterAjax = () => {
        if (!filterForm) return;
        const params = new URLSearchParams(new FormData(filterForm));
        const url = `${filterForm.getAttribute('action').split('#')[0]}?${params.toString()}#katalog`;
        loadCatalog(url);
    };

    filterForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        submitFilterAjax();
    });

    categorySelect?.addEventListener('change', submitFilterAjax);
    sortSelect?.addEventListener('change', submitFilterAjax);

    searchInput?.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(submitFilterAjax, 320);
    });

    document.addEventListener('click', (event) => {
        const pageLink = event.target.closest('.js-catalog-pagination a');
        if (pageLink) {
            event.preventDefault();
            loadCatalog(pageLink.href);
        }
    });
});
</script>
@endpush
