<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUsersApiController extends Controller
{
    private function ensureAdministrator()
    {
        abort_unless(
            auth()->check() &&
            strtolower(auth()->user()->role) === 'administrator',
            403
        );
    }

    public function index(Request $request)
    {
        $this->ensureAdministrator();

        $query = User::query()
            ->select('id', 'name', 'email', 'role', 'created_at');

        if ($request->filled('search')) {
            $search = $request->query('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query
            ->orderByDesc('id')
            ->paginate(100)
            ->withQueryString();

        return view('admin.user-management', compact('users'));
    }

    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => ['required', 'string', 'min:8'],
            'role' => [
                'required',
                Rule::in(['administrator', 'organiser', 'customer']),
            ],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }
}
