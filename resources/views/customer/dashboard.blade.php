<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/customer-dashboard.css') }}">
</head>
<body>

<div class="customer-layout">

    <aside class="sidebar">
        <a href="/customer" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">MENU</p>

        <nav class="navigation">
            <a href="#dashboard" class="nav-link active" data-page="dashboard">
                <span>⌂</span> Dashboard
            </a>
            <a href="#explore" class="nav-link" data-page="explore">
                <span>⌕</span> Explore Events
            </a>
            <a href="#bookings" class="nav-link" data-page="bookings">
                <span>▤</span> My Bookings
            </a>
            <a href="#venues" class="nav-link" data-page="venues">
                <span>⌖</span> Venues
            </a>
            <a href="#saved" class="nav-link" data-page="saved">
                <span>♡</span> Saved Events
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <strong>Alya Firzana</strong>
                <span>Customer Account</span>
            </div>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">AEvent / Customer</p>
                <h1 id="pageTitle">Dashboard</h1>
            </div>
            <div class="topbar-right">
                <span class="status-dot"></span>
                Customer
            </div>
        </header>

        <!-- DASHBOARD -->
        <section class="page-section" id="dashboard">

            <section class="welcome-section">
                <div class="welcome-content">
                    <p class="eyebrow">YOUR EVENT EXPERIENCE</p>
                    <h2>Discover moments<br>worth <span>remembering.</span></h2>
                    <p class="welcome-description">
                        Find exciting events, explore new experiences and
                        keep all your bookings in one place.
                    </p>
                    <button class="primary-button" data-go="explore">
                        Explore Events <span>→</span>
                    </button>
                </div>
                <div class="welcome-decoration"><span>A</span></div>
            </section>

            <section class="stats-grid">
                <article class="stat-card">
                    <div class="stat-top">My Bookings <span class="stat-icon">▤</span></div>
                    <h3 id="bookingCount">0</h3>
                    <p>Your confirmed demo bookings</p>
                </article>
                <article class="stat-card">
                    <div class="stat-top">Saved Events <span class="stat-icon">♡</span></div>
                    <h3 id="savedCount">0</h3>
                    <p>Events added to your favourites</p>
                </article>
                <article class="stat-card">
                    <div class="stat-top">Available Events <span class="stat-icon">✦</span></div>
                    <h3 id="eventCount">0</h3>
                    <p>Events available to explore</p>
                </article>
            </section>

            <div class="section-heading">
                <div>
                    <p class="eyebrow">HANDPICKED FOR YOU</p>
                    <h2>Featured Events</h2>
                    <p>Explore experiences you might enjoy.</p>
                </div>
                <button class="text-button" data-go="explore">View all →</button>
            </div>

            <div class="event-grid" id="featuredEvents"></div>

            <div class="section-heading">
                <div>
                    <p class="eyebrow">YOUR ACTIVITY</p>
                    <h2>Upcoming Bookings</h2>
                    <p>Keep track of your selected events.</p>
                </div>
                <button class="text-button" data-go="bookings">View bookings →</button>
            </div>

            <div class="booking-list" id="dashboardBookings"></div>
        </section>

        <!-- EXPLORE EVENTS -->
        <section class="page-section" id="explore" hidden>
            <div class="page-intro">
                <p class="eyebrow">FIND YOUR NEXT EXPERIENCE</p>
                <h2>Explore Events</h2>
                <p>Discover events that match your interests.</p>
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

        <!-- MY BOOKINGS -->
        <section class="page-section" id="bookings" hidden>
            <div class="page-intro">
                <p class="eyebrow">YOUR EVENT PLANS</p>
                <h2>My Bookings</h2>
                <p>Review your event bookings in one place.</p>
            </div>

            <div class="category-list">
                <button class="category-button active" data-booking-filter="All">All</button>
                <button class="category-button" data-booking-filter="Confirmed">Confirmed</button>
                <button class="category-button" data-booking-filter="Cancelled">Cancelled</button>
            </div>

            <div class="booking-list" id="allBookings"></div>
            <div class="empty-state" id="bookingEmpty" hidden>
                <div class="empty-icon">▤</div>
                <strong>No bookings to display</strong>
                <p>Explore events to find your next experience.</p>
                <button class="primary-button" data-go="explore">Explore Events</button>
            </div>
        </section>

        <!-- VENUES -->
        <section class="page-section" id="venues" hidden>
            <div class="page-intro">
                <p class="eyebrow">EVENT LOCATIONS</p>
                <h2>Explore Venues</h2>
                <p>Discover venues featured in our sample event listings.</p>
            </div>

            <div class="event-grid" id="venueGrid"></div>
        </section>

        <!-- SAVED EVENTS -->
        <section class="page-section" id="saved" hidden>
            <div class="page-intro">
                <p class="eyebrow">YOUR PERSONAL COLLECTION</p>
                <h2>Saved Events</h2>
                <p>Events you have marked as favourites.</p>
            </div>

            <div class="event-grid" id="savedEvents"></div>
            <div class="empty-state" id="savedEmpty" hidden>
                <div class="empty-icon">♡</div>
                <strong>No saved events yet</strong>
                <p>Use the heart button on an event to save it here.</p>
                <button class="primary-button" data-go="explore">Explore Events</button>
            </div>
        </section>

        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>Customer Workspace</span>
        </footer>
    </main>
