@extends('layouts.admin')

@section('title', 'Kelola Promosi')
@section('page_title', 'Kelola Promosi')

@section('content')
    <div class="admin-card mb-4">
        <div class="admin-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar Promosi</h2>
                <p class="small text-muted mb-0">Kelola informasi promo yang ditampilkan pada landing page.</p>
            </div>
            <a href="{{ route('admin.promotions.create') }}" class="btn btn-maroon dashboard-header-action px-4">
                Tambah Promosi
            </a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($promotions as $promotion)
            <div class="col-12 col-md-6">
                <div class="admin-card h-100 overflow-hidden">
                    @if($promotion->image_url)
                        <div style="aspect-ratio: 16 / 9; overflow: hidden;">
                            <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    @endif
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge {{ $promotion->is_active ? 'product-status-positive' : 'product-status-muted' }}">
                                {{ $promotion->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if($promotion->period)
                                <small class="text-muted">{{ $promotion->period }}</small>
                            @endif
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ $promotion->title }}</h3>
                        <p class="text-muted small flex-grow-1 mb-3">{{ $promotion->description }}</p>
                        <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                            <a href="{{ route('admin.promotions.edit', $promotion) }}" class="btn btn-sm btn-outline-primary dashboard-table-action">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.promotions.destroy', $promotion) }}" onsubmit="return confirm(@js('Yakin ingin menghapus promosi “'.$promotion->title.'”?'));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger dashboard-table-action">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="admin-card p-5 text-center text-muted">
                    Belum ada promosi. <a href="{{ route('admin.promotions.create') }}">Tambah promosi pertama</a>.
                </div>
            </div>
        @endforelse
    </div>

    @if($promotions->hasPages())
        <div class="mt-4">{{ $promotions->links() }}</div>
    @endif
@endsection
