@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf

                @include('admin.products._form', ['categories' => $categories])

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="h6 fw-bold text-primary mb-0">Variasi Produk (Opsional)</h3>
                        <small class="text-muted">Tambahkan variasi seperti pilihan rasa atau ukuran beserta harganya.</small>
                    </div>
                    <button type="button" id="addVariationRowBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Variasi
                    </button>
                </div>

                <div id="variationRowsContainer" class="d-flex flex-column gap-2 mb-4">
                    @foreach(old('variations', []) as $idx => $var)
                        <div class="row g-2 align-items-center variation-row">
                            <div class="col-md-6">
                                <input type="text" name="variations[{{ $idx }}][name]" class="form-control" placeholder="Nama variasi (misal: Cokelat Keju)" value="{{ $var['name'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <input type="number" min="0" step="100" name="variations[{{ $idx }}][price]" class="form-control" placeholder="Harga variasi (Rp)" value="{{ $var['price'] ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 js-remove-variation">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-maroon rounded-pill px-4">
                        <i class="bi bi-save me-1"></i>Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('variationRowsContainer');
    const addBtn = document.getElementById('addVariationRowBtn');
    let index = container.querySelectorAll('.variation-row').length;

    addBtn?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center variation-row';
        row.innerHTML = `
            <div class="col-md-6">
                <input type="text" name="variations[${index}][name]" class="form-control" placeholder="Nama variasi (misal: Cokelat Keju)" required>
            </div>
            <div class="col-md-4">
                <input type="number" min="0" step="100" name="variations[${index}][price]" class="form-control" placeholder="Harga variasi (Rp)" required>
            </div>
            <div class="col-md-2">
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
