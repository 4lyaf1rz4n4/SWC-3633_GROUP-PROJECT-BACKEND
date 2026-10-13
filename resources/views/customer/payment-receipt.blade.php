
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Receipt | AEvent</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102A43;
            --deep-navy: #071A2B;
            --pale-blue: #EEF5FA;
            --white: #FFFFFF;
            --text: #243B53;
            --muted: #8293A5;
            --border: #E5ECF2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--pale-blue);
            color: var(--text);
        }

        nav {
            background: var(--white);
            padding: 20px 7%;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--navy);
            text-decoration: none;
        }

        .container {
            max-width: 680px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .receipt {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(16, 42, 67, 0.06);
        }

        .receipt-header {
            background: var(--navy);
            color: var(--white);
            text-align: center;
            padding: 35px 25px;
        }

        .checkmark {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 29px;
        }

        .receipt-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin-bottom: 8px;
        }

        .receipt-header p {
            font-size: 14px;
            opacity: 0.85;
        }

        .receipt-body {
            padding: 30px;
        }

        .amount-label {
            color: var(--muted);
            text-align: center;
            font-size: 14px;
        }

        .amount {
            text-align: center;
            color: var(--navy);
            font-size: 36px;
            font-weight: 700;
            margin: 8px 0 25px;
        }

        .section-title {
            color: var(--navy);
            font-size: 16px;
            margin: 25px 0 10px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 13px 0;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .detail span:first-child {
            color: var(--muted);
        }

        .detail span:last-child {
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .paid {
            color: #247447;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .button {
            flex: 1;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            padding: 14px 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .primary {
            background: var(--navy);
            color: var(--white);
            border: 1px solid var(--navy);
        }

        .secondary {
            background: var(--white);
            color: var(--navy);
            border: 1px solid var(--border);
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 20px;
            line-height: 1.6;
        }

        @media (max-width: 500px) {
            .receipt-body {
                padding: 22px;
            }

            .detail {
                font-size: 13px;
            }

            .actions {
                flex-direction: column;
            }
        }

        @media print {
            body {
                background: #FFFFFF;
            }

            nav,
            .actions {
                display: none !important;
            }

            .container {
                margin: 0 auto;
                padding: 0;
            }

            .receipt {
                box-shadow: none;
                border: 1px solid #DDD;
            }

            .receipt-header {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ url('/') }}" class="brand">AEvent</a>
</nav>

<main class="container">

    <section class="receipt">

        <header class="receipt-header">
            <div class="checkmark">✓</div>
            <h1>Payment Successful!</h1>
            <p>Your demo payment has been recorded.</p>
        </header>

        <div class="receipt-body">

            <p class="amount-label">Total Paid</p>

            <div class="amount">
                RM {{ number_format((float) $payment->amount, 2) }}
            </div>

            <h2 class="section-title">Payment Information</h2>

            <div class="detail">
                <span>Payment Reference</span>
                <span>{{ $payment->payment_reference }}</span>
            </div>

            <div class="detail">
                <span>Payment Method</span>
                <span>
                    @switch($payment->payment_method)
                        @case('credit_card')
                            Credit / Debit Card
                            @break
                        @case('online_banking')
                            Online Banking
                            @break
                        @case('e_wallet')
                            E-Wallet
                            @break
                        @default
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                    @endswitch
                </span>
            </div>

            <div class="detail">
                <span>Payment Status</span>
                <span class="paid">
                    {{ ucfirst($payment->payment_status) }}
                </span>
            </div>

            <div class="detail">
                <span>Payment Date</span>
                <span>
                    {{ $payment->paid_at
                        ? \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d M Y, h:i A')
                        : 'Not available' }}
                </span>
            </div>

            <h2 class="section-title">Booking Information</h2>

            <div class="detail">
                <span>Booking Reference</span>
                <span>{{ $booking->booking_reference }}</span>
            </div>

            <div class="detail">
                <span>Event</span>
                <span>{{ data_get($booking, 'event.event_name', 'Event') }}</span>
            </div>

            <div class="detail">
                <span>Venue</span>
                <span>{{ data_get($booking, 'event.venue.venue_name', 'Venue details unavailable') }}</span>
            </div>

            <div class="detail">
                <span>Ticket Quantity</span>
                <span>{{ $booking->quantity }}</span>
            </div>

            <div class="detail">
                <span>Booking Status</span>
                <span>{{ ucfirst($booking->booking_status) }}</span>
            </div>

            <div class="actions">
                <button
                    type="button"
                    class="button primary"
                    onclick="window.print()"
                >
                    Print / Save Receipt
                </button>

                <a
                    href="{{ route('customer.bookings') }}"
                    class="button secondary"
                >
                    My Bookings
                </a>
            </div>

            <p class="footer-note">
                This receipt was generated from AEvent booking and payment
                records for demonstration purposes. No real payment was made.
            </p>

        </div>
    </section>

</main>

</body>
</html>
