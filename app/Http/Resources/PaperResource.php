<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaperResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'type' => $this->resource->type->translated(),
			'issueDate' => $this->resource->issue_date ? formatDateForApi($this->resource->issue_date) : "",
			'expirationDate' => $this->resource->expiration_date ? formatDateForApi($this->resource->expiration_date) : "",
			'reference' => $this->resource->reference ?? '',
			'isValide' => (bool) $this->resource->is_valide,
			'images' => ImageResource::collection($this->whenLoaded('images')),
			'remainingDays' => $this->getRemainDays()
		];
	}

	private function getRemainDays(): int
	{
		if (!$this->resource->expiration_date or today()->isAfter($this->resource->expiration_date)) {
			return 0;
		}

		return diffInDays($this->resource->expiration_date, today());
	}
}
