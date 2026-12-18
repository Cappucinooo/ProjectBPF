@php
    $isEditing = $product->exists;
    $formAction = $isEditing
        ? route('admin.products.update', $product)
        : route('admin.products.store');
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Nama produk</label>
            <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}"
                class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="limited_stock_threshold" class="form-label fw-semibold">Ambang stok terbatas</label>
            <input id="limited_stock_threshold" name="limited_stock_threshold" type="number"
                value="{{ old('limited_stock_threshold', $product->limited_stock_threshold ?? 10) }}"
                class="form-control @error('limited_stock_threshold') is-invalid @enderror"
                min="1" max="2147483647" step="1" required>
            @error('limited_stock_threshold')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Jika stok tersisa sampai angka ini, status pelanggan akan menampilkan “Stok terbatas”.</div>
        </div>

        <div class="col-md-3">
            <label for="stock" class="form-label fw-semibold">Stok (unit)</label>
            <input id="stock" name="stock" type="number" value="{{ old('stock', $product->stock) }}"
                class="form-control @error('stock') is-invalid @enderror" min="0" step="1" required>
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
            <input id="price" name="price" type="number" value="{{ old('price', $product->price) }}"
                class="form-control @error('price') is-invalid @enderror" min="0" step="1" required>
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="photo" class="form-label fw-semibold">Foto produk</label>
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                class="form-control @error('photo') is-invalid @enderror" @required(! $isEditing)>
            <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB. Foto wajib untuk produk baru.</div>
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($isEditing)
                <div class="mt-3">
                    <p class="small fw-semibold mb-2">Foto saat ini</p>
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                        alt="{{ $product->name }}" width="180" height="130" class="rounded object-fit-cover">
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
        <a class="btn btn-light" href="{{ route('admin.products.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">{{ $isEditing ? 'Simpan perubahan' : 'Tambah produk' }}</button>
    </div>
</form>
