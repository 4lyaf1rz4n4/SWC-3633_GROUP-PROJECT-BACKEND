<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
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

    /*
    |--------------------------------------------------------------------------
    | Event Venue Relationship
    |--------------------------------------------------------------------------
    */

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }
}
