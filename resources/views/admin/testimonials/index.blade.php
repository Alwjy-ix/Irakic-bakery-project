@extends('layouts.admin')

@section('title', 'Kelola Testimoni')
@section('page_title', 'Kelola Testimoni Pelanggan')

@section('content')
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3 p-lg-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold text-primary mb-1">Daftar Testimoni</h2>
                <p class="small text-muted mb-0">Testimoni dikelola penuh oleh admin dan ditampilkan pada landing page.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-maroon rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i>Tambah Testimoni
            </a>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Isi Testimoni</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $testimonial)
                        <tr>
                            <td class="fw-bold" style="min-width: 200px;">{{ $testimonial->customer_name }}</td>
                            <td class="text-muted">"{{ $testimonial->content }}"</td>
                            <td class="text-end" style="min-width: 150px;">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada testimoni.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
@endsection
