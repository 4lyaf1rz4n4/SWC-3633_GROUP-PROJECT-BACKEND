<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/customer-dashboard.css') }}">

    <style>
        /* Only additional styles for the booking management content */
        .booking-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 36px;
        }

        .booking-stat {
            min-width: 0;
            padding: 22px;
            background: #fff;
            border: 1px solid #e8edf2;
            border-radius: 16px;
        }

        .booking-stat .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: #718096;
            font-size: 12px;
        }

        .booking-stat .stat-value {
            margin: 16px 0 7px;
            color: #102a43;
            font-size: 30px;
            font-weight: 700;
        }

        .booking-stat .stat-note {
            margin: 0;
            color: #8998a8;
            font-size: 11px;
        }

        .booking-panel {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e8edf2;
            border-radius: 16px;
        }

        .booking-panel-heading {
            padding: 24px 24px 0;
        }

        .booking-panel-heading h2 {
            margin: 0 0 7px;
            color: #102a43;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .booking-panel-heading p {
            margin: 0;
            color: #8492a3;
            font-size: 12px;
        }

        .booking-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px 24px;
        }

        .booking-search {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            max-width: 440px;
            min-width: 220px;
            padding: 0 14px;
            border: 1px solid #e0e7ee;
            border-radius: 10px;
            background: #fff;
            color: #8797a8;
        }

        .booking-search input {
            width: 100%;
            min-width: 0;
            height: 43px;
            border: 0;
            outline: none;
            background: transparent;
            color: #243b53;
            font: inherit;
            font-size: 12px;
        }

        .booking-filter {
            min-height: 43px;
            padding: 0 35px 0 13px;
            border: 1px solid #e0e7ee;
            border-radius: 10px;
            background: #fff;
            color: #486581;
            font: inherit;
            font-size: 12px;
            outline: none;
        }

        .booking-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .booking-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        .booking-table thead {
            background: #f5f8fb;
        }

        .booking-table th {
            padding: 14px 18px;
            color: #718096;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            border-top: 1px solid #edf1f5;
            border-bottom: 1px solid #e6edf3;
        }

        .booking-table td {
            padding: 17px 18px;
            color: #52677b;
            font-size: 12px;
            border-bottom: 1px solid #edf1f5;
            vertical-align: middle;
        }

        .booking-table tbody tr:hover {
            background: #f8fbfd;
        }

        .booking-id {
            color: #173b5c !important;
            font-weight: 700;
        }

        .booking-customer {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .booking-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 33px;
            height: 33px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eaf2f8;
            color: #315a7d;
            font-size: 10px;
            font-weight: 700;
        }

        .booking-customer-name {
            color: #243b53;
            font-weight: 600;
        }

        .booking-event-name {
            color: #486581;
            font-weight: 500;
        }

        .booking-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .booking-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .booking-status.pending {
            color: #986b0b;
            background: #fff5df;
        }

        .booking-status.approved {
            color: #277449;
            background: #e7f6ed;
        }

        .booking-status.rejected {
            color: #b33e49;
            background: #fdebec;
        }

        .booking-status.cancelled {
            color: #64748b;
            background: #edf1f5;
        }

        .booking-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .booking-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid #e0e8ef;
            border-radius: 9px;
            background: #fff;
            color: #315a7d;
            cursor: pointer;
            transition: .2s;
        }

        .booking-action:hover {
            background: #eaf2f8;
        }

        .booking-action.approve {
            color: #277449;
        }

        .booking-action.reject,
        .booking-action.cancel {
            color: #b33e49;
        }

        .booking-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 17px 24px;
            color: #8492a3;
            font-size: 11px;
        }

        .booking-reset {
            padding: 9px 13px;
            border: 1px solid #dce6ef;
            border-radius: 9px;
            background: #fff;
            color: #315473;
            font: inherit;
            cursor: pointer;
        }

        .booking-reset:hover {
            background: #eef5fa;
        }

        .booking-empty {
            padding: 45px 20px !important;
            text-align: center;
            color: #8292a3 !important;
            white-space: normal;
        }

        /* Modal follows the same soft navy-blue theme */
        .booking-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(7, 26, 43, .48);
            backdrop-filter: blur(4px);
        }

        .booking-modal[hidden] {
            display: none !important;
        }

        .booking-modal-card {
            width: 100%;
            max-width: 460px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 25px;
            border: 1px solid #e2ebf3;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 20px 60px rgba(7, 26, 43, .2);
        }

        .booking-modal-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .booking-modal-heading h2 {
            margin: 0 0 6px;
            color: #102a43;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
        }

        .booking-modal-heading p {
            margin: 0;
            color: #8292a3;
            font-size: 12px;
        }

        .booking-modal-close {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 9px;
            background: #eef4f8;
            color: #315473;
            cursor: pointer;
        }

        .booking-detail-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 0;
            border-bottom: 1px solid #edf2f7;
            font-size: 12px;
        }

        .booking-detail-row span {
            color: #8292a3;
        }

        .booking-detail-row strong {
            color: #243b53;
            text-align: right;
        }

        .booking-modal-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 22px;
        }

        .booking-modal-btn {
            padding: 10px 15px;
            border: 1px solid #dce6ef;
            border-radius: 9px;
            background: #fff;
            color: #315473;
            font: inherit;
            font-size: 12px;
            cursor: pointer;
        }

        .booking-modal-btn.primary {
            border-color: #173b5c;
            background: #173b5c;
            color: #fff;
        }

        .booking-modal-btn.danger {
            border-color: #f2d5d8;
            background: #fff3f3;
            color: #b33e49;
        }

        .booking-toast {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 10000;
            max-width: calc(100vw - 48px);
            padding: 14px 18px;
            border: 1px solid #dce9e1;
            border-radius: 12px;
            background: #fff;
            color: #277449;
            box-shadow: 0 8px 30px rgba(16, 42, 67, .12);
            font-size: 12px;
            opacity: 0;
            pointer-events: none;
            transform: translateY(10px);
            transition: .2s;
        }

        .booking-toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1050px) {
            .booking-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .booking-stats {
                gap: 10px;
            }

            .booking-stat {
                padding: 15px;
            }

            .booking-toolbar {
                align-items: stretch;
                padding: 16px;
            }

            .booking-search {
                min-width: 100%;
                max-width: none;
            }

            .booking-filter {
                width: 100%;
            }

            .booking-panel-heading {
                padding: 20px 16px 0;
            }

            .booking-footer {
                padding: 15px 16px;
            }
        }
    </style>
