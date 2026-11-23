<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('tahu.index');
});

// Halaman Login
Route::resource('login', UserController::class)->only(['index', 'create', 'store']);

Route::post('/login/authenticate', [UserController::class, 'authenticate'])->name('login.authenticate');
