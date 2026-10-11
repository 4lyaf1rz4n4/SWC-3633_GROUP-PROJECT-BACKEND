
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organiser Dashboard | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Reuse the exact Customer Dashboard stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/customer-dashboard.css') }}">
</head>
<body>

<div class="customer-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <a href="/organiser" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">ORGANISER MENU</p>

        <nav class="navigation">
            <a href="#dashboard" class="nav-link active" data-page="dashboard">
                <span>⌂</span> Dashboard
            </a>

            <a href="#events" class="nav-link" data-page="events">
                <span>▦</span> My Events
            </a>

            <a href="#venues" class="nav-link" data-page="venues">
                <span>⌖</span> Venues
            </a>

            <a href="#bookings" class="nav-link" data-page="bookings">
                <span>▤</span> Bookings
            </a>

            <a href="#profile" class="nav-link" data-page="profile">
                <span>♙</span> My Profile
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <strong>Alya Firzana</strong>
                <span>Organiser Account</span>
            </div>
        </div>
    </aside>


    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div>
                <p class="breadcrumb">AEvent / Organiser</p>
                <h1 id="pageTitle">Dashboard</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                Organiser
            </div>
        </header>


        {{-- ==================================================
             DASHBOARD
        ================================================== --}}
        <section class="page-section" id="dashboard">

            <section class="welcome-section">
                <div class="welcome-content">
                    <p class="eyebrow">YOUR ORGANISER WORKSPACE</p>

                    <h2>Bring your events<br>to <span>life.</span></h2>

                    <p class="welcome-description">
                        Create memorable experiences, manage your venues
                        and keep track of all your bookings in one place.
                    </p>

                    <button class="primary-button" data-go="events">
                        Create an Event <span>→</span>
                    </button>
                </div>

                <div class="welcome-decoration">
                    <span>A</span>
                </div>
            </section>


            {{-- STATISTICS --}}
            <section class="stats-grid">

                <article class="stat-card">
                    <div class="stat-top">
                        Total Events
                        <span class="stat-icon">▦</span>
                    </div>

                    <h3 id="dashEventCount">4</h3>
                    <p>Events in your workspace</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        Total Bookings
                        <span class="stat-icon">▤</span>
                    </div>

                    <h3 id="dashBookingCount">128</h3>
                    <p>Across all event records</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        Available Venues
                        <span class="stat-icon">⌖</span>
                    </div>

                    <h3 id="dashVenueCount">6</h3>
                    <p>Venue records available</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        Pending Bookings
                        <span class="stat-icon">◷</span>
                    </div>

                    <h3 id="dashPendingCount">3</h3>
                    <p>Require your attention</p>
                </article>

            </section>


            {{-- UPCOMING EVENTS --}}
            <div class="section-heading">
                <div>
                    <p class="eyebrow">YOUR EVENT SCHEDULE</p>
                    <h2>Upcoming Events</h2>
                    <p>Keep track of your upcoming activities.</p>
                </div>

                <button class="text-button" data-go="events">
                    View all →
                </button>
            </div>

            <div class="event-grid" id="featuredEvents"></div>


            {{-- RECENT BOOKINGS --}}
            <div class="section-heading">
                <div>
                    <p class="eyebrow">BOOKING ACTIVITY</p>
                    <h2>Recent Bookings</h2>
                    <p>Review the latest booking requests.</p>
                </div>

                <button class="text-button" data-go="bookings">
                    View bookings →
                </button>
            </div>

            <div class="booking-list" id="dashboardBookings"></div>

        </section>


        {{-- ==================================================
             MY EVENTS
        ================================================== --}}
        <section class="page-section" id="events" hidden>

            <div class="page-intro">
                <p class="eyebrow">EVENT MANAGEMENT</p>
                <h2>My Events</h2>
                <p>Create, search and manage your event listings.</p>
            </div>

            <div class="section-heading">
                <div>
                    <p class="eyebrow">YOUR COLLECTION</p>
                    <h2>All Events</h2>
                </div>

                <button class="primary-button" id="showCreateEvent">
                    + Create Event
                </button>
            </div>

            <div class="toolbar">
                <label class="search-box">
                    <span>⌕</span>
                    <input type="search" id="eventSearch"
                           placeholder="Search event or location...">
                </label>

                <select id="categoryFilter">
                    <option value="All">All Categories</option>
                    <option value="Music">Music</option>
                    <option value="Technology">Technology</option>
                    <option value="Business">Business</option>
                    <option value="Arts">Arts</option>
                    <option value="Lifestyle">Lifestyle</option>
                </select>
            </div>

            <div class="category-list" id="categoryButtons">
                <button class="category-button active" data-category="All">All Events</button>
                <button class="category-button" data-category="Music">Music</button>
                <button class="category-button" data-category="Technology">Technology</button>
                <button class="category-button" data-category="Business">Business</button>
                <button class="category-button" data-category="Arts">Arts</button>
                <button class="category-button" data-category="Lifestyle">Lifestyle</button>
            </div>

            <div class="event-grid" id="allEvents"></div>

            <div class="empty-state" id="eventEmpty" hidden>
                <div class="empty-icon">⌕</div>
                <strong>No events found</strong>
                <p>Try another search term or category.</p>
            </div>

        </section>


        {{-- ==================================================
             VENUES
        ================================================== --}}
        <section class="page-section" id="venues" hidden>

            <div class="page-intro">
                <p class="eyebrow">VENUE MANAGEMENT</p>
                <h2>Explore Venues</h2>
                <p>Review venue details and associated event listings.</p>
            </div>

            <div class="toolbar">
                <label class="search-box">
                    <span>⌕</span>
                    <input type="search" id="venueSearch"
                           placeholder="Search venue or location...">
                </label>
            </div>

            <div class="event-grid" id="venueGrid"></div>

            <div class="empty-state" id="venueEmpty" hidden>
                <div class="empty-icon">⌖</div>
                <strong>No venues found</strong>
                <p>Try searching with another venue or location.</p>
            </div>

        </section>


        {{-- ==================================================
             BOOKINGS
        ================================================== --}}
        <section class="page-section" id="bookings" hidden>

            <div class="page-intro">
                <p class="eyebrow">BOOKING MANAGEMENT</p>
                <h2>Event Bookings</h2>
                <p>Review booking records and update their statuses.</p>
            </div>

            <div class="category-list">
                <button class="category-button active"
                        data-booking-filter="All">All Bookings</button>

                <button class="category-button"
                        data-booking-filter="Confirmed">Confirmed</button>

                <button class="category-button"
                        data-booking-filter="Pending">Pending</button>

                <button class="category-button"
                        data-booking-filter="Cancelled">Cancelled</button>
            </div>

            <div class="booking-list" id="allBookings"></div>

            <div class="empty-state" id="bookingEmpty" hidden>
                <div class="empty-icon">▤</div>
                <strong>No bookings to display</strong>
                <p>There are no booking records in this category.</p>
            </div>

        </section>


        {{-- ==================================================
             PROFILE
        ================================================== --}}
        <section class="page-section" id="profile" hidden>

            <div class="page-intro">
                <p class="eyebrow">ACCOUNT MANAGEMENT</p>
                <h2>My Profile</h2>
                <p>Manage your organiser account information.</p>
            </div>

            <div class="venue-card profile-card">
                <div class="admin-avatar profile-avatar">A</div>

                <p class="eyebrow">ORGANISER ACCOUNT</p>
                <h2 id="profileDisplayName">Alya Firzana</h2>
                <p class="event-location">Organiser</p>

                <form id="profileForm" class="profile-form">

                    <label for="profileName">Full Name</label>
                    <input type="text" id="profileName"
                           value="Alya Firzana" required maxlength="100">

                    <label for="profileEmail">Email Address</label>
                    <input type="email" id="profileEmail"
                           value="alya@example.com" required maxlength="150">

                    <label for="profilePhone">Phone Number</label>
                    <input type="tel" id="profilePhone"
                           placeholder="Enter your phone number" maxlength="25">

                    <button type="submit" class="primary-button">
                        Save Profile
                    </button>

                </form>

                <p class="venue-description">
                    Demo profile only. Changes are kept in this page's
                    current session and are not saved to a database.
                </p>
            </div>

        </section>


        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>Organiser Workspace</span>
        </footer>

    </main>
