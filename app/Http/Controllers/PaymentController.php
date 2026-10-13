<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // Show payment page for the selected booking.
    public function show($bookingId)
    {
        $booking = Booking::with('event.venue')
            ->where('user_id', Auth::id())
            ->whereKey($bookingId)
            ->firstOrFail();

        if ($booking->booking_status === 'cancelled') {
            abort(403, 'Cancelled bookings cannot be paid.');
        }

        $payment = DB::table('payments')
            ->where('booking_id', $booking->id)
            ->where('payment_status', 'completed')
            ->latest('id')
            ->first();

        if ($payment) {
            return redirect()->route(
                'customer.payment.receipt',
                $booking->id
            );
        }

        return view('customer.payment', compact('booking'));
    }

    // Process a demo payment.
    public function process(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:credit_card,online_banking,e_wallet',
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $bookingId
        ) {
            $booking = Booking::where('user_id', Auth::id())
                ->whereKey($bookingId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->booking_status === 'cancelled') {
                abort(403, 'Cancelled bookings cannot be paid.');
            }

            $completed = DB::table('payments')
                ->where('booking_id', $booking->id)
                ->where('payment_status', 'completed')
                ->exists();

            if ($completed) {
                return;
            }

            $pendingPayment = DB::table('payments')
                ->where('booking_id', $booking->id)
                ->where('payment_status', 'pending')
                ->lockForUpdate()
                ->first();

            $reference = $pendingPayment?->payment_reference;

            if (!$reference) {
                do {
                    $reference = 'PAY-' . now()->format('Ymd')
                        . '-' . Str::upper(Str::random(6));
                } while (
                    DB::table('payments')
                        ->where('payment_reference', $reference)
                        ->exists()
                );
            }

            $paymentData = [
                'payment_reference' => $reference,
                'payment_method' => $validated['payment_method'],
                'amount' => $booking->total_amount,
                'payment_status' => 'completed',
                'paid_at' => now(),
                'updated_at' => now(),
            ];

            if ($pendingPayment) {
                DB::table('payments')
                    ->where('id', $pendingPayment->id)
                    ->update($paymentData);
            } else {
                DB::table('payments')->insert(
                    array_merge($paymentData, [
                        'booking_id' => $booking->id,
                        'created_at' => now(),
                    ])
                );
            }

            if ($booking->booking_status === 'pending') {
                $booking->update([
                    'booking_status' => 'confirmed',
                ]);
            }
        });

        return redirect()->route(
            'customer.payment.receipt',
            $bookingId
        )->with('success', 'Demo payment recorded successfully.');
    }

    // Show receipt from database records.
    public function receipt($bookingId)
    {
        $booking = Booking::with('event.venue')
            ->where('user_id', Auth::id())
            ->whereKey($bookingId)
            ->firstOrFail();

        $payment = DB::table('payments')
            ->where('booking_id', $booking->id)
            ->where('payment_status', 'completed')
            ->latest('id')
            ->first();

        abort_if(!$payment, 404, 'Completed payment not found.');

        return view(
            'customer.payment-receipt',
            compact('booking', 'payment')
        );
    }
}
