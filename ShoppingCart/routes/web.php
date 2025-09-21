<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;

// Login Routes
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login'); // Show login form
Route::post('/login', [LoginController::class, 'login'])->name('login.submit'); // Handle login submission
Route::post('/logout', function () {Auth::logout();return redirect()->route('login');})->name('logout'); // Logout user

// Registration Routes
Route::get('/register', [LoginController::class, 'showRegistrationForm'])->name('register'); // Show registration form
Route::post('/register', [LoginController::class, 'register'])->name('register.submit'); // Handle registration submission

// Product Routes
Route::get('/product', [ProductController::class, 'index'])->name('products.index'); // Product Listing Page
Route::get('/product/{id}', [ProductController::class, 'show'])->name('products.show'); // Product Detail Page

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); // View Cart
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add'); // Add to Cart
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update'); // Update Cart
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove'); // Remove from Cart

// Order Routes
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout'); // Checkout Page
Route::post('/order', [OrderController::class, 'store'])->name('order.store'); // Create Order
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // Order Listing Page

// Admin Routes
Route::get('/admin/products', [AdminController::class, 'index'])->name('admin.products.index'); // List products
Route::get('/admin/products/{id}/edit', [AdminController::class, 'edit'])->name('admin.products.edit'); // Edit product
Route::put('/admin/products/{id}', [AdminController::class, 'update'])->name('admin.products.update'); // Update product
Route::post('/admin/products', [AdminController::class, 'store'])->name('admin.products.store'); // Add product
Route::delete('/admin/products/{id}', [AdminController::class, 'destroy'])->name('admin.products.destroy'); // Delete product
Route::get('/admin/orders', [AdminController::class, 'ordersIndex'])->name('admin.orders.index'); // Admin Orders Route
Route::put('/admin/orders/{id}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update'); // Update Order Status
Route::get('/admin/products/create', [AdminController::class, 'create'])->name('admin.products.create'); // Show the form to create a new product
