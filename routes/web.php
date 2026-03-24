<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;

// Route::get('/', function () {
//     return view('welcome');
// });

// トップページ
Route::get('/', [HomeController::class, 'index'])->name('home');

// ユーザ関連の操作
Route::resource('user', UserController::class)->only(['create', 'store'])
    ->middleware('guest');
Route::resource('user', UserController::class)->only(['show', 'edit', 'update'])
    ->middleware('auth');

// 予約操作
Route::get('/reservation/fetch', [ReservationController::class, 'fetchReservations']);
Route::resource('reservation', ReservationController::class)->middleware('auth');

// ログイン
Route::get('/login', [LoginController::class, 'index'])->name('login')
    ->middleware('guest');
Route::post('/login', [LoginController::class, 'auth'])->name('login.auth')
    ->middleware('guest');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
