@extends('layouts.admin')
@section('title', 'Ubah Layanan')
@section('content')
<h2 class="fw-bold mb-4">Ubah Layanan</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.services._form')
    </form>
</div></div>
@endsection
