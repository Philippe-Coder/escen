<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'ChurchResource',
	title: "Modèle d'église",
	description: "Modèle représentant une église dans l'application",
	properties: [
		new OA\Property(property: 'slug', description: 'Church ID', type: 'string', example: "645diff46"),
		new OA\Property(property: 'name', description: 'Church name', type: 'string', example: 'Église Centrale'),
		new OA\Property(property: 'departments', ref: '#/components/schemas/DepartmentResource', description: 'Departments list', example: '123 Rue Principale'),
		new OA\Property(property: 'impactFamilies', ref: '#/components/schemas/ImpactFamilyResource', description: 'Impact families list')
	],
	type: 'object'
)]
class ChurchResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name,
			'departments' => DepartmentResource::collection($this->whenLoaded('departments')),
			'impactFamilies' => ImpactFamilyResource::collection($this->whenLoaded('impactFamilies')),
		];
	}
}
