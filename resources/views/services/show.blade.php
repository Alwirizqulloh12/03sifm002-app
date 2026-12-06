@extends('layouts.app')
@section('title', $service->title . ' - Invishield')

@section('content')
<div style="background:#f4f7fa;min-height:80vh;padding:50px 0;">
    <div class="container">
        <a href="{{ route('services.index') }}" class="text-decoration-none text-dark d-inline-block mb-4">&larr; Kembali ke layanan</a>

        <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-100 h-100" style="object-fit:cover;min-height:280px;background:#e8eef3;">
                </div>
                <div class="col-md-7">
                    <div class="p-4 p-lg-5">
                        <span class="badge bg-light text-dark mb-3">{{ $service->category }}</span>
                        <h1 class="fw-bold mb-2" style="color:#0f1c2e;">{{ $service->title }}</h1>
                        <p class="text-muted">Cocok untuk: {{ $service->suitable_for }}</p>
                        <div class="fw-bold mb-4" style="color:#1d6a8f;font-size:25px;">Mulai Rp{{ number_format($service->price, 0, ',', '.') }}</div>
                        <hr>
                        <h5 class="fw-bold mt-4" style="color:#0f1c2e;">Deskripsi Layanan</h5>
                        <p class="text-muted" style="line-height:1.8;">{{ $service->description }}</p>
                        <a href="{{ route('contact') }}" class="btn text-white px-4 py-2 mt-3" style="background:#1d6a8f;">Hubungi Kami</a>
                        <a href="{{ route('services.index') }}" class="btn btn-outline-dark px-4 py-2 mt-3">Layanan Lainnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
