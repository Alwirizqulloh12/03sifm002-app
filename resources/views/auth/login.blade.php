<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Invishield</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            /* Lapisan navy transparan + foto background */
            background:
                linear-gradient(rgba(15, 28, 46, .80), rgba(15, 28, 46, .80)),
                url(img=src=image/logo.jpg) center / cover no-repeat fixed;
            background-color: #0f1c2e; /* cadangan kalau foto tidak ada */
        }
        .login-card {
            max-width: 420px;
            width: 100%;
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, .96);
        }
        .btn-brown { background: #1d6a8f; color: #fff; border: none; }
        .btn-brown:hover { background: #134a66; color: #fff; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center">
    <div class="card login-card shadow-lg">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-3">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Invishield" style="height:70px;">
            </div>

            <h3 class="fw-bold text-center mb-1" style="color:#0f1c2e;">Invishield</h3>
            <p class="text-muted text-center mb-4">Login Administrator</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-brown w-100 py-2">Login</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted small">&larr; Kembali ke website</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>