<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    public const SLOTS = [
        'morning' => '9:30 AM - 12:30 PM',
        'afternoon' => '1:00 PM - 4:00 PM',
    ];

    public const STATIONS = ['A', 'B'];

    protected $fillable = ['baking_class_id', 'class_date', 'slot', 'station', 'capacity'];

    protected function casts(): array
    {
        return [
            'class_date' => 'date',
        ];
    }

    public function bakingClass(): BelongsTo
    {
        return $this->belongsTo(BakingClass::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Seats held by pending or confirmed bookings
    public function bookedSeats(): int
    {
        return (int) $this->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->sum('pax');
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->bookedSeats());
    }

    public function timeLabel(): string
    {
        return self::SLOTS[$this->slot];
    }
}