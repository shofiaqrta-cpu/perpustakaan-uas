<!DOCTYPE html>
<html lang="id">
<head>
    <title>@yield('title', 'Beranda') - Perpustakaan Kampus</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <base href="{{ asset('bookly') }}/">

    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">

    <!-- Bookly CSS -->
    <link rel="stylesheet" href="{{ asset('bookly/css/vendor.css') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">

    <!-- Bookly Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('bookly/css/vendor.css') }}">

    <!-- Bookly Main CSS -->
    <link rel="stylesheet" href="{{ asset('bookly/style.css') }}">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
    rel="stylesheet">

    <!-- CSS tambahan halaman -->
    @stack('styles')
</head>

<body>

    <!-- SVG ICON BOOKLY -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">

        <symbol id="search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M11.5 2.75a8.75 8.75 0 1 0 0 17.5a8.75 8.75 0 0 0 0-17.5M1.25 11.5c0-5.66 4.59-10.25 10.25-10.25S21.75 5.84 21.75 11.5c0 2.56-.939 4.902-2.491 6.698l3.271 3.272a.75.75 0 1 1-1.06 1.06l-3.272-3.271A10.21 10.21 0 0 1 11.5 21.75c-5.66 0-10.25-4.59-10.25-10.25"
                clip-rule="evenodd" />
        </symbol>

        <symbol id="user" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M12 1.25a4.75 4.75 0 1 0 0 9.5a4.75 4.75 0 0 0 0-9.5M8.75 6a3.25 3.25 0 1 1 6.5 0a3.25 3.25 0 0 1-6.5 0M12 12.25c-2.313 0-4.445.526-6.024 1.414C4.42 14.54 3.25 15.866 3.25 17.5v.102c-.001 1.162-.002 2.62 1.277 3.662c.629.512 1.51.877 2.7 1.117c1.192.242 2.747.369 4.773.369s3.58-.127 4.774-.369c1.19-.24 2.07-.605 2.7-1.117c1.279-1.042 1.277-2.5 1.276-3.662V17.5c0-1.634-1.17-2.96-2.725-3.836c-1.58-.888-3.711-1.414-6.025-1.414M4.75 17.5c0-.851.622-1.775 1.961-2.528c1.316-.74 3.184-1.222 5.29-1.222c2.104 0 3.972.482 5.288 1.222c1.34.753 1.961 1.677 1.961 2.528c0 1.308-.04 2.044-.724 2.6c-.37.302-.99.597-2.05.811c-1.057.214-2.502.339-4.476.339c-1.974 0-3.42-.125-4.476-.339c-1.06-.214-1.68-.509-2.05-.81c-.684-.557-.724-1.293-.724-2.601"
                clip-rule="evenodd" />
        </symbol>

        <symbol id="heart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M5.624 4.424C3.965 5.182 2.75 6.986 2.75 9.137c0 2.197.9 3.891 2.188 5.343c1.063 1.196 2.349 2.188 3.603 3.154c.298.23.594.459.885.688c.526.415.995.778 1.448 1.043c.452.264.816.385 1.126.385c.31 0 .674-.12 1.126-.385c.453-.265.922-.628 1.448-1.043c.29-.23.587-.458.885-.687c1.254-.968 2.54-1.959 3.603-3.155c1.289-1.452 2.188-3.146 2.188-5.343c0-2.15-1.215-3.955-2.874-4.713c-1.612-.737-3.778-.542-5.836 1.597a.75.75 0 0 1-1.08 0C9.402 3.882 7.236 3.687 5.624 4.424M12 4.46C9.688 2.39 7.099 2.1 5 3.059C2.786 4.074 1.25 6.426 1.25 9.138c0 2.665 1.11 4.699 2.567 6.339c1.166 1.313 2.593 2.412 3.854 3.382c.286.22.563.434.826.642c.513.404 1.063.834 1.62 1.16c.557.325 1.193.59 1.883.59s1.326-.265 1.883-.59c.558-.326 1.107-.756 1.62-1.16a78.6 78.6 0 0 1 .826-.642c1.26-.97 2.688-2.07 3.854-3.382c1.457-1.64 2.567-3.674 2.567-6.339c0-2.712-1.535-5.064-3.75-6.077c-2.099-.96-4.688-.67-7 1.399"
                clip-rule="evenodd" />
        </symbol>

        <symbol id="cart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M2.249 2.292a.75.75 0 1 0-.498 1.416l.262.091c.667.235 1.106.39 1.429.549c.303.149.437.27.525.398c.09.132.16.314.2.677c.04.38.041.875.041 1.615V9.76c0 1.453.014 2.5.151 3.3c.146.854.438 1.466.985 2.042c.594.627 1.346.9 2.243 1.026c.858.122 1.948.122 3.293.122h5.406c.742 0 1.366 0 1.87-.062c.537-.065 1.025-.209 1.452-.556c.426-.348.665-.797.837-1.309c.163-.482.289-1.093.439-1.82l.508-2.469l.002-.005l.01-.052c.165-.825.303-1.519.338-2.077c.036-.586-.031-1.164-.413-1.66c-.235-.306-.565-.479-.866-.584a4.617 4.617 0 0 0-1.002-.21c-.687-.076-1.522-.076-2.34-.076H5.667a5.932 5.932 0 0 0-.01-.108c-.054-.497-.17-.95-.453-1.362c-.284-.416-.662-.682-1.102-.899c-.412-.202-.936-.386-1.553-.603zm3.46 4.578h11.38c.856 0 1.61.001 2.205.067c.296.034.517.08.672.134a.56.56 0 0 1 .176.086c.062.082.128.23.102.651c-.027.444-.143 1.036-.321 1.926v.002l-.5 2.42c-.16.783-.27 1.303-.399 1.688c-.123.366-.239.523-.364.625c-.125.102-.303.184-.685.23c-.404.05-.935.051-1.734.051h-5.303c-1.417 0-2.4-.002-3.14-.107c-.716-.101-1.093-.285-1.366-.573c-.32-.338-.493-.668-.595-1.263c-.11-.65-.129-1.558-.129-3.047zM7.5 21.75a2.25 2.25 0 1 1 0-4.5a2.25 2.25 0 0 1 0 4.5m-.75-2.25a.75.75 0 1 0 1.5 0a.75.75 0 0 0-1.5 0m9.75 2.25a2.25 2.25 0 1 1 0-4.5a2.25 2.25 0 0 1 0 4.5m-.75-2.25a.75.75 0 1 0 1.5 0a.75.75 0 0 0-1.5 0"
                clip-rule="evenodd" />
        </symbol>

        <symbol id="alt-arrow-right-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M8.512 4.43a.75.75 0 0 1 1.057.082l6 7a.75.75 0 0 1 0 .976l-6 7a.75.75 0 0 1-1.138-.976L14.012 12L8.431 5.488a.75.75 0 0 1 .08-1.057"
                clip-rule="evenodd" />
        </symbol>

        <symbol id="alt-arrow-left-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M15.488 4.43a.75.75 0 0 1 .081 1.058L9.988 12l5.581 6.512a.75.75 0 1 1-1.138.976l-6-7a.75.75 0 0 1 0-.976l6-7a.75.75 0 0 1 1.057-.081"
                clip-rule="evenodd" />
        </symbol>

        <symbol id="cart-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path
                d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
        </symbol>

        <symbol id="quality" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path
                d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68L9.669.864zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702 1.509.229z" />
            <path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1 4 11.794z" />
        </symbol>

        <symbol id="price-tag" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path d="M6 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm-1 0a.5.5 0 1 0-1 0 .5.5 0 0 0 1 0z" />
            <path
                d="M2 1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 1 6.586V2a1 1 0 0 1 1-1zm0 5.586 7 7L13.586 9l-7-7H2v4.586z" />
        </symbol>

        <symbol id="shield-plus" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path
                d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z" />
            <path
                d="M8 4.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V9a.5.5 0 0 1-1 0V7.5H6a.5.5 0 0 1 0-1h1.5V5a.5.5 0 0 1 .5-.5z" />
        </symbol>

        <symbol id="star-fill" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor"
                d="M9.153 5.408C10.42 3.136 11.053 2 12 2c.947 0 1.58 1.136 2.847 3.408l.328.588c.36.646.54.969.82 1.182c.28.213.63.292 1.33.45l.636.144c2.46.557 3.689.835 3.982 1.776c.292.94-.546 1.921-2.223 3.882l-.434.507c-.476.557-.715.836-.822 1.18c-.107.345-.071.717.001 1.46l.066.677c.253 2.617.38 3.925-.386 4.506c-.766.582-1.918.051-4.22-1.009l-.597-.274c-.654-.302-.981-.452-1.328-.452c-.347 0-.674.15-1.328.452l-.596.274c-2.303 1.06-3.455 1.59-4.22 1.01c-.767-.582-.64-1.89-.387-4.507l.066-.676c.072-.744.108-1.116 0-1.46c-.106-.345-.345-.624-.821-1.18l-.434-.508c-1.677-1.96-2.515-2.941-2.223-3.882c.293-.941 1.523-1.22 3.983-1.776l.636-.144c.699-.158 1.048-.237 1.329-.45c.28-.213.46-.536.82-1.182z" />
        </symbol>

        <symbol id="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path
                d="M14 10.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-7a.5.5 0 0 0 0 1h7a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0 0 1h11a.5.5 0 0 0 .5-.5z" />
        </symbol>

        <symbol id="navbar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
            <path
                d="M14 10.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-7a.5.5 0 0 0 0 1h7a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0 0 1h11a.5.5 0 0 0 .5-.5z" />
        </symbol>

    </svg>

    <!-- PRELOADER -->
    <div id="preloader" class="preloader-container">
        <div class="book">
            <div class="inner">
                <div class="left"></div>
                <div class="middle"></div>
                <div class="right"></div>
            </div>

            <ul>
                <li></li><li></li><li></li><li></li><li></li><li></li>
                <li></li><li></li><li></li><li></li><li></li><li></li>
                <li></li><li></li><li></li><li></li><li></li><li></li>
            </ul>
        </div>
    </div>

    <!-- SEARCH POPUP -->
    <div class="search-popup">
        <div class="search-popup-container">
            <form role="search" method="get" class="search-form"action="{{ route('home') }}">
                <input type="search"
                    id="search-form"
                    class="search-field"
                    placeholder="Cari judul atau penulis..."
                    value="{{ request('search') }}"
                    name="search" />
                <button type="submit" class="search-submit">
                    <svg class="search">
                        <use xlink:href="#search"></use>
                    </svg>
                </button>
            </form>
            <h5 class="cat-list-title">Kategori Buku</h5>
            <ul class="cat-list">
                @foreach (($categories ?? []) as $cat)
                    <li class="cat-list-item">
                        <a href="{{ route('home', ['category_id' => $cat->id]) }}#best-selling-items"
                            title="{{ $cat->name }}">
                            {{ $cat->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- HEADER DAN NAVBAR -->
    <header id="header" class="site-header">
        <div class="top-info border-bottom d-none d-md-block">
            <div class="container-fluid">
                <div class="row g-0">
                    <div class="col-md-4">
                        <p class="fs-6 my-2 text-center">
                            Sistem Informasi Perpustakaan Kampus
                        </p>
                    </div>

                    <div class="col-md-4 border-start border-end">
                        <p class="fs-6 my-2 text-center">
                            @auth
                                Halo, <strong>{{ auth()->user()->name }}</strong>
                                ({{ strtoupper(auth()->user()->role) }})
                            @else
                                Silakan
                                <a class="text-decoration-underline" href="{{ route('login') }}">Login</a>
                                atau
                                <a class="text-decoration-underline" href="{{ route('register') }}">Daftar</a>
                            @endauth
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p class="fs-6 my-2 text-center">
                            Layanan Peminjaman & Antrean Buku
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <nav id="header-nav" class="navbar navbar-expand-lg py-3">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="images/main-logo.png" class="logo" alt="Bookly">
                </a>
                <button class="navbar-toggler d-flex d-lg-none order-3 p-2"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#bdNavbar"
                    aria-controls="bdNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <svg class="navbar-icon">
                        <use xlink:href="#navbar-icon"></use>
                    </svg>
                </button>
                <div class="offcanvas offcanvas-end"tabindex="-1"id="bdNavbar"aria-labelledby="bdNavbarOffcanvasLabel">
                    <div class="offcanvas-header px-4 pb-0">
                        <a class="navbar-brand" href="{{ route('home') }}">
                            <img src="images/main-logo.png" class="logo" alt="Bookly">
                        </a>
                        <button type="button"
                            class="btn-close btn-close-black"
                            data-bs-dismiss="offcanvas"
                            aria-label="Close"
                            data-bs-target="#bdNavbar">
                        </button>
                    </div>

                    <div class="offcanvas-body">

                        <ul id="navbar"
                            class="navbar-nav text-uppercase justify-content-start justify-content-lg-center align-items-start align-items-lg-center flex-grow-1">

                            <li class="nav-item">
                                <a class="nav-link me-4 active" href="{{ route('home') }}">
                                    Beranda
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link me-4" href="{{ route('home') }}#best-selling-items">
                                    Katalog
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link me-4" href="{{ route('home') }}#categories">
                                    Kategori
                                </a>
                            </li>

                            @auth
                                <li class="nav-item">
                                    <a class="nav-link me-4" href="{{ route('borrowings.history') }}">
                                        Riwayat Pinjam
                                    </a>
                                </li>

                                @if (auth()->user()->role === 'admin')
                                    <li class="nav-item">
                                        <a class="nav-link me-4 text-primary fw-bold"
                                            href="{{ route('admin.dashboard') }}">
                                            Admin
                                        </a>
                                    </li>
                                @endif
                            @endauth

                        </ul>

                        <div class="user-items d-flex align-items-center">

                            <ul class="d-flex justify-content-end align-items-center list-unstyled mb-0">

                                <li class="search-item pe-3">
                                    <a href="#" class="search-button">
                                        <svg class="search">
                                            <use xlink:href="#search"></use>
                                        </svg>
                                    </a>
                                </li>

                                <li class="pe-3">

                                    @auth
                                        <div class="dropdown">

                                            <a href="#"
                                                class="dropdown-toggle text-decoration-none"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">

                                                <svg class="user">
                                                    <use xlink:href="#user"></use>
                                                </svg>

                                            </a>

                                            <ul class="dropdown-menu dropdown-menu-end p-2">

                                                <li class="px-3 py-1 small text-muted">
                                                    {{ auth()->user()->name }}
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                        Profil Saya
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" href="{{ route('borrowings.history') }}">
                                                        Riwayat Pinjam
                                                    </a>
                                                </li>

                                                <li><hr class="dropdown-divider"></li>

                                                <li class="px-2">
                                                    <form action="{{ route('logout') }}" method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-danger w-100">
                                                            Logout
                                                        </button>
                                                    </form>
                                                </li>

                                            </ul>
                                        </div>

                                    @else

                                        <a href="#"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exampleModal"
                                            title="Login / Daftar">

                                            <svg class="user">
                                                <use xlink:href="#user"></use>
                                            </svg>

                                        </a>

                                    @endauth

                                </li>

                                <li class="cart-dropdown">

                                    <a href="{{ route('cart.index') }}"
                                        class="text-decoration-none"
                                        title="Keranjang Peminjaman">

                                        <svg class="cart">
                                            <use xlink:href="#cart"></use>
                                        </svg>

                                        <span class="fs-6 fw-light">
                                            ({{ $cartCount ?? 0 }})
                                        </span>

                                    </a>

                                </li>

                            </ul>

                        </div>

                    </div>
                </div>
            </div>
        </nav>

        <!-- MODAL LOGIN DAN REGISTER -->
        @guest

            <div class="modal fade"
                id="exampleModal"
                tabindex="-1"
                aria-labelledby="exampleModalLabel"
                aria-hidden="true">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header border-bottom-0">
                            <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                            </button>
                        </div>

                        <div class="modal-body">

                            <div class="tabs-listing">

                                <nav>
                                    <div class="nav nav-tabs d-flex justify-content-center"
                                        id="nav-tab"
                                        role="tablist">

                                        <button class="nav-link text-capitalize active"
                                            id="nav-sign-in-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#nav-sign-in"
                                            type="button"
                                            role="tab"
                                            aria-controls="nav-sign-in"
                                            aria-selected="true">
                                            Sign In
                                        </button>

                                        <button class="nav-link text-capitalize"
                                            id="nav-register-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#nav-register"
                                            type="button"
                                            role="tab"
                                            aria-controls="nav-register"
                                            aria-selected="false">
                                            Register
                                        </button>

                                    </div>
                                </nav>

                                <div class="tab-content" id="nav-tabContent">

                                    <!-- FORM LOGIN -->
                                    <div class="tab-pane fade active show"
                                        id="nav-sign-in"
                                        role="tabpanel"
                                        aria-labelledby="nav-sign-in-tab">

                                        <form action="{{ route('login') }}" method="POST">
                                            @csrf

                                            <div class="form-group py-3">
                                                <label class="mb-2">Email *</label>
                                                <input type="email"
                                                    name="email"
                                                    placeholder="Alamat email"
                                                    class="form-control w-100 rounded-3 p-3"
                                                    required>
                                            </div>

                                            <div class="form-group pb-3">
                                                <label class="mb-2">Password *</label>
                                                <input type="password"
                                                    name="password"
                                                    placeholder="Password"
                                                    class="form-control w-100 rounded-3 p-3"
                                                    required>
                                            </div>

                                            <button type="submit" class="btn btn-dark w-100 my-2">
                                                Login
                                            </button>

                                            <div class="text-center mt-2">
                                                <a href="{{ route('login') }}"
                                                    class="small text-decoration-underline">
                                                    Buka halaman Login penuh
                                                </a>
                                            </div>

                                        </form>
                                    </div>

                                    <!-- FORM REGISTER -->
                                    <div class="tab-pane fade"
                                        id="nav-register"
                                        role="tabpanel"
                                        aria-labelledby="nav-register-tab">

                                        <form action="{{ route('register') }}" method="POST">
                                            @csrf

                                            <div class="form-group py-2">
                                                <label class="mb-1">Nama Lengkap *</label>
                                                <input type="text"
                                                    name="name"
                                                    placeholder="Nama lengkap"
                                                    class="form-control w-100 rounded-3 p-2"
                                                    required>
                                            </div>

                                            <div class="form-group py-2">
                                                <label class="mb-1">NIM *</label>
                                                <input type="text"
                                                    name="nim"
                                                    placeholder="Nomor Induk Mahasiswa"
                                                    class="form-control w-100 rounded-3 p-2"
                                                    required>
                                            </div>

                                            <div class="form-group py-2">
                                                <label class="mb-1">No. HP *</label>
                                                <input type="text"
                                                    name="phone"
                                                    placeholder="08xxxxxxxxxx"
                                                    class="form-control w-100 rounded-3 p-2"
                                                    required>
                                            </div>

                                            <div class="form-group py-2">
                                                <label class="mb-1">Email *</label>
                                                <input type="email"
                                                    name="email"
                                                    placeholder="Alamat email"
                                                    class="form-control w-100 rounded-3 p-2"
                                                    required>
                                            </div>

                                            <div class="form-group py-2">
                                                <label class="mb-1">Password *</label>
                                                <input type="password"
                                                    name="password"
                                                    placeholder="Minimal 6 karakter"
                                                    class="form-control w-100 rounded-3 p-2"
                                                    required>
                                            </div>

                                            <div class="form-group py-2">
                                                <label class="mb-1">Konfirmasi Password *</label>
                                                <input type="password"
                                                    name="password_confirmation"
                                                    placeholder="Ulangi password"
                                                    class="form-control w-100 rounded-3 p-2"
                                                    required>
                                            </div>

                                            <button type="submit" class="btn btn-dark w-100 my-3">
                                                Register
                                            </button>

                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endguest

    </header>

    <!-- NOTIFIKASI -->
    @if (session('success') || session('error') || $errors->any())

        <div class="container mt-3">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">

                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>
            @endif

        </div>

    @endif

    <!-- KONTEN SETIAP HALAMAN -->
    @yield('content')

    

<!-- FOOTER -->
<footer id="footer" class="py-4">
    <div class="container">
        <div class="row align-items-center">

            <!-- LOGO DAN DESKRIPSI -->
            <div class="col-lg-7 col-md-7 mb-4 mb-md-0">
                <div class="footer-menu">

                    <img src="{{ asset('bookly/images/main-logo.png') }}"
                        alt="Bookly"
                        class="img-fluid mb-2"
                        style="max-width: 180px;">

                    <p class="mb-0 footer-description">
                        Sistem Informasi Manajemen Perpustakaan Kampus.
                        Temukan dan pinjam buku favoritmu dengan mudah.
                    </p>

                </div>
            </div>

            <!-- NAVIGASI -->
            <div class="col-lg-5 col-md-5">
                <div class="footer-menu text-md-end">

                    <h5 class="widget-title mb-3">
                        Navigasi Cepat
                    </h5>

                    <div class="footer-links">

                        <a href="{{ route('home') }}">Beranda</a>

                        <a href="{{ route('home') }}#best-selling-items">
                            Katalog Buku
                        </a>

                        <a href="{{ route('cart.index') }}">
                            Keranjang Pinjam
                        </a>

                        @auth
                            <a href="{{ route('borrowings.history') }}">
                                Riwayat Peminjaman
                            </a>
                        @endauth

                    </div>

                </div>
            </div>

        </div>
    </div>
</footer>

<!-- FOOTER BOTTOM -->
<div id="footer-bottom">
    <div class="container">
        <p class="mb-0 text-center">
            © {{ date('Y') }} Perpustakaan Kampus.
            Seluruh hak cipta dilindungi.
        </p>
    </div>
</div>

    <!-- JAVASCRIPT -->
    <script src="js/jquery-1.11.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="js/plugins.js"></script>
    <script type="text/javascript" src="js/script.js"></script>

    @stack('scripts')

</body>
</html>
