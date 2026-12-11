<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\FoodzyController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;


Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::get('/', [FoodController::class, 'index'])->name('home');
Route::get('/menu', [FoodController::class, 'index'])->name('menu');
Route::get('/kategori/{id}', [FoodController::class, 'kategori'])->name('kategori');
Route::get('/menu/{id}', [FoodController::class, 'detail'])->name('menu.detail');
Route::get('/search', [FoodController::class, 'search'])->name('menu.search');
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'store'])->name('cart.store');
Route::post('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/ulasan', [ReviewController::class, 'store'])->name('reviews.store');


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