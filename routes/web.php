<?php

use App\Http\Controllers\FoodzyController;
use App\Http\Controllers\AdminMenuController;
use Illuminate\Support\Facades\Route;

// Halaman Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menu', AdminMenuController::class);
});

// Halaman Customer / Landing Page
Route::get('/', [FoodzyController::class, 'index'])->name('foodzy.index');
Route::get('/orders', [FoodzyController::class, 'orders'])->name('foodzy.orders');

Route::post('/cart/add', [FoodzyController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [FoodzyController::class, 'updateCart'])->name('cart.update');
Route::get('/cart/clear', [FoodzyController::class, 'clearCart'])->name('cart.clear');
Route::post('/checkout', [FoodzyController::class, 'checkout'])->name('foodzy.checkout');
