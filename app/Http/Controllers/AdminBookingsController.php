<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminBookingsController extends Controller
{
    public function index()
    {
        $bookings = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->leftJoin('events', 'bookings.event_id', '=', 'events.id')
            ->select(
                'bookings.*',
                'users.name as user_name',
                'users.email as user_email',
                'events.event_name'
            )
            ->orderByDesc('bookings.id')
            ->get();

        $totalBookings = $bookings->count();

        $confirmedBookings = $bookings
            ->where('booking_status', 'confirmed')->count();

        $pendingBookings = $bookings
            ->where('booking_status', 'pending')->count();

        $totalRevenue = $bookings
            ->where('booking_status', 'confirmed')
            ->sum('total_amount');



        // PAYMENT SUMMARY
        $totalPayments = DB::table('payments')->count();

        $successfulPayments = DB::table('payments')
            ->where('payment_status', 'completed')
            ->count();

        $pendingPayments = DB::table('payments')
            ->where('payment_status', 'pending')
            ->count();

        $totalPaid = DB::table('payments')
            ->where('payment_status', 'completed')
            ->sum('amount');

// PAYMENT LIST
$payments = DB::table('payments')
    ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
    ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
    ->leftJoin('events', 'bookings.event_id', '=', 'events.id')
    ->select(
        'payments.id',
        'payments.booking_id',
        'payments.payment_reference',
        'payments.payment_method',
        'payments.amount',
        'payments.payment_status',
        'payments.paid_at',
        'users.name as user_name',
        'events.event_name'
    )
    ->orderByDesc('payments.id')
    ->get();

        return view('admin.booking-management', compact(
            'bookings',
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'totalRevenue',
            'totalPayments',
            'successfulPayments',
            'pendingPayments',
            'totalPaid',
            'payments'
        ));
    }



    public function updateStatus(Request $request, $id)
    {
        $booking = DB::table('bookings')
            ->where('id', $id)
            ->first();

        abort_if(!$booking, 404);

        $validated = $request->validate([
            'booking_status' => [
                'required',
                Rule::in(['pending', 'confirmed', 'cancelled']),
            ],
        ]);

        DB::table('bookings')
            ->where('id', $id)
            ->update([
                'booking_status' => $validated['booking_status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.bookings')
            ->with('success', 'Booking status updated successfully.');
    }

    public function destroy($id)
    {
        $booking = DB::table('bookings')
            ->where('id', $id)
            ->first();

        abort_if(!$booking, 404);

        DB::table('bookings')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.bookings')
            ->with('success', 'Booking deleted successfully.');
    }
}
