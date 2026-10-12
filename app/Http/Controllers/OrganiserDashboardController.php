<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
}
