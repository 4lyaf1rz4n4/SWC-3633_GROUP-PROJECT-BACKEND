<?php

use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

// Venue routes — Member 3
Route::get('/venues', [VenueController::class, 'index']);
Route::get('/venues/{id}', [VenueController::class, 'show']);
Route::post('/venues', [VenueController::class, 'store']);
Route::put('/venues/{id}', [VenueController::class, 'update']);
Route::delete('/venues/{id}', [VenueController::class, 'destroy']);