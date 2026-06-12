<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{productId}', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
});

Route::get('/pembayaran/{order}/bayar', [PaymentController::class, 'pay'])->name('payment.pay');
Route::post('/pembayaran/{order}/simulasi', [PaymentController::class, 'simulatePay'])->name('payment.simulate');
Route::match(['get', 'post'], '/pembayaran/{order}/sync', [PaymentController::class, 'sync'])->name('payment.sync');
Route::get('/pembayaran/{order}/transfer', [PaymentController::class, 'bank'])->name('payment.bank');
Route::get('/pembayaran/{order}/sukses', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/pembayaran/{order}/pending', [PaymentController::class, 'pending'])->name('payment.pending');
Route::get('/pembayaran/{order}/gagal', [PaymentController::class, 'failed'])->name('payment.failed');

Route::post('/pembayaran/midtrans/notification', [PaymentController::class, 'notification'])->name('payment.notification');
Route::get('/pembayaran/midtrans/finish', [PaymentController::class, 'finish'])->name('payment.finish');
Route::get('/pembayaran/midtrans/unfinish', [PaymentController::class, 'unfinish'])->name('payment.unfinish');
Route::get('/pembayaran/midtrans/error', [PaymentController::class, 'error'])->name('payment.error');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'register']);

    Route::get('/masuk', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/masuk', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.submit');
});

Route::redirect('/login', '/masuk');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/confirm', [AdminOrderController::class, 'confirmPaid'])->name('orders.confirm');
});
