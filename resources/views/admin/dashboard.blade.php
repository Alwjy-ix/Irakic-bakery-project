@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Dashboard')

@section('content')
    {{-- 4 Kartu Ringkasan sesuai PRD 4.2.2 --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="dashboard-stat-label d-block mb-1">Total Produk</span>
                    <span class="dashboard-stat-value h2 mb-0">{{ $totalProducts }}</span>
                </div>
                <span class="stat-icon dashboard-stat-icon" aria-hidden="true">
                    <i class="bi bi-basket2-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="dashboard-stat-label d-block mb-1">Total Produk Aktif</span>
                    <span class="dashboard-stat-value h2 mb-0">{{ $activeProducts }}</span>
                </div>
                <span class="stat-icon dashboard-stat-icon" aria-hidden="true">
                    <i class="bi bi-check-circle-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="dashboard-stat-label d-block mb-1">Total Kategori</span>
                    <span class="dashboard-stat-value h2 mb-0">{{ $totalCategories }}</span>
                </div>
                <span class="stat-icon dashboard-stat-icon" aria-hidden="true">
                    <i class="bi bi-tags-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card dashboard-stat-card p-3 p-lg-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <span class="dashboard-stat-label d-block mb-1">Total Testimoni</span>
                    <span class="dashboard-stat-value h2 mb-0">{{ $totalTestimonials }}</span>
                </div>
                <span class="stat-icon dashboard-stat-icon" aria-hidden="true">
                    <i class="bi bi-chat-quote-fill"></i>
                </span>
            </div>
        </div>
    </div>

    {{-- 2 Grafik Dashboard sesuai PRD 4.2.3 --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <div class="card dashboard-panel h-100">
                <div class="card-header dashboard-panel-header">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Produk per Kategori</h2>
                        <p class="small text-muted mb-0">Jumlah produk pada setiap kategori.</p>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div style="height: 290px;">
                        <canvas id="productsByCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card dashboard-panel h-100">
                <div class="card-header dashboard-panel-header">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Status Produk</h2>
                        <p class="small text-muted mb-0">Perbandingan produk aktif dan tidak aktif.</p>
                    </div>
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
    <div class="card dashboard-panel dashboard-recent-products">
        <div class="card-header dashboard-panel-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Produk Terbaru</h2>
                <p class="small text-muted mb-0">Produk yang terakhir ditambahkan ke katalog.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-maroon rounded-pill px-3 dashboard-header-action">
                    Tambah Produk
                </a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary rounded-pill px-3 dashboard-header-action">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Produk</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Harga Produk</th>
                        <th scope="col">Status Produk</th>
                        <th scope="col">Ketersediaan</th>
                        <th scope="col" class="text-end">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProducts as $product)
                        <tr>
                            <td data-label="Produk">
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
                            <td data-label="Kategori">{{ $product->category?->name ?? '-' }}</td>
                            <td data-label="Harga Produk" class="fw-semibold">{{ $product->formatted_price }}</td>
                            <td data-label="Status Produk">
                                <span class="badge {{ $product->isActive() ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                    {{ $product->isActive() ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td data-label="Ketersediaan">
                                <span class="badge {{ $product->isAvailable() ? 'bg-info text-dark' : 'bg-warning text-dark' }} rounded-pill">
                                    {{ $product->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                                </span>
                            </td>
                            <td data-label="Tindakan" class="text-end">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary rounded-pill dashboard-table-action" aria-label="Ubah produk {{ $product->name }}">
                                    Ubah Produk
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
