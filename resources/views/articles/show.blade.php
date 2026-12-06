@extends('layouts.app')
@section('title', $article->title . ' - Invishield')

@section('content')
<div style="background:#f4f7fa;padding:50px 0;min-height:70vh;">
    <div class="container" style="max-width:860px;">
        <a href="{{ route('articles.index') }}" class="text-decoration-none text-dark d-inline-block mb-4">&larr; Kembali ke artikel</a>
        <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
            @if ($article->image)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" style="max-height:420px;object-fit:cover;">
            @endif
            <div class="card-body p-4 p-lg-5">
                <small class="text-muted">{{ $article->created_at->format('d M Y') }}</small>
                <h1 class="fw-bold mt-2 mb-4" style="color:#0f1c2e;">{{ $article->title }}</h1>
                <div style="line-height:1.9;" class="text-muted">{!! nl2br(e($article->content)) !!}</div>
            </div>
        </div>
    </div>
</div>
@endsection
