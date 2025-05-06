<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'InsuranceCompanyResource',
	title: "Compagnie d'assurance",
	description: "Représentation d'une compagnie d'assurance partenaire",
	properties: [
		new OA\Property(
			property: 'slug',
			description: 'Identifiant unique de la compagnie',
			type: 'string',
			example: 'assurix-123'
		),
		new OA\Property(
			property: 'name',
			description: "Nom de la compagnie d'assurance",
			type: 'string',
			example: 'Assurix'
		)
	],
	type: 'object'
)]
class InsuranceCompanyResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->id,
			'name' => $this->resource->name,
		];
	}
}
