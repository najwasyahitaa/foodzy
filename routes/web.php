<?php

use App\Http\Controllers\FoodzyController;
use App\Http\Controllers\AdminMenuController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Halaman Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    Route::get('/pesanan', fn () => view('admin.pesanan'))->name('pesanan.index');
    Route::get('/kategori', fn () => view('admin.kategori'))->name('kategori.index');
    Route::get('/pelanggan', fn () => view('admin.pelanggan'))->name('pelanggan.index');
    Route::get('/laporan', fn () => view('admin.laporan'))->name('laporan.index');
    Route::resource('menu', AdminMenuController::class);

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});


// Halaman Customer / Landing Page
Route::get('/', [FoodzyController::class, 'index'])->name('foodzy.index');
Route::get('/orders', [FoodzyController::class, 'orders'])->name('foodzy.orders');

Route::post('/cart/add', [FoodzyController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [FoodzyController::class, 'updateCart'])->name('cart.update');
Route::get('/cart/clear', [FoodzyController::class, 'clearCart'])->name('cart.clear');
Route::post('/checkout', [FoodzyController::class, 'checkout'])->name('foodzy.checkout');
