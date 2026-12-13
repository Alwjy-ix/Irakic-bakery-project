@extends('layouts.admin')

@section('title', 'Konten & Profil Toko')
@section('page_title', 'Kelola Konten & Profil Toko')

@section('content')
    <form class="store-settings-form" method="POST" action="{{ route('admin.store-settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p class="store-settings-required-note mb-3"><span class="text-danger">*</span> wajib diisi</p>

        <div class="row g-4">
            {{-- Identitas & Hero Banner --}}
            <div class="col-12 col-xl-6">
                <div class="card admin-card">
                    <div class="card-header admin-card-header">
                        <h2 class="h5 fw-bold mb-1">Identitas & Hero Banner</h2>
                        <p class="text-muted small mb-0">Atur nama toko, teks utama, logo, dan gambar pembuka halaman.</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group-box">
                            <h3 class="form-group-title">Identitas toko</h3>
                            <div>
                                <label for="store_name" class="form-label fw-semibold">Nama Toko <span class="text-danger">*</span></label>
                                <p class="field-land-location mb-2">Tampil di: navbar, judul profil, hero cadangan, dan footer.</p>
                                <input type="text" class="form-control @error('store_name') is-invalid @enderror" id="store_name" name="store_name" value="{{ old('store_name', $store->store_name) }}" data-counter-max="120" required>
                                @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="headline" class="form-label fw-semibold">Headline Utama <span class="text-danger">*</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian utama (hero) pada halaman landing.</p>
                                <input type="text" class="form-control @error('headline') is-invalid @enderror" id="headline" name="headline" value="{{ old('headline', $store->headline) }}" data-counter-max="200" required>
                                @error('headline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="slogan" class="form-label fw-semibold">Slogan Toko <span class="text-danger">*</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian hero, tepat di bawah headline.</p>
                                <input type="text" class="form-control @error('slogan') is-invalid @enderror" id="slogan" name="slogan" value="{{ old('slogan', $store->slogan) }}" data-counter-max="255" required>
                                @error('slogan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="form-group-box">
                            <h3 class="form-group-title">Gambar toko</h3>
                            <div>
                                <label for="logo" class="form-label fw-semibold">Logo Toko <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: navbar sebagai logo dan identitas toko.</p>
                                <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp">
                                <p class="field-help mb-0">Format JPG, PNG, atau WebP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti.</p>
                                @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if($store->logo_url)
                                    <div class="image-preview mt-3">
                                        <span class="image-preview-label">Gambar saat ini</span>
                                        <img src="{{ $store->logo_url }}" alt="Logo Toko saat ini" class="store-settings-preview rounded-3 border">
                                    </div>
                                @endif
                                <div class="image-preview mt-3 d-none" data-new-preview-for="logo">
                                    <span class="image-preview-label">Gambar baru</span>
                                    <img src="" alt="Pratinjau logo baru" class="store-settings-preview rounded-3 border">
                                </div>
                            </div>

                            <div>
                                <label for="hero_banner" class="form-label fw-semibold">Foto Hero Banner <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: banner utama halaman landing.</p>
                                <input type="file" class="form-control @error('hero_banner') is-invalid @enderror" id="hero_banner" name="hero_banner" accept=".jpg,.jpeg,.png,.webp">
                                <p class="field-help mb-0">Format JPG, PNG, atau WebP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti.</p>
                                @error('hero_banner')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if($store->hero_banner_url)
                                    <div class="image-preview mt-3">
                                        <span class="image-preview-label">Gambar saat ini</span>
                                        <img src="{{ $store->hero_banner_url }}" alt="Hero Banner saat ini" class="store-settings-preview store-settings-preview-wide rounded-3 border">
                                    </div>
                                @endif
                                <div class="image-preview mt-3 d-none" data-new-preview-for="hero_banner">
                                    <span class="image-preview-label">Gambar baru</span>
                                    <img src="" alt="Pratinjau hero banner baru" class="store-settings-preview store-settings-preview-wide rounded-3 border">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kontak, Lokasi & Media Sosial --}}
            <div class="col-12 col-xl-6">
                <div class="card admin-card">
                    <div class="card-header admin-card-header">
                        <h2 class="h5 fw-bold mb-1">Kontak, Lokasi & Media Sosial</h2>
                        <p class="text-muted small mb-0">Atur cara pelanggan menghubungi toko dan lokasi kunjungan.</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group-box">
                            <h3 class="form-group-title">Kontak dan jam buka</h3>
                            <div class="row g-3">
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian Kontak & Lokasi dan tombol WhatsApp mengambang.</p>
                                <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $store->whatsapp) }}" placeholder="083802765390" required>
                                <p class="field-help mb-0">Gunakan format <strong>08xxxxxxxxxx</strong> atau <strong>+62xxxxxxxxxx</strong>.</p>
                                @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="operational_hours" class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian Kontak & Lokasi dan ringkasan Google Maps.</p>
                                <input type="text" class="form-control @error('operational_hours') is-invalid @enderror" id="operational_hours" name="operational_hours" value="{{ old('operational_hours', $store->operational_hours) }}" data-counter-max="150" required>
                                @error('operational_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            </div>

                            <div>
                            <label for="address" class="form-label fw-semibold">Alamat Lengkap Toko <span class="text-danger">*</span></label>
                            <p class="field-land-location mb-2">Tampil di: Kontak & Lokasi, ringkasan Google Maps, dan footer.</p>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2" data-counter-max="1000" required>{{ old('address', $store->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="form-group-box">
                            <h3 class="form-group-title">Tautan toko dan media sosial</h3>
                            <div>
                            <label for="google_maps_url" class="form-label fw-semibold">Link Google Maps <span class="optional-label">(opsional)</span></label>
                            <p class="field-land-location mb-2">Tampil di: tombol "Buka Google Maps" pada bagian Kontak & Lokasi.</p>
                            <input type="url" class="form-control @error('google_maps_url') is-invalid @enderror" id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url', $store->google_maps_url) }}" data-counter-max="1000">
                            @error('google_maps_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div>
                            <label for="shopee_store_url" class="form-label fw-semibold">Link Toko Shopee <span class="text-danger">*</span></label>
                            <p class="field-land-location mb-2">Tampil di: navbar, tombol Beli di Shopee, dan bagian Kontak & Lokasi.</p>
                            <input type="url" class="form-control @error('shopee_store_url') is-invalid @enderror" id="shopee_store_url" name="shopee_store_url" value="{{ old('shopee_store_url', $store->shopee_store_url) }}" data-counter-max="500" required>
                            @error('shopee_store_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tiktok_url" class="form-label fw-semibold">Link TikTok <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian Kontak & Lokasi.</p>
                                <input type="url" class="form-control @error('tiktok_url') is-invalid @enderror" id="tiktok_url" name="tiktok_url" value="{{ old('tiktok_url', $store->tiktok_url) }}" data-counter-max="500">
                                @error('tiktok_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="instagram_url" class="form-label fw-semibold">Link Instagram <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian Kontak & Lokasi.</p>
                                <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $store->instagram_url) }}" data-counter-max="500">
                                @error('instagram_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="facebook_url" class="form-label fw-semibold">Link Facebook <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian Kontak & Lokasi.</p>
                                <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $store->facebook_url) }}" data-counter-max="500">
                                @error('facebook_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Profil, Sejarah & Keunggulan --}}
            <div class="col-12">
                <div class="card admin-card">
                    <div class="card-header admin-card-header">
                        <h2 class="h5 fw-bold mb-1">Profil, Sejarah & Keunggulan Produk</h2>
                        <p class="text-muted small mb-0">Isi cerita dan keunggulan toko yang ditampilkan kepada pengunjung.</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group-box">
                            <h3 class="form-group-title">Profil toko</h3>
                            <div class="row g-3">
                            <div class="col-md-6">
                                <label for="description" class="form-label fw-semibold">Deskripsi / Profil Toko <span class="text-danger">*</span></label>
                                <p class="field-land-location mb-2">Tampil di: bagian Profil Toko.</p>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" data-counter-max="3000" required>{{ old('description', $store->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="history" class="form-label fw-semibold">Sejarah Singkat Toko <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: kartu "Cerita Berdirinya Irakic" pada bagian Profil Toko.</p>
                                <textarea class="form-control @error('history') is-invalid @enderror" id="history" name="history" rows="4" data-counter-max="3000">{{ old('history', $store->history) }}</textarea>
                                @error('history')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="advantages" class="form-label fw-semibold">Keunggulan Produk <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: kartu "Keunggulan Produk Irakic" pada bagian Profil Toko.</p>
                                <textarea class="form-control @error('advantages') is-invalid @enderror" id="advantages" name="advantages" rows="5" data-counter-max="2000">{{ old('advantages', $store->advantages) }}</textarea>
                                <div class="advantages-helper">
                                    <p class="field-help mb-2">Tulis satu poin per baris dengan format: <strong>Judul — Penjelasan</strong>.</p>
                                    <p class="field-example mb-2">Contoh: Roti selalu segar — dibuat setiap hari agar kualitas tetap terjaga.</p>
                                    <p class="field-help mb-2">Tanda hubung biasa (-) tidak memisahkan judul dan penjelasan.</p>
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="insertAdvantagesDash" data-target="advantages">Sisipkan —</button>
                                </div>
                                @error('advantages')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="product_summary" class="form-label fw-semibold">Informasi Singkat Produk yang Dijual <span class="optional-label">(opsional)</span></label>
                                <p class="field-land-location mb-2">Tampil di: kartu "Produk yang Kami Sajikan" pada bagian Profil Toko.</p>
                                <textarea class="form-control @error('product_summary') is-invalid @enderror" id="product_summary" name="product_summary" rows="4" data-counter-max="2000">{{ old('product_summary', $store->product_summary) }}</textarea>
                                @error('product_summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="store-settings-sticky-bar">
            <p class="store-settings-save-note mb-0">Semua perubahan di halaman ini disimpan sekaligus.</p>
            <button type="submit" class="btn btn-maroon btn-lg rounded-pill px-4">
                Simpan Pengaturan Toko
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[type="file"][accept]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(`[data-new-preview-for="${input.id}"]`);
            if (!preview) return;

            const file = input.files && input.files[0];
            if (!file) {
                preview.classList.add('d-none');
                preview.querySelector('img').removeAttribute('src');
                return;
            }

            if (!file.type.startsWith('image/')) {
                preview.classList.add('d-none');
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', () => {
                preview.querySelector('img').src = reader.result;
                preview.classList.remove('d-none');
            });
            reader.readAsDataURL(file);
        });
    });

    const insertDashButton = document.getElementById('insertAdvantagesDash');
    insertDashButton?.addEventListener('click', () => {
        const textarea = document.getElementById(insertDashButton.dataset.target);
        if (!textarea) return;

        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        textarea.setRangeText(' — ', start, end, 'end');
        textarea.focus();
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    });
});
</script>
@endpush
