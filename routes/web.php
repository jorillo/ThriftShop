<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () { return view('welcome'); })->name('landing');

// Auth
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');

// Buyer
Route::get('/shop', function () { return view('buyer.home'); })->name('buyer.home');
Route::get('/product', function () { return view('buyer.product'); })->name('buyer.product');
Route::get('/cart', function () { return view('buyer.cart'); })->name('buyer.cart');
Route::get('/checkout', function () { return view('buyer.checkout'); })->name('buyer.checkout');
Route::get('/success', function () { return view('buyer.success'); })->name('buyer.success');
Route::get('/tracking', function () { return view('buyer.tracking'); })->name('buyer.tracking');
Route::get('/profile', function () { return view('buyer.settings'); })->name('buyer.profile');

// Seller
Route::prefix('seller')->group(function () {
    Route::get('/dashboard', function () { return view('seller.dashboard'); })->name('seller.dashboard');
    Route::get('/orders', function () { return view('seller.orders'); })->name('seller.orders');
    Route::get('/products', function () { return view('seller.products'); })->name('seller.products');
    Route::get('/messages', function () { return view('seller.messages'); })->name('seller.messages');
    Route::get('/settings', function () { return view('seller.settings'); })->name('seller.settings');
});

// Admin
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
    Route::get('/registrations', function () { return view('admin.registrations'); })->name('admin.registrations'); // Create this
    Route::get('/sellers', function () { return view('admin.sellers'); })->name('admin.sellers'); // Create this
    Route::get('/reports', function () { return view('admin.reports'); })->name('admin.reports'); // Create this
});

// Buyer Support & Info
Route::get('/support', function () { return view('buyer.support'); })->name('buyer.support');
Route::get('/faq', function () { return view('buyer.faq'); })->name('buyer.faq');
Route::get('/terms', function () { return view('buyer.terms'); })->name('buyer.terms');
Route::get('/privacy', function () { return view('buyer.privacy'); })->name('buyer.privacy');

// Admin Orders
Route::get('/admin/orders', function () { return view('admin.orders'); })->name('admin.orders');

// Auth
Route::get('/forgot-password', function () { return view('auth.forgot-password'); })->name('password.request');