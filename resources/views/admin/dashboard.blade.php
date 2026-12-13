@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Dashboard')

@section('content')
    {{-- 4 Kartu Ringkasan sesuai PRD 4.2.2 --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Produk</span>
                    <span class="h2 fw-bold text-primary mb-0">{{ $totalProducts }}</span>
                </div>
                <span class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-basket2-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Produk Aktif</span>
                    <span class="h2 fw-bold text-success mb-0">{{ $activeProducts }}</span>
                </div>
                <span class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Kategori</span>
                    <span class="h2 fw-bold text-warning mb-0">{{ $totalCategories }}</span>
                </div>
                <span class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-tags-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Testimoni</span>
                    <span class="h2 fw-bold text-dark mb-0">{{ $totalTestimonials }}</span>
                </div>
                <span class="stat-icon" style="background-color: var(--irakic-gold-soft); color: var(--irakic-maroon);">
                    <i class="bi bi-chat-quote-fill"></i>
                </span>
            </div>
        </div>
    </div>

    {{-- 2 Grafik Dashboard sesuai PRD 4.2.3 --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h2 class="h5 fw-bold text-primary mb-0">Jumlah Produk Berdasarkan Kategori</h2>
                </div>
                <div class="card-body p-4">
                    <div style="height: 290px;">
                        <canvas id="productsByCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h2 class="h5 fw-bold text-primary mb-0">Status Produk</h2>
                </div>
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center">
                    <div style="height: 240px; width: 100%; max-width: 280px;">
                        <canvas id="productStatusChart"></canvas>
                    </div>
                    <div class="d-flex gap-4 mt-3 small text-muted">
                        <span><strong class="text-success">{{ $activeProducts }}</strong> Aktif</span>
                        <span><strong class="text-secondary">{{ $inactiveProducts }}</strong> Tidak Aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Produk Terbaru & Akses Cepat --}}
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 fw-bold text-primary mb-0">Produk Terbaru</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-maroon btn-sm rounded-pill px-3">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                </a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Kelola Semua
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Dasar</th>
                        <th>Publikasi</th>
                        <th>Ketersediaan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProducts as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="44" height="44" class="rounded-3 object-fit-cover border">
                                    <div>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        @if($product->is_featured)
                                            <span class="badge badge-featured rounded-pill">Unggulan</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td class="fw-semibold">{{ $product->formatted_price }}</td>
                            <td>
                                <span class="badge {{ $product->isActive() ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                    {{ $product->isActive() ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->isAvailable() ? 'bg-info text-dark' : 'bg-warning text-dark' }} rounded-pill">
                                    {{ $product->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const categoryData = @json($categoryChart);
    const statusData = @json($statusChart);

    const catCtx = document.getElementById('productsByCategoryChart');
    if (catCtx && window.Chart) {
        new window.Chart(catCtx, {
            type: 'bar',
            data: {
                labels: categoryData.labels,
                datasets: [{
                    label: 'Jumlah Produk',
                    data: categoryData.counts,
                    backgroundColor: '#761F2B',
                    borderRadius: 8,
                    maxBarThickness: 48,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
            },
        });
    }

    const statusCtx = document.getElementById('productStatusChart');
    if (statusCtx && window.Chart) {
        new window.Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.counts,
                    backgroundColor: ['#198754', '#6c757d'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });
    }
});
</script>
@endpush
