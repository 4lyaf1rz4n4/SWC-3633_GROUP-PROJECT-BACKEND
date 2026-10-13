
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Organiser Dashboard | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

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
            --background: #F7F9FC;
            --green: #267653;
            --red: #B42332;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--background);
            font-size: 14px;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            text-decoration: none;
        }

        /* MAIN LAYOUT */

        .organiser-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 245px;
            min-width: 245px;
            min-height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--border);
            padding: 28px 18px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            padding: 0 10px;
            margin-bottom: 48px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--navy);
            color: var(--white);
            display: grid;
            place-items: center;
        }

        .nav-label,
        .eyebrow {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            color: var(--muted);
        }

        .nav-label {
            padding: 0 12px;
            margin-bottom: 15px;
        }

        .navigation {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #62768A;
            padding: 13px 14px;
            border-radius: 10px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link span:first-child {
            width: 20px;
            flex-shrink: 0;
            text-align: center;
            font-size: 18px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--light-blue);
            color: var(--navy);
        }

        /* ACCOUNT */

        .sidebar-account {
            margin-top: auto;
            padding-top: 18px;
        }

        .sidebar-bottom {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 7px 17px;
            border-bottom: 1px solid var(--border);
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--navy);
            color: var(--white);
            font-weight: 700;
        }

        .admin-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .admin-info strong {
            color: var(--navy);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .admin-info span {
            color: var(--muted);
            font-size: 11px;
        }

        /* LOGOUT */

        .logout-form {
            margin-top: 15px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--white);
            color: var(--navy);
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            transition: .2s;
        }

        .logout-button:hover {
            background: var(--pale-blue);
            border-color: #BCCCDC;
        }

        .logout-icon {
            width: 20px;
            flex-shrink: 0;
            text-align: center;
            font-size: 18px;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 27px 36px 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .topbar h1 {
            color: var(--deep-navy);
            font-size: 25px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #31A779;
        }

        /* MODULE VISIBILITY */

        .module-page {
            display: none;
            animation: fadeIn .25s ease;
        }

        .module-page.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MODULE HEADINGS */

        .module-heading {
            margin-bottom: 24px;
        }

        .module-heading h2 {
            color: var(--navy);
            font-size: 25px;
            margin-bottom: 7px;
            font-family: 'Playfair Display', serif;
        }

        .module-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* CARDS */

        .module-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            min-width: 0;
        }

        .module-card h3 {
            color: var(--navy);
            font-size: 17px;
            margin-bottom: 18px;
        }

        .module-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        /* DASHBOARD WELCOME */

        .welcome-section {
            min-height: 220px;
            background: var(--navy);
            color: var(--white);
            border-radius: 18px;
            padding: 32px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .welcome-section .eyebrow {
            color: #B9D5EB;
            margin-bottom: 14px;
        }

        .welcome-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(25px, 3vw, 34px);
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .welcome-section h2 span {
            color: #B9D5EB;
        }

        .welcome-description {
            color: #D9E5EF;
            max-width: 500px;
            line-height: 1.8;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .welcome-decoration {
            width: 145px;
            height: 145px;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 50%;
            display: grid;
            place-items: center;
            margin-right: 15px;
            position: relative;
        }

        .welcome-decoration::before {
            content: '';
            position: absolute;
            width: 112px;
            height: 112px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 50%;
        }

        .welcome-decoration span {
            font-family: 'Playfair Display', serif;
            font-size: 45px;
            color: var(--light-blue);
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card {
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            background: var(--white);
            border-radius: 14px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(16,42,67,.05);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            color: #718398;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--pale-blue);
            color: var(--navy);
            font-size: 18px;
        }

        .stat-card h3 {
            font-size: 27px;
            color: var(--navy);
            margin: 15px 0 6px;
            overflow-wrap: anywhere;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        /* BUTTONS */

        .primary-btn,
        .secondary-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border-radius: 9px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .primary-btn {
            background: var(--navy);
            color: var(--white);
            border: 1px solid var(--navy);
        }

        .primary-btn:hover {
            background: var(--deep-navy);
            transform: translateY(-1px);
        }

        .welcome-section .primary-btn {
            background: var(--white);
            color: var(--navy);
            border-color: var(--white);
        }

        .welcome-section .primary-btn:hover {
            background: var(--light-blue);
        }

        .secondary-btn {
            background: var(--white);
            color: var(--navy);
            border: 1px solid var(--border);
        }

        .secondary-btn:hover {
            background: var(--pale-blue);
        }

        /* FORMS */

        .module-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--white);
            color: var(--text);
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(16,42,67,.08);
        }

        .form-group textarea {
            min-height: 105px;
            resize: vertical;
        }

        /* TABLES */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .module-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 580px;
        }

        .module-table th,
        .module-table td {
            padding: 15px 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        .module-table th {
            background: var(--pale-blue);
            color: var(--navy);
            font-weight: 700;
        }

        .module-table td {
            color: var(--text);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: var(--light-blue);
            color: var(--navy);
            font-size: 11px;
            font-weight: 600;
        }

        /* EMPTY STATES */

        .empty-state {
            padding: 30px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .empty-state strong {
            display: block;
            color: var(--navy);
            margin-bottom: 8px;
            font-size: 15px;
        }

        /* REPORTS AND PROFILE */

        .profile-avatar {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light-blue);
            color: var(--navy);
            border-radius: 50%;
            font-size: 25px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .report-item {
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
        }

        .report-item:last-child {
            border-bottom: none;
        }

        .report-item strong {
            display: block;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .report-item span {
            color: var(--muted);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .form-message {
            display: none;
            padding: 12px;
            margin-top: 16px;
            border-radius: 9px;
            background: var(--pale-blue);
            color: var(--navy);
            font-size: 12px;
            line-height: 1.7;
        }

        /* FOOTER */

        .page-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: #8A9BAD;
            font-size: 10px;
            padding: 25px 2px 0;
        }

        /* ADDITIONAL ORGANISER MODULES */
        .availability-track {height:9px;background:var(--pale-blue);border-radius:30px;overflow:hidden;min-width:110px;}
        .availability-fill {height:100%;background:var(--navy);border-radius:30px;}
        .availability-meta {display:flex;justify-content:space-between;gap:12px;margin-top:7px;font-size:11px;color:var(--muted);}
        .schedule-time {font-weight:700;color:var(--navy);}
        .module-note {font-size:12px;color:var(--muted);line-height:1.7;margin-bottom:18px;}

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .sidebar {
                width: 215px;
                min-width: 215px;
            }

            .main-content {
                padding: 25px 22px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .organiser-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                min-height: auto;
                padding: 18px;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .brand {
                margin-bottom: 22px;
            }

            .navigation {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .nav-label {
                margin-bottom: 10px;
            }

            .nav-link {
                padding: 11px 10px;
                font-size: 12px;
            }

            .sidebar-account {
                margin-top: 20px;
            }

            .main-content {
                padding: 22px 16px;
            }

            .welcome-section {
                padding: 25px 22px;
            }

            .welcome-decoration {
                display: none;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }

        @media (max-width: 500px) {
            .navigation {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome-section h2 {
                font-size: 26px;
            }

            .stats-grid,
            .module-grid,
            .module-form {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .section-actions {
                align-items: flex-start !important;
                flex-direction: column;
            }

            .page-footer {
                flex-direction: column;
            }

            .module-card {
                padding: 17px;
            }
        }

/* RECENT EVENTS - BOOKING RECORDS STYLE */

.recent-events-section {
    margin-top: 24px;
    padding: 24px;
    background: #FFFFFF;
    border: 1px solid #E5ECF2;
    border-radius: 16px;
}

.recent-events-section .booking-records-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}

.recent-events-section .booking-records-header h3 {
    margin: 0;
    color: #102A43;
    font-size: 19px;
    font-weight: 700;
}

.recent-events-section .booking-records-header p {
    margin: 5px 0 0;
    color: #8293A5;
    font-size: 13px;
}

.recent-events-section .booking-view-all {
    color: #102A43;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}

.recent-events-section .booking-records-list {
    display: flex;
    flex-direction: column;
}

.recent-events-section .booking-record-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 17px 0;
    border-bottom: 1px solid #EDF1F5;
}

.recent-events-section .booking-record-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.recent-events-section .booking-record-details {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.recent-events-section .booking-record-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #EEF5FA;
    color: #102A43;
}

.recent-events-section .booking-record-info {
    min-width: 0;
}

.recent-events-section .booking-record-info h4 {
    margin: 0 0 5px;
    color: #102A43;
    font-size: 14px;
    font-weight: 650;
    overflow-wrap: anywhere;
}

.recent-events-section .booking-record-info p {
    margin: 0;
    color: #8293A5;
    font-size: 12px;
    line-height: 1.5;
}

.recent-events-section .booking-record-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 7px;
    flex-shrink: 0;
}

.recent-events-section .recent-status {
    padding: 5px 10px;
    border-radius: 20px;
    background: #EEF2F6;
    color: #526579;
    font-size: 11px;
    font-weight: 650;
    white-space: nowrap;
}

.recent-events-section .status-published {
    background: #E8F7EF;
    color: #217548;
}

.recent-events-section .status-draft {
    background: #FFF4D9;
    color: #956A10;
}

.recent-events-section .status-cancelled {
    background: #FDECEC;
    color: #B42318;
}

.recent-events-section .booking-record-tickets {
    color: #8293A5;
    font-size: 11px;
    white-space: nowrap;
}

.recent-events-section .booking-record-empty {
    padding: 24px 0;
    color: #8293A5;
    font-size: 13px;
    text-align: center;
}

.recent-events-section .booking-record-empty p {
    margin: 0;
}

@media (max-width: 600px) {
    .recent-events-section {
        padding: 17px;
    }

    .recent-events-section .booking-record-row {
        align-items: flex-start;
        gap: 10px;
    }

    .recent-events-section .booking-record-meta {
        max-width: 120px;
        text-align: right;
    }

    .recent-events-section .booking-record-tickets {
        white-space: normal;
        line-height: 1.5;
    }
}


    </style>
</head>

<body>

<div class="organiser-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <a href="{{ url('/organiser') }}" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">ORGANISER WORKSPACE</p>

        <nav class="navigation">

            <a href="#dashboard" class="nav-link active" data-page="dashboard">
                <span>⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ url('/events') }}" class="nav-link" data-page="my-events">
                <span>▣</span>
                <span>My Events</span>
            </a>

            <a href="#create-event" class="nav-link" data-page="create-event">
                <span>＋</span>
                <span>Create Event</span>
            </a>

            <a href="#event-schedule" class="nav-link" data-page="event-schedule">
                <span>◷</span>
                <span>Event Schedule</span>
            </a>

            <a href="#ticket-availability" class="nav-link" data-page="ticket-availability">
                <span>◫</span>
                <span>Ticket Availability</span>
            </a>

            <a href="{{ url('/bookings') }}" class="nav-link" data-page="bookings">
                <span>▤</span>
                <span>Bookings &amp; Tickets</span>
            </a>

            <a href="#reports-profile" class="nav-link" data-page="reports-profile">
                <span>▥</span>
                <span>Reports &amp; Profile</span>
            </a>

        </nav>

        {{-- ACCOUNT AND LOGOUT --}}
        <div class="sidebar-account">

            <div class="sidebar-bottom">

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 1)) }}
                </div>

                <div class="admin-info">
                    <strong>{{ auth()->user()->name ?? 'Organiser' }}</strong>
                    <span>Organiser Account</span>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf

                <button type="submit" class="logout-button">
                    <span class="logout-icon">↪</span>
                    <span>Logout</span>
                </button>
            </form>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div>
                <p class="breadcrumb">AEvent / Organiser</p>
                <h1 id="page-title">Organiser Dashboard</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span>Organiser Workspace</span>
            </div>

        </header>

        {{-- DASHBOARD --}}
        <section class="module-page active" id="page-dashboard">

            <div class="welcome-section">

                <div>
                    <p class="eyebrow">ORGANISER WORKSPACE</p>

                    <h2>
                        Welcome back,<br>
                        <span>{{ auth()->user()->name ?? 'Organiser' }}</span>
                    </h2>

                    <p class="welcome-description">
                        Manage your events, monitor ticket sales and keep track
                        of your bookings from one organised workspace.
                    </p>

                    <button type="button" class="primary-btn"
                            onclick="showPage('create-event')">
                        + Create New Event
                    </button>
                </div>

                <div class="welcome-decoration">
                    <span>A</span>
                </div>

            </div>

            {{-- STATISTICS --}}
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <span>Total Events</span>
                        <span class="stat-icon">▣</span>
                    </div>
                    <h3 id="total-events">{{ $totalEvents }}</h3>
                    <p>Events created by you</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span>Upcoming Events</span>
                        <span class="stat-icon">◷</span>
                    </div>
                    <h3 id="upcoming-events">{{ $upcomingEventsCount }}</h3>
                    <p>Scheduled future events</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span>Tickets Sold</span>
                        <span class="stat-icon">▤</span>
                    </div>
                    <h3 id="tickets-sold"> {{ number_format($ticketsSold) }}</h3>
                    <p>Total tickets sold</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span>Total Revenue</span>
                        <span class="stat-icon">RM</span>
                    </div>
                    <h3 id="total-revenue">RM {{ number_format($totalRevenue, 2) }}</h3>
                    <p>Revenue from ticket sales</p>
                </div>

            </div>

            <div class="module-card">

                <div class="section-actions"
                     style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px;">

                    <div>
                        <h3 style="margin-bottom:6px;">Recent Events</h3>
                        <p style="font-size:12px; color:var(--muted);">
                            A quick overview of your events.
                        </p>
                    </div>

                    <button type="button" class="secondary-btn"
                            onclick="showPage('my-events')">
                        View All Events
                    </button>

                </div>

                
{{-- RECENT EVENTS --}}
<div class="booking-records-section recent-events-section">

    <div class="booking-records-header">
        <div>
            <h3>Recent Events</h3>
            <p>Your latest event activities</p>
        </div>

       
    </div>

    <div class="booking-records-list">

        @forelse(($myEvents ?? collect())->take(5) as $event)

            <div class="booking-record-row">

                <div class="booking-record-details">
                    <div class="booking-record-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>

                    <div class="booking-record-info">
                        <h4>{{ $event->event_name }}</h4>

                        <p>
                            {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            <span>&middot;</span>
                            {{ $event->category ?: 'General Event' }}
                        </p>
                    </div>
                </div>

                <div class="booking-record-meta">
                    <span class="recent-status
                        {{ strtolower($event->status) === 'published' ? 'status-published' : '' }}
                        {{ strtolower($event->status) === 'draft' ? 'status-draft' : '' }}
                        {{ strtolower($event->status) === 'cancelled' ? 'status-cancelled' : '' }}">
                        {{ ucfirst($event->status) }}
                    </span>

                    <span class="booking-record-tickets">
                        {{ number_format((int) ($event->available_tickets ?? 0)) }}
                        tickets available
                    </span>
                </div>

            </div>

        @empty

            <div class="booking-record-empty">
                <p>No events to display yet.</p>
            </div>

        @endforelse

    </div>

</div>


            </div>

        </section>

        {{-- MY EVENTS --}}
        <section class="module-page" id="page-my-events">

            <div class="module-heading">
                <h2>My Events</h2>
                <p>View and manage the events you organise.</p>
            </div>

            <div class="module-card">

                <div class="section-actions"
                     style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">

                    <h3 style="margin:0;">Event List</h3>

                    <button type="button" class="primary-btn"
                            onclick="showPage('create-event')">
                        + Create Event
                    </button>

                </div>

                <div class="table-wrap">
                    <table class="module-table">

                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Category</th>
                                <th>Event Date</th>
                                <th>Ticket Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                      
<tbody id="my-events-table">
    @forelse ($myEvents as $event)
        <tr>
            <td>{{ $event->event_name }}</td>
            <td>{{ $event->category ?? 'Not specified' }}</td>
            <td>{{ $event->event_date }}</td>
            <td>RM {{ number_format($event->ticket_price, 2) }}</td>
            
<td>
    <span class="status-badge">
        {{ ucfirst($event->status) }}
    </span>
</td>

<td>
    <div style="display:flex; align-items:center; gap:8px;">

     <div style="display:flex; align-items:center; gap:8px;">

                  <button type="button" 
        onclick="openViewModal({{ $event->id }})"
        class="secondary-btn" 
        style="padding: 7px 10px; cursor: pointer; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 4px;">
    View
</button>

<button type="button" 
        onclick="openEditModal({{ $event->id }})"
        class="primary-btn" 
        style="padding: 7px 10px; cursor: pointer; background: #1e293b; color: white; border: none; border-radius: 4px;">
    Edit
</button>

                   

        {{-- DELETE EVENT --}}
        <form action="{{ route('organiser.manage-events.destroy', $event->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this event?');"
              style="display:inline;">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="secondary-btn"
                    style="padding:7px 10px; color:#B42332; border-color:#F0C6CB;">
                Delete
            </button>
        </form>

    </div>
</td>

        </tr>
    @empty
        <tr>
            <td colspan="6">
                <div class="empty-state">
                    <strong>No events found</strong>
                    Create your first event to see it here.
                </div>
            </td>
        </tr>
    @endforelse
</tbody>


                    </table>
                </div>

            </div>

        </section>


{{-- VIEW / EDIT EVENT MODAL --}}
<div id="event-modal"
     style="display:none; position:fixed; inset:0; z-index:9999;
            background:rgba(7,26,43,.6); padding:20px;
            align-items:center; justify-content:center; overflow-y:auto;">

    <div style="background:#FFFFFF; width:100%; max-width:720px;
                max-height:90vh; overflow-y:auto; border-radius:16px;
                padding:28px;">

        <div style="display:flex; justify-content:space-between;
                    align-items:center; gap:12px; margin-bottom:24px;">

            <div>
                <h2 id="event-modal-title"
                    style="color:#102A43; font-size:22px;">
                    Event Details
                </h2>

                <p style="color:#8293A5; font-size:12px; margin-top:6px;">
                    View or update your event information.
                </p>
            </div>

            <button type="button"
                    onclick="closeEventModal()"
                    aria-label="Close modal"
                    style="border:0; background:#EEF5FA; color:#102A43;
                           border-radius:9px; width:36px; height:36px;
                           font-size:20px;">
                &times;
            </button>
        </div>

        <form id="edit-event-form" method="POST" class="module-form">

            @csrf
            @method('PUT')

            <div class="form-group full-width">
                <label for="modal_event_name">Event Name *</label>
                <input type="text" id="modal_event_name"
                       name="event_name" required>
            </div>

            <div class="form-group full-width">
                <label for="modal_description">Description</label>
                <textarea id="modal_description"
                          name="description"></textarea>
            </div>

            <div class="form-group">
                <label for="modal_category">Category</label>
                <select id="modal_category" name="category">
                    <option value="">Select category</option>
                    <option value="Conference">Conference</option>
                    <option value="Workshop">Workshop</option>
                    <option value="Concert">Concert</option>
                    <option value="Seminar">Seminar</option>
                    <option value="Sports">Sports</option>
                    <option value="Exhibition">Exhibition</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="modal_venue_id">Venue *</label>
                <select id="modal_venue_id" name="venue_id" required>
                    <option value="">Select venue</option>

                    @foreach ($venues ?? [] as $venue)
                        <option value="{{ $venue->id }}">
                            {{ $venue->venue_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="modal_event_date">Event Date *</label>
                <input type="date" id="modal_event_date"
                       name="event_date" required>
            </div>

            <div class="form-group">
                <label for="modal_ticket_price">Ticket Price (RM) *</label>
                <input type="number" id="modal_ticket_price"
                       name="ticket_price" min="0" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="modal_start_time">Start Time *</label>
                <input type="time" id="modal_start_time"
                       name="start_time" required>
            </div>

            <div class="form-group">
                <label for="modal_end_time">End Time *</label>
                <input type="time" id="modal_end_time"
                       name="end_time" required>
            </div>

            <div class="form-group">
                <label for="modal_total_tickets">Total Tickets *</label>
                <input type="number" id="modal_total_tickets"
                       name="total_tickets" min="1" required>
            </div>

            <div class="form-group">
                <label for="modal_status">Event Status *</label>
                <select id="modal_status" name="status" required>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="form-group full-width"
                 style="display:flex; flex-direction:row;
                        justify-content:flex-end; gap:10px;">

                <button type="button" class="secondary-btn"
                        onclick="closeEventModal()">
                    Close
                </button>

                <button type="submit" id="save-event-button"
                        class="primary-btn">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>

      
{{-- CREATE EVENT --}}
<section class="module-page" id="page-create-event">

    <div class="module-heading">
        <h2>Create Event</h2>
        <p>Fill in the details to prepare a new event.</p>
    </div>

    <div class="module-card">

        <h3>Event Information</h3>

        <form id="create-event-form"
              class="module-form"
              action="{{ route('organiser.manage-events.store') }}"
              method="POST">

            @csrf

            <div class="form-group full-width">
                <label for="event_name">Event Name *</label>
                <input type="text"
                       id="event_name"
                       name="event_name"
                       value="{{ old('event_name') }}"
                       placeholder="Enter event name"
                       required>
            </div>

            <div class="form-group full-width">
                <label for="event_description">Description *</label>
                <textarea id="event_description"
                          name="description"
                          placeholder="Describe your event"
                          required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="event_category">Category *</label>
                <select id="event_category"
                        name="category"
                        required>
                    <option value="">Select category</option>
                    <option value="Conference" @selected(old('category') === 'Conference')>Conference</option>
                    <option value="Workshop" @selected(old('category') === 'Workshop')>Workshop</option>
                    <option value="Concert" @selected(old('category') === 'Concert')>Concert</option>
                    <option value="Seminar" @selected(old('category') === 'Seminar')>Seminar</option>
                    <option value="Sports" @selected(old('category') === 'Sports')>Sports</option>
                    <option value="Exhibition" @selected(old('category') === 'Exhibition')>Exhibition</option>
                    <option value="Other" @selected(old('category') === 'Other')>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="venue_id">Venue *</label>
                <select id="venue_id" name="venue_id" required>
                    <option value="">Select venue</option>
                    @foreach ($venues ?? [] as $venue)
                        <option value="{{ $venue->id }}"
                            @selected((string) old('venue_id') === (string) $venue->id)>
                            {{ $venue->venue_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="event_date">Event Date *</label>
                <input type="date"
                       id="event_date"
                       name="event_date"
                       value="{{ old('event_date') }}"
                       required>
            </div>

            <div class="form-group">
                <label for="ticket_price">Ticket Price (RM) *</label>
                <input type="number"
                       id="ticket_price"
                       name="ticket_price"
                       min="0"
                       step="0.01"
                       value="{{ old('ticket_price') }}"
                       placeholder="0.00"
                       required>
            </div>

            <div class="form-group">
                <label for="start_time">Start Time *</label>
                <input type="time"
                       id="start_time"
                       name="start_time"
                       value="{{ old('start_time') }}"
                       required>
            </div>

            <div class="form-group">
                <label for="end_time">End Time *</label>
                <input type="time"
                       id="end_time"
                       name="end_time"
                       value="{{ old('end_time') }}"
                       required>
            </div>

            <div class="form-group">
                <label for="total_tickets">Total Tickets *</label>
                <input type="number"
                       id="total_tickets"
                       name="total_tickets"
                       min="1"
                       value="{{ old('total_tickets') }}"
                       placeholder="e.g. 100"
                       required>
            </div>

            <div class="form-group">
                <label for="status">Event Status *</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status') === 'published')>Published</option>
                    <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>

            <div class="form-group full-width">
                <button type="submit" class="primary-btn">
                    Save Event
                </button>
            </div>

        </form>

        <div id="event-form-message"
             class="form-message"
             role="status"></div>

        @if ($errors->any())
            <div class="form-message" role="alert">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="form-message" role="status">
                {{ session('success') }}
            </div>
        @endif

    </div>

</section>


        {{-- EVENT SCHEDULE: READ-ONLY OVERVIEW OF ORGANISER EVENTS --}}
        <section class="module-page" id="page-event-schedule">
            <div class="module-heading">
                <h2>Event Schedule</h2>
                <p>Review dates, times and venues for the events you organise.</p>
            </div>
            <div class="module-card">
                <div class="section-actions" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
                    <h3 style="margin:0;">Scheduled Events</h3>
                    <button type="button" class="primary-btn" onclick="showPage('create-event')">+ Create Event</button>
                </div>
                <p class="module-note">To change an event's date, start time, end time or venue, open My Events and select Edit.</p>
                <div class="table-wrap">
                    <table class="module-table">
                        <thead><tr><th>Event</th><th>Date</th><th>Start Time</th><th>End Time</th><th>Venue</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            @forelse(($myEvents ?? collect())->sortBy('event_date') as $event)
                                <tr>
                                    <td><strong>{{ $event->event_name }}</strong></td>
                                    <td>{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('d M Y') : 'Not set' }}</td>
                                    <td class="schedule-time">{{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('h:i A') : 'Not set' }}</td>
                                    <td class="schedule-time">{{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('h:i A') : 'Not set' }}</td>
                                    <td>{{ $event->venue_id ?? '' }}</td>
                                    <td><span class="status-badge">{{ ucfirst($event->status ?? 'Draft') }}</span></td>
                                    <td><button type="button" class="secondary-btn" onclick="showPage('my-events')">Manage</button></td>
                                </tr>
                            @empty
                                <tr><td colspan="7"><div class="empty-state"><strong>No scheduled events</strong>Create an event to see its schedule here.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- TICKET AVAILABILITY: READ-ONLY OVERVIEW OF ORGANISER EVENTS --}}
        <section class="module-page" id="page-ticket-availability">
            <div class="module-heading">
                <h2>Ticket Availability</h2>
                <p>Monitor ticket capacity and remaining availability for your events.</p>
            </div>
            <div class="module-card">
                <h3>Tickets by Event</h3>
                <p class="module-note">To update ticket capacity, open My Events and select Edit. Availability is based on the latest event data.</p>
                <div class="table-wrap">
                    <table class="module-table">
                        <thead><tr><th>Event</th><th>Total Tickets</th><th>Available</th><th>Booked / Used</th><th>Availability</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            @forelse(($myEvents ?? collect()) as $event)
                                @php
                                    $capacity = max(0, (int) ($event->total_tickets ?? 0));
                                    $remaining = min($capacity, max(0, (int) ($event->available_tickets ?? $capacity)));
                                    $used = $capacity - $remaining;
                                    $percent = $capacity > 0 ? round(($remaining / $capacity) * 100) : 0;
                                @endphp
                                <tr>
                                    <td><strong>{{ $event->event_name }}</strong></td>
                                    <td>{{ number_format($capacity) }}</td>
                                    <td>{{ number_format($remaining) }}</td>
                                    <td>{{ number_format($used) }}</td>
                                    <td>
                                        <div class="availability-track" role="progressbar" aria-label="Available tickets" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="availability-fill" style="width:{{ $percent }}%;"></div>
                                        </div>
                                        <div class="availability-meta"><span>{{ $percent }}% remaining</span></div>
                                    </td>
                                    <td><span class="status-badge">{{ $capacity === 0 ? 'No capacity' : ($remaining === 0 ? 'Sold Out' : 'Available') }}</span></td>
                                    <td><button type="button" class="secondary-btn" onclick="showPage('my-events')">Manage</button></td>
                                </tr>
                            @empty
                                <tr><td colspan="7"><div class="empty-state"><strong>No ticket records</strong>Create an event to view ticket availability here.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- BOOKINGS AND TICKETS --}}
        <section class="module-page" id="page-bookings">

            <div class="module-heading">
                <h2>Bookings &amp; Tickets</h2>
                <p>Review customer bookings and ticket information.</p>
            </div>

            <div class="module-card">

                <h3>Booking Records</h3>

                <div class="table-wrap">
                    <table class="module-table">

                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Event</th>
                                <th>Quantity</th>
                                <th>Booking Status</th>
                            </tr>
                        </thead>


