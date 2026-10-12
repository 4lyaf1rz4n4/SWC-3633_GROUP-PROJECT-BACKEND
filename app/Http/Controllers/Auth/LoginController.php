<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

 if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

    $request->session()->regenerate();

$user = Auth::user();

// Create an API token for the administrator.
// Keep the plaintext token in the server-side session only.
if (strtolower($user->role) === 'administrator') {
    $token = $user->createToken('aevent-admin-users');

    $request->session()->put(
        'users_api_token',
        $token->plainTextToken
    );
}

        // Redirect according to the user's existing role.
      
return match (strtolower($user->role)) {
    'administrator' => redirect('/users'),
    'organiser' => redirect('/organiser'),
    'customer' => redirect('/customer'),
    default => redirect('/login')
        ->withErrors([
            'email' => 'Your account role is not recognised.',
        ]),
};

    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
