<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PointsController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Ciptaloka Mobile Prototype Routes (Figma Section 102:2)
|--------------------------------------------------------------------------
*/

// 01 • Jelajah & Pilih Produk
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ProductController::class, 'index'])->name('catalog');
Route::get('/produk/{slug?}', [ProductController::class, 'show'])->name('products.show');

// 02 • Personalisasi & Studio Desain
Route::get('/api/studio/assets', [StudioController::class, 'assetsJson'])->name('studio.assets.json');
Route::get('/studio/pratinjau/simpan', [StudioController::class, 'preview'])->name('studio.preview');
Route::post('/studio/simpan', [StudioController::class, 'save'])->name('studio.save');
Route::get('/studio/{product?}', [StudioController::class, 'index'])->name('studio');

// 03 • Keranjang & Checkout Flow
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::patch('/keranjang/item/{cartItem}', [CartController::class, 'updateQty'])->name('cart.item.update');
Route::delete('/keranjang/item/{cartItem}', [CartController::class, 'destroyItem'])->name('cart.item.destroy');
Route::get('/keranjang/kosong', [CartController::class, 'empty'])->name('cart.empty');
Route::get('/checkout/alamat', [CheckoutController::class, 'address'])->name('checkout.address');
Route::get('/checkout/pengiriman', [CheckoutController::class, 'shipping'])->name('checkout.shipping');
Route::get('/checkout/pembayaran', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/checkout/ringkasan', [CheckoutController::class, 'summary'])->name('checkout.summary');
Route::post('/checkout/proses', [CheckoutController::class, 'placeOrder'])->name('checkout.place');

// 04 • Hasil Pembayaran & Pelacakan Order
Route::get('/pembayaran/menunggu', [PaymentController::class, 'pending'])->name('payment.pending');
Route::get('/pembayaran/berhasil', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/pembayaran/gagal', [PaymentController::class, 'failed'])->name('payment.failed');
Route::get('/konfirmasi-pembayaran', [PaymentController::class, 'confirm'])->name('payment.confirm');
Route::get('/cek-pesanan', [OrderController::class, 'check'])->name('order.check');
Route::get('/pesanan/{id?}/lacak', [OrderController::class, 'tracking'])->name('order.tracking');

// 05 • Akun, Loyalitas & Notifikasi
Route::get('/akun', [AccountController::class, 'dashboard'])->name('account.dashboard');
Route::get('/akun/pesanan', [AccountController::class, 'orders'])->name('account.orders');
Route::get('/notifikasi', [AccountController::class, 'notifications'])->name('notifications');
Route::get('/poin', [PointsController::class, 'index'])->name('points.info');

// 06 • Layanan Pelanggan & Komplain Retur
Route::get('/komplain', [SupportController::class, 'complaint'])->name('support.complaint');
Route::get('/komplain/ajukan', [SupportController::class, 'createComplaint'])->name('support.complaint.create');
Route::get('/komplain/status/{ticket?}', [SupportController::class, 'returnStatus'])->name('support.return.status');
Route::get('/hubungi-kami', [SupportController::class, 'contact'])->name('support.contact');

// 07 • Autentikasi Kreator & Pelanggan
Route::get('/masuk', [AuthController::class, 'login'])->name('auth.login');
Route::get('/daftar-kreator', [AuthController::class, 'register'])->name('auth.register');


// ============================================================
// Admin Routes
// ============================================================
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SupportController as AdminSupportController;
use App\Http\Controllers\Admin\StudioAssetController as AdminStudioAssetController;
use App\Http\Controllers\Admin\DeviceModelController as AdminDeviceModelController;
use App\Http\Controllers\Admin\ProductStudioConfigController as AdminProductStudioConfigController;

// Admin Auth (public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login',  [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('logout',[AdminAuthController::class, 'logout'])->name('logout');
});

// Admin Protected
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products & Studio Configuration
    Route::resource('products', AdminProductController::class);
    Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggleActive'])->name('products.toggle');
    Route::get('products/{product}/studio-config', [AdminProductStudioConfigController::class, 'edit'])->name('products.studio-config.edit');
    Route::put('products/{product}/studio-config', [AdminProductStudioConfigController::class, 'update'])->name('products.studio-config.update');
    Route::post('products/{product}/print-sides', [AdminProductStudioConfigController::class, 'storePrintSide'])->name('products.print-sides.store');
    Route::patch('products/{product}/print-sides/{printSide}/toggle', [AdminProductStudioConfigController::class, 'togglePrintSide'])->name('products.print-sides.toggle');
    Route::post('products/{product}/variants', [AdminProductStudioConfigController::class, 'storeVariant'])->name('products.variants.store');
    Route::delete('products/{product}/variants/{variant}', [AdminProductStudioConfigController::class, 'destroyVariant'])->name('products.variants.destroy');

    // Device Models (Casing HP)
    Route::get('device-models', [AdminDeviceModelController::class, 'index'])->name('device-models.index');
    Route::post('device-models', [AdminDeviceModelController::class, 'store'])->name('device-models.store');
    Route::patch('device-models/{deviceModel}/toggle', [AdminDeviceModelController::class, 'toggle'])->name('device-models.toggle');
    Route::delete('device-models/{deviceModel}', [AdminDeviceModelController::class, 'destroy'])->name('device-models.destroy');

    // Studio Assets & Categories (Clipart / Template)
    Route::get('studio-assets', [AdminStudioAssetController::class, 'index'])->name('studio-assets.index');
    Route::post('studio-assets', [AdminStudioAssetController::class, 'store'])->name('studio-assets.store');
    Route::put('studio-assets/{studioAsset}', [AdminStudioAssetController::class, 'update'])->name('studio-assets.update');
    Route::patch('studio-assets/{studioAsset}/toggle', [AdminStudioAssetController::class, 'toggle'])->name('studio-assets.toggle');
    Route::delete('studio-assets/{studioAsset}', [AdminStudioAssetController::class, 'destroy'])->name('studio-assets.destroy');
    Route::post('studio-asset-categories', [AdminStudioAssetController::class, 'storeCategory'])->name('studio-asset-categories.store');
    Route::delete('studio-asset-categories/{category}', [AdminStudioAssetController::class, 'destroyCategory'])->name('studio-asset-categories.destroy');

    // Categories
    Route::resource('categories', AdminCategoryController::class);

    // Orders & Design Production Download
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/items/{orderItem}/download/{type}', [AdminOrderController::class, 'downloadDesignFile'])->name('orders.design.download');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Users
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::middleware('super_admin')->group(function () {
        Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::patch('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });

    // Support
    Route::get('support', [AdminSupportController::class, 'index'])->name('support.index');
    Route::get('support/{supportTicket}', [AdminSupportController::class, 'show'])->name('support.show');
    Route::patch('support/{supportTicket}/status', [AdminSupportController::class, 'updateStatus'])->name('support.updateStatus');
});