<tbody id="bookings-table">
    @forelse ($bookings as $booking)
        <tr>
            <td>
                <strong>
                    {{ $booking->booking_reference ?: 'BKG-' . $booking->id }}
                </strong>
            </td>

            <td>
                <div>
                    <strong>
                        {{ $booking->customer_name ?? 'Unknown Customer' }}
                    </strong>

                    <br>

                    <small>
                        {{ $booking->customer_email ?? 'No email available' }}
                    </small>
                </div>
            </td>

            <td>
                {{ $booking->event_name }}
            </td>

            <td>
                {{ $booking->quantity }}
            </td>

            <td>
                <span class="status-badge">
                    {{ ucfirst($booking->booking_status) }}
                </span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">
                <div class="empty-state">
                    <strong>No bookings found</strong>
                    <p>
                        Customer bookings will appear here
                        when a booking record is available.
                    </p>
                </div>
            </td>
        </tr>
    @endforelse
</tbody>

                    </table>
                </div>

            </div>

        </section>

        {{-- REPORTS AND PROFILE --}}
        <section class="module-page" id="page-reports-profile">

            <div class="module-heading">
                <h2>Reports &amp; Profile</h2>
                <p>Review event performance and organiser information.</p>
            </div>

            <div class="module-grid">

                {{-- PERFORMANCE REPORT --}}
                <div class="module-card">

                    <h3>Event Performance</h3>

                    <div class="report-item">
                        <strong>Total Events</strong>
                        <span id="report-total-events"> {{ number_format($totalEvents) }} 
                        {{ $totalEvents == 1 ? 'event' : 'events' }}

