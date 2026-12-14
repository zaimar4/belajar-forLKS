<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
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
            'slug' => $this->slug,
            'title'=> $this->title,
            'thumbnail' => $this->thumbnail,
            'synopsis'  => $this->synopsis,
            'director'=> $this->director,
            'casts' => $this->casts ?? [],
            'release_date'=> $this->release_date,
            'budget'=> $this->bugdet,
            'revenue' => $this->revenue,
            'ratings' => $this->ratings,
        ];
    }
}
