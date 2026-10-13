
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Event Management | AEvent</title>

    <link rel="stylesheet"
          href="{{ asset('css/admin-event-management.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <style>
        .sidebar-logout-form {
            margin-top: 14px;
            width: 100%;
        }

        .sidebar-logout-button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--white);
            color: #62768A;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sidebar-logout-button:hover {
            background: var(--pale-blue);
            border-color: var(--light-blue);
            color: var(--navy);
        }

        .sidebar-logout-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            font-size: 17px;
        }

        @media (max-width: 760px) {
            .sidebar-logout-button {
                justify-content: center;
                padding: 11px 5px;
            }

            .sidebar-logout-label {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="app-layout">

    <aside class="sidebar">

        <a href="/events" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">WORKSPACE</p>

        <nav class="navigation">

            <a href="{{ route('admin.events') }}" class="nav-link active">
                <span>▣</span> Event Management
            </a>

            <a href="{{ route('admin.venues') }}" class="nav-link">
                <span>⌂</span> Venue Management
            </a>

            <a href="{{ route('admin.bookings') }}" class="nav-link">
                <span>▤</span> Booking Management
            </a>

            <a href="{{ url('/users') }}" class="nav-link">
                <span>♙</span> User Management
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="admin-avatar">A</div>

            <div class="admin-info">
                <strong>Administrator</strong>
                <span>AEvent Admin</span>
            </div>
        </div>

        <form action="{{ route('logout') }}"
              method="POST"
              class="sidebar-logout-form"
              onsubmit="return confirm('Are you sure you want to log out?');">

            @csrf

            <button type="submit" class="sidebar-logout-button">
                <span class="sidebar-logout-icon">↪</span>
                <span class="sidebar-logout-label">Logout</span>
            </button>

        </form>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Workspace / Management</p>
                <h1>Event Management</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span class="admin-label">Administrator</span>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <p class="eyebrow">AEVENT MANAGEMENT</p>
                <h2>Manage events, <span>your way.</span></h2>

                <p class="welcome-description">
                    Manage events, venues and ticket types from one central workspace.
                </p>
            </div>

            <div class="welcome-decoration">
                <span>AE</span>
            </div>
        </section>

        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span>Total Events</span>
                    <span class="stat-icon">▣</span>
                </div>

                <h3 id="totalEvents">{{ $totalEvents }}</h3>
                <p>Events recorded in the system</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Venues</span>
                    <span class="stat-icon">⌖</span>
                </div>

                <h3 id="totalVenues">{{ $totalVenues }}</h3>
                <p>Registered event locations</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Ticket Types</span>
                    <span class="stat-icon">▤</span>
                </div>

                <h3 id="totalTickets">{{ $totalTickets }}</h3>
                <p>Ticket categories configured</p>
            </article>

        </section>

        <section class="management-panel">

            <div class="panel-heading">
                <div>
                    <p class="eyebrow">CENTRAL WORKSPACE</p>
                    <h2>Event Management</h2>
                    <p>Manage your events, venues and ticket types.</p>
                </div>
            </div>

            <div class="tabs">
                <button class="tab-button active" data-tab="events">Events</button>
                <button class="tab-button" data-tab="venues">Venues</button>
                <button class="tab-button" data-tab="tickets">Ticket Types</button>
            </div>

            <div class="toolbar">

                <div class="search-box">
                    <span>⌕</span>
                    <input type="search"
                           id="searchInput"
                           placeholder="Search records...">
                </div>

                <select id="statusFilter" aria-label="Filter records">
                    <option value="">All statuses</option>
                    <option value="Published">Published</option>
                    <option value="Draft">Draft</option>
                    <option value="Completed">Completed</option>
                    <option value="Available">Available</option>
                    <option value="Unavailable">Unavailable</option>
                </select>

                <button class="primary-button" id="addButton">＋ Add Event</button>

            </div>

            <div id="formContainer" class="form-container" hidden>

                <div class="form-heading">
                    <div>
                        <p class="eyebrow">RECORD DETAILS</p>
                        <h3 id="formTitle">Add Event</h3>
                    </div>

                    <button type="button" class="close-button" id="closeForm">×</button>
                </div>

                <form id="recordForm">
                    <div id="formFields" class="form-grid"></div>

                    <div class="form-actions">
                        <button type="button" class="secondary-button" id="cancelForm">
                            Cancel
                        </button>

                        <button type="submit" class="primary-button">
                            Save Record
                        </button>
                    </div>
                </form>

            </div>

            <div class="table-heading">
                <div>
                    <h3 id="tableTitle">Events</h3>
                    <p id="tableDescription">Manage your event records.</p>
                </div>

                <span class="record-label" id="recordCount">2 records</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr id="tableHeader"></tr>
                    </thead>

                    <tbody id="tableBody"></tbody>
                </table>
            </div>

            <div class="panel-footer">
                <span>Showing <strong id="showingCount">2</strong> records</span>
                <span class="footer-note">AEvent Management Workspace</span>
            </div>

        </section>

        <footer class="page-footer">
            <span>© 2026 AEvent</span>
            <span>Event Management Workspace</span>
        </footer>

    </main>

</div>

<div id="viewModal" class="modal-overlay" hidden>

    <div class="modal-card">

        <div class="form-heading">
            <div>
                <p class="eyebrow">RECORD INFORMATION</p>
                <h3 id="viewTitle">Record Details</h3>
            </div>

            <button class="close-button" id="closeView" type="button">×</button>
        </div>

        <div id="viewContent" class="view-content"></div>

        <div class="form-actions">
            <button class="primary-button" id="doneView" type="button">Done</button>
        </div>

    </div>

</div>

<script>
const data = {
    events: @json($events),
    venues: @json($venues),
    tickets: @json($tickets)
};

const configs = {
    events: {
        title: 'Events',
        description: 'View and manage your event records.',
        add: 'Add Event',
        columns: ['Event Name', 'Date', 'Venue', 'Status'],
        fields: [
            {key: 'name', label: 'Event Name', type: 'text', required: true},
            {key: 'date', label: 'Event Date', type: 'date', required: true},
            {key: 'venue_id', label: 'Venue', type: 'select', source: 'venues', required: true},
            {key: 'category', label: 'Category', type: 'text', required: true},
            {key: 'start_time', label: 'Start Time', type: 'time', required: true},
            {key: 'end_time', label: 'End Time', type: 'time', required: true},
            {key: 'price', label: 'Ticket Price (RM)', type: 'number', min: 0, step: '0.01', required: true},
            {key: 'total_tickets', label: 'Total Tickets', type: 'number', min: 0, required: true},
            {key: 'status', label: 'Status', type: 'select', options: ['Draft', 'Published', 'Completed'], required: true},
            {key: 'description', label: 'Description', type: 'textarea'}
        ]
    },

    venues: {
        title: 'Venues',
        description: 'Manage venue locations and capacity.',
        add: 'Add Venue',
        columns: ['Venue Name', 'Location', 'Capacity', 'Status'],
        fields: [
            {key: 'name', label: 'Venue Name', type: 'text', required: true},
            {key: 'location', label: 'Location', type: 'text', required: true},
            {key: 'capacity', label: 'Capacity', type: 'number', min: 1, required: true},
            {key: 'status', label: 'Status', type: 'select', options: ['Available', 'Unavailable'], required: true},
            {key: 'description', label: 'Description', type: 'textarea'}
        ]
    },

    tickets: {
        title: 'Ticket Types',
        description: 'Manage ticket prices and quantities stored against each event.',
        add: 'Add Ticket Configuration',
        columns: ['Ticket Type', 'Event', 'Price', 'Quantity'],
        fields: [
            {key: 'event_id', label: 'Event', type: 'select', source: 'events', required: true},
            {key: 'price', label: 'Price (RM)', type: 'number', min: 0, step: '0.01', required: true},
            {key: 'quantity', label: 'Total Tickets', type: 'number', min: 0, required: true}
        ]
    }
};

let activeTab = 'events';
let editingId = null;

const $ = id => document.getElementById(id);

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function formatDate(date) {
    if (!date) return '—';

    return new Date(date + 'T00:00:00').toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function updateStats() {
    $('totalEvents').textContent = data.events.length;
    $('totalVenues').textContent = data.venues.length;

    $('totalTickets').textContent = data.events.reduce(
        (sum, event) => sum + Number(event.total_tickets || 0),
        0
    );
}

function statusBadge(status) {
    const className = String(status || '').toLowerCase().replace(/\s+/g, '-');

    return `<span class="status-badge ${escapeHtml(className)}">${escapeHtml(status || '—')}</span>`;
}

function getCells(record) {
    if (activeTab === 'events') {
        return [
            `<strong>${escapeHtml(record.name)}</strong>`,
            escapeHtml(formatDate(record.date)),
            escapeHtml(record.venue),
            statusBadge(record.status)
        ];
    }

    if (activeTab === 'venues') {
        return [
            `<strong>${escapeHtml(record.name)}</strong>`,
            escapeHtml(record.location),
            Number(record.capacity).toLocaleString(),
            statusBadge(record.status)
        ];
    }

    return [
        `<strong>${escapeHtml(record.name)}</strong>`,
        escapeHtml(record.event),
        'RM ' + Number(record.price).toFixed(2),
        Number(record.quantity).toLocaleString()
    ];
}

function render() {
    const config = configs[activeTab];
    const query = $('searchInput').value.trim().toLowerCase();
    const status = $('statusFilter').value;

    $('tableTitle').textContent = config.title;
    $('tableDescription').textContent = config.description;
    $('addButton').textContent = '＋ ' + config.add;

    $('tableHeader').innerHTML =
        config.columns.map(col => `<th>${escapeHtml(col)}</th>`).join('') +
        '<th>ACTIONS</th>';

    const records = data[activeTab].filter(record => {
        const matchesSearch = Object.values(record).some(value =>
            String(value ?? '').toLowerCase().includes(query)
        );

        const matchesStatus = !status ||
            String(record.status || '').toLowerCase() === status.toLowerCase();

        return matchesSearch && matchesStatus;
    });

    $('recordCount').textContent = `${records.length} records`;
    $('showingCount').textContent = records.length;

    if (!records.length) {
        $('tableBody').innerHTML = `
            <tr><td colspan="${config.columns.length + 1}" class="empty-state">
                <div class="empty-icon">▣</div>
                <strong>No ${config.title.toLowerCase()} found</strong>
                <p>Try another search or add a new record.</p>
            </td></tr>`;

        updateStats();
        return;
    }

    $('tableBody').innerHTML = records.map(record => `
        <tr>
            ${getCells(record).map(cell => `<td>${cell}</td>`).join('')}
            <td>
                <div class="action-buttons">
                    <button class="action-button view-action" data-action="view" data-id="${record.id}">View</button>
                    <button class="action-button edit-action" data-action="edit" data-id="${record.id}">Edit</button>
                    <button class="action-button delete-action" data-action="delete" data-id="${record.id}">Delete</button>
                </div>
            </td>
        </tr>
    `).join('');

    updateStats();
}

function switchTab(tab) {
    activeTab = tab;

    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.toggle('active', button.dataset.tab === tab);
    });

    $('searchInput').value = '';
    $('statusFilter').value = '';

    closeForm();
    render();
}

document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => switchTab(button.dataset.tab));
});

