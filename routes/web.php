<?php

use App\Http\Middleware\Admin\AdminHomeMiddleware;
use App\Http\Middleware\AdminPageMiddleware;

use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;

use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Middleware\Admin\AdminReservationMiddleware;
use App\Http\Middleware\Admin\MaintenanceMiddleware;
use App\Http\Middleware\Admin\SettingMiddleware;
use App\Http\Middleware\UserPageMiddleware;
use Illuminate\Support\Facades\Route;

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
Route::get('/login/password/reset', [LoginController::class, 'reset'])->name('login.reset')
    ->middleware('guest');
Route::patch('/login/password/regenerate', [LoginController::class, 'regenerate'])
    ->name('login.regenerate')
    ->middleware('guest');

// ---- 一般ユーザ操作 ----
// ユーザの新規登録操作
Route::resource('user', UserController::class)->only(['create', 'store'])
    ->middleware('guest');

Route::middleware(UserPageMiddleware::class)->group(function () {
    // ユーザの編集処理
    Route::resource('user', UserController::class)->only(['show', 'edit', 'update'])
        ->middleware('auth');

    // 予約操作
    Route::get('/reservation/fetch', [ReservationController::class, 'fetchReservations']);
    Route::resource('reservation', ReservationController::class)->middleware('auth');
});

// ---- 管理者ユーザ操作 ----
Route::middleware(AdminPageMiddleware::class)->group(function () {
    // トップページ
    Route::get('/admin', [AdminHomeController::class, 'index'])->name('admin.home')
        ->middleware(AdminHomeMiddleware::class);

    // 予約管理
    Route::resource('admin/reservation', AdminReservationController::class)->names('admin.reservation')
        ->middleware(AdminReservationMiddleware::class);

    // メンテナンス管理
    Route::middleware(MaintenanceMiddleware::class)->group(function () {
        Route::get('/admin/maintenance/checklist', [MaintenanceController::class, 'checklist'])->name('admin.maintenance.checklist');
        Route::post('/admin/maintenance/checklist/store', [MaintenanceController::class, 'storeFromChecklist'])->name('admin.maintenance.checklist.store');
        Route::resource('admin/maintenance', MaintenanceController::class)->names('admin.maintenance');
    });

    // ユーザ管理
    Route::post('/admin/user/{user}/reset', [AdminUserController::class, 'reset'])->name('admin.user.reset');
    Route::resource('admin/user', AdminUserController::class)->names('admin.user');

    // 設定
    Route::middleware(SettingMiddleware::class)->group(function () {
        Route::get('admin/setting', [SettingController::class, 'index'])->name('admin.setting.index');
        Route::get('admin/setting/edit', [SettingController::class, 'edit'])->name('admin.setting.edit');
        Route::post('admin/setting/{setting}', [SettingController::class, 'update'])->name('admin.setting.update');
    });
});
