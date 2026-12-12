@extends('admin.layout')

@section('title', 'Kelola Buku')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Kelola Buku</h3>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th style="width: 80px;">Cover</th>
                        <th>Judul & Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Peminat</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $index => $book)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="img-thumbnail" style="width: 60px; height: 80px; object-fit: cover;">
                                @else
                                    <span class="badge bg-secondary">No Cover</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="text-muted small">{{ $book->author }}</div>
                            </td>
                            <td>{{ $book->category->name ?? '-' }}</td>
                            <td>
                                @if ($book->stock == 0)
                                    <span class="badge bg-danger">Habis (0)</span>
                                @else
                                    <span class="badge bg-success">{{ $book->stock }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ $book->wishlists_count }} peminat</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection