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

use App\Http\Controllers\MenuController;
use App\Http\Controllers\DetailMenuController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE - FOODZY
|--------------------------------------------------------------------------
*/

Route::get('/', [FoodzyController::class, 'index'])
    ->name('foodzy.index');

Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu.index');

Route::get('/detail-menu', [DetailMenuController::class, 'index'])
    ->name('detail-menu.index');

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/detail-blog', [BlogController::class, 'details'])
    ->name('detail-blog.index');

Route::get('/kontak', [KontakController::class, 'index'])
    ->name('kontak.index');

Route::get('/faq', [FaqController::class, 'index'])
    ->name('faq.index');

Route::get('/login', [LoginController::class, 'index'])
    ->name('login.index');

Route::get('/register', [RegisterController::class, 'index'])
    ->name('register.index');

Route::get('/keranjang', [KeranjangController::class, 'index'])
    ->name('keranjang.index');

Route::post('/keranjang/add', [FoodzyController::class, 'addToCart'])
    ->name('keranjang.add');

Route::post('/keranjang/update', [FoodzyController::class, 'updateCart'])
    ->name('keranjang.update');

Route::get('/keranjang/clear', [FoodzyController::class, 'clearCart'])
    ->name('keranjang.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [FoodzyController::class, 'checkout'])
    ->name('foodzy.checkout');

Route::get('/pesanan', function () {
    return view('landing.pesanan');
})->name('pesanan.index');


/*
|--------------------------------------------------------------------------
| ADMIN - SEGO
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])
        ->name('kategori.index');

    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])
        ->name('pelanggan.index');

    Route::get('/laporan', [AdminReportController::class, 'index'])
        ->name('laporan.index');

    Route::resource('menu', AdminMenuController::class);

    Route::get('/pembayaran', [AdminPaymentController::class, 'index'])
        ->name('pembayaran.index');

    Route::post('/logout', function () {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    })->name('logout');

});
