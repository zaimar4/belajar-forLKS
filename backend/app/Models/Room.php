<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Override;

class Room extends Model
{
    protected $fillable = [
        'room_code',
        'slug',
        'name',
        'capacity',
        'status',
    ];
    public function seat(){
        return $this->hasMany(Seat::class);
    }

    #[Override]
    protected static function booted(): void
    {
        static::creating(function (Room $room): void {
            $room->slug = Str::slug($room->name);
        });

        static::created(function (Room $room): void {
            $room->updateQuietly([
                'room_code' => 'RM-A' . $room->id,
            ]);
        });
    }
 #[Override]
public function resolveRouteBinding($value, $field = null)
{
    if ($field) {
        return parent::resolveRouteBinding($value, $field);
    }

    return $this->where('id', $value)
        ->orWhere('slug', $value)
        ->firstOrFail();
}
}