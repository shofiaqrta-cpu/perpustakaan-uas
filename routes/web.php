<?php

use App\Http\Controllers\Admin\AdminBorrowingController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Route;

// Katalog Beranda
Route::get('/', [CatalogController::class, 'index'])->name('home');

// Guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Sudah login (Admin & User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Keranjang Pinjam & Transaksi Peminjaman
    Route::get('/cart', [BorrowingController::class, 'cart'])->name('cart.index');
    Route::post('/cart/{book}', [BorrowingController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/{book}', [BorrowingController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout', [BorrowingController::class, 'checkout'])->name('borrowings.checkout');
    Route::get('/my-borrowings', [BorrowingController::class, 'history'])->name('borrowings.history');

    // Daftar Minat (Wishlist)
    Route::post('/wishlist/{book}', [CatalogController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

// Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $activeBorrowings = Borrowing::where('status', 'Dipinjam')->count();
        $totalWishlists = Wishlist::count();
        $topWishlists = Book::with('category')
            ->withCount('wishlists')
            ->having('wishlists_count', '>', 0)
            ->orderByDesc('wishlists_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalCategories',
            'activeBorrowings',
            'totalWishlists',
            'topWishlists'
        ));
    })->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('books', BookController::class)->except(['show']);
    Route::get('/borrowings', [AdminBorrowingController::class, 'index'])->name('borrowings.index');
    Route::patch('/borrowings/{borrowing}/status', [AdminBorrowingController::class, 'updateStatus'])->name('borrowings.updateStatus');
});