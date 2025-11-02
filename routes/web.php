<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ===============================
// 🔹 Halaman utama (Frontend)
// ===============================
Route::get('/', function () {
    return view('frontpage.landingpage');
});

// 🔹 Produk dari database (frontend)
Route::get('/produk', [ProductController::class, 'showFrontend'])->name('produk.front');

// 🔹 Halaman statis frontend
Route::get('/promo', function () { return view('pages.promo'); });
Route::get('/tentang', function () { return view('pages.tentang'); });
Route::get('/kontak', function () { return view('pages.kontak'); });


// ===============================
// 🔹 Halaman Admin
// ===============================
Route::prefix('admin')->group(function () {
   
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Produk Admin
    Route::get('/produk', [ProductController::class, 'index'])->name('admin.produk.index');
    Route::post('/produk', [ProductController::class, 'store'])->name('admin.produk.store');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('admin.produk.destroy');

    // Promo Admin
    Route::get('/promo', [PromoController::class, 'index'])->name('admin.promo.index');
    Route::post('/promo', [PromoController::class, 'store'])->name('admin.promo.store');
    Route::delete('/promo/{id}', [PromoController::class, 'destroy'])->name('admin.promo.destroy');

    // User Admin
    Route::get('/user', [UserController::class, 'index'])->name('admin.user.index');
    Route::post('/user', [UserController::class, 'store'])->name('admin.user.store');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('admin.user.destroy');
    Route::patch('/user/{id}/role', [UserController::class, 'updateRole'])->name('admin.user.updateRole');

    // Transaksi Admin
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('admin.transaksi.index');
    Route::get('/rekap', [TransactionController::class, 'rekap'])->name('admin.transaksi.rekap');
    Route::post('/transaksi/{id}/status', [TransactionController::class, 'updateStatus'])->name('admin.transaksi.updateStatus');
    Route::post('/transaksi/{id}/update-status', [TransactionController::class, 'updateStatus'])->name('admin.transaksi.updateStatus');
});


// ===============================
// 🔹 Frontend Register & Login
// ===============================
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});


// ===============================
// 🔹 Dashboard & Profile (Auth)
// ===============================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ Transaksi User (Frontend)
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transaksi.store');
});

require __DIR__.'/auth.php';