</span>
                    </div>

                    <div class="report-item">
                        <strong>Tickets Sold</strong>
                        <span id="report-tickets-sold"> {{ number_format($ticketsSold) }}
            {{ $ticketsSold == 1 ? 'ticket' : 'tickets' }}</span>
                    </div>

                    <div class="report-item">
                        <strong>Total Revenue</strong>
                        <span id="report-revenue">RM{{ number_format($totalRevenue, 2) }} </span>
                    </div>

                    <p style="font-size:12px; color:var(--muted); line-height:1.7; margin-top:16px;">
                        Report figures will update after API integration.
                    </p>

                </div>

                {{-- ORGANISER PROFILE --}}
                <div class="module-card">

                    <h3>Organiser Profile</h3>

                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">

                        <div class="profile-avatar">
                            {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 1)) }}
                        </div>

                        <div>
                            <strong style="color:var(--navy); display:block; margin-bottom:6px;">
                                {{ auth()->user()->name ?? 'Organiser' }}
                            </strong>

                            <span style="font-size:12px; color:var(--muted);">
                                Organiser Account
                            </span>
                        </div>

                    </div>

                    <div class="report-item">
                        <strong>Name</strong>
                        <span>{{ auth()->user()->name ?? 'Not available' }}</span>
                    </div>

                    <div class="report-item">
                        <strong>Email</strong>
                        <span>{{ auth()->user()->email ?? 'Not available' }}</span>
                    </div>

                </div>

            </div>

        </section>

        {{-- FOOTER --}}
        <footer class="page-footer">
            <span>© {{ date('Y') }} AEvent. All rights reserved.</span>
            <span>Organiser Workspace</span>
        </footer>

    </main>