</div>


{{-- ==================================================
     EVENT DETAILS MODAL
================================================== --}}
<div class="modal-overlay" id="eventModal" hidden>
    <section class="modal-card" role="dialog"
             aria-modal="true" aria-labelledby="modalEventTitle">

        <div class="modal-heading">
            <div>
                <p class="eyebrow">EVENT INFORMATION</p>
                <h2 id="modalEventTitle">Event Details</h2>
            </div>

            <button class="close-button" id="closeEventModal"
                    aria-label="Close">&times;</button>
        </div>

        <div class="modal-category" id="modalCategory"></div>
        <p class="modal-description" id="modalDescription"></p>

        <div class="detail-row">
            <span>Date</span><strong id="modalDate"></strong>
        </div>

        <div class="detail-row">
            <span>Time</span><strong id="modalTime"></strong>
        </div>

        <div class="detail-row">
            <span>Venue</span><strong id="modalVenue"></strong>
        </div>

        <div class="detail-row">
            <span>Location</span><strong id="modalLocation"></strong>
        </div>

        <div class="detail-row">
            <span>Ticket price</span><strong id="modalPrice"></strong>
        </div>

        <div class="detail-row">
            <span>Status</span><strong id="modalStatus"></strong>
        </div>

        <div class="modal-actions">
            <button class="secondary-button" id="modalStatusButton">
                Change Status
            </button>

            <button class="primary-button" id="modalEditButton">
                Edit Event
            </button>
        </div>
    </section>
