<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    /**
     * GET /api/events
     * List all events with search, filter, sort, pagination.
     */
    public function index(Request $request)
    {
        $query = Event::with(['venue', 'organiser']);

        // ---- Search (event_name or description) ----
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('event_name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // ---- Filter by category ----
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        // ---- Filter by status ----
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // ---- Filter by venue ----
        if ($request->filled('venue_id')) {
            $query->where('venue_id', $request->input('venue_id'));
        }

        // ---- Filter by organiser ----
        if ($request->filled('organiser_id')) {
            $query->where('organiser_id', $request->input('organiser_id'));
        }

        // ---- Sorting (whitelist to prevent injection) ----
        $allowedSort = ['event_name', 'event_date', 'ticket_price', 'created_at'];
        $sort = $request->input('sort', 'event_date');
        $order = strtolower($request->input('order', 'asc')) === 'desc' ? 'desc' : 'asc';
        $sort = in_array($sort, $allowedSort) ? $sort : 'event_date';
        $query->orderBy($sort, $order);

        // ---- Pagination ----
        $limit = min(100, max(1, (int) $request->input('limit', 10)));
        $page = max(1, (int) $request->input('page', 1));

        $total = $query->count();
        $events = $query->skip(($page - 1) * $limit)->take($limit)->get();

        return response()->json([
            'success' => true,
            'data' => $events,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'total_pages' => (int) ceil($total / $limit),
            ],
        ]);
    }

    /**
     * GET /api/events/{id}
     */
    public function show($id)
    {
        $event = Event::with(['venue', 'organiser'])->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $event,
        ]);
    }

    /**
     * POST /api/events
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_name' => 'required|string|max:255',
            'organiser_id' => 'required|integer|exists:users,id',
            'venue_id' => 'nullable|integer|exists:venues,id',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'event_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'ticket_price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:0',
            'available_tickets' => 'nullable|integer|min:0',
            'status' => 'nullable|in:draft,published,cancelled,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        // Default available_tickets = total_tickets if not provided
        $data['available_tickets'] = $data['available_tickets'] ?? $data['total_tickets'];
        $data['status'] = $data['status'] ?? 'draft';

        $event = Event::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
            'data' => $event->load(['venue', 'organiser']),
        ], 201);
    }

    /**
     * PUT /api/events/{id}
     */
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'event_name' => 'sometimes|required|string|max:255',
            'organiser_id' => 'sometimes|required|integer|exists:users,id',
            'venue_id' => 'nullable|integer|exists:venues,id',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'event_date' => 'sometimes|required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'ticket_price' => 'sometimes|required|numeric|min:0',
            'total_tickets' => 'sometimes|required|integer|min:0',
            'available_tickets' => 'nullable|integer|min:0',
            'status' => 'nullable|in:draft,published,cancelled,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $event->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully',
            'data' => $event->load(['venue', 'organiser']),
        ]);
    }

    /**
     * DELETE /api/events/{id}
     */
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found',
            ], 404);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully',
        ]);
    }
}