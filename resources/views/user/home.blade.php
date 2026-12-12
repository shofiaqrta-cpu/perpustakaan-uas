@extends('layouts.user')

@section('title', 'Beranda')

@section('content')

<!-- =====================================
     BILLBOARD / BANNER UTAMA
===================================== -->
<section id="billboard"
    class="position-relative d-flex align-items-center py-5 bg-light-gray"
    style="background-image: url('{{ asset('bookly/images/banner-image-bg.jpg') }}'); background-size: cover; background-repeat: no-repeat; background-position: center; min-height: 650px;">

    <!-- TOMBOL SLIDER SEBELUMNYA -->
    <div class="position-absolute start-0 ps-0 ps-xxl-5 ms-0 ms-xxl-5 swiper-prev main-slider-button-prev">
        <svg class="chevron-back-circle d-flex justify-content-center align-items-center p-2"
            width="80" height="80">
            <use xlink:href="#alt-arrow-left-outline"></use>
        </svg>
    </div>

    <!-- TOMBOL SLIDER SELANJUTNYA -->
    <div class="position-absolute end-0 pe-0 pe-xxl-5 me-0 me-xxl-5 swiper-next main-slider-button-next">
        <svg class="chevron-forward-circle d-flex justify-content-center align-items-center p-2"
            width="80" height="80">
            <use xlink:href="#alt-arrow-right-outline"></use>
        </svg>
    </div>

    <!-- SLIDER -->
    <div class="swiper main-swiper">
        <div class="swiper-wrapper d-flex align-items-center">

    <!-- SLIDE PERTAMA -->
    <div class="swiper-slide">
        <div class="container">
            <div class="row d-flex flex-column-reverse flex-md-row align-items-center">
                <div class="col-md-5 offset-md-1 mt-5 mt-md-0 text-center text-md-start">
                    <div class="banner-content">
                        <h2>Koleksi Buku Perpustakaan</h2>
                        <p>Temukan referensi kuliah, pinjam buku tersedia, atau masuk antrean minat.</p>
                            <a href="{{ route('home') }}#best-selling-items"class="btn mt-3">
                                Lihat Katalog
                            </a>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <div class="image-holder">
                        <img src="{{ asset('bookly/images/banner-image2.png') }}"class="img-fluid"alt="Koleksi buku perpustakaan">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE KEDUA -->
    <div class="swiper-slide">
        <div class="container">
            <div class="row d-flex flex-column-reverse flex-md-row align-items-center">
                <div class="col-md-5 offset-md-1 mt-5 mt-md-0 text-center text-md-start">
                    <div class="banner-content">
                        <h2>Peminjaman Mudah & Terdata</h2>
                        <p>Masukkan buku ke keranjang pinjam dan pantau status pengembalian Anda.
                        </p>
                        <a href="{{ route('home') }}#best-selling-items"class="btn mt-3">
                            Jelajahi Buku
                        </a>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <div class="image-holder">
                        <img src="{{ asset('bookly/images/banner-image1.png') }}"class="img-fluid"alt="Layanan peminjaman buku">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

</section>


<!-- =====================================
     DAFTAR BUKU
