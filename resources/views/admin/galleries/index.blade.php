@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Galeri</h2>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-brown">+ Tambah Foto</a>
</div>
<div class="row g-4">
    @forelse ($galleries as $g)
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <img src="{{ $g->image_url }}" class="card-img-top" style="height:170px;object-fit:cover;" alt="{{ $g->title }}">
                <div class="card-body">
                    <div class="fw-semibold">{{ $g->title }}</div>
                    <div class="mt-2">
                        <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('admin.galleries.destroy', $g) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-5">Belum ada foto galeri.</div>
    @endforelse
</div>
<div class="mt-3">{{ $galleries->links('pagination::bootstrap-5') }}</div>
@endsection
