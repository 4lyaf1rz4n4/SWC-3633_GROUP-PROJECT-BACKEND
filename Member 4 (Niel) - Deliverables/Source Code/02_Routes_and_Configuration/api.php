
<?php

use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\PublicHolidayController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::get('/public-holidays', [PublicHolidayController::class, 'index']);

Route::middleware('auth:sanctum')->post(
    '/logout',
    [AuthController::class, 'logout']
);

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'Event Ticketing API is working!'
    ]);
});

Route::middleware('throttle:booking')->group(function () {
    Route::get('/bookings/my', [BookingController::class, 'my'])
    ->middleware('auth:sanctum');
    Route::middleware('auth:sanctum')->get(
    '/bookings',
    [BookingController::class, 'index']);
    Route::middleware('auth:sanctum')->group(function () {
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::put('/bookings/{id}', [BookingController::class, 'update']);});
    Route::middleware('auth:sanctum')->post(
    '/bookings',
    [BookingController::class, 'store']);
    Route::middleware('auth:sanctum')->delete(
    '/bookings/{id}',
    [BookingController::class, 'destroy']);
}); 
