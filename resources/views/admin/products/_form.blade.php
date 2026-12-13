<div class="row g-4">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="h5 fw-bold mb-1">1. Informasi Dasar</h2>
                <p class="text-muted small mb-0">Nama, kategori, dan deskripsi produk yang ditampilkan kepada pelanggan.</p>
            </div>
            <div class="card-body p-4">
                <div class="form-group-box">
                    <h3 class="form-group-title">Detail produk</h3>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" data-counter-max="150" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="category_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" data-counter-max="2000" required>{{ old('description', $product->description ?? '') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="h5 fw-bold mb-1">2. Harga & Pembelian</h2>
                <p class="text-muted small mb-0">Harga dasar digunakan jika produk tidak memiliki variasi.</p>
            </div>
            <div class="card-body p-4">
                <div class="form-group-box">
                    <h3 class="form-group-title">Harga dan tautan Shopee</h3>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="price" class="form-label fw-semibold">Harga Dasar <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" min="0" max="999999999" step="1" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', isset($product) ? (int) $product->price : '') }}" data-price-preview required>
                            </div>
                            <div class="field-help">Maksimal Rp 999.999.999.</div>
                            <div class="price-preview" data-price-preview-for="price">Rp 0</div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-7">
                            <label for="shopee_url" class="form-label fw-semibold">URL Produk di Shopee <span class="text-danger">*</span></label>
                            <input type="url" class="form-control @error('shopee_url') is-invalid @enderror" id="shopee_url" name="shopee_url" value="{{ old('shopee_url', $product->shopee_url ?? '') }}" placeholder="https://shopee.co.id/..." data-counter-max="500" required>
                            @error('shopee_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <p class="field-help mt-3 mb-0">
                        Jika produk memiliki variasi, kartu katalog menampilkan rentang harga dari variasi termurah sampai termahal. Jika semua variasi memiliki harga sama, hanya harga itu yang ditampilkan. Jika tidak ada variasi, harga dasar yang ditampilkan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="h5 fw-bold mb-1">3. Tampilan di Website</h2>
                <p class="text-muted small mb-0">Atur apakah produk terlihat dan bagaimana statusnya ditampilkan.</p>
            </div>
            <div class="card-body p-4">
                <div class="form-group-box">
                    <h3 class="form-group-title">Status produk</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="publication_status" class="form-label fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                            <select class="form-select @error('publication_status') is-invalid @enderror" id="publication_status" name="publication_status" required>
                                <option value="active" @selected(old('publication_status', $product->publication_status ?? 'active') === 'active')>Aktif</option>
                                <option value="inactive" @selected(old('publication_status', $product->publication_status ?? 'active') === 'inactive')>Tidak Aktif</option>
                            </select>
                            <div class="field-help">Aktif menampilkan produk di katalog; Tidak Aktif menyembunyikan produk dari landing page.</div>
                            @error('publication_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="availability_status" class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                            <select class="form-select @error('availability_status') is-invalid @enderror" id="availability_status" name="availability_status" required>
                                <option value="available" @selected(old('availability_status', $product->availability_status ?? 'available') === 'available')>Tersedia</option>
                                <option value="unavailable" @selected(old('availability_status', $product->availability_status ?? 'available') === 'unavailable')>Tidak Tersedia</option>
                            </select>
                            <div class="field-help">Produk tetap tampil, tetapi detailnya menunjukkan status Tidak Tersedia.</div>
                            @error('availability_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
                                <label class="form-check-label fw-semibold" for="is_featured">Tampilkan sebagai Produk Unggulan</label>
                                <div class="field-help">Produk unggulan tampil di bagian Produk Unggulan, tetapi hanya jika status publikasi Aktif.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="h5 fw-bold mb-1">4. Foto Produk</h2>
                <p class="text-muted small mb-0">Gunakan foto utama yang jelas agar kartu katalog mudah dikenali.</p>
            </div>
            <div class="card-body p-4">
                <div class="form-group-box">
                    <h3 class="form-group-title">Unggah foto</h3>
                    <label for="image" class="form-label fw-semibold">
                        Foto Utama Produk @empty($product)<span class="text-danger">*</span>@endempty
                    </label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-image-preview @empty($product) required @endempty>
                    <div class="field-help">Format JPG, JPEG, PNG, atau WebP. Maksimal 5 MB. Gunakan foto landscape dengan rasio 4:3 karena kartu katalog memotong gambar ke rasio tersebut.</div>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                    @if(! empty($product) && $product->image)
                        <div class="image-preview mt-3">
                            <span class="image-preview-label">Foto saat ini</span>
                            <img src="{{ $product->image_url }}" alt="Foto saat ini {{ $product->name }}" class="product-image-preview rounded-3 border">
                        </div>
                        <div class="field-help">Kosongkan jika tidak ingin mengganti foto saat ini.</div>
                    @endif

                    <div class="image-preview mt-3 d-none" data-image-preview-for="image">
                        <span class="image-preview-label">Foto baru</span>
                        <img src="" alt="Pratinjau foto produk baru" class="product-image-preview rounded-3 border">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
