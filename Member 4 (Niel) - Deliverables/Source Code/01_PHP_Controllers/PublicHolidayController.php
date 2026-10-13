<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PublicHolidayController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'state' => ['nullable', 'string', 'max:10'],
        ]);

        $year = $validated['year'] ?? now()->year;
        $state = strtoupper($validated['state'] ?? 'KUL');

        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->get('https://malaysia-holiday.dydxsoft.my/api/v1/holidays', [
                    'year' => $year,
                    'state' => $state,
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'The public holiday service is temporarily unavailable.',
                ], 502);
            }

            return response()->json([
                'success' => true,
                'year' => $year,
                'state' => $state,
                'data' => $response->json(),
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            Log::warning('Public holiday API connection failed.', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the public holiday service.',
            ], 502);
        }
    }
}
