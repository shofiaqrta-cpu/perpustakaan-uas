@extends('admin.layout')

@section('title', 'Daftar Peminjaman')

@section('content')
    <h3 class="mb-4">Daftar Transaksi Peminjaman</h3>

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Peminjam</th>
                        <th>Buku Dipinjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th style="width: 220px;">Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $index => $borrowing)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $borrowing->user->name ?? '-' }}</div>
                                <div class="text-muted small">NIM: {{ $borrowing->user->nim ?? '-' }}</div>
                            </td>
                            <td>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($borrowing->details as $detail)
                                        <li>{{ $detail->book->title ?? 'Buku dihapus' }} (x{{ $detail->quantity }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="small">{{ $borrowing->created_at->format('d M Y') }}</td>
                            <td>
                                @if ($borrowing->status === 'Dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @else
                                    <span class="badge bg-primary">Dipinjam</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.borrowings.updateStatus', $borrowing) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Dipinjam" {{ $borrowing->status === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                        <option value="Dikembalikan" {{ $borrowing->status === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada transaksi peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection