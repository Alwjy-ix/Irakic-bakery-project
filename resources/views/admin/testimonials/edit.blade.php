@extends('layouts.admin')

@section('title', 'Edit Testimoni')
@section('page_title', 'Edit Testimoni Pelanggan')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" required>
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label fw-semibold">Isi Testimoni <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="4" required>{{ old('content', $testimonial->content) }}</textarea>
                            @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-maroon rounded-pill px-4">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
