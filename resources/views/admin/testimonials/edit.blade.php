@extends('layouts.admin')

@section('title', 'Edit Testimoni')
@section('page_title', 'Edit Testimoni Pelanggan')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h5 fw-bold mb-1">Informasi Testimoni</h2>
                    <p class="small text-muted mb-0">Nama pelanggan maksimal 120 karakter dan isi testimoni maksimal 1.000 karakter.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group-box">
                            <div class="form-group-title">Identitas pelanggan</div>
                            <label for="customer_name" class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" data-counter-max="120" required>
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group-box">
                            <div class="form-group-title">Isi testimoni</div>
                            <label for="content" class="form-label fw-semibold">Isi Testimoni <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="4" data-counter-max="1000" required>{{ old('content', $testimonial->content) }}</textarea>
                            @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-maroon dashboard-header-action px-4">Simpan Perubahan</button>
                            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-light border dashboard-header-action px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
