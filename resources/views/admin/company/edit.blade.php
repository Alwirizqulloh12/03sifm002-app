@extends('layouts.admin')
@section('title', 'Profil Perusahaan')
@section('content')
<h2 class="fw-bold mb-4">Profil Perusahaan</h2>
<div class="card shadow-sm"><div class="card-body p-4">
    <form action="{{ route('admin.company.update') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="name" value="{{ old('name', $profile->name) }}" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="form-control @error('tagline') is-invalid @enderror">
                @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Tentang Perusahaan</label>
                <textarea name="about" rows="4" class="form-control @error('about') is-invalid @enderror">{{ old('about', $profile->about) }}</textarea>
                @error('about') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Visi</label>
                <textarea name="vision" rows="3" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
                @error('vision') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Misi</label>
                <textarea name="mission" rows="3" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
                @error('mission') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="text" name="email" value="{{ old('email', $profile->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Alamat</label>
                <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="form-control @error('address') is-invalid @enderror">
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Logo (opsional, maks 2 MB)</label>
                @if ($profile->logo)
                    <div class="mb-2"><img src="{{ $profile->logo_url }}" style="max-height:80px;" alt="Logo"></div>
                @endif
                <input type="file" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-brown px-4 mt-4">Simpan Perubahan</button>
    </form>
</div></div>
@endsection
