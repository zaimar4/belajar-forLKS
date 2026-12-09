<?php

namespace App\Http\Services;

use App\Models\Booking;
use App\Models\Booking_Seat;
use App\Models\Schedule;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct()
    {
        //
    }
    public function getAllBookings(int $perPage){
        return Booking::with(['user','schedule'])
        ->latest()
        ->paginate($perPage);
    }
    public function getUserBookings(int $userId, int $perPage = 10){
        return Booking::with(['user', 'schedule.movie', 'seat'])
            ->where('user_id', $userId)
            ->orderByRaw("
                CASE status
                when 'pending' then 1
                when 'complete' then 2
                when 'canceled' then 3
                else 4
                end

            ")
            ->paginate($perPage);
    }
    public function CreateBooking(array $data = []){
    
        return DB::transaction(function () use ($data) {
            $schedule = Schedule::findOrFail($data['schedule_id']);

            $alreadyBooked = Booking_Seat::query()
                ->join('bookings', 'booking__seats.booking_id', '=', 'bookings.id')
                ->where('bookings.schedule_id', $schedule->id)
                ->where('bookings.status', '!=', 'cancelled')
                ->whereIn('booking__seats.seat_id', $data['seat_ids'])
                ->lockForUpdate()
                ->exists();

            if ($alreadyBooked) {
                throw ValidationException::withMessages([
                    'seat_ids' => ['Kursi yang dipilih sudah dibooking.'],
                ]);
            }

            $totalPayment = count($data['seat_ids']) * $schedule->price;

            $booking= Booking::create([
                'user_id' => Auth::user()->id,
                'schedule_id' => $schedule->id,
                'status' => $data['status'] ?? 'pending',
                'total_payment' => $totalPayment,
            ]);
                $now = now();
                $Bookedseats = [];
                foreach($data['seat_ids'] as $seatId){
                    
                    $Bookedseats[] = [
                        'booking_id' => $booking->id,
                        'seat_id' => $seatId,
                        'created_at' => $now, 
                        'updated_at' => $now,
                    ];
                }
                Booking_Seat::insert($Bookedseats);
                return $booking;
        });
    }
    public function CompleteBooking(Booking $booking,$user){
        if($booking->user_id != $user->id && $user->role != 'admin'){
            abort(403,'Unauthorized');
        }
        if($booking->status === 'canceled'){
            abort(403,'Failed to complete Booking');
        }
        $booking->update([
            'status' => 'completed'
        ]);
        return $booking->load(['schedule.movie','seat']);
    }
    public function CancelBooking(Booking $booking, $user){
        if ($booking->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $booking->update(['status' => 'canceled']);
        return $booking->load(['schedule.movie','seat']);
    }
}
