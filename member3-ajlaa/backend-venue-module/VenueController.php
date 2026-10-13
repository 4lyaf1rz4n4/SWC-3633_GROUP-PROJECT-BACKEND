<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VenueController extends Controller
{
    /**
     * GET /api/venues
     * List all venues with search, filter, sort, pagination.
     */
    public function index(Request $request)
    {
        $query = Venue::with('creator');

        // Search in venue_name or address
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('venue_name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by minimum capacity
        if ($request->filled('min_capacity')) {
            $query->where('capacity', '>=', (int) $request->input('min_capacity'));
        }

        // Filter by maximum capacity
        if ($request->filled('max_capacity')) {
            $query->where('capacity', '<=', (int) $request->input('max_capacity'));
        }

        // Sorting (whitelist)
        $allowedSort = ['venue_name', 'capacity', 'created_at'];
        $sort = $request->input('sort', 'venue_name');
        $order = strtolower($request->input('order', 'asc')) === 'desc' ? 'desc' : 'asc';
        $sort = in_array($sort, $allowedSort) ? $sort : 'venue_name';
        $query->orderBy($sort, $order);

        // Pagination
        $limit = min(100, max(1, (int) $request->input('limit', 10)));
        $page = max(1, (int) $request->input('page', 1));

        $total = $query->count();
        $venues = $query->skip(($page - 1) * $limit)->take($limit)->get();

        return response()->json([
            'success' => true,
            'data' => $venues,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'total_pages' => (int) ceil($total / $limit),
            ],
        ]);
    }

    /**
     * GET /api/venues/{id}
     */
    public function show($id)
    {
        $venue = Venue::with('creator')->find($id);

        if (!$venue) {
            return response()->json([
                'success' => false,
                'message' => 'Venue not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $venue,
        ]);
    }

    /**
     * POST /api/venues
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'venue_name' => 'required|string|max:255',
            'address' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'nullable|in:available,unavailable,maintenance',
            'created_by' => 'nullable|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['status'] = $data['status'] ?? 'available';
        $data['created_by'] = $data['created_by'] ?? 1;

        $venue = Venue::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Venue created successfully',
            'data' => $venue,
        ], 201);
    }

    /**
     * PUT /api/venues/{id}
     */
    public function update(Request $request, $id)
    {
        $venue = Venue::find($id);

        if (!$venue) {
            return response()->json([
                'success' => false,
                'message' => 'Venue not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'venue_name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string',
            'capacity' => 'sometimes|required|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'nullable|in:available,unavailable,maintenance',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $venue->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Venue updated successfully',
            'data' => $venue,
        ]);
    }

    /**
     * DELETE /api/venues/{id}
     */
    public function destroy($id)
    {
        $venue = Venue::find($id);

        if (!$venue) {
            return response()->json([
                'success' => false,
                'message' => 'Venue not found',
            ], 404);
        }

        $venue->delete();

        return response()->json([
            'success' => true,
            'message' => 'Venue deleted successfully',
        ]);
    }
}