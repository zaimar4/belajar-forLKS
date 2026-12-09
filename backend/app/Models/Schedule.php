<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Schedule extends Model
{
    protected $fillable = [
        'schedule_code',
        'movie_id',
        'room_id',
        'schedule_name',
        'price',
        'status',
        'start_date',
        'end_date',
    ];
    #[Override]
    protected function casts()
    {
        return [
            'start_date' => 'datetime: d F Y H:i',
            'end_date' => 'datetime: d F Y H:i',
            ];
    }
    public function movie() {
        return $this->belongsTo(Movie::class);
    }
    public function room() {
        return $this->belongsTo(Room::class);
    }
    public function booking(){
        return $this->hasMany(Booking::class);
    }

    public static function booted()
    {
        static::saving( function(Schedule $schedule){
            if(filled($schedule->status)){
                return;
            }
            $now = now();
            if($now < $schedule->start_date){
                $schedule->status = 'Coming Soon';
            }elseif($now->between($schedule->start_date,$schedule->end_date)){
                $schedule->status = 'On Going';
            }else{
                $schedule->status = 'Ended';
            }
        });
        static::creating(function (Schedule $schedule){
            if (blank($schedule->schedule_code)) {
                $schedule->schedule_code = 'SCH-' . now()->format('YmdHis') . '-' . $schedule->schedule_name;
            }
        });
    }
}
