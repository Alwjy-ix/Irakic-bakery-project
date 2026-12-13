@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.products._form', ['categories' => $categories])

        <div class="admin-card mt-4">
            <div class="admin-card-header">
                <h2 class="h5 fw-bold mb-1">Variasi Produk <span class="optional-label">(opsional)</span></h2>
                <p class="text-muted small mb-0">Tambahkan pilihan rasa atau ukuran beserta harganya. Setiap variasi disimpan bersama produk ini.</p>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <p class="field-help mb-0">Nama variasi maksimal 120 karakter. Harga maksimal Rp 999.999.999.</p>
                    <button type="button" id="addVariationRowBtn" class="btn btn-outline-primary">
                        Tambah Variasi
                    </button>
                </div>

                <div id="variationRowsContainer" class="variation-rows">
                    @foreach(old('variations', []) as $idx => $var)
                        <div class="variation-row row g-2 align-items-start">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" for="variation_name_{{ $idx }}">Nama Variasi</label>
                                <input type="text" id="variation_name_{{ $idx }}" name="variations[{{ $idx }}][name]" class="form-control @error("variations.$idx.name") is-invalid @enderror" placeholder="Nama variasi (misal: Cokelat Keju)" value="{{ $var['name'] ?? '' }}" data-counter-max="120" required>
                                @error("variations.$idx.name")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold" for="variation_price_{{ $idx }}">Harga Variasi (Rp)</label>
                                <input type="number" id="variation_price_{{ $idx }}" min="0" max="999999999" step="1" name="variations[{{ $idx }}][price]" class="form-control @error("variations.$idx.price") is-invalid @enderror" placeholder="Harga variasi" value="{{ $var['price'] ?? '' }}" required>
                                @error("variations.$idx.price")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-2">
                                <span class="form-label small fw-semibold d-block">&nbsp;</span>
                                <button type="button" class="btn btn-outline-danger w-100 js-remove-variation">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-maroon px-4">
                        Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-4">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('variationRowsContainer');
    const addBtn = document.getElementById('addVariationRowBtn');
    let index = 0;

    addBtn?.addEventListener('click', () => {
        while (document.getElementById(`variation_name_${index}`)) {
            index++;
        }

        const row = document.createElement('div');
        row.className = 'variation-row row g-2 align-items-start';
        row.innerHTML = `
            <div class="col-md-6">
                <label class="form-label small fw-semibold" for="variation_name_${index}">Nama Variasi</label>
                <input type="text" id="variation_name_${index}" name="variations[${index}][name]" class="form-control" placeholder="Nama variasi (misal: Cokelat Keju)" data-counter-max="120" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold" for="variation_price_${index}">Harga Variasi (Rp)</label>
                <input type="number" id="variation_price_${index}" min="0" max="999999999" step="1" name="variations[${index}][price]" class="form-control" placeholder="Harga variasi" required>
            </div>
            <div class="col-md-2">
                <span class="form-label small fw-semibold d-block">&nbsp;</span>
                <button type="button" class="btn btn-outline-danger w-100 js-remove-variation">Hapus</button>
            </div>
        `;
        container.appendChild(row);
        index++;
    });

    container?.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-remove-variation');
        if (btn) {
            btn.closest('.variation-row')?.remove();
        }
    });
});
</script>
@endpush
