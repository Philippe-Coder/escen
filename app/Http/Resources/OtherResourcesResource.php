<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OtherResourcesResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		app()->setLocale("fr");
		
		return [
			'content' => $this->resource->value,
			'updated_at' => formatDateBasedOnLocale($this->resource->updated_at),
		];
	}
}