</div>

<script>
    /* PAGE NAVIGATION */

    function showPage(page) {
        document.querySelectorAll('.module-page').forEach(section => {
            section.classList.remove('active');
        });

        const selectedPage = document.getElementById('page-' + page);

        if (selectedPage) {
            selectedPage.classList.add('active');
        } else {
            return;
        }

        document.querySelectorAll('.navigation .nav-link').forEach(link => {
            link.classList.toggle('active', link.dataset.page === page);
        });

        const pageTitles = {
            dashboard: 'Organiser Dashboard',
            'my-events': 'My Events',
            'create-event': 'Create Event',
            'event-schedule': 'Event Schedule',
            'ticket-availability': 'Ticket Availability',
            bookings: 'Bookings & Tickets',
            'reports-profile': 'Reports & Profile'
        };

        const titleElement = document.getElementById('page-title');

        if (titleElement) {
            titleElement.textContent = pageTitles[page] || 'Organiser Dashboard';
        }

        const pageNames = {
            dashboard: 'Dashboard',
            'my-events': 'My Events',
            'create-event': 'Create Event',
            'event-schedule': 'Event Schedule',
            'ticket-availability': 'Ticket Availability',
            bookings: 'Bookings & Tickets',
            'reports-profile': 'Reports & Profile'
        };

        const breadcrumb = document.querySelector('.breadcrumb');

        if (breadcrumb) {
            breadcrumb.textContent = 'AEvent / Organiser / ' + pageNames[page];
        }
    }

    /* SIDEBAR CLICK EVENTS */

    document.querySelectorAll('.navigation .nav-link').forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            showPage(this.dataset.page);
        });
    });

