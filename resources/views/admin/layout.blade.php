<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') - Perpustakaan Kampus</title>

    {{-- Font Bookly --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
          rel="stylesheet">

    {{-- CSS Bookly --}}
    <link rel="stylesheet" href="{{ asset('bookly/css/vendor.css') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- CSS utama Bookly --}}
    <link rel="stylesheet" href="{{ asset('bookly/style.css') }}">

    {{-- Penyesuaian tampilan admin --}}
    <style>
        body.admin-page {
            font-family: 'Nunito', sans-serif;
            background-color: #fffafa;
            color: #333333;
        }

        .admin-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #f1e5e7;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
        }

        .admin-navbar .navbar-brand {
            color: #333333;
            font-size: 21px;
            font-weight: 800;
        }

        .admin-navbar .navbar-brand span {
            color: #d94f68;
        }

        .admin-navbar .nav-link {
            color: #62585a;
            font-weight: 700;
            padding: 10px 14px !important;
            transition: 0.2s ease;
        }

        .admin-navbar .nav-link:hover,
        .admin-navbar .nav-link.active {
            color: #d94f68;
        }

        .admin-navbar .navbar-toggler {
            border-color: #ead5d9;
        }

        .admin-navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 0.15rem rgba(217, 79, 104, 0.2);
        }

        .admin-main {
            min-height: 75vh;
            padding-top: 35px;
            padding-bottom: 60px;
        }

        .admin-btn-primary {
            background-color: #d94f68;
            border-color: #d94f68;
            color: #ffffff;
            font-weight: 700;
        }

        .admin-btn-primary:hover {
            background-color: #bd3d56;
            border-color: #bd3d56;
            color: #ffffff;
        }

        .admin-btn-outline {
            color: #d94f68;
            border: 1px solid #d94f68;
            background: #ffffff;
            font-weight: 700;
        }

        .admin-btn-outline:hover {
            color: #ffffff;
            background: #d94f68;
        }

        .admin-alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        }

        .admin-footer {
            background: #ffffff;
            border-top: 1px solid #f1e5e7;
            padding: 18px 0;
            color: #6c6265;
            font-size: 14px;
        }

        @media (max-width: 991px) {
            .admin-navbar .navbar-collapse {
                padding-top: 12px;
            }

            .admin-navbar .nav-link {
                padding: 9px 0 !important;
            }
        }

    </style>
    @stack('styles') 
</head>

<body class="admin-page">

    {{-- NAVBAR ADMIN --}}
    <nav class="navbar navbar-expand-lg admin-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                PERPUSTAKAAN<span>.</span>
                <small class="d-block text-muted fw-normal" style="font-size: 11px; letter-spacing: 1px;">
                    ADMIN PANEL
                </small>
            </a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#adminNavbar"
                    aria-controls="adminNavbar"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                           href="{{ route('admin.categories.index') }}">
                            Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}"
                           href="{{ route('admin.books.index') }}">
                            Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}"
                           href="{{ route('admin.borrowings.index') }}">
                            Peminjaman
                        </a>
                    </li>
                </ul>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('home') }}"
                       class="btn admin-btn-outline btn-sm px-3">
                        Beranda
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn admin-btn-primary btn-sm px-3">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN ADMIN --}}
    <main class="admin-main">
        <div class="container">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show admin-alert"
                     role="alert">
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show admin-alert"
                     role="alert">
                    {{ session('error') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger admin-alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>
    </main>

    {{-- FOOTER ADMIN --}}
    <footer class="admin-footer">
        <div class="container text-center">
            © {{ date('Y') }} Perpustakaan Kampus.
            Sistem Informasi Manajemen Perpustakaan.
        </div>
    </footer>

    {{-- JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>