</head>

<body>

<div class="customer-layout">

    <!-- SAME SIDEBAR STRUCTURE AS CUSTOMER DASHBOARD -->
    <aside class="sidebar">

        <a href="/admin" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">MENU</p>

        <nav class="navigation">
            <a href="/admin" class="nav-link">
                <span>⌂</span> Dashboard
            </a>

            <a href="/admin/events" class="nav-link">
                <span>▦</span> Manage Events
            </a>

            <a href="/admin/venues" class="nav-link">
                <span>⌖</span> Manage Venues
            </a>

            <a href="/bookings" class="nav-link active">
                <span>▤</span> Booking Management
            </a>

            <a href="/admin/users" class="nav-link">
                <span>♙</span> User Management
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <strong>Alya Firzana</strong>
                <span>Admin Account</span>
            </div>
        </div>

    </aside>

    <!-- SAME MAIN CONTENT AND TOPBAR STRUCTURE -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">AEvent / Admin</p>
                <h1>Booking Management</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                Administrator
            </div>
        </header>

        <section class="page-section">

            <div class="page-intro">
                <p class="eyebrow">BOOKING OPERATIONS</p>
                <h2>Manage Bookings</h2>
                <p>Review reservations and track their current status.</p>
            </div>

            <!-- STATISTICS -->
            <section class="booking-stats">

                <article class="booking-stat">
                    <div class="stat-top">
                        All Bookings <span class="stat-icon">▤</span>
                    </div>
                    <h3 class="stat-value" id="bookingTotal">0</h3>
                    <p class="stat-note">Total booking records</p>
                </article>

                <article class="booking-stat">
                    <div class="stat-top">
                        Pending <span class="stat-icon">◷</span>
                    </div>
                    <h3 class="stat-value" id="bookingPending">0</h3>
                    <p class="stat-note">Awaiting a decision</p>
                </article>

                <article class="booking-stat">
                    <div class="stat-top">
                        Approved <span class="stat-icon">✓</span>
                    </div>
                    <h3 class="stat-value" id="bookingApproved">0</h3>
                    <p class="stat-note">Confirmed reservations</p>
                </article>

                <article class="booking-stat">
                    <div class="stat-top">
                        Rejected / Cancelled <span class="stat-icon">×</span>
                    </div>
                    <h3 class="stat-value" id="bookingOther">0</h3>
                    <p class="stat-note">Closed reservations</p>
                </article>

            </section>

            <!-- BOOKINGS TABLE -->
            <section class="booking-panel">

                <div class="booking-panel-heading">
                    <p class="eyebrow">RESERVATION RECORDS</p>
                    <h2>All Bookings</h2>
                    <p>Search, review and manage customer reservations.</p>
                </div>

                <div class="booking-toolbar">

                    <label class="booking-search">
                        <span>⌕</span>
                        <input
                            id="bookingSearch"
                            type="search"
                            placeholder="Search booking, customer or event..."
                            aria-label="Search bookings">
                    </label>

                    <select id="bookingStatusFilter" class="booking-filter"
                            aria-label="Filter booking status">
                        <option value="">All statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>

                </div>

                <div class="booking-table-wrap">
                    <table class="booking-table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Event</th>
                                <th>Date</th>
                                <th>Tickets</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsTable"></tbody>
                    </table>
                </div>

                <div class="booking-footer">
                    <span id="bookingsCount">Showing 0 bookings</span>
                    <button class="booking-reset" id="resetBookings" type="button">
                        ↺ Reset filters
                    </button>
                </div>

            </section>

        </section>

        <!-- SAME FOOTER STRUCTURE AS CUSTOMER DASHBOARD -->
        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>Admin Workspace</span>
        </footer>

    </main>
