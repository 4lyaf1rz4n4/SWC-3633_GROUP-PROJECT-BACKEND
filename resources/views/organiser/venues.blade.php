
@extends('layouts.organiser')

@section('title', 'Manage Venues')
@section('breadcrumb', 'Manage Venues')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">VENUE DIRECTORY</div>
        <h1>Manage Venues</h1>
        <p class="subtitle">Explore venue details and review their availability.</p>
    </div>
</div>

<section class="panel table-panel">
    <div class="table-toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="venueSearch" type="search" placeholder="Search venue name or location...">
            </div>
        </div>
        <div class="toolbar-right">
            <select class="field" id="venueAvailabilityFilter" style="width:auto">
                <option value="">All venues</option>
                <option value="Available">Available</option>
                <option value="Occupied">Occupied</option>
                <option value="Maintenance">Maintenance</option>
            </select>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Venue</th><th>Location</th><th>Capacity</th><th>Facilities</th><th>Availability</th><th>Action</th></tr>
            </thead>
            <tbody id="venuesTable">
                <tr>
                    <td><span class="cell-main">Main Convention Hall</span><span class="cell-sub">VEN-001</span></td>
                    <td>Level 1, Main Building</td><td>300 people</td><td>Projector, Sound System</td>
                    <td><span class="status status-available">Available</span></td>
                    <td><button class="btn btn-light btn-small" data-action="view">View Details</button></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Innovation Studio</span><span class="cell-sub">VEN-002</span></td>
                    <td>Level 2, East Wing</td><td>80 people</td><td>Computers, Wi-Fi</td>
                    <td><span class="status status-available">Available</span></td>
                    <td><button class="btn btn-light btn-small" data-action="view">View Details</button></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Conference Room A</span><span class="cell-sub">VEN-003</span></td>
                    <td>Level 3, Main Building</td><td>120 people</td><td>Screen, Video Conferencing</td>
                    <td><span class="status status-cancelled">Occupied</span></td>
                    <td><button class="btn btn-light btn-small" data-action="view">View Details</button></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Community Auditorium</span><span class="cell-sub">VEN-004</span></td>
                    <td>Ground Floor, West Wing</td><td>200 people</td><td>Stage, Sound System</td>
                    <td><span class="status status-pending">Maintenance</span></td>
                    <td><button class="btn btn-light btn-small" data-action="view">View Details</button></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Meeting Room B</span><span class="cell-sub">VEN-005</span></td>
                    <td>Level 2, Main Building</td><td>30 people</td><td>Display, Whiteboard</td>
                    <td><span class="status status-available">Available</span></td>
                    <td><button class="btn btn-light btn-small" data-action="view">View Details</button></td>
                </tr>
                <tr>
                    <td><span class="cell-main">Training Lab</span><span class="cell-sub">VEN-006</span></td>
                    <td>Level 1, East Wing</td><td>50 people</td><td>Computers, Wi-Fi</td>
                    <td><span class="status status-available">Available</span></td>
                    <td><button class="btn btn-light btn-small" data-action="view">View Details</button></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <span id="venuesCount">Showing 6 venues</span>
        <button class="btn btn-light btn-small" id="resetVenues">Reset filters</button>
    </div>
</section>
@endsection