$('searchInput').addEventListener('input', render);
$('statusFilter').addEventListener('change', render);

function openForm(id = null) {
    editingId = id;

    const config = configs[activeTab];
    const record = id === null
        ? {}
        : data[activeTab].find(item => Number(item.id) === Number(id));

    if (id !== null && !record) return;

    $('formTitle').textContent =
        (id === null ? 'Add ' : 'Edit ') +
        config.title.replace(/s$/, '');

    $('formFields').innerHTML = config.fields.map(field => {
        let value = record[field.key] ?? '';

        if (field.key === 'event_id' && id !== null) {
            value = record.event_id ?? record.id;
        }

        let control;

        if (field.type === 'select') {
            let options = field.options || [];

            if (field.source === 'venues') {
                options = data.venues.map(item => ({
                    value: item.id,
                    label: item.name
                }));
            } else if (field.source === 'events') {
                options = data.events.map(item => ({
                    value: item.id,
                    label: item.name
                }));
            } else {
                options = options.map(item => ({value: item, label: item}));
            }

            control = `<select id="field_${field.key}" ${field.required ? 'required' : ''}>
                <option value="">Select ${escapeHtml(field.label)}</option>
                ${options.map(option => `
                    <option value="${escapeHtml(option.value)}"
                        ${String(value) === String(option.value) ? 'selected' : ''}>
                        ${escapeHtml(option.label)}
                    </option>
                `).join('')}
            </select>`;
        } else if (field.type === 'textarea') {
            control = `<textarea id="field_${field.key}" ${field.required ? 'required' : ''}>${escapeHtml(value)}</textarea>`;
        } else {
            control = `<input id="field_${field.key}"
                type="${field.type}"
                value="${escapeHtml(value)}"
                ${field.min !== undefined ? `min="${field.min}"` : ''}
                ${field.step ? `step="${field.step}"` : ''}
                ${field.required ? 'required' : ''}>`;
        }

        return `<label class="form-field">
            <span>${escapeHtml(field.label)}</span>
            ${control}
        </label>`;
    }).join('');

    $('formContainer').hidden = false;
    $('formContainer').scrollIntoView({behavior: 'smooth', block: 'nearest'});
}

