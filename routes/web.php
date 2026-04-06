<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;

use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\AdminUserController;

// Route::get('/', function () {
//     return view('welcome');
// });

// トップページ
Route::get('/', [HomeController::class, 'index'])->name('home');

// ログイン
Route::get('/login', [LoginController::class, 'index'])->name('login')
->middleware('guest');
Route::post('/login', [LoginController::class, 'auth'])->name('login.auth')
->middleware('guest');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login/reissue', [LoginController::class, 'reissue'])->name('login.reissue');
Route::patch('/login/reissue', [LoginController::class, 'reset'])->name('login.reissue');

// ---- 一般ユーザ操作 ----
// ユーザ関連の操作
Route::resource('user', UserController::class)->only(['create', 'store'])
    ->middleware('guest');
Route::resource('user', UserController::class)->only(['show', 'edit', 'update'])
    ->middleware('auth');

// 予約操作
Route::get('/reservation/fetch', [ReservationController::class, 'fetchReservations']);
Route::resource('reservation', ReservationController::class)->middleware('auth');

// ---- 管理者ユーザ操作 ----
Route::get('/admin', [AdminHomeController::class, 'index'])->name('admin.home');
Route::resource('admin/reservation', AdminReservationController::class)->names('admin.reservation');

Route::get('/admin/maintenance/checklist', [MaintenanceController::class, 'checklist'])->name('admin.maintenance.checklist');
Route::post('/admin/maintenance/checklist', [MaintenanceController::class, 'storeFromChecklist'])->name('admin.maintenance.checklist.store');
Route::resource('admin/maintenance', MaintenanceController::class)->names('admin.maintenance');

Route::patch('/admin/user/{user}/reissue/regenerate', [AdminUserController::class, 'regenerate'])->name('admin.user.regenerate');
Route::resource('admin/user', AdminUserController::class)->names('admin.user');
