@csrf
<div class="mb-3">
    <label class="form-label">Judul Foto</label>
    <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Keterangan (opsional)</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Foto (JPG/PNG/WEBP, maks 2 MB)</label>
    @isset($gallery)
        <div class="mb-2"><img src="{{ $gallery->image_url }}" style="max-height:140px;border-radius:8px;" alt=""></div>
    @endisset
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    @isset($gallery) <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div> @endisset
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn btn-brown px-4">Simpan</button>
<a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