</div>

<!-- VIEW BOOKING MODAL -->
<div class="booking-modal" id="bookingModal" hidden>
    <section class="booking-modal-card" role="dialog" aria-modal="true"
             aria-labelledby="modalTitle">

        <div class="booking-modal-heading">
            <div>
                <p class="eyebrow">RESERVATION INFORMATION</p>
                <h2 id="modalTitle">Booking Details</h2>
                <p>Review the details of this reservation.</p>
            </div>

            <button type="button" class="booking-modal-close"
                    id="closeBookingModal" aria-label="Close">&times;</button>
        </div>

        <div id="bookingDetails"></div>

        <div class="booking-modal-actions" id="bookingModalActions"></div>
    </section>
</div>

<div class="booking-toast" id="bookingToast" role="status"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * DEMO DATA ONLY.
     * Changes are stored in browser memory, not in the database.
     */
    const bookings = [
        {
            id: 'BKG-001',
            customer: 'Aiman Hakim',
            email: 'aiman@example.com',
            event: 'Digital Innovation Summit',
            date: '2026-10-18',
            tickets: 2,
            status: 'Pending'
        },
        {
            id: 'BKG-002',
            customer: 'Nur Aisyah',
            email: 'aisyah@example.com',
            event: 'Creative Minds Workshop',
            date: '2026-10-24',
            tickets: 1,
            status: 'Approved'
        },
        {
            id: 'BKG-003',
            customer: 'Daniel Lee',
            email: 'daniel@example.com',
            event: 'Digital Innovation Summit',
            date: '2026-10-18',
            tickets: 3,
            status: 'Pending'
        },
        {
            id: 'BKG-004',
            customer: 'Siti Farhana',
            email: 'siti@example.com',
            event: 'Future Leaders Forum',
            date: '2026-11-02',
            tickets: 2,
            status: 'Approved'
        },
        {
            id: 'BKG-005',
            customer: 'Amirul Danish',
            email: 'amirul@example.com',
            event: 'Community Tech Day',
            date: '2026-11-15',
            tickets: 1,
            status: 'Rejected'
        }
    ];

    const $ = id => document.getElementById(id);

    let toastTimer;

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[char]);
    }

    function getInitials(name) {
        return name.split(/\s+/).slice(0, 2)
            .map(part => part.charAt(0)).join('').toUpperCase();
    }

    function statusClass(status) {
        return status.toLowerCase();
    }

    function updateStats() {
        $('bookingTotal').textContent = bookings.length;

        $('bookingPending').textContent =
            bookings.filter(b => b.status === 'Pending').length;

        $('bookingApproved').textContent =
            bookings.filter(b => b.status === 'Approved').length;

        $('bookingOther').textContent =
            bookings.filter(b =>
                ['Rejected', 'Cancelled'].includes(b.status)
            ).length;
    }

    function filteredBookings() {
        const query = $('bookingSearch').value.trim().toLowerCase();
        const status = $('bookingStatusFilter').value;

        return bookings.filter(booking => {
            const matchesQuery = [
                booking.id,
                booking.customer,
                booking.email,
                booking.event,
                booking.date,
                booking.status
            ].some(value => String(value).toLowerCase().includes(query));

            return matchesQuery && (!status || booking.status === status);
        });
    }

    function renderBookings() {
        const list = filteredBookings();

        if (list.length === 0) {
            $('bookingsTable').innerHTML = `
                <tr>
                    <td colspan="7" class="booking-empty">
                        No bookings found. Try another search or reset your filters.
                    </td>
                </tr>`;
        } else {
            $('bookingsTable').innerHTML = list.map(booking => {
                const pending = booking.status === 'Pending';
                const approved = booking.status === 'Approved';

                let actions = `
                    <button class="booking-action" data-action="view"
                            data-id="${escapeHTML(booking.id)}"
                            title="View booking" aria-label="View booking">⌕</button>`;

                if (pending) {
                    actions += `
                        <button class="booking-action approve"
                                data-action="approve"
                                data-id="${escapeHTML(booking.id)}"
                                title="Approve" aria-label="Approve">✓</button>
                        <button class="booking-action reject"
                                data-action="reject"
                                data-id="${escapeHTML(booking.id)}"
                                title="Reject" aria-label="Reject">×</button>`;
                }

                if (approved) {
                    actions += `
                        <button class="booking-action cancel"
                                data-action="cancel"
                                data-id="${escapeHTML(booking.id)}"
                                title="Cancel" aria-label="Cancel">⊘</button>`;
                }

                return `
                    <tr>
                        <td class="booking-id">${escapeHTML(booking.id)}</td>
                        <td>
                            <div class="booking-customer">
                                <span class="booking-avatar">
                                    ${escapeHTML(getInitials(booking.customer))}
                                </span>
                                <span class="booking-customer-name">
                                    ${escapeHTML(booking.customer)}
                                </span>
                            </div>
                        </td>
                        <td><span class="booking-event-name">
                            ${escapeHTML(booking.event)}
                        </span></td>
                        <td>${escapeHTML(booking.date)}</td>
                        <td>${booking.tickets}</td>
                        <td>
                            <span class="booking-status ${statusClass(booking.status)}">
                                ${escapeHTML(booking.status)}
                            </span>
                        </td>
                        <td><div class="booking-actions">${actions}</div></td>
                    </tr>`;
            }).join('');
        }

        $('bookingsCount').textContent =
            `Showing ${list.length} of ${bookings.length} bookings`;

        updateStats();
    }

    function showToast(message, error = false) {
        const toast = $('bookingToast');
        toast.textContent = message;
        toast.style.color = error ? '#b33e49' : '#277449';
        toast.classList.add('show');

        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
    }

    function changeStatus(id, status) {
        const booking = bookings.find(b => b.id === id);
        if (!booking) return;

        const allowed = {
            Pending: ['Approved', 'Rejected'],
            Approved: ['Cancelled'],
            Rejected: [],
            Cancelled: []
        };

        if (!allowed[booking.status].includes(status)) {
            showToast('This booking status cannot be changed that way.', true);
            return;
        }

        booking.status = status;
        renderBookings();
        showToast(`${id} has been ${status.toLowerCase()}.`);

        if (!$('bookingModal').hidden) {
            openDetails(id);
        }
    }

    function detailRow(label, value) {
        return `
            <div class="booking-detail-row">
                <span>${escapeHTML(label)}</span>
                <strong>${escapeHTML(value)}</strong>
            </div>`;
    }

    function openDetails(id) {
        const booking = bookings.find(b => b.id === id);
        if (!booking) return;

        $('modalTitle').textContent = booking.id;

        $('bookingDetails').innerHTML = [
            detailRow('Customer', booking.customer),
            detailRow('Email', booking.email),
            detailRow('Event', booking.event),
            detailRow('Event Date', booking.date),
            detailRow('Tickets', booking.tickets),
            detailRow('Current Status', booking.status)
        ].join('');

        let actions = `
            <button type="button" class="booking-modal-btn"
                    id="closeBookingButton">Close</button>`;

        if (booking.status === 'Pending') {
            actions += `
                <button type="button" class="booking-modal-btn danger"
                        data-modal-action="reject" data-id="${booking.id}">
                    Reject
                </button>
                <button type="button" class="booking-modal-btn primary"
                        data-modal-action="approve" data-id="${booking.id}">
                    Approve
                </button>`;
        } else if (booking.status === 'Approved') {
            actions += `
                <button type="button" class="booking-modal-btn danger"
                        data-modal-action="cancel" data-id="${booking.id}">
                    Cancel Booking
                </button>`;
        }

        $('bookingModalActions').innerHTML = actions;
        $('bookingModal').hidden = false;
    }

    function closeDetails() {
        $('bookingModal').hidden = true;
    }

    $('bookingsTable').addEventListener('click', function (event) {
        const button = event.target.closest('[data-action]');
        if (!button) return;

        const id = button.dataset.id;
        const action = button.dataset.action;

        if (action === 'view') {
            openDetails(id);
            return;
        }

        const statusMap = {
            approve: 'Approved',
            reject: 'Rejected',
            cancel: 'Cancelled'
        };

        const prompts = {
            approve: `Approve booking ${id}?`,
            reject: `Reject booking ${id}?`,
            cancel: `Cancel booking ${id}?`
        };

        if (statusMap[action] &&
            window.confirm(prompts[action])) {
            changeStatus(id, statusMap[action]);
        }
    });

    $('bookingModalActions').addEventListener('click', function (event) {
        if (event.target.closest('#closeBookingButton')) {
            closeDetails();
            return;
        }

        const button = event.target.closest('[data-modal-action]');
        if (!button) return;

        const action = button.dataset.modalAction;
        const id = button.dataset.id;

        const statusMap = {
            approve: 'Approved',
            reject: 'Rejected',
            cancel: 'Cancelled'
        };

        const prompts = {
            approve: `Approve booking ${id}?`,
            reject: `Reject booking ${id}?`,
            cancel: `Cancel booking ${id}?`
        };

        if (statusMap[action] && window.confirm(prompts[action])) {
            changeStatus(id, statusMap[action]);
        }
    });

    $('bookingSearch').addEventListener('input', renderBookings);
    $('bookingStatusFilter').addEventListener('change', renderBookings);

    $('resetBookings').addEventListener('click', function () {
        $('bookingSearch').value = '';
        $('bookingStatusFilter').value = '';
        renderBookings();
        showToast('Filters have been reset.');
    });

    $('closeBookingModal').addEventListener('click', closeDetails);

    $('bookingModal').addEventListener('click', function (event) {
        if (event.target === this) closeDetails();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeDetails();
    });

    renderBookings();
});
</script>

</body>
</html>
