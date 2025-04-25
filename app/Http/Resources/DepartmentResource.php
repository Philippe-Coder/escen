<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'DepartmentResource',
	title: 'Modèle de département',
	description: "Modèle représentant un département dans l'application",
	properties: [
		new OA\Property(property: 'slug', description: 'Department ID', type: 'integer', example: "gfdhfvdfdf"),
		new OA\Property(property: 'name', description: 'Department name', type: 'string', example: 'Département Nord')
	],
	type: 'object'
)]
class DepartmentResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name
		];
	}
}
