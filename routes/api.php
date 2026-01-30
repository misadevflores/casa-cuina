<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomLinkController;
use App\Http\Controllers\Api\BookingController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('custom-links', [CustomLinkController::class, 'index']);
Route::get('custom-links/{id}', [CustomLinkController::class, 'show']);

// La URL será: http://tu-dominio.test/api/bookings
Route::post('/bookings', [BookingController::class, 'store']);
