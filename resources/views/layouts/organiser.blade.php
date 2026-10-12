<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Organiser Workspace') | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="{{ asset('css/organiser-workspace.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @stack('styles')
</head>

<body>

<div class="app-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <a href="{{ url('/organiser') }}" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">WORKSPACE</p>

        <nav class="navigation">

            <a href="{{ url('/organiser') }}"
               class="nav-link {{ request()->is('organiser') ? 'active' : '' }}">
                <span class="nav-icon">
                    <i class="fa-solid fa-chart-pie"></i>
                </span>
                Dashboard
            </a>

            <a href="{{ url('/organiser/manage-events') }}"
               class="nav-link {{ request()->is('organiser/manage-events*') || request()->is('organiser/events*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <i class="fa-regular fa-calendar-days"></i>
                </span>
                Manage Events
            </a>

            <a href="{{ url('/organiser/venues') }}"
               class="nav-link {{ request()->is('organiser/venues*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <i class="fa-solid fa-building"></i>
                </span>
                Venues
            </a>

            <a href="{{ url('/organiser/bookings') }}"
               class="nav-link {{ request()->is('organiser/bookings*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <i class="fa-solid fa-ticket"></i>
                </span>
                Event Bookings
            </a>

            <a href="{{ url('/organiser/profile') }}"
               class="nav-link {{ request()->is('organiser/profile*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <i class="fa-regular fa-user"></i>
                </span>
                My Profile
            </a>

        </nav>

        <div class="sidebar-spacer"></div>

        {{-- ORGANISER ACCOUNT --}}
        <div class="sidebar-bottom">

            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 1)) }}
            </div>

            <div class="admin-info">
                <strong>
                    {{ auth()->user()->name ?? 'Organiser' }}
                </strong>
                <span>Event Organiser</span>
            </div>

        </div>

        {{-- LOGIN / LOGOUT --}}
        @if(auth()->check() && Route::has('logout'))

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="sidebar-logout-form">

                @csrf

                <button type="submit"
                        class="sidebar-logout-button"
                        onclick="return confirm('Are you sure you want to log out?')">

                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>

                </button>
            </form>

        @elseif(Route::has('login'))

            <a href="{{ route('login') }}"
               class="sidebar-logout-button">

                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Login</span>

            </a>

        @endif

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div>
                <p class="breadcrumb">
                    Workspace / Organiser
                </p>

                <h1>
                    @yield('breadcrumb', 'Dashboard')
                </h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span class="admin-label">Organiser</span>
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        @yield('content')

        {{-- FOOTER --}}
        <footer class="page-footer">
            <span>© {{ date('Y') }} AEvent. All rights reserved.</span>
            <span>Organiser Workspace</span>
        </footer>

    </main>

</div>

@stack('scripts')

</body>
</html>