function closeForm() {
    $('formContainer').hidden = true;
    $('recordForm').reset();
    editingId = null;
}

$('addButton').addEventListener('click', () => {
    if (activeTab === 'venues' && data.venues.length === 0) {
        // Venues can be created from this tab.
    }

    if (activeTab === 'tickets' && data.events.length === 0) {
        alert('Add an event before configuring ticket information.');
        return;
    }

    openForm();
});

$('closeForm').addEventListener('click', closeForm);
$('cancelForm').addEventListener('click', closeForm);

async function sendRequest(url, method, payload = null) {
    const response = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: payload ? JSON.stringify(payload) : null
    });

    const result = await response.json().catch(() => ({}));

    if (!response.ok) {
        let message = result.message || 'The operation could not be completed.';

        if (result.errors) {
            message = Object.values(result.errors).flat().join('\n');
        }

        throw new Error(message);
    }

    return result;
}

/* SAVE: Add or update records */
$('recordForm').addEventListener('submit', async event => {
    event.preventDefault();

    const config = configs[activeTab];
    const record = {};

    config.fields.forEach(field => {
        const input = $('field_' + field.key);

        record[field.key] = field.type === 'number'
            ? Number(input.value)
            : input.value.trim();
    });

    if (activeTab === 'events' &&
        record.date < new Date().toISOString().slice(0, 10)) {
        if (!confirm('This event date is in the past. Do you want to continue?')) {
            return;
        }
    }

    let url;

if (activeTab === 'events') {
    url = editingId === null
        ? '/admin/events/events'
        : `/admin/events/events/${editingId}`;
} else if (activeTab === 'venues') {
    url = editingId === null
        ? '/admin/events/venues'
        : `/admin/events/venues/${editingId}`;
} else {
    alert('Ticket Types routes have not been configured yet.');
    return;
}

    try {
        await sendRequest(url, editingId === null ? 'POST' : 'PUT', record);

        alert(editingId === null
            ? 'Record added successfully.'
            : 'Record updated successfully.');

        closeForm();
        window.location.reload();
    } catch (error) {
        alert(error.message);
    }
});

