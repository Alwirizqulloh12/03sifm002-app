@extends('layouts.admin')
@section('title', 'Ubah Foto Galeri')
@section('content')
<h2 class="fw-bold mb-4">Ubah Foto Galeri</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.galleries._form')
    </form>
</div></div>
@endsection
