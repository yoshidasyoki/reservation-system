<?php


use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Middleware\AdminMiddleware;

use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\SettingController;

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
Route::get('/login/reissue', [LoginController::class, 'reissue'])->name('login.reissue');
Route::patch('/login/reissue', [LoginController::class, 'reset'])->name('login.reissue');

// ---- 一般ユーザ操作 ----
// ユーザ関連の操作
Route::resource('user', UserController::class)->only(['create', 'store'])
    ->middleware('guest');
Route::resource('user', UserController::class)->only(['show', 'edit', 'update', 'destroy'])
    ->middleware('auth');

// 予約操作
Route::get('/reservation/fetch', [ReservationController::class, 'fetchReservations']);
Route::resource('reservation', ReservationController::class)->middleware('auth');

// ---- 管理者ユーザ操作 ----
Route::middleware(AdminMiddleware::class)->group(function() {
    // トップページ
    Route::get('/admin', [AdminHomeController::class, 'index'])->name('admin.home');

    // 予約管理
    Route::resource('admin/reservation', AdminReservationController::class)->names('admin.reservation');

    // メンテナンス管理
    Route::get('/admin/maintenance/checklist', [MaintenanceController::class, 'checklist'])->name('admin.maintenance.checklist');
    Route::post('/admin/maintenance/checklist', [MaintenanceController::class, 'storeFromChecklist'])->name('admin.maintenance.checklist.store');
    Route::resource('admin/maintenance', MaintenanceController::class)->names('admin.maintenance');

    // ユーザ管理
    Route::patch('/admin/user/{user}/reissue', [AdminUserController::class, 'reissue'])->name('admin.user.reissue');
    Route::resource('admin/user', AdminUserController::class)->names('admin.user');

    // 設定
    // Route::get('admin/setting/{setting}', [SettingController::class, 'index'])->name('admin.setting.index');
    Route::get('admin/setting', [SettingController::class, 'index'])->name('admin.setting.index');
    Route::get('admin/setting/edit', [SettingController::class, 'edit'])->name('admin.setting.edit');
    Route::put('admin/setting/{setting}', [SettingController::class, 'update'])->name('admin.setting.update');
});
