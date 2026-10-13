
document.addEventListener('DOMContentLoaded', () => {
    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

    const getStore = (key, fallback) => {
        try {
            const saved = localStorage.getItem(key);
            return saved ? JSON.parse(saved) : fallback;
        } catch {
            return fallback;
        }
    };

    const setStore = (key, value) => {
        localStorage.setItem(key, JSON.stringify(value));
    };

    const escapeHTML = value => String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[char]);

    const slug = value => String(value ?? '').toLowerCase()
        .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

    function toast(message, error = false) {
        const container = $('#toastContainer');
        if (!container) return;

        const element = document.createElement('div');
        element.className = `toast${error ? ' error' : ''}`;
        element.textContent = message;
        container.appendChild(element);

        setTimeout(() => element.remove(), 3000);
    }

    function openModal(title, body, buttons = []) {
        $('#modalTitle').textContent = title;
        $('#modalBody').innerHTML = body;

        const footer = $('#modalFooter');
        footer.innerHTML = '';

        buttons.forEach(item => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = item.className || 'btn btn-light';
            button.textContent = item.label;
            button.addEventListener('click', item.action);
            footer.appendChild(button);
        });

        $('#appModal').classList.add('show');
        $('#appModal').setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        $('#appModal').classList.remove('show');
        $('#appModal').setAttribute('aria-hidden', 'true');
        $('#modalBody').innerHTML = '';
        $('#modalFooter').innerHTML = '';
    }

    $$('[data-close-modal]').forEach(button =>
        button.addEventListener('click', closeModal)
    );

    $('#appModal')?.addEventListener('click', event => {
        if (event.target.id === 'appModal') closeModal();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeModal();
    });

    // Sidebar navigation
    $('#menuToggle')?.addEventListener('click', () => {
        $('#sidebar')?.classList.toggle('open');
    });

    document.addEventListener('click', event => {
        const link = event.target.closest('[data-go]');
        if (link) window.location.href = link.dataset.go;
    });

    // Sign out confirmation. This is a frontend demo only.
    function confirmSignOut() {
        openModal(
            'Sign Out',
            '<p>Are you sure you want to leave the organiser workspace?</p>',
            [
                { label: 'Stay', className: 'btn btn-light', action: closeModal },
                {
                    label: 'Sign Out',
                    className: 'btn btn-primary',
                    action: () => {
                        closeModal();
                        toast('Demo sign-out completed.');
                    }
                }
            ]
        );
    }

    $('#logoutBtn')?.addEventListener('click', event => {
        event.preventDefault();
        confirmSignOut();
    });

    $('#profileSignOut')?.addEventListener('click', confirmSignOut);

    // ---------- EVENTS ----------
    const initialEvents = [
        {
            id: 'EVT-001',
            name: 'Digital Innovation Summit',
            date: '2026-10-18',
            venue: 'Main Convention Hall',
            capacity: 300,
            status: 'Published'
        },
        {
            id: 'EVT-002',
            name: 'Creative Minds Workshop',
            date: '2026-10-24',
            venue: 'Innovation Studio',
            capacity: 80,
            status: 'Published'
        },
        {
            id: 'EVT-003',
            name: 'Future Leaders Forum',
            date: '2026-11-02',
            venue: 'Conference Room A',
            capacity: 120,
            status: 'Draft'
        },
        {
            id: 'EVT-004',
            name: 'Community Tech Day',
            date: '2026-11-15',
            venue: 'Community Auditorium',
            capacity: 200,
            status: 'Cancelled'
        }
    ];

    let events = getStore('aevent_organiser_events', initialEvents);

    function saveEvents() {
        setStore('aevent_organiser_events', events);
        renderEvents();
        updateDashboard();
    }

    function renderEvents() {
        const tbody = $('#eventsTable');
        if (!tbody) return;

        const query = ($('#eventSearch')?.value || '').toLowerCase().trim();
        const status = $('#eventStatusFilter')?.value || '';

        const filtered = events.filter(event =>
            `${event.name} ${event.venue} ${event.id}`.toLowerCase().includes(query) &&
            (!status || event.status === status)
        );

        tbody.innerHTML = filtered.length ? filtered.map(event => `
            <tr data-id="${escapeHTML(event.id)}">
                <td>
                    <span class="cell-main">${escapeHTML(event.name)}</span>
                    <span class="cell-sub">${escapeHTML(event.id)}</span>
                </td>
                <td>${escapeHTML(event.date)}</td>
                <td>${escapeHTML(event.venue)}</td>
                <td>${escapeHTML(event.capacity)}</td>
                <td><span class="status status-${slug(event.status)}">${escapeHTML(event.status)}</span></td>
                <td>
                    <div class="action-group">
                        <button class="table-action" data-action="view" title="View">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                        <button class="table-action" data-action="edit" title="Edit">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        <button class="table-action delete" data-action="delete" title="Delete">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="6" class="table-empty">No events found.</td></tr>';

        if ($('#eventsCount')) {
            $('#eventsCount').textContent = `Showing ${filtered.length} of ${events.length} events`;
        }
    }

    function eventForm(event = {}) {
        return `
            <form id="eventForm" class="modal-form">
                <div class="form-group">
                    <label for="eventName">Event Name *</label>
                    <input class="field" id="eventName" name="name" required maxlength="120"
                           value="${escapeHTML(event.name || '')}" placeholder="Enter event name">
                </div>
                <div class="form-group">
                    <label for="eventDate">Event Date *</label>
                    <input class="field" id="eventDate" name="date" type="date" required
                           value="${escapeHTML(event.date || '')}">
                </div>
                <div class="form-group">
                    <label for="eventVenue">Venue *</label>
                    <input class="field" id="eventVenue" name="venue" required maxlength="120"
                           value="${escapeHTML(event.venue || '')}" placeholder="Enter venue">
                </div>
                <div class="form-group">
                    <label for="eventCapacity">Capacity *</label>
                    <input class="field" id="eventCapacity" name="capacity" type="number"
                           min="1" max="100000" required value="${escapeHTML(event.capacity ?? 100)}">
                </div>
                <div class="form-group">
                    <label for="eventStatus">Status</label>
                    <select class="field" id="eventStatus" name="status">
                        ${['Draft', 'Published', 'Cancelled'].map(status =>
                            `<option ${event.status === status ? 'selected' : ''}>${status}</option>`
                        ).join('')}
                    </select>
                </div>
            </form>
        `;
    }

    function showEventForm(event = null) {
        const editing = Boolean(event);
        openModal(editing ? 'Edit Event' : 'Create Event', eventForm(event || {}), [
            { label: 'Cancel', className: 'btn btn-light', action: closeModal },
            {
                label: editing ? 'Save Changes' : 'Create Event',
                className: 'btn btn-primary',
                action: () => {
                    const form = $('#eventForm');
                    if (!form.reportValidity()) return;

                    const data = Object.fromEntries(new FormData(form).entries());
                    data.capacity = Number(data.capacity);

                    if (!Number.isFinite(data.capacity) || data.capacity < 1) {
                        toast('Please enter a valid capacity.', true);
                        return;
                    }

                    if (editing) {
                        events = events.map(item => item.id === event.id
                            ? { ...item, ...data } : item);
                    } else {
                        events.push({
                            id: `EVT-${String(Date.now()).slice(-6)}`,
                            ...data
                        });
                    }

                    saveEvents();
                    closeModal();
                    toast(editing ? 'Event updated.' : 'Event created.');
                }
            }
        ]);
    }

    $('#addEventBtn')?.addEventListener('click', () => showEventForm());
    $('#eventSearch')?.addEventListener('input', renderEvents);
    $('#eventStatusFilter')?.addEventListener('change', renderEvents);

    $('#resetEvents')?.addEventListener('click', () => {
        $('#eventSearch').value = '';
        $('#eventStatusFilter').value = '';
        renderEvents();
    });

    $('#eventsTable')?.addEventListener('click', event => {
        const button = event.target.closest('[data-action]');
        if (!button) return;

        const row = button.closest('tr');
        const item = events.find(event => event.id === row?.dataset.id);
        if (!item) return;

        const action = button.dataset.action;

        if (action === 'view') {
            openModal(item.name, `
                <div class="info-row"><span>Event ID</span><strong>${escapeHTML(item.id)}</strong></div>
                <div class="info-row"><span>Date</span><strong>${escapeHTML(item.date)}</strong></div>
                <div class="info-row"><span>Venue</span><strong>${escapeHTML(item.venue)}</strong></div>
                <div class="info-row"><span>Capacity</span><strong>${escapeHTML(item.capacity)}</strong></div>
                <div class="info-row"><span>Status</span><strong>${escapeHTML(item.status)}</strong></div>
            `, [{ label: 'Close', className: 'btn btn-primary', action: closeModal }]);
        }

        if (action === 'edit') showEventForm(item);

        if (action === 'delete') {
            openModal('Delete Event', `<p>Delete <strong>${escapeHTML(item.name)}</strong> from this demo workspace?</p>`, [
                { label: 'Keep Event', className: 'btn btn-light', action: closeModal },
                {
                    label: 'Delete Event',
                    className: 'btn btn-danger',
                    action: () => {
                        events = events.filter(event => event.id !== item.id);
                        saveEvents();
                        closeModal();
                        toast('Event deleted.');
                    }
                }
            ]);
        }
    });

    // ---------- VENUES ----------
    const venueRows = () => $$('#venuesTable tr').filter(row => row.dataset.venueId !== 'hidden');

    function renderVenues() {
        const tbody = $('#venuesTable');
        if (!tbody) return;

        const query = ($('#venueSearch')?.value || '').toLowerCase().trim();
        const status = $('#venueAvailabilityFilter')?.value || '';
        let shown = 0;

        venueRows().forEach(row => {
            const text = row.textContent.toLowerCase();
            const availability = row.querySelector('.status')?.textContent.trim() || '';
            const visible = text.includes(query) && (!status || availability === status);
            row.hidden = !visible;
            if (visible) shown++;
        });

        const empty = $('#venuesEmpty');
        if (shown === 0 && !empty) {
            tbody.insertAdjacentHTML('beforeend',
                '<tr id="venuesEmpty"><td colspan="6" class="table-empty">No venues found.</td></tr>');
        } else if (shown > 0) {
            empty?.remove();
        }

        if ($('#venuesCount')) {
            $('#venuesCount').textContent = `Showing ${shown} venues`;
        }
    }

    $('#venueSearch')?.addEventListener('input', renderVenues);
    $('#venueAvailabilityFilter')?.addEventListener('change', renderVenues);

    $('#resetVenues')?.addEventListener('click', () => {
        $('#venueSearch').value = '';
        $('#venueAvailabilityFilter').value = '';
        renderVenues();
    });

    $('#venuesTable')?.addEventListener('click', event => {
        const button = event.target.closest('[data-action="view"]');
        if (!button) return;

        const row = button.closest('tr');
        if (!row || row.id === 'venuesEmpty') return;

        const cells = [...row.cells];
        openModal(cells[0]?.innerText.split('\n')[0] || 'Venue Details', `
            <div class="info-row"><span>Venue ID</span><strong>${escapeHTML(cells[0]?.innerText.split('\n')[1])}</strong></div>
            <div class="info-row"><span>Location</span><strong>${escapeHTML(cells[1]?.textContent)}</strong></div>
            <div class="info-row"><span>Capacity</span><strong>${escapeHTML(cells[2]?.textContent)}</strong></div>
            <div class="info-row"><span>Facilities</span><strong>${escapeHTML(cells[3]?.textContent)}</strong></div>
            <div class="info-row"><span>Availability (demo)</span><strong>${escapeHTML(cells[4]?.textContent.trim())}</strong></div>
            <p class="subtitle" style="margin-top:16px">Availability shown here is sample information, not a live reservation check.</p>
        `, [{ label: 'Close', className: 'btn btn-primary', action: closeModal }]);
    });

    // ---------- BOOKINGS ----------
    const initialBookings = [
        { id: 'BKG-001', customer: 'Aiman Hakim', event: 'Digital Innovation Summit', date: '2026-10-18', tickets: 2, status: 'Pending' },
        { id: 'BKG-002', customer: 'Nur Aisyah', event: 'Creative Minds Workshop', date: '2026-10-24', tickets: 1, status: 'Approved' },
        { id: 'BKG-003', customer: 'Daniel Lee', event: 'Digital Innovation Summit', date: '2026-10-18', tickets: 3, status: 'Pending' },
        { id: 'BKG-004', customer: 'Siti Farhana', event: 'Future Leaders Forum', date: '2026-11-02', tickets: 2, status: 'Approved' },
        { id: 'BKG-005', customer: 'Amirul Danish', event: 'Community Tech Day', date: '2026-11-15', tickets: 1, status: 'Rejected' }
    ];

    let bookings = getStore('aevent_organiser_bookings', initialBookings);

    function saveBookings() {
        setStore('aevent_organiser_bookings', bookings);
        renderBookings();
        updateDashboard();
    }

    function renderBookings() {
        const tbody = $('#bookingsTable');
        if (!tbody) return;

        const query = ($('#bookingSearch')?.value || '').toLowerCase().trim();
        const status = $('#bookingStatusFilter')?.value || '';

        const filtered = bookings.filter(item =>
            `${item.id} ${item.customer} ${item.event}`.toLowerCase().includes(query) &&
            (!status || item.status === status)
        );

        tbody.innerHTML = filtered.length ? filtered.map(item => `
            <tr data-id="${escapeHTML(item.id)}">
                <td class="cell-main">${escapeHTML(item.id)}</td>
                <td>${escapeHTML(item.customer)}</td>
                <td>${escapeHTML(item.event)}</td>
                <td>${escapeHTML(item.date)}</td>
                <td>${escapeHTML(item.tickets)}</td>
                <td><span class="status status-${slug(item.status)}">${escapeHTML(item.status)}</span></td>
                <td><div class="action-group">
                    <button class="table-action" data-action="view" title="View"><i class="fa-regular fa-eye"></i></button>
                    ${item.status === 'Pending' ? `
                        <button class="table-action" data-action="approve" title="Approve"><i class="fa-solid fa-check"></i></button>
                        <button class="table-action delete" data-action="reject" title="Reject"><i class="fa-solid fa-xmark"></i></button>
                    ` : ''}
                    ${item.status === 'Approved' ? `
                        <button class="table-action delete" data-action="cancel" title="Cancel"><i class="fa-solid fa-ban"></i></button>
                    ` : ''}
                </div></td>
            </tr>
        `).join('') : '<tr><td colspan="7" class="table-empty">No bookings found.</td></tr>';

        if ($('#bookingsCount')) {
            $('#bookingsCount').textContent = `Showing ${filtered.length} of ${bookings.length} bookings`;
        }

        const count = status => bookings.filter(item => item.status === status).length;
        if ($('#bookingTotal')) $('#bookingTotal').textContent = bookings.length;
        if ($('#bookingPending')) $('#bookingPending').textContent = count('Pending');
        if ($('#bookingApproved')) $('#bookingApproved').textContent = count('Approved');
        if ($('#bookingOther')) {
            $('#bookingOther').textContent = count('Rejected') + count('Cancelled');
        }
    }

    $('#bookingSearch')?.addEventListener('input', renderBookings);
    $('#bookingStatusFilter')?.addEventListener('change', renderBookings);

    $('#resetBookings')?.addEventListener('click', () => {
        $('#bookingSearch').value = '';
        $('#bookingStatusFilter').value = '';
        renderBookings();
    });

    $('#bookingsTable')?.addEventListener('click', event => {
        const button = event.target.closest('[data-action]');
        if (!button) return;

        const row = button.closest('tr');
        const item = bookings.find(booking => booking.id === row?.dataset.id);
        if (!item) return;

        const action = button.dataset.action;

        if (action === 'view') {
            openModal(`Booking ${item.id}`, `
                <div class="info-row"><span>Customer</span><strong>${escapeHTML(item.customer)}</strong></div>
                <div class="info-row"><span>Event</span><strong>${escapeHTML(item.event)}</strong></div>
                <div class="info-row"><span>Date</span><strong>${escapeHTML(item.date)}</strong></div>
                <div class="info-row"><span>Tickets</span><strong>${escapeHTML(item.tickets)}</strong></div>
                <div class="info-row"><span>Status</span><strong>${escapeHTML(item.status)}</strong></div>
            `, [{ label: 'Close', className: 'btn btn-primary', action: closeModal }]);
            return;
        }

        const messages = {
            approve: ['Approve Booking', 'Approve this booking request?', 'Approved'],
            reject: ['Reject Booking', 'Reject this booking request?', 'Rejected'],
            cancel: ['Cancel Booking', 'Cancel this approved booking?', 'Cancelled']
        };

        const info = messages[action];
        if (!info) return;

        openModal(info[0], `<p>${info[1]}</p><p><strong>${escapeHTML(item.id)}</strong> — ${escapeHTML(item.customer)}</p>`, [
            { label: 'Go Back', className: 'btn btn-light', action: closeModal },
            {
                label: info[2],
                className: action === 'approve' ? 'btn btn-primary' : 'btn btn-danger',
                action: () => {
                    bookings = bookings.map(booking =>
                        booking.id === item.id ? { ...booking, status: info[2] } : booking
                    );
                    saveBookings();
                    closeModal();
                    toast(`Booking ${item.id}: ${info[2]}.`);
                }
            }
        ]);
    });

    // ---------- PROFILE ----------
    const profileFields = ['profileName', 'profileEmail', 'profilePhone', 'profileDepartment'];
    const profileDefaults = {
        profileName: 'Organiser Name',
        profileEmail: 'organiser@example.com',
        profilePhone: '',
        profileDepartment: 'Event Operations'
    };

    const savedProfile = getStore('aevent_organiser_profile', null);
    const profile = savedProfile || profileDefaults;

    function loadProfile(values) {
        profileFields.forEach(id => {
            const field = $('#' + id);
            if (field) field.value = values[id] ?? profileDefaults[id];
        });
        updateProfileHeading();
    }

    function updateProfileHeading() {
        const name = $('#profileName')?.value.trim() || 'Organiser';
        if ($('#profileHeading')) $('#profileHeading').textContent = name;
        if ($('#sidebarUserName')) $('#sidebarUserName').textContent = name;
        if ($('#profileAvatar')) $('#profileAvatar').textContent = name.charAt(0).toUpperCase();
        if ($('.top-avatar')) $('.top-avatar').textContent = name.charAt(0).toUpperCase();
        if ($('.mini-avatar')) $('.mini-avatar').textContent = name.charAt(0).toUpperCase();
    }

    loadProfile(profile);

    $('#profileName')?.addEventListener('input', updateProfileHeading);

    $('#profileForm')?.addEventListener('submit', event => {
        event.preventDefault();

        const values = {};
        profileFields.forEach(id => values[id] = $('#' + id).value.trim());

        if (!values.profileName || !values.profileEmail) {
            toast('Name and email are required.', true);
            return;
        }

        setStore('aevent_organiser_profile', values);
        updateProfileHeading();
        toast('Profile saved in this browser.');
    });

    $('#resetProfile')?.addEventListener('click', () => {
        loadProfile(getStore('aevent_organiser_profile', profileDefaults));
        toast('Profile fields reset to saved values.');
    });

    // ---------- DASHBOARD ----------
    function updateDashboard() {
        if ($('#dashEventCount')) $('#dashEventCount').textContent = events.length;
        if ($('#dashVenueCount')) $('#dashVenueCount').textContent = 6;
        if ($('#dashBookingCount')) {
            $('#dashBookingCount').textContent =
                128 + bookings.length - initialBookings.length;
        }
        if ($('#dashPendingCount')) {
            $('#dashPendingCount').textContent =
                bookings.filter(item => item.status === 'Pending').length;
        }
    }

    renderEvents();
    renderVenues();
    renderBookings();
    updateDashboard();
});
