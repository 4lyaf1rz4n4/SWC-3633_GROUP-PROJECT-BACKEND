<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QrController extends Controller
{
    /**
     * GET /api/events/qr/{reference}
     * Returns a QR code URL from the third-party service.
     */
    public function generateQrUrl($reference)
    {
        $externalUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($reference);

        return response()->json([
            'success' => true,
            'booking_ref' => $reference,
            'qr_code_url' => $externalUrl,
            'provider' => 'api.qrserver.com',
            'message' => 'QR code URL generated via third-party service',
        ]);
    }

    /**
     * GET /api/events/qr-image/{reference}
     * Fetches the QR image from the external API and returns as base64.
     */
    public function generateQrImage($reference)
    {
        $externalUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($reference);

        $response = Http::get($externalUrl);

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch QR code from external service',
            ], 502);
        }

        $base64 = base64_encode($response->body());
        $dataUrl = 'data:image/png;base64,' . $base64;

        return response()->json([
            'success' => true,
            'booking_ref' => $reference,
            'qr_code_image' => $dataUrl,
            'provider' => 'api.qrserver.com',
            'fetched_at' => now()->toIso8601String(),
        ]);
    }
}