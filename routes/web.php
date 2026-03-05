<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterContoller;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello');
});

// ユーザの新規登録
Route::get('/register', [RegisterContoller::class, 'index']);
Route::post('/register', [RegisterContoller::class, 'store'])->name('register');

// ログイン
Route::get('/login', [LoginController::class, 'index'])->name('login');