/* VIEW, EDIT AND DELETE BUTTONS */
$('tableBody').addEventListener('click', async event => {
    const button = event.target.closest('button[data-action]');
    if (!button) return;

    const id = Number(button.dataset.id);

    const record = data[activeTab].find(
        item => Number(item.id) === id
    );

    if (!record) return;

    /* EDIT */
    if (button.dataset.action === 'edit') {
        openForm(id);
        return;
    }

    /* VIEW */
    if (button.dataset.action === 'view') {
        $('viewTitle').textContent = record.name || record.event || 'Record Details';

        $('viewContent').innerHTML = Object.entries(record).map(([key, value]) => `
            <div class="view-row">
                <span>${escapeHtml(key.replace(/_/g, ' '))}</span>
                <strong>${escapeHtml(key === 'date' ? formatDate(value) : value)}</strong>
            </div>
        `).join('');

        $('viewModal').hidden = false;
        return;
    }

    /* DELETE */
    if (button.dataset.action === 'delete') {
        const label = record.name || record.event || 'this record';

        if (!confirm(`Delete "${label}"?`)) return;

        let deleteUrl;

if (activeTab === 'events') {
    deleteUrl = `/admin/events/events/${id}`;
} else if (activeTab === 'venues') {
    deleteUrl = `/admin/events/venues/${id}`;
} else {
    alert('Ticket Types routes have not been configured yet.');
    return;
}

        try {
            await sendRequest(deleteUrl, 'DELETE');

            alert('Record deleted successfully.');
            window.location.reload();
        } catch (error) {
            alert(error.message);
        }
    }
});

function closeView() {
    $('viewModal').hidden = true;
}

$('closeView').addEventListener('click', closeView);
$('doneView').addEventListener('click', closeView);

$('viewModal').addEventListener('click', event => {
    if (event.target === $('viewModal')) closeView();
});

render();
</script>

</body>
</html>
