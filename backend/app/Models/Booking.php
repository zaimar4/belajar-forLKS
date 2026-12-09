<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'schedule_id',
        'status',
        'total_payment'
    ];
    public function schedule(){
        return $this->belongsTo(Schedule::class);
    }
    public function seat(){
        return $this->belongsToMany(Seat::class, 'booking__seats', 'booking_id', 'seat_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    #[Override]
    protected static function booted()
    {
        static::saving(function(Booking $booking){
            $booking->booking_code = 'BOK'.'-'. now().'-'. $booking->user_id;
        });
    }
}
