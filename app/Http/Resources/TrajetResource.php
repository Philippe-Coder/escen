<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrajetResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'departure' => $this->resource->departure,
			'departureTime' => $this->resource->departure_time,
			'places' => $this->resource->places,
			'type' => $this->resource->type,
			'activity' => ActivityResource::collection($this->whenLoaded('activity'))
		];
	}
}
