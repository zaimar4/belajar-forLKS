<?php

namespace App\Http\Services;

use App\Models\Seat;
use Illuminate\Pagination\LengthAwarePaginator;

class SeatService
{
    
    public function getAllSeats(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = Seat::with('room');

        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('seat_number', 'like', "%{$search}%");
        });

        return $query->latest()->paginate($perPage)->withQueryString();
    }
}
