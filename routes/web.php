<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\Http\Controllers\AdminVenueController;
use App\Http\Controllers\AdminEventManagementController;
use App\Http\Controllers\AdminBookingsController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/admin/events', [
    AdminEventManagementController::class,
    'index'
])->name('admin.events');

Route::post('/admin/events', [
    AdminEventManagementController::class,
    'store'
])->name('admin.events.store');

Route::put('/admin/events/{id}', [
    AdminEventManagementController::class,
    'update'
])->name('admin.events.update');

Route::delete('/admin/events/{id}', [
    AdminEventManagementController::class,
    'destroy'
])->name('admin.events.destroy');


Route::get('/admin/venues', [AdminVenueController::class, 'index'])
    ->name('admin.venues');

Route::post('/admin/venues', [AdminVenueController::class, 'store'])
    ->name('admin.venues.store');

Route::put('/admin/venues/{id}', [AdminVenueController::class, 'update'])
    ->name('admin.venues.update');

Route::delete('/admin/venues/{id}', [AdminVenueController::class, 'destroy'])
    ->name('admin.venues.destroy');




/*
|--------------------------------------------------------------------------
| AEvent Users Management - CRUD
|--------------------------------------------------------------------------
*/

// READ + SEARCH
Route::get('/users', function (Request $request) {
    $query = DB::table('users');

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $users = $query->orderByDesc('id')->get();

    return view('admin.user-management', compact('users'));
})->name('users.index');


// SHOW CREATE FORM
Route::get('/users/create', function () {
    return view('admin.users-create');
})->name('users.create');


 // CREATE + SAVE TO DATABASE
Route::post('/users', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email'),
        ],
        'role' => [
            'required',
            Rule::in(['administrator', 'organiser', 'customer']),
        ],
        'password' => ['required', 'string', 'min:8'],
    ]);

    $data = [
        'name' => $validated['name'],
        'email' => $validated['email'],
        'role' => $validated['role'],
        'password' => Hash::make($validated['password']),
        'created_at' => now(),
        'updated_at' => now(),
    ];

    DB::table('users')->insert($data);

    return redirect()
        ->route('users.index')
        ->with('success', 'User created successfully.');
})->name('users.store');



// SHOW EDIT FORM
Route::get('/users/{id}/edit', function ($id) {
    $user = DB::table('users')->where('id', $id)->first();

    abort_if(!$user, 404);

    return view('admin.users-edit', compact('user'));
})->whereNumber('id')->name('users.edit');


// UPDATE USER
Route::put('/users/{id}', function (Request $request, $id) {
    $user = DB::table('users')->where('id', $id)->first();

    abort_if(!$user, 404);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($id, 'id'),
        ],
        'role' => ['required', 'string', 'max:50'],
        'password' => ['nullable', 'string', 'min:8'],
    ]);

    $data = [
        'name' => $validated['name'],
        'email' => $validated['email'],
    ];

    if (Schema::hasColumn('users', 'role')) {
        $data['role'] = $validated['role'];
    }

    // Only change password if a new one was entered.
    if (
        !empty($validated['password']) &&
        Schema::hasColumn('users', 'password')
    ) {
        $data['password'] = Hash::make($validated['password']);
    }

    if (Schema::hasColumn('users', 'updated_at')) {
        $data['updated_at'] = now();
    }

    DB::table('users')->where('id', $id)->update($data);

    return redirect()
        ->route('users.index')
        ->with('success', 'User updated successfully.');
})->whereNumber('id')->name('users.update');


// DELETE USER
Route::delete('/users/{id}', function ($id) {
    $user = DB::table('users')->where('id', $id)->first();

    abort_if(!$user, 404);

    DB::table('users')->where('id', $id)->delete();

    return redirect()
        ->route('users.index')
        ->with('success', 'User deleted successfully.');
})->whereNumber('id')->name('users.destroy');


// BOOKINGS MANAGEMENT

Route::get('/bookings', [
    AdminBookingsController::class,
    'index'
])->name('admin.bookings');

Route::put('/bookings/{id}/status', [
    AdminBookingsController::class,
    'updateStatus'
])->whereNumber('id')->name('admin.bookings.status');

Route::delete('/bookings/{id}', [
    AdminBookingsController::class,
    'destroy'
])->whereNumber('id')->name('admin.bookings.destroy');


Route::view('/customer', 'customer.dashboard');

Route::view('/organiser', 'organiser.dashboard');

Route::view('/organiser/events', 'organiser.events');

Route::view('/organiser/venues', 'organiser.venues');

Route::view('/organiser/bookings', 'organiser.bookings');

Route::view('/organiser/profile', 'organiser.profile');

Route::get('/login', function () {
    return view('auth.login');
})->name('login.form');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');