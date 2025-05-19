<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class LocationResource extends JsonResource
{
	#[OA\Schema(
		ref: "Location",
		schema: "LocationResource",
		description: "Modèle représentant un lieux",
		properties: [
			new OA\Property(
				property: "address",
				type: "string",
			),
			new OA\Property(
				property: "longitude",
				type: "float",
			),
			new OA\Property(
				property: "latitude",
				type: "float",
			)
		],
		type: "object",
	)]
	public function toArray(Request $request): array
	{
		return [
			'latitude' => $this->resource->getLatitude(),
			'longitude' => $this->resource->getLongitude(),
			'address' => $this->resource->name
		];
	}
}
