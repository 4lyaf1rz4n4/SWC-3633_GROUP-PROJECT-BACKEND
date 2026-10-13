<<<<<<< HEAD

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ApiAuthController;

// PUBLIC API LOGIN
Route::post('/login', [ApiAuthController::class, 'login'])
    ->name('api.login');

// AUTHENTICATED API LOGOUT
Route::post('/logout', [ApiAuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('api.logout');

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
=======
<?php

use Illuminate\Support\Facades\Route;

// Routes will be added here
>>>>>>> origin/main
