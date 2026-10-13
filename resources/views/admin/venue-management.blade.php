
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Venue Management | AEvent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin-venue-management.css') }}">

    <!-- LOGOUT BUTTON STYLE -->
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
            border: 1px solid #D9E2EC;
            border-radius: 10px;
            background: #FFFFFF;
            color: #62768A;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sidebar-logout-button:hover {
            background: #EEF5FA;
            border-color: #D9EAF7;
            color: #102A43;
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

    <!-- SIDEBAR: ORIGINAL LAYOUT -->
    <aside class="sidebar">

        <a href="/events" class="brand">
            <span class="brand-icon">A</span>
            <span>AEvent</span>
        </a>

        <p class="nav-label">WORKSPACE</p>

        <nav class="navigation">
            <a href="{{ route('admin.events') }}" class="nav-link">
                <span>▣</span> Event Management
            </a>

            <a href="{{ route('admin.venues') }}" class="nav-link active">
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

        <!-- LOGOUT BUTTON: ADDED -->
        <form
            action="{{ route('logout') }}"
            method="POST"
            class="sidebar-logout-form"
            onsubmit="return confirm('Are you sure you want to log out?');"
        >
            @csrf

            <button type="submit" class="sidebar-logout-button">
                <span class="sidebar-logout-icon">↪</span>
                <span class="sidebar-logout-label">Logout</span>
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <div>
                <p class="breadcrumb">Workspace / Management</p>
                <h1>Venue Management</h1>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span class="admin-label">Administrator</span>
            </div>
        </header>

        <!-- WELCOME BANNER -->
        <section class="welcome-section">
            <div class="welcome-content">
                <p class="eyebrow">AEVENT MANAGEMENT</p>

                <h2>Manage venues, <span>your way.</span></h2>

                <p class="welcome-description">
                    Organise your event spaces, manage venue information,
                    and keep availability details updated in one place.
                </p>
            </div>

            <div class="welcome-decoration">
                <span>⌂</span>
            </div>
        </section>

        <!-- DATABASE STATISTICS -->
        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span>Total Venues</span>
                    <span class="stat-icon">⌂</span>
                </div>

                <h3 id="totalVenues">{{ $totalVenues }}</h3>
                <p>All registered venues</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Available Venues</span>
                    <span class="stat-icon">✓</span>
                </div>

                <h3 id="availableVenues">{{ $availableVenues }}</h3>
                <p>Venues currently marked available</p>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Unavailable Venues</span>
                    <span class="stat-icon">◷</span>
                </div>

                <h3 id="unavailableVenues">{{ $unavailableVenues }}</h3>
                <p>Venues not currently available</p>
            </article>

        </section>

        <!-- MANAGEMENT PANEL -->
        <section class="management-panel">

            <div class="panel-heading">
                <div>
                    <p class="eyebrow">VENUE DIRECTORY</p>
                    <h2>Manage your venues</h2>
                    <p>View, add, update and manage your event spaces.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="success-message" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message" role="alert">
                    <strong>Please correct the following:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- SEARCH AND FILTER: DATABASE GET REQUEST -->
            <form
                class="toolbar"
                id="filterForm"
                method="GET"
                action="{{ route('admin.venues') }}"
            >

                <label class="search-box">
                    <span>⌕</span>

                    <input
                        type="search"
                        id="searchInput"
                        name="search"
                        placeholder="Search venue name or location..."
                        aria-label="Search venues"
                        value="{{ request('search') }}"
                    >
                </label>

                <select id="statusFilter" name="status" aria-label="Filter by status">
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>
                        All statuses
                    </option>

                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>
                        Unavailable
                    </option>
                </select>

                <button type="button" class="secondary-button" id="resetButton">
                    Reset
                </button>

                <button type="button" class="primary-button" id="addVenueButton">
                    <span>＋</span> Add Venue
                </button>

            </form>

            <!-- ADD / EDIT FORM -->
            <section class="form-container" id="formContainer" hidden>

                <div class="form-heading">
                    <div>
                        <p class="eyebrow">VENUE DETAILS</p>
                        <h3 id="formTitle">Add New Venue</h3>
                    </div>

                    <button
                        type="button"
                        class="close-button"
                        id="closeFormButton"
                        aria-label="Close form"
                    >×</button>
                </div>

                <form
                    id="venueForm"
                    method="POST"
                    action="{{ route('admin.venues.store') }}"
                >
                    @csrf

                    <input type="hidden" id="venueId" value="">
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="form-grid">

                        <div class="form-field">
                            <label for="venueName">Venue Name *</label>
                            <input
                                type="text"
                                id="venueName"
                                name="venue_name"
                                placeholder="e.g. Grand Hall"
                                maxlength="255"
                                value="{{ old('venue_name') }}"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="venueLocation">Location *</label>
                            <input
                                type="text"
                                id="venueLocation"
                                name="address"
                                placeholder="e.g. Kuala Lumpur"
                                maxlength="255"
                                value="{{ old('address') }}"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="venueCapacity">Capacity *</label>
                            <input
                                type="number"
                                id="venueCapacity"
                                name="capacity"
                                placeholder="e.g. 500"
                                min="1"
                                max="1000000"
                                value="{{ old('capacity') }}"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="venueStatus">Status *</label>
                            <select id="venueStatus" name="status" required>
                                <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>
                                    Available
                                </option>
                                <option value="unavailable" {{ old('status') === 'unavailable' ? 'selected' : '' }}>
                                    Unavailable
                                </option>
                            </select>
                        </div>

                        <div class="form-field full-width">
                            <label for="venueDescription">Description</label>
                            <textarea
                                id="venueDescription"
                                name="description"
                                rows="3"
                                placeholder="Enter a short description of the venue..."
                            >{{ old('description') }}</textarea>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button
                            type="button"
                            class="secondary-button"
                            id="cancelFormButton"
                        >
                            Cancel
                        </button>

                        <button type="submit" class="primary-button" id="saveVenueButton">
                            Save Venue
                        </button>
                    </div>

                </form>
            </section>

            <!-- TABLE HEADING -->
            <div class="table-heading">
                <div>
                    <h3>All Venues</h3>
                    <p>Review venue details and manage their availability.</p>
                </div>

                <span class="record-label" id="recordCount">
                    {{ $venues->count() }} {{ $venues->count() === 1 ? 'record' : 'records' }}
                </span>
            </div>

            <!-- DATABASE VENUE TABLE -->
            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>VENUE</th>
                            <th>LOCATION</th>
                            <th>CAPACITY</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody id="venueTableBody">

                    @forelse($venues as $venue)
                        <tr>
                            <td>
                                <div class="venue-name">
                                    <span class="venue-icon">⌂</span>
                                    <div>
                                        <strong>{{ $venue->venue_name }}</strong>
                                        <small>Venue ID: {{ $venue->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $venue->address }}</td>

                            <td>
                                <span class="capacity-value">
                                    {{ number_format($venue->capacity) }}
                                </span>
                                <span class="capacity-label">people</span>
                            </td>

                            <td>
                                <span class="status-badge {{ $venue->status === 'available' ? 'available' : 'unavailable' }}">
                                    {{ ucfirst($venue->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        type="button"
                                        class="action-button view-action"
                                        data-action="view"
                                        data-id="{{ $venue->id }}"
                                        data-name="{{ $venue->venue_name }}"
                                        data-address="{{ $venue->address }}"
                                        data-capacity="{{ $venue->capacity }}"
                                        data-status="{{ $venue->status }}"
                                        data-description="{{ $venue->description ?? '' }}"
                                        data-created="{{ $venue->created_at ?? '' }}"
                                    >View</button>

                                    <button
                                        type="button"
                                        class="action-button edit-action"
                                        data-action="edit"
                                        data-id="{{ $venue->id }}"
                                        data-name="{{ $venue->venue_name }}"
                                        data-address="{{ $venue->address }}"
                                        data-capacity="{{ $venue->capacity }}"
                                        data-status="{{ $venue->status }}"
                                        data-description="{{ $venue->description ?? '' }}"
                                    >Edit</button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.venues.destroy', $venue->id) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this venue?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-button delete-action"
                                        >Delete</button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:25px">
                                No venues found. Try another search or add a new venue.
                            </td>
                        </tr>
                    @endforelse

                    </tbody>
                </table>

                <div class="empty-state" id="emptyState" hidden>
                    <div class="empty-icon">⌂</div>
                    <strong>No venues found</strong>
                    <p>Try another search or add a new venue to get started.</p>
                </div>

            </div>

            <!-- PANEL FOOTER -->
            <div class="panel-footer">
                <span>Showing <strong id="visibleCount">{{ $venues->count() }}</strong> venues</span>
                <span>AEvent Venue Directory</span>
            </div>

        </section>

        <footer class="page-footer">
            <span>© 2026 AEvent. All rights reserved.</span>
            <span>Venue Management Workspace</span>
        </footer>

    </main>
</div>

<!-- VIEW VENUE MODAL -->
<div class="modal-overlay" id="viewModal" hidden>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="viewModalTitle">

        <div class="modal-heading">
            <div>
                <p class="eyebrow">VENUE INFORMATION</p>
                <h2 id="viewModalTitle">Venue Details</h2>
            </div>

            <button
                type="button"
                class="close-button"
                id="closeModalButton"
                aria-label="Close venue details"
            >×</button>
        </div>

        <div id="viewContent"></div>

        <div class="modal-actions">
            <button type="button" class="secondary-button" id="modalCloseButton">
                Close
            </button>

            <button type="button" class="primary-button" id="modalEditButton">
                Edit Venue
            </button>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const venueForm = document.getElementById('venueForm');
    const formContainer = document.getElementById('formContainer');
    const formTitle = document.getElementById('formTitle');
    const formMethod = document.getElementById('formMethod');

    const venueIdInput = document.getElementById('venueId');
    const venueNameInput = document.getElementById('venueName');
    const venueLocationInput = document.getElementById('venueLocation');
    const venueCapacityInput = document.getElementById('venueCapacity');
    const venueStatusInput = document.getElementById('venueStatus');
    const venueDescriptionInput = document.getElementById('venueDescription');

    const viewModal = document.getElementById('viewModal');
    const viewContent = document.getElementById('viewContent');

    const storeUrl = @json(route('admin.venues.store'));
    const updateUrlTemplate = @json(url('/admin/venues/__VENUE_ID__'));

    let currentViewId = null;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function openAddForm() {
        venueForm.reset();

        venueForm.action = storeUrl;
        venueIdInput.value = '';
        formMethod.value = 'POST';

        venueStatusInput.value = 'available';

        formTitle.textContent = 'Add New Venue';
        document.getElementById('saveVenueButton').textContent = 'Save Venue';

        formContainer.hidden = false;
        viewModal.hidden = true;

        formContainer.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        venueNameInput.focus();
    }

    function openEditForm(button) {
        const data = button.dataset;

        venueForm.action = updateUrlTemplate.replace(
            '__VENUE_ID__',
            encodeURIComponent(data.id)
        );

        venueIdInput.value = data.id;
        formMethod.value = 'PUT';

        venueNameInput.value = data.name || '';
        venueLocationInput.value = data.address || '';
        venueCapacityInput.value = data.capacity || '';
        venueStatusInput.value = data.status || 'available';
        venueDescriptionInput.value = data.description || '';

        formTitle.textContent = 'Edit Venue';
        document.getElementById('saveVenueButton').textContent = 'Update Venue';

        currentViewId = Number(data.id);
        viewModal.hidden = true;
        formContainer.hidden = false;

        formContainer.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        venueNameInput.focus();
    }

    function closeForm() {
        formContainer.hidden = true;
        venueForm.reset();
        venueIdInput.value = '';
        formMethod.value = 'POST';
        venueForm.action = storeUrl;
    }

    function openViewModal(button) {
        const data = button.dataset;
        currentViewId = Number(data.id);

        const details = [
            ['Venue ID', data.id],
            ['Venue Name', data.name],
            ['Location', data.address],
            ['Capacity', Number(data.capacity).toLocaleString() + ' people'],
            ['Status', data.status === 'available' ? 'Available' : 'Unavailable'],
            ['Description', data.description || 'No description provided'],
            ['Created At', data.created || 'Not available']
        ];

        viewContent.innerHTML = details.map(function ([label, value]) {
            return `
                <div class="view-row">
                    <span>${escapeHTML(label)}</span>
                    <strong>${escapeHTML(value)}</strong>
                </div>
            `;
        }).join('');

        viewModal.hidden = false;
    }

    function closeViewModal() {
        viewModal.hidden = true;
        currentViewId = null;
    }

    // ADD VENUE
    document.getElementById('addVenueButton')
        .addEventListener('click', openAddForm);

    // CLOSE / CANCEL FORM
    document.getElementById('closeFormButton')
        .addEventListener('click', closeForm);

    document.getElementById('cancelFormButton')
        .addEventListener('click', closeForm);

    // VIEW AND EDIT VENUE
    document.getElementById('venueTableBody')
        .addEventListener('click', function (event) {

            const button = event.target.closest('button[data-action]');

            if (!button) {
                return;
            }

            if (button.dataset.action === 'view') {
                openViewModal(button);
            }

            if (button.dataset.action === 'edit') {
                openEditForm(button);
            }
        });

    // EDIT FROM VIEW MODAL
    document.getElementById('modalEditButton')
        .addEventListener('click', function () {

            if (currentViewId === null) {
                return;
            }

            const editButton = document.querySelector(
                '#venueTableBody button[data-action="edit"][data-id="' +
                currentViewId + '"]'
            );

            if (editButton) {
                openEditForm(editButton);
            }
        });

    // CLOSE VIEW MODAL
    document.getElementById('closeModalButton')
        .addEventListener('click', closeViewModal);

    document.getElementById('modalCloseButton')
        .addEventListener('click', closeViewModal);

    viewModal.addEventListener('click', function (event) {
        if (event.target === viewModal) {
            closeViewModal();
        }
    });

    // SEARCH: SUBMIT TO DATABASE
    const filterForm = document.getElementById('filterForm');

    document.getElementById('searchInput')
        .addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                filterForm.requestSubmit();
            }
        });

    // FILTER: SUBMIT TO DATABASE
    document.getElementById('statusFilter')
        .addEventListener('change', function () {
            filterForm.requestSubmit();
        });

    // RESET SEARCH AND FILTER
    document.getElementById('resetButton')
        .addEventListener('click', function () {
            window.location.href = @json(route('admin.venues'));
        });

    // SHOW FORM AGAIN IF VALIDATION FAILED
    @if($errors->any())
        formContainer.hidden = false;
        formTitle.textContent = @json(old('_method') === 'PUT' ? 'Edit Venue' : 'Add New Venue');
        document.getElementById('saveVenueButton').textContent =
            @json(old('_method') === 'PUT' ? 'Update Venue' : 'Save Venue');
    @endif

    // CLOSE MODAL WITH ESCAPE
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (!viewModal.hidden) {
                closeViewModal();
            } else if (!formContainer.hidden) {
                closeForm();
            }
        }
    });

});
</script>

</body>
</html>
