<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking_Seat extends Model
{
    protected $table = 'booking__seats';

    protected $fillable = [
        'booking_id',
        'seat_id',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }
}
