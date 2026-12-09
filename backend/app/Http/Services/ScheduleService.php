<?php

namespace App\Http\Services;

use App\Models\Booking_Seat;
use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Pagination\LengthAwarePaginator;

class ScheduleService
{
    public function __construct()
    {
        //
    }
    public function getAllSchedule(int $perPage, array $filters =[ ]): LengthAwarePaginator{
        $query = Schedule::with(['movie', 'room']);
        $query->when($filters['search'] ?? null,function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('schedule_name','like',"%{$search}%");
            })
            ->orWhere(function ($subQuery) use ($search) {
                $subQuery->where('schedule_code','like',"%{$search}%");
            })
            ->orWhereHas('movie',function ($MovieQuery) use ($search){
                $MovieQuery->where('title','like',"{$search}%");
            });
            });
            return $query->latest()->paginate($perPage)->withQueryString();
    }
    public function createSchedule(array $data = []){
        return Schedule::create([
            'movie_id' => $data['movie_id'],
            'room_id' => $data['room_id'],
            'schedule_name' => $data['schedule_name'],
            'price' => $data['price'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => $data['status'] ?? 'Coming Soon',
        ]);
    }
    public function updateeSchdules(Schedule $schedule, array $data = []){
        $schedule->update($data);
        return $schedule->fresh();
    }
    public function getSchedule(Schedule $schedule){
        return $schedule;
    }
    public function deleteSchedule(Schedule $schedule){
        $schedule->delete();
    }
    public function getScheduleSeats(int $scheduleId)
{
    $bookedSeatIds = Booking_Seat::query()
        ->join('bookings', 'booking__seats.booking_id', '=', 'bookings.id')
        ->where('bookings.schedule_id', $scheduleId)
        ->where('bookings.status', '!=', 'canceled')
        ->pluck('booking__seats.seat_id')
        ->toArray();

    return Seat::all()->map(fn ($seat) => [
        'id'          => $seat->id,
        'seat_number' => $seat->seat_number,
        'room_id'     => $seat->room_id,
        'is_booked'   => in_array($seat->id, $bookedSeatIds),
    ]);
}
}