===================================== -->
<section id="best-selling-items" class="position-relative padding-large">
    <div class="container">

        <!-- JUDUL DAFTAR BUKU -->
        <div class="section-title d-md-flex justify-content-between align-items-center mb-4">
            <h3 class="d-flex align-items-center">
                Daftar Buku
            </h3>
            <a href="{{ route('home') }}#best-selling-items" class="btn">
                Semua Buku
            </a>
        </div>

        <!-- FORM PENCARIAN DAN FILTER -->
        <form action="{{ route('home') }}#best-selling-items"method="GET"class="row g-2 mb-4">

        <!-- PENCARIAN BUKU -->
        <div class="col-md-6">
            <input type="text" name="search" class="form-control rounded-3 p-2" value="{{ request('search') }}" placeholder="Cari judul buku atau nama penulis...">
        </div>

        <!-- FILTER KATEGORI -->
        <div class="col-md-4">
            <select name="category_id" class="form-select rounded-3 p-2">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TOMBOL CARI -->
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-dark rounded-3">
                Cari
            </button>
        </div>
        </form>


        <!-- KARTU BUKU -->
        <div class="row g-4">
            @forelse ($books as $book)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card position-relative p-4 border rounded-3 h-100 d-flex flex-column">

        <!-- INFORMASI STOK -->
        <div class="position-absolute top-0 start-0 m-3"style="z-index: 2;">
            @if ($book->stock > 0)
                <span class="bg-primary py-1 px-3 fs-6 text-white rounded-2">
                    Stok: {{ $book->stock }}
                </span>
            @else
            <span class="bg-danger py-1 px-3 fs-6 text-white rounded-2">
                Stok Habis
            </span>
            @endif
        </div>

        <!-- COVER BUKU -->
        @if ($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" class="img-fluid shadow-sm rounded-2" alt="{{ $book->title }}" style="height: 240px; object-fit: cover;">
            @else
            <img src="{{ asset('bookly/images/product-item1.png') }}" class="img-fluid shadow-sm rounded-2" alt="{{ $book->title }}" style="height: 240px; object-fit: cover;">
            @endif

        <!-- JUDUL DAN PENULIS -->
        <h6 class="mt-4 mb-0 fw-bold">
            {{ $book->title }}
        </h6>
        <div class="review-content d-flex justify-content-between align-items-center mt-1">
        <p class="my-1 fs-6 text-black-50">
            {{ $book->author }}
        </p>
        <span class="badge bg-light text-dark border">
            {{ $book->category->name ?? 'Umum' }}
        </span>
        </div>

        <!-- JUMLAH PEMINAT -->
        <p class="small text-muted mb-2">
            Peminat antrean:
        <strong>{{ $book->wishlists_count }}</strong>
        </p>

        <!-- TOMBOL PEMINJAMAN -->
        <div class="mt-auto pt-2 d-flex gap-2">
            @if ($book->stock > 0)
            @auth

        <!-- PINJAM BUKU -->
        <form action="{{ route('cart.add', $book) }}" method="POST" class="w-100">
        @csrf
        <button type="submit"
            class="btn btn-dark w-100 py-2 fs-6">
            Pinjam Buku
        </button>
        </form>
        @else

        <!-- LOGIN SEBELUM MEMINJAM -->
        <a href="{{ route('login') }}"class="btn btn-dark w-100 py-2 fs-6">
            Login Pinjam
        </a>
        @endauth
        @else

        @auth

        @php
        $isWishlisted = in_array(
        $book->id,
        $wishlistBookIds ?? []
        );
        @endphp

        <!-- DAFTAR MINAT -->
        <form action="{{ route('wishlist.toggle', $book) }}"method="POST"class="w-100">
        @csrf
        <button type="submit"class="btn {{ $isWishlisted ? 'btn-primary' : 'btn-outline-dark' }} w-100 py-2 fs-6">
            {{ $isWishlisted ? 'Di Daftar Minat' : 'Daftar Minat' }}
        </button>
        </form>
        @else

        <!-- LOGIN SEBELUM DAFTAR MINAT -->
        <a href="{{ route('login') }}"class="btn btn-outline-dark w-100 py-2 fs-6">
            Login Minat
        </a>

        @endauth
        @endif
        </div>
    </div>
</div>
@empty

        <!-- JIKA BUKU TIDAK DITEMUKAN -->
        <div class="col-12">
            <div class="alert alert-light border text-center py-4">
                Belum ada buku yang sesuai dengan pencarian/filter.
            </div>
        </div>
        @endforelse
        </div>
    </div>
</section>


<!-- =====================================
     KATEGORI BUKU
===================================== -->
<section id="categories" class="padding-large pt-0">
    <div class="container">
        <!-- JUDUL KATEGORI -->
        <div class="section-title overflow-hidden mb-4">
            <h3 class="d-flex align-items-center">
                Kategori
            </h3>
        </div>

<!-- GAMBAR KATEGORI -->
@php
    $catImages = [
        'Pemrograman' => asset('bookly/images/kategori-pemrograman.jpeg'),
        'Sistem Informasi' => asset('bookly/images/kategori-sistem-informasi.jpeg')
    ];
@endphp

<div class="row g-4">
    @forelse ($categories as $category)
        <div class="col-md-6">
            <div class="card text-center mb-4 border-0 rounded-3 position-relative">
                <a href="{{ route('home', ['category_id' => $category->id]) }}#best-selling-items">
                    <img src="{{ $catImages[$category->name] ?? asset('bookly/images/category3.jpg') }}" class="img-fluid rounded-3" alt="Kategori {{ $category->name }}" style="height: 240px; width: 100%; object-fit: cover;">
                    <h6 class="position-absolute bottom-0 bg-primary m-4 py-2 px-3 rounded-3 text-white">
                        {{ $category->name }}
                    </h6>
                </a>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-muted">
                Belum ada kategori buku.
            </p>
        </div>
    @endforelse
</div>
</section>
@endsection