@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk & Variasi')

@section('content')
    <div class="admin-card mb-4">
        <div class="admin-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar Produk</h2>
                <p class="small text-muted mb-0">Cari produk dan atur tampilannya di katalog.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-maroon px-4">
                Tambah Produk
            </a>
        </div>
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label small fw-semibold mb-1">Cari Produk</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Nama produk...">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label for="category_id" class="form-label small fw-semibold mb-1">Kategori</label>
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
                    <label for="publication_status" class="form-label small fw-semibold mb-1">Status Publikasi</label>
                    <select class="form-select" id="publication_status" name="publication_status">
                        <option value="">Semua Status</option>
                        <option value="active" @selected($status === 'active')>Aktif</option>
                        <option value="inactive" @selected($status === 'inactive')>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">Terapkan Filter</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border" title="Reset filter" aria-label="Reset filter">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h5 fw-bold mb-1">Produk</h2>
            <p class="small text-muted mb-0">Status memberi tahu kondisi saat ini; tombol di sampingnya mengubah kondisi tersebut.</p>
        </div>
        <div class="table-responsive">
            <table class="table admin-data-table products-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Produk</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Publikasi</th>
                        <th scope="col">Ketersediaan</th>
                        <th scope="col">Unggulan</th>
                        <th scope="col" class="text-end">Aksi</th>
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
                                    <div class="product-status-control">
                                        <span class="badge {{ $product->isActive() ? 'product-status-positive' : 'product-status-muted' }}">
                                            {{ $product->isActive() ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                        <button type="submit" class="btn btn-sm btn-outline-primary product-status-action" aria-label="{{ $product->isActive() ? 'Sembunyikan '.$product->name.' dari katalog' : 'Tampilkan '.$product->name.' di katalog' }}" title="{{ $product->isActive() ? 'Klik untuk menyembunyikan dari katalog' : 'Klik untuk menampilkan di katalog' }}">
                                            {{ $product->isActive() ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </div>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle-availability', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="product-status-control">
                                        <span class="badge {{ $product->isAvailable() ? 'product-status-positive' : 'product-status-muted' }}">
                                            {{ $product->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                                        </span>
                                        <button type="submit" class="btn btn-sm btn-outline-primary product-status-action" aria-label="{{ $product->isAvailable() ? 'Tandai '.$product->name.' tidak tersedia' : 'Tandai '.$product->name.' tersedia' }}" title="{{ $product->isAvailable() ? 'Klik untuk menandai produk tidak tersedia' : 'Klik untuk menandai produk tersedia' }}">
                                            {{ $product->isAvailable() ? 'Tandai tidak tersedia' : 'Tandai tersedia' }}
                                        </button>
                                    </div>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.toggle-featured', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="product-status-control">
                                        <span class="badge {{ $product->is_featured ? 'product-status-featured' : 'product-status-muted' }}">
                                            {{ $product->is_featured ? 'Unggulan' : 'Bukan unggulan' }}
                                        </span>
                                        <button type="submit" class="btn btn-sm btn-outline-primary product-status-action" aria-label="{{ $product->is_featured ? 'Hapus '.$product->name.' dari produk unggulan' : 'Jadikan '.$product->name.' produk unggulan' }}" title="{{ $product->is_featured ? 'Klik untuk menghapus dari produk unggulan' : 'Klik untuk menjadikan produk unggulan' }}">
                                            {{ $product->is_featured ? 'Hapus unggulan' : 'Jadikan unggulan' }}
                                        </button>
                                    </div>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="product-row-actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary product-row-action">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm(@js('Yakin ingin menghapus produk “'.$product->name.'”?'));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger product-row-action">
                                            Hapus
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
