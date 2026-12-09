<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Schedule;

class updateScheduleAndBookingStatus implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $endeScheduleIds = Schedule::where('end_date','<=', now())
        ->where('status','!=' , 'Ended')
        ->pluck('id');

        if($endeScheduleIds->isEmpty()){
            return;
        }
        Schedule::whereIn('id',$endeScheduleIds)->update(['status' => 'Ended']);

        Booking::whereIn('schedule_id',$endeScheduleIds)
        ->where('status','pending')
        ->update(['status' => 'completed']);
    }
}
