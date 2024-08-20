<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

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
 *     @OA\Property( property="trajets", type="array", @OA\Items(ref="#/components/schemas/TrajetResource")),
 *
 * )
 */
class ActivityResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		dump(app()->getLocale());
		setAppLocale();
		dd(app()->getLocale());
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name,
			'content' => $this->resource->content,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'mapsLocation' => $this->resource->maps_location,
			'date' => formatDateBasedOnLocale($this->resource->date),
			'time' => $this->resource->date->format('H\H:i'),
			'program' => ProgramResource::collection($this->whenLoaded('program')),
			'trajets' => TrajetResource::collection($this->whenLoaded('trajets', $this->resource->trajets()->paginate(15)))
		];
	}
}
