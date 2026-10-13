@extends('layouts.app') {{-- Ganti dengan nama layout utama anda jika berbeza --}}

@section('content')
<div style="max-width: 800px; margin: 40px auto; padding: 24px; background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color: #102A43; margin-bottom: 20px;">Edit Event: {{ $event->event_name }}</h2>

    <form action="{{ route('organiser.events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Event Name *</label>
            <input type="text" name="event_name" value="{{ old('event_name', $event->event_name) }}" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Description</label>
            <textarea name="description" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">{{ old('description', $event->description) }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Category</label>
            <select name="category" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                <option value="Conference" @selected($event->category == 'Conference')>Conference</option>
                <option value="Workshop" @selected($event->category == 'Workshop')>Workshop</option>
                <option value="Concert" @selected($event->category == 'Concert')>Concert</option>
                <option value="Seminar" @selected($event->category == 'Seminar')>Seminar</option>
                <option value="Sports" @selected($event->category == 'Sports')>Sports</option>
                <option value="Exhibition" @selected($event->category == 'Exhibition')>Exhibition</option>
                <option value="Other" @selected($event->category == 'Other')>Other</option>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Venue *</label>
            <select name="venue_id" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                @foreach ($venues as $venue)
                    <option value="{{ $venue->id }}" @selected($event->venue_id == $venue->id)>
                        {{ $venue->venue_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Event Date *</label>
            <input type="date" name="event_date" value="{{ old('event_date', $event->event_date) }}" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Ticket Price (RM) *</label>
            <input type="number" step="0.01" name="ticket_price" value="{{ old('ticket_price', $event->ticket_price) }}" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Total Tickets *</label>
            <input type="number" name="total_tickets" value="{{ old('total_tickets', $event->total_tickets) }}" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight:bold;">Status *</label>
            <select name="status" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                <option value="draft" @selected($event->status == 'draft')>Draft</option>
                <option value="published" @selected($event->status == 'published')>Published</option>
                <option value="cancelled" @selected($event->status == 'cancelled')>Cancelled</option>
            </select>
        </div>

        <div style="margin-top: 20px; display:flex; gap:10px;">
            <button type="submit" style="padding:10px 20px; background:#102A43; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                Save Changes
            </button>
            <a href="{{ url()->previous() }}" style="padding:10px 20px; background:#e2e8f0; color:#333; text-decoration:none; border-radius:6px;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection