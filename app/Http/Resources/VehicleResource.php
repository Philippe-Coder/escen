<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'brand' => $this->resource->brand,
            'model' => $this->resource->model,
            'user' => new UserResource($this->whenLoaded('user')),
            'immatriculation' => $this->resource->immatriculation,
            'couleur' => $this->resource->couleur,
            'images' => ImageResource::collection($this->whenLoaded('images')),
            'created_at' => $this->resource->created_at->format(' j F Y '),

        ];
    }
}
