@extends('layouts.admin')
@section('title', 'Tambah Layanan')
@section('content')
<h2 class="fw-bold mb-4">Tambah Layanan</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.services._form')
    </form>
</div></div>
@endsection
