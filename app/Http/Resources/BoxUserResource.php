<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoxUserResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->uuid,
			'unreadMessagesCount' => $this->resource->unread_messages_count,
			'messages' => $this->when(
				$this->resource->box->messages->isNotEmpty(),
				MessageResource::collection($this->resource->messages),
				[]
			),
			'activity' => new ActivityResource($this->resource->activity),
			'trajet' => new TrajetResource($this->resource->box->trajet),
		];
	}
}
