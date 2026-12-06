<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Invishield</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <style>
        body { background: #f4f7fa; color: #0f1c2e; font-family: Arial, sans-serif; }
        .sidebar { background: #0f1c2e; min-height: 100vh; }
        .sidebar .brand { color: #ffffff; font-weight: 700; font-size: 22px; padding: 22px 20px; display: block; text-decoration: none; }
        .sidebar .nav-link { color: #dbe6ef; padding: 11px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #24384f; color: #fff; }
        .btn-brown { background: #1d6a8f; color: #fff; border: none; }
        .btn-brown:hover { background: #134a66; color: #fff; }
        .stat-card { background: #fff; border: none; border-radius: 12px; }
        .stat-number { font-size: 36px; font-weight: 700; color: #1d6a8f; }
        .card { border: none; border-radius: 12px; }
        .thumb { width: 54px; height: 70px; object-fit: cover; border-radius: 6px; background: #e8eef3; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-0">
            <a href="{{ route('admin.dashboard') }}" class="brand">Invishield</a>
            <small class="d-block px-3 pb-3 text-white-50">Panel Admin</small>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('admin.company.*') ? 'active' : '' }}" href="{{ route('admin.company.edit') }}">Profil Perusahaan</a>
                <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">Layanan PPF</a>
                <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">Artikel / Berita</a>
                <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">Galeri</a>
                <a class="nav-link" href="{{ route('admin.reports.services') }}">Report PDF Layanan</a>
                <a class="nav-link" href="{{ route('home') }}" target="_blank">Lihat Website</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST" class="p-3">
                @csrf
                <div class="text-white-50 small mb-2">Login sebagai: {{ session('admin_name') }}</div>
                <button type="submit" class="btn btn-outline-light btn-sm w-100">Logout</button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
