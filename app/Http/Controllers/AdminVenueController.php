<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminVenueController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('venues');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('venue_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('status'), ['available', 'unavailable'], true)) {
            $query->where('status', $request->input('status'));
        }

        $venues = $query->orderByDesc('id')->get();

        $totalVenues = DB::table('venues')->count();

        $availableVenues = DB::table('venues')
            ->where('status', 'available')
            ->count();

        $unavailableVenues = DB::table('venues')
            ->where('status', 'unavailable')
            ->count();

        return view('admin.venue-management', compact(
            'venues',
            'totalVenues',
            'availableVenues',
            'unavailableVenues'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'venue_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['available', 'unavailable'])],
        ]);

        $validated['created_by'] = auth()->id()
            ?? session('user_id')
            ?? 1;

        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        DB::table('venues')->insert($validated);

        return redirect()
            ->route('admin.venues')
            ->with('success', 'Venue added successfully.');
    }

    public function update(Request $request, $id)
    {
        $venue = DB::table('venues')->where('id', $id)->first();

        abort_if(!$venue, 404, 'Venue not found.');

        $validated = $request->validate([
            'venue_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['available', 'unavailable'])],
        ]);

        $validated['updated_at'] = now();

        DB::table('venues')
            ->where('id', $id)
            ->update($validated);

        return redirect()
            ->route('admin.venues')
            ->with('success', 'Venue updated successfully.');
    }

    public function destroy($id)
    {
        $venue = DB::table('venues')->where('id', $id)->first();

        abort_if(!$venue, 404, 'Venue not found.');

        DB::table('venues')->where('id', $id)->delete();

        return redirect()
            ->route('admin.venues')
            ->with('success', 'Venue deleted successfully.');
    }
}
