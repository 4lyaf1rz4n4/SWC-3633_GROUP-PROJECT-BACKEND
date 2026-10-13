
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Booking Management | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin-user-management.css') }}">

    <style>
        /* ========================================
           BOOKING MANAGEMENT
        ======================================== */

        .booking-reference {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 150px;
        }

        .booking-reference strong {
            color: var(--navy);
            font-size: 12px;
        }

        .booking-reference small,
        .booking-customer small {
            color: var(--muted);
            font-size: 11px;
        }

        .booking-customer {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 150px;
        }

        .booking-customer strong {
            color: var(--navy);
            font-size: 12px;
        }

        .booking-event {
            min-width: 150px;
            max-width: 220px;
            color: var(--navy);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status-confirmed {
            background: #E4F6EC;
            color: #20744A;
        }

        .status-pending {
            background: #FFF2D9;
            color: #8A6115;
        }

        .status-cancelled {
            background: #FCE8E8;
            color: #A33A3A;
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            min-width: 180px;
            margin-top: 8px;
        }

        .status-form select {
            max-width: 120px;
            padding: 7px;
            border: 1px solid #D9E2EC;
            border-radius: 8px;
            background: #FFFFFF;
            color: var(--navy);
            font-family: inherit;
            font-size: 11px;
        }

        .amount {
            color: var(--navy);
            font-weight: 700;
            white-space: nowrap;
        }

        .booking-table {
            min-width: 1000px;
        }

        .alert-message {
            padding: 13px 16px;
            margin: 16px 0;
            border-radius: 10px;
            font-size: 14px;
        }

        .alert-success {
            background: #E4F6EC;
            color: #20744A;
        }

        .alert-error {
            background: #FCE8E8;
            color: #A33A3A;
        }

        .field-errors {
            color: #A33A3A;
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .empty-state {
            padding: 24px;
            text-align: center;
        }

        .toolbar select {
            min-height: 40px;
        }

        .view-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 13px 0;
            border-bottom: 1px solid #E5EAF0;
        }

        .view-row span {
            color: var(--muted);
            font-size: 12px;
        }

        .view-row strong {
            color: var(--navy);
            font-size: 13px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        [hidden] {
            display: none !important;
        }

        /* ========================================
           SIDEBAR AND LOGOUT
        ======================================== */

      
/* ========================================
   SIDEBAR — FULL PAGE HEIGHT
======================================== */

.app-layout {
    align-items: stretch;
}

.sidebar {
    display: flex;
    flex-direction: column;
    align-self: stretch;
    height: auto;
    min-height: 100vh;
}

.navigation {
    flex: 0 0 auto;
}

.sidebar-bottom {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
    width: 100%;
    margin-top: auto;
    padding: 26px 5px 20px;
    border-top: 1px solid var(--border);
    flex-shrink: 0;
}


.sidebar-bottom .admin-profile {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: flex-start;
    gap: 12px;
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    color: var(--navy);
    cursor: default;
    transition: background 0.2s ease;
}

.sidebar-bottom .admin-avatar {
    flex-shrink: 0;
}

.sidebar-bottom .admin-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    min-width: 0;
    flex: 1;
}

.sidebar-bottom .admin-info strong,
.sidebar-bottom .admin-info span {
    display: block;
    overflow-wrap: anywhere;
}


        .logout-form {
            display: block;
            width: 100%;
            margin: 0;
        }

        .sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #D9E2EC;
            border-radius: 10px;
            background: #FFFFFF;
            color: #62768A;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease,
                        border-color 0.2s ease,
                        color 0.2s ease;
        }

        .sidebar-logout:hover {
            background: #EEF5FA;
            border-color: #D9EAF7;
            color: #102A43;
        }

        .sidebar-logout:focus-visible {
            outline: 2px solid #1B4965;
            outline-offset: 3px;
        }

        .logout-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            flex-shrink: 0;
            font-size: 17px;
        }

        .logout-label {
            white-space: nowrap;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 760px) {
            .sidebar-bottom {
                align-items: center;
                padding: 14px 0 16px;
            }

            .sidebar-bottom .admin-profile {
                justify-content: center;
                padding: 10px 0;
            }

            .sidebar-bottom .admin-info {
                display: none;
            }

            .logout-form {
                width: 100%;
            }

            .sidebar-logout {
                justify-content: center;
                gap: 0;
                padding: 11px 5px;
            }

            .logout-label {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .table-wrapper {
                overflow-x: auto;
            }

            .view-row {
                gap: 12px;
            }
        }

/* SPACE BETWEEN BOOKING AND PAYMENT TABLE */
.payment-list-section {
    margin-top: 40px;
}
    </style>
</head>

<body>
<div class="app-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <a href="{{ url('/events') }}" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">WORKSPACE</p>

        <nav class="navigation">
            <a href="{{ route('admin.events') }}" class="nav-link">
                <span>▣</span> Event Management
            </a>

            <a href="{{ route('admin.venues') }}" class="nav-link">
                <span>⌂</span> Venue Management
            </a>

            <a href="{{ route('admin.bookings') }}" class="nav-link active">
                <span>▤</span> Booking Management
            </a>

            <a href="{{ route('users.index') }}" class="nav-link">
                <span>♙</span> User Management
            </a>
        </nav>

        {{-- PROFILE AND LOGOUT AT THE BOTTOM --}}
        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="admin-avatar">A</div>

                <div class="admin-info">
                    <strong>Administrator</strong>
                    <span>AEvent Admin</span>
                </div>
            </div>
 
            <form
                method="POST"
                action="{{ route('logout') }}"
                class="logout-form"
                onsubmit="return confirm('Are you sure you want to log out?');"
            >
                @csrf

                <button type="submit" class="sidebar-logout">
                    <span class="logout-icon">↪</span>
                    <span class="logout-label">Logout</span>
                </button>
            </form>

        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Workspace / Management</p>
                <h1>Booking Management</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span class="admin-label">Administrator</span>
            </div>
        </header>

        <section class="welcome-section">
            <div class="welcome-content">
                <p class="eyebrow">AEVENT MANAGEMENT</p>
                <h2>Manage bookings, <span>your way.</span></h2>
                <p class="welcome-description">
                    Monitor reservations, review ticket purchases and manage
                    booking statuses from one central workspace.
                </p>
            </div>

            <div class="welcome-decoration">
                <span>▤</span>
            </div>
        </section>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="alert-message alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-message alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-message alert-error">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- DATABASE STATISTICS --}}
        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span>Total Bookings</span>
                    <span class="stat-icon">▤</span>
                </div>
                <h3>{{ $totalBookings }}</h3>
                <p>All booking records</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Confirmed</span>
                    <span class="stat-icon">✓</span>
                </div>
                <h3>{{ $confirmedBookings }}</h3>
                <p>Confirmed reservations</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Pending</span>
                    <span class="stat-icon">◷</span>
                </div>
                <h3>{{ $pendingBookings }}</h3>
                <p>Awaiting confirmation</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Confirmed Revenue</span>
                    <span class="stat-icon">RM</span>
                </div>
                <h3>RM {{ number_format($totalRevenue, 2) }}</h3>
                <p>Sum of confirmed bookings</p>
            </article>

        </section>

