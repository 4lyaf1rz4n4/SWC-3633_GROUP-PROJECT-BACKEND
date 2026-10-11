<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\QrController;
use Illuminate\Support\Facades\Route;

// Read routes — general limiter
Route::middleware('throttle:api')->group(function () {
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/qr/{reference}', [QrController::class, 'generateQrUrl']);
    Route::get('/events/qr-image/{reference}', [QrController::class, 'generateQrImage']);
    Route::get('/events/{id}', [EventController::class, 'show']);
});

// Write routes — stricter limiter
Route::middleware('throttle:writes')->group(function () {
    Route::post('/events', [EventController::class, 'store']);
    Route::put('/events/{id}', [EventController::class, 'update']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);
});