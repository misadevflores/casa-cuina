<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomLinkController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\EventServiceController;
use App\Http\Controllers\Api\EventChecklistController;
use App\Http\Controllers\Api\BuffetServiceController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\BrunchController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\WhatsAppWebhookController;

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

Route::get('events', [EventController::class, 'index']);
Route::post('events', [EventController::class, 'store']);

Route::apiResource('brunches', BrunchController::class);

Route::get('settings', [SettingController::class, 'index']);
Route::get('settings/{id}', [SettingController::class, 'show']);
// Route::post('settings', [SettingController::class, 'store']);


Route::post('/whatsapp-webhook', [WhatsAppWebhookController::class, 'handle']);