</div>


{{-- ==================================================
     CREATE / EDIT EVENT MODAL
================================================== --}}
<div class="modal-overlay" id="formModal" hidden>
    <section class="modal-card" role="dialog"
             aria-modal="true" aria-labelledby="formModalTitle">

        <div class="modal-heading">
            <div>
                <p class="eyebrow">EVENT MANAGEMENT</p>
                <h2 id="formModalTitle">Create Event</h2>
            </div>

            <button class="close-button" id="closeFormModal"
                    aria-label="Close">&times;</button>
        </div>

        <form id="eventForm">

            <label for="formTitle">Event Name</label>
            <input type="text" id="formTitle" required maxlength="120"
                   placeholder="Enter event name">

            <label for="formCategory">Category</label>
            <select id="formCategory" required>
                <option value="Music">Music</option>
                <option value="Technology">Technology</option>
                <option value="Business">Business</option>
                <option value="Arts">Arts</option>
                <option value="Lifestyle">Lifestyle</option>
            </select>

            <label for="formDate">Event Date</label>
            <input type="date" id="formDate" required>

            <label for="formTime">Event Time</label>
            <input type="time" id="formTime" required>

            <label for="formVenue">Venue</label>
            <input type="text" id="formVenue" required maxlength="120"
                   placeholder="Enter venue name">

            <label for="formLocation">Location</label>
            <input type="text" id="formLocation" required maxlength="120"
                   placeholder="Enter city or location">

            <label for="formPrice">Ticket Price (RM)</label>
            <input type="number" id="formPrice" required min="0"
                   max="100000" step="0.01" value="0">

            <label for="formDescription">Description</label>
            <textarea id="formDescription" required maxlength="1000"
                      rows="3"
                      placeholder="Describe your event"></textarea>

            <label for="formStatus">Publication Status</label>
            <select id="formStatus">
                <option value="Draft">Draft</option>
                <option value="Published">Published</option>
            </select>

            <div class="modal-actions">
                <button type="button" class="secondary-button"
                        id="cancelEventForm">Cancel</button>

                <button type="submit" class="primary-button">
                    Save Event
                </button>
            </div>

        </form>
    </section>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * FRONTEND DEMO DATA ONLY.
     * No database or API connection is configured.
     */

    let events = [
        {
            id: 1,
            title: 'Digital Innovation Summit',
            category: 'Technology',
            date: '2026-10-18',
            time: '09:00',
            venue: 'Main Convention Hall',
            location: 'Kuala Lumpur',
            price: 120,
            description: 'Discover digital innovation, emerging technologies and ideas from industry speakers.',
            color: 'tech',
            status: 'Published'
        },
        {
            id: 2,
            title: 'Creative Minds Workshop',
            category: 'Arts',
            date: '2026-10-24',
            time: '10:00',
            venue: 'Innovation Studio',
            location: 'Petaling Jaya',
            price: 60,
            description: 'An interactive workshop for exploring creativity, design and new ideas.',
            color: 'arts',
            status: 'Published'
        },
        {
            id: 3,
            title: 'Future Leaders Forum',
            category: 'Business',
            date: '2026-11-02',
            time: '09:30',
            venue: 'Conference Room A',
            location: 'Shah Alam',
            price: 80,
            description: 'A professional forum focusing on leadership, collaboration and business development.',
            color: 'business',
            status: 'Draft'
        },
        {
            id: 4,
            title: 'Midnight Music Festival',
            category: 'Music',
            date: '2026-11-14',
            time: '19:00',
            venue: 'City Arena',
            location: 'Kuala Lumpur',
            price: 80,
            description: 'An evening of live music, performances and festival experiences.',
            color: 'music',
            status: 'Published'
        },
        {
            id: 5,
            title: 'Mindful Living Workshop',
            category: 'Lifestyle',
            date: '2026-12-19',
            time: '14:00',
            venue: 'Green Community Studio',
            location: 'Putrajaya',
            price: 35,
            description: 'A lifestyle workshop exploring mindful habits and everyday wellbeing.',
            color: 'life',
            status: 'Published'
        }
    ];

    let bookings = [
        { id: 101, eventId: 1, customer: 'Customer 01', tickets: 2, status: 'Pending' },
        { id: 102, eventId: 2, customer: 'Customer 02', tickets: 1, status: 'Confirmed' },
        { id: 103, eventId: 4, customer: 'Customer 03', tickets: 3, status: 'Pending' },
        { id: 104, eventId: 1, customer: 'Customer 04', tickets: 2, status: 'Confirmed' },
        { id: 105, eventId: 3, customer: 'Customer 05', tickets: 1, status: 'Cancelled' }
    ];

    const initialBookingCount = 128;
    let editingEventId = null;
    let selectedEventId = null;
    let activeCategory = 'All';
    let activeBookingFilter = 'All';

    const $ = id => document.getElementById(id);

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[char]);
    }

    function formatDate(date) {
        if (!date) return 'Not specified';

        return new Date(date + 'T12:00:00').toLocaleDateString('en-MY', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    }

    function formatTime(time) {
        if (!time) return 'Not specified';

        const parts = time.split(':');
        const date = new Date();
        date.setHours(Number(parts[0]), Number(parts[1] || 0), 0, 0);

        return date.toLocaleTimeString('en-MY', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }

    function money(price) {
        return 'RM ' + Number(price || 0).toFixed(2);
    }

    function getEvent(id) {
        return events.find(event => event.id === Number(id));
    }

    function getVenueCount() {
        return new Set(events.map(event => event.venue.trim().toLowerCase())).size;
    }

    function goToPage(page) {
        const section = $(page);

        if (!section || !section.classList.contains('page-section')) {
            return;
        }

        document.querySelectorAll('.page-section').forEach(item => {
            item.hidden = item.id !== page;
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.toggle('active', link.dataset.page === page);
        });

        const titles = {
            dashboard: 'Dashboard',
            events: 'My Events',
            venues: 'Venues',
            bookings: 'Bookings',
            profile: 'My Profile'
        };

        $('pageTitle').textContent = titles[page] || 'Dashboard';

        if (page === 'dashboard') renderDashboard();
        if (page === 'events') renderEvents();
        if (page === 'venues') renderVenues();
        if (page === 'bookings') renderBookings();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function eventCard(event) {
        return `
            <article class="event-card">

                <div class="event-art ${escapeHTML(event.color)}">
                    <span class="art-label">${escapeHTML(event.category)}</span>

                    <span class="save-button" aria-hidden="true">
                        ${event.status === 'Published' ? '✓' : '✎'}
                    </span>

                    <div class="art-letter">
                        ${escapeHTML(event.category.charAt(0))}
                    </div>
                </div>

                <div class="event-card-content">

                    <p class="event-date">
                        ${escapeHTML(formatDate(event.date))}
                    </p>

                    <h3>${escapeHTML(event.title)}</h3>

                    <p class="event-location">
                        ⌖ ${escapeHTML(event.venue)}
                    </p>

                    <p class="event-location">
                        ${escapeHTML(event.location)}
                    </p>

                    <div class="event-card-bottom">
                        <strong>${escapeHTML(money(event.price))}</strong>

                        <button class="small-button"
                                data-action="details"
                                data-id="${event.id}">
                            Manage
                        </button>
                    </div>

                    <p style="margin-top:12px">
                        <span class="booking-status ${
                            event.status === 'Published' ? 'confirmed' : 'pending'
                        }">
                            ${escapeHTML(event.status)}
                        </span>
                    </p>

                </div>
            </article>
        `;
    }

    function renderDashboard() {
        const publishedEvents = events.filter(event =>
            event.status === 'Published'
        );

        $('dashEventCount').textContent = events.length;
        $('dashBookingCount').textContent =
            initialBookingCount + Math.max(0, bookings.length - 5);
        $('dashVenueCount').textContent = getVenueCount();
        $('dashPendingCount').textContent =
            bookings.filter(booking => booking.status === 'Pending').length;

        const upcoming = [...publishedEvents]
            .sort((a, b) => a.date.localeCompare(b.date))
            .slice(0, 3);

        $('featuredEvents').innerHTML = upcoming.length
            ? upcoming.map(eventCard).join('')
            : '<p>No published events available.</p>';

        const recentBookings = [...bookings].slice(-3).reverse();

        renderBookingCards($('dashboardBookings'), recentBookings);
    }

    function renderEvents() {
        const keyword = $('eventSearch').value.trim().toLowerCase();

        const filtered = events.filter(event => {
            const matchesKeyword = [
                event.title,
                event.location,
                event.venue,
                event.category
            ].some(value => value.toLowerCase().includes(keyword));

            const matchesCategory =
                activeCategory === 'All' ||
                event.category === activeCategory;

            return matchesKeyword && matchesCategory;
        });

        $('allEvents').innerHTML = filtered.map(eventCard).join('');
        $('allEvents').hidden = filtered.length === 0;
        $('eventEmpty').hidden = filtered.length > 0;
    }

    function renderVenues() {
        const keyword = $('venueSearch').value.trim().toLowerCase();
        const unique = new Map();

        events.forEach(event => {
            const key = event.venue.trim().toLowerCase();

            if (!unique.has(key)) {
                unique.set(key, {
                    name: event.venue,
                    location: event.location,
                    events: []
                });
            }

            unique.get(key).events.push(event);
        });

        const venues = [...unique.values()].filter(venue =>
            venue.name.toLowerCase().includes(keyword) ||
            venue.location.toLowerCase().includes(keyword)
        );

        $('venueGrid').innerHTML = venues.map(venue => `
            <article class="venue-card">
                <div class="venue-icon">⌖</div>

                <p class="eyebrow">EVENT VENUE</p>

                <h3>${escapeHTML(venue.name)}</h3>

                <p class="event-location">
                    ${escapeHTML(venue.location)}
                </p>

                <p class="venue-description">
                    ${venue.events.length} associated event(s)
                </p>

                <button class="small-button"
                        data-action="venue-events"
                        data-venue="${escapeHTML(venue.name)}">
                    View Events
                </button>
            </article>
        `).join('');

        $('venueGrid').hidden = venues.length === 0;
        $('venueEmpty').hidden = venues.length > 0;
    }

    function renderBookingCards(target, list) {
        if (!list.length) {
            target.innerHTML = '';
            return;
        }

        target.innerHTML = list.map(booking => {
            const event = getEvent(booking.eventId);

            if (!event) return '';

            return `
                <article class="booking-card">

                    <div class="booking-date">
                        <strong>
                            ${escapeHTML(
                                new Date(event.date + 'T12:00:00')
                                    .toLocaleDateString('en-MY', { day: '2-digit' })
                            )}
                        </strong>

                        <span>
                            ${escapeHTML(
                                new Date(event.date + 'T12:00:00')
                                    .toLocaleDateString('en-MY', { month: 'short' })
                            )}
                        </span>
                    </div>

                    <div class="booking-info">
                        <h3>${escapeHTML(event.title)}</h3>

                        <p>${escapeHTML(event.venue)}</p>

                        <p>
                            ${escapeHTML(booking.customer || 'Customer')}
                            · ${booking.tickets} ticket(s)
                        </p>

                        <p>
                            Total: ${escapeHTML(money(event.price * booking.tickets))}
                        </p>
                    </div>

                    <div class="booking-actions">

                        <span class="booking-status ${
                            booking.status.toLowerCase()
                        }">
                            ${escapeHTML(booking.status)}
                        </span>

                        ${booking.status === 'Pending' ? `
                            <button class="small-button"
                                    data-action="approve-booking"
                                    data-id="${booking.id}">
                                Approve
                            </button>

                            <button class="small-button cancel-button"
                                    data-action="cancel-booking"
                                    data-id="${booking.id}">
                                Reject
                            </button>
                        ` : ''}

                    </div>

                </article>
            `;
        }).join('');
    }

    function renderBookings() {
        const filtered = bookings.filter(booking =>
            activeBookingFilter === 'All' ||
            booking.status === activeBookingFilter
        );

        renderBookingCards($('allBookings'), filtered);

        $('allBookings').hidden = filtered.length === 0;
        $('bookingEmpty').hidden = filtered.length > 0;
    }

    function openEventModal(id) {
        const event = getEvent(id);
        if (!event) return;

        selectedEventId = event.id;

        $('modalEventTitle').textContent = event.title;
        $('modalCategory').textContent = event.category;
        $('modalDescription').textContent = event.description;
        $('modalDate').textContent = formatDate(event.date);
        $('modalTime').textContent = formatTime(event.time);
        $('modalVenue').textContent = event.venue;
        $('modalLocation').textContent = event.location;
        $('modalPrice').textContent = money(event.price);
        $('modalStatus').textContent = event.status;

        $('eventModal').hidden = false;
    }

    function closeEventModal() {
        $('eventModal').hidden = true;
        selectedEventId = null;
    }

    function openEventForm(id = null) {
        editingEventId = id;
        $('eventForm').reset();

        if (id !== null) {
            const event = getEvent(id);
            if (!event) return;

            $('formModalTitle').textContent = 'Edit Event';
            $('formTitle').value = event.title;
            $('formCategory').value = event.category;
            $('formDate').value = event.date;
            $('formTime').value = event.time;
            $('formVenue').value = event.venue;
            $('formLocation').value = event.location;
            $('formPrice').value = event.price;
            $('formDescription').value = event.description;
            $('formStatus').value = event.status;
        } else {
            $('formModalTitle').textContent = 'Create Event';
            $('formStatus').value = 'Draft';
        }

        $('formModal').hidden = false;
    }

    function closeEventForm() {
        $('formModal').hidden = true;
        editingEventId = null;
    }

    function saveEvent(event) {
        event.preventDefault();

        const title = $('formTitle').value.trim();
        const venue = $('formVenue').value.trim();
        const location = $('formLocation').value.trim();
        const date = $('formDate').value;
        const time = $('formTime').value;
        const price = Number($('formPrice').value);

        if (!title || !venue || !location || !date || !time) {
            alert('Please complete all required fields.');
            return;
        }

        if (!Number.isFinite(price) || price < 0) {
            alert('Please enter a valid ticket price.');
            return;
        }

        const category = $('formCategory').value;
        const colorMap = {
            Music: 'music',
            Technology: 'tech',
            Business: 'business',
            Arts: 'arts',
            Lifestyle: 'life'
        };

        const record = {
            id: editingEventId ?? Date.now(),
            title,
            category,
            date,
            time,
            venue,
            location,
            price,
            description: $('formDescription').value.trim(),
            color: colorMap[category] || 'tech',
            status: $('formStatus').value
        };

        if (editingEventId !== null) {
            events = events.map(item =>
                item.id === editingEventId ? record : item
            );
        } else {
            events.push(record);
        }

        closeEventForm();
        renderDashboard();
        renderEvents();
        renderVenues();

        alert(editingEventId === null
            ? 'Demo event created successfully.'
            : 'Demo event updated successfully.');
    }

    function changeEventStatus() {
        const event = getEvent(selectedEventId);
        if (!event) return;

        event.status = event.status === 'Published'
            ? 'Draft'
            : 'Published';

        $('modalStatus').textContent = event.status;

        closeEventModal();
        renderDashboard();
        renderEvents();
        renderVenues();
    }

    function changeBookingStatus(id, status) {
        const booking = bookings.find(item => item.id === Number(id));
        if (!booking || booking.status !== 'Pending') return;

        booking.status = status;

        renderBookings();
        renderDashboard();
    }


    // SIDEBAR NAVIGATION
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            goToPage(this.dataset.page);
        });
    });


    // DASHBOARD SHORTCUTS
    document.querySelectorAll('[data-go]').forEach(button => {
        button.addEventListener('click', function () {
            goToPage(this.dataset.go);
        });
    });


    // EVENT SEARCH
    $('eventSearch').addEventListener('input', renderEvents);

    $('categoryFilter').addEventListener('change', function () {
        activeCategory = this.value;

        document.querySelectorAll('[data-category]').forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.category === activeCategory
            );
        });

        renderEvents();
    });

    document.querySelectorAll('[data-category]').forEach(button => {
        button.addEventListener('click', function () {
            activeCategory = this.dataset.category;
            $('categoryFilter').value = activeCategory;

            document.querySelectorAll('[data-category]').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            renderEvents();
        });
    });


    // VENUE SEARCH
    $('venueSearch').addEventListener('input', renderVenues);


    // BOOKING FILTERS
    document.querySelectorAll('[data-booking-filter]').forEach(button => {
        button.addEventListener('click', function () {
            activeBookingFilter = this.dataset.bookingFilter;

            document.querySelectorAll('[data-booking-filter]').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            renderBookings();
        });
    });


    // CREATE EVENT
    $('showCreateEvent').addEventListener('click', () => openEventForm());

    $('eventForm').addEventListener('submit', saveEvent);

    $('closeFormModal').addEventListener('click', closeEventForm);

    $('cancelEventForm').addEventListener('click', closeEventForm);


    // EVENT AND BOOKING ACTIONS
    document.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = Number(button.dataset.id);
        const action = button.dataset.action;

        if (action === 'details') {
            openEventModal(id);
        }

        if (action === 'approve-booking') {
            if (confirm('Approve this demo booking?')) {
                changeBookingStatus(id, 'Confirmed');
            }
        }

        if (action === 'cancel-booking') {
            if (confirm('Reject this demo booking?')) {
                changeBookingStatus(id, 'Cancelled');
            }
        }

        if (action === 'venue-events') {
            const venue = button.dataset.venue;

            $('eventSearch').value = venue;
            activeCategory = 'All';
            $('categoryFilter').value = 'All';

            document.querySelectorAll('[data-category]').forEach(item => {
                item.classList.toggle('active', item.dataset.category === 'All');
            });

            goToPage('events');
            renderEvents();
        }
    });


    // EVENT DETAILS ACTIONS
    $('closeEventModal').addEventListener('click', closeEventModal);

    $('eventModal').addEventListener('click', function (event) {
        if (event.target === this) closeEventModal();
    });

    $('modalStatusButton').addEventListener('click', changeEventStatus);

    $('modalEditButton').addEventListener('click', function () {
        const id = selectedEventId;
        closeEventModal();

        if (id !== null) openEventForm(id);
    });


    // PROFILE FORM
    $('profileForm').addEventListener('submit', function (event) {
        event.preventDefault();

        const name = $('profileName').value.trim();

        if (!name) {
            alert('Please enter your name.');
            return;
        }

        $('profileDisplayName').textContent = name;
        document.querySelector('.admin-info strong').textContent = name;

        alert('Demo profile updated for this page session.');
    });


    // CLOSE MODALS WITH ESCAPE
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeEventModal();
            closeEventForm();
        }
    });


    // INITIAL RENDER
    renderDashboard();
    renderEvents();
    renderVenues();
    renderBookings();

});
</script>

</body>
</html>
