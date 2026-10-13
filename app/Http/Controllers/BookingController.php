<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $booking = DB::transaction(function () use ($validated) {
            $event = Event::whereKey($validated['event_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($event->status !== 'published') {
                throw ValidationException::withMessages([
                    'event_id' => 'This event is not available for booking.',
                ]);
            }

            $quantity = (int) $validated['quantity'];

            if ($quantity > (int) $event->available_tickets) {
                throw ValidationException::withMessages([
                    'quantity' => 'Not enough tickets are available.',
                ]);
            }

            do {
                $reference = 'BK-' . now()->format('Ymd')
                    . '-' . Str::upper(Str::random(6));
            } while (
                Booking::where('booking_reference', $reference)->exists()
            );

            $booking = Booking::create([
                'user_id' => Auth::id(),
                'event_id' => $event->id,
                'booking_reference' => $reference,
                'quantity' => $quantity,
                'total_amount' => $quantity * (float) $event->ticket_price,
                'booking_status' => 'pending',
                'booked_at' => now(),
            ]);

            $event->decrement('available_tickets', $quantity);

            return $booking;
        });

        return redirect('/bookings')->with(
            'success',
            'Booking created successfully. Reference: '
                . $booking->booking_reference
        );
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedBooking->user_id !== (int) Auth::id()) {
                abort(403, 'You are not allowed to cancel this booking.');
            }

            if (!in_array(
                $lockedBooking->booking_status,
                ['pending', 'confirmed'],
                true
            )) {
                throw ValidationException::withMessages([
                    'booking' => 'This booking cannot be cancelled.',
                ]);
            }

            $event = Event::whereKey($lockedBooking->event_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedBooking->update([
                'booking_status' => 'cancelled',
            ]);

            $newAvailable = min(
                (int) $event->total_tickets,
                (int) $event->available_tickets
                    + (int) $lockedBooking->quantity
            );

            $event->update([
                'available_tickets' => $newAvailable,
            ]);
        });

        return redirect('/bookings')->with(
            'success',
            'Booking cancelled successfully.'
        );
    }
}
