<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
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

    <div class="col-md-4">
        <label for="price" class="form-label fw-semibold">Harga Dasar (Rp) <span class="text-danger">*</span></label>
        <input type="number" min="0" step="100" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', isset($product) ? (int) $product->price : '') }}" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label for="shopee_url" class="form-label fw-semibold">URL Produk di Shopee <span class="text-danger">*</span></label>
        <input type="url" class="form-control @error('shopee_url') is-invalid @enderror" id="shopee_url" name="shopee_url" value="{{ old('shopee_url', $product->shopee_url ?? '') }}" placeholder="https://shopee.co.id/..." required>
        @error('shopee_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="publication_status" class="form-label fw-semibold">Status Publikasi</label>
        <select class="form-select @error('publication_status') is-invalid @enderror" id="publication_status" name="publication_status" required>
            <option value="active" @selected(old('publication_status', $product->publication_status ?? 'active') === 'active')>Aktif (Ditampilkan di katalog)</option>
            <option value="inactive" @selected(old('publication_status', $product->publication_status ?? 'active') === 'inactive')>Tidak Aktif (Disembunyikan)</option>
        </select>
        @error('publication_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="availability_status" class="form-label fw-semibold">Status Ketersediaan</label>
        <select class="form-select @error('availability_status') is-invalid @enderror" id="availability_status" name="availability_status" required>
            <option value="available" @selected(old('availability_status', $product->availability_status ?? 'available') === 'available')>Tersedia</option>
            <option value="unavailable" @selected(old('availability_status', $product->availability_status ?? 'available') === 'unavailable')>Tidak Tersedia</option>
        </select>
        @error('availability_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label fw-semibold">
            Foto Utama Produk @empty($product)<span class="text-danger">*</span>@endempty
        </label>
        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" @empty($product) required @endempty>
        <div class="form-text">Format: JPG, JPEG, PNG, atau WebP (maks. 5 MB).</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if(! empty($product) && $product->image)
            <div class="mt-2">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="120" class="rounded-3 border">
            </div>
        @endif
    </div>

    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check form-switch mt-3">
            <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
            <label class="form-check-label fw-semibold" for="is_featured">
                Tampilkan sebagai Produk Unggulan
            </label>
            <div class="small text-muted">Hanya tampil di landing page jika status publikasi produk Aktif.</div>
        </div>
    </div>
</div>
