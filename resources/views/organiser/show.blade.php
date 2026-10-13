@extends('layouts.app') {{-- Ganti dengan nama layout utama anda jika berbeza --}}

@section('content')
<div style="max-width: 800px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color: #102A43; margin-bottom: 20px;">Event Details: {{ $event->event_name }}</h2>
    
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 10px; font-weight: bold; width: 30%;">Event Name:</td>
            <td style="padding: 10px;">{{ $event->event_name }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Description:</td>
            <td style="padding: 10px;">{{ $event->description ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Category:</td>
            <td style="padding: 10px;">{{ $event->category ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Venue:</td>
            <td style="padding: 10px;">{{ $event->venue->venue_name ?? 'Not Assigned' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Date:</td>
            <td style="padding: 10px;">{{ $event->event_date }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Ticket Price:</td>
            <td style="padding: 10px;">RM {{ number_format($event->ticket_price, 2) }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Total Tickets:</td>
            <td style="padding: 10px;">{{ $event->total_tickets }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold;">Status:</td>
            <td style="padding: 10px;">{{ ucfirst($event->status) }}</td>
        </tr>
    </table>

    <div style="margin-top: 24px;">
        <a href="{{ url()->previous() }}" class="secondary-btn" style="padding: 10px 16px; text-decoration: none; background: #e2e8f0; color: #333; border-radius: 6px;">
            &larr; Back to Dashboard
        </a>
    </div>
</div>
@endsection