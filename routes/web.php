<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminPaymentController;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;


// Midtrans server-to-server notification (tidak memerlukan login)
Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])
    ->name('midtrans.notification');

// LOGIN DAN REGISTRASI
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'loginStore'])
    ->name('login.store');

Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'registerStore'])
    ->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/profil', [ProfileController::class, 'index'])
    ->name('profile.index');



// =========================
// LANDING
// =========================


Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/cek-login', function () {
    return response()->json([
        'login' => Auth::check(),
        'user' => Auth::user(),
        'session_id' => session()->getId(),
    ]);
});

Route::get('/menu', [FoodController::class, 'index'])->name('menu');

Route::get('/menu/{id}', [FoodController::class, 'show'])->name('menu.detail');

Route::get('/kategori/{category}', [FoodController::class, 'category'])->name('kategori');

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::post('/keranjang/update/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/keranjang/lanjut', [CartController::class, 'completePending'])
        ->name('cart.complete');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // RIWAYAT PESANAN
    Route::get('/pesanan', [OrderController::class, 'index'])
        ->name('orders.index');

    // DETAIL PESANAN
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])
        ->name('orders.show');

    // HALAMAN DAFTAR STATUS PESANAN
    Route::get('/status-pesanan', [OrderController::class, 'statusIndex'])
        ->name('orders.status.index');

    // STATUS DETAIL SATU PESANAN
    Route::get('/status-pesanan/{id}', [OrderController::class, 'status'])
        ->name('orders.status');
});



// =========================
// ADMIN
// =========================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Jika membuka /admin, langsung masuk dashboard
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        })->name('index');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/notifikasi', [AdminDashboardController::class, 'notifications'])
            ->name('notifications');

        Route::resource('/menu', AdminMenuController::class)->names('menu');

        Route::get('/pesanan', [AdminOrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/kategori', [AdminCategoryController::class, 'index'])
            ->name('kategori.index');

        Route::get('/pelanggan', [AdminCustomerController::class, 'index'])
            ->name('pelanggan.index');

        Route::get('/laporan', [AdminReportController::class, 'index'])
            ->name('laporan.index');

        Route::get('/pembayaran', [AdminPaymentController::class, 'index'])
            ->name('pembayaran.index');

        Route::post('/pesanan/{order}/kurir', [AdminOrderController::class, 'assignCourier'])
            ->name('pesanan.assign-courier');

        Route::post('/kurir', [AdminOrderController::class, 'storeCourier'])
            ->name('kurir.store');
    });


// =========================
// KURIR
// =========================

Route::middleware(['auth', 'role:kurir'])
    ->prefix('courier')
    ->name('courier.')
    ->group(function () {

        // Daftar pesanan yang ditugaskan kepada kurir
        Route::get('/pesanan', [CourierController::class, 'index'])
            ->name('pesanan.index');

        // Memperbarui status pengantaran
        Route::patch('/pesanan/{order}/status', [CourierController::class, 'updateStatus'])
            ->name('orders.status');
    });
