@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk & Variasi')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h2 class="h5 fw-bold text-primary mb-0">Informasi Produk</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('admin.products._form', ['product' => $product, 'categories' => $categories])

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-maroon rounded-pill px-4">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-pill px-4">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Pengelolaan Variasi Produk (PRD 5.2) --}}
        <div class="col-12 col-xl-5">
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h2 class="h5 fw-bold text-primary mb-0">Tambah Variasi Produk</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.products.variations.store', $product) }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label for="variation_name" class="form-label fw-semibold small">Nama Variasi</label>
                            <input type="text" class="form-control" id="variation_name" name="name" placeholder="Misal: Keju Susu / Ukuran Jumbo" required>
                        </div>
                        <div class="col-12">
                            <label for="variation_price" class="form-label fw-semibold small">Harga Variasi (Rp)</label>
                            <input type="number" min="0" step="100" class="form-control" id="variation_price" name="price" placeholder="15000" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-gold rounded-pill">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Variasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h2 class="h5 fw-bold text-primary mb-0">Daftar Variasi ({{ $product->variations->count() }})</h2>
                </div>
                <div class="card-body p-3">
                    @forelse($product->variations as $variation)
                        <div class="p-3 rounded-3 border mb-2 bg-light">
                            <form method="POST" action="{{ route('admin.products.variations.update', [$product, $variation]) }}" class="row g-2 align-items-center mb-2">
                                @csrf
                                @method('PUT')
                                <div class="col-12 col-sm-6">
                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ $variation->name }}" required>
                                </div>
                                <div class="col-7 col-sm-4">
                                    <input type="number" min="0" step="100" name="price" class="form-control form-control-sm" value="{{ (int) $variation->price }}" required>
                                </div>
                                <div class="col-5 col-sm-2 d-grid">
                                    <button type="submit" class="btn btn-sm btn-primary" title="Simpan Variasi">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.products.variations.destroy', [$product, $variation]) }}" class="text-end" onsubmit="return confirm('Hapus variasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0 text-decoration-none">
                                    <i class="bi bi-trash me-1"></i>Hapus Variasi
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted small text-center py-3 mb-0">Belum ada variasi untuk produk ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
