@extends('layouts.organiser')

@section('title', 'Manage Events')
@section('breadcrumb', 'Manage Events')

@section('content')

<div class="page-heading">
    <div>
        <div class="eyebrow">EVENT OPERATIONS</div>
        <h1>Manage Events</h1>
        <p class="subtitle">
            Create, organise and track your events in one place.
        </p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('login') }}" class="btn btn-light">
            <i class="fa-solid fa-right-to-bracket"></i>
            Login
        </a>

        <button class="btn btn-primary" id="addEventBtn" type="button">
            <i class="fa-solid fa-plus"></i>
            Add New Event
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success" role="status">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Please check the following:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="panel table-panel">

    <div class="table-toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    id="eventSearch"
                    type="search"
                    placeholder="Search event name or venue..."
                    aria-label="Search events"
                >
            </div>
        </div>

        <div class="toolbar-right">
            <select
                class="field"
                id="eventStatusFilter"
                aria-label="Filter event status"
                style="width:auto"
            >
                <option value="">All statuses</option>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="eventsTable">

                @forelse ($events as $event)

                    @php
                        $statusKey = strtolower(
                            (string) ($event->status ?? 'draft')
                        );

                        if (!in_array(
                            $statusKey,
                            ['published', 'draft', 'cancelled'],
                            true
                        )) {
                            $statusKey = 'draft';
                        }

                        $statusLabel = ucfirst($statusKey);

                        $venue = $venues->firstWhere(
                            'id',
                            (int) $event->venue_id
                        );

                        $venueName = $venue->venue_name
                            ?? $venue->name
                            ?? ('Venue #' . $event->venue_id);
                    @endphp

                    <tr
                        data-event-row
                        data-event-name="{{ $event->event_name }}"
                        data-venue-name="{{ $venueName }}"
                        data-status="{{ $statusKey }}"
                    >
                        <td>
                            <span class="cell-main">
                                {{ $event->event_name }}
                            </span>

                            <span class="cell-sub">
                                EVT-{{ str_pad(
                                    $event->id,
                                    3,
                                    '0',
                                    STR_PAD_LEFT
                                ) }}
                            </span>
                        </td>

                        <td>
                            {{ \Illuminate\Support\Carbon::parse(
                                $event->event_date
                            )->format('Y-m-d') }}
                        </td>

                        <td>{{ $venueName }}</td>

                        <td>{{ $event->total_tickets }}</td>

                        <td>
                            <span class="status status-{{ $statusKey }}">
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td>
                            <div class="action-group">

                                <button
                                    class="table-action"
                                    type="button"
                                    data-action="view"
                                    title="View"
                                    aria-label="View event"
                                    data-id="{{ $event->id }}"
                                    data-event-name="{{ $event->event_name }}"
                                    data-description="{{ $event->description ?? '' }}"
                                    data-category="{{ $event->category ?? '' }}"
                                    data-event-date="{{ substr((string) $event->event_date, 0, 10) }}"
                                    data-venue-id="{{ $event->venue_id }}"
                                    data-start-time="{{ substr((string) $event->start_time, 0, 5) }}"
                                    data-end-time="{{ substr((string) $event->end_time, 0, 5) }}"
                                    data-ticket-price="{{ $event->ticket_price }}"
                                    data-total-tickets="{{ $event->total_tickets }}"
                                    data-status="{{ $statusKey }}"
                                >
                                    <i class="fa-regular fa-eye"></i>
                                </button>

                                <button
                                    class="table-action"
                                    type="button"
                                    data-action="edit"
                                    title="Edit"
                                    aria-label="Edit event"
                                    data-id="{{ $event->id }}"
                                    data-event-name="{{ $event->event_name }}"
                                    data-description="{{ $event->description ?? '' }}"
                                    data-category="{{ $event->category ?? '' }}"
                                    data-event-date="{{ substr((string) $event->event_date, 0, 10) }}"
                                    data-venue-id="{{ $event->venue_id }}"
                                    data-start-time="{{ substr((string) $event->start_time, 0, 5) }}"
                                    data-end-time="{{ substr((string) $event->end_time, 0, 5) }}"
                                    data-ticket-price="{{ $event->ticket_price }}"
                                    data-total-tickets="{{ $event->total_tickets }}"
                                    data-status="{{ $statusKey }}"
                                >
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'organiser.manage-events.destroy',
                                        $event->id
                                    ) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this event?')"
                                    style="display:inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="table-action delete"
                                        type="submit"
                                        title="Delete"
                                        aria-label="Delete event"
                                    >
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px;">
                            No events found. Click "Add New Event" to create one.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span id="eventsCount">
            Showing {{ $events->count() }} events
        </span>

        <button
            class="btn btn-light btn-small"
            id="resetEvents"
            type="button"
        >
            Reset filters
        </button>
    </div>

