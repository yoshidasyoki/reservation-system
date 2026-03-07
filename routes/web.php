<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });

// トップページ
Route::get('/', [HomeController::class, 'index'])->name('home');

// ユーザの新規登録
// Route::get('/register', [UserContoller::class, 'index'])->name('register');
// Route::post('/register', [UserContoller::class, 'store'])->name('register.store');

Route::resource('user', UserController::class);

// ログイン
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'auth'])->name('login.auth');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
