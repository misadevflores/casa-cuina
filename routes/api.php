<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomLinkController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\EventServiceController;
use App\Http\Controllers\Api\EventChecklistController;
use App\Http\Controllers\Api\BuffetServiceController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('custom-links', [CustomLinkController::class, 'index']);
Route::get('custom-links/{id}', [CustomLinkController::class, 'show']);

// La URL será: http://tu-dominio.test/api/bookings
Route::post('/bookings', [BookingController::class, 'store']);

Route::get('event-services', [EventServiceController::class, 'index']);
Route::get('event-services/{id}', [EventServiceController::class, 'show']);

Route::get('event-checklists', [EventChecklistController::class, 'index']);
Route::get('event-checklists/{id}', [EventChecklistController::class, 'show']);

Route::get('buffet-services', [BuffetServiceController::class, 'index']);
Route::get('buffet-services/{id}', [BuffetServiceController::class, 'show']);
