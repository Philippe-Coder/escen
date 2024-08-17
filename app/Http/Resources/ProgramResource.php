<?php

namespace App\Http\Resources;

use App\Models\Church;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramResource extends JsonResource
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
            'theme'=>$this->resource->theme,
            'churches' => ChurchResource::collection($this->whenLoaded('churches')),
            'type'=>$this->resource->type,
        ];
    }
}
