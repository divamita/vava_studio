<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;

Route::get('/', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return view('home');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');

Route::middleware('auth')->group(function () {
    // Akun dan profil customer
    Route::get('/akun-saya', [ProfileController::class, 'index'])
    ->name('account.index');

    Route::get('/akun-saya/edit', [ProfileController::class, 'edit'])
    ->name('account.edit');

    Route::put('/akun-saya/update', [ProfileController::class, 'update'])
    ->name('account.update');

    Route::put('/akun-saya/password', [ProfileController::class, 'updatePassword'])
    ->name('account.password');

    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{slug}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/keranjang/hapus/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout beberapa paket sekaligus
    Route::get('/checkout-keranjang', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/checkout-keranjang', [OrderController::class, 'store'])->name('orders.store');

    // Riwayat booking
    Route::get('/riwayat-booking', [BookingController::class, 'history'])->name('bookings.history');

    // Booking lama tetap tersedia
    Route::get('/booking/{slug}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking/{slug}', [BookingController::class, 'store'])->name('bookings.store');

    // Pembayaran booking lama
    Route::get('/payment/{id}', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payment/{id}', [PaymentController::class, 'store'])->name('payments.store');

    // Pembayaran satu order
    Route::get('/order/{id}/payment', [PaymentController::class, 'orderCheckout'])->name('payments.order.checkout');
    Route::post('/order/{id}/payment', [PaymentController::class, 'orderStore'])->name('payments.order.store');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Struk digital pelanggan
    Route::get('/struk/pesanan/{order}', [ReceiptController::class, 'order'])
    ->name('receipts.order');

    Route::get('/struk/booking/{booking}', [ReceiptController::class, 'booking'])
    ->name('receipts.booking');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{id}/verify', [AdminController::class, 'verifyPayment'])->name('bookings.verify');

    Route::post('/orders/{id}/verify', [AdminController::class, 'verifyOrderPayment'])
        ->name('orders.verify');

    Route::resource('packages', AdminPackageController::class)->except(['show']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