</section>


{{-- Add / Edit / View Event Dialog --}}

<dialog id="eventDialog" class="event-dialog">

    <div class="event-dialog-header">
        <div>
            <div class="eyebrow">EVENT OPERATIONS</div>
            <h2 id="eventDialogTitle">Add New Event</h2>
        </div>

        <button
            type="button"
            id="closeEventDialog"
            class="table-action"
            aria-label="Close dialog"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <form
        id="eventForm"
        method="POST"
        action="{{ route('organiser.manage-events.store') }}"
    >
        @csrf

        <input
            type="hidden"
            id="httpMethod"
            name="_method"
            value="PUT"
            disabled
        >

        <div class="event-form-grid">

            <div class="form-field full-width">
                <label for="formEventName">Event name</label>

                <input
                    class="field"
                    id="formEventName"
                    name="event_name"
                    type="text"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-field">
                <label for="formCategory">Category</label>

                <input
                    class="field"
                    id="formCategory"
                    name="category"
                    type="text"
                    maxlength="100"
                >
            </div>

            <div class="form-field">
                <label for="formVenue">Venue</label>

                <select
                    class="field"
                    id="formVenue"
                    name="venue_id"
                    required
                >
                    <option value="">Select a venue</option>

                    @foreach ($venues as $venueOption)
                        <option value="{{ $venueOption->id }}">
                            {{ $venueOption->venue_name
                                ?? $venueOption->name
                                ?? ('Venue #' . $venueOption->id) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-field">
                <label for="formEventDate">Event date</label>

                <input
                    class="field"
                    id="formEventDate"
                    name="event_date"
                    type="date"
                    required
                >
            </div>

            <div class="form-field">
                <label for="formStatus">Status</label>

                <select
                    class="field"
                    id="formStatus"
                    name="status"
                    required
                >
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="form-field">
                <label for="formStartTime">Start time</label>

                <input
                    class="field"
                    id="formStartTime"
                    name="start_time"
                    type="time"
                    required
                >
            </div>

            <div class="form-field">
                <label for="formEndTime">End time</label>

                <input
                    class="field"
                    id="formEndTime"
                    name="end_time"
                    type="time"
                    required
                >
            </div>

            <div class="form-field">
                <label for="formTicketPrice">Ticket price (RM)</label>

                <input
                    class="field"
                    id="formTicketPrice"
                    name="ticket_price"
                    type="number"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-field">
                <label for="formTotalTickets">Capacity</label>

                <input
                    class="field"
                    id="formTotalTickets"
                    name="total_tickets"
                    type="number"
                    min="1"
                    step="1"
                    required
                >
            </div>

            <div class="form-field full-width">
                <label for="formDescription">Description</label>

                <textarea
                    class="field"
                    id="formDescription"
                    name="description"
                    rows="4"
                ></textarea>
            </div>

        </div>

        <div class="event-dialog-footer">
            <button
                type="button"
                class="btn btn-light"
                id="cancelEventDialog"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="btn btn-primary"
                id="saveEventBtn"
            >
                Save Event
            </button>
        </div>
    </form>

</dialog>


{{-- View / Edit / Filter JavaScript --}}

<style>
    .event-dialog {
        width: min(760px, calc(100% - 32px));
        max-height: 90vh;
        overflow-y: auto;
        padding: 24px;
        border: 1px solid #d9e2ec;
        border-radius: 16px;
        color: #102a43;
    }

    .event-dialog::backdrop {
        background: rgba(7, 26, 43, 0.55);
    }

    .event-dialog-header,
    .event-dialog-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .event-dialog-header {
        margin-bottom: 24px;
    }

    .event-dialog-header h2 {
        margin: 5px 0 0;
    }

    .event-dialog-footer {
        justify-content: flex-end;
        margin-top: 24px;
    }

    .event-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .form-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .form-field label {
        font-size: 13px;
        font-weight: 600;
    }

    .form-field .field {
        width: 100%;
        box-sizing: border-box;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .event-dialog input:disabled,
    .event-dialog select:disabled,
    .event-dialog textarea:disabled {
        opacity: 0.75;
        cursor: not-allowed;
    }

    .alert {
        margin: 0 0 18px;
        padding: 12px 16px;
        border-radius: 10px;
    }

    .alert-success {
        background: #edfdf3;
        color: #166534;
    }

    .alert-danger {
        background: #fff1f2;
        color: #9f1239;
    }

    @media (max-width: 600px) {
        .event-form-grid {
            grid-template-columns: 1fr;
        }

        .event-dialog {
            padding: 18px;
        }

        .full-width {
            grid-column: auto;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addButton = document.getElementById('addEventBtn');
    const dialog = document.getElementById('eventDialog');
    const closeButton = document.getElementById('closeEventDialog');
    const cancelButton = document.getElementById('cancelEventDialog');
    const form = document.getElementById('eventForm');
    const methodInput = document.getElementById('httpMethod');
    const title = document.getElementById('eventDialogTitle');
    const saveButton = document.getElementById('saveEventBtn');

    const baseUrl = @json(url('/organiser/manage-events'));
    const storeUrl = @json(route('organiser.manage-events.store'));

    const fieldIds = {
        event_name: 'formEventName',
        description: 'formDescription',
        category: 'formCategory',
        venue_id: 'formVenue',
        event_date: 'formEventDate',
        start_time: 'formStartTime',
        end_time: 'formEndTime',
        ticket_price: 'formTicketPrice',
        total_tickets: 'formTotalTickets',
        status: 'formStatus'
    };

    function setFieldValues(button) {
        Object.keys(fieldIds).forEach(function (key) {
            const field = document.getElementById(fieldIds[key]);
            field.value = button.dataset[key] ?? '';
        });
    }

    function setReadOnly(readOnly) {
        Object.values(fieldIds).forEach(function (id) {
            document.getElementById(id).disabled = readOnly;
        });

        saveButton.style.display = readOnly ? 'none' : '';
        methodInput.disabled = readOnly;
    }

    function openAddDialog() {
        form.reset();
        form.action = storeUrl;

        methodInput.disabled = true;
        methodInput.value = 'PUT';

        title.textContent = 'Add New Event';
        saveButton.textContent = 'Create Event';

        setReadOnly(false);
        dialog.showModal();
    }

    function openEventDialog(button, mode) {
        form.reset();
        setFieldValues(button);

        const eventId = button.dataset.id;
        form.action = baseUrl + '/' + encodeURIComponent(eventId);

        if (mode === 'view') {
            title.textContent = 'View Event';
            saveButton.textContent = 'Save Event';
            setReadOnly(true);
        } else {
            title.textContent = 'Edit Event';
            saveButton.textContent = 'Update Event';

            methodInput.value = 'PUT';
            methodInput.disabled = false;

            setReadOnly(false);
        }

        dialog.showModal();
    }

    addButton.addEventListener('click', openAddDialog);

    document.querySelectorAll('[data-action="view"]').forEach(function (button) {
        button.addEventListener('click', function () {
            openEventDialog(button, 'view');
        });
    });

    document.querySelectorAll('[data-action="edit"]').forEach(function (button) {
        button.addEventListener('click', function () {
            openEventDialog(button, 'edit');
        });
    });

    function closeDialog() {
        dialog.close();
    }

    closeButton.addEventListener('click', closeDialog);
    cancelButton.addEventListener('click', closeDialog);

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            closeDialog();
        }
    });

    // Search and status filters.
    const searchInput = document.getElementById('eventSearch');
    const statusFilter = document.getElementById('eventStatusFilter');
    const resetButton = document.getElementById('resetEvents');
    const eventsCount = document.getElementById('eventsCount');

    const rows = Array.from(
        document.querySelectorAll('#eventsTable tr[data-event-row]')
    );

    function applyFilters() {
        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value.toLowerCase();

        let visibleCount = 0;

        rows.forEach(function (row) {
            const eventName =
                (row.dataset.eventName || '').toLowerCase();

            const venueName =
                (row.dataset.venueName || '').toLowerCase();

            const rowStatus =
                (row.dataset.status || '').toLowerCase();

            const matchesSearch =
                eventName.includes(searchValue) ||
                venueName.includes(searchValue);

            const matchesStatus =
                selectedStatus === '' ||
                rowStatus === selectedStatus;

            const visible = matchesSearch && matchesStatus;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }
        });

        eventsCount.textContent =
            'Showing ' + visibleCount + ' of ' + rows.length + ' events';
    }

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);

    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        statusFilter.value = '';
        applyFilters();
    });

    applyFilters();
});
</script>

@endsection