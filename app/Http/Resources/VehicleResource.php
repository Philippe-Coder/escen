<?php

namespace App\Http\Resources;

use App\Enums\LocaleEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'VehicleResource',
	title: 'Vehicle Resource',
	description: 'Resource représentant un véhicule avec ses informations détaillées',
	properties: [
		new OA\Property(
			property: 'slug',
			description: 'Identifiant unique du véhicule',
			type: 'string',
			example: '642sdf42xs4d'
		),
		new OA\Property(
			property: 'brand',
			description: 'Marque du véhicule',
			type: 'string',
			example: 'Toyota'
		),
		new OA\Property(
			property: 'model',
			description: 'Modèle du véhicule',
			type: 'string',
			example: 'Corolla'
		),
		new OA\Property(
			property: 'immatriculation',
			description: "Numéro d'immatriculation du véhicule",
			type: 'string',
			example: 'AB-123-CD'
		),
		new OA\Property(
			property: 'color',
			description: 'Couleur du véhicule',
			type: 'string',
			example: 'Noir'
		),
		new OA\Property(
			property: 'type',
			description: 'Type du véhicule (ex. : CITADINE, SUV, etc.)',
			type: 'string',
			example: 'SUV'
		),
		new OA\Property(
			property: 'places',
			description: 'Nombre de places disponibles',
			type: 'integer',
			example: 5
		),
		new OA\Property(
			property: 'status',
			description: 'Statut du véhicule',
			type: 'string',
			example: 'Actif'
		),
		new OA\Property(
			property: 'user',
			ref: '#/components/schemas/UserResource'
		),
		new OA\Property(
			property: 'image',
			ref: '#/components/schemas/ImageResource'
		),
		new OA\Property(
			property: 'papers',
			type: 'array',
			items: new OA\Items(ref: '#/components/schemas/PaperResource')
		),
		new OA\Property(
			property: 'company',
			ref: '#/components/schemas/InsuranceCompanyResource',
			nullable: true
		),
		new OA\Property(
			property: 'createdAt',
			description: 'Date de création du véhicule',
			type: 'string',
			format: 'date-time',
			example: '2024-08-21T14:30:00Z'
		)
	],
	type: 'object'
)]
class VehicleResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'brand' => $this->resource->brand,
			'model' => $this->resource->model,
			'user' => new UserResource($this->whenLoaded('user')),
			'immatriculation' => $this->resource->immatriculation,
			'color' => $this->resource->color,
			'type' => $this->resource->type->value,
			'places' => $this->resource->places,
			'status' => $this->resource->status->translated(LocaleEnum::FR),
			'image' => new ImageResource($this->whenLoaded('image')),
			'createdAt' => formatDateForApi($this->resource->created_at),
			'papers' => PaperResource::collection($this->whenLoaded('papers')),
			'company' => new InsuranceCompanyResource($this->resource->company),
		];
	}
}
