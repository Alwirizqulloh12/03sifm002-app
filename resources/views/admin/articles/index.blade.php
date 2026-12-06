@extends('layouts.admin')
@section('title', 'Artikel / Berita')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Artikel / Berita</h2>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-brown">+ Tambah Artikel</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Gambar</th><th>Judul</th><th>Tanggal</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($articles as $article)
            <tr>
                <td>{{ $articles->firstItem() + $loop->index }}</td>
                <td><img src="{{ $article->image_url }}" class="thumb" style="width:90px;height:56px;" alt=""></td>
                <td class="fw-semibold">{{ $article->title }}</td>
                <td>{{ $article->created_at->format('d M Y') }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('articles.show', $article) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $articles->links('pagination::bootstrap-5') }}</div>
@endsection
