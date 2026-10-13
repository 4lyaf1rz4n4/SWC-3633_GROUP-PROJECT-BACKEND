<<<<<<< HEAD

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminVenueController;
use App\Http\Controllers\AdminEventManagementController;
use App\Http\Controllers\AdminBookingsController;
use App\Http\Controllers\OrganiserManageEventsController;
use App\Http\Controllers\OrganiserDashboardController;
use App\Http\Controllers\OrganiserVenuePageController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminUsersApiController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
=======
<?php

use Illuminate\Support\Facades\Route;
>>>>>>> origin/main

Route::get('/', function () {
    return view('welcome');
});
<<<<<<< HEAD

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login.form');

Route::post('/login', [
    LoginController::class,
    'login'
])->name('login');

Route::post('/logout', [
    LoginController::class,
    'logout'
])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
| Only users with role = administrator can access these routes.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:administrator'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ADMIN EVENT MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/events', [
            AdminEventManagementController::class,
            'index'
        ])->name('admin.events');

        Route::post('/admin/events/{type}', [
            AdminEventManagementController::class,
            'store'
        ])
        ->where('type', 'events|venues|tickets')
        ->name('admin.events.store');

        Route::put('/admin/events/{type}/{id}', [
            AdminEventManagementController::class,
            'update'
        ])
        ->where('type', 'events|venues|tickets')
        ->name('admin.events.update');

        Route::delete('/admin/events/{type}/{id}', [
            AdminEventManagementController::class,
            'destroy'
        ])
        ->where('type', 'events|venues|tickets')
        ->name('admin.events.destroy');

        /*
        |--------------------------------------------------------------------------
        | ADMIN VENUE MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/venues', [
            AdminVenueController::class,
            'index'
        ])->name('admin.venues');

        Route::post('/admin/venues', [
            AdminVenueController::class,
            'store'
        ])->name('admin.venues.store');

        Route::put('/admin/venues/{id}', [
            AdminVenueController::class,
            'update'
        ])->name('admin.venues.update');

        Route::delete('/admin/venues/{id}', [
            AdminVenueController::class,
            'destroy'
        ])->name('admin.venues.destroy');

        /*
        |--------------------------------------------------------------------------
        | AEVENT USERS MANAGEMENT - CRUD
        |--------------------------------------------------------------------------
        */


    

       // READ + SEARCH THROUGH REST API
Route::get('/users', [
    AdminUsersApiController::class,
    'index'
])->name('users.index');

      
        // SHOW CREATE FORM
        Route::get('/users/create', function () {

            return view('admin.users-create');

        })->name('users.create');

        // CREATE + SAVE TO DATABASE
        Route::post('/users', function (Request $request) {

            $validated = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email'),
                ],

                'role' => [
                    'required',
                    Rule::in([
                        'administrator',
                        'organiser',
                        'customer'
                    ]),
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8'
                ],
            ]);

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make(
                    $validated['password']
                ),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('users')->insert($data);

            return redirect()
                ->route('users.index')
                ->with(
                    'success',
                    'User created successfully.'
                );

        })->name('users.store');

        // SHOW EDIT FORM
        Route::get('/users/{id}/edit', function ($id) {

            $user = DB::table('users')
                ->where('id', $id)
                ->first();

            abort_if(!$user, 404);

            return view(
                'admin.users-edit',
                compact('user')
            );

        })
        ->whereNumber('id')
        ->name('users.edit');

        // UPDATE USER
        Route::put('/users/{id}', function (
            Request $request,
            $id
        ) {

            $user = DB::table('users')
                ->where('id', $id)
                ->first();

            abort_if(!$user, 404);

            $validated = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')
                        ->ignore($id, 'id'),
                ],

                'role' => [
                    'required',
                    Rule::in([
                        'administrator',
                        'organiser',
                        'customer'
                    ]),
                ],

                'password' => [
                    'nullable',
                    'string',
                    'min:8'
                ],
            ]);

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (Schema::hasColumn('users', 'role')) {
                $data['role'] = $validated['role'];
            }

            if (
                !empty($validated['password']) &&
                Schema::hasColumn('users', 'password')
            ) {
                $data['password'] = Hash::make(
                    $validated['password']
                );
            }

            if (Schema::hasColumn('users', 'updated_at')) {
                $data['updated_at'] = now();
            }

            DB::table('users')
                ->where('id', $id)
                ->update($data);

            return redirect()
                ->route('users.index')
                ->with(
                    'success',
                    'User updated successfully.'
                );

        })
        ->whereNumber('id')
        ->name('users.update');

        // DELETE USER
        Route::delete('/users/{id}', function ($id) {

            $user = DB::table('users')
                ->where('id', $id)
                ->first();

            abort_if(!$user, 404);

            DB::table('users')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('users.index')
                ->with(
                    'success',
                    'User deleted successfully.'
                );

        })
        ->whereNumber('id')
        ->name('users.destroy');

        /*
        |--------------------------------------------------------------------------
        | ADMIN BOOKINGS MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/admin/bookings', [
            AdminBookingsController::class,
            'index'
        ])->name('admin.bookings');

        Route::put('/bookings/{id}/status', [
            AdminBookingsController::class,
            'updateStatus'
        ])
        ->whereNumber('id')
        ->name('admin.bookings.status');

        Route::delete('/bookings/{id}', [
            AdminBookingsController::class,
            'destroy'
        ])
        ->whereNumber('id')
        ->name('admin.bookings.destroy');

    });

/*
|--------------------------------------------------------------------------
| ORGANISER ROUTES
|--------------------------------------------------------------------------
| Only users with role = organiser can access these routes.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:organiser'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ORGANISER DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/organiser', [
            OrganiserDashboardController::class,
            'index'
        ])->name('organiser.dashboard');

        /*
        |--------------------------------------------------------------------------
        | ORGANISER EVENTS PAGE
        |--------------------------------------------------------------------------
        */

        Route::view(
            '/organiser/events',
            'organiser.events'
        );

        /*
        |--------------------------------------------------------------------------
        | ORGANISER VENUES PAGE
        |--------------------------------------------------------------------------
        */

        Route::get('/organiser/venues', [
            OrganiserVenuePageController::class,
            'index'
        ])->name('organiser.venues');

        /*
        |--------------------------------------------------------------------------
        | ORGANISER BOOKINGS PAGE
        |--------------------------------------------------------------------------
        */

        Route::view(
            '/organiser/bookings',
            'organiser.bookings'
        );

        /*
        |--------------------------------------------------------------------------
        | ORGANISER PROFILE
        |--------------------------------------------------------------------------
        */

        Route::view(
            '/organiser/profile',
            'organiser.profile'
        );

    });

