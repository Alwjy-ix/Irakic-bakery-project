@extends('layouts.app')

@section('title', 'Login Admin — Irakic Bakery')

@section('content')
<div class="min-vh-100 d-flex align-items-center py-5" style="background: radial-gradient(circle at top right, rgba(217, 164, 65, 0.2), transparent 45%), linear-gradient(135deg, #54131C 0%, #761F2B 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="card border-0 rounded-4 shadow-lg overflow-hidden">
                    <div class="p-4 p-sm-5 bg-white">
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/store/logo.jpeg') }}" onerror="this.style.display='none'" alt="Logo Irakic Bakery" width="64" height="64" class="rounded-4 border mb-3 object-fit-cover">
                            <h1 class="h3 fw-bold text-primary mb-1">Login Admin</h1>
                            <p class="text-muted small mb-0">Masuk ke Dashboard Pengelolaan Toko Roti Irakic</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 small" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="alert alert-success rounded-3 small" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">Email Admin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                                    <input
                                        type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="admin@irakicbakery.com"
                                    >
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold small">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                    >
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat sesi login saya
                                </label>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-maroon btn-lg rounded-pill">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
                                </button>
                            </div>
                        </form>

                        <div class="text-center pt-3 border-top">
                            <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
