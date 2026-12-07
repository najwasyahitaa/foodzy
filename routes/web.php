<?php

use App\Http\Controllers\FoodzyController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminPaymentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Halaman Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('pesanan.index');
    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('kategori.index');
    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('pelanggan.index');
    Route::get('/laporan', [AdminReportController::class, 'index'])->name('laporan.index');
    Route::resource('menu', AdminMenuController::class);
    Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('pembayaran.index');
    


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
