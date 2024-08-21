<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="TrajetResource",
 *     title="Modèle d'un Trajet",
 *     description="Model representing a trajet (trip) within the application",
 *     type="object",
 *     @OA\Property(property="departure", type="string", example="Aéroport"),
 *     @OA\Property( property="departureTime", type="string", format="date-time", example="2024-08-25T14:30:00Z"),
 *     @OA\Property( property="places", type="integer", example=4),
 *     @OA\Property( property="type",type="string", example={"Aller", "Retour"}),
 *     @OA\Property( property="activity", type="array", @OA\Items(ref="#/components/schemas/ActivityResource"))
 * )
 */
class TrajetResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'departureLong' => ($str = str($this->resource->departure))->before(','),
			'departureLat' => $str->after(','),
			'departureTime' => $this->resource->departure_time,
			'places' => $this->resource->places,
			'type' => $this->resource->type,
			'vehicle' => new VehicleResource($this->whenLoaded('vehicle')),
			'activity' => new ActivityResource($this->whenLoaded('activity'))
		];
	}
}
