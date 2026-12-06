@extends('layouts.app')
@section('title', 'Layanan - Invishield')

@section('content')
<div style="background:#f4f7fa;min-height:80vh;padding:45px 0;">
    <div class="container">
        <p class="text-muted mb-2">INVISHIELD / LAYANAN</p>
        <h1 class="fw-bold" style="color:#0f1c2e;">Layanan PPF Jam Tangan</h1>
        <p class="text-muted mb-4">Pilih perlindungan sesuai bagian jam tangan yang ingin Anda jaga.</p>

        <div class="row g-4">
            @forelse ($services as $service)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" style="height:190px;object-fit:cover;background:#e8eef3;">
                        <div class="p-3 d-flex flex-column">
                            <span class="badge bg-light text-dark mb-2 align-self-start">{{ $service->category }}</span>
                            <h5 class="fw-bold" style="color:#0f1c2e;font-size:17px;">{{ $service->title }}</h5>
                            <p class="text-muted small mb-2">{{ $service->suitable_for }}</p>
                            <p class="fw-bold mb-3" style="color:#1d6a8f;">Mulai Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                            <a href="{{ route('services.show', $service) }}" class="btn w-100 text-white mt-auto" style="background:#1d6a8f;">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5"><h5>Belum ada layanan tersedia.</h5></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
