<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Http\Resources\RoomResource;
use App\Http\Services\RoomService;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct(
        protected RoomService $room_service
    )
    {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = min($request->integer('per_page', 10), 100);
        $filters = $request->only(['search']);

        $rooms = $this->room_service->getAllRooms($perPage, $filters);

        return RoomResource::collection($rooms)->additional([
            'message' => 'Successfully get all rooms',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoomRequest $request): JsonResponse
    {
        $room = $this->room_service->createRoom($request->validated());

        return response()->json([
            'message' => 'Room created successfully',
            'data'    => new RoomResource($room),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room): JsonResponse
    {
        $roomData = $this->room_service->getRoom($room);

        return response()->json([
            'message' => 'Get Room Successfully',
            'data'    => new RoomResource($roomData),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoomRequest $request, Room $room): JsonResponse
    {
        $updatedRoom = $this->room_service->updateRoom($room, $request->validated());

        return response()->json([
            'message' => 'Room updated successfully',
            'data'    => new RoomResource($updatedRoom),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room): JsonResponse
    {
        $this->room_service->deleteRoom($room);

        return response()->json([
            'message' => 'Successfully delete room',
        ], 200);
    }
}
