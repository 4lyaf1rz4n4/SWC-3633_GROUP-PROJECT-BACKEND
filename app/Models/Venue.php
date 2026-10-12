<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Venue;

class Venue extends Model
{
    protected $table = 'venues';

    protected $fillable = [
        'venue_name',
        'address',
        'capacity',
        'description',
        'status',
        'created_by',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'venue_id');
    }

public function venue(): BelongsTo
{
    return $this->belongsTo(Venue::class, 'venue_id');
}

}

