<?php

use App\Http\Controllers\Api\GuideController;
use App\Http\Controllers\Api\HuntingBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

Route::prefix('v1')->group(function () {
    Route::get('/guides', [GuideController::class, 'index']);
    Route::post('/bookings', [HuntingBookingController::class, 'store']);
});

