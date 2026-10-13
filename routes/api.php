<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\ScheduleController;

// PUBLIC API LOGIN
Route::post('/login', [ApiAuthController::class, 'login'])
    ->name('api.login');

// AUTHENTICATED API LOGOUT
Route::post('/logout', [ApiAuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('api.logout');

// ---- Member 3: Auth ----
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout']);
Route::get('/auth/me', [AuthController::class, 'me']);

// ---- Member 3: Venues (public read) ----
Route::get('/venues', [VenueController::class, 'index']);
Route::get('/venues/{id}', [VenueController::class, 'show']);

// ---- Member 3: Schedules (public read) ----
Route::get('/venues/{venueId}/schedules', [ScheduleController::class, 'index']);
Route::get('/schedules/{id}', [ScheduleController::class, 'show']);

// ---- Member 3: Venues & Schedules (admin writes) ----
Route::middleware(['auth:sanctum', 'role:administrator'])->group(function () {
    Route::post('/venues', [VenueController::class, 'store']);
    Route::put('/venues/{id}', [VenueController::class, 'update']);
    Route::delete('/venues/{id}', [VenueController::class, 'destroy']);

    Route::post('/venues/{venueId}/schedules', [ScheduleController::class, 'store']);
    Route::put('/schedules/{id}', [ScheduleController::class, 'update']);
    Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy']);
});

// USERS API - ADMINISTRATOR ONLY
Route::middleware(['auth:sanctum', 'role:administrator'])
    ->group(function () {
        Route::apiResource('users', UserController::class)
            ->names([
                'index' => 'api.users.index',
                'store' => 'api.users.store',
                'show' => 'api.users.show',
                'update' => 'api.users.update',
                'destroy' => 'api.users.destroy',
            ]);
    });