<?php

use App\Http\Controllers\FoodzyController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('menu', MenuController::class);
});

Route::get('/', [FoodzyController::class, 'index'])->name('foodzy.index');
Route::get('/orders', [FoodzyController::class, 'orders'])->name('foodzy.orders');

Route::post('/cart/add', [FoodzyController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [FoodzyController::class, 'updateCart'])->name('cart.update');
Route::get('/cart/clear', [FoodzyController::class, 'clearCart'])->name('cart.clear');
Route::post('/checkout', [FoodzyController::class, 'checkout'])->name('foodzy.checkout');

Route::get('/admin/menu', [FoodzyController::class, 'manageMenu'])->name('menu.index');
Route::post('/admin/menu', [FoodzyController::class, 'storeMenu'])->name('menu.store');
Route::post('/admin/menu/delete', [FoodzyController::class, 'destroyMenu'])->name('menu.destroy');
Route::post('/admin/orders/status', [FoodzyController::class, 'updateOrderStatus'])->name('orders.status');