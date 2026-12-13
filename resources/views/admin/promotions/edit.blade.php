@extends('layouts.admin')

@section('title', 'Edit Promosi')
@section('page_title', 'Edit Promosi')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h5 fw-bold mb-1">Informasi Promosi</h2>
                    <p class="small text-muted mb-0">Promosi aktif ditampilkan di bagian Promosi pada landing page.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.promotions.update', $promotion) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group-box">
                            <div class="form-group-title">Isi promosi</div>
                            <div>
                                <label for="title" class="form-label fw-semibold">Judul Promosi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $promotion->title) }}" data-counter-max="150" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="description" class="form-label fw-semibold">Deskripsi Promosi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" data-counter-max="2000" required>{{ old('description', $promotion->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="period" class="form-label fw-semibold">Periode Promosi <span class="optional-label">(opsional)</span></label>
                                <input type="text" class="form-control @error('period') is-invalid @enderror" id="period" name="period" value="{{ old('period', $promotion->period) }}" placeholder="Contoh: 1 - 31 Desember 2026" data-counter-max="120">
                                <div class="form-text">Isi rentang tanggal mulai dan akhir promosi.</div>
                                @error('period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="form-group-box">
                            <div class="form-group-title">Tampilan promosi</div>
                            <div>
                                <label for="image" class="form-label fw-semibold">Gambar Promosi <span class="optional-label">(opsional)</span></label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                                <div class="form-text">Format JPG, JPEG, PNG, atau WebP. Maksimal 5 MB.</div>
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if($promotion->image_url)
                                    <div class="image-preview mt-3">
                                        <span class="image-preview-label">Gambar saat ini</span>
                                        <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}" width="180" class="rounded-3 border">
                                    </div>
                                @endif
                            </div>

                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $promotion->is_active))>
                                <label class="form-check-label fw-semibold" for="is_active">Tampilkan promosi di landing page</label>
                                <div class="form-text">Jika tidak aktif, promosi tidak muncul di landing page.</div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-maroon dashboard-header-action px-4">Simpan Perubahan</button>
                            <a href="{{ route('admin.promotions.index') }}" class="btn btn-light border dashboard-header-action px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
