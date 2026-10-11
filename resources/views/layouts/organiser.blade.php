
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Organiser') | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<link rel="stylesheet" href="{{ asset('css/organiser.css') }}?v=2">
</head>
<body>

<div class="app-shell">

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('organiser.dashboard') }}" class="brand">
            <span class="brand-icon"><i class="fa-solid fa-calendar-check"></i></span>
            <span>AEvent<small>EVENT MANAGEMENT</small></span>
        </a>

        <div class="sidebar-label">WORKSPACE</div>

        <nav class="sidebar-nav">
            <a href="{{ route('organiser.dashboard') }}"
               class="{{ request()->routeIs('organiser.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('organiser.events') }}"
               class="{{ request()->routeIs('organiser.events') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar"></i>
                <span>Manage Events</span>
            </a>

            <a href="{{ route('organiser.venues') }}"
               class="{{ request()->routeIs('organiser.venues') ? 'active' : '' }}">
                <i class="fa-solid fa-location-dot"></i>
                <span>Manage Venues</span>
            </a>

            <a href="{{ route('organiser.bookings') }}"
               class="{{ request()->routeIs('organiser.bookings') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket"></i>
                <span>Manage Bookings</span>
            </a>
        </nav>

        <div class="sidebar-label">ACCOUNT</div>

        <nav class="sidebar-nav">
            <a href="{{ route('organiser.profile') }}"
               class="{{ request()->routeIs('organiser.profile') ? 'active' : '' }}">
                <i class="fa-regular fa-user"></i>
                <span>My Profile</span>
            </a>

            <a href="#" id="logoutBtn">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Sign Out</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="mini-avatar">O</div>
            <div class="user-mini">
                <strong id="sidebarUserName">Organiser</strong>
                <span>Organiser / Staff</span>
            </div>
            <i class="fa-solid fa-ellipsis"></i>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="icon-btn menu-toggle" id="menuToggle"
                    aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="breadcrumb">
                <span>AEvent</span>
                <i class="fa-solid fa-chevron-right"></i>
                <strong>@yield('breadcrumb', 'Dashboard')</strong>
            </div>

            <div class="topbar-right">
                <span class="role-pill">
                    <i class="fa-solid fa-shield-halved"></i>
                    Organiser
                </span>

                <a href="{{ route('organiser.profile') }}"
                   class="top-avatar" title="My Profile">O</a>
            </div>
        </header>

        <section class="page-content">
            @yield('content')
        </section>
    </main>
</div>

<div class="toast-container" id="toastContainer"></div>

<div class="modal-overlay" id="appModal" aria-hidden="true">
    <div class="modal-card">
        <div class="modal-header">
            <h3 id="modalTitle">Confirmation</h3>
            <button class="icon-btn" data-close-modal aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer" id="modalFooter"></div>
    </div>
</div>

<script src="{{ asset('js/organiser.js') }}"></script>
@stack('scripts')

</body>
</html>
