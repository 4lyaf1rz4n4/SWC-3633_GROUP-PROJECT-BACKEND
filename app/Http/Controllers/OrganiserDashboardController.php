<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Http\Request;

class OrganiserDashboardController extends Controller
{
    public function index()
    {
        $organiserId = Auth::id();

        if (!$organiserId) {
            return redirect()->route('login.form');
        }

        // EVENTS
        $events = DB::table('events')
            ->leftJoin(
                'venues',
                'events.venue_id',
                '=',
                'venues.id'
            )
            ->where('events.organiser_id', $organiserId)
            ->select(
                'events.id',
                'events.event_name',
                'events.description',
                'events.category',
                'events.event_date',
                'events.start_time',
                'events.end_time',
                'events.ticket_price',
                'events.status',
                'events.total_tickets',
                'events.available_tickets',
                'venues.venue_name'
            );

        $totalEvents = (clone $events)->count();

        $publishedEvents = (clone $events)
            ->where('events.status', 'published')
            ->count();

        $upcomingEventsCount = (clone $events)
            ->whereDate('events.event_date', '>=', today())
            ->count();

        $upcomingEvents = (clone $events)
            ->whereDate('events.event_date', '>=', today())
            ->orderBy('events.event_date')
            ->orderBy('events.start_time')
            ->limit(6)
            ->get();

        $myEvents = (clone $events)
            ->orderByDesc('events.created_at')
            ->get();

        // TICKETS SOLD
        $ticketsSold = DB::table('bookings')
            ->join(
                'events',
                'bookings.event_id',
                '=',
                'events.id'
            )
            ->where('events.organiser_id', $organiserId)
            ->where('bookings.booking_status', 'confirmed')
            ->sum('bookings.quantity');

        // TOTAL REVENUE
        $totalRevenue = DB::table('bookings')
            ->join(
                'events',
                'bookings.event_id',
                '=',
                'events.id'
            )
            ->where('events.organiser_id', $organiserId)
            ->where('bookings.booking_status', 'confirmed')
            ->sum('bookings.total_amount');

        // BOOKINGS & TICKETS
        $bookings = DB::table('bookings')
            ->join(
                'events',
                'bookings.event_id',
                '=',
                'events.id'
            )
            ->leftJoin(
                'users',
                'bookings.user_id',
                '=',
                'users.id'
            )
            ->where('events.organiser_id', $organiserId)
            ->select(
                'bookings.id',
                'bookings.booking_reference',
                'bookings.quantity',
                'bookings.total_amount',
                'bookings.booking_status',
                'bookings.booked_at',
                'bookings.created_at',
                'events.event_name',
                'users.name as customer_name',
                'users.email as customer_email'
            )
            ->orderByDesc('bookings.created_at')
            ->get();

$venues = DB::table('venues')
    ->orderBy('id')
    ->get();


        return view('organiser.dashboard', compact(
            'totalEvents',
            'publishedEvents',
            'upcomingEventsCount',
            'upcomingEvents',
            'myEvents',
            'ticketsSold',
            'totalRevenue',
            'bookings',
            'venues'
        ));


    }

public function showEvent($id)
    {
        $event = \App\Models\Event::with('venue')->where('id', $id)->firstOrFail();
        return view('organiser.events-view', compact('event'));
    }

    public function editEvent($id)
    {
        $event = \App\Models\Event::where('id', $id)->firstOrFail();
        $venues = \App\Models\Venue::all();
        return view('organiser.events-edit', compact('event', 'venues'));
    }

    public function updateEvent(\Illuminate\Http\Request $request, $id)
    {
        $event = \App\Models\Event::where('id', $id)->firstOrFail();

        $request->validate([
            'event_name' => 'required|string|max:255',
            'venue_id'   => 'required',
            'event_date' => 'required|date',
            'ticket_price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:1',
            'status'     => 'required|in:draft,published,cancelled',
        ]);

        $event->update($request->all());

        return redirect()->route('organiser.dashboard')->with('success', 'Event successfully updated!');
    }

}
