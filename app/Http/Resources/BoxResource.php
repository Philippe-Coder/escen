<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoxResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->uuid,
			'trajet' => new TrajetResource($this->resource->trajet),
			'activity' => new ActivityResource($this->resource->activity),
			'messages' => $this->when(
				$this->resource->messages->isNotEmpty(),
				MessageResource::collection($this->resource->messages),
				[]
			),
			'boxUser' => new BoxUserResource($this->resource->pivot),
			'users' => UserMiniResource::collection($this->whenLoaded(
				'users',
				$this->resource->users,
				[]
			)),
		];
	}
}
