<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Venue;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $events = Event::with('venue')
            ->where('status', 'published')
            ->orderBy('event_date', 'asc')
            ->get();

        $venues = Venue::where('status', 'available')
            ->orderBy('venue_name', 'asc')
            ->get();

        $bookings = Auth::check()
            ? Booking::with('event.venue')
                ->where('user_id', Auth::id())
                ->orderByDesc('booked_at')
                ->get()
            : collect();

$paidBookingIds = $bookings->isEmpty()
    ? []
    : DB::table('payments')
        ->whereIn('booking_id', $bookings->pluck('id'))
        ->where('payment_status', 'completed')
        ->pluck('booking_id')
        ->unique()
        ->map(fn ($id) => (int) $id)
        ->values()
        ->all();

$bookings->each(function ($booking) use ($paidBookingIds) {
    $booking->setAttribute(
        'has_completed_payment',
        in_array((int) $booking->id, $paidBookingIds, true)
    );
});

        return view('customer.dashboard', compact(
            'events',
            'venues',
            'bookings'
        ));
    }
}