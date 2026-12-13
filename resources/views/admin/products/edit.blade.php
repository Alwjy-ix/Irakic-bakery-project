@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk & Variasi')

@section('content')
    <p class="field-help mb-3">Informasi produk dan tiap variasi disimpan terpisah. Simpan perubahan pada bagian yang ingin diperbarui.</p>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h5 fw-bold mb-1">Informasi Produk</h2>
                    <p class="text-muted small mb-0">Perbarui data utama produk tanpa mengubah variasi yang sudah ada.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('admin.products._form', ['product' => $product, 'categories' => $categories])

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-maroon px-4">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-4">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Pengelolaan Variasi Produk (PRD 5.2) --}}
        <div class="col-12 col-xl-5">
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h2 class="h5 fw-bold mb-1">Tambah Variasi Produk</h2>
                    <p class="text-muted small mb-0">Variasi baru disimpan melalui formulir terpisah.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.products.variations.store', $product) }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label for="variation_name" class="form-label fw-semibold">Nama Variasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="variation_name" name="name" placeholder="Misal: Keju Susu / Ukuran Jumbo" data-counter-max="120" required>
                        </div>
                        <div class="col-12">
                            <label for="variation_price" class="form-label fw-semibold">Harga Variasi (Rp) <span class="text-danger">*</span></label>
                            <input type="number" min="0" max="999999999" step="1" class="form-control" id="variation_price" name="price" placeholder="15000" required>
                            <div class="field-help">Maksimal Rp 999.999.999.</div>
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-gold">
                                Tambah Variasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h5 fw-bold mb-1">Daftar Variasi ({{ $product->variations->count() }})</h2>
                    <p class="text-muted small mb-0">Ubah satu variasi lalu tekan Simpan pada baris tersebut.</p>
                </div>
                <div class="card-body p-3">
                    <div class="variation-table-header row g-2 mb-2" aria-hidden="true">
                        <div class="col-12 col-sm-5">Nama variasi</div>
                        <div class="col-7 col-sm-4">Harga (Rp)</div>
                        <div class="col-5 col-sm-3 text-end">Aksi</div>
                    </div>
                    @forelse($product->variations as $variation)
                        <div class="variation-item mb-2" data-variation-row data-original-name="{{ $variation->name }}" data-original-price="{{ (int) $variation->price }}">
                            <form method="POST" action="{{ route('admin.products.variations.update', [$product, $variation]) }}" class="row g-2 align-items-start">
                                @csrf
                                @method('PUT')
                                <div class="col-12 col-sm-5">
                                    <label class="visually-hidden" for="variation_update_name_{{ $variation->id }}">Nama variasi {{ $variation->name }}</label>
                                    <input type="text" id="variation_update_name_{{ $variation->id }}" name="name" class="form-control" value="{{ $variation->name }}" data-counter-max="120" required>
                                </div>
                                <div class="col-7 col-sm-4">
                                    <label class="visually-hidden" for="variation_update_price_{{ $variation->id }}">Harga variasi {{ $variation->name }}</label>
                                    <input type="number" id="variation_update_price_{{ $variation->id }}" min="0" max="999999999" step="1" name="price" class="form-control" value="{{ (int) $variation->price }}" required>
                                </div>
                                <div class="col-5 col-sm-3 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                    </button>
                                </div>
                                <div class="col-12">
                                    <span class="variation-dirty-state d-none">Belum disimpan</span>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.products.variations.destroy', [$product, $variation]) }}" class="variation-delete-form" onsubmit="return confirm(@js('Hapus variasi “'.$variation->name.'”?'));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    Hapus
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-variation-row]').forEach((row) => {
        const nameInput = row.querySelector('[name="name"]');
        const priceInput = row.querySelector('[name="price"]');
        const dirtyState = row.querySelector('.variation-dirty-state');

        const updateDirtyState = () => {
            const isDirty = nameInput.value !== row.dataset.originalName
                || priceInput.value !== row.dataset.originalPrice;
            dirtyState.classList.toggle('d-none', !isDirty);
        };

        nameInput.addEventListener('input', updateDirtyState);
        priceInput.addEventListener('input', updateDirtyState);
        updateDirtyState();
    });
});
</script>
@endpush
