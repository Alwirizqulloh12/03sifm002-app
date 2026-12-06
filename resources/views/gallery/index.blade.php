@extends('layouts.app')
@section('title', 'Galeri - Invishield')

@section('content')
<div style="background:#f4f7fa;padding:45px 0;min-height:70vh;">
    <div class="container">
        <p class="text-muted mb-2">INVISHIELD / GALERI</p>
        <h1 class="fw-bold" style="color:#0f1c2e;">Galeri</h1>
        <p class="text-muted mb-4">Dokumentasi hasil pemasangan PPF dan suasana toko Invishield.</p>

        <div class="row g-4">
            @forelse ($galleries as $g)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" style="height:210px;object-fit:cover;">
                        <div class="card-body">
                            <div class="fw-bold" style="color:#0f1c2e;">{{ $g->title }}</div>
                            @if ($g->description)
                                <small class="text-muted">{{ $g->description }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5"><h5>Belum ada foto galeri.</h5></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
