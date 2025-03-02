<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="ActivityResource",
 *     title="Modèle d'une activité",
 *     description="Model representing an activity within the application",
 *     type="object",
 *     @OA\Property( property="name", type="string", example="Prière des jeunes" ),
 *     @OA\Property( property="content", type="string", example="La prière se fera dans 4 jours"),
 *     @OA\Property( property="maps_location", type="string",  example="https://maps.example.com/location?lat=48.8566&lon=2.3522"),
 *     @OA\Property( property="program", type="array", @OA\Items(ref="#/components/schemas/ProgramResource")),
 *     @OA\Property( property="trajets", type="array", @OA\Items(ref="#/components/schemas/TrajetResource"))
 * )
 */
class ActivityResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name,
			'description' => $this->resource->content,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'location' => new LocationResource($this->resource->location),
			'date' => formatDateBasedOnLocale($this->resource->date),
			'time' => formatTimeBasedOnLocale($this->resource->date),
			'program' => ProgramResource::collection($this->whenLoaded('program')),
			'trajets' => TrajetResource::collection($this->whenLoaded('trajets')),
//			'reservations' => TrajetUserResource::collection($this->resource->trajets->pluck(('reservations'))),
			'reservations' => TrajetUserResource::collection($this->whenLoaded('reservations')), // Vérifier pourquoi ça marche sans le tableau vide comme valeur par défaut
			'reservationsCount' => $this->whenCounted('reservations_count'),
			'specialImpactFamily' => $this->resource->impactFamilies()->where('impact_families.id', $request->user()->department_id)->exists(),
			'specialDepartment' => $this->resource->departments()->where('departments.id', $request->user()->department_id)->exists(),
			'youtubeLink' => $this->whenNotNull($this->resource->youtube, ""),
			'instagramLink' => $this->whenNotNull($this->resource->instagram, ""),
			'facebookLink' => $this->whenNotNull($this->resource->facebook, ""),
			'online' => $this->resource->is_online,
			'inPerson' => $this->resource->is_in_person,
			'room' => new RoomResource($this->resource->room),
			'image' => new ImageResource($this->whenLoaded('image')),
			'trajetCount' => $this->resource->activeTrajets_count ?? $this->resource->activeTrajets()->count(),
		];
	}
}
