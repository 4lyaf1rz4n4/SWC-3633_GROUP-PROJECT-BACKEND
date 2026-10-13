<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrganiserManageEventsController extends Controller
{
   
/**
 * Display events belonging to the logged-in organiser.
 */


public function index()
{
    $organiserId = \Illuminate\Support\Facades\Auth::id();

    abort_if(!$organiserId, 401, 'Please log in first.');

    $events = \Illuminate\Support\Facades\DB::table('events')
        ->where('organiser_id', $organiserId)
        ->orderByDesc('created_at')
        ->get();

    $venues = \Illuminate\Support\Facades\DB::table('venues')
        ->orderBy('id')
        ->get();

    return view('organiser.events', compact('events', 'venues'));
}


      /**
     * Validate event information against the existing database fields.
     */
    private function eventRules(): array
    {
        return [
            'event_name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'category' => [
                'nullable',
                'string',
                'max:100',
            ],
            'venue_id' => [
                'required',
                'integer',
                'exists:venues,id',
            ],
            'event_date' => [
                'required',
                'date',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'ticket_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'total_tickets' => [
                'required',
                'integer',
                'min:1',
            ],
            'status' => [
                'required',
                Rule::in([
                    'published',
                    'draft',
                    'cancelled',
                ]),
            ],
        ];
    }

    /**
     * Add an event to the existing events table.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->eventRules());

        $organiserId = Auth::id();

        if (!$organiserId) {
            abort(401, 'Please log in first.');
        }

        $data['organiser_id'] = $organiserId;
        $data['available_tickets'] = (int) $data['total_tickets'];
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('events')->insert($data);

        return redirect()
            ->route('organiser.dashboard')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Update an event owned by the logged-in organiser.
     */
    public function update(Request $request, $id)
    {
        $event = DB::table('events')
            ->where('id', $id)
            ->where('organiser_id', Auth::id())
            ->first();

        if (!$event) {
            abort(404, 'Event not found.');
        }

        $data = $request->validate($this->eventRules());

        $oldTotal = (int) $event->total_tickets;
        $oldAvailable = (int) $event->available_tickets;

        $soldTickets = max($oldTotal - $oldAvailable, 0);

        if ((int) $data['total_tickets'] < $soldTickets) {
            return back()
                ->withErrors([
                    'total_tickets' =>
                        'Capacity cannot be lower than tickets already booked.',
                ])
                ->withInput();
        }

        $data['available_tickets'] =
            (int) $data['total_tickets'] - $soldTickets;

        $data['updated_at'] = now();

        DB::table('events')
            ->where('id', $id)
            ->where('organiser_id', Auth::id())
            ->update($data);

return redirect()->route('organiser.dashboard')
    ->with('success', 'Event updated successfully.');
       
    }

    /**
     * Delete an event owned by the logged-in organiser.
     */
    public function destroy($id)
    {
        $event = DB::table('events')
            ->where('id', $id)
            ->where('organiser_id', Auth::id())
            ->first();

        if (!$event) {
            abort(404, 'Event not found.');
        }

        DB::table('events')
            ->where('id', $id)
            ->where('organiser_id', Auth::id())
            ->delete();

       return redirect()->route('organiser.dashboard')
    ->with('success', 'Event deleted successfully.');

    }
}