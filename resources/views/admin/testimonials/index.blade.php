@extends('layouts.admin')

@section('title', 'Kelola Testimoni')
@section('page_title', 'Kelola Testimoni Pelanggan')

@section('content')
    <div class="admin-card mb-4">
        <div class="admin-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar Testimoni</h2>
                <p class="small text-muted mb-0">Testimoni dikelola penuh oleh admin dan ditampilkan pada landing page.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-maroon dashboard-header-action px-4">
                Tambah Testimoni
            </a>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nama Pelanggan</th>
                        <th scope="col">Isi Testimoni</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $testimonial)
                        <tr>
                            <td class="fw-bold" style="min-width: 200px;">{{ $testimonial->customer_name }}</td>
                            <td class="text-muted">"{{ $testimonial->content }}"</td>
                            <td class="text-end" style="min-width: 150px;">
                                <div class="product-row-actions">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-outline-primary product-row-action">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm(@js('Yakin ingin menghapus testimoni dari “'.$testimonial->customer_name.'”?'));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger product-row-action">
                                            Hapus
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
