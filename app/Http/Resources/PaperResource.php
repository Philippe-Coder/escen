<?php

namespace App\Http\Resources;

use App\Enums\LocaleEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


#[OA\Schema(
	schema: 'PaperResource',
	title: 'Modèle de document',
	description: 'Modèle représentant un document associé à un utilisateur',
	properties: [
		new OA\Property(property: 'slug', description: 'Slug unique du document', type: 'string', example: 'paper-123456'),
		new OA\Property(property: 'type', description: 'Type traduit du document', type: 'string', example: "Carte d'identité"),
		new OA\Property(property: 'issueDate', description: 'Date de délivrance du document', type: 'string', format: 'date', example: '2023-01-01'),
		new OA\Property(property: 'expirationDate', description: 'Date d’expiration du document', type: 'string', format: 'date', example: '2028-01-01'),
		new OA\Property(property: 'reference', description: 'Référence du document', type: 'string', example: 'REF123456'),
		new OA\Property(property: 'isValide', description: 'Document valide ou non', type: 'boolean', example: true),
		new OA\Property(property: 'status', description: 'Statut du document (traduit)', type: 'string', example: 'Valide'),
		new OA\Property(property: 'images', description: 'Images associées au document', type: 'array', items: new OA\Items(ref: '#/components/schemas/ImageResource')),
		new OA\Property(property: 'remainingDays', description: 'Jours restants avant l’expiration', type: 'integer', example: 365),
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
			'isValide' => (bool)$this->resource->is_valide,
			'images' => ImageResource::collection($this->whenLoaded('images')),
			'remainingDays' => $this->getRemainDays(),
			'status' => $this->resource->status->translated(LocaleEnum::FR),
		];
	}

	/**
	 * Calcule le nombre de jours restants avant l'expiration du document.
	 *
	 * Si aucune date d'expiration n'est définie ou si la date est déjà dépassée, retourne 0.
	 *
	 * @return int Nombre de jours restants avant l'expiration
	 */
	private function getRemainDays(): int
	{
		if (!$this->resource->expiration_date or today()->isAfter($this->resource->expiration_date)) {
			return 0;
		}

		return diffInDays($this->resource->expiration_date, today());
	}

}
