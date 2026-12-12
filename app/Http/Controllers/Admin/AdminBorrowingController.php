<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminBorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'details.book'])
            ->latest()
            ->get();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function updateStatus(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Dipinjam,Dikembalikan'],
        ]);

        DB::transaction(function () use ($borrowing, $validated) {

            if (
                $borrowing->status !== 'Dikembalikan' &&
                $validated['status'] === 'Dikembalikan'
            ) {
                foreach ($borrowing->details as $detail) {
                    if ($detail->book) {
                        $detail->book->increment(
                            'stock',
                            $detail->quantity
                        );
                    }
                }
            }

            $borrowing->update([
                'status' => $validated['status']
            ]);
        });

        return back()->with(
            'success',
            'Status peminjaman berhasil diperbarui.'
        );
    }
}
