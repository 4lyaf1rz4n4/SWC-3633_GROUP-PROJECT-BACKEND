<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Venue;

class Venue extends Model
{
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

>>>>>>> origin/main
    protected $table = 'venues';

    protected $fillable = [
        'venue_name',
        'address',
        'capacity',
        'description',
        'status',
        'created_by',
    ];

<<<<<<< HEAD
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'venue_id');
    }

public function venue(): BelongsTo
{
    return $this->belongsTo(Venue::class, 'venue_id');
}

}

=======
    protected $casts = [
        'capacity' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
>>>>>>> origin/main
