<?php

namespace App\Http\Resources;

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
class   ActivityResource extends JsonResource
{
	public function toArray(Request $request): array
	{
//		(new Activity())->departments()->where('id', $request->user()->department_id)->exists();
//		dd($this->resource->activityables);
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name,
			'content' => $this->resource->content,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'longitude' => $this->resource->location->getLongitude(),
			'latitude' => $this->resource->location->getLatitude(),
			'date' => formatDateBasedOnLocale($this->resource->date),
			'time' => formatTimeBasedOnLocale($this->resource->date),
			'program' => ProgramResource::collection($this->whenLoaded('program')),
			'trajets' => TrajetResource::collection($this->whenLoaded('trajets')),
			'reservations' => TrajetUserResource::collection($this->whenLoaded('reservations')), // Vérifier pourquoi ça marche sans le tableau vide comme valeur par défaut
			'reservationsCount' => $this->whenCounted('reservations_count'),
			'specialImpactFamily' => $this->resource->impactFamilies()->where('impact_families.id', $request->user()->department_id)->exists(),
			'specialDepartment' => $this->resource->departments()->where('departments.id', $request->user()->department_id)->exists(),
			'youtubeLink' => $this->whenNotNull($this->resource->youtube, ""),
			'instagramLink' => $this->whenNotNull($this->resource->instagram, ""),
			'facebookLink' => $this->whenNotNull($this->resource->facebook, ""),
		];
	}
}
