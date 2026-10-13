<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    // GET /api/bookings
public function index(Request $request)
{
    $bookings = DB::table('bookings')
        ->where('user_id', $request->user()->id)
        ->orderByDesc('booked_at')
        ->get();

    return response()->json([
        'success' => true,
        'data' => $bookings,
    ]);
}

    // GET /api/bookings/my
    public function my(Request $request)
    {
        $bookings = DB::table('bookings')
            ->join('events', 'bookings.event_id', '=', 'events.id')
            ->leftJoin('venues', 'events.venue_id', '=', 'venues.id')
            ->where('bookings.user_id', $request->user()->id)
            ->select([
                'bookings.id',
                'bookings.booking_reference',
                'bookings.user_id',
                'bookings.event_id',
                'bookings.quantity',
                'bookings.total_amount',
                'bookings.booking_status',
                'bookings.booked_at',
                'events.event_name as event_title',
                'events.event_date',
                'events.start_time as event_time',
                'events.ticket_price as price_per_ticket',
                'venues.venue_name',
            ])
            ->orderByDesc('bookings.booked_at')
            ->get()
            ->map(function ($booking) {
                $booking->status = $booking->booking_status;
                $booking->total_price = $booking->total_amount;

                return $booking;
            });

        return response()->json([
            'success' => true,
            'data' => $bookings,
        ]);
    }

    // GET /api/bookings/{id}
    
public function show(string $id)
{
    $booking = DB::table('bookings')
        ->where('id', $id)
        ->first();

    if (!$booking) {
        return response()->json([
            'success' => false,
            'message' => 'Booking not found',
        ], 404);
    }

    if ((int) $booking->user_id !== (int) request()->user()->id) {
        return response()->json([
            'success' => false,
            'message' => 'You are not allowed to view this booking',
        ], 403);
    }

    return response()->json([
        'success' => true,
        'data' => $booking,
    ]);
}

    // POST /api/bookings
    
public function store(Request $request)
{
    $validated = $request->validate([
        'event_id' => ['required', 'integer', 'exists:events,id'],
        'quantity' => ['required', 'integer', 'min:1'],
    ]);

    $userId = $request->user()->id;

    $result = DB::transaction(function () use ($validated, $userId) {
        $event = DB::table('events')
            ->where('id', $validated['event_id'])
            ->lockForUpdate()
            ->first();

        if (!$event || $event->status !== 'published') {
            return [
                'status' => 422,
                'body' => [
                    'success' => false,
                    'message' => 'Event is not available for booking',
                ],
            ];
        }

        if ($validated['quantity'] > $event->available_tickets) {
            return [
                'status' => 422,
                'body' => [
                    'success' => false,
                    'message' => 'Not enough tickets available',
                ],
            ];
        }

        $total = $event->ticket_price * $validated['quantity'];

        $bookingId = DB::table('bookings')->insertGetId([
            'user_id' => $userId,
            'event_id' => $event->id,
            'booking_reference' => 'BK-' . strtoupper(Str::random(12)),
            'quantity' => $validated['quantity'],
            'total_amount' => $total,
            'booking_status' => 'pending',
            'booked_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('events')
            ->where('id', $event->id)
            ->decrement('available_tickets', $validated['quantity']);

        return [
            'status' => 201,
            'body' => [
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => DB::table('bookings')
                    ->where('id', $bookingId)
                    ->first(),
            ],
        ];
    });

    return response()->json($result['body'], $result['status']);
}

    // PUT /api/bookings/{id}
    
public function update(Request $request, string $id)
{
    $booking = DB::table('bookings')
        ->where('id', $id)
        ->first();

    if (!$booking) {
        return response()->json([
            'success' => false,
            'message' => 'Booking not found',
        ], 404);
    }

    if ((int) $booking->user_id !== (int) $request->user()->id) {
        return response()->json([
            'success' => false,
            'message' => 'You are not allowed to update this booking',
        ], 403);
    }

    $validated = $request->validate([
        'booking_status' => [
            'sometimes',
            'required',
            Rule::in(['cancelled']),
        ],
    ]);

    if (empty($validated)) {
        return response()->json([
            'success' => false,
            'message' => 'No valid fields provided to update',
        ], 422);
    }

    // Use the DELETE endpoint for cancellation so ticket inventory
    // is restored consistently.
    return response()->json([
        'success' => false,
        'message' => 'Please use DELETE /api/bookings/{id} to cancel a booking',
    ], 422);
}
    
    // DELETE /api/bookings/{id}
    public function destroy(string $id)
    {
        $result = DB::transaction(function () use ($id) {
            $booking = DB::table('bookings')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return [
                    'status' => 404,
                    'body' => [
                        'success' => false,
                        'message' => 'Booking not found',
                    ],
                ];
            }

            if ((int) $booking->user_id !== (int) request()->user()->id) {
    return [
        'status' => 403,
        'body' => [
            'success' => false,
            'message' => 'You are not allowed to cancel this booking',
        ],
    ];
}
            if ($booking->booking_status === 'cancelled') {
                return [
                    'status' => 422,
                    'body' => [
                        'success' => false,
                        'message' => 'Booking is already cancelled',
                    ],
                ];
            }

            DB::table('bookings')
                ->where('id', $id)
                ->update([
                    'booking_status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            
$event = DB::table('events')
    ->where('id', $booking->event_id)
    ->lockForUpdate()
    ->first();

if (!$event) {
    throw new \RuntimeException(
        'Cannot restore tickets because the event was not found.'
    );
}

$restoredTickets = min(
    $event->total_tickets,
    $event->available_tickets + $booking->quantity
);

DB::table('events')
    ->where('id', $booking->event_id)
    ->update([
        'available_tickets' => $restoredTickets,
        'updated_at' => now(),
    ]);


            return [
                'status' => 200,
                'body' => [
                    'success' => true,
                    'message' => 'Booking cancelled and tickets restored',
                    'data' => DB::table('bookings')
                        ->where('id', $id)
                        ->first(),
                ],
            ];
        });

        return response()->json($result['body'], $result['status']);
    }
}