/*
|--------------------------------------------------------------------------
| ORGANISER - MANAGE EVENTS CRUD
|--------------------------------------------------------------------------
| Protected by organiser role.
|--------------------------------------------------------------------------
*/

    Route::get('/organiser/manage-events', [
        OrganiserManageEventsController::class,
        'index'
    ])->name('organiser.manage-events.index');

  Route::post('/organiser/manage-events', [
        OrganiserManageEventsController::class,
        'store'
    ])->name('organiser.manage-events.store');

    Route::put('/organiser/manage-events/{id}', [
        OrganiserManageEventsController::class,
        'update'
    ])->name('organiser.manage-events.update');

    Route::delete('/organiser/manage-events/{id}', [
        OrganiserManageEventsController::class,
        'destroy'
    ])->name('organiser.manage-events.destroy');

/*
        |--------------------------------------------------------------------------
        | ROUTE VIEW, EDIT & UPDATE MELALUI DASHBOARD CONTROLLER
        |--------------------------------------------------------------------------
        */
        Route::get('/organiser/events/{id}/view', [
            OrganiserDashboardController::class, 
            'showEvent'
        ])->name('organiser.events.view');

        Route::get('/organiser/events/{id}/edit', [
            OrganiserDashboardController::class, 
            'editEvent'
        ])->name('organiser.events.edit');

        Route::put('/organiser/events/{id}', [
            OrganiserDashboardController::class, 
            'updateEvent'
        ])->name('organiser.events.update');

Route::get('/organiser/events/{id}/json', function ($id) {
    $event = \App\Models\Event::with('venue')->findOrFail($id);
    return response()->json($event);
});

Route::get('/organiser/events/{id}/json', function ($id) {
    $event = \App\Models\Event::with('venue')->findOrFail($id);
    $venues = \App\Models\Venue::all();
    
    return response()->json([
        'event' => $event,
        'venues' => $venues
    ]);
});

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES
|--------------------------------------------------------------------------
| Only users with role = customer can access these routes.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/customer', [
            CustomerDashboardController::class,
            'index'
        ])->name('customer.dashboard');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER PAGES
        |--------------------------------------------------------------------------
        */

        Route::get('/customer/bookings', [
            CustomerDashboardController::class,
            'index'
        ])->name('customer.bookings.page');

        Route::get('/events', [
            CustomerDashboardController::class,
            'index'
        ])->name('customer.events');

        Route::get('/bookings', [
            CustomerDashboardController::class,
            'index'
        ])->name('customer.bookings');

        Route::get('/venues', [
            CustomerDashboardController::class,
            'index'
        ])->name('customer.venues');

        Route::get('/saved-events', [
            CustomerDashboardController::class,
            'index'
        ])->name('customer.saved');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER BOOKING ACTIONS
        |--------------------------------------------------------------------------
        */

        Route::post('/bookings', [
            BookingController::class,
            'store'
        ])->name('customer.bookings.store');

        Route::post('/bookings/{booking}/cancel', [
            BookingController::class,
            'cancel'
        ])->name('customer.bookings.cancel');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER PAYMENT
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/bookings/{booking}/payment',
            [
                PaymentController::class,
                'show'
            ]
        )
        ->whereNumber('booking')
        ->name('customer.payment');

        Route::post(
            '/bookings/{booking}/payment',
            [
                PaymentController::class,
                'process'
            ]
        )
        ->whereNumber('booking')
        ->name('customer.payment.process');

        Route::get(
            '/bookings/{booking}/receipt',
            [
                PaymentController::class,
                'receipt'
            ]
        )
        ->whereNumber('booking')
        ->name('customer.payment.receipt');

    });
=======
>>>>>>> origin/main
