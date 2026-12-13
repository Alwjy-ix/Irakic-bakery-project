@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h5 fw-bold mb-1">Informasi Kategori</h2>
                    <p class="small text-muted mb-0">Nama kategori harus unik dan maksimal 100 karakter.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group-box">
                            <div class="form-group-title">Nama kategori</div>
                            <label for="name" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" data-counter-max="100" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-maroon dashboard-header-action px-4">Simpan Perubahan</button>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-light border dashboard-header-action px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
