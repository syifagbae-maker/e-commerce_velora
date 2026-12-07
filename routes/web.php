
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;


// ==================================================
// HALAMAN UTAMA CUSTOMER
// ==================================================

Route::get('/', [StoreController::class, 'index'])
    ->name('home');

Route::get('/produk/{id}', [StoreController::class, 'show'])
    ->name('products.show');


// ==================================================
// LOGIN DAN REGISTRASI
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'adminLogin'])
        ->name('admin.login.process');
});


// ==================================================
// LOGOUT
// ==================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================================
// AREA CUSTOMER
// ==================================================

Route::middleware(['auth'])->group(function () {

    // KERANJANG

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/keranjang/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');


    // CHECKOUT

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');


    // NOTIFIKASI CUSTOMER

    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])
        ->name('notifications.readAll');


    // DAFTAR PESANAN CUSTOMER

    Route::get('/pesanan-saya', [CustomerOrderController::class, 'index'])
        ->name('customer.orders.index');


    // DETAIL PESANAN CUSTOMER

    Route::get('/pesanan-saya/{id}', [CustomerOrderController::class, 'show'])
        ->whereNumber('id')
        ->name('customer.orders.show');

});


// ==================================================
// AREA ADMIN
// ==================================================

Route::middleware(['auth', 'role:super_admin,admin,staff'])
    ->prefix('admin')
    ->group(function () {

        // DASHBOARD

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');


        // PRODUK

        Route::get('/products', [ProductController::class, 'index'])
            ->name('admin.products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('admin.products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('admin.products.store');


        // KATEGORI

        Route::resource('/categories', CategoryController::class)
            ->names('admin.categories')
            ->except(['show']);


        // BRAND

        Route::resource('/brands', BrandController::class)
            ->names('admin.brands')
            ->except(['show']);


        // BANNER

        Route::resource('/banners', BannerController::class)
            ->names('admin.banners')
            ->except(['show']);


        // PESANAN ADMIN

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('admin.orders.index');

        Route::get('/orders/{id}', [OrderController::class, 'show'])
            ->name('admin.orders.show');

        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('admin.orders.updateStatus');


        // PEMBAYARAN ADMIN

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('admin.payments.index');

        Route::get('/payments/{id}', [PaymentController::class, 'show'])
            ->name('admin.payments.show');

    });
