@csrf
<div class="mb-3">
    <label class="form-label">Judul Artikel</label>
    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Isi Artikel</label>
    <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Gambar (opsional, maks 2 MB)</label>
    @if (isset($article) && $article->image)
        <div class="mb-2"><img src="{{ $article->image_url }}" style="max-height:120px;border-radius:8px;" alt=""></div>
    @endif
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn btn-brown px-4">Simpan</button>
<a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
