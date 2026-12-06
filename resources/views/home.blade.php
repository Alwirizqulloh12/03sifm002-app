@extends('layouts.app')

@section('content')
@php $company = \App\Models\CompanyProfile::current(); @endphp
<style>
    .hero { background:#0f1c2e; color:#fff; padding:80px 0; border-radius:0 0 20px 20px; }
    .hero h1 { font-size:44px; font-weight:700; }
    .hero p { color:#dbe6ef; font-size:17px; }
    .section-title { color:#0f1c2e; font-weight:700; }
    .btn-accent { background:#1d6a8f; color:#fff; border:none; }
    .btn-accent:hover { background:#134a66; color:#fff; }
    .feature-box { background:#fff; border-radius:12px; padding:25px; height:100%; }
    .feature-box h5 { color:#0f1c2e; font-weight:700; }
    .cta { background:#e1e9f0; border-radius:15px; padding:35px; }
    @media (max-width:767.98px){ .hero{padding:45px 0;} .hero h1{font-size:30px;} }
</style>


<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <p class="text-uppercase mb-2">Selamat datang di {{ $company->name }}</p>
                <h1>{{ $company->tagline ?: 'Perlindungan tak terlihat untuk jam tangan' }}</h1>
                <p class="mt-3">
                    Jasa pemasangan Paint Protection Film (PPF) khusus jam tangan.
                    Jaga case, bezel, crystal, dan bracelet dari goresan tanpa mengubah tampilan aslinya.
                </p>
                <a href="{{ route('services.index') }}" class="btn btn-light mt-3 px-4 py-2">Lihat Layanan</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light mt-3 px-4 py-2">Hubungi Kami</a>
            </div>

            <div class="col-lg-6">
                <img src="{{ asset('assets/images/hero.jpg') }}"
                     alt="Proses pemasangan PPF jam tangan di {{ $company->name }}"
                     class="img-fluid w-100 shadow"
                     style="border-radius:16px;max-height:380px;object-fit:cover;">
            </div>
        </div>
    </div>
</section>


<section class="container py-5">
    <div class="text-center mb-4">
        <h2 class="section-title">Kenapa Memilih {{ $company->name }}?</h2>
        <p class="text-muted">Perlindungan terbaik untuk jam tangan kesayangan Anda.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4"><div class="feature-box shadow-sm">
            <h5>Nyaris Tak Terlihat</h5>
            <p class="text-muted mb-0">Film transparan menjaga tampilan asli jam tanpa mengubah kilau dan detailnya.</p>
        </div></div>
        <div class="col-md-4"><div class="feature-box shadow-sm">
            <h5>Presisi Tinggi</h5>
            <p class="text-muted mb-0">Dipotong dan dipasang rapi sesuai bentuk case, bezel, dan bracelet setiap jam.</p>
        </div></div>
        <div class="col-md-4"><div class="feature-box shadow-sm">
            <h5>Menjaga Nilai Jam</h5>
            <p class="text-muted mb-0">Melindungi dari goresan harian sehingga kondisi jam tetap prima.</p>
        </div></div>
    </div>
</section>


<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title mb-1">Layanan Kami</h2>
            <p class="text-muted mb-0">Beberapa layanan unggulan.</p>
        </div>
        <a href="{{ route('services.index') }}" class="btn btn-outline-dark">Lihat Semua</a>
    </div>

    <div class="row g-4">
        @forelse ($services as $service)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                    <img src="{{ $service->image_url }}" alt="{{ $service->title }}" style="height:170px;object-fit:cover;background:#e8eef3;">
                    <div class="p-3 d-flex flex-column">
                        <small class="text-muted">{{ $service->category }}</small>
                        <h5 class="fw-bold mt-1" style="color:#0f1c2e;font-size:17px;">{{ $service->title }}</h5>
                        <p class="fw-bold mb-3" style="color:#1d6a8f;">Mulai Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                        <a href="{{ route('services.show', $service) }}" class="btn btn-accent w-100 mt-auto">Detail Layanan</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5"><p>Belum ada layanan tersedia.</p></div>
        @endforelse
    </div>
</section>


@if ($articles->count())
<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Artikel Terbaru</h2>
        <a href="{{ route('articles.index') }}" class="btn btn-outline-dark">Semua Artikel</a>
    </div>
    <div class="row g-4">
        @foreach ($articles as $article)
            <div class="col-md-4">
                <div class="feature-box shadow-sm">
                    <small class="text-muted">{{ $article->created_at->format('d M Y') }}</small>
                    <h5 class="mt-1">{{ $article->title }}</h5>
                    <p class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 90) }}</p>
                    <a href="{{ route('articles.show', $article) }}" class="text-decoration-none">Baca selengkapnya &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif


<section class="container pb-5">
    <div class="cta text-center">
        <h2 class="section-title">Lindungi Jam Anda Sekarang</h2>
        <p class="text-muted mt-3">Konsultasikan kebutuhan perlindungan jam tangan Anda bersama kami.</p>
        <a href="{{ route('contact') }}" class="btn btn-accent px-4 py-2 mt-2">Hubungi Kami</a>
    </div>
</section>
@endsection