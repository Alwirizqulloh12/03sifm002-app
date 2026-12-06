@extends('layouts.app')
@section('title', 'Kontak - ' . $profile->name)

@section('content')
<div class="container py-5">
    <div class="p-4 p-md-5 rounded-4 text-center text-white mb-5" style="background:#0f1c2e;">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="mb-0 mt-3">Informasi kontak {{ $profile->name }}.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4">
                <h4 class="fw-bold mb-3" style="color:#0f1c2e;">Tentang {{ $profile->name }}</h4>
                <p class="text-muted">{{ $profile->about }}</p>
                <a href="{{ route('services.index') }}" class="btn text-white mt-2" style="background:#1d6a8f;">Lihat Layanan</a>
            </div></div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4">
                <h4 class="fw-bold mb-4" style="color:#0f1c2e;">Informasi Kontak</h4>
                <div class="mb-3"><div class="fw-bold">Nama Usaha</div><div class="text-muted">{{ $profile->name }}</div></div>
                <div class="mb-3"><div class="fw-bold">Nomor Telepon</div><div class="text-muted">{{ $profile->phone }}</div></div>
                <div class="mb-3"><div class="fw-bold">Email</div><div class="text-muted">{{ $profile->email }}</div></div>
                <div><div class="fw-bold">Alamat</div><div class="text-muted">{{ $profile->address }}</div></div>
            </div></div>
        </div>
    </div>
</div>
@endsection
