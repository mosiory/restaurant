<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('customer/store', [CustomerController::class, 'store']);
    Route::put('customer/{customer}/update', [CustomerController::class, 'update']);
    Route::delete('customer/{customer}/delete', [CustomerController::class, 'delete']);
});

Route::get('customer/{customer}/show', [CustomerController::class, 'show']);


Route::get('customer/{customer}/token', [CustomerController::class, 'token']);

Route::post('mojodiat/store', [\App\Http\Controllers\MojodiatController::class, 'store']);
Route::get('mojodiat/{mojodiat}/show', [\App\Http\Controllers\MojodiatController::class, 'show']);
Route::put('mojodiat/{mojodiat}/update', [\App\Http\Controllers\MojodiatController::class, 'update']);
Route::delete('mojodiat/{mojodiat}/delete', [\App\Http\Controllers\MojodiatController::class, 'delete']);



Route::post('order/store', [\App\Http\Controllers\OrderController::class, 'store']);
Route::get('order/{order}/show', [\App\Http\Controllers\OrderController::class, 'show']);
Route::put('order/{order}/update', [\App\Http\Controllers\OrderController::class, 'update']);
Route::delete('order/{order}/delete', [\App\Http\Controllers\OrderController::class, 'delete']);
