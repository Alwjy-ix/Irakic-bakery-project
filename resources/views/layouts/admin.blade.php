<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — Irakic Bakery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-shell">
<div class="d-flex min-vh-100">
    {{-- Desktop Sidebar --}}
    <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
        <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-white border-opacity-25">
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center bg-warning text-dark fw-bold" style="width: 38px; height: 38px;">
                <i class="bi bi-shop fs-5"></i>
            </span>
            <div>
                <div class="font-display fw-bold fs-5 lh-1 text-white">Irakic Bakery</div>
                <small class="text-white-50">Panel Admin</small>
            </div>
        </div>

        <nav class="nav flex-column gap-1 flex-grow-1">
            @include('admin.partials.sidebar-links')
        </nav>

        <div class="pt-3 mt-3 border-top border-white border-opacity-25">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm w-100 rounded-pill mb-2">
                <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-gold btn-sm w-100 rounded-pill">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start admin-sidebar text-white" tabindex="-1" id="adminMobileSidebar" aria-labelledby="adminMobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-white border-opacity-25">
            <h5 class="offcanvas-title font-display text-white" id="adminMobileSidebarLabel">Irakic Bakery Admin</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <nav class="nav flex-column gap-1 flex-grow-1">
                @include('admin.partials.sidebar-links')
            </nav>
            <div class="pt-3 mt-3 border-top border-white border-opacity-25">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm w-100 rounded-pill mb-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-gold btn-sm w-100 rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Main Content Area --}}
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <header class="admin-topbar bg-white border-bottom px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between gap-3 sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-primary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar" aria-label="Buka menu admin">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h4 fw-bold text-primary mb-0">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted d-none d-sm-inline">
                    <i class="bi bi-person-circle me-1 text-primary"></i>{{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-lg-none">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" aria-label="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                    <strong class="d-block mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Periksa kembali input Anda:</strong>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
