<a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
    <i class="bi bi-speedometer2"></i>Dashboard
</a>
<a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
    <i class="bi bi-basket2"></i>Produk & Variasi
</a>
<a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
    <i class="bi bi-tags"></i>Kategori
</a>
<a class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}" href="{{ route('admin.promotions.index') }}">
    <i class="bi bi-megaphone"></i>Promosi
</a>
<a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}">
    <i class="bi bi-chat-quote"></i>Testimoni
</a>
<a class="nav-link {{ request()->routeIs('admin.store-settings.*') ? 'active' : '' }}" href="{{ route('admin.store-settings.edit') }}">
    <i class="bi bi-sliders"></i>Konten & Profil Toko
</a>
