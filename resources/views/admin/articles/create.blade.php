@extends('layouts.admin')
@section('title', 'Tambah Artikel')
@section('content')
<h2 class="fw-bold mb-4">Tambah Artikel</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.articles._form')
    </form>
</div></div>
@endsection
