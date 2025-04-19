<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="ProgramResource",
 *     title="Modèle d'un programme",
 *     type="object",
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *         example="Youth Program"
 *     ),
 *     @OA\Property(
 *         property="theme",
 *         type="string",
 *         example="Community Engagement"
 *     ),
 *     @OA\Property(
 *         property="churches",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/ChurchResource"),
 *     ),
 *     @OA\Property(
 *         property="type",
 *         type="string",
 *         example="ordinaire"
 *     )
 * )
 */
class ProgramResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->id,
			'name' => $this->resource->name,
			'type' => $this->resource->type,
			'theme' => $this->resource->theme,
			'types' => $this->resource->types,
			'day' => $this->resource?->day,
			'start_hour' => $this->resource->start_hour?->format("H:i") ?? '',
			'end_hour' => $this->resource->end_hour?->format('H:i') ?? '',
			'room' => new RoomResource($this->resource->room)
		];
	}
}
