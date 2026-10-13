
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Payment | AEvent</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102A43;
            --deep-navy: #071A2B;
            --light-blue: #D9EAF7;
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--navy);
            text-decoration: none;
        }

        .back-link {
            color: var(--navy);
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 1050px;
            margin: 45px auto;
            padding: 0 22px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: var(--deep-navy);
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
        }

        .payment-layout {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: var(--white);
            padding: 30px;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 8px 28px rgba(16, 42, 67, 0.05);
        }

        .card h2 {
            color: var(--navy);
            font-size: 20px;
            margin-bottom: 22px;
        }

        .event-name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--navy);
            margin-bottom: 14px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .detail span:first-child {
            color: var(--muted);
        }

        .detail span:last-child {
            text-align: right;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .total {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 22px;
            color: var(--navy);
            font-size: 18px;
            font-weight: 700;
        }

        .total-amount {
            font-size: 25px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 13px;
            cursor: pointer;
            transition: 0.2s;
        }

        .payment-option:has(input:checked) {
            border-color: var(--navy);
            background: var(--pale-blue);
        }

        .payment-option input {
            accent-color: var(--navy);
            width: 17px;
            height: 17px;
        }

        .payment-option strong {
            display: block;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .payment-option small {
            color: var(--muted);
        }

        .demo-notice {
            background: #FFF7E6;
            border: 1px solid #F1D9A8;
            color: #795B20;
            padding: 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
            margin: 20px 0;
        }

        .error {
            background: #FDECEC;
            color: #A12626;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 14px;
        }

        .pay-button {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--navy);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .pay-button:hover {
            background: var(--deep-navy);
        }

        .secure-note {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 15px;
        }

        @media (max-width: 760px) {
            .payment-layout {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 29px;
            }

            .card {
                padding: 23px;
            }

            nav {
                padding: 18px 5%;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ url('/') }}" class="brand">AEvent</a>
    <a href="{{ route('customer.bookings') }}" class="back-link">
        ← My Bookings
    </a>
</nav>

<main class="container">

    <div class="page-heading">
        <h1>Complete Your Payment</h1>
        <p>Review your booking details and select a payment method.</p>
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="payment-layout">

        <section class="card">
            <h2>Booking Summary</h2>

            <div class="event-name">
                {{ data_get($booking, 'event.event_name', 'Event') }}
            </div>

            <div class="detail">
                <span>Booking Reference</span>
                <span>{{ $booking->booking_reference }}</span>
            </div>

            <div class="detail">
                <span>Venue</span>
                <span>{{ data_get($booking, 'event.venue.venue_name', 'Venue details unavailable') }}</span>
            </div>

            <div class="detail">
                <span>Event Date</span>
                <span>
                    @if (data_get($booking, 'event.event_date'))
                        {{ \Illuminate\Support\Carbon::parse(data_get($booking, 'event.event_date'))->format('d M Y') }}
                    @else
                        To be announced
                    @endif
                </span>
            </div>

            <div class="detail">
                <span>Ticket Quantity</span>
                <span>{{ $booking->quantity }}</span>
            </div>

            <div class="detail">
                <span>Booking Status</span>
                <span>{{ ucfirst($booking->booking_status) }}</span>
            </div>

            <div class="total">
                <span>Total Amount</span>
                <span class="total-amount">
                    RM {{ number_format((float) $booking->total_amount, 2) }}
                </span>
            </div>
        </section>

        <section class="card">
            <h2>Choose Payment Method</h2>

            <form
                action="{{ route('customer.payment.process', $booking->id) }}"
                method="POST"
            >
                @csrf

                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="credit_card"
                        {{ old('payment_method', 'credit_card') === 'credit_card' ? 'checked' : '' }}
                        required
                    >
                    <span>
                        <strong>Credit / Debit Card</strong>
                        <small>Demo card payment</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="online_banking"
                        {{ old('payment_method') === 'online_banking' ? 'checked' : '' }}
                    >
                    <span>
                        <strong>Online Banking</strong>
                        <small>Demo online banking payment</small>
                    </span>
                </label>

                <label class="payment-option">
                    <input
                        type="radio"
                        name="payment_method"
                        value="e_wallet"
                        {{ old('payment_method') === 'e_wallet' ? 'checked' : '' }}
                    >
                    <span>
                        <strong>E-Wallet</strong>
                        <small>Demo e-wallet payment</small>
                    </span>
                </label>

                <div class="demo-notice">
                    <strong>Demo Payment Notice</strong><br>
                    This is a demonstration only. No actual money will be
                    charged. Submitting this form records a completed demo
                    payment in the application database.
                </div>

                <button type="submit" class="pay-button">
                    Confirm Demo Payment · RM {{ number_format((float) $booking->total_amount, 2) }}
                </button>

                <p class="secure-note">
                    Demo transaction · No real payment details required
                </p>
            </form>
        </section>

    </div>
</main>

</body>
</html>
