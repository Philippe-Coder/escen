<?php

namespace App\Http\Resources;

use App\Models\Activity;
use App\Enums\TypeTrajetEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'TrajetResource',
	title: 'Trajet Resource',
	description: 'Ressource représentant un trajet',
	properties: [
		new OA\Property(
			property: 'slug',
			type: 'string',
			example: '123e4567-e89b-12d3-a456-426614174000'
		),
		new OA\Property(
			property: 'departureTime',
			type: 'string',
			format: 'date-time',
			example: '2024-05-01T14:30:00Z'
		),
		new OA\Property(
			property: 'places',
			type: 'integer',
			example: 2
		),
		new OA\Property(
			property: 'type',
			type: 'string',
			example: 'Long'
		),
		new OA\Property(
			property: 'endedAt',
			type: 'string',
			example: '2024-05-01 18:00'
		),
		new OA\Property(
			property: 'isRated',
			type: 'boolean',
			example: true
		),
		new OA\Property(
			property: 'status',
			type: 'string',
			example: 'ended'
		),
		new OA\Property(
			property: 'boxSlug',
			type: 'string',
			example: 'box-id'
		),
		new OA\Property(
			property: 'boxPrivateEncryptedKey',
			type: 'string',
			example: 'encrypted-key-value'
		),
		new OA\Property(
			property: 'canceledAt',
			type: 'string',
			example: '2024-05-01 à 17:55'
		),
		new OA\Property(
			property: 'hasReserved',
			type: 'boolean',
			example: true
		),
		new OA\Property(
			property: 'vehicle',
			ref: '#/components/schemas/VehicleResource'
		),
		new OA\Property(
			property: 'activity',
			ref: '#/components/schemas/ActivityResource'
		),
		new OA\Property(
			property: 'initiator',
			ref: '#/components/schemas/UserMiniResource'
		),
		new OA\Property(
			property: 'location',
			ref: '#/components/schemas/LocationResource'
		),
		new OA\Property(
			property: 'reservations',
			type: 'array',
			items: new OA\Items(ref: '#/components/schemas/TrajetUserResource')
		)
	],
	type: 'object'
)]
class TrajetResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'departureTime' => formatDateForApi($this->resource->departure_time),
			'places' => $this->resource->places - $this->resource->given_places,
			'type' => ($this->resource->type instanceof TypeTrajetEnum
    ? $this->resource->type
    : TypeTrajetEnum::from($this->resource->type)
)->translated(),
			'endedAt' => formatDatetimeBasedOnLocale($this->resource->ended_at),
			'isRated' => (bool)$this->resource->rated,
			'status' => $this->resource->status->camelLowerName(),
			'boxSlug' => $this->resource->box?->slug,
			'boxPrivateEncryptedKey' => $this->resource->box?->private_encrypted_key,
			'canceledAt' => formatDatetimeBasedOnLocale($this->resource->updated_at, join: true),
			'hasReserved' => $this->hasUserAlreadyReservedOnThisTrajet(),
			'isInitiator' => $this->resource->user_id === Auth::id(),
			'vehicle' => new VehicleResource($this->whenLoaded('vehicle')),
			'activity' => new ActivityResource($this->whenLoaded('activity')),
			'initiator' => new UserMiniResource($this->whenLoaded('initiator')),
			'location' => new LocationResource($this->resource->location),
			'reservations' => $this->whenLoaded(
				'reservations',
				TrajetUserResource::collection($this->whenLoaded('reservations')),
				[]
			),
		];
	}

	private function hasUserAlreadyReservedOnThisTrajet(): bool
	{
		/**
		 * @var Activity $activity
		 */

		$activity = $this->resource->activity;

		return $activity->reservations()->where('trajet_user.user_id', Auth::id())->exists();
	}
}
