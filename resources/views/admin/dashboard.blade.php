@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h2 class="fw-bold mb-1">Dashboard</h2>
<p class="text-muted mb-4">Ringkasan data website Invishield.</p>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card shadow-sm"><div class="card-body">
            <div class="text-muted">Total Layanan PPF</div>
            <div class="stat-number">{{ $totalServices }}</div>
            <a href="{{ route('admin.services.index') }}" class="small">Kelola layanan &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card shadow-sm"><div class="card-body">
            <div class="text-muted">Total Artikel</div>
            <div class="stat-number">{{ $totalArticles }}</div>
            <a href="{{ route('admin.articles.index') }}" class="small">Kelola artikel &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card shadow-sm"><div class="card-body">
            <div class="text-muted">Total Foto Galeri</div>
            <div class="stat-number">{{ $totalGalleries }}</div>
            <a href="{{ route('admin.galleries.index') }}" class="small">Kelola galeri &rarr;</a>
        </div></div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Menu Pengelolaan</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.company.edit') }}" class="btn btn-brown">Profil Perusahaan</a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-brown">Layanan PPF</a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-brown">Artikel / Berita</a>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-brown">Galeri</a>
            <a href="{{ route('admin.reports.services') }}" class="btn btn-outline-dark">Cetak Report PDF</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h5 class="fw-bold mb-3">Layanan Terbaru</h5>
            <ul class="list-group list-group-flush">
                @forelse ($latestServices as $b)
                    <li class="list-group-item px-0">{{ $b->title }} <span class="text-muted small">- {{ $b->category }}</span></li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h5 class="fw-bold mb-3">Artikel Terbaru</h5>
            <ul class="list-group list-group-flush">
                @forelse ($latestArticles as $a)
                    <li class="list-group-item px-0">{{ $a->title }} <span class="text-muted small">- {{ $a->created_at->format('d M Y') }}</span></li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection
