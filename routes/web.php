<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PartnerGarageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC ROUTES =====
Route::get('/', [ProductController::class, 'index'])->name('shop');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('shop.show');

// ===== AUTH ROUTES =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== CUSTOMER ROUTES (must login) =====
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Orders
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/proof', [OrderController::class, 'uploadProof'])->name('orders.proof');

    // Bookings — lihat history booking & booking baru (redirect WA)
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Products
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

    // Categories
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Owner Verifications — pindah dari owner ke admin
    Route::get('/verifications', [AdminController::class, 'verifications'])->name('verifications');
    Route::put('/verifications/{verification}/verify', [AdminController::class, 'verifyOwner'])->name('verifications.verify');
    Route::put('/verifications/{verification}/reject', [AdminController::class, 'rejectOwner'])->name('verifications.reject');

    // Orders — admin kelola status, pembayaran & pengiriman
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::put('/orders/{order}/payment', [AdminController::class, 'updatePaymentStatus'])->name('orders.update-payment');
    Route::put('/orders/{order}/shipping', [AdminController::class, 'updateShipping'])->name('orders.update-shipping');

    // Reports — admin generate & send laporan
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::post('/laporan/send', [AdminController::class, 'sendReport'])->name('laporan.send');

    // Bookings — admin cek list booking (read-only, karena proses di WA)
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');

    // Partner Garages
    Route::get('/bengkel', [PartnerGarageController::class, 'index'])->name('bengkel.index');
    Route::post('/bengkel', [PartnerGarageController::class, 'store'])->name('bengkel.store');
    Route::get('/bengkel/{bengkel}/edit', [PartnerGarageController::class, 'edit'])->name('bengkel.edit');
    Route::put('/bengkel/{bengkel}', [PartnerGarageController::class, 'update'])->name('bengkel.update');
    Route::delete('/bengkel/{bengkel}', [PartnerGarageController::class, 'destroy'])->name('bengkel.destroy');
});

// ===== OWNER ROUTES =====
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/revenue', [OwnerController::class, 'revenue'])->name('revenue');
    Route::get('/laporan', [OwnerController::class, 'laporan'])->name('laporan');
});