{{-- PAYMENT SUMMARY --}}
<section class="stats-grid payment-summary">

    <article class="stat-card">
        <div class="stat-top">
            <span>Total Payments</span>
            <span class="stat-icon">RM</span>
        </div>
        <h3>{{ $totalPayments }}</h3>
        <p>All payment records</p>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Successful Payments</span>
            <span class="stat-icon">✓</span>
        </div>
        <h3>{{ $successfulPayments }}</h3>
        <p>Payments completed successfully</p>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Pending Payments</span>
            <span class="stat-icon">◷</span>
        </div>
        <h3>{{ $pendingPayments }}</h3>
        <p>Awaiting payment completion</p>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Total Paid</span>
            <span class="stat-icon">RM</span>
        </div>
        <h3>RM {{ number_format($totalPaid, 2) }}</h3>
        <p>Successful payments only</p>
    </article>

</section>


        {{-- BOOKINGS TABLE --}}
        <section class="management-panel">

            <div class="panel-heading">
                <div>
                    <p class="eyebrow">BOOKING DIRECTORY</p>
                    <h2>Manage your bookings</h2>
                    <p>
                        Review customer reservations, ticket quantities and
                        booking statuses.
                    </p>
                </div>
            </div>

            {{-- SEARCH AND FILTER --}}
            <div class="toolbar">
                <label class="search-box">
                    <span>⌕</span>
                    <input
                        type="search"
                        id="searchInput"
                        placeholder="Search reference, customer or event..."
                        aria-label="Search bookings"
                    >
                </label>

                <select id="statusFilter" aria-label="Filter booking status">
                    <option value="all">All statuses</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="pending">Pending</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <button type="button" class="secondary-button" id="resetButton">
                    Reset
                </button>
            </div>

            <div class="table-heading">
                <div>
                    <h3>All Bookings</h3>
                    <p>View reservation details and update booking status.</p>
                </div>

                <span class="record-label" id="recordCount">
                    {{ $bookings->count() }} records
                </span>
            </div>

            <div class="table-wrapper">

                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>BOOKING REFERENCE</th>
                            <th>CUSTOMER</th>
                            <th>EVENT</th>
                            <th>TICKETS</th>
                            <th>TOTAL AMOUNT</th>
                            <th>STATUS</th>
                            <th>BOOKED AT</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody id="bookingTableBody">

                    @forelse($bookings as $booking)

                        <tr
                            data-id="{{ $booking->id }}"
                            data-reference="{{ $booking->booking_reference }}"
                            data-user="{{ $booking->user_name ?? 'Unknown user' }}"
                            data-email="{{ $booking->user_email ?? '' }}"
                            data-event="{{ $booking->event_name ?? 'Unknown event' }}"
                            data-quantity="{{ $booking->quantity }}"
                            data-amount="{{ number_format((float) $booking->total_amount, 2, '.', '') }}"
                            data-status="{{ strtolower($booking->booking_status) }}"
                            data-booked="{{ $booking->booked_at ?? '' }}"
                            data-user-id="{{ $booking->user_id }}"
                            data-event-id="{{ $booking->event_id }}"
                        >

                            <td>
                                <div class="booking-reference">
                                    <strong>
                                        {{ $booking->booking_reference }}
                                    </strong>
                                    <small>Booking ID: {{ $booking->id }}</small>
                                </div>
                            </td>

                            <td>
                                <div class="booking-customer">
                                    <strong>
                                        {{ $booking->user_name ?? 'Unknown user' }}
                                    </strong>
                                    <small>
                                        {{ $booking->user_email ?? 'No email' }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="booking-event">
                                    {{ $booking->event_name ?? 'Unknown event' }}
                                </div>
                            </td>

                            <td>{{ $booking->quantity }}</td>

                            <td class="amount">
                                RM {{ number_format((float) $booking->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ strtolower($booking->booking_status) }}">
                                    {{ ucfirst($booking->booking_status) }}
                                </span>
                            </td>

                            <td>
                                <small>{{ $booking->booked_at ?? '—' }}</small>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        type="button"
                                        class="action-button view-action"
                                        data-action="view"
                                    >
                                        View
                                    </button>

                                    <button
                                        type="button"
                                        class="action-button edit-action"
                                        data-action="edit-status"
                                    >
                                        Status
                                    </button>

                                    <form
                                        action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this booking permanently?');"
                                        style="display:inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-button delete-action"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>

                                {{-- UPDATE BOOKING STATUS --}}
                                <form
                                    action="{{ route('admin.bookings.status', $booking->id) }}"
                                    method="POST"
                                    class="status-form"
                                    data-status-form
                                    hidden
                                >
                                    @csrf
                                    @method('PUT')

                                    <select
                                        name="booking_status"
                                        aria-label="New booking status"
                                    >
                                        <option
                                            value="pending"
                                            @selected($booking->booking_status === 'pending')
                                        >
                                            Pending
                                        </option>

                                        <option
                                            value="confirmed"
                                            @selected($booking->booking_status === 'confirmed')
                                        >
                                            Confirmed
                                        </option>

                                        <option
                                            value="cancelled"
                                            @selected($booking->booking_status === 'cancelled')
                                        >
                                            Cancelled
                                        </option>
                                    </select>

                                    <button
                                        type="submit"
                                        class="action-button edit-action"
                                    >
                                        Save
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">
                                No bookings found in the database.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>
                </table>

                <div class="empty-state" id="emptyState" hidden>
                    <strong>No bookings found</strong>
                    <p>Try another search or reset the filters.</p>
                </div>

            </div>

            <div class="panel-footer">
                <span>
                    Showing
                    <strong id="visibleCount">{{ $bookings->count() }}</strong>
                    bookings
                </span>

                <span>AEvent Booking Directory</span>
            </div>

        </section>


        {{-- PAYMENT LIST --}}
        <section class="management-panel payment-list-section">

            <div class="panel-heading">
                <div>
                    <p class="eyebrow">PAYMENT DIRECTORY</p>
                    <h2>Payment Management</h2>
                    <p>
                        Review payment transactions, payment methods
                        and transaction statuses.
                    </p>
                </div>
            </div>

            <div class="table-heading">
                <div>
                    <h3>All Payments</h3>
                    <p>View all recorded payment transactions.</p>
                </div>

                <span class="record-label">
                    {{ $payments->count() }}
                    {{ $payments->count() === 1 ? 'record' : 'records' }}
                </span>
            </div>

            <div class="table-wrapper">
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>PAYMENT ID</th>
                            <th>PAYMENT REFERENCE</th>
                            <th>BOOKING ID</th>
                            <th>CUSTOMER</th>
                            <th>EVENT</th>
                            <th>PAYMENT METHOD</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>PAID AT</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>

                                <td>
                                    <div class="booking-reference">
                                        <strong>
                                            {{ $payment->payment_reference ?? '—' }}
                                        </strong>
                                    </div>
                                </td>

                                <td>#{{ $payment->booking_id }}</td>

                                <td>
                                    <div class="booking-customer">
                                        <strong>
                                            {{ $payment->user_name ?? 'Unknown customer' }}
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <div class="booking-event">
                                        {{ $payment->event_name ?? 'Unknown event' }}
                                    </div>
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method ?? '—')) }}
                                </td>

                                <td class="amount">
                                    RM {{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td>
                                    @php
                                        $paymentStatus = strtolower($payment->payment_status ?? 'unknown');

                                        $paymentStatusClass = match ($paymentStatus) {
                                            'completed' => 'status-confirmed',
                                            'pending' => 'status-pending',
                                            'refunded', 'failed', 'cancelled' => 'status-cancelled',
                                            default => '',
                                        };
                                    @endphp

                                    <span class="status-badge {{ $paymentStatusClass }}">
                                        {{ ucfirst($paymentStatus) }}
                                    </span>
                                </td>

                                <td>
                                    <small>
                                        {{ $payment->paid_at
                                            ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, h:i A')
                                            : '—' }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-state">
                                    No payment records found in the database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="panel-footer">
                <span>
                    Showing
                    <strong>{{ $payments->count() }}</strong>
                    payments
                </span>

                <span>AEvent Payment Directory</span>
            </div>

        </section>


        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>Booking Management Workspace</span>
        </footer>

    </main>
</div>

{{-- VIEW BOOKING MODAL --}}
<div class="modal-overlay" id="viewModal" hidden>

    <div
        class="modal-card"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >

        <div class="modal-heading">
            <div>
                <p class="eyebrow">BOOKING INFORMATION</p>
                <h2 id="modalTitle">Booking Details</h2>
            </div>

            <button
                type="button"
                class="close-button"
                id="closeModalButton"
                aria-label="Close"
            >
                ×
            </button>
        </div>

        <div id="viewContent"></div>

        <div class="modal-actions">
            <button
                type="button"
                class="secondary-button"
                id="modalCloseButton"
            >
                Close
            </button>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('bookingTableBody');
    const rows = Array.from(tableBody.querySelectorAll('tr[data-id]'));

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const resetButton = document.getElementById('resetButton');

    const viewModal = document.getElementById('viewModal');
    const viewContent = document.getElementById('viewContent');

    const recordCount = document.getElementById('recordCount');
    const visibleCount = document.getElementById('visibleCount');
    const emptyState = document.getElementById('emptyState');

    /* ========================================
       SEARCH AND FILTER BOOKINGS
    ======================================== */

    function filterBookings() {
        const keyword = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusFilter.value;

        let visible = 0;

        rows.forEach(row => {
            const searchable = [
                row.dataset.reference,
                row.dataset.user,
                row.dataset.email,
                row.dataset.event
            ].join(' ').toLowerCase();

            const matchesKeyword = searchable.includes(keyword);

            const matchesStatus =
                selectedStatus === 'all' ||
                row.dataset.status === selectedStatus;

            row.hidden = !(matchesKeyword && matchesStatus);

            if (!row.hidden) {
                visible++;
            }
        });

        recordCount.textContent =
            `${visible} ${visible === 1 ? 'record' : 'records'}`;

        visibleCount.textContent = visible;
        emptyState.hidden = visible !== 0;
    }

    /* ========================================
       VIEW BOOKING DETAILS
    ======================================== */

    function showBooking(row) {
        viewContent.replaceChildren();

        const fields = [
            ['Booking Reference', row.dataset.reference],
            ['Booking ID', row.dataset.id],
            ['Customer', row.dataset.user],
            ['Customer Email', row.dataset.email || 'Not available'],
            ['User ID', row.dataset.userId],
            ['Event', row.dataset.event],
            ['Event ID', row.dataset.eventId],
            ['Ticket Quantity', row.dataset.quantity],
            ['Total Amount', `RM ${row.dataset.amount}`],
            ['Booking Status', row.dataset.status],
            ['Booked At', row.dataset.booked || 'Not available']
        ];

        fields.forEach(([label, value]) => {
            const item = document.createElement('div');
            item.className = 'view-row';

            const labelElement = document.createElement('span');
            labelElement.textContent = label;

            const valueElement = document.createElement('strong');
            valueElement.textContent = value || 'Not available';

            item.append(labelElement, valueElement);
            viewContent.appendChild(item);
        });

        viewModal.hidden = false;
    }

    /* ========================================
       CLOSE MODAL
    ======================================== */

    function closeModal() {
        viewModal.hidden = true;
    }

    /* ========================================
       TABLE ACTIONS
    ======================================== */

    tableBody.addEventListener('click', event => {
        const button = event.target.closest('button[data-action]');

        if (!button) {
            return;
        }

        const row = button.closest('tr[data-id]');

        if (!row) {
            return;
        }

        if (button.dataset.action === 'view') {
            showBooking(row);
        }

        if (button.dataset.action === 'edit-status') {
            const form = row.querySelector('[data-status-form]');

            if (form) {
                form.hidden = !form.hidden;
            }
        }
    });

    /* ========================================
       EVENT LISTENERS
    ======================================== */

    searchInput.addEventListener('input', filterBookings);

    statusFilter.addEventListener('change', filterBookings);

    resetButton.addEventListener('click', () => {
        searchInput.value = '';
        statusFilter.value = 'all';

        filterBookings();
    });

    document
        .getElementById('closeModalButton')
        .addEventListener('click', closeModal);

    document
        .getElementById('modalCloseButton')
        .addEventListener('click', closeModal);

    viewModal.addEventListener('click', event => {
        if (event.target === viewModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !viewModal.hidden) {
            closeModal();
        }
    });

    /* INITIAL FILTER */
    filterBookings();
});
</script>

</body>
</html>
