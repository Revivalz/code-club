<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'event_id';
    public $timestamps = false;

    // Keep the time zone offset when writing to TIMESTAMPTZ.
    protected $dateFormat = 'Y-m-d H:i:sP';

    protected $fillable = ['title', 'description', 'location', 'starts_at', 'max_seats', 'created_by'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'created_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'event_id';
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'event_id', 'event_id');
    }
}
