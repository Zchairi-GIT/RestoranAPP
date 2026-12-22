<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('pelanggan.home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/order', [OrderController::class, 'index'])->name('order.index');
    Route::get('/order/api/check-new', [OrderController::class, 'checkNewOrders'])->name('order.checkNew');
    Route::get('/order/tracking', [OrderController::class, 'tracking'])->name('order.tracking');
    Route::put('/order/{order}/status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');
    Route::resource('menu', MenuController::class)->except(['show']);
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::get('/report/excel', [ReportController::class, 'exportExcel'])->name('report.excel');
    Route::get('/report/pdf', [ReportController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/review', [\App\Http\Controllers\ReviewController::class, 'index'])->name('admin.review.index');
    Route::delete('/review/{id}', [\App\Http\Controllers\ReviewController::class, 'destroy'])->name('admin.review.destroy');
    
    // Settings Route
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('admin.settings.update');

    // Notifications API
    Route::get('/api/notifications', [NotificationController::class, 'getApi'])->name('notifications.api');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

// Customer Routes
use App\Http\Controllers\CustomerController;

Route::get('/home', [CustomerController::class, 'home'])->name('pelanggan.home');
Route::get('/daftar-menu', [CustomerController::class, 'menu'])->name('pelanggan.menu');
Route::get('/ulasan-pelanggan', [CustomerController::class, 'reviews'])->name('pelanggan.reviews');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('/cart/add', [CustomerController::class, 'addCart'])->name('pelanggan.add_cart');
    Route::post('/cart/reduce', [CustomerController::class, 'reduceCart'])->name('pelanggan.reduce_cart');
    Route::post('/cart/remove', [CustomerController::class, 'removeCart'])->name('pelanggan.remove_cart');
    Route::post('/checkout/store', [CustomerController::class, 'storeOrder'])->name('pelanggan.store_order');
    Route::get('/pesanan-saya', [CustomerController::class, 'myOrders'])->name('pelanggan.orders');
    Route::put('/pesanan-saya/{id}/cancel', [CustomerController::class, 'cancelOrder'])->name('pelanggan.order.cancel');
    Route::post('/pesanan-saya/{id}/upload-bukti', [CustomerController::class, 'uploadBukti'])->name('pelanggan.order.upload_bukti');
    Route::get('/pesanan-saya/api/status', [CustomerController::class, 'apiOrderStatus'])->name('pelanggan.order.apiStatus');
    Route::put('/pesanan-saya/{id}/terima', [CustomerController::class, 'receiveOrder'])->name('pelanggan.order.receive');
    Route::post('/pesanan-saya/{id}/review', [CustomerController::class, 'storeReview'])->name('pelanggan.order.review');
    
    // Profile Routes
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('pelanggan.profile');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('pelanggan.profile.update');
});
