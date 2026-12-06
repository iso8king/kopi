<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::get('/pesanan/{order}/struk', [OrderController::class, 'receipt'])->middleware('auth')->name('orders.receipt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman pelanggan
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{menu}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{menu}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{menu}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Halaman admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/pesanan/{order}', [AdminController::class, 'updateStatus'])->name('orders.status');
    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::patch('/menu/{menu}/tersedia', [MenuController::class, 'toggle'])->name('menu.toggle');
    Route::resource('menu', MenuController::class)->except('show');
});
