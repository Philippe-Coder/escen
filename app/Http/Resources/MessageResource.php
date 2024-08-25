<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'content' => $this->resource->content,
			'createdAt' => formatDatetimeBasedOnLocale($this->resource->created_at),
			'author' => new UserMiniResource($this->resource->author),
			'isMine' => $this->resource->user_id === auth()->id()
		];
	}
}