const createEventForm = document.getElementById('create-event-form');

if (createEventForm) {
    createEventForm.addEventListener('submit', function(event) {
        const message = document.getElementById('event-form-message');
        const startTime = document.getElementById('start_time').value;
        const endTime = document.getElementById('end_time').value;
        const eventDate = document.getElementById('event_date').value;

        const today = new Date();
        const localToday = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, '0'),
            String(today.getDate()).padStart(2, '0')
        ].join('-');

        if (eventDate < localToday) {
            event.preventDefault();
            message.style.display = 'block';
            message.textContent =
                'Please select today or a future date for your event.';
            return;
        }

        if (endTime <= startTime) {
            event.preventDefault();
            message.style.display = 'block';
            message.textContent =
                'Please select an end time later than the start time.';
            return;
        }

        // Valid form: allow normal POST submission to Laravel.
    });
}

</script>

<!-- MODAL POPUP VIEW EVENT -->
<div id="viewEventModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
    <div style="background: #fff; width: 100%; max-width: 600px; padding: 24px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); position: relative;">
        
        <h2 style="color: #102A43; margin-top: 0; margin-bottom: 20px;">Event Details</h2>
        
        <div id="modalEventContent">
            <!-- Data event akan masuk secara automatik di sini melalui AJAX/JS -->
            <p style="text-align: center; color: #64748b;">Loading...</p>
        </div>

        <div style="text-align: right; margin-top: 24px;">
            <button type="button" onclick="closeViewModal()" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer; font-weight: 500;">Close</button>
        </div>

    </div>
