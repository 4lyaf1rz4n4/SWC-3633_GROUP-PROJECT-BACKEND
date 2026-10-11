<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminEventManagementController extends Controller
{
    public function index()
    {
        $events = DB::table('events')
            ->leftJoin('venues', 'events.venue_id', '=', 'venues.id')
            ->select('events.*', 'venues.venue_name')
            ->orderByDesc('events.id')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'name' => $event->event_name,
                    'date' => $event->event_date,
                    'venue_id' => $event->venue_id,
                    'venue' => $event->venue_name ?? 'Unknown venue',
                    'category' => $event->category,
                    'description' => $event->description,
                    'start_time' => substr($event->start_time, 0, 5),
                    'end_time' => substr($event->end_time, 0, 5),
                    'price' => (float) $event->ticket_price,
                    'total_tickets' => (int) $event->total_tickets,
                    'available_tickets' => (int) $event->available_tickets,
                    'status' => ucfirst($event->status),
                ];
            });

        $venues = DB::table('venues')
            ->orderBy('venue_name')
            ->get()
            ->map(function ($venue) {
                return [
                    'id' => $venue->id,
                    'name' => $venue->venue_name,
                    'location' => $venue->address,
                    'capacity' => (int) $venue->capacity,
                    'status' => ucfirst($venue->status),
                    'description' => $venue->description,
                ];
            });

        $totalEvents = DB::table('events')->count();
        $totalVenues = DB::table('venues')->count();
        $totalTickets = DB::table('events')->sum('total_tickets');

        $tickets = $events->map(function ($event) {
            return [
                'id' => $event['id'],
                'event_id' => $event['id'],
                'name' => 'Event Ticket',
                'event' => $event['name'],
                'price' => $event['price'],
                'quantity' => $event['total_tickets'],
            ];
        });

        return view('admin.event-management', compact(
            'events',
            'venues',
            'tickets',
            'totalEvents',
            'totalVenues',
            'totalTickets'
        ));
    }

    public function store(Request $request, $type)
    {
        if ($type === 'events') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'date' => ['required', 'date'],
                'venue_id' => ['required', 'integer', Rule::exists('venues', 'id')],
                'category' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
                'start_time' => ['required', 'date_format:H:i'],
                'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
                'price' => ['required', 'numeric', 'min:0'],
                'total_tickets' => ['required', 'integer', 'min:0'],
                'status' => ['required', Rule::in(['Draft', 'Published', 'Completed'])],
            ]);

            $eventId = DB::table('events')->insertGetId([
                'organiser_id' => auth()->id() ?? session('user_id') ?? 2,
                'venue_id' => $data['venue_id'],
                'event_name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category' => $data['category'],
                'event_date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'ticket_price' => $data['price'],
                'total_tickets' => $data['total_tickets'],
                'available_tickets' => $data['total_tickets'],
                'status' => strtolower($data['status']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'message' => 'Event added successfully.',
                'id' => $eventId,
            ]);
        }

        if ($type === 'venues') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'capacity' => ['required', 'integer', 'min:1'],
                'status' => ['required', Rule::in(['Available', 'Unavailable'])],
                'description' => ['nullable', 'string'],
            ]);

            $id = DB::table('venues')->insertGetId([
                'venue_name' => $data['name'],
                'address' => $data['location'],
                'capacity' => $data['capacity'],
                'status' => strtolower($data['status']),
                'description' => $data['description'] ?? null,
                'created_by' => auth()->id() ?? session('user_id') ?? 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'message' => 'Venue added successfully.',
                'id' => $id,
            ]);
        }

        if ($type === 'tickets') {
            $data = $request->validate([
                'event_id' => ['required', 'integer', Rule::exists('events', 'id')],
                'price' => ['required', 'numeric', 'min:0'],
                'quantity' => ['required', 'integer', 'min:0'],
            ]);

            DB::transaction(function () use ($data) {
                $event = DB::table('events')
                    ->where('id', $data['event_id'])
                    ->lockForUpdate()
                    ->first();

                $sold = $event->total_tickets - $event->available_tickets;

                if ($data['quantity'] < $sold) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'Quantity cannot be lower than tickets already sold.',
                    ]);
                }

                DB::table('events')->where('id', $event->id)->update([
                    'ticket_price' => $data['price'],
                    'total_tickets' => $data['quantity'],
                    'available_tickets' => $data['quantity'] - $sold,
                    'updated_at' => now(),
                ]);
            });

            return response()->json(['message' => 'Ticket information saved.']);
        }

        abort(404);
    }

    public function update(Request $request, $type, $id)
    {
        if ($type === 'events') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'date' => ['required', 'date'],
                'venue_id' => ['required', 'integer', Rule::exists('venues', 'id')],
                'category' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
                'start_time' => ['required', 'date_format:H:i'],
                'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
                'price' => ['required', 'numeric', 'min:0'],
                'total_tickets' => ['required', 'integer', 'min:0'],
                'status' => ['required', Rule::in(['Draft', 'Published', 'Completed'])],
            ]);

            $event = DB::table('events')->where('id', $id)->first();
            abort_if(!$event, 404, 'Event not found.');

            $sold = (int) $event->total_tickets - (int) $event->available_tickets;

            if ($data['total_tickets'] < $sold) {
                return response()->json([
                    'message' => 'Total tickets cannot be lower than tickets already sold.',
                    'errors' => [
                        'total_tickets' => ['Total tickets cannot be lower than tickets already sold.'],
                    ],
                ], 422);
            }

            DB::table('events')->where('id', $id)->update([
                'venue_id' => $data['venue_id'],
                'event_name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category' => $data['category'],
                'event_date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'ticket_price' => $data['price'],
                'total_tickets' => $data['total_tickets'],
                'available_tickets' => $data['total_tickets'] - $sold,
                'status' => strtolower($data['status']),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Event updated successfully.']);
        }

        if ($type === 'venues') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'capacity' => ['required', 'integer', 'min:1'],
                'status' => ['required', Rule::in(['Available', 'Unavailable'])],
                'description' => ['nullable', 'string'],
            ]);

            abort_unless(DB::table('venues')->where('id', $id)->exists(), 404);

            DB::table('venues')->where('id', $id)->update([
                'venue_name' => $data['name'],
                'address' => $data['location'],
                'capacity' => $data['capacity'],
                'status' => strtolower($data['status']),
                'description' => $data['description'] ?? null,
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Venue updated successfully.']);
        }

        if ($type === 'tickets') {
            $data = $request->validate([
                'event_id' => ['required', 'integer', Rule::exists('events', 'id')],
                'price' => ['required', 'numeric', 'min:0'],
                'quantity' => ['required', 'integer', 'min:0'],
            ]);

            $event = DB::table('events')->where('id', $id)->first();
            abort_if(!$event, 404, 'Event not found.');

            if ((int) $data['event_id'] !== (int) $id) {
                return response()->json([
                    'message' => 'Choose the event associated with this ticket record.',
                ], 422);
            }

            $sold = (int) $event->total_tickets - (int) $event->available_tickets;

            if ($data['quantity'] < $sold) {
                return response()->json([
                    'message' => 'Quantity cannot be lower than tickets already sold.',
                ], 422);
            }

            DB::table('events')->where('id', $id)->update([
                'ticket_price' => $data['price'],
                'total_tickets' => $data['quantity'],
                'available_tickets' => $data['quantity'] - $sold,
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Ticket information updated.']);
        }

        abort(404);
    }

    public function destroy($type, $id)
    {
        if ($type === 'events') {
            abort_unless(DB::table('events')->where('id', $id)->exists(), 404);

            DB::table('events')->where('id', $id)->delete();

            return response()->json(['message' => 'Event deleted successfully.']);
        }

        if ($type === 'venues') {
            $venue = DB::table('venues')->where('id', $id)->first();
            abort_if(!$venue, 404, 'Venue not found.');

            if (DB::table('events')->where('venue_id', $id)->exists()) {
                return response()->json([
                    'message' => 'This venue is assigned to an event. Reassign or remove the event before deleting the venue.',
                ], 422);
            }

            DB::table('venues')->where('id', $id)->delete();

            return response()->json(['message' => 'Venue deleted successfully.']);
        }

        if ($type === 'tickets') {
            $event = DB::table('events')->where('id', $id)->first();
            abort_if(!$event, 404, 'Event not found.');

            $sold = (int) $event->total_tickets - (int) $event->available_tickets;

            if ($sold > 0) {
                return response()->json([
                    'message' => 'This event already has sold tickets. Its ticket configuration cannot be removed.',
                ], 422);
            }

            DB::table('events')->where('id', $id)->update([
                'ticket_price' => 0,
                'total_tickets' => 0,
                'available_tickets' => 0,
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Ticket configuration cleared.']);
        }

        abort(404);
    }
}
