<?php

use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\CartController as CustomerCartController;
use App\Http\Controllers\Customer\CheckoutController as CustomerCheckoutController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\MenuController as CustomerMenuController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Owner\AuthController as OwnerAuthController;
use App\Http\Controllers\Owner\CategoryController as OwnerCategoryController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\MenuController as OwnerMenuController;
use App\Http\Controllers\Owner\ReportController as OwnerReportController;
use App\Http\Controllers\Owner\TableController as OwnerTableController;
use App\Http\Controllers\Staff\AuthController as StaffAuthController;
use App\Http\Controllers\Staff\CashierOrderController as StaffCashierOrderController;
use App\Http\Controllers\Staff\OrderLookupController as StaffOrderLookupController;
use App\Http\Controllers\Staff\OrderQueueController as StaffOrderQueueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Endpoint Foto Menu (Persisten dari Database)
|--------------------------------------------------------------------------
*/
Route::get('/menu-photo/{menu}', [CustomerMenuController::class, 'photo'])->name('menu.photo');

/*
|--------------------------------------------------------------------------
| Alur Pelanggan (QRHYTM ORDER — Mobile-First & Responsive)
|--------------------------------------------------------------------------
*/
Route::middleware('table.qr')->name('customer.')->group(function () {
    // Splash, Welcome & Login OTP
    Route::get('/', [CustomerAuthController::class, 'splash'])->name('splash');
    Route::get('/welcome', [CustomerAuthController::class, 'welcome'])->name('welcome');
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login/otp', [CustomerAuthController::class, 'sendOtp'])->name('otp.send');
    Route::get('/verify-otp', [CustomerAuthController::class, 'showVerifyOtp'])->name('otp.show');
    Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/resend-otp', [CustomerAuthController::class, 'resendOtp'])->name('otp.resend');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

    // Endpoint hasil scan QR meja (dilindungi signature HMAC anti-tampering)
    Route::get('/scan/{table:table_number}', [CustomerHomeController::class, 'scan'])->name('table.scan');

    // Pelanggan langsung bisa akses Beranda, Menu, Keranjang, Checkout & Tracking tanpa login
    Route::get('/home', [CustomerHomeController::class, 'index'])->name('home');
    Route::get('/menu', [CustomerMenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/{menu}', [CustomerMenuController::class, 'show'])->name('menu.show');

    Route::get('/cart', [CustomerCartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CustomerCartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update', [CustomerCartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CustomerCartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CustomerCheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CustomerCheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/payment/{order}', [CustomerPaymentController::class, 'show'])->name('payment.show');
    Route::match(['get', 'post'], '/payment/{order}/qris', [CustomerPaymentController::class, 'proceed'])->name('payment.proceed');
    Route::post('/payment/{order}/simulate', [CustomerPaymentController::class, 'simulate'])->name('payment.simulate');
    Route::get('/order/{order}/success', [CustomerPaymentController::class, 'success'])->name('order.success');

    Route::get('/order', [CustomerOrderController::class, 'active'])->name('order.active');
    Route::get('/order/{order}/track', [CustomerOrderController::class, 'track'])->name('order.track');
    Route::get('/order/{order}/status-json', [CustomerOrderController::class, 'statusJson'])->name('order.status-json');
    Route::post('/order/{order}/reorder', [CustomerOrderController::class, 'reorder'])->name('order.reorder');

    Route::middleware('customer.auth')->group(function () {
        Route::get('/profile', [CustomerProfileController::class, 'show'])->name('profile.show');
        Route::patch('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');
    });
});

/*
|--------------------------------------------------------------------------
| Portal Owner (Kelola Menu, Kategori & Laporan Penjualan)
|--------------------------------------------------------------------------
*/
Route::prefix('owner')->name('owner.')->group(function () {
    Route::get('/login', [OwnerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [OwnerAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [OwnerAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:owner'])->group(function () {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::patch('/menu/{menu}/toggle-status', [OwnerMenuController::class, 'toggleStatus'])
            ->name('menu.toggle-status');
        Route::resource('menu', OwnerMenuController::class)->except(['show']);

        Route::resource('category', OwnerCategoryController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/report', [OwnerReportController::class, 'index'])->name('report.index');
        Route::get('/report/print', [OwnerReportController::class, 'print'])->name('report.print');
        Route::get('/report/export', [OwnerReportController::class, 'export'])->name('report.export');

        Route::get('/table', [OwnerTableController::class, 'index'])->name('table.index');
        Route::post('/table', [OwnerTableController::class, 'store'])->name('table.store');
        Route::patch('/table/{table}/toggle', [OwnerTableController::class, 'toggle'])->name('table.toggle');
        Route::get('/table/print', [OwnerTableController::class, 'print'])->name('table.print');
    });
});

/*
|--------------------------------------------------------------------------
| Portal Staf Bar (Login Karyawan + PIN 6 Digit & Antrean Pesanan Masuk)
|--------------------------------------------------------------------------
*/
Route::prefix('staff')->name('staff.')->group(function () {
    Route::get('/login', [StaffAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [StaffAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [StaffAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:staff'])->group(function () {
        Route::get('/', fn () => redirect()->route('staff.order.index'))->name('dashboard');
        Route::get('/order', [StaffOrderQueueController::class, 'index'])->name('order.index');
        Route::get('/order/poll', [StaffOrderQueueController::class, 'poll'])->name('order.poll');
        Route::get('/order/{order}', [StaffOrderQueueController::class, 'show'])->name('order.show');
        Route::patch('/order/{order}/status', [StaffOrderQueueController::class, 'updateStatus'])->name('order.update-status');

        Route::get('/pos', [StaffCashierOrderController::class, 'create'])->name('pos.create');
        Route::post('/pos', [StaffCashierOrderController::class, 'store'])->name('pos.store');
        Route::get('/pos/{order}/receipt', [StaffCashierOrderController::class, 'receipt'])->name('pos.receipt');

        Route::get('/lookup', [StaffOrderLookupController::class, 'index'])->name('lookup.index');
        Route::post('/lookup/{order}/mark-paid', [StaffOrderLookupController::class, 'markPaid'])->name('lookup.mark-paid');
        Route::patch('/lookup/{order}/cancel', [StaffOrderLookupController::class, 'cancel'])->name('lookup.cancel');
    });
});