</div>

<!-- EVENT DETAILS MODAL -->
<div class="modal-overlay" id="eventModal" hidden>
    <section class="modal-card" role="dialog" aria-modal="true">
        <div class="modal-heading">
            <div>
                <p class="eyebrow">EVENT INFORMATION</p>
                <h2 id="modalEventTitle">Event Details</h2>
            </div>
            <button class="close-button" id="closeEventModal" aria-label="Close">&times;</button>
        </div>

        <div class="modal-category" id="modalCategory"></div>
        <p class="modal-description" id="modalDescription"></p>

        <div class="detail-row"><span>Date</span><strong id="modalDate"></strong></div>
        <div class="detail-row"><span>Time</span><strong id="modalTime"></strong></div>
        <div class="detail-row"><span>Venue</span><strong id="modalVenue"></strong></div>
        <div class="detail-row"><span>Location</span><strong id="modalLocation"></strong></div>
        <div class="detail-row"><span>Ticket price</span><strong id="modalPrice"></strong></div>

        <div class="modal-actions">
            <button class="secondary-button" id="modalSaveButton">♡ Save Event</button>
            <button class="primary-button" id="modalBookButton">Book Now</button>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Sample data for interface testing only.
    const events = [
        {
            id: 1,
            title: 'Midnight Music Festival',
            category: 'Music',
            date: '2026-11-14',
            time: '7:00 PM',
            venue: 'City Arena',
            location: 'Kuala Lumpur',
            price: 80,
            description: 'Enjoy an evening of live music, performances and an exciting festival atmosphere.',
            color: 'music'
        },
        {
            id: 2,
            title: 'Future Tech Summit',
            category: 'Technology',
            date: '2026-11-20',
            time: '9:00 AM',
            venue: 'Innovation Centre',
            location: 'Petaling Jaya',
            price: 120,
            description: 'Explore technology trends, digital innovation and ideas from industry speakers.',
            color: 'tech'
        },
        {
            id: 3,
            title: 'Creative Business Forum',
            category: 'Business',
            date: '2026-12-05',
            time: '10:00 AM',
            venue: 'Grand Convention Hall',
            location: 'Shah Alam',
            price: 60,
            description: 'Meet professionals and discover practical ideas for growing creative businesses.',
            color: 'business'
        },
        {
            id: 4,
            title: 'Art & Design Exhibition',
            category: 'Arts',
            date: '2026-12-12',
            time: '11:00 AM',
            venue: 'Modern Art Gallery',
            location: 'Kuala Lumpur',
            price: 25,
            description: 'Explore visual art, design installations and creative works from emerging artists.',
            color: 'arts'
        },
        {
            id: 5,
            title: 'Mindful Living Workshop',
            category: 'Lifestyle',
            date: '2026-12-19',
            time: '2:00 PM',
            venue: 'Green Community Studio',
            location: 'Putrajaya',
            price: 35,
            description: 'Take part in a relaxing lifestyle workshop focused on mindful everyday habits.',
            color: 'life'
        },
        {
            id: 6,
            title: 'Acoustic Weekend',
            category: 'Music',
            date: '2027-01-09',
            time: '6:30 PM',
            venue: 'Riverside Stage',
            location: 'Ipoh',
            price: 45,
            description: 'Enjoy acoustic performances in a welcoming, relaxed live music setting.',
            color: 'music'
        }
    ];

    let bookings = [];
    let savedEvents = [];
    let activeCategory = 'All';
    let activeBookingFilter = 'All';
    let selectedEventId = null;

    const $ = id => document.getElementById(id);

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;',
            '"': '&quot;', "'": '&#39;'
        })[char]);
    }

    function formatDate(date) {
        return new Date(date + 'T12:00:00').toLocaleDateString('en-MY', {
            day: 'numeric', month: 'short', year: 'numeric'
        });
    }

    function money(price) {
        return 'RM ' + Number(price).toFixed(2);
    }

    function getEvent(id) {
        return events.find(event => event.id === Number(id));
    }

    function goToPage(page) {
        document.querySelectorAll('.page-section').forEach(section => {
            section.hidden = section.id !== page;
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.toggle('active', link.dataset.page === page);
        });

        const titles = {
            dashboard: 'Dashboard',
            explore: 'Explore Events',
            bookings: 'My Bookings',
            venues: 'Venues',
            saved: 'Saved Events'
        };

        $('pageTitle').textContent = titles[page] || 'Dashboard';

        if (page === 'bookings') renderBookings();
        if (page === 'saved') renderSaved();
        if (page === 'venues') renderVenues();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function eventCard(event) {
        const isSaved = savedEvents.includes(event.id);

        return `
            <article class="event-card">
                <div class="event-art ${escapeHTML(event.color)}">
                    <span class="art-label">${escapeHTML(event.category)}</span>
                    <button class="save-button ${isSaved ? 'saved' : ''}"
                            data-action="save" data-id="${event.id}"
                            aria-label="${isSaved ? 'Remove saved event' : 'Save event'}">
                        ${isSaved ? '♥' : '♡'}
                    </button>
                    <div class="art-letter">${escapeHTML(event.category.charAt(0))}</div>
                </div>
                <div class="event-card-content">
                    <p class="event-date">${escapeHTML(formatDate(event.date))}</p>
                    <h3>${escapeHTML(event.title)}</h3>
                    <p class="event-location">⌖ ${escapeHTML(event.location)}</p>
                    <div class="event-card-bottom">
                        <strong>${escapeHTML(money(event.price))}</strong>
                        <button class="small-button" data-action="details"
                                data-id="${event.id}">View Details</button>
                    </div>
                </div>
            </article>
        `;
    }

    function renderEvents() {
        const keyword = $('eventSearch').value.trim().toLowerCase();

        const filtered = events.filter(event => {
            const matchesKeyword =
                event.title.toLowerCase().includes(keyword) ||
                event.location.toLowerCase().includes(keyword) ||
                event.venue.toLowerCase().includes(keyword);

            const matchesCategory =
                activeCategory === 'All' || event.category === activeCategory;

            return matchesKeyword && matchesCategory;
        });

        $('allEvents').innerHTML = filtered.map(eventCard).join('');
        $('eventEmpty').hidden = filtered.length > 0;
        $('allEvents').hidden = filtered.length === 0;
    }

    function renderFeatured() {
        $('featuredEvents').innerHTML =
            events.slice(0, 3).map(eventCard).join('');
    }

    function renderSaved() {
        const filtered = events.filter(event => savedEvents.includes(event.id));
        $('savedEvents').innerHTML = filtered.map(eventCard).join('');
        $('savedEmpty').hidden = filtered.length > 0;
        $('savedEvents').hidden = filtered.length === 0;
    }

    function renderVenues() {
        const unique = [];
        events.forEach(event => {
            if (!unique.some(item => item.venue === event.venue)) {
                unique.push(event);
            }
        });

        $('venueGrid').innerHTML = unique.map(event => `
            <article class="venue-card">
                <div class="venue-icon">⌖</div>
                <p class="eyebrow">FEATURED VENUE</p>
                <h3>${escapeHTML(event.venue)}</h3>
                <p class="event-location">${escapeHTML(event.location)}</p>
                <p class="venue-description">
                    Featured in ${escapeHTML(event.title)}.
                </p>
                <button class="small-button" data-action="details"
                        data-id="${event.id}">View Event</button>
            </article>
        `).join('');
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
                        <strong>${escapeHTML(
                            new Date(event.date + 'T12:00:00')
                                .toLocaleDateString('en-MY', { day: '2-digit' })
                        )}</strong>
                        <span>${escapeHTML(
                            new Date(event.date + 'T12:00:00')
                                .toLocaleDateString('en-MY', { month: 'short' })
                        )}</span>
                    </div>

                    <div class="booking-info">
                        <h3>${escapeHTML(event.title)}</h3>
                        <p>${escapeHTML(event.venue)} · ${escapeHTML(event.time)}</p>
                        <p>${booking.tickets} ticket(s) · ${escapeHTML(money(event.price * booking.tickets))}</p>
                    </div>

                    <div class="booking-actions">
                        <span class="booking-status ${booking.status.toLowerCase()}">
                            ${escapeHTML(booking.status)}
                        </span>
                        ${booking.status === 'Confirmed' ? `
                            <button class="small-button cancel-button"
                                    data-action="cancel"
                                    data-id="${booking.id}">
                                Cancel
                            </button>` : ''}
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
        $('bookingEmpty').hidden = filtered.length > 0;
        $('allBookings').hidden = filtered.length === 0;
    }

    function renderDashboardBookings() {
        const upcoming = bookings.filter(booking => booking.status === 'Confirmed');
        renderBookingCards($('dashboardBookings'), upcoming.slice(0, 3));
    }

    function updateStats() {
        $('bookingCount').textContent =
            bookings.filter(booking => booking.status === 'Confirmed').length;
        $('savedCount').textContent = savedEvents.length;
        $('eventCount').textContent = events.length;
    }

    function renderAll() {
        renderEvents();
        renderFeatured();
        renderBookings();
        renderDashboardBookings();
        renderSaved();
        updateStats();
    }

    function toggleSaved(id) {
        id = Number(id);

        if (savedEvents.includes(id)) {
            savedEvents = savedEvents.filter(savedId => savedId !== id);
        } else {
            savedEvents.push(id);
        }

        renderAll();
    }

    function openEventModal(id) {
        const event = getEvent(id);
        if (!event) return;

        selectedEventId = event.id;

        $('modalEventTitle').textContent = event.title;
        $('modalCategory').textContent = event.category;
        $('modalDescription').textContent = event.description;
        $('modalDate').textContent = formatDate(event.date);
        $('modalTime').textContent = event.time;
        $('modalVenue').textContent = event.venue;
        $('modalLocation').textContent = event.location;
        $('modalPrice').textContent = money(event.price);
        $('modalSaveButton').textContent =
            savedEvents.includes(event.id) ? '♥ Saved' : '♡ Save Event';

        $('eventModal').hidden = false;
        $('closeEventModal').focus();
    }

    function closeEventModal() {
        $('eventModal').hidden = true;
        selectedEventId = null;
    }

    function bookEvent(id) {
        const event = getEvent(id);
        if (!event) return;

        const answer = window.prompt(
            'How many tickets would you like for "' + event.title + '"? Enter a number from 1 to 10.',
            '1'
        );

        if (answer === null) return;

        const tickets = Number(answer);

        if (!Number.isInteger(tickets) || tickets < 1 || tickets > 10) {
            alert('Please enter a whole number between 1 and 10.');
            return;
        }

        const confirmed = window.confirm(
            'Confirm demo booking?\\n\\n' +
            event.title + '\\n' +
            tickets + ' ticket(s)\\n' +
            'Total: ' + money(event.price * tickets) +
            '\\n\\nNo payment will be processed.'
        );

        if (!confirmed) return;

        bookings.push({
            id: Date.now(),
            eventId: event.id,
            tickets: tickets,
            status: 'Confirmed'
        });

        closeEventModal();
        renderAll();
        alert('Demo booking created successfully!');

        goToPage('bookings');
    }

    // Sidebar navigation
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            goToPage(this.dataset.page);
        });
    });

    // Buttons that navigate between sections
    document.querySelectorAll('[data-go]').forEach(button => {
        button.addEventListener('click', () => goToPage(button.dataset.go));
    });

    // Event search
    $('eventSearch').addEventListener('input', renderEvents);

    // Category dropdown
    $('categoryFilter').addEventListener('change', function () {
        activeCategory = this.value;
        document.querySelectorAll('[data-category]').forEach(button => {
            button.classList.toggle('active', button.dataset.category === activeCategory);
        });
        renderEvents();
    });

    // Category buttons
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

    // Booking filters
    document.querySelectorAll('[data-booking-filter]').forEach(button => {
        button.addEventListener('click', function () {
            activeBookingFilter = this.dataset.bookingFilter;

            document.querySelectorAll('[data-booking-filter]').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            renderBookings();
        });
    });

    // Event actions, including cards rendered dynamically
    document.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = Number(button.dataset.id);

        if (button.dataset.action === 'save') {
            toggleSaved(id);
        }

        if (button.dataset.action === 'details') {
            openEventModal(id);
        }

        if (button.dataset.action === 'cancel') {
            const booking = bookings.find(item => item.id === id);

            if (!booking || booking.status !== 'Confirmed') return;

            if (window.confirm('Cancel this demo booking?')) {
                booking.status = 'Cancelled';
                renderAll();
                alert('Demo booking cancelled.');
            }
        }
    });

    $('modalSaveButton').addEventListener('click', function () {
        if (selectedEventId === null) return;

        toggleSaved(selectedEventId);

        $('modalSaveButton').textContent =
            savedEvents.includes(selectedEventId) ? '♥ Saved' : '♡ Save Event';
    });

    $('modalBookButton').addEventListener('click', function () {
        if (selectedEventId !== null) bookEvent(selectedEventId);
    });

    $('closeEventModal').addEventListener('click', closeEventModal);

    $('eventModal').addEventListener('click', function (event) {
        if (event.target === this) closeEventModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeEventModal();
    });

    renderAll();
});
</script>

</body>
</html>