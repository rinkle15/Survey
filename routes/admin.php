<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VehicleTypeController;
use Illuminate\Support\Facades\Route;

Route::group(['as' => 'admin.'], function () {
    Route::get('login', [LoginController::class, 'index'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('customLogin');

    Route::group(['middleware' => ['auth:admin']], function () {
        Route::get('logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class);
        Route::get('users/list', [UserController::class, 'show'])->name('users.list');

        Route::get('users/{userId}/login-logs', [UserController::class, 'loginLogPage'])->name('users.loginLogPage');
        Route::get('users/{userId}/login-logs/list', [UserController::class, 'loginLogList'])->name('users.loginLogList');
        Route::delete('users/login-logs/{id}', [UserController::class, 'loginLogDelete'])->name('users.loginLogDelete');
        Route::get('users/login-logs/download-csv/{user_id}', [UserController::class, 'loginLogCSV'])->name('users.loginLogCSV');

        Route::get('users/{userId}/click-logs', [UserController::class, 'clickLogPage'])->name('users.clickLogPage');
        Route::get('users/{userId}/click-logs/list', [UserController::class, 'clickLogList'])->name('users.clickLogList');
        Route::delete('users/click-logs/{id}', [UserController::class, 'clickLogDelete'])->name('users.clickLogDelete');
        Route::get('users/click-logs/download-csv/{user_id}', [UserController::class, 'clickLogCSV'])->name('users.clickLogCSV');

        Route::resource('vehicle-types', VehicleTypeController::class);
        Route::get('vehicle-types/list', [VehicleTypeController::class, 'show'])->name('vehicle-types.list');
    });
});