</div>

<!-- SCRIPT JS UNTUK KAWAL POPUP -->
<script>
function openViewModal(eventId) {
    const modal = document.getElementById('viewEventModal');
    const contentDiv = document.getElementById('modalEventContent');
    
    modal.style.display = 'flex';
    contentDiv.innerHTML = '<p style="text-align: center; color: #64748b;">Loading event data...</p>';

    fetch(`/organiser/events/${eventId}/json?t=` + new Date().getTime())
        .then(response => response.json())
        .then(res => {
            // Sokong format sama ada data terus atau dibungkus dalam res.event
            const event = res.event || res; 

            contentDiv.innerHTML = `
                <table style="width: 100%; border-collapse: collapse;">
                    <tr><td style="padding: 8px; font-weight: bold; width: 35%;">Event Name:</td><td style="padding: 8px;">${event.event_name || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Description:</td><td style="padding: 8px;">${event.description || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Category:</td><td style="padding: 8px;">${event.category || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Venue:</td><td style="padding: 8px;">${event.venue ? event.venue.venue_name : 'Not Assigned'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Date:</td><td style="padding: 8px;">${event.event_date || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Ticket Price:</td><td style="padding: 8px;">RM ${event.ticket_price ? parseFloat(event.ticket_price).toFixed(2) : '0.00'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Total Tickets:</td><td style="padding: 8px;">${event.total_tickets || '0'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Status:</td><td style="padding: 8px; text-transform: capitalize;">${event.status || 'N/A'}</td></tr>
                </table>
            `;
        })
        .catch(error => {
            contentDiv.innerHTML = '<p style="color: #dc2626; text-align: center;">Gagal memuatkan data terkini.</p>';
        });
}

