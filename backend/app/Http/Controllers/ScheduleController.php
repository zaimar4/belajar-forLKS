<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Http\Resources\Scheduleresource;
use App\Http\Services\ScheduleService;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ScheduleController extends Controller
{
    public function __construct(
     protected ScheduleService $schedule_service
    )
    { }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) : AnonymousResourceCollection
    {
        $perpage = min('perPage',$request->integer(10),100);
        $filter = $request->only(['search']);
        $schedules = $this->schedule_service->getAllSchedule($perpage,$filter);
        return Scheduleresource::collection($schedules);
    }
    public function ScheduleSeats(Schedule $schedule){
        $scheduleSeat = $this->schedule_service->getScheduleSeats($schedule->id);
        return response()->json([
            'message' => 'Succesfully Get Schedule Seat',
            'data' =>  $scheduleSeat
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScheduleRequest $request)
    {

        $schedule = $this->schedule_service->createSchedule($request->validated());
        return response()->json([
            'message' => 'Schedule Created Successfully',
            'data' => new Scheduleresource($schedule->load(['movie', 'room']))
        ]);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        $scheduleData = $this->schedule_service->getSchedule($schedule);
        return response()->json([
            'message' => 'Successfulyy get Scedule',
            'data' => new Scheduleresource($scheduleData->load(['movie', 'room']))
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $uppdateSchedule = $this->schedule_service->updateeSchdules($schedule,$request->validated());
        return response()->json([
            'message' => 'update schedule successfully',
            'data' => new Scheduleresource($uppdateSchedule->load('movie'))    
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule = $this->schedule_service->deleteSchedule($schedule);
        return response()->json([
            'message' => 'Delete Schedule succesfully',
        ]);
    }
}
