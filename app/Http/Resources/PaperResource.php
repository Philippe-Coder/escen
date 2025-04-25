<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


#[OA\Schema(
	schema: 'PaperResource',
	title: 'Modèle de document',
	description: 'Modèle représentant un document associé à un utilisateur',
	properties: [
		new OA\Property(property: 'slug', description: 'Unique slug for the paper', type: 'string', example: 'paper-123456'),
		new OA\Property(property: 'type', description: 'Translated type of the document', type: 'string', example: "Carte d'identité"),
		new OA\Property(property: 'issueDate', description: 'Issue date of the document, formatted for API, empty if not set', type: 'string', example: '2023-01-01'),
		new OA\Property(property: 'expirationDate', description: 'Expiration date of the document, formatted for API, empty if not set', type: 'string', example: '2028-01-01'),
		new OA\Property(property: 'reference', description: 'Reference number of the document, empty if not set', type: 'string', example: 'REF123456'),
		new OA\Property(property: 'isValide', description: 'Whether the document is valid', type: 'boolean', example: true),
		new OA\Property(property: 'images', description: 'Collection of images associated with the document', type: 'array', items: new OA\Items(ref: '#/components/schemas/ImageResource')),
		new OA\Property(property: 'remainingDays', description: 'Number of days remaining until document expiration', type: 'integer', example: 365)
	],
	type: 'object'
)]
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
