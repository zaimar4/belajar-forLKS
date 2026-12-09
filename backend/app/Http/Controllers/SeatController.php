<?php

namespace App\Http\Controllers;

use App\Http\Resources\SeatResource;
use App\Http\Services\SeatService;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SeatController extends Controller
{
    public function __construct(
        protected SeatService $seat_service
    )
    {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min($request->integer('per_page', 10), 100);
        $filters = $request->only(['search']);

        $seats = $this->seat_service->getAllSeats($perPage, $filters);

        return SeatResource::collection($seats)->additional([
            'message' => 'Successfully get all seats',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Seat $seat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Seat $seat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Seat $seat)
    {
        //
    }
}
