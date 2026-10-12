<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganiserVenuePageController extends Controller
{
    public function index(Request $request)
    {
        $venues = DB::table('venues')
            ->when(
                $request->filled('search'),
                function ($query) use ($request) {

                    $term = $request->input('search');

                    $query->where(function ($q) use ($term) {
                        $q->where(
                            'venue_name',
                            'like',
                            '%' . $term . '%'
                        )->orWhere(
                            'address',
                            'like',
                            '%' . $term . '%'
                        );
                    });
                }
            )
            ->when(
                in_array(
                    $request->input('status'),
                    ['available', 'unavailable'],
                    true
                ),
                function ($query) use ($request) {
                    $query->where(
                        'status',
                        $request->input('status')
                    );
                }
            )
            ->orderBy('venue_name')
            ->get();

        $totalVenues = DB::table('venues')->count();


        $availableVenues = DB::table('venues')
            ->where('status', 'available')
            ->count();

        $unavailableVenues = DB::table('venues')
            ->where('status', 'unavailable')
            ->count();

        return view('organiser.venues', compact(
            'venues',
            'totalVenues',
            'availableVenues',
            'unavailableVenues'
        ));
    }
}