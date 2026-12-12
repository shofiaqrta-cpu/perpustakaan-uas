@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')

    {{-- HEADER DASHBOARD --}}
    <section class="mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="text-uppercase mb-2"
                   style="color: #d94f68; font-size: 12px; font-weight: 800; letter-spacing: 2px;">
                    Admin Panel
                </p>

                <h2 class="fw-bold mb-2" style="color: #333333;">
                    Dashboard
                </h2>

                <p class="mb-0" style="color: #6c6265;">
                    Selamat datang! Berikut ringkasan informasi perpustakaan kampus.
                </p>
            </div>

            <div class="rounded-pill px-3 py-2" style="background: #fff0f2; color: #d94f68; font-size: 13px; font-weight: 700;">
                Administrator
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="mb-5">
        <div class="row g-4">

            {{-- TOTAL BUKU --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-2 small fw-semibold" style="color: #6c6265;">
                                    Total Judul Buku
                                </p>

                                <h2 class="fw-bold mb-0" style="color: #333333;">
                                    {{ $totalBooks }}
                                </h2>
                            </div>

                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #fff0f2; color: #d94f68;">
                                <span class="fw-bold fs-5">B</span>
                            </div>
                        </div>

                        <div class="mt-3 small" style="color: #8a7d80;">
                            Koleksi buku perpustakaan
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOTAL KATEGORI --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-2 small fw-semibold" style="color: #6c6265;">
                                    Total Kategori
                                </p>

                                <h2 class="fw-bold mb-0" style="color: #333333;">
                                    {{ $totalCategories }}
                                </h2>
                            </div>

                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #fff0f2; color: #d94f68;">
                                <span class="fw-bold fs-5">K</span>
                            </div>
                        </div>

                        <div class="mt-3 small" style="color: #8a7d80;">
                            Kategori koleksi buku
                        </div>
                    </div>
                </div>
            </div>

            {{-- PEMINJAMAN AKTIF --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-2 small fw-semibold"
                                   style="color: #6c6265;">
                                    Sedang Dipinjam
                                </p>

                                <h2 class="fw-bold mb-0" style="color: #333333;">
                                    {{ $activeBorrowings }}
                                </h2>
                            </div>

                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 48px; height: 48px; background: #fff0f2; color: #d94f68;">
                                <span class="fw-bold fs-5">P</span>
                            </div>
                        </div>

                        <div class="mt-3 small" style="color: #8a7d80;">
                            Peminjaman yang masih aktif
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOTAL WISHLIST --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-2 small fw-semibold"
                                   style="color: #6c6265;">
                                    Total Peminat
                                </p>

                                <h2 class="fw-bold mb-0" style="color: #333333;">
                                    {{ $totalWishlists }}
                                </h2>
                            </div>

                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #fff0f2; color: #d94f68;">
                                <span class="fw-bold fs-5">W</span>
                            </div>
                        </div>

                        <div class="mt-3 small" style="color: #8a7d80;">
                            Buku dalam daftar wishlist
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- TABEL BUKU PALING DIMINATI --}}
    <section>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">

            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #333333;">
                            Buku Paling Diminati
                        </h4>

                        <p class="small mb-0" style="color: #6c6265;">
                            Daftar buku berdasarkan jumlah peminat dalam wishlist mahasiswa.
                        </p>
                    </div>

                    <span class="badge rounded-pill px-3 py-2"
                          style="background: #fff0f2; color: #d94f68;">
                        Wishlist Buku
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">

                        <thead>
                            <tr style="background: #fff7f8;">
                                <th class="py-3 px-3 text-muted small">No.</th>
                                <th class="py-3 px-3 text-muted small">Judul Buku</th>
                                <th class="py-3 px-3 text-muted small">Kategori</th>
                                <th class="py-3 px-3 text-muted small">Stok Saat Ini</th>
                                <th class="py-3 px-3 text-muted small">Jumlah Peminat</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($topWishlists as $index => $book)
                                <tr>
                                    <td class="px-3 py-3" style="color: #8a7d80;">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-3 py-3 fw-bold" style="color: #333333;">
                                        {{ $book->title }}
                                    </td>

                                    <td class="px-3 py-3" style="color: #62585a;">
                                        {{ $book->category->name ?? '-' }}
                                    </td>

                                    <td class="px-3 py-3">
                                        @if ($book->stock == 0)
                                            <span class="badge rounded-pill bg-danger px-3 py-2">
                                                Habis (0)
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-success px-3 py-2">
                                                {{ $book->stock }} tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3">
                                        <span class="badge rounded-pill px-3 py-2"
                                              style="background: #fff0f2; color: #c74660;">
                                            {{ $book->wishlists_count }} peminat
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <h6 class="fw-bold mb-2" style="color: #333333;">
                                            Belum Ada Data Wishlist
                                        </h6>

                                        <p class="small mb-0" style="color: #6c6265;">
                                            Belum ada buku yang masuk daftar minat mahasiswa.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </section>

@endsection