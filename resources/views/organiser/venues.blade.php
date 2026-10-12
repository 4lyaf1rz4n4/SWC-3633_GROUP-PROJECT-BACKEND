@extends('layouts.organiser')

@section('title', 'Venues')
@section('breadcrumb', 'Venues')

@section('content')

<section class="welcome-section">
    <div class="welcome-content">

        <p class="eyebrow">AEVENT ORGANISER</p>

        <h2>
            Explore venues,
            <span>plan your next event.</span>
        </h2>

        <p class="welcome-description">
            Browse available event spaces and find the right
            venue for your event. Venue records are managed
            by administrators.
        </p>

    </div>

    <div class="welcome-decoration">
        <i class="fa-solid fa-building"></i>
    </div>
</section>


<section class="stats-grid">

    <article class="stat-card">
        <div class="stat-top">
            <span>Total Venues</span>
            <span class="stat-icon">
                <i class="fa-solid fa-building"></i>
            </span>
        </div>

        <h3>{{ number_format($totalVenues) }}</h3>
        <p>All registered venues</p>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Available Venues</span>
            <span class="stat-icon">
                <i class="fa-solid fa-circle-check"></i>
            </span>
        </div>

        <h3>{{ number_format($availableVenues) }}</h3>
        <p>Currently marked available</p>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span>Unavailable Venues</span>
            <span class="stat-icon">
                <i class="fa-regular fa-clock"></i>
            </span>
        </div>

        <h3>{{ number_format($unavailableVenues) }}</h3>
        <p>Currently marked unavailable</p>
    </article>

</section>


<section class="management-panel">

    <div class="panel-heading">

        <div>
            <p class="eyebrow">VENUE DIRECTORY</p>
            <h2>Browse Event Venues</h2>
            <p>Search venues and review availability.</p>
        </div>

    </div>

    <form
        class="toolbar"
        action="{{ url('/organiser/venues') }}"
        method="GET"
    >

        <label class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                name="search"
                type="search"
                placeholder="Search venue name or location..."
                value="{{ request('search') }}"
                aria-label="Search venues"
            >
        </label>

        <select
            name="status"
            class="field"
            aria-label="Filter venue status"
        >
            <option
                value="all"
                @selected(request('status', 'all') === 'all')
            >
                All statuses
            </option>

            <option
                value="available"
                @selected(request('status') === 'available')
            >
                Available
            </option>

            <option
                value="unavailable"
                @selected(request('status') === 'unavailable')
            >
                Unavailable
            </option>
        </select>

        <button type="submit" class="primary-button">
            Search
        </button>

        <a
            href="{{ url('/organiser/venues') }}"
            class="secondary-button"
        >
            Reset
        </a>

    </form>


    <div class="table-heading">
        <div>
            <h3>Venue Directory</h3>
            <p>Browse venues registered in AEvent.</p>
        </div>

        <span class="record-label">
            {{ $venues->count() }} records
        </span>
    </div>


    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>VENUE</th>
                    <th>LOCATION</th>
                    <th>CAPACITY</th>
                    <th>STATUS</th>
                    <th>DESCRIPTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($venues as $venue)

                    <tr>
                        <td>
                            <div class="venue-name">

                                <span class="venue-icon">
                                    <i class="fa-solid fa-building"></i>
                                </span>

                                <div>
                                    <strong>
                                        {{ $venue->venue_name }}
                                    </strong>

                                    <small>
                                        Venue ID: {{ $venue->id }}
                                    </small>
                                </div>

                            </div>
                        </td>

                        <td>
                            {{ $venue->address }}
                        </td>

                        <td>
                            {{ number_format($venue->capacity) }}
                            people
                        </td>

                        <td>
                            <span class="status-badge
                                {{ $venue->status === 'available'
                                    ? 'available'
                                    : 'unavailable' }}">

                                {{ ucfirst($venue->status) }}

                            </span>
                        </td>

                        <td>
                            {{ $venue->description ?: 'No description provided' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            style="text-align:center;padding:25px;">

                            No venues found for this search.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="panel-footer">

        <span>
            Showing
            <strong>{{ $venues->count() }}</strong>
            venues
        </span>

        <span>AEvent Venue Directory</span>

    </div>

</section>

@endsection