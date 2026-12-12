<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('borrowings.cart', compact('cart'));
    }

    public function addToCart(Request $request, Book $book)
    {
        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku ini sedang habis. Silakan masuk ke daftar minat.');
        }

        $cart = session()->get('cart', []);
        $currentQty = $cart[$book->id]['quantity'] ?? 0;

        if ($currentQty + 1 > $book->stock) {
            return back()->with('error', 'Jumlah melebihi stok buku yang tersedia.');
        }

        $cart[$book->id] = [
            'book_id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'cover' => $book->cover,
            'quantity' => $currentQty + 1,
        ];

        session()->put('cart', $cart);

        return back()->with('success', '"' . $book->title . '" ditambahkan ke keranjang pinjam.');
    }

    public function removeFromCart(Book $book)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$book->id])) {
            unset($cart[$book->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Buku dihapus dari keranjang pinjam.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Keranjang peminjaman masih kosong.');
        }

        DB::transaction(function () use ($cart) {
            $borrowing = Borrowing::create([
                'user_id' => Auth::id(),
                'borrow_date' => now()->toDateString(),
                'status' => 'Dipinjam',
            ]);

            foreach ($cart as $item) {
                $book = Book::lockForUpdate()->find($item['book_id']);

                if (!$book || $book->stock < $item['quantity']) {
                    throw new \RuntimeException('Stok buku "' . ($item['title'] ?? '') . '" tidak mencukupi.');
                }

                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                ]);

                $book->decrement('stock', $item['quantity']);
            }
        });

        session()->forget('cart');

        return redirect()->route('borrowings.history')->with('success', 'Peminjaman buku berhasil diproses!');
    }

    public function history()
    {
        $borrowings = Borrowing::with('details.book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('borrowings.history', compact('borrowings'));
    }
}