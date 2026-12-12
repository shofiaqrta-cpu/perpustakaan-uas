<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Book::with('category')->withCount('wishlists');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->latest()->get();

        $wishlistBookIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())
                ->pluck('book_id')
                ->toArray()
            : [];

        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('user.home', compact(
            'books',
            'categories',
            'wishlistBookIds',
            'cartCount'
        ));
    }

    public function toggleWishlist(Book $book)
    {
        $userId = Auth::id();

        $existing = Wishlist::where('user_id', $userId)
            ->where('book_id', $book->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with(
                'success',
                'Buku dihapus dari daftar minat Anda.'
            );
        }

        Wishlist::create([
            'user_id' => $userId,
            'book_id' => $book->id,
        ]);

        return back()->with(
            'success',
            'Anda masuk antrean daftar minat buku "' . $book->title . '".'
        );
    }
}