<?php

namespace App\Http\Resources;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name'=>$this->resource->name,
            'content'=>$this->resource->content,
            'maps_location' =>$this->resource->maps_location,
            'program' => ProgramResource::collection($this->whenLoaded('program')),
            'trajets' => TrajetResource::collection($this->whenLoaded('trajets', $this->resource->trajets()->paginate(15)))
        ];
    }
}
