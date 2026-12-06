@extends('layouts.app')
@section('title', 'Artikel - Invishield')

@section('content')
<div style="background:#f4f7fa;padding:45px 0;min-height:70vh;">
    <div class="container">
        <p class="text-muted mb-2">INVISHIELD / ARTIKEL</p>
        <h1 class="fw-bold" style="color:#0f1c2e;">Artikel &amp; Berita</h1>
        <p class="text-muted mb-4">Kabar terbaru dan tips seputar perlindungan jam tangan mewah.</p>

        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" style="height:200px;object-fit:cover;">
                        <div class="card-body">
                            <small class="text-muted">{{ $article->created_at->format('d M Y') }}</small>
                            <h5 class="fw-bold mt-1" style="color:#0f1c2e;">{{ $article->title }}</h5>
                            <p class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 110) }}</p>
                            <a href="{{ route('articles.show', $article) }}" class="btn w-100 text-white" style="background:#1d6a8f;">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5"><h5>Belum ada artikel.</h5></div>
            @endforelse
        </div>

        <div class="mt-4">{{ $articles->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
