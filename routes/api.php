<?php

use App\Http\Controllers\Auth\AdminUserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use Illuminate\Http\Request;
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

Route::apiResource('admin',AdminUserController::class);
Route::apiResource('customer',RegisteredUserController::class);
Route::apiResource('hotel',HotelController::class);
Route::apiResource('room',RoomController::class);
Route::apiResource('room-type',RoomTypeController::class);
Route::apiResource('booking',BookingController::class);
Route::apiResource('payment',PaymentController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::middleware()