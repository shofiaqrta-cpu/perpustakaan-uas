@extends('layouts.user')

@section('title', 'Keranjang Peminjaman')

@section('content')

<!-- =====================================
     KERANJANG PEMINJAMAN
===================================== -->
<section class="padding-large">
    <div class="container">

        <!-- JUDUL HALAMAN -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h2 class="section-title mb-2">
                            Keranjang Peminjaman
                        </h2>
                        <p class="mb-0" style="color: #6c6265;">
                            Periksa kembali buku yang ingin kamu pinjam.
                        </p>
                    </div>

                    <a href="{{ route('home') }}"
                        class="btn btn-outline-dark mt-3 mt-md-0">
                        Kembali ke Katalog
                    </a>

                </div>
            </div>
        </div>


        <!-- NOTIFIKASI BERHASIL -->
        @if (session('success'))
            <div class="alert alert-success rounded-3 mb-4">
                {{ session('success') }}
            </div>
        @endif


        <!-- NOTIFIKASI ERROR -->
        @if (session('error'))
            <div class="alert alert-danger rounded-3 mb-4">
                {{ session('error') }}
            </div>
        @endif


        <!-- NOTIFIKASI VALIDASI -->
        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- KONTEN KERANJANG -->
        <div class="row">
            <div class="col-12">
                <div class="border rounded-3 p-4">
                    @if (empty($cart))

        <!-- KERANJANG KOSONG -->
        <div class="text-center py-5">
            <div class="mb-3">
                <svg width="65" height="65"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="#D94F68"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M3 3h2l2.4 12.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 2-1.6L22 7H6"/>
                    <circle cx="10" cy="21" r="1"/>
                    <circle cx="19" cy="21" r="1"/>
                </svg>
            </div>
            <h4 class="mb-2">
                Keranjang Masih Kosong
            </h4>
            <p class="mb-4" style="color: #6c6265;">
                Kamu belum menambahkan buku ke keranjang peminjaman. Yuk, cari buku yang ingin kamu pinjam!
            </p>
            <a href="{{ route('home') }}" class="btn btn-dark px-4">
                Cari Buku di Katalog
            </a>
            </div>
        @else

        <!-- JUDUL DAFTAR BUKU -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <h4 class="mb-0">
                Daftar Buku Pilihan
            </h4>
            <span class="small" style="color: #6c6265;">
                {{ count($cart) }} jenis buku
            </span>
        </div>

        <!-- TABEL KERANJANG -->
        <div class="table-responsive">
            <table class="table align-middle mb-4">
                <thead>
                    <tr>
                        <th class="py-3">No.</th>
                        <th class="py-3">Judul dan Penulis</th>
                        <th class="py-3 text-center">Jumlah</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $i = 1;
                    @endphp

                    @foreach ($cart as $item)

                        <tr>

                        <!-- NOMOR -->
                        <td>
                            {{ $i++ }}
                        </td>


                        <!-- JUDUL DAN PENULIS -->
                        <td>
                            <div class="fw-semibold">
                                {{ $item['title'] }}
                            </div>
                            <div class="small mt-1" style="color: #6c6265;">
                                {{ $item['author'] }}
                            </div>
                        </td>

                        <!-- JUMLAH BUKU -->
                        <td class="text-center">
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #FCE8EC; color: #B83E59;">
                                {{ $item['quantity'] }} buku
                            </span>
                        </td>

                        <!-- TOMBOL HAPUS -->
                        <td class="text-center">
                            <form action="{{ route('cart.remove', $item['book_id']) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini dari keranjang?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                Hapus
                            </button>
                            </form>
                        </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
        </div>

    <!-- RINGKASAN DAN TOMBOL AKSI -->
    <div class="border-top pt-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

        <!-- KEMBALI KE KATALOG -->
        <a href="{{ route('home') }}" class="btn btn-outline-dark">
            Tambah Buku Lain
        </a>

        <!-- KONFIRMASI PEMINJAMAN -->
        <div class="text-md-end">
            <p class="small mb-2" style="color: #6c6265;">
                Pastikan daftar buku sudah sesuai sebelum melanjutkan.
            </p>
            <form action="{{ route('borrowings.checkout') }}" method="POST">

            @csrf

            <button type="submit" class="btn btn-dark px-4">
                Konfirmasi Peminjaman
            </button>
            </form>
        </div>
        </div>
    </div>
    @endif
</div>
</div>
</div>
</div>
</section>

@endsection
