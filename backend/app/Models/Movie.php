<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Override;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'thumbnail',
        'synopsis',
        'director',
        'casts',
        'release_date',
        'budget',
        'revenue',
        'ratings',
        'slug'
    ];
    public function schedule (){
        return $this->hasMany(Schedule::class);
    }
    
    #[Override]
    protected function casts() : array
    {
        return[
            'casts' => 'array',
            'release_date' => 'date:d F Y',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Movie $movie): void {
            $movie->slug = Str::slug($movie->title);
    });
    }
    #[Override]
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
