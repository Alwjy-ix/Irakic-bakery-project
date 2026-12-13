@extends('layouts.admin')

@section('title', 'Konten & Profil Toko')
@section('page_title', 'Kelola Konten & Profil Toko')

@section('content')
    <form method="POST" action="{{ route('admin.store-settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Identitas & Hero Banner --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 rounded-4 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h2 class="h5 fw-bold text-primary mb-0">Identitas & Hero Banner</h2>
                    </div>
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <div>
                            <label for="store_name" class="form-label fw-semibold">Nama Toko <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('store_name') is-invalid @enderror" id="store_name" name="store_name" value="{{ old('store_name', $store->store_name) }}" required>
                            @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="headline" class="form-label fw-semibold">Headline Utama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('headline') is-invalid @enderror" id="headline" name="headline" value="{{ old('headline', $store->headline) }}" required>
                            @error('headline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="slogan" class="form-label fw-semibold">Slogan Toko <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('slogan') is-invalid @enderror" id="slogan" name="slogan" value="{{ old('slogan', $store->slogan) }}" required>
                            @error('slogan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="logo" class="form-label fw-semibold">Logo Toko (Opsional)</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp">
                            @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($store->logo_url)
                                <div class="mt-2">
                                    <img src="{{ $store->logo_url }}" alt="Logo Toko" width="80" class="rounded-3 border">
                                </div>
                            @endif
                        </div>

                        <div>
                            <label for="hero_banner" class="form-label fw-semibold">Foto Hero Banner (Opsional)</label>
                            <input type="file" class="form-control @error('hero_banner') is-invalid @enderror" id="hero_banner" name="hero_banner" accept=".jpg,.jpeg,.png,.webp">
                            @error('hero_banner')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($store->hero_banner_url)
                                <div class="mt-2">
                                    <img src="{{ $store->hero_banner_url }}" alt="Hero Banner" class="img-fluid rounded-3 border" style="max-height: 150px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kontak, Lokasi & Media Sosial --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 rounded-4 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h2 class="h5 fw-bold text-primary mb-0">Kontak, Lokasi & Media Sosial</h2>
                    </div>
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $store->whatsapp) }}" placeholder="083802765390" required>
                                @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="operational_hours" class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('operational_hours') is-invalid @enderror" id="operational_hours" name="operational_hours" value="{{ old('operational_hours', $store->operational_hours) }}" required>
                                @error('operational_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="address" class="form-label fw-semibold">Alamat Lengkap Toko <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2" required>{{ old('address', $store->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="google_maps_url" class="form-label fw-semibold">Link Google Maps</label>
                            <input type="url" class="form-control @error('google_maps_url') is-invalid @enderror" id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url', $store->google_maps_url) }}">
                            @error('google_maps_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="shopee_store_url" class="form-label fw-semibold">Link Toko Shopee <span class="text-danger">*</span></label>
                            <input type="url" class="form-control @error('shopee_store_url') is-invalid @enderror" id="shopee_store_url" name="shopee_store_url" value="{{ old('shopee_store_url', $store->shopee_store_url) }}" required>
                            @error('shopee_store_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tiktok_url" class="form-label fw-semibold">Link TikTok</label>
                                <input type="url" class="form-control @error('tiktok_url') is-invalid @enderror" id="tiktok_url" name="tiktok_url" value="{{ old('tiktok_url', $store->tiktok_url) }}">
                                @error('tiktok_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="instagram_url" class="form-label fw-semibold">Link Instagram</label>
                                <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $store->instagram_url) }}">
                                @error('instagram_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="facebook_url" class="form-label fw-semibold">Link Facebook</label>
                                <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $store->facebook_url) }}">
                                @error('facebook_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Profil, Sejarah & Keunggulan --}}
            <div class="col-12">
                <div class="card border-0 rounded-4 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h2 class="h5 fw-bold text-primary mb-0">Profil, Sejarah & Keunggulan Produk</h2>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="description" class="form-label fw-semibold">Deskripsi / Profil Toko <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $store->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="history" class="form-label fw-semibold">Sejarah Singkat Toko</label>
                                <textarea class="form-control @error('history') is-invalid @enderror" id="history" name="history" rows="4">{{ old('history', $store->history) }}</textarea>
                                @error('history')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="advantages" class="form-label fw-semibold">Keunggulan Produk (1 poin per baris)</label>
                                <textarea class="form-control @error('advantages') is-invalid @enderror" id="advantages" name="advantages" rows="4">{{ old('advantages', $store->advantages) }}</textarea>
                                <div class="form-text">Gunakan format "Judul — Penjelasan" di setiap baris untuk tampilan kartu keunggulan.</div>
                                @error('advantages')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="product_summary" class="form-label fw-semibold">Informasi Singkat Produk yang Dijual</label>
                                <textarea class="form-control @error('product_summary') is-invalid @enderror" id="product_summary" name="product_summary" rows="4">{{ old('product_summary', $store->product_summary) }}</textarea>
                                @error('product_summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-maroon btn-lg rounded-pill px-5">
                                <i class="bi bi-save me-2"></i>Simpan Pengaturan Toko
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
