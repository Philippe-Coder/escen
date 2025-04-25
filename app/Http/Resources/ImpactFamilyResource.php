<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'ImpactFamilyResource',
	title: "Modèle de famille d'impact",
	description: "Modèle représentant une famille d'impact dans l'application",
	properties: [
		new OA\Property(property: 'slug', description: 'Impact family ID', type: 'integer', example: "625ddfvr68"),
		new OA\Property(property: 'name', description: 'Impact family name', type: 'string', example: 'Famille Alpha'),
		new OA\Property(property: 'church', ref: '#/components/schemas/ChurchResource', description: 'Associated church', example: 'Famille Alpha')
	],
	type: 'object'
)]
class ImpactFamilyResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'name' => $this->resource->name,
			'slug' => $this->resource->slug,
			'church' => $this->whenLoaded('church')
		];
	}
}
