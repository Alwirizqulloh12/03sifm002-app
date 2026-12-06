@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="title" value="{{ old('title', $service->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori (contoh: Case, Bezel, Bracelet, Paket)</label>
        <input type="text" name="category" value="{{ old('category', $service->category ?? '') }}" class="form-control @error('category') is-invalid @enderror">
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Cocok Untuk</label>
        <input type="text" name="suitable_for" value="{{ old('suitable_for', $service->suitable_for ?? '') }}" class="form-control @error('suitable_for') is-invalid @enderror">
        @error('suitable_for') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga Mulai Dari (Rp)</label>
        <input type="number" name="price" value="{{ old('price', isset($service) ? (int) $service->price : '') }}" class="form-control @error('price') is-invalid @enderror">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
        @isset($service)
            <div class="mb-2"><img src="{{ $service->image_url }}" class="thumb" alt="{{ $service->title }}"></div>
        @endisset
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @isset($service) <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div> @endisset
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-brown px-4">Simpan</button>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
