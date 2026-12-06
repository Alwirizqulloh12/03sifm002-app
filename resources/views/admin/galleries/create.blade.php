@extends('layouts.admin')
@section('title', 'Tambah Foto Galeri')
@section('content')
<h2 class="fw-bold mb-4">Tambah Foto Galeri</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.galleries._form')
    </form>
</div></div>
@endsection
