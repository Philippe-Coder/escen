<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OtherResourcesResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'content' => $this->resource->value
		];
	}
}
