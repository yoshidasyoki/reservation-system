<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterContoller;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/hello', function () {
    return view('hello');
});

// トップページ
Route::get('/', [HomeController::class, 'index'])->name('home');

// ユーザの新規登録
Route::get('/register', [RegisterContoller::class, 'index'])->name('register');
Route::post('/register', [RegisterContoller::class, 'store'])->name('register.store');

// ログイン
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'auth'])->name('login.auth');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
