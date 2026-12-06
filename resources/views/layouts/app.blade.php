<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Invishield - PPF Jam Tangan')</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f4f7fa;
            color: #0f1c2e;
            font-family: Arial, sans-serif;
        }

        .navbar-brand-main {
            background: #0f1c2e;
            padding: 15px 0;
        }

        .navbar-brand {
            color: #ffffff !important;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .navbar-brand-main .nav-link {
            color: #dbe6ef;
            margin-left: 12px;
            transition: color .2s;
        }

        .navbar-brand-main .nav-link:hover,
        .navbar-brand-main .nav-link.active {
            color: #fff !important;
        }

        .navbar-toggler {
            border-color: #8fa6ba;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        main {
            min-height: 65vh;
        }

        .footer-main {
            background: #0a1420;
            color: #dbe6ef;
            padding: 40px 0 20px;
            margin-top: 30px;
        }

        .footer-main h5 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .footer-main p {
            line-height: 1.8;
            margin-bottom: 8px;
        }

        .footer-main a {
            color: #dbe6ef;
            text-decoration: none;
        }

        .footer-main a:hover {
            color: #fff;
        }

        .footer-bottom {
            border-top: 1px solid #24384f;
            margin-top: 25px;
            padding-top: 18px;
            font-size: 14px;
        }


        /* Perbaikan tampilan mobile */
        @media (max-width: 767.98px) {
            .navbar-brand-main .navbar-brand {
                font-size: 21px;
            }

            .navbar-brand-main .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .hero {
                padding: 40px 0;
            }

            .hero h1 {
                font-size: 30px;
            }

            .product-image,
            .book-image {
                height: 180px;
                padding: 10px;
            }

            .detail-image {
                max-height: 320px;
                padding: 18px;
            }

            .about-hero {
                padding: 35px 20px;
            }

            .contact-hero {
                padding: 35px 20px;
            }

            .footer-main {
                padding-top: 30px;
            }

            .about-card,
            .contact-card {
                padding: 22px;
            }
        }

        @media (max-width: 400px) {
            .hero h1 {
                font-size: 26px;
            }

            .product-image,
            .book-image {
                height: 150px;
            }

            .product-name,
            .book-title {
                font-size: 15px;
            }

            .product-card .p-3,
            .book-card .p-3 {
                padding: 10px !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    @php $company = \App\Models\CompanyProfile::current(); @endphp

    <nav class="navbar navbar-expand-lg navbar-brand-main">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                @if ($company->logo)
                <img
                    src="{{ asset('assets/images/logo.png') }}"
                    alt="Logo Invishield"
                    style="height: 45px; width: auto; margin-right: 12px;">
                @endif

                {{ $company->name }}
            </a>


            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain"
                aria-controls="navbarMain"
                aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                            href="{{ route('services.index') }}">Layanan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}"
                            href="{{ route('articles.index') }}">Artikel</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}"
                            href="{{ route('gallery.index') }}">Galeri</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ session('admin_id') ? route('admin.dashboard') : route('login') }}">
                            {{ session('admin_id') ? 'Dashboard' : 'Login' }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-main">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5>{{ $company->name }}</h5>
                    <p>{{ $company->tagline ?: 'Jasa pemasangan PPF untuk jam tangan mewah.' }}</p>
                </div>

                <div class="col-md-3">
                    <h5>Navigasi</h5>
                    <p><a href="{{ route('home') }}">Home</a></p>
                    <p><a href="{{ route('services.index') }}">Layanan</a></p>
                    <p><a href="{{ route('about') }}">About</a></p>
                    <p><a href="{{ route('contact') }}">Kontak</a></p>
                </div>

                <div class="col-md-4">
                    <h5>Informasi Kontak</h5>
                    <p>Telepon: {{ $company->phone }}</p>
                    <p>Email: {{ $company->email }}</p>
                    <p>Alamat: {{ $company->address }}</p>
                </div>
            </div>

            <div class="footer-bottom text-center">
                &copy; {{ date('Y') }} {{ $company->name }}. Semua hak dilindungi.
            </div>
        </div>
    </footer>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')

</body>

</html>