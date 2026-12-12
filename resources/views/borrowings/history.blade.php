@extends('layouts.user')

@section('title', 'Riwayat Peminjaman')

@section('content')

<!-- RIWAYAT PEMINJAMAN -->
<section class="padding-large history-page">
    <div class="container">

<!-- JUDUL HALAMAN -->
<div class="row mb-4">
    <div class="col-12">
        <div class="section-header d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h2 class="section-title mb-2">Riwayat Peminjaman</h2>
                <p class="text-muted mb-0">Lihat daftar buku yang pernah kamu pinjam di perpustakaan.</p>
            </div>

            <a href="{{ route('home') }}"class="btn btn-outline-dark mt-3 mt-md-0">Kembali ke Katalog</a>
        </div>
    </div>
</div>

<!-- INFORMASI JUMLAH PEMINJAMAN -->
<div class="row mb-4">
    <div class="col-md-4 col-sm-6">
        <div class="p-4 border rounded-3 h-100">
            <p class="text-muted mb-2">Total Transaksi Peminjaman</p>

            <h3 class="mb-0">{{ $borrowings->count() }}</h3>
        </div>
    </div>
</div>

<!-- TABEL RIWAYAT PEMINJAMAN -->
<div class="row">
    <div class="col-12">
        <div class="border rounded-3 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <h4 class="mb-0">Daftar Peminjaman Saya</h4>
                <span class="text-muted small mt-2 mt-md-0">Data riwayat peminjaman</span>
            </div>
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="py-3">No.</th>
                    <th class="py-3">Tanggal Pinjam</th>
                    <th class="py-3">Daftar Buku</th>
                    <th class="py-3">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($borrowings as $index => $borrowing)
                <tr>
                <!-- NOMOR -->
                <td>{{ $index + 1 }}</td>

                <!-- TANGGAL PEMINJAMAN -->
                <td>{{ $borrowing->created_at->format('d M Y') }}</td>

                <!-- DAFTAR BUKU -->
                <td>
                <ul class="mb-0 ps-3">
                @foreach ($borrowing->details as $detail)
                <li class="mb-1">{{ $detail->book->title ?? 'Buku dihapus' }}
                    <span class="text-muted small">(x{{ $detail->quantity }})</span>
                </li>
                @endforeach
                </ul>
                </td>

                <!-- STATUS PEMINJAMAN -->
                <td>
                @if ($borrowing->status === 'Dikembalikan')

                <span class="badge bg-success rounded-pill px-3 py-2">Dikembalikan</span>

                @else

                <span class="badge bg-primary rounded-pill px-3 py-2">Dipinjam</span>

                @endif
                </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="mb-3">
                            <h5 class="mb-2">Belum Ada Riwayat Peminjaman</h5>
                            <p class="text-muted mb-3">Kamu belum pernah melakukan peminjaman buku.</p>
                            <a href="{{ route('home') }}"class="btn btn-dark">Jelajahi Katalog Buku</a>
                        </div>
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>
</div>
</div>

</div>
</section>

@endsection