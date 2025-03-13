<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'id' => $this->resource->id,
			'question' => $this->resource->question,
			'answer' => $this->resource->answer,
			'category' => $this->resource->category,
			'order' => $this->resource->order,
		];
	}
}
