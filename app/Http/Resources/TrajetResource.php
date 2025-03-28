<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="TrajetResource",
 *     type="object",
 *     title="Trajet Resource",
 *     description="Resource représentant un trajet",
 *     @OA\Property(
 *         property="slug",
 *         type="string",
 *         description="Identifiant unique du trajet"
 *     ),
 *     @OA\Property(
 *         property="departureLong",
 *         type="string",
 *         description="Longitude du point de départ"
 *     ),
 *     @OA\Property(
 *         property="departureLat",
 *         type="string",
 *         description="Latitude du point de départ"
 *     ),
 *     @OA\Property(
 *         property="departureTime",
 *         type="string",
 *         format="date-time",
 *         description="Heure de départ du trajet"
 *     ),
 *     @OA\Property(
 *         property="places",
 *         type="integer",
 *         description="Nombre de places disponibles"
 *     ),
 *     @OA\Property(
 *         property="type",
 *         type="string",
 *         enum={"short", "long"},
 *         description="Type de trajet (court ou long)"
 *     ),
 *     @OA\Property(
 *         property="vehicle",
 *         ref="#/components/schemas/VehicleResource",
 *         description="Détails du véhicule associé"
 *     ),
 *     @OA\Property(
 *         property="activity",
 *         ref="#/components/schemas/ActivityResource",
 *         description="Détails de l'activité associée"
 *     )
 * )
 */
class TrajetResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'departureTime' => formatDateForApi($this->resource->departure_time),
			'places' => $this->resource->places - $this->resource->given_places,
			'type' => $this->resource->type->translated(),
			'endedAt' => !is_null($this->resource->ended_at) ? formatDatetimeBasedOnLocale($this->resource->ended_at) : "",
			'isRated' => (bool)$this->resource->rated,
			'status' => $this->resource->status->camelLowerName(),
			'boxSlug' => $this->resource->box?->id,
			'canceledAt' => !is_null($this->resource->updated_at) ? formatDatetimeBasedOnLocale($this->resource->updated_at, join: true) : "",
			'hasReserved' => $this->hasUserAlreadyReservedOnThisTrajet(),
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

		return $activity->reservations()->where('trajet_user.user_id', auth()->id())->exists();
	}
}
