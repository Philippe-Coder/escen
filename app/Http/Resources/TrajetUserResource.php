<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'TrajetUserResource',
	title: 'Modèle d\'une demande de réservation de trajet',
	properties: [
		new OA\Property(
			property: 'slug',
			type: 'string',
			example: '123e4567-e89b-12d3-a456-426614174000'
		),
		new OA\Property(
			property: 'status',
			type: 'string',
			example: 'Acceptée'
		),
		new OA\Property(
			property: 'places',
			type: 'integer',
			example: 3
		),
		new OA\Property(
			property: 'date',
			type: 'string',
			example: '14/05/2025'
		),
		new OA\Property(
			property: 'time',
			type: 'string',
			example: '14:30'
		),
		new OA\Property(
			property: 'giver',
			ref: '#/components/schemas/UserMiniResource'
		),
		new OA\Property(
			property: 'vehicle',
			ref: '#/components/schemas/VehicleResource'
		),
		new OA\Property(
			property: 'trajet',
			ref: '#/components/schemas/TrajetResource'
		),
		new OA\Property(
			property: 'appliquant',
			ref: '#/components/schemas/UserMiniResource'
		),
		new OA\Property(
			property: 'activity',
			ref: '#/components/schemas/ActivityResource'
		)
	],
	type: 'object'
)]
class TrajetUserResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'status' => $this->resource->status->translated(),
			'places' => $this->resource->asked_places,
			'date' => (string) formatDateBasedOnLocale($this->resource->created_at),
			'time' => (string) formatTimeBasedOnLocale($this->resource->created_at),
			'initiator' => new UserMiniResource($this->whenLoaded('giver', $this->resource->getGiver())),
			'vehicle' => new VehicleResource($this->whenLoaded('vehicle')),
			'trajet' => new TrajetResource($this->whenLoaded('trajet')),
			'appliquant' => new UserMiniResource($this->whenLoaded('appliquant')),
			'activity' => new ActivityResource($this->whenLoaded('trajet.activity'))
		];
	}
}
