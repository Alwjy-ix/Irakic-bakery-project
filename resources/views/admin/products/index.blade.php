@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk & Variasi')

@section('content')
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h2 class="h5 fw-bold text-primary mb-1">Daftar Produk</h2>
                    <p class="small text-muted mb-0">Kelola produk, status publikasi, ketersediaan, produk unggulan, dan variasi harga.</p>
                </div>
                <a href="{{ route('admin.products.create') }}" class="btn btn-maroon rounded-pill px-4">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                </a>
            </div>

            <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label small text-muted mb-1">Cari Produk</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Nama produk...">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label for="category_id" class="form-label small text-muted mb-1">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label for="publication_status" class="form-label small text-muted mb-1">Status Publikasi</label>
                    <select class="form-select" id="publication_status" name="publication_status">
                        <option value="">Semua Status</option>
                        <option value="active" @selected($status === 'active')>Aktif</option>
                        <option value="inactive" @selected($status === 'inactive')>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">Filter</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Publikasi</th>
                        <th>Ketersediaan</th>
                        <th>Unggulan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="54" height="54" class="rounded-3 object-fit-cover border flex-shrink-0">
                                    <div>
                                        <div class="fw-bold">{{ $product->name }}</div>
                                        <div class="small text-muted">
                                            {{ $product->variations->count() }} variasi
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td class="fw-semibold text-primary">{{ $product->display_price }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle-publication', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $product->isActive() ? 'btn-success' : 'btn-outline-secondary' }}">
                                        {{ $product->isActive() ? 'Aktif' : 'Tidak Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle-availability', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $product->isAvailable() ? 'btn-outline-success' : 'btn-outline-warning text-dark' }}">
                                        {{ $product->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle-featured', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill {{ $product->is_featured ? 'btn-warning text-dark fw-semibold' : 'btn-outline-secondary' }}" title="Ubah status produk unggulan">
                                        <i class="bi {{ $product->is_featured ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Belum ada produk yang sesuai. <a href="{{ route('admin.products.create') }}">Tambah produk pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
