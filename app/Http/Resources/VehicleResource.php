<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'id' => $this->resource->id,
			'brand' => $this->resource->brand,
			'model' => $this->resource->model,
			'user' => new UserResource($this->whenLoaded('user')),
			'immatriculation' => $this->resource->immatriculation,
			'color' => $this->resource->color,
			'images' => ImageResource::collection($this->whenLoaded('images')),
			'created_at' => formatDateForApi($this->resource->created_at),
		];
	}
}
