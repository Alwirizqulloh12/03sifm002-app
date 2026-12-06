@extends('layouts.app')
@section('title', 'Tentang Kami - ' . $profile->name)

@section('content')
<style>
    .about-card { background:#fff; padding:25px; border-radius:12px; height:100%; }
    .about-card h5 { color:#1d6a8f; font-weight:700; }
    .about-heading { color:#0f1c2e; font-weight:700; }
</style>
<div style="background:#f4f7fa;padding:55px 0;">
    <div class="container">
        <div class="text-center mb-5 text-white" style="background:#0f1c2e;padding:55px 35px;border-radius:16px;">
            <p class="text-uppercase mb-2">Tentang Kami</p>
            <h1 class="fw-bold">{{ $profile->name }}</h1>
            <p class="mt-3 mb-0" style="color:#dbe6ef;line-height:1.8;">{{ $profile->about }}</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="about-card shadow-sm">
                    <h5>Visi Kami</h5>
                    <p class="text-muted mb-0" style="line-height:1.8;">{{ $profile->vision ?: '-' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-card shadow-sm">
                    <h5>Misi Kami</h5>
                    <p class="text-muted mb-0" style="line-height:1.8;">{{ $profile->mission ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="text-center mb-4">
            <h2 class="about-heading">Apa yang Kami Kerjakan?</h2>
            <p class="text-muted">Perlindungan menyeluruh untuk jam tangan mewah.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4"><div class="about-card shadow-sm">
                <h5>Pemasangan PPF</h5>
                <p class="text-muted mb-0">Case, bezel, crystal, bracelet, hingga clasp dilindungi film transparan.</p>
            </div></div>
            <div class="col-md-4"><div class="about-card shadow-sm">
                <h5>Konsultasi Perlindungan</h5>
                <p class="text-muted mb-0">Kami bantu memilih paket perlindungan yang sesuai dengan jenis jam Anda.</p>
            </div></div>
            <div class="col-md-4"><div class="about-card shadow-sm">
                <h5>Perawatan &amp; Pemasangan Ulang</h5>
                <p class="text-muted mb-0">Melepas film lama dan memasang film baru agar jam tetap terlindungi.</p>
            </div></div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('services.index') }}" class="btn text-white px-4 py-2" style="background:#1d6a8f;">Lihat Layanan</a>
        </div>
    </div>
</div>
@endsection
