<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($store->store_name ?? 'Irakic Bakery').' — Roti Berkualitas Setiap Hari')</title>
    <meta name="description" content="@yield('meta_description', $store->description ?? 'Website resmi Toko Roti Irakic Palembang — Bakery, Pempek & Coffee.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if(isset($store) && $store->logo_url)
        <link rel="icon" href="{{ $store->logo_url }}">
    @endif

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @yield('content')
    @stack('scripts')
</body>
</html>
