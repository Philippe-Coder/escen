<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehiclePaperResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'type' => $this->resource->type->translated(),
			'issueDate' => $this->resource->issue_date ? formatDateBasedOnLocale($this->resource->issue_date) : "",
			'expirationDate' => $this->resource->expiration_date ? formatDateBasedOnLocale($this->resource->expiration_date) : "",
			'reference' => ($this->resource->reference),
			'isValide' => $this->resource->is_valide,
			'image' => $this->whenLoaded('image', new ImageResource($this->resource->image)),
			'remainingDays' => ($delay = today()->diffInDays($this->resource->expiration_date)) > 0 ? $delay : 0
		];
	}
}
