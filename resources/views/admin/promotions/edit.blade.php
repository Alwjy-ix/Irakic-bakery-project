@extends('layouts.admin')

@section('title', 'Edit Promosi')
@section('page_title', 'Edit Promosi')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.promotions.update', $promotion) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Judul Promosi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $promotion->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="period" class="form-label fw-semibold">Periode Promosi (Opsional)</label>
                            <input type="text" class="form-control @error('period') is-invalid @enderror" id="period" name="period" value="{{ old('period', $promotion->period) }}">
                            @error('period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi Promosi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $promotion->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">Gambar Promosi (Opsional)</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text">Format: JPG, JPEG, PNG, atau WebP (maks. 5 MB).</div>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($promotion->image_url)
                                <div class="mt-2">
                                    <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}" width="180" class="rounded-3 border">
                                </div>
                            @endif
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $promotion->is_active))>
                            <label class="form-check-label fw-semibold" for="is_active">Tampilkan promosi di halaman publik</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-maroon rounded-pill px-4">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.promotions.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
