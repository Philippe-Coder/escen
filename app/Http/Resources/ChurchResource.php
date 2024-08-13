<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChurchResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'id' => $this->whenHas('id', $this->resource->id),
			'name' => $this->resource->name,
			'departments' => DepartmentResource::collection($this->whenLoaded('departments'))
		];
	}
}
