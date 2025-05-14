<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OfferController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

//offer routes
Route::post('/offer-create', [OfferController::class, 'store']);
Route::get('/offers', [OfferController::class, 'getAll']);


// Distance count
Route::post('/calculate-distance', [App\Http\Controllers\testController::class, 'calculateDistance']);