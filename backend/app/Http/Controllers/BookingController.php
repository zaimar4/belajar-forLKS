<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Http\Services\BookingService;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $booking_service
    )
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function userBooking(Request $request){
        $userBookings = $this->booking_service->getUserBookings($request->user()->id,10);
        return response()->json([
            'message' => 'Successget data',
            'bookings' => BookingResource::collection($userBookings)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookingRequest $request)
    {
        $BookingData = $this->booking_service->CreateBooking($request->validated());
        return response()->json([
            'message' => 'Created Booking Successfully',
            'data' => new BookingResource($BookingData),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    public function cancel(Request $request, Booking $booking)
    {
        $booking = $this->booking_service->CancelBooking($booking, $request->user());

        return response()->json([
            'message' => 'Booking cancelled successfully',
            'data'    => new BookingResource($booking),
        ],200);
    }
    public function complete ( Request $request, Booking $booking){
        $booking = $this->booking_service->CompleteBooking($booking,$request->user());
        return response()->json([
            'message' => 'Booking Completed',
            'data' => new BookingResource($booking)
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
