
@extends('layouts.organiser')

@section('title', 'Manage Events')
@section('breadcrumb', 'Manage Events')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">EVENT OPERATIONS</div>
        <h1>Manage Events</h1>
        <p class="subtitle">Create, organise and track your events in one place.</p>
    </div>
    <button class="btn btn-primary" id="addEventBtn">
        <i class="fa-solid fa-plus"></i> Add New Event
    </button>
</div>

<section class="panel table-panel">
    <div class="table-toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="eventSearch" type="search" placeholder="Search event name or venue...">
            </div>
        </div>
        <div class="toolbar-right">
            <select class="field" id="eventStatusFilter" aria-label="Filter event status" style="width:auto">
                <option value="">All statuses</option>
                <option value="Published">Published</option>
                <option value="Draft">Draft</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Event</th><th>Date</th><th>Venue</th>
                    <th>Capacity</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody id="eventsTable">
                <tr>
                    <td><span class="cell-main">Digital Innovation Summit</span><span class="cell-sub">EVT-001</span></td>
                    <td>2026-10-18</td><td>Main Convention Hall</td><td>300</td>
                    <td><span class="status status-published">Published</span></td>
                    <td><div class="action-group">
                        <button class="table-action" data-action="view" title="View"><i class="fa-regular fa-eye"></i></button>
                        <button class="table-action" data-action="edit" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button class="table-action delete" data-action="delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </div></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Creative Minds Workshop</span><span class="cell-sub">EVT-002</span></td>
                    <td>2026-10-24</td><td>Innovation Studio</td><td>80</td>
                    <td><span class="status status-published">Published</span></td>
                    <td><div class="action-group">
                        <button class="table-action" data-action="view" title="View"><i class="fa-regular fa-eye"></i></button>
                        <button class="table-action" data-action="edit" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button class="table-action delete" data-action="delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </div></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Future Leaders Forum</span><span class="cell-sub">EVT-003</span></td>
                    <td>2026-11-02</td><td>Conference Room A</td><td>120</td>
                    <td><span class="status status-draft">Draft</span></td>
                    <td><div class="action-group">
                        <button class="table-action" data-action="view" title="View"><i class="fa-regular fa-eye"></i></button>
                        <button class="table-action" data-action="edit" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button class="table-action delete" data-action="delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </div></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Community Tech Day</span><span class="cell-sub">EVT-004</span></td>
                    <td>2026-11-15</td><td>Community Auditorium</td><td>200</td>
                    <td><span class="status status-cancelled">Cancelled</span></td>
                    <td><div class="action-group">
                        <button class="table-action" data-action="view" title="View"><i class="fa-regular fa-eye"></i></button>
                        <button class="table-action" data-action="edit" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button class="table-action delete" data-action="delete" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </div></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <span id="eventsCount">Showing 4 events</span>
        <button class="btn btn-light btn-small" id="resetEvents">Reset filters</button>
    </div>
</section>
@endsection
