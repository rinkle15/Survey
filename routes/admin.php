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

        Route::resource('vehicle-types', VehicleTypeController::class);
        Route::get('vehicle-types/list', [VehicleTypeController::class, 'show'])->name('vehicle-types.list');
    });
});
