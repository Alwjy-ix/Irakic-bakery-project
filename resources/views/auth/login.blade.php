@extends('layouts.app')

@section('title', 'Login Admin — Irakic Bakery')

@section('content')
<div class="login-page min-vh-100 d-flex align-items-center py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-lg-9 col-xl-8">
                <div class="login-card row g-0 overflow-hidden">
                    <div class="col-lg-5 login-brand-panel d-flex flex-column justify-content-between">
                        <div>
                            <span class="login-brand-kicker">Panel Admin</span>
                            <p class="login-brand-name mb-4">Irakic Bakery</p>
                        </div>
                        <div>
                            <h2 class="login-brand-heading">Kelola toko dengan mudah.</h2>
                            <p class="login-brand-copy mb-0">Perbarui produk, informasi toko, promosi, dan testimoni melalui satu tempat.</p>
                        </div>
                        <span class="login-brand-caption">Roti Berkualitas Setiap Hari</span>
                    </div>

                    <div class="col-lg-7 login-form-panel">
                        <div class="login-form-header mb-4">
                            <span class="login-form-kicker">Selamat datang kembali</span>
                            <h1 class="h2 fw-bold text-primary mb-2">Login Admin</h1>
                            <p class="text-muted mb-0">Masuk ke Dashboard Pengelolaan Toko Roti Irakic.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 small" role="alert">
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
                                <label for="email" class="form-label fw-semibold">Email Admin</label>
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

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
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

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember">
                                    Ingat sesi login saya
                                </label>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-maroon btn-lg rounded-pill login-submit">
                                    Masuk ke Dashboard
                                </button>
                            </div>
                        </form>

                        <div class="login-return-link pt-3">
                            <a href="{{ route('home') }}" class="text-decoration-none">
                                Kembali ke Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
