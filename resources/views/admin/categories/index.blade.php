@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori Produk')

@section('content')
    <div class="admin-card mb-4">
        <div class="admin-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar Kategori</h2>
                <p class="small text-muted mb-0">Kategori yang masih digunakan oleh produk tidak dapat dihapus.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-maroon dashboard-header-action px-4">
                Tambah Kategori
            </a>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Jumlah Produk</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="fw-bold">{{ $category->name }}</td>
                            <td class="text-muted small">{{ $category->slug }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $category->products_count }} produk
                                </span>
                            </td>
                            <td class="text-end">
                                @if($category->products_count > 0)
                                    <p class="small text-muted mb-2">
                                        Tidak dapat dihapus: masih digunakan oleh {{ $category->products_count }} produk.
                                    </p>
                                @endif
                                <div class="product-row-actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary product-row-action">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm(@js('Yakin ingin menghapus kategori “'.$category->name.'”?'));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger product-row-action" {{ $category->products_count > 0 ? 'disabled' : '' }} @if($category->products_count > 0) aria-label="Tidak dapat menghapus {{ $category->name }} karena masih digunakan oleh {{ $category->products_count }} produk" title="Kategori masih digunakan oleh {{ $category->products_count }} produk" @endif>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