function closeViewModal() {
    document.getElementById('viewEventModal').style.display = 'none';
}

fetch(`/organiser/events/${eventId}/json`)
    .then(response => response.json())
    .then(data => {
        contentDiv.innerHTML = `
            <p><strong>Event Name:</strong> ${data.event_name}</p>
            <p><strong>Description:</strong> ${data.description || 'N/A'}</p>
            <p><strong>Category:</strong> ${data.category || 'N/A'}</p>
            <p><strong>Venue:</strong> ${data.venue ? data.venue.venue_name : 'Not Assigned'}</p>
            <p><strong>Date:</strong> ${data.event_date}</p>
            <p><strong>Ticket Price:</strong> RM ${parseFloat(data.ticket_price).toFixed(2)}</p>
            <p><strong>Total Tickets:</strong> ${data.total_tickets}</p>
            <p><strong>Status:</strong> ${data.status}</p>
        `;
    })
    .catch(error => {
        contentDiv.innerHTML = '<div class="text-danger">Failed to load event details.</div>';
    });

function closeViewModal() {
    document.getElementById('viewEventModal').style.display = 'none';
}
</script>

<!-- SCRIPT JS UNTUK KAWAL POPUP VIEW & EDIT -->
<script>
function openViewModal(eventId) {
    const modal = document.getElementById('viewEventModal');
    const contentDiv = document.getElementById('modalEventContent');
    
    modal.style.display = 'flex';
    contentDiv.innerHTML = '<p style="text-align: center; color: #64748b;">Loading event data...</p>';

    fetch(`/organiser/events/${eventId}/json?t=` + new Date().getTime())
        .then(response => response.json())
        .then(res => {
            const event = res.event || res; 

            contentDiv.innerHTML = `
                <table style="width: 100%; border-collapse: collapse;">
                    <tr><td style="padding: 8px; font-weight: bold; width: 35%;">Event Name:</td><td style="padding: 8px;">${event.event_name || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Description:</td><td style="padding: 8px;">${event.description || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Category:</td><td style="padding: 8px;">${event.category || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Venue:</td><td style="padding: 8px;">${event.venue ? event.venue.venue_name : 'Not Assigned'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Date:</td><td style="padding: 8px;">${event.event_date || 'N/A'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Ticket Price:</td><td style="padding: 8px;">RM ${event.ticket_price ? parseFloat(event.ticket_price).toFixed(2) : '0.00'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Total Tickets:</td><td style="padding: 8px;">${event.total_tickets || '0'}</td></tr>
                    <tr><td style="padding: 8px; font-weight: bold;">Status:</td><td style="padding: 8px; text-transform: capitalize;">${event.status || 'N/A'}</td></tr>
                </table>
            `;
        })
        .catch(error => {
            contentDiv.innerHTML = '<p style="color: #dc2626; text-align: center;">Gagal memuatkan data terkini.</p>';
        });
}

