<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'organiser_id',
        'venue_id',
        'event_name',
        'description',
        'category',
        'event_date',
        'start_time',
        'end_time',
        'ticket_price',
        'total_tickets',
        'available_tickets',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'ticket_price' => 'decimal:2',
        'total_tickets' => 'integer',
        'available_tickets' => 'integer',
    ];

    public function organiser()
    {
        return $this->belongsTo(User::class, 'organiser_id');
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'event_id');
    }
}