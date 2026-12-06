@extends('layouts.admin')
@section('title', 'Ubah Artikel')
@section('content')
<h2 class="fw-bold mb-4">Ubah Artikel</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.articles._form')
    </form>
</div></div>
@endsection
