<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: "ImpactFamily",
	title: "Famille d'impact",
	description: "Modèle représentant une famille d'impact",
	properties: [
		new OA\Property(property: "name", type: "string", example: "Famille d'impact de Lomé"),
		new OA\Property(property: "slug", type: "string", example: "66d586b1c36f7"),
//		new OA\Property(property: "church", ref: ChurchResource::class, type: "object"),
	]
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
