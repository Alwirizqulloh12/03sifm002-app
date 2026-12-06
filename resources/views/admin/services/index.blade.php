@extends('layouts.admin')
@section('title', 'Layanan PPF')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h2 class="fw-bold mb-0">Layanan PPF</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.services') }}" class="btn btn-outline-dark">Cetak PDF</a>
        <a href="{{ route('admin.services.create') }}" class="btn btn-brown">+ Tambah Layanan</a>
    </div>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:420px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kategori...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Gambar</th><th>Nama Layanan</th><th>Kategori</th><th>Cocok Untuk</th><th>Harga</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($services as $service)
            <tr>
                <td>{{ $services->firstItem() + $loop->index }}</td>
                <td><img src="{{ $service->image_url }}" class="thumb" style="width:80px;height:54px;" alt=""></td>
                <td class="fw-semibold">{{ $service->title }}</td>
                <td>{{ $service->category }}</td>
                <td>{{ $service->suitable_for }}</td>
                <td>Rp{{ number_format($service->price, 0, ',', '.') }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data layanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $services->links('pagination::bootstrap-5') }}</div>
@endsection
