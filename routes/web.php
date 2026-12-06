<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/favorite', [ProductController::class, 'favorites'])->name('favorites.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

// Halaman Login
Route::resource('login', UserController::class)->only(['index', 'create', 'store']);

Route::post('/login/authenticate', [UserController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:manage-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('users', AdminUserController::class)->except(['show']);
    });

Route::middleware(['auth', 'can:manage-products'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('products', AdminProductController::class)->except(['show']);
    });
