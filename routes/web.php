<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\BuyerController; 
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\SellerSettingsController;
use App\Http\Controllers\SellerMessageController;

// --- Landing Page ---
Route::get('/', function () { return view('welcome'); })->name('landing');

// --- Authentication Routes ---
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', function () { return view('auth.register'); })->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', function () { return view('auth.forgot-password'); })->name('password.request');


// --- Buyer Routes (Public) ---
Route::get('/shop', [BuyerController::class, 'index'])->name('buyer.home');
Route::get('/product/{id}', [BuyerController::class, 'showProduct'])->name('buyer.product');
Route::get('/cart', [BuyerController::class, 'viewCart'])->name('buyer.cart');
Route::get('/add-to-cart/{id}', [BuyerController::class, 'addToCart'])->name('buyer.addToCart');
Route::get('/remove-from-cart/{id}', [BuyerController::class, 'removeFromCart'])->name('buyer.removeFromCart');

// --- Buyer Routes (Authenticated) ---
Route::middleware(['auth'])->group(function () {
    // Checkout (Single Item)
    Route::get('/checkout/{id}', [BuyerController::class, 'checkout'])->name('buyer.checkout');
    Route::post('/checkout/{id}', [BuyerController::class, 'placeOrder'])->name('buyer.placeOrder');
    
    // Checkout (Cart)
    Route::get('/checkout-cart', [BuyerController::class, 'checkoutCart'])->name('buyer.checkoutCart');
    Route::post('/place-order-cart', [BuyerController::class, 'placeOrderCart'])->name('buyer.placeOrderCart');
    
    // Success Page
    Route::get('/success', function () { return view('buyer.success'); })->name('buyer.success');

    // Profile & Tracking
    Route::get('/profile', [BuyerController::class, 'profile'])->name('buyer.profile');
    Route::put('/profile/update', [BuyerController::class, 'updateProfile'])->name('buyer.updateProfile'); // <--- ADDED THIS FIX
    Route::get('/tracking/{id}', [BuyerController::class, 'tracking'])->name('buyer.tracking');
});


// --- Seller Routes ---
Route::prefix('seller')->middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('seller.dashboard');

    // Products
    Route::get('/products', [SellerProductController::class, 'index'])->name('seller.products');
    Route::get('/products/add', [SellerProductController::class, 'create'])->name('seller.products.create');
    Route::post('/products', [SellerProductController::class, 'store'])->name('seller.products.store');
    Route::get('/products/{id}/edit', [SellerProductController::class, 'edit'])->name('seller.products.edit');
    Route::put('/products/{id}', [SellerProductController::class, 'update'])->name('seller.products.update');
    Route::delete('/products/{id}', [SellerProductController::class, 'destroy'])->name('seller.products.destroy');
    
    // Orders
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('seller.orders');
    Route::post('/orders/{id}/ship', [SellerOrderController::class, 'shipOrder'])->name('seller.orders.ship');
    Route::post('/orders/{id}/complete', [SellerOrderController::class, 'completeOrder'])->name('seller.orders.complete');
    
    // Settings & Messages
    Route::get('/settings', [SellerSettingsController::class, 'edit'])->name('seller.settings');
    Route::put('/settings', [SellerSettingsController::class, 'update'])->name('seller.settings.update');
    Route::get('/messages', [SellerMessageController::class, 'index'])->name('seller.messages');
    Route::post('/messages', [SellerMessageController::class, 'store'])->name('seller.messages.store');
});


// --- Admin Routes ---
Route::prefix('admin')->group(function () {
    // View Routes
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/registrations', [AdminController::class, 'registrations'])->name('admin.registrations');
    Route::get('/sellers', [AdminController::class, 'sellers'])->name('admin.sellers');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports'); // Fixed to use Controller

    // Action Routes
    Route::post('/seller/{id}/approve', [AdminController::class, 'approveSeller'])->name('admin.approve');
    Route::delete('/seller/{id}/reject', [AdminController::class, 'rejectSeller'])->name('admin.reject');
    Route::post('/seller/{id}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.toggle');
});