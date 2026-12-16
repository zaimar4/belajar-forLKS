<?php 

namespace App\Http\Services;

use App\Models\Booking_Seat;
use App\Models\Room;
use App\Models\Seat;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomService
{
    public function getAllRooms(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = Room::query();

        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('name', 'like', "%{$search}%")
            ->orWhere('slug','like',"%{$search}%");

        });

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function createRoom(array $data): Room
    {
        return DB::transaction(function () use ($data) {
            $room =  Room::create([
            'name'     => $data['name'],
            'capacity' => $data['capacity'],
            'status'   => $data['status'] ?? 'available',
        ]);
        $now = now();
        $seats = [];

            for($i =1; $i<= $room->capacity;$i++){
                $seats[] =[
                    'room_id' => $room->id,
                    'seat_number' => 'S'. $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                
                }
                Seat::insert($seats);
                return $room;
        });
      
    }

    public function getRoom(Room $room): Room
    {
        return $room;
    }

    public function updateRoom(Room $room, array $data): Room
    {
        return DB::transaction(function () use ($room, $data) {
            $oldCapacity = $room->capacity;
            $room->update($data);
            $newCapacity = $room->capacity;

            if ($newCapacity > $oldCapacity) {
                $now = now();
                $seats = [];
                for ($i = $oldCapacity + 1; $i <= $newCapacity; $i++) {
                    $seats[] = [
                        'room_id'     => $room->id,
                        'seat_number' => 'S' . $i,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ];
                }
                Seat::insert($seats);
            } elseif ($newCapacity < $oldCapacity) {
                $diff = $oldCapacity - $newCapacity;
                $seatIds = Seat::where('room_id', $room->id)
                    ->orderByDesc('id')
                    ->take($diff)
                    ->pluck('id');

                $hasBooking = Booking_Seat::whereIn('seat_id', $seatIds)->exists();
                if ($hasBooking) {
                    throw ValidationException::withMessages([
                        'capacity' => ['Tidak bisa mengurangi kapasitas karena kursi terakhir sudah memiliki riwayat booking.'],
                    ]);
                }

                Seat::whereIn('id', $seatIds)->delete();
            }

            return $room->fresh();
        });
    }

    public function deleteRoom(Room $room): bool
    {
        return $room->delete();
    }
}