function closeViewModal() {
    document.getElementById('viewEventModal').style.display = 'none';
}

function openEditModal(eventId) {
    const modal = document.getElementById('editEventModal');
    const form = document.getElementById('editEventForm');
    
    form.action = `/organiser/events/${eventId}`;
    
    fetch(`/organiser/events/${eventId}/json`)
        .then(response => response.json())
        .then(data => {
            const eventData = data.event || data;
            document.getElementById('edit_event_name').value = eventData.event_name || '';
            document.getElementById('edit_description').value = eventData.description || '';
            document.getElementById('edit_category').value = eventData.category || 'Other';
            document.getElementById('edit_event_date').value = eventData.event_date || '';
            document.getElementById('edit_ticket_price').value = eventData.ticket_price || '';
            document.getElementById('edit_total_tickets').value = eventData.total_tickets || '';
            document.getElementById('edit_status').value = eventData.status || 'draft';
            
            const venueSelect = document.getElementById('edit_venue_id');
            venueSelect.innerHTML = '';
            if (data.venues) {
                data.venues.forEach(venue => {
                    const selected = venue.id == eventData.venue_id ? 'selected' : '';
                    venueSelect.innerHTML += `<option value="${venue.id}" ${selected}>${venue.venue_name}</option>`;
                });
            }

            modal.style.display = 'flex';
        })
        .catch(error => {
            alert('Gagal memuatkan data event untuk dikemaskini.');
        });
}

function closeEditModal() {
    document.getElementById('editEventModal').style.display = 'none';
}
</script>

<!-- MODAL POPUP EDIT EVENT -->
<div id="editEventModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
    <div style="background: #fff; width: 100%; max-width: 650px; padding: 24px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); position: relative; max-height: 90vh; overflow-y: auto;">
        
        <h2 style="color: #102A43; margin-top: 0; margin-bottom: 20px;">Edit Event</h2>
        
        <form id="editEventForm" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Event Name *</label>
                <input type="text" id="edit_event_name" name="event_name" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Description</label>
                <textarea id="edit_description" name="description" rows="3" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;"></textarea>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Category</label>
                <select id="edit_category" name="category" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
                    <option value="Conference">Conference</option>
                    <option value="Workshop">Workshop</option>
                    <option value="Concert">Concert</option>
                    <option value="Seminar">Seminar</option>
                    <option value="Sports">Sports</option>
                    <option value="Exhibition">Exhibition</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Venue *</label>
                <select id="edit_venue_id" name="venue_id" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
                    <!-- Senarai venue akan dimasukkan melalui JavaScript -->
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Event Date *</label>
                <input type="date" id="edit_event_date" name="event_date" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Ticket Price (RM) *</label>
                <input type="number" step="0.01" id="edit_ticket_price" name="ticket_price" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Total Tickets *</label>
                <input type="number" id="edit_total_tickets" name="total_tickets" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 4px; font-weight:bold; font-size:13px;">Status *</label>
                <select id="edit_status" name="status" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div style="text-align: right; display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="closeEditModal()" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer;">Cancel</button>
                <button type="submit" style="padding: 8px 16px; background: #1e293b; color: #fff; border: none; border-radius: 6px; cursor: pointer;">Update Event</button>
            </div>
        </form>

    </div>
</div>

</body>
</html>
