<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoxResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		$loadTargets = false;

		if (is_array($this->resource)) {
			$loadTargets = $this->resource['loadTargets'];
			$this->resource = $this->resource['data'];
		}

		return [
			'slug' => $this->resource->id,
			'enabled' => $this->resource->enabled,
			'trajet' => new TrajetResource($this->resource->trajet),
			'activity' => new ActivityResource($this->resource->activity),
			'messages' => $this->when(
				$this->resource->messages->isNotEmpty(),
				MessageResource::collection(
					$loadTargets ? $this->resource->messages->each(fn($message) => $message->loadTarget = true) : $this->resource->messages
				),
				[]
			),
			'boxUser' => new BoxUserResource($this->resource->boxUsers?->first()),
			'users' => UserMiniResource::collection($this->whenLoaded(
				'users',
				$this->resource->users,
				[]
			)),
		];
	}
}
