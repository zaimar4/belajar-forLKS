<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Scheduleresource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id' => $this->id,
        'schedule_code' => $this->schedule_code,
        'movie' => MovieResource::make($this->whenLoaded('movie')),
        'room_id' => $this->room_id,
        'room' => $this->whenLoaded('room'),
        'schedule_name' => $this->schedule_name,
        'price' => $this->price,
        'status' => $this->status ,
        'start_date' => $this->start_date,
        'end_date' => $this->end_date,
        ];
    }
}
