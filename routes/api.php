<?php

use App\Http\Controllers\Api\CommonController;
use App\Http\Controllers\Api\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::group(['prefix' => 'v1', 'namespace' => 'Api', 'as' => 'api.'], function () {
    // Login
    Route::post('/login', [LoginController::class, 'login']);

    Route::group(['middleware' => ['auth:api']], function () {
        Route::get('logout', [LoginController::class, 'logout']);

        Route::get('dashboard', [CommonController::class, 'dashboard']);
        Route::post('update-count', [CommonController::class, 'updateCount']);
    });
});
