<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'booking_code'  => $this->booking_code,
            'user_id'       => $this->user_id,
            'schedule_id'   => $this->schedule_id,
            'total_payment' => $this->total_payment,
            'status'        => $this->status,
            'schedule'      => Scheduleresource::make($this->whenLoaded('schedule')),
            'seats'         => $this->whenLoaded('seats'),
            'created_at'    => $this->created_at,
        ];
    }
}
