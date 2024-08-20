<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrajetUserResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        return [
           'name' => $this->resource->name,
           'activity'=> ActivityResource::collection($this->whenLoaded('activity')),
           'status'=> $this->resource->status,
           'places' => $this->resource->places,
           'image' => ImageResource::collection($this->whenLoaded('image'))
        ];
    }

}
