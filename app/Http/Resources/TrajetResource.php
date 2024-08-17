<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrajetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'departure'=>$this->resource->departure,
            'departure_time'=>$this->resource->departure_time,
            'places' =>$this->resource->places,
            'type'=>$this->resource->type,
            'activities' => ActivityResource::collection($this->whenLoaded('Activities'))
            
        ];
    }
